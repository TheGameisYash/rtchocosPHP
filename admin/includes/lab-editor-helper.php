<?php
// admin/includes/lab-editor-helper.php - Shared AJAX media & toggle handlers for Admin Lab editors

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

            $uploadDir = dirname(__DIR__, 2) . '/assets/images';
            if (!file_exists($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }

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
            if (move_uploaded_file($fileTmpPath, $uploadDir . '/' . $newFileName)) {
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
                $stmt = $pdo->query("SELECT id, filename, path, path as url, size, created_at FROM media ORDER BY id DESC LIMIT 60");
                echo json_encode(['success' => true, 'media' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
            } catch (Exception $e) {
                echo json_encode(['success' => false, 'message' => $e->getMessage()]);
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
