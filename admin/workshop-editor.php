<?php
// admin/workshop-editor.php - Create / Edit RT Chocos Workshops
require_once __DIR__ . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/data/workshops_data.php';
require_once dirname(__DIR__) . '/includes/storage/workshop-uploads.php';
require_once dirname(__DIR__) . '/includes/storage/blog-cache.php';

$pdo = get_db();
ensure_workshops_schema($pdo);

$error = '';
$success = $_GET['success'] ?? '';
$workshopId = (int)($_GET['id'] ?? 0);
$isEdit = $workshopId > 0;

$workshop = [
    'id' => 0,
    'slug' => '',
    'title' => '',
    'subtitle' => '',
    'level' => 'Beginner to Intermediate',
    'category' => 'Practical',
    'mode' => 'Online (Live Zoom)',
    'duration' => '1 Day',
    'schedule_date' => '',
    'location' => 'Live Interactive Zoom',
    'price' => '4999.00',
    'price_label' => 'Coming Soon',
    'status' => 'coming-soon',
    'max_seats' => 20,
    'booked_seats' => 0,
    'waitlist_count' => 0,
    'image' => 'assets/truffle_workshop.png',
    'description' => '',
    'outcomes' => [],
    'is_featured' => 1,
    'sort_order' => 0,
    'is_active' => 1
];

if ($isEdit) {
    $fetched = get_workshop_by_id_or_slug($pdo, $workshopId);
    if (!$fetched) {
        header('Location: workshops.php?error=' . urlencode('Workshop not found.'));
        exit;
    }
    $workshop = $fetched;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    $title = trim((string)($_POST['title'] ?? ''));
    $slug = trim((string)($_POST['slug'] ?? ''));
    $subtitle = trim((string)($_POST['subtitle'] ?? ''));
    $level = trim((string)($_POST['level'] ?? 'All Levels'));
    $category = trim((string)($_POST['category'] ?? 'Practical'));
    $mode = trim((string)($_POST['mode'] ?? 'Online (Live Zoom)'));
    $duration = trim((string)($_POST['duration'] ?? '1 Day'));
    $scheduleDate = trim((string)($_POST['schedule_date'] ?? ''));
    $location = trim((string)($_POST['location'] ?? ''));
    $priceRaw = trim((string)($_POST['price'] ?? '0'));
    $priceLabel = trim((string)($_POST['price_label'] ?? ''));
    $status = trim((string)($_POST['status'] ?? 'coming-soon'));
    $maxSeats = max(0, (int)($_POST['max_seats'] ?? 0));
    $description = trim((string)($_POST['description'] ?? ''));
    $outcomesRaw = trim((string)($_POST['outcomes_text'] ?? ''));
    $existingImage = trim((string)($_POST['image_path_existing'] ?? 'assets/truffle_workshop.png'));
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $isActive = isset($_POST['is_active']) ? 1 : 0;

    $outcomesList = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $outcomesRaw)), function($line) {
        return $line !== '';
    }));

    if ($slug === '') {
        $slug = $title;
    }
    $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $slug), '-'));

    $workshop = array_merge($workshop, [
        'title' => $title,
        'slug' => $slug,
        'subtitle' => $subtitle,
        'level' => $level,
        'category' => $category,
        'mode' => $mode,
        'duration' => $duration,
        'schedule_date' => $scheduleDate,
        'location' => $location,
        'price' => is_numeric($priceRaw) ? (float)$priceRaw : 0.0,
        'price_label' => $priceLabel,
        'status' => in_array($status, ['open', 'coming-soon', 'full', 'archived'], true) ? $status : 'coming-soon',
        'max_seats' => $maxSeats,
        'description' => $description,
        'outcomes' => $outcomesList,
        'image' => $existingImage,
        'sort_order' => $sortOrder,
        'is_featured' => $isFeatured,
        'is_active' => $isActive
    ]);

    if (!verify_csrf($csrfToken)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif ($title === '' || $slug === '') {
        $error = 'Workshop title and URL slug are required.';
    } elseif (!is_numeric($priceRaw) || (float)$priceRaw < 0) {
        $error = 'Price must be 0 or greater.';
    } else {
        // Unique slug validation
        $chkSql = $isEdit ? "SELECT id FROM workshops WHERE slug = ? AND id != ?" : "SELECT id FROM workshops WHERE slug = ?";
        $chkParams = $isEdit ? [$slug, $workshopId] : [$slug];
        $chkStmt = $pdo->prepare($chkSql);
        $chkStmt->execute($chkParams);

        if ($chkStmt->fetch()) {
            $error = "The slug '{$slug}' is already used by another workshop.";
        } else {
            // Optional image file upload
            $finalImage = $existingImage !== '' ? $existingImage : 'assets/truffle_workshop.png';
            if (isset($_FILES['cover_image_file']) && $_FILES['cover_image_file']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['cover_image_file']['tmp_name'];
                $origName = $_FILES['cover_image_file']['name'];
                $size = (int)$_FILES['cover_image_file']['size'];
                $mime = function_exists('get_file_mime_type')
                    ? get_file_mime_type($tmp, $origName)
                    : (@mime_content_type($tmp) ?: '');
                $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
                $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

                if (!in_array($mime, $allowedMimes, true) && !in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    $error = 'Cover image must be JPG, PNG, or WEBP.';
                } elseif ($size > 5 * 1024 * 1024) {
                    $error = 'Cover image must be under 5MB.';
                } else {
                    $destName = 'ws-' . $slug . '-' . time() . '.' . $ext;
                    if (save_workshop_upload($tmp, $destName)) {
                        $finalImage = 'assets/workshops/' . $destName;
                        $workshop['image'] = $finalImage;
                    } else {
                        $error = 'Failed to save uploaded cover image.';
                    }
                }
            }

            if ($error === '') {
                $outcomesJson = json_encode($outcomesList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                if ($isEdit) {
                    $upd = $pdo->prepare("UPDATE workshops SET
                        slug = ?, title = ?, subtitle = ?, level = ?, category = ?, mode = ?,
                        duration = ?, schedule_date = ?, location = ?, price = ?, price_label = ?,
                        status = ?, max_seats = ?, image = ?, description = ?, outcomes_json = ?,
                        is_featured = ?, sort_order = ?, is_active = ?, updated_at = NOW()
                        WHERE id = ?");
                    $upd->execute([
                        $slug, $title, $subtitle, $level, $category, $mode,
                        $duration, $scheduleDate, $location, (float)$priceRaw, $priceLabel,
                        $workshop['status'], $maxSeats, $finalImage, $description, $outcomesJson,
                        $isFeatured, $sortOrder, $isActive, $workshopId
                    ]);
                    if (function_exists('clear_workshops_cache')) {
                        clear_workshops_cache();
                    }
                    $success = 'Workshop saved successfully!';
                } else {
                    $ins = $pdo->prepare("INSERT INTO workshops (
                        slug, title, subtitle, level, category, mode,
                        duration, schedule_date, location, price, price_label,
                        status, max_seats, image, description, outcomes_json,
                        is_featured, sort_order, is_active
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $ins->execute([
                        $slug, $title, $subtitle, $level, $category, $mode,
                        $duration, $scheduleDate, $location, (float)$priceRaw, $priceLabel,
                        $workshop['status'], $maxSeats, $finalImage, $description, $outcomesJson,
                        $isFeatured, $sortOrder, $isActive
                    ]);
                    if (function_exists('clear_workshops_cache')) {
                        clear_workshops_cache();
                    }
                    $newId = (int)$pdo->lastInsertId();
                    header('Location: workshop-editor.php?id=' . $newId . '&success=' . urlencode('Workshop created successfully!'));
                    exit;
                }
            }
        }
    }
}

$outcomesTextarea = implode("\n", $workshop['outcomes'] ?? []);
$csrfToken = generate_csrf();
$presetImages = [
    'assets/truffle_workshop.png' => 'Truffles & Ganache',
    'assets/tempering_workshop.png' => 'Tempering Lab',
    'assets/bonbon_workshop.png' => 'Artisan Bonbons',
    'assets/workshop_hero.png' => 'Bean-to-Bar Process'
];

render_admin_header($isEdit ? 'Edit Workshop: ' . $workshop['title'] : 'Create Workshop', 'workshop-editor');
?>

<style>
.ws-editor-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 22px;
    align-items: start;
}
@media (max-width: 960px) {
    .ws-editor-grid { grid-template-columns: 1fr; }
}
.ws-form-row-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}
@media (max-width: 600px) {
    .ws-form-row-2 { grid-template-columns: 1fr; }
}
.ws-field {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-bottom: 14px;
}
.ws-field label {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-main);
}
.ws-field input,
.ws-field select,
.ws-field textarea {
    padding: 10px 12px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--bg-main);
    color: var(--text-main);
    font: inherit;
    font-size: 14px;
}
</style>

<div class="page-header" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
    <div>
        <h1 class="page-title" style="margin:0 0 4px;"><?php echo $isEdit ? 'Edit Workshop' : 'Create Workshop'; ?></h1>
        <p style="margin:0; font-size:13.5px; color:var(--text-muted);">
            Configure schedule, seat limit, pricing, curriculum outcomes, and open/coming-soon registration.
        </p>
    </div>
    <div style="display:flex; gap:10px;">
        <a href="workshops.php" class="btn btn-outline btn-sm">&larr; Back to Workshops</a>
        <?php if ($isEdit): ?>
            <a href="workshops.php?tab=bookings&workshop_id=<?php echo $workshopId; ?>" class="btn btn-outline btn-sm">
                View Bookings (<?php echo (int)($workshop['booked_seats'] ?? 0); ?> seats)
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if ($success !== ''): ?>
    <div style="background:#EBF8F2; border-left:4px solid #10B981; color:#065F46; padding:12px 18px; border-radius:8px; margin-bottom:18px;">✓ <?php echo htmlspecialchars($success); ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div style="background:#FEF2F2; border-left:4px solid #EF4444; color:#991B1B; padding:12px 18px; border-radius:8px; margin-bottom:18px;">✕ <?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="POST" action="workshop-editor.php<?php echo $isEdit ? '?id=' . $workshopId : ''; ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">

    <div class="ws-editor-grid">
        <!-- Main Column -->
        <div class="card" style="padding:22px;">
            <h2 style="margin:0 0 16px; font-size:17px;">Curriculum &amp; Details</h2>

            <div class="ws-form-row-2">
                <div class="ws-field">
                    <label for="ws-title">Workshop Title *</label>
                    <input type="text" id="ws-title" name="title" required value="<?php echo htmlspecialchars($workshop['title']); ?>" placeholder="e.g. Bean-to-Bar Tasting & Tempering">
                </div>
                <div class="ws-field">
                    <label for="ws-slug">URL Slug *</label>
                    <input type="text" id="ws-slug" name="slug" required value="<?php echo htmlspecialchars($workshop['slug']); ?>" placeholder="bean-to-bar-tasting">
                </div>
            </div>

            <div class="ws-field">
                <label for="ws-subtitle">Short Subtitle</label>
                <input type="text" id="ws-subtitle" name="subtitle" value="<?php echo htmlspecialchars($workshop['subtitle']); ?>" placeholder="One-sentence summary shown in booking modal & SEO">
            </div>

            <div class="ws-form-row-2">
                <div class="ws-field">
                    <label for="ws-category">Category</label>
                    <select id="ws-category" name="category">
                        <?php foreach (['Practical', 'Science', 'Artisan', 'Bean-to-Bar', 'Corporate'] as $catOpt): ?>
                            <option value="<?php echo $catOpt; ?>" <?php echo $workshop['category'] === $catOpt ? 'selected' : ''; ?>><?php echo $catOpt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="ws-field">
                    <label for="ws-level">Skill Level</label>
                    <input type="text" id="ws-level" name="level" value="<?php echo htmlspecialchars($workshop['level']); ?>" placeholder="Beginner to Intermediate">
                </div>
            </div>

            <div class="ws-field">
                <label for="ws-desc">Full Description</label>
                <textarea id="ws-desc" name="description" rows="4" placeholder="Detailed overview shown when users reserve seats..."><?php echo htmlspecialchars($workshop['description']); ?></textarea>
            </div>

            <div class="ws-field">
                <label for="ws-outcomes">Curriculum / Learning Outcomes (one bullet per line)</label>
                <textarea id="ws-outcomes" name="outcomes_text" rows="5" placeholder="Hand-rolling & coating classic truffles&#10;Infusing ganache with spices & citrus"><?php echo htmlspecialchars($outcomesTextarea); ?></textarea>
            </div>
        </div>

        <!-- Sidebar Column -->
        <div style="display:flex; flex-direction:column; gap:18px;">
            <div class="card" style="padding:20px;">
                <h2 style="margin:0 0 14px; font-size:16px;">Schedule, Price &amp; Seats</h2>

                <div class="ws-field">
                    <label for="ws-status">Registration Status</label>
                    <select id="ws-status" name="status">
                        <option value="coming-soon" <?php echo $workshop['status'] === 'coming-soon' ? 'selected' : ''; ?>>Coming Soon (Waitlist Modal)</option>
                        <option value="open" <?php echo $workshop['status'] === 'open' ? 'selected' : ''; ?>>Open for Booking (Seat Form)</option>
                        <option value="full" <?php echo $workshop['status'] === 'full' ? 'selected' : ''; ?>>Sold Out / Full (Waitlist Modal)</option>
                        <option value="archived" <?php echo $workshop['status'] === 'archived' ? 'selected' : ''; ?>>Archived (Hidden from Public)</option>
                    </select>
                </div>

                <div class="ws-form-row-2">
                    <div class="ws-field">
                        <label for="ws-price">Fee (₹ INR)</label>
                        <input type="number" step="0.01" min="0" id="ws-price" name="price" value="<?php echo htmlspecialchars((string)$workshop['price']); ?>">
                    </div>
                    <div class="ws-field">
                        <label for="ws-price-label">Display Label (Coming Soon)</label>
                        <input type="text" id="ws-price-label" name="price_label" value="<?php echo htmlspecialchars($workshop['price_label']); ?>" placeholder="Coming Soon">
                    </div>
                </div>

                <div class="ws-form-row-2">
                    <div class="ws-field">
                        <label for="ws-duration">Duration</label>
                        <input type="text" id="ws-duration" name="duration" value="<?php echo htmlspecialchars($workshop['duration']); ?>" placeholder="1 Day">
                    </div>
                    <div class="ws-field">
                        <label for="ws-max-seats">Max Seats (0 = Unlimited)</label>
                        <input type="number" min="0" id="ws-max-seats" name="max_seats" value="<?php echo (int)$workshop['max_seats']; ?>">
                    </div>
                </div>

                <div class="ws-field">
                    <label for="ws-mode">Format / Mode</label>
                    <input type="text" id="ws-mode" name="mode" value="<?php echo htmlspecialchars($workshop['mode']); ?>" placeholder="Online (Live Zoom) or In-Studio (Mumbai)">
                </div>

                <div class="ws-field">
                    <label for="ws-schedule">Batch Date &amp; Time</label>
                    <input type="text" id="ws-schedule" name="schedule_date" value="<?php echo htmlspecialchars($workshop['schedule_date']); ?>" placeholder="e.g. Sat, 20 Dec 2026 · 11:00 AM IST">
                </div>

                <div class="ws-field">
                    <label for="ws-location">Studio Location / Platform</label>
                    <input type="text" id="ws-location" name="location" value="<?php echo htmlspecialchars($workshop['location']); ?>" placeholder="Live Interactive Zoom + Toolkit Guide">
                </div>

                <div class="ws-form-row-2">
                    <div class="ws-field">
                        <label for="ws-sort">Sort Order</label>
                        <input type="number" id="ws-sort" name="sort_order" value="<?php echo (int)$workshop['sort_order']; ?>">
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px; justify-content:center; padding-top:8px;">
                        <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                            <input type="checkbox" name="is_active" value="1" <?php echo !empty($workshop['is_active']) ? 'checked' : ''; ?>>
                            <span>Active on site</span>
                        </label>
                        <label style="display:flex; align-items:center; gap:8px; font-size:13px; cursor:pointer;">
                            <input type="checkbox" name="is_featured" value="1" <?php echo !empty($workshop['is_featured']) ? 'checked' : ''; ?>>
                            <span>Featured on homepage</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center; margin-top:8px;">
                    <?php echo $isEdit ? 'Save Workshop Changes' : 'Publish Workshop'; ?>
                </button>
            </div>

            <!-- Cover Image Card -->
            <div class="card" style="padding:20px;">
                <h2 style="margin:0 0 12px; font-size:16px;">Workshop Cover Image</h2>
                <img id="ws-image-preview" src="../<?php echo htmlspecialchars(ltrim($workshop['image'] ?: 'assets/truffle_workshop.png', '/')); ?>" alt="" style="width:100%; height:150px; object-fit:cover; border-radius:10px; border:1px solid var(--border-color); margin-bottom:12px;">

                <div class="ws-field">
                    <label for="ws-preset-select">Choose Preset Image</label>
                    <select id="ws-preset-select" onchange="if(this.value){document.getElementById('ws-image-path').value=this.value;document.getElementById('ws-image-preview').src='../'+this.value;}">
                        <option value="">-- Keep current or upload below --</option>
                        <?php foreach ($presetImages as $pPath => $pLabel): ?>
                            <option value="<?php echo htmlspecialchars($pPath); ?>" <?php echo $workshop['image'] === $pPath ? 'selected' : ''; ?>><?php echo htmlspecialchars($pLabel); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="ws-field">
                    <label for="ws-image-path">Image Asset Path</label>
                    <input type="text" id="ws-image-path" name="image_path_existing" value="<?php echo htmlspecialchars($workshop['image']); ?>">
                </div>

                <div class="ws-field" style="margin-bottom:0;">
                    <label for="ws-image-file">Or Upload New Image (JPG/PNG/WEBP)</label>
                    <input type="file" id="ws-image-file" name="cover_image_file" accept="image/jpeg,image/png,image/webp">
                </div>
            </div>
        </div>
    </div>
</form>

<script>
(function() {
    var titleInput = document.getElementById('ws-title');
    var slugInput = document.getElementById('ws-slug');
    var isNew = <?php echo $isEdit ? 'false' : 'true'; ?>;
    if (titleInput && slugInput && isNew) {
        var manualSlug = false;
        slugInput.addEventListener('input', function() { manualSlug = true; });
        titleInput.addEventListener('input', function() {
            if (!manualSlug) {
                slugInput.value = titleInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            }
        });
    }
})();
</script>

<?php render_admin_footer(); ?>
