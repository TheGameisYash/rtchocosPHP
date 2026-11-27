<?php
// includes/core/ai-client.php - Shared outbound HTTP JSON POST helper for AI endpoints

if (!function_exists('makePostRequest')) {
    /**
     * Execute an HTTP JSON POST request and capture status code + body.
     *
     * @param string $url
     * @param array  $headers
     * @param array  $payloadData
     * @param int    $timeoutSeconds
     * @return array{code:int, body:string|false}
     */
    function makePostRequest($url, $headers, $payloadData, $timeoutSeconds = 12) {
        $prevSocketTimeout = ini_get('default_socket_timeout');
        @ini_set('default_socket_timeout', (string)$timeoutSeconds);

        $options = [
            'http' => [
                'method'        => 'POST',
                'header'        => implode("\r\n", $headers) . "\r\n",
                'content'       => json_encode($payloadData),
                'ignore_errors' => true,
                'timeout'       => $timeoutSeconds
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false
            ]
        ];
        $context = stream_context_create($options);
        $response = @file_get_contents($url, false, $context);
        @ini_set('default_socket_timeout', (string)$prevSocketTimeout);

        $httpCode = 200;
        $headersList = function_exists('http_get_last_response_headers') ? (http_get_last_response_headers() ?: []) : [];
        if (empty($headersList)) {
            $definedVars = get_defined_vars();
            $headersList = isset($definedVars['http_response_header']) && is_array($definedVars['http_response_header'])
                ? $definedVars['http_response_header']
                : [];
        }

        foreach ($headersList as $header) {
            if (preg_match('/^HTTP\/\d\.\d\s+(\d+)/i', $header, $matches)) {
                $httpCode = (int)$matches[1];
                break;
            }
        }
        return ['code' => $httpCode, 'body' => $response];
    }
}
