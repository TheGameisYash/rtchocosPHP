<?php
// admin/index.php - Redirect directory access to appropriate page
require_once __DIR__ . '/includes/auth.php';

if (is_admin_logged_in()) {
    header('Location: /admin/dashboard.php');
} else {
    header('Location: /admin/login.php');
}
exit;
?>
