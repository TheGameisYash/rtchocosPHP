<?php
// api/media/workshop-image.php - Restores & serves workshop cover images from persistent storage outside webroot.
$rootDir = dirname(__DIR__, 2);
require_once $rootDir . '/includes/storage/workshop-uploads.php';

$host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$isBeta = (strpos($host, 'beta.') === 0 || preg_match('#/public_html/beta(/|$)#i', str_replace('\\', '/', $rootDir)));

serve_persistent_media_file($_GET['file'] ?? '', [
    'persistent_dir' => get_workshop_uploads_dir(),
    'web_dir' => $rootDir . '/assets/workshops',
    'extra_paths' => [
        $rootDir . '/beta/assets/workshops',
        dirname($rootDir) . '/assets/workshops'
    ],
    'remote_base' => $isBeta ? 'https://www.rtchocos.com/assets/workshops' : 'https://beta.rtchocos.com/assets/workshops',
    'placeholder' => $rootDir . '/assets/truffle_workshop.png'
]);
