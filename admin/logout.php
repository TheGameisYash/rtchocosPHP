<?php
// admin/logout.php - CSRF-Protected Logout and Session Termination
require_once __DIR__ . '/includes/auth.php';

$token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? '';
$isValid = ($_SERVER['REQUEST_METHOD'] === 'POST' || $token !== '') && verify_csrf_token($token);

if ($isValid) {
    unset($_SESSION['admin_logged_in'], $_SESSION['admin_user'], $_SESSION['admin_session_salt']);
    if (empty($_SESSION['dev_logged_in'])) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    } else {
        session_regenerate_id(true);
    }

    header('Location: /admin/login.php');
    exit;
}

if (!is_admin_logged_in()) {
    header('Location: /admin/login.php');
    exit;
}

$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Out | RT Chocos Admin</title>
    <link rel="stylesheet" href="assets/css/admin-style.css">
</head>
<body class="login-body">
    <div class="login-card">
        <div class="login-logo">
            <h1>RT Chocos</h1>
            <p>Confirm Sign Out</p>
        </div>
        <p style="color: rgba(246,242,234,0.8); font-size: 13.5px; margin-bottom: 24px;">Click below to securely end your administrator session.</p>
        <form action="/admin/logout.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">Confirm Sign Out</button>
        </form>
        <a href="/admin/dashboard.php" class="footer-link" style="margin-top: 20px;">&larr; Return to Dashboard</a>
    </div>
</body>
</html>
