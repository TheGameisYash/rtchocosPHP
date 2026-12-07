<?php
// api/workshops.php - Public Workshops listing & real-time seat reservation API
error_reporting(E_ALL & ~E_DEPRECATED);
ob_start();
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

$rootDir = dirname(__DIR__);
require_once $rootDir . '/includes/core/db.php';
require_once $rootDir . '/includes/data/workshops_data.php';
require_once $rootDir . '/includes/security/form_shield.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    try {
        $pdo = get_db();
        $featuredOnly = isset($_GET['featured']) && $_GET['featured'] === '1';
        $list = get_public_workshops($pdo, $featuredOnly);
        if (ob_get_length()) ob_clean();
        echo json_encode([
            'success' => true,
            'workshops' => $list
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        if (ob_get_length()) ob_clean();
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Failed to load workshops.']);
    }
    exit;
}

if ($method === 'POST') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $rawInput = file_get_contents('php://input');
    $input = json_decode($rawInput, true);
    if (!is_array($input) || empty($input)) {
        $input = $_POST;
    }

    // Honeypot bot guard
    if (rt_has_honeypot_trip($input)) {
        if (ob_get_length()) ob_clean();
        echo json_encode([
            'success' => true,
            'booking_ref' => 'RTW-' . date('Ymd') . '-0000',
            'message' => 'Reservation submitted.'
        ]);
        exit;
    }

    $formTs = trim((string)($input['rt_form_ts'] ?? ''));
    if (!rt_verify_form_timing($formTs, 'workshops', 2, 86400)) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Booking session expired or submitted too quickly. Please refresh the page and try again.']);
        exit;
    }

    if (!rt_check_ip_rate_limit('workshops', 10, 3600)) {
        if (ob_get_length()) ob_clean();
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Too many reservation attempts. Please wait a little while and try again.']);
        exit;
    }

    // Rate limiting (max 6 booking attempts per 10 minutes per session)
    $now = time();
    if (!isset($_SESSION['last_workshop_book_times']) || !is_array($_SESSION['last_workshop_book_times'])) {
        $_SESSION['last_workshop_book_times'] = [];
    }
    $_SESSION['last_workshop_book_times'] = array_values(array_filter(
        $_SESSION['last_workshop_book_times'],
        function($t) use ($now) {
            return ($now - (int)$t) < 600;
        }
    ));
    if (count($_SESSION['last_workshop_book_times']) >= 6) {
        if (ob_get_length()) ob_clean();
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Too many reservation attempts. Please wait a few minutes and try again.']);
        exit;
    }

    $workshopId = (int)($input['workshop_id'] ?? 0);
    $name = trim((string)($input['attendee_name'] ?? $input['name'] ?? ''));
    $email = trim((string)($input['attendee_email'] ?? $input['email'] ?? ''));
    $phone = trim((string)($input['attendee_phone'] ?? $input['phone'] ?? ''));
    $seats = (int)($input['seats'] ?? 1);
    $notes = trim((string)($input['notes'] ?? ''));

    // Validation
    if ($workshopId <= 0) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please select a valid workshop.']);
        exit;
    }
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'field' => 'attendee_name', 'message' => 'Please enter your full name (at least 2 characters).']);
        exit;
    }
    $cleanEmail = filter_var($email, FILTER_SANITIZE_EMAIL);
    if (!filter_var($cleanEmail, FILTER_VALIDATE_EMAIL)) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'field' => 'attendee_email', 'message' => 'Please enter a valid email address.']);
        exit;
    }
    $phoneDigits = preg_replace('/\D+/', '', $phone);
    if (strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'field' => 'attendee_phone', 'message' => 'Please enter a valid phone / WhatsApp number (7-15 digits).']);
        exit;
    }
    if ($seats < 1 || $seats > 10) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'field' => 'seats', 'message' => 'Seats per booking must be between 1 and 10.']);
        exit;
    }
    if (mb_strlen($notes) > 1000) {
        $notes = mb_substr($notes, 0, 1000);
    }
    if (($spamErr = rt_is_spam_payload([
        'attendee_name' => $name,
        'attendee_email' => $cleanEmail,
        'attendee_phone' => $phone,
        'notes' => $notes
    ])) !== null) {
        if (ob_get_length()) ob_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $spamErr]);
        exit;
    }

    try {
        $pdo = get_db();
        ensure_workshops_schema($pdo);

        $pdo->beginTransaction();
        $stmt = $pdo->prepare("SELECT * FROM workshops WHERE id = ? FOR UPDATE");
        $stmt->execute([$workshopId]);
        $workshop = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$workshop || (int)$workshop['is_active'] !== 1 || $workshop['status'] === 'archived') {
            $pdo->rollBack();
            if (ob_get_length()) ob_clean();
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'This workshop is no longer available.']);
            exit;
        }

        if ($workshop['status'] !== 'open') {
            $pdo->rollBack();
            if (ob_get_length()) ob_clean();
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Registrations for this workshop are not currently open. Please join the waitlist instead.']);
            exit;
        }

        $seatStmt = $pdo->prepare("SELECT COALESCE(SUM(seats), 0) FROM workshop_bookings WHERE workshop_id = ? AND booking_type = 'booking' AND status IN ('pending', 'confirmed') FOR UPDATE");
        $seatStmt->execute([$workshopId]);
        $bookedSeats = (int)$seatStmt->fetchColumn();
        $maxSeats = (int)$workshop['max_seats'];

        if ($maxSeats > 0) {
            $available = max(0, $maxSeats - $bookedSeats);
            if ($available === 0) {
                $pdo->rollBack();
                if (ob_get_length()) ob_clean();
                http_response_code(409);
                echo json_encode(['success' => false, 'message' => 'Sorry, this batch just filled up! Join the waitlist to be notified for the next batch.']);
                exit;
            }
            if ($seats > $available) {
                $pdo->rollBack();
                if (ob_get_length()) ob_clean();
                http_response_code(409);
                echo json_encode(['success' => false, 'field' => 'seats', 'message' => "Only {$available} seat(s) remaining for this workshop."]);
                exit;
            }
        }

        $unitPrice = (float)$workshop['price'];
        $amountTotal = round($unitPrice * $seats, 2);
        $bookingRef = 'RTW-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

        $ins = $pdo->prepare("INSERT INTO workshop_bookings (
            booking_ref, workshop_id, workshop_title, booking_type,
            attendee_name, attendee_email, attendee_phone, seats, amount_total, status, notes
        ) VALUES (?, ?, ?, 'booking', ?, ?, ?, ?, ?, 'confirmed', ?)");
        $ins->execute([
            $bookingRef,
            $workshopId,
            $workshop['title'],
            $name,
            $cleanEmail,
            $phone,
            $seats,
            $amountTotal,
            $notes
        ]);

        $pdo->commit();
        require_once $rootDir . '/includes/storage/blog-cache.php';
        clear_workshops_cache();
        $_SESSION['last_workshop_book_times'][] = $now;

        $remainingSeats = $maxSeats > 0 ? max(0, $maxSeats - ($bookedSeats + $seats)) : 99;

        // Send non-blocking notification email
        require_once $rootDir . '/includes/core/mailer.php';
        try {
            send_workshop_booking_notification([
                'booking_ref' => $bookingRef,
                'workshop_title' => $workshop['title'],
                'attendee_name' => $name,
                'attendee_email' => $cleanEmail,
                'attendee_phone' => $phone,
                'seats' => $seats,
                'amount_total' => $amountTotal,
                'notes' => $notes
            ]);
        } catch (Throwable $mailEx) {
            error_log("Workshop booking notification failed: " . $mailEx->getMessage());
        }

        if (ob_get_length()) ob_clean();
        echo json_encode([
            'success' => true,
            'booking_ref' => $bookingRef,
            'workshop_id' => $workshopId,
            'workshop_title' => $workshop['title'],
            'seats' => $seats,
            'amount_total' => $amountTotal,
            'max_seats' => $maxSeats,
            'remaining_seats' => $remainingSeats,
            'message' => "Seat(s) reserved! Your booking reference is {$bookingRef}."
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) {
        if (isset($pdo) && $pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log("Workshop booking error: " . $e->getMessage());
        if (ob_get_length()) ob_clean();
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Could not complete your reservation right now. Please try again.']);
    }
    exit;
}

http_response_code(405);
echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
