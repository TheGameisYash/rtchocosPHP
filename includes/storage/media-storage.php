<?php
// includes/storage/media-storage.php
// Shared persistent account-level media storage resolver, dual-save helpers, and missing-asset proxy server.
// Stores uploaded assets OUTSIDE the website folder (Hostinger: sibling uploads_* beside public_html;
// Local dev: sibling ../rtchocos_uploads/uploads_*) alongside a web-accessible copy in assets/*
// so website code deployments/updates never remove uploaded images.

/**
 * Resolves the persistent filesystem directory outside the website root.
 * Priority:
 *  1. Explicit RT_UPLOADS_DIR env override (e.g. /path/outside/webroot)
 *  2. Hostinger / Apache parent of public_html (domains/<domain>/uploads_*)
 *  3. Existing parent uploads_* directory found walking upwards
 *  4. Local dev sibling directory outside website root (<parent_of_repo>/rtchocos_uploads/uploads_*)
 *  5. Fallback inside <project_root>/<localFallbackSubdir> only if external creation is disallowed
 */
function resolve_persistent_uploads_dir($externalFolderName, $localFallbackSubdir) {
    static $resolved = [];
    $cacheKey = $externalFolderName . '|' . $localFallbackSubdir;
    if (isset($resolved[$cacheKey])) {
        return $resolved[$cacheKey];
    }

    $rootDir = dirname(__DIR__, 2);

    // 1. Optional explicit override via .env / environment variable
    $envBase = $_ENV['RT_UPLOADS_DIR'] ?? getenv('RT_UPLOADS_DIR') ?: '';
    if (!empty($envBase)) {
        $customTarget = rtrim(str_replace('\\', '/', $envBase), '/') . '/' . $externalFolderName;
        if (!file_exists($customTarget)) {
            @mkdir($customTarget, 0755, true);
        }
        if (is_dir($customTarget) && is_writable($customTarget)) {
            return $resolved[$cacheKey] = str_replace('\\', '/', realpath($customTarget) ?: $customTarget);
        }
    }

    $candidates = [];
    $searchPaths = [
        __DIR__,
        $_SERVER['DOCUMENT_ROOT'] ?? '',
        $_SERVER['SCRIPT_FILENAME'] ?? '',
        $rootDir
    ];

    // 2. Hostinger / shared host: parent directory outside public_html
    foreach ($searchPaths as $sp) {
        if (!empty($sp) && preg_match('#^(.*?[/\\\\]public_html)([/\\\\].*)?$#i', $sp, $m)) {
            $candidates[] = dirname($m[1]) . '/' . $externalFolderName;
        }
    }

    // 3. Walk upwards from __DIR__ & DOCUMENT_ROOT to reuse an existing uploads_* directory
    $curr = $rootDir;
    for ($i = 0; $i < 6; $i++) {
        $parent = dirname($curr);
        if ($parent === $curr) break;
        $candidates[] = $parent . '/' . $externalFolderName;
        $curr = $parent;
    }

    if (!empty($_SERVER['DOCUMENT_ROOT'])) {
        $curr = $_SERVER['DOCUMENT_ROOT'];
        for ($i = 0; $i < 5; $i++) {
            $parent = dirname($curr);
            if ($parent === $curr) break;
            $candidates[] = $parent . '/' . $externalFolderName;
            $curr = $parent;
        }
    }

    foreach ($candidates as $cand) {
        if (!empty($cand) && is_dir($cand)) {
            return $resolved[$cacheKey] = str_replace('\\', '/', realpath($cand) ?: $cand);
        }
    }

    // Create persistent folder outside public_html when detected
    foreach ($searchPaths as $sp) {
        if (!empty($sp) && preg_match('#^(.*?[/\\\\]public_html)([/\\\\].*)?$#i', $sp, $m)) {
            $target = dirname($m[1]) . '/' . $externalFolderName;
            if (!file_exists($target)) {
                @mkdir($target, 0755, true);
            }
            if (is_dir($target) && is_writable($target)) {
                return $resolved[$cacheKey] = str_replace('\\', '/', realpath($target) ?: $target);
            }
        }
    }

    // 4. Local development & generic VPS: sibling folder completely outside website root
    $externalSibling = dirname($rootDir) . '/rtchocos_uploads/' . $externalFolderName;
    if (!file_exists($externalSibling)) {
        @mkdir($externalSibling, 0755, true);
    }
    if (is_dir($externalSibling) && is_writable($externalSibling)) {
        return $resolved[$cacheKey] = str_replace('\\', '/', realpath($externalSibling) ?: $externalSibling);
    }

    // 5. Last-resort fallback inside project root if parent dir is read-only
    $localAssets = $rootDir . '/' . trim($localFallbackSubdir, '/\\');
    if (!file_exists($localAssets)) {
        @mkdir($localAssets, 0755, true);
    }
    return $resolved[$cacheKey] = str_replace('\\', '/', realpath($localAssets) ?: $localAssets);
}

/**
 * Dual-saves an uploaded file into both the persistent external uploads folder (primary)
 * and the site's local web assets directory (for fast static serving).
 */
function save_dual_media_upload($tmpPath, $fileName, $persistentBaseDir, $webAssetsBaseDir, $subDir = '') {
    $uploadsDir = $persistentBaseDir;
    $webAssetsDir = $webAssetsBaseDir;

    if (!empty($subDir)) {
        $sub = trim($subDir, '/\\');
        $uploadsDir .= '/' . $sub;
        $webAssetsDir .= '/' . $sub;
    }

    if (!file_exists($uploadsDir)) @mkdir($uploadsDir, 0755, true);
    if (!file_exists($webAssetsDir)) @mkdir($webAssetsDir, 0755, true);

    $destPrimary = $uploadsDir . '/' . $fileName;
    $destWeb = $webAssetsDir . '/' . $fileName;
    $sameTarget = (str_replace('\\', '/', $uploadsDir) === str_replace('\\', '/', $webAssetsDir));

    $success = false;
    if (is_uploaded_file($tmpPath)) {
        if (@copy($tmpPath, $destPrimary) || @move_uploaded_file($tmpPath, $destPrimary)) {
            $success = true;
            if (!$sameTarget) {
                @copy($destPrimary, $destWeb);
            }
        } elseif (@move_uploaded_file($tmpPath, $destWeb)) {
            $success = true;
            if (!$sameTarget) {
                @copy($destWeb, $destPrimary);
            }
        }
    } else {
        if (@copy($tmpPath, $destPrimary)) {
            $success = true;
            if (!$sameTarget) {
                @copy($destPrimary, $destWeb);
            }
        } elseif (@copy($tmpPath, $destWeb)) {
            $success = true;
            if (!$sameTarget) {
                @copy($destWeb, $destPrimary);
            }
        }
    }

    return $success;
}

/**
 * Deletes an uploaded media file from both persistent external storage and local web assets.
 */
function delete_dual_media_file($relativePath, $persistentDir, $rootDir) {
    if (empty($relativePath)) return false;
    $filename = basename($relativePath);
    $liveFile = rtrim($persistentDir, '/\\') . '/' . $filename;
    $localFile = rtrim($rootDir, '/\\') . '/' . ltrim($relativePath, '/\\');

    $deleted = false;
    if (file_exists($liveFile) && is_file($liveFile)) {
        if (@unlink($liveFile)) $deleted = true;
    }
    if (file_exists($localFile) && is_file($localFile) && realpath($localFile) !== realpath($liveFile)) {
        if (@unlink($localFile)) $deleted = true;
    }
    return $deleted;
}

/**
 * Serves a requested media file from persistent external storage (restoring the local web copy
 * if missing after a website update) or falls back cleanly.
 */
function serve_persistent_media_file($rawFile, array $opts) {
    $file = str_replace(['../', '..\\', '\\'], ['', '', '/'], (string)$rawFile);
    if (strpos($file, '..') !== false) {
        header('HTTP/1.0 404 Not Found');
        echo 'Image not found.';
        exit;
    }
    $file = ltrim($file, '/');
    if ($file === '') {
        header('HTTP/1.0 404 Not Found');
        echo 'Image not found.';
        exit;
    }

    $persistentBase = rtrim($opts['persistent_dir'], '/\\');
    $webBase = rtrim($opts['web_dir'], '/\\');
    $persistentPath = $persistentBase . '/' . $file;
    $localPath = $webBase . '/' . $file;
    $resolvedPath = '';

    if (file_exists($persistentPath) && !is_dir($persistentPath)) {
        // Restore into local web dir for fast future static serving
        if (realpath($persistentPath) !== realpath($localPath) && !file_exists($localPath)) {
            @mkdir(dirname($localPath), 0755, true);
            @copy($persistentPath, $localPath);
        }
        $resolvedPath = $persistentPath;
    } elseif (file_exists($localPath) && !is_dir($localPath)) {
        // Backfill persistent external folder
        if (realpath($persistentPath) !== realpath($localPath) && !file_exists($persistentPath)) {
            @mkdir(dirname($persistentPath), 0755, true);
            @copy($localPath, $persistentPath);
        }
        $resolvedPath = $localPath;
    } elseif (!empty($opts['extra_paths']) && is_array($opts['extra_paths'])) {
        foreach ($opts['extra_paths'] as $extraBase) {
            $cand = rtrim($extraBase, '/\\') . '/' . $file;
            if (file_exists($cand) && !is_dir($cand)) {
                @mkdir(dirname($localPath), 0755, true);
                @copy($cand, $localPath);
                @mkdir(dirname($persistentPath), 0755, true);
                @copy($cand, $persistentPath);
                $resolvedPath = $cand;
                break;
            }
        }
    }

    if ($resolvedPath === '' && !empty($opts['remote_base'])) {
        $encoded = implode('/', array_map('rawurlencode', explode('/', $file)));
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 8,
                'user_agent' => 'Mozilla/5.0 RTChocos-MediaProxy/1.0',
                'ignore_errors' => true
            ],
            'ssl' => ['verify_peer' => false, 'verify_peer_name' => false]
        ]);
        $remoteData = @file_get_contents(rtrim($opts['remote_base'], '/') . '/' . $encoded, false, $ctx);
        if ($remoteData !== false && strlen($remoteData) > 300 && !str_starts_with($remoteData, '<!DOCTYPE') && !str_starts_with($remoteData, '<html')) {
            @mkdir(dirname($localPath), 0755, true);
            @file_put_contents($localPath, $remoteData);
            if (realpath($persistentPath) !== realpath($localPath)) {
                @mkdir(dirname($persistentPath), 0755, true);
                @file_put_contents($persistentPath, $remoteData);
            }
            $resolvedPath = $localPath;
        }
    }

    if ($resolvedPath === '' && !empty($opts['placeholder']) && file_exists($opts['placeholder'])) {
        $resolvedPath = $opts['placeholder'];
    }

    if ($resolvedPath !== '' && file_exists($resolvedPath) && !is_dir($resolvedPath)) {
        $ext = strtolower(pathinfo($resolvedPath, PATHINFO_EXTENSION));
        $mimes = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'ico' => 'image/x-icon'
        ];
        $contentType = $mimes[$ext] ?? (function_exists('mime_content_type') ? (@mime_content_type($resolvedPath) ?: 'application/octet-stream') : 'application/octet-stream');
        header('Content-Type: ' . $contentType);
        header('Content-Length: ' . filesize($resolvedPath));
        header('Cache-Control: public, max-age=31536000');
        readfile($resolvedPath);
        exit;
    }

    header('HTTP/1.0 404 Not Found');
    echo 'Image not found.';
    exit;
}
