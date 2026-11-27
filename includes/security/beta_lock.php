<?php
// includes/beta_lock.php - RT Chocos Beta Website Security Lock & Access Gatekeeper

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Detects whether the current execution is running in the Beta environment.
 * Checks HTTP host, request path, filesystem directory (Hostinger public_html/beta),
 * environment variables, and git branch (local dev).
 */
function is_beta_environment() {
    static $isBeta = null;
    if ($isBeta !== null) {
        return $isBeta;
    }

    // 1. Explicit environment variable check (.env)
    if (isset($_ENV['IS_BETA'])) {
        $val = filter_var($_ENV['IS_BETA'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
        if ($val !== null) {
            return $isBeta = $val;
        }
    }
    if (isset($_ENV['APP_ENV'])) {
        $appEnv = strtolower(trim($_ENV['APP_ENV']));
        if ($appEnv === 'production' || $appEnv === 'prod') {
            return $isBeta = false;
        }
        if ($appEnv === 'beta' || $appEnv === 'staging') {
            return $isBeta = true;
        }
    }
    if (isset($_ENV['ENVIRONMENT'])) {
        $env = strtolower(trim($_ENV['ENVIRONMENT']));
        if ($env === 'production' || $env === 'prod') {
            return $isBeta = false;
        }
        if ($env === 'beta' || $env === 'staging') {
            return $isBeta = true;
        }
    }

    $uri = $_SERVER['REQUEST_URI'] ?? '';
    $host = strtolower($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? '');
    $hostOnly = explode(':', $host)[0];

    // 2. Production domain whitelist:
    // Requests on rtchocos.com or www.rtchocos.com are strictly production (legacy /beta subpath is disabled).
    $isPrimaryProdDomain = ($hostOnly === 'rtchocos.com' || $hostOnly === 'www.rtchocos.com');
    if ($isPrimaryProdDomain) {
        return $isBeta = false;
    }

    // 3. HTTP Host / Subdomain detection (beta.rtchocos.com, beta-*, *.beta.*)
    if (!empty($hostOnly)) {
        if (strpos($hostOnly, 'beta.') === 0 || strpos($hostOnly, 'beta-') === 0 || preg_match('/(^|\.)beta(\.|$)/i', $hostOnly)) {
            return $isBeta = true;
        }
    }

    // 4. Filesystem path detection (Hostinger beta subdomain root: domains/rtchocos.com/public_html/beta)
    $root = str_replace('\\', '/', dirname(__DIR__, 2));
    if (preg_match('#/public_html/beta(/|$)#i', $root) || preg_match('#/domains/[^/]+/public_html/beta#i', $root)) {
        return $isBeta = true;
    }
    $docRoot = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT'] ?? '');
    if (preg_match('#/public_html/beta(/|$)#i', $docRoot)) {
        return $isBeta = true;
    }
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_FILENAME'] ?? '');
    if (preg_match('#/public_html/beta(/|$)#i', $script)) {
        return $isBeta = true;
    }

    // 6. Git branch detection for local development (branch: beta)
    // Only applied if not explicitly accessing the production hostname
    if (!$isPrimaryProdDomain) {
        $gitHead = dirname(__DIR__, 2) . '/.git/HEAD';
        if (file_exists($gitHead)) {
            $headContent = @file_get_contents($gitHead);
            if ($headContent !== false && strpos($headContent, 'refs/heads/beta') !== false) {
                return $isBeta = true;
            }
        }
    }

    return $isBeta = false;
}

/**
 * Checks whether Beta Locking is enabled in site settings / configuration.
 * Defaults to TRUE (locked) whenever running in the Beta environment.
 */
function is_beta_lock_enabled() {
    // If not on beta environment, never lock
    if (!is_beta_environment()) {
        return false;
    }

    // Check .env override
    if (isset($_ENV['LOCK_BETA'])) {
        return filter_var($_ENV['LOCK_BETA'], FILTER_VALIDATE_BOOLEAN);
    }

    // Check database setting if available; defaults to '1' (enabled)
    if (function_exists('get_site_setting')) {
        $val = get_site_setting('beta_locked', '1');
        return ($val === '1' || $val === 'true' || $val === true || $val === 1);
    }

    return true;
}

/**
 * Computes a secure signature for persistent browser unlock cookies.
 */
function get_beta_cookie_signature($secretKey) {
    return hash_hmac('sha256', 'rtchocos_beta_unlocked_payload', $secretKey);
}

/**
 * Checks whether the current visitor is authorized to access the Beta site.
 */
function is_beta_authorized() {
    // 1. Logged in Developers (Root Dev Portal)
    if (!empty($_SESSION['dev_logged_in']) && $_SESSION['dev_logged_in'] === true) {
        return true;
    }

    // 2. Logged in Administrators (Admin CMS)
    if (!empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        return true;
    }

    // 3. Active session unlock
    if (!empty($_SESSION['beta_authorized']) && $_SESSION['beta_authorized'] === true) {
        return true;
    }

    // Retrieve accepted passcodes
    $secretCode = function_exists('get_site_setting') ? get_site_setting('beta_access_code', 'rtbeta2026') : 'rtbeta2026';
    $bypassKey = function_exists('get_site_setting') ? get_site_setting('maintenance_bypass_key', 'rtdev2026') : 'rtdev2026';
    $validKeys = array_filter([
        $secretCode,
        $bypassKey,
        $_ENV['BETA_PASSCODE'] ?? null,
        $_ENV['ADMIN_PASS'] ?? null
    ]);

    // 4. URL query bypass parameter (?unlock=KEY, ?beta_pass=KEY, or ?bypass=KEY)
    $suppliedKey = $_GET['unlock'] ?? $_GET['beta_pass'] ?? $_GET['bypass'] ?? null;
    if ($suppliedKey !== null) {
        foreach ($validKeys as $vk) {
            if (hash_equals((string)$vk, (string)$suppliedKey)) {
                $_SESSION['beta_authorized'] = true;
                set_beta_access_cookie($secretCode);
                return true;
            }
        }
    }

    // 5. Persistent signed cookie check
    if (!empty($_COOKIE['rt_beta_access'])) {
        $expectedSig = get_beta_cookie_signature($secretCode);
        if (hash_equals($expectedSig, (string)$_COOKIE['rt_beta_access'])) {
            $_SESSION['beta_authorized'] = true;
            return true;
        }
        // Also check against dev bypass key
        $devSig = get_beta_cookie_signature($bypassKey);
        if (hash_equals($devSig, (string)$_COOKIE['rt_beta_access'])) {
            $_SESSION['beta_authorized'] = true;
            return true;
        }
    }

    return false;
}

/**
 * Sets a persistent browser cookie for authorized access.
 */
function set_beta_access_cookie($secretCode, $days = 30) {
    $sig = get_beta_cookie_signature($secretCode);
    $expires = time() + (86400 * $days);
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    setcookie('rt_beta_access', $sig, [
        'expires' => $expires,
        'path' => '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}

/**
 * Clears authorized access session and cookie (re-locks the website for this browser).
 */
function clear_beta_authorization() {
    unset($_SESSION['beta_authorized']);
    if (isset($_COOKIE['rt_beta_access'])) {
        setcookie('rt_beta_access', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        unset($_COOKIE['rt_beta_access']);
    }
}

/**
 * Master Beta Lockdown Gatekeeper.
 * Call this before serving any page or API response.
 */
function check_beta_lock() {
    static $alreadyChecked = false;
    if ($alreadyChecked) {
        return;
    }
    $alreadyChecked = true;

    // 1. Skip CLI scripts (unless explicitly testing HTTP simulation)
    if (php_sapi_name() === 'cli' && empty($_SERVER['TEST_HTTP_SIMULATION'])) {
        return;
    }

    // Block legacy rtchocos.com/beta access completely — staging lives strictly on beta.rtchocos.com
    $hostOnly = explode(':', strtolower($_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? ''))[0];
    $requestUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    if (($hostOnly === 'rtchocos.com' || $hostOnly === 'www.rtchocos.com') && preg_match('#^/beta(?:/|$)#i', $requestUri)) {
        http_response_code(404);
        header('X-Robots-Tag: noindex, nofollow, noarchive');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        echo "<!DOCTYPE html><html><head><title>404 Not Found</title></head><body><h1>404 Not Found</h1><p>The requested URL was not found on this server.</p></body></html>";
        exit;
    }

    // 2. Only enforce if running in Beta environment and lock is enabled
    if (!is_beta_environment() || !is_beta_lock_enabled()) {
        return;
    }

    // 3. Static assets & image proxy bypass (CSS, JS, images, fonts, icons, videos)
    if (
        preg_match('/\.(?:css|js|png|jpe?g|gif|webp|svg|woff2?|ttf|eot|ico|mp4|webm|map|json)$/i', $requestUri) ||
        preg_match('#^/(?:product_image|blog_image)\.php$#i', $requestUri)
    ) {
        return;
    }

    // 4. Admin and Dev management portals are NEVER locked out
    if (preg_match('#^/(?:beta/)?(admin|dev)(/|\?|$)#i', $requestUri)) {
        return;
    }

    // 5. Handle manual re-lock parameter (?lock_beta=1 or ?relock=1)
    if (isset($_GET['lock_beta']) || isset($_GET['relock'])) {
        clear_beta_authorization();
        $cleanUrl = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        header('Location: ' . ($cleanUrl ?: '/'));
        exit;
    }

    $unlockError = '';

    // 6. Handle unlock form POST submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'unlock_beta') {
        $enteredPasscode = trim($_POST['beta_passcode'] ?? '');
        $rememberMe = isset($_POST['remember_unlock']);

        $secretCode = function_exists('get_site_setting') ? get_site_setting('beta_access_code', 'rtbeta2026') : 'rtbeta2026';
        $bypassKey = function_exists('get_site_setting') ? get_site_setting('maintenance_bypass_key', 'rtdev2026') : 'rtdev2026';

        $validKeys = array_filter([
            $secretCode,
            $bypassKey,
            $_ENV['BETA_PASSCODE'] ?? null,
            $_ENV['ADMIN_PASS'] ?? null
        ]);

        $matched = false;
        foreach ($validKeys as $vk) {
            if (!empty($enteredPasscode) && hash_equals((string)$vk, (string)$enteredPasscode)) {
                $matched = true;
                break;
            }
        }

        if ($matched) {
            $_SESSION['beta_authorized'] = true;
            if ($rememberMe) {
                set_beta_access_cookie($secretCode, 30);
            }
            // Redirect to clean requested URL to avoid form resubmission
            $redirectTarget = $_POST['redirect_target'] ?? $_SERVER['REQUEST_URI'] ?? '/';
            // Strip any action query from redirect
            $cleanRedirect = preg_replace('/(\?|&)(?:lock_beta|relock|action)=[^&]*/', '', $redirectTarget);
            header('Location: ' . ($cleanRedirect ?: '/'));
            exit;
        } else {
            $unlockError = 'Incorrect access passcode. Please check with Aarti or development team.';
        }
    }

    // 7. Check authorization
    if (is_beta_authorized()) {
        return;
    }

    // 8. If unauthorized: check if this is an API / AJAX request
    $isJson = (
        (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
        (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
        preg_match('#^/(?:beta/)?(api_|api/)#i', $requestUri)
    );

    if ($isJson) {
        http_response_code(403);
        header('Content-Type: application/json; charset=UTF-8');
        header('X-Robots-Tag: noindex, nofollow, noarchive');
        echo json_encode([
            'success' => false,
            'locked' => true,
            'environment' => 'beta',
            'error' => 'Beta staging environment is locked. Public access is restricted.'
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        exit;
    }

    // 9. Unauthorized web visitor: render Luxury Beta Lock Screen with 403 Forbidden
    http_response_code(403);
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    render_beta_lock_screen($unlockError);
    exit;
}

/**
 * Renders the ultra-luxury RT Chocos Beta Lock Screen.
 */
function render_beta_lock_screen($error = '') {
    $mainSiteUrl = function_exists('get_site_setting') ? get_site_setting('site_url', 'https://www.rtchocos.com') : 'https://www.rtchocos.com';
    $currentUri = htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/', ENT_QUOTES, 'UTF-8');
    include dirname(__DIR__) . '/templates/beta-lock-screen.php';
}
