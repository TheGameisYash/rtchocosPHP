<?php
// includes/security/form_shield.php - Shared bot & spam protection for public forms

require_once dirname(__DIR__) . '/core/env_loader.php';

if (!function_exists('rt_form_shield_secret')) {
    function rt_form_shield_secret(): string {
        $configured = getenv('APP_SECRET') ?: getenv('FORM_SHIELD_SECRET') ?: '';
        if ($configured !== '') {
            return (string)$configured;
        }
        $dbName = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ?? 'rtchocos');
        $dbPass = getenv('DB_PASS') ?: ($_ENV['DB_PASS'] ?? '');
        $dbHost = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ?? 'localhost');
        return hash('sha256', implode('|', [dirname(__DIR__, 2), $dbHost, $dbName, $dbPass, 'rtchocos-form-shield-v1']));
    }
}

if (!function_exists('rt_form_shield_token')) {
    function rt_form_shield_token(string $scope = 'default'): string {
        $ts = time();
        $sig = hash_hmac('sha256', $scope . '|' . $ts, rt_form_shield_secret());
        return $ts . '.' . $sig;
    }
}

if (!function_exists('rt_form_shield_fields')) {
    /**
     * Render hidden timestamp signature + off-screen honeypot inputs inside a form.
     */
    function rt_form_shield_fields(string $scope = 'default', bool $includeNickname = true): string {
        $token = htmlspecialchars(rt_form_shield_token($scope), ENT_QUOTES, 'UTF-8');
        $safeScope = preg_replace('/[^a-zA-Z0-9_-]/', '', $scope) ?: 'default';
        $html  = '<input type="hidden" name="rt_form_ts" value="' . $token . '" data-shield-scope="' . $safeScope . '" />' . "\n";
        $html .= '<div style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden;" aria-hidden="true">' . "\n";
        $html .= '  <label for="rt_hp_' . $safeScope . '">Website URL</label>' . "\n";
        $html .= '  <input type="text" id="rt_hp_' . $safeScope . '" name="website_url_hp" value="" tabindex="-1" autocomplete="off" />' . "\n";
        if ($includeNickname) {
            $html .= '  <input type="text" name="nickname" value="" tabindex="-1" autocomplete="off" />' . "\n";
        }
        $html .= '</div>' . "\n";
        return $html;
    }
}

if (!function_exists('rt_verify_form_timing')) {
    /**
     * Verify signed render timestamp and enforce human minimum fill duration.
     */
    function rt_verify_form_timing(string $token, string $scope = 'default', int $minSeconds = 2, int $maxSeconds = 86400): bool {
        $token = trim($token);
        if ($token === '' || strpos($token, '.') === false) {
            return false;
        }
        $parts = explode('.', $token, 2);
        if (count($parts) !== 2 || !ctype_digit($parts[0]) || $parts[1] === '') {
            return false;
        }
        $ts = (int)$parts[0];
        $expectedSig = hash_hmac('sha256', $scope . '|' . $ts, rt_form_shield_secret());
        if (!hash_equals($expectedSig, $parts[1])) {
            return false;
        }
        $elapsed = time() - $ts;
        return ($elapsed >= $minSeconds && $elapsed <= $maxSeconds);
    }
}

if (!function_exists('rt_client_ip_hash')) {
    function rt_client_ip_hash(): string {
        $ip = '';
        if (!empty($_SERVER['HTTP_CF_RAY']) && !empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = trim((string)$_SERVER['HTTP_CF_CONNECTING_IP']);
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = trim((string)$_SERVER['REMOTE_ADDR']);
        }
        if ($ip === '') {
            $ip = 'unknown';
        }
        return hash('sha256', $ip . '|' . rt_form_shield_secret());
    }
}

if (!function_exists('rt_check_ip_rate_limit')) {
    /**
     * File-backed per-IP sliding-window rate limiter stored in data/cache/rate_limits/.
     * Returns true if allowed, false if rate limit exceeded.
     */
    function rt_check_ip_rate_limit(string $bucket, int $maxRequests = 8, int $windowSeconds = 3600): bool {
        $safeBucket = preg_replace('/[^a-zA-Z0-9_-]/', '_', $bucket);
        $rootDir = dirname(__DIR__, 2);
        $dataDir = $rootDir . '/data';
        $rateDir = $dataDir . '/cache/rate_limits';

        if (!is_dir($rateDir)) {
            @mkdir($rateDir, 0755, true);
        }
        $htaccessFile = $dataDir . '/.htaccess';
        if (is_dir($dataDir) && !file_exists($htaccessFile)) {
            @file_put_contents($htaccessFile, "Order Deny,Allow\nDeny from all");
        }

        $file = $rateDir . '/' . $safeBucket . '_' . substr(rt_client_ip_hash(), 0, 24) . '.json';
        $now = time();

        $fp = @fopen($file, 'c+');
        if (!$fp) {
            return true; // Fail open cleanly if filesystem is read-only
        }

        $allowed = true;
        if (@flock($fp, LOCK_EX)) {
            $raw = stream_get_contents($fp);
            $timestamps = json_decode((string)$raw, true);
            if (!is_array($timestamps)) {
                $timestamps = [];
            }

            $recent = [];
            foreach ($timestamps as $t) {
                $ti = (int)$t;
                if ($ti > 0 && ($now - $ti) < $windowSeconds) {
                    $recent[] = $ti;
                }
            }

            if (count($recent) >= $maxRequests) {
                $allowed = false;
            } else {
                $recent[] = $now;
                $allowed = true;
            }

            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($recent));
            fflush($fp);
            @flock($fp, LOCK_UN);
        }
        fclose($fp);

        // Lightweight periodic cleanup of stale rate-limit files (~2% chance)
        if (mt_rand(1, 50) === 1 && is_dir($rateDir)) {
            foreach (@glob($rateDir . '/*.json') ?: [] as $oldFile) {
                if (@filemtime($oldFile) !== false && ($now - (int)@filemtime($oldFile)) > 86400) {
                    @unlink($oldFile);
                }
            }
        }

        return $allowed;
    }
}

if (!function_exists('rt_has_honeypot_trip')) {
    function rt_has_honeypot_trip(array $data): bool {
        foreach (['nickname', 'website_url_hp', 'website'] as $hpKey) {
            if (isset($data[$hpKey]) && trim((string)$data[$hpKey]) !== '') {
                return true;
            }
        }
        return false;
    }
}

if (!function_exists('rt_is_spam_payload')) {
    /**
     * Detect spam patterns: HTML/BBCode links, URLs in identity fields, header injections, or link floods.
     * Keys checked cleanly without blocking normal URLs inside long-form project descriptions.
     *
     * @param array $fields Associative array of submitted values (e.g. name, email, phone, company, subject, message)
     * @return string|null Error message reason if flagged as spam/invalid, or null if clean.
     */
    function rt_is_spam_payload(array $fields): ?string {
        $singleLineKeys = ['name', 'attendee_name', 'email', 'attendee_email', 'phone', 'attendee_phone', 'company', 'subject', 'service'];
        foreach ($singleLineKeys as $key) {
            if (!isset($fields[$key])) {
                continue;
            }
            $val = (string)$fields[$key];
            if ($val === '') {
                continue;
            }

            // Header / CRLF injection probe in single-line fields
            if (preg_match('/[\r\n\0]|%0[ad]|(?:^|\s)(?:content-type|bcc|cc)\s*:/i', $val)) {
                return 'Invalid characters detected in form input.';
            }

            // HTML tags or BBCode links in single-line fields
            if (preg_match('/<\s*\/?\s*(?:a|script|iframe|img|svg|object|embed|form|meta|link|style)\b|\[url\s*=|\[link\s*=/i', $val)) {
                return 'HTML tags and links are not allowed in this field.';
            }

            // URLs in Name / Company / Phone / Subject fields
            if (in_array($key, ['name', 'attendee_name', 'phone', 'attendee_phone', 'company', 'subject'], true)) {
                if (preg_match('#(?:https?://|ftp://|\bwww\.)[^\s]+#i', $val)) {
                    return 'Links/URLs are not allowed in name, phone, company, or subject fields.';
                }
            }
        }

        // Check combined body / message / notes for blatant HTML link injection or link flooding
        $bodyText = '';
        foreach (['message', 'comment', 'notes'] as $bKey) {
            if (!empty($fields[$bKey])) {
                $bodyText .= "\n" . (string)$fields[$bKey];
            }
        }
        if ($bodyText !== '') {
            if (preg_match('/<\s*a\s+[^>]*href\s*=|<\s*script\b|\[url\s*=/i', $bodyText)) {
                return 'HTML links and scripts are not allowed in messages.';
            }
            // Allow up to 2 URLs if a legitimate client shares their brand URL, reject link-flood (>= 3 URLs)
            if (preg_match_all('#https?://[^\s<>"\']+#i', $bodyText, $matches) && count($matches[0]) >= 3) {
                return 'Too many external links in your message.';
            }
        }

        // Known spam-bot phrase signatures across any field
        $allCombined = implode("\n", array_map(fn($v) => (string)$v, $fields));
        if (preg_match('/\b(?:scam\s+service|crypto\s+recovery|seo\s+backlink\s+service|earn\s+\$\d+\s+daily)\b/i', $allCombined)) {
            return 'Message flagged by automated spam filter.';
        }

        return null;
    }
}
