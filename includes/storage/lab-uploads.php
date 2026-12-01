<?php
// includes/storage/lab-uploads.php
// Persistent external storage for Innovation Lab & inline editor images (outside website folder).

require_once __DIR__ . '/media-storage.php';

function get_lab_uploads_dir() {
    return resolve_persistent_uploads_dir('uploads_lab', 'assets/images');
}

function save_lab_upload($tmpPath, $fileName, $subDir = '') {
    return save_dual_media_upload(
        $tmpPath,
        $fileName,
        get_lab_uploads_dir(),
        dirname(__DIR__, 2) . '/assets/images',
        $subDir
    );
}

function delete_lab_image_file($relativePath) {
    return delete_dual_media_file($relativePath, get_lab_uploads_dir(), dirname(__DIR__, 2));
}
