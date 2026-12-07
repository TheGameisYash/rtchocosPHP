<?php
// api/contact.php - Contact form processor, CSV backup & mail notifier
error_reporting(E_ALL & ~E_DEPRECATED);
ob_start();
header('Content-Type: application/json');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Cache-Control: post-check=0, pre-check=0', false);
header('Pragma: no-cache');

$rootDir = dirname(__DIR__);
require_once $rootDir . '/includes/core/env_loader.php';
require_once $rootDir . '/includes/security/form_shield.php';

// Prevent direct access via GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed."]);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Read JSON input or fallback to POST variables
$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    $input = [];
}
$payload = array_merge($_POST, $input);

// Honeypot check (nickname / website_url_hp)
if (rt_has_honeypot_trip($payload)) {
    echo json_encode(["status" => "success", "message" => "Your message has been sent successfully. We'll be in touch soon!"]);
    exit;
}

// Signed form timing verification
$formTs = trim((string)($payload['rt_form_ts'] ?? ''));
if (!rt_verify_form_timing($formTs, 'contact', 2, 86400)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Form session expired or submitted too quickly. Please refresh the page and try again."]);
    exit;
}

// IP-based + session-based rate limiting
if (!rt_check_ip_rate_limit('contact', 8, 3600)) {
    http_response_code(429);
    echo json_encode(["status" => "error", "message" => "Too many message attempts. Please try again in an hour."]);
    exit;
}

$now = time();
if (!isset($_SESSION['last_contact_times'])) {
    $_SESSION['last_contact_times'] = [];
}
$_SESSION['last_contact_times'] = array_filter($_SESSION['last_contact_times'], function($t) use ($now) {
    return ($now - $t) < 3600;
});
if (count($_SESSION['last_contact_times']) >= 5) {
    http_response_code(429);
    echo json_encode(["status" => "error", "message" => "Too many message attempts. Please try again in an hour."]);
    exit;
}
$_SESSION['last_contact_times'][] = $now;

$name    = trim((string)($payload['name'] ?? ''));
$email   = trim((string)($payload['email'] ?? ''));
$phone   = trim((string)($payload['phone'] ?? ''));
$subject = trim((string)($payload['subject'] ?? ''));
$message = trim((string)($payload['message'] ?? ''));

// Validate inputs
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Please fill out all required fields."]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Please enter a valid email address."]);
    exit;
}

if (($spamErr = rt_is_spam_payload([
    'name' => $name,
    'email' => $email,
    'phone' => $phone,
    'subject' => $subject,
    'message' => $message
])) !== null) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => $spamErr]);
    exit;
}

// 1. SAVE TO DATABASE (Primary)
try {
    require_once $rootDir . '/includes/core/db.php';
    $pdo = get_db();
    $stmt = $pdo->prepare(
        'INSERT INTO contacts (name, email, phone, subject, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())'
    );
    $stmt->execute([$name, $email, $phone ?: null, $subject ?: null, $message]);
} catch (Exception $e) {
    error_log("Database contact insert failure: " . $e->getMessage());
}

// 2. SAVE LOCALLY (Fail-safe CSV backup)
$dir = $rootDir . '/data';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$htaccessFile = $dir . '/.htaccess';
if (!file_exists($htaccessFile)) {
    file_put_contents($htaccessFile, "Order Deny,Allow\nDeny from all");
}

$csvFile     = $dir . '/contact_messages.csv';
$fileExisted = file_exists($csvFile);

$file = fopen($csvFile, 'a');
if ($file) {
    if (!$fileExisted) {
        fputcsv($file, ['Date Received', 'Name', 'Email Address', 'Phone Number', 'Subject', 'Message Details'], ',', '"', "\\");
    }
    fputcsv($file, [date('Y-m-d H:i:s'), $name, $email, $phone, $subject, $message], ',', '"', "\\");
    fclose($file);
}

// 3. SEND INSTANT EMAIL NOTIFICATION TO ADMIN
require_once $rootDir . '/includes/core/mailer.php';
try {
    $formType = (stripos($subject, 'bulk') !== false || stripos($subject, 'product') !== false || stripos($message, 'product interest') !== false)
        ? 'Shop & Bulk Requirement Enquiry'
        : 'Website Contact Us Form';
    send_contact_notification($name, $email, $phone, $subject, $message, $formType);
} catch (Exception $e) {
    error_log("Contact notification mailer error: " . $e->getMessage());
}

// Always return success — message is stored
if (ob_get_length()) {
    ob_clean();
}
echo json_encode([
    "status"  => "success",
    "message" => "Your message has been sent successfully. We'll be in touch soon!"
]);
exit;
?>
