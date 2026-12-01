<?php
// includes/storage/workshop-uploads.php
// Centralized persistent storage resolver for uploaded workshop cover images.

require_once __DIR__ . '/media-storage.php';

/**
 * Returns the filesystem directory where workshop cover images are stored.
 */
function get_workshop_uploads_dir() {
    return resolve_persistent_uploads_dir('uploads_workshops', 'assets/workshops');
}

/**
 * Saves an uploaded workshop image into persistent storage and local assets/workshops/.
 */
function save_workshop_upload($tmpPath, $fileName, $subDir = '') {
    return save_dual_media_upload(
        $tmpPath,
        $fileName,
        get_workshop_uploads_dir(),
        dirname(__DIR__, 2) . '/assets/workshops',
        $subDir
    );
}

/**
 * Deletes an uploaded workshop image from persistent storage and local assets/workshops/.
 */
function delete_workshop_image_file($relativePath) {
    return delete_dual_media_file($relativePath, get_workshop_uploads_dir(), dirname(__DIR__, 2));
}
