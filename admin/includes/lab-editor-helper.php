<?php
// admin/includes/lab-editor-helper.php - Shared AJAX media & toggle handlers for Admin Lab editors

if (basename($_SERVER['PHP_SELF'] ?? '') === 'lab-editor-helper.php') {
    header('HTTP/1.0 403 Forbidden');
    exit('Forbidden');
}

if (!function_exists('rt_strip_editor_ui_artifacts')) {
    /**
     * Removes WYSIWYG editor UI chrome cleanly using DOMDocument instead of fragile regexes.
     */
    function rt_strip_editor_ui_artifacts($html) {
        $html = trim((string)$html);
        if ($html === '') {
            return '';
        }
        if (!class_exists('DOMDocument')) {
            return preg_replace('/\s*(?:contenteditable|data-controls-attached)=[\'"][^\'"]*[\'"]/i', '', $html);
        }

        $prevErrors = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><div id="rt-clean-root">' . $html . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $xpath = new DOMXPath($dom);

        $removeQueries = [
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-table-topbar ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-figure-topbar ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-table-resize-handle ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-resize-handle ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-block-drag-handle ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-drop-line ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-col-guide ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' editor-size-badge ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' topbar-actions ')]",
            "//*[contains(concat(' ', normalize-space(@class), ' '), ' topbar-sep ')]",
            "//button[@data-action or contains(concat(' ', normalize-space(@class), ' '), ' topbar-btn ')]"
        ];
        foreach ($removeQueries as $q) {
            $nodes = $xpath->query($q);
            if ($nodes) {
                $toRemove = [];
                foreach ($nodes as $n) {
                    $toRemove[] = $n;
                }
                foreach ($toRemove as $n) {
                    if ($n->parentNode) {
                        $n->parentNode->removeChild($n);
                    }
                }
            }
        }

        $transientClasses = ['is-selected', 'is-dragging', 'is-resizing', 'just-moved', 'drag-over'];
        $attrNodes = $xpath->query('//*[@contenteditable or @data-controls-attached or @class]');
        if ($attrNodes) {
            foreach ($attrNodes as $node) {
                if (!($node instanceof DOMElement)) continue;
                if ($node->hasAttribute('contenteditable')) {
                    $node->removeAttribute('contenteditable');
                }
                if ($node->hasAttribute('data-controls-attached')) {
                    $node->removeAttribute('data-controls-attached');
                }
                if ($node->hasAttribute('class')) {
                    $classes = preg_split('/\s+/', trim($node->getAttribute('class')));
                    $kept = array_values(array_diff($classes ?: [], $transientClasses));
                    if (empty($kept)) {
                        $node->removeAttribute('class');
                    } else {
                        $node->setAttribute('class', implode(' ', $kept));
                    }
                }
            }
        }

        $root = $dom->getElementById('rt-clean-root');
        $out = '';
        if ($root) {
            foreach ($root->childNodes as $child) {
                $out .= $dom->saveHTML($child);
            }
        }
        libxml_clear_errors();
        libxml_use_internal_errors($prevErrors);
        return trim($out !== '' ? $out : $html);
    }
}

if (!function_exists('rt_handle_lab_editor_ajax')) {
    /**
     * Handle inline image upload, media library listing, and active-status toggle for Lab editors.
     * Exits immediately with JSON when a matching action is handled.
     */
    function rt_handle_lab_editor_ajax(PDO $pdo, array $opts) {
        $prefix = $opts['inline_prefix'] ?? 'lab-inline-';
        $table = $opts['table'];
        $idField = $opts['id_field'];
        $entityLabel = $opts['entity_label'] ?? 'Item';
        $emptyMessage = $opts['empty_message'] ?? 'Item not saved in database yet. Save first to toggle visibility.';
        $hasUpdatedAt = !isset($opts['has_updated_at']) || (bool)$opts['has_updated_at'];

        // 1. AJAX inline image upload
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'upload_inline_image') {
            header('Content-Type: application/json');
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
                exit;
            }
            if (!isset($_FILES['inline_image']) || $_FILES['inline_image']['error'] !== UPLOAD_ERR_OK) {
                echo json_encode(['success' => false, 'message' => 'No image file uploaded.']);
                exit;
            }

            require_once dirname(__DIR__, 2) . '/includes/storage/lab-uploads.php';

            $fileTmpPath = $_FILES['inline_image']['tmp_name'];
            $fileName = $_FILES['inline_image']['name'];
            $fileSize = $_FILES['inline_image']['size'];
            $fileType = get_file_mime_type($fileTmpPath, $fileName);
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            if (!in_array($fileType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                echo json_encode(['success' => false, 'message' => 'Image must be JPG, PNG or WEBP.']);
                exit;
            }
            if ($fileSize > 5 * 1024 * 1024) {
                echo json_encode(['success' => false, 'message' => 'Image size must be less than 5MB.']);
                exit;
            }

            $newFileName = $prefix . time() . '-' . rand(1000, 9999) . '.' . $fileExtension;
            if (save_lab_upload($fileTmpPath, $newFileName)) {
                try {
                    $stmt = $pdo->prepare("INSERT INTO media (filename, path, mime_type, size) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$newFileName, 'assets/images/' . $newFileName, $fileType, $fileSize]);
                } catch (Exception $e) {}

                echo json_encode([
                    'success' => true,
                    'url' => 'assets/images/' . $newFileName,
                    'full_url' => '/assets/images/' . $newFileName
                ]);
                exit;
            }
            echo json_encode(['success' => false, 'message' => 'Failed to save uploaded image.']);
            exit;
        }

        // 2. AJAX media library fetch
        if (($_GET['action'] ?? ($_POST['action'] ?? '')) === 'get_media_library') {
            header('Content-Type: application/json');
            try {
                $stmt = $pdo->query("SELECT id, filename, path, path as url, size, uploaded_at AS created_at FROM media ORDER BY id DESC LIMIT 60");
                echo json_encode(['success' => true, 'media' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            } catch (Exception $e) {
                error_log('Lab media library error: ' . $e->getMessage());
                echo json_encode(['success' => false, 'message' => 'Failed to load media library.']);
            }
            exit;
        }

        // 3. AJAX instant visibility toggle
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'toggle_active') {
            header('Content-Type: application/json');
            if (!verify_csrf($_POST['csrf_token'] ?? '')) {
                echo json_encode(['success' => false, 'message' => 'Invalid security token.']);
                exit;
            }
            $itemId = (int)($_POST[$idField] ?? 0);
            $targetState = isset($_POST['is_active']) ? ((int)$_POST['is_active'] === 1 ? 1 : 0) : null;
            if ($itemId > 0) {
                $updatedSql = $hasUpdatedAt ? ', updated_at = NOW()' : '';
                if ($targetState !== null) {
                    $stmt = $pdo->prepare("UPDATE `{$table}` SET is_active = ?{$updatedSql} WHERE id = ?");
                    $stmt->execute([$targetState, $itemId]);
                } else {
                    $stmt = $pdo->prepare("UPDATE `{$table}` SET is_active = 1 - is_active{$updatedSql} WHERE id = ?");
                    $stmt->execute([$itemId]);
                }
                $stmt = $pdo->prepare("SELECT id, slug, title, is_active FROM `{$table}` WHERE id = ?");
                $stmt->execute([$itemId]);
                $updated = $stmt->fetch(PDO::FETCH_ASSOC);
                $isActive = $updated ? (int)$updated['is_active'] : 0;
                echo json_encode([
                    'success' => true,
                    $idField => $itemId,
                    'is_active' => $isActive,
                    'status_label' => $isActive ? 'Visible (Active)' : 'Hidden (Draft)',
                    'message' => $entityLabel . ' "' . ($updated['title'] ?? $entityLabel) . '" is now ' . ($isActive ? 'Visible to public visitors' : 'Hidden from public visitors (Draft)') . '.'
                ]);
                exit;
            }
            echo json_encode(['success' => false, 'message' => $emptyMessage]);
            exit;
        }
    }
}
