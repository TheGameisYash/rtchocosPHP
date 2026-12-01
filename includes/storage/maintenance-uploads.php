<?php
// includes/storage/maintenance-uploads.php
// Persistent external storage for Maintenance Studio uploaded images (outside website folder).

require_once __DIR__ . '/media-storage.php';

function get_maintenance_uploads_dir() {
    return resolve_persistent_uploads_dir('uploads_maintenance', 'assets/maintenance');
}

function save_maintenance_upload($tmpPath, $fileName, $subDir = '') {
    return save_dual_media_upload(
        $tmpPath,
        $fileName,
        get_maintenance_uploads_dir(),
        dirname(__DIR__, 2) . '/assets/maintenance',
        $subDir
    );
}

function delete_maintenance_image_file($relativePath) {
    return delete_dual_media_file($relativePath, get_maintenance_uploads_dir(), dirname(__DIR__, 2));
}
