<?php
// admin/auth.php - Session management, CSRF validation, and Login rate limiting

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    // Session cookie security options
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }
    session_start();
}

// Restrict direct access to this file
if (basename($_SERVER['PHP_SELF']) == 'auth.php') {
    header('HTTP/1.0 403 Forbidden');
    exit('Forbidden');
}

// Check if user is logged in
function require_login() {
    $authenticated = false;

    // Apex Hierarchy: Developers automatically possess master access to admin portal
    if (isset($_SESSION['dev_logged_in']) && $_SESSION['dev_logged_in'] === true) {
        $_SESSION['admin_logged_in'] = true;
        if (empty($_SESSION['admin_user'])) {
            $_SESSION['admin_user'] = 'Dev Master (' . ($_SESSION['dev_user'] ?? 'dev') . ')';
        }
        $authenticated = true;
    } else {
        $isApiReq = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
            || (stripos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false)
            || (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false);

        if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
            if ($isApiReq) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Authentication required.']);
                exit;
            }
            header('Location: /admin/login.php');
            exit;
        }

        // Check emergency session lockdown salt triggered by Developer
        require_once dirname(__DIR__, 2) . '/includes/core/db.php';
        $currentSalt = get_site_setting('admin_session_salt', '');
        if (!empty($currentSalt)) {
            if (!isset($_SESSION['admin_session_salt']) || $_SESSION['admin_session_salt'] !== $currentSalt) {
                unset($_SESSION['admin_logged_in']);
                unset($_SESSION['admin_user']);
                unset($_SESSION['admin_session_salt']);
                if ($isApiReq) {
                    http_response_code(401);
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'Session expired due to security lockdown.']);
                    exit;
                }
                header('Location: /admin/login.php?error=lockdown');
                exit;
            }
        }
        $authenticated = true;
    }

    if ($authenticated) {
        // Pre-warm CSRF token while session is open, then release the session file lock
        // so slow uploads or DB saves never block concurrent frontend tabs in the same browser.
        get_csrf_token();
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }
    }
}

// Alias for require_login used in layout.php
function require_auth() {
    require_login();
}

// Check if admin or developer is currently logged in without redirecting
function is_admin_logged_in() {
    if (session_status() === PHP_SESSION_NONE) {
        @session_start();
    }
    return (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true)
        || (!empty($_SESSION['dev_logged_in']) && $_SESSION['dev_logged_in'] === true);
}

require_once dirname(__DIR__, 2) . '/includes/core/csrf.php';

function get_csrf_token() {
    return rt_get_csrf_token('csrf_token');
}

function generate_csrf() {
    return get_csrf_token();
}

function verify_csrf_token($token) {
    return rt_verify_csrf_token($token, 'csrf_token');
}

function verify_csrf($token) {
    return verify_csrf_token($token);
}

// Shared file-backed + session rate-limiter (per IP & optional username)
function rt_login_rate_path($username = '') {
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? ($_SERVER['REMOTE_ADDR'] ?? 'cli');
    $ip = trim(explode(',', (string)$ip)[0]);
    $key = hash('sha256', $ip . '|' . strtolower(trim((string)$username)));
    return sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'rt_admin_login_rate_' . $key . '.json';
}

function rt_read_login_rate($username = '') {
    $path = rt_login_rate_path($username);
    if (!is_file($path)) {
        return ['attempts' => 0, 'locked_until' => 0];
    }
    $raw = @file_get_contents($path);
    $data = $raw ? json_decode($raw, true) : null;
    return is_array($data)
        ? ['attempts' => (int)($data['attempts'] ?? 0), 'locked_until' => (int)($data['locked_until'] ?? 0)]
        : ['attempts' => 0, 'locked_until' => 0];
}

function rt_write_login_rate($username, $attempts, $lockedUntil) {
    $path = rt_login_rate_path($username);
    @file_put_contents($path, json_encode(['attempts' => (int)$attempts, 'locked_until' => (int)$lockedUntil]), LOCK_EX);
}

// Check login lockout status (5 failed attempts -> 15 min lock)
function is_login_locked($username = '') {
    $now = time();
    $rate = rt_read_login_rate($username);
    $lockedUntil = max((int)($_SESSION['login_locked_until'] ?? 0), (int)$rate['locked_until']);

    if ($lockedUntil > $now) {
        $_SESSION['login_locked_until'] = $lockedUntil;
        return true;
    }

    if (isset($_SESSION['login_locked_until']) || $rate['locked_until'] > 0) {
        unset($_SESSION['login_locked_until'], $_SESSION['failed_logins']);
        @unlink(rt_login_rate_path($username));
    }
    return false;
}

// Record a failed login attempt
function record_failed_login($username = '') {
    $rate = rt_read_login_rate($username);
    $attempts = max((int)($_SESSION['failed_logins'] ?? 0), (int)$rate['attempts']) + 1;
    $lockedUntil = $attempts >= 5 ? (time() + (15 * 60)) : 0;

    $_SESSION['failed_logins'] = $attempts;
    if ($lockedUntil > 0) {
        $_SESSION['login_locked_until'] = $lockedUntil;
    }
    rt_write_login_rate($username, $attempts, $lockedUntil);
}

// Reset login attempts after successful login
function reset_failed_logins($username = '') {
    unset($_SESSION['failed_logins'], $_SESSION['login_locked_until']);
    @unlink(rt_login_rate_path($username));
}

// Robust MIME type detection helper with multiple fallbacks (no recursion)
function get_file_mime_type($filePath, $originalFileName = '') {
    // 1. Try finfo if available (standard PHP Fileinfo extension)
    if (class_exists('finfo')) {
        try {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($filePath);
            if (!empty($mime) && $mime !== 'application/octet-stream') {
                return $mime;
            }
        } catch (\Exception $e) { }
    }

    // 2. Try getimagesize for images (reads file header magic bytes directly from disk)
    if (function_exists('getimagesize')) {
        try {
            $imgInfo = @getimagesize($filePath);
            if (!empty($imgInfo['mime'])) {
                return $imgInfo['mime'];
            }
        } catch (\Exception $e) { }
    }

    // 3. Try exif_imagetype
    if (function_exists('exif_imagetype')) {
        try {
            $type = @exif_imagetype($filePath);
            if ($type === IMAGETYPE_JPEG) return 'image/jpeg';
            if ($type === IMAGETYPE_PNG) return 'image/png';
            if ($type === IMAGETYPE_WEBP) return 'image/webp';
            if ($type === IMAGETYPE_GIF) return 'image/gif';
        } catch (\Exception $e) { }
    }

    // 4. Fallback based on extension
    $fileName = $originalFileName ?: $filePath;
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $mimeTypes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'webp' => 'image/webp',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'pdf' => 'application/pdf',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm'
    ];

    return $mimeTypes[$ext] ?? 'application/octet-stream';
}

// Global polyfill for mime_content_type when fileinfo extension is disabled in PHP
if (!function_exists('mime_content_type')) {
    function mime_content_type($filename) {
        return get_file_mime_type($filename);
    }
}

if (!function_exists('rt_validate_image_upload')) {
    /**
     * Strictly validate an uploaded image using magic-byte MIME inspection and getimagesize,
     * deriving the output file extension from detected MIME type rather than client filenames.
     */
    function rt_validate_image_upload(array $file, int $maxBytes = 5242880, bool $requireHttpUpload = true): array {
        $err = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($err !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'Upload failed or no image provided.', 'mime' => '', 'ext' => '', 'size' => 0];
        }

        $tmpPath = (string)($file['tmp_name'] ?? '');
        if ($tmpPath === '' || !is_file($tmpPath) || ($requireHttpUpload && !is_uploaded_file($tmpPath))) {
            return ['ok' => false, 'error' => 'Invalid uploaded file source.', 'mime' => '', 'ext' => '', 'size' => 0];
        }

        $size = (int)($file['size'] ?? @filesize($tmpPath));
        if ($size <= 0 || $size > $maxBytes) {
            $maxMb = round($maxBytes / (1024 * 1024), 1);
            return ['ok' => false, 'error' => "Image must be smaller than {$maxMb}MB.", 'mime' => '', 'ext' => '', 'size' => $size];
        }

        $detectedMime = '';
        if (class_exists('finfo')) {
            try {
                $finfo = new finfo(FILEINFO_MIME_TYPE);
                $m = $finfo->file($tmpPath);
                if (is_string($m) && $m !== '' && $m !== 'application/octet-stream') {
                    $detectedMime = $m;
                }
            } catch (\Exception $e) {}
        }

        $imgInfo = function_exists('getimagesize') ? @getimagesize($tmpPath) : false;
        if (is_array($imgInfo) && !empty($imgInfo['mime'])) {
            $detectedMime = $imgInfo['mime'];
        } elseif ($detectedMime === '' && function_exists('exif_imagetype')) {
            $imgType = @exif_imagetype($tmpPath);
            $typeMap = [IMAGETYPE_JPEG => 'image/jpeg', IMAGETYPE_PNG => 'image/png', IMAGETYPE_WEBP => 'image/webp'];
            $detectedMime = $typeMap[$imgType] ?? '';
        }

        if (is_array($imgInfo) && ((int)($imgInfo[0] ?? 0) < 1 || (int)($imgInfo[1] ?? 0) < 1)) {
            return ['ok' => false, 'error' => 'Uploaded file is not a valid image.', 'mime' => $detectedMime, 'ext' => '', 'size' => $size];
        }

        $canonicalExtMap = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        if (!isset($canonicalExtMap[$detectedMime])) {
            return ['ok' => false, 'error' => 'Image must be a valid JPG, PNG, or WEBP file.', 'mime' => $detectedMime, 'ext' => '', 'size' => $size];
        }

        return [
            'ok' => true,
            'error' => '',
            'mime' => $detectedMime,
            'ext' => $canonicalExtMap[$detectedMime],
            'size' => $size
        ];
    }
}

if (!function_exists('rt_csv_safe')) {
    /**
     * Neutralize spreadsheet formula triggers (=, +, -, @, tab, CR) on CSV export cells.
     */
    function rt_csv_safe($val): string {
        $s = (string)$val;
        if ($s !== '' && preg_match('/^[=+\-@\t\r]/', $s)) {
            return "'" . $s;
        }
        return $s;
    }
}
?>
