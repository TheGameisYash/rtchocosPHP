<?php
// includes/core/csrf.php - Shared CSRF token generation & constant-time verification

if (!function_exists('rt_get_csrf_token')) {
    function rt_get_csrf_token($sessionKey = 'csrf_token') {
        if (empty($_SESSION[$sessionKey])) {
            $_SESSION[$sessionKey] = bin2hex(random_bytes(32));
        }
        return $_SESSION[$sessionKey];
    }
}

if (!function_exists('rt_verify_csrf_token')) {
    function rt_verify_csrf_token($token, $sessionKey = 'csrf_token') {
        if (!isset($_SESSION[$sessionKey]) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION[$sessionKey], $token);
    }
}
