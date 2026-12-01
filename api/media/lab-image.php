<?php
// api/media/lab-image.php - Restores & serves Innovation Lab images from persistent storage outside webroot.
$rootDir = dirname(__DIR__, 2);
require_once $rootDir . '/includes/storage/lab-uploads.php';

$host = strtolower(explode(':', $_SERVER['HTTP_HOST'] ?? '')[0]);
$isBeta = (strpos($host, 'beta.') === 0 || preg_match('#/public_html/beta(/|$)#i', str_replace('\\', '/', $rootDir)));

serve_persistent_media_file($_GET['file'] ?? '', [
    'persistent_dir' => get_lab_uploads_dir(),
    'web_dir' => $rootDir . '/assets/images',
    'extra_paths' => [
        $rootDir . '/beta/assets/images',
        dirname($rootDir) . '/assets/images'
    ],
    'remote_base' => $isBeta ? 'https://www.rtchocos.com/assets/images' : 'https://beta.rtchocos.com/assets/images',
    'placeholder' => $rootDir . '/assets/images/placeholder.jpg'
]);
