<?php
// api/media/maintenance-image.php - Restores & serves Maintenance images from persistent storage outside webroot.
$rootDir = dirname(__DIR__, 2);
require_once $rootDir . '/includes/storage/maintenance-uploads.php';

serve_persistent_media_file($_GET['file'] ?? '', [
    'persistent_dir' => get_maintenance_uploads_dir(),
    'web_dir' => $rootDir . '/assets/maintenance',
    'extra_paths' => [
        $rootDir . '/beta/assets/maintenance',
        dirname($rootDir) . '/assets/maintenance'
    ]
]);
