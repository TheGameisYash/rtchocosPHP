<?php
// includes/core/ai-client.php - Shared outbound HTTPS JSON POST helper for AI endpoints

if (!function_exists('makePostRequest')) {
    /**
     * Execute a strictly bounded, TLS-verified HTTPS JSON POST request.
     *
     * @param string $url
     * @param array  $headers
     * @param array  $payloadData
     * @param int    $timeoutSeconds
     * @return array{code:int, body:string|false}
     */
    function makePostRequest($url, $headers, $payloadData, $timeoutSeconds = 8) {
        if (!is_string($url) || $url === '') {
            return ['code' => 0, 'body' => false];
        }

        // Enforce HTTPS and allowlisted AI provider hosts (SSRF & credential-leak protection)
        $parts = parse_url($url);
        $scheme = strtolower((string)($parts['scheme'] ?? ''));
        $host = strtolower((string)($parts['host'] ?? ''));
        $allowedHosts = ['openrouter.ai', 'generativelanguage.googleapis.com'];
        if ($scheme !== 'https' || !in_array($host, $allowedHosts, true)) {
            return ['code' => 0, 'body' => false];
        }

        // Clamp per-request timeout and respect remaining PHP max_execution_time budget
        $timeoutSeconds = max(1, min(10, (int)$timeoutSeconds));
        $maxExec = (int)ini_get('max_execution_time');
        if ($maxExec > 0 && isset($_SERVER['REQUEST_TIME_FLOAT'])) {
            $elapsed = microtime(true) - (float)$_SERVER['REQUEST_TIME_FLOAT'];
            $remaining = (int)floor($maxExec - $elapsed - 4); // Reserve 4s safety margin
            if ($remaining < 1) {
                return ['code' => 0, 'body' => false];
            }
            $timeoutSeconds = min($timeoutSeconds, $remaining);
        }
        $connectTimeout = min(3, $timeoutSeconds);

        $jsonBody = json_encode($payloadData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($jsonBody === false) {
            return ['code' => 0, 'body' => false];
        }

        // Strip CR/LF from headers to prevent header injection
        $safeHeaders = [];
        if (is_array($headers)) {
            foreach ($headers as $h) {
                $clean = trim(str_replace(["\r", "\n"], '', (string)$h));
                if ($clean !== '') {
                    $safeHeaders[] = $clean;
                }
            }
        }

        // Resolve CA bundle if explicitly configured or present at OpenSSL default path
        $caFile = '';
        $candidates = [
            (string)ini_get('curl.cainfo'),
            (string)ini_get('openssl.cafile')
        ];
        if (function_exists('openssl_get_cert_locations')) {
            $locs = openssl_get_cert_locations();
            if (!empty($locs['default_cert_file'])) {
                $candidates[] = (string)$locs['default_cert_file'];
            }
        }
        foreach ($candidates as $cand) {
            if ($cand !== '' && is_file($cand)) {
                $caFile = $cand;
                break;
            }
        }

        // Prefer cURL when available (reliable connect + total timeouts on Linux/Hostinger)
        if (extension_loaded('curl')) {
            $ch = curl_init($url);
            if ($ch === false) {
                return ['code' => 0, 'body' => false];
            }

            $curlOpts = [
                CURLOPT_POST            => true,
                CURLOPT_POSTFIELDS      => $jsonBody,
                CURLOPT_HTTPHEADER      => $safeHeaders,
                CURLOPT_RETURNTRANSFER  => true,
                CURLOPT_CONNECTTIMEOUT  => $connectTimeout,
                CURLOPT_TIMEOUT         => $timeoutSeconds,
                CURLOPT_FOLLOWLOCATION  => false,
                CURLOPT_MAXREDIRS       => 0,
                CURLOPT_PROTOCOLS       => CURLPROTO_HTTPS,
                CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
                CURLOPT_SSL_VERIFYPEER  => true,
                CURLOPT_SSL_VERIFYHOST  => 2
            ];
            if ($caFile !== '') {
                $curlOpts[CURLOPT_CAINFO] = $caFile;
            }

            curl_setopt_array($ch, $curlOpts);
            $response = curl_exec($ch);
            $httpCode = ($response === false) ? 0 : (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if (PHP_VERSION_ID < 80500) {
                curl_close($ch);
            }
            return ['code' => $httpCode, 'body' => $response];
        }

        // Stream fallback when cURL extension is unavailable (e.g. local Windows PHP CLI)
        $sslOpts = [
            'verify_peer'      => true,
            'verify_peer_name' => true,
            'SNI_enabled'      => true
        ];
        if ($caFile !== '') {
            $sslOpts['cafile'] = $caFile;
        }

        $options = [
            'http' => [
                'method'          => 'POST',
                'header'          => implode("\r\n", $safeHeaders) . "\r\n",
                'content'         => $jsonBody,
                'ignore_errors'   => true,
                'follow_location' => 0,
                'max_redirects'   => 0,
                'timeout'         => $timeoutSeconds
            ],
            'ssl' => $sslOpts
        ];

        $prevSocketTimeout = ini_get('default_socket_timeout');
        $response = false;
        $headersList = [];
        try {
            @ini_set('default_socket_timeout', (string)$timeoutSeconds);
            $context = stream_context_create($options);
            $response = @file_get_contents($url, false, $context);
            $headersList = function_exists('http_get_last_response_headers')
                ? (http_get_last_response_headers() ?: [])
                : [];
        } finally {
            @ini_set('default_socket_timeout', (string)$prevSocketTimeout);
        }

        $httpCode = 0;
        if ($response !== false && is_array($headersList)) {
            foreach ($headersList as $header) {
                if (preg_match('/^HTTP\/\d(?:\.\d)?\s+(\d{3})/i', $header, $matches)) {
                    $httpCode = (int)$matches[1];
                    break;
                }
            }
        }
        return ['code' => $httpCode, 'body' => $response];
    }
}
