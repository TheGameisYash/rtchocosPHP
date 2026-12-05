<?php
// admin/workshops.php - Workshops, Bookings & Waitlist CMS Hub
require_once __DIR__ . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/data/workshops_data.php';
require_once dirname(__DIR__) . '/includes/storage/workshop-uploads.php';
require_once dirname(__DIR__) . '/includes/storage/blog-cache.php';

$pdo = get_db();
ensure_workshops_schema($pdo);

$csrfToken = generate_csrf();
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
$activeTab = $_GET['tab'] ?? 'workshops';
if (!in_array($activeTab, ['workshops', 'bookings', 'waitlist'], true)) {
    $activeTab = 'workshops';
}

// =========================================================================
// 1. CSV EXPORTS (Bookings / Waitlist)
// =========================================================================
if (isset($_GET['action']) && $_GET['action'] === 'export_bookings_csv') {
    $filterWsId = (int)($_GET['workshop_id'] ?? 0);
    $sql = "SELECT booking_ref, workshop_title, attendee_name, attendee_email, attendee_phone, seats, amount_total, status, notes, created_at
            FROM workshop_bookings WHERE booking_type = 'booking'";
    $params = [];
    if ($filterWsId > 0) {
        $sql .= " AND workshop_id = ?";
        $params[] = $filterWsId;
    }
    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=workshop_bookings_' . date('Ymd_His') . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Booking Ref', 'Workshop', 'Attendee Name', 'Email', 'Phone', 'Seats', 'Total INR', 'Status', 'Notes', 'Created At']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['booking_ref'], $r['workshop_title'], $r['attendee_name'], $r['attendee_email'], $r['attendee_phone'], $r['seats'], $r['amount_total'], $r['status'], $r['notes'], $r['created_at']]);
    }
    fclose($out);
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'export_waitlist_csv') {
    $filterWsId = (int)($_GET['workshop_id'] ?? 0);
    $sql = "SELECT booking_ref, workshop_title, attendee_email, notes, created_at
            FROM workshop_bookings WHERE booking_type = 'waitlist'";
    $params = [];
    if ($filterWsId > 0) {
        $sql .= " AND workshop_id = ?";
        $params[] = $filterWsId;
    }
    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=workshop_waitlist_' . date('Ymd_His') . '.csv');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Waitlist Ref', 'Workshop', 'Email', 'Source / Notes', 'Joined At']);
    foreach ($rows as $r) {
        fputcsv($out, [$r['booking_ref'], $r['workshop_title'], $r['attendee_email'], $r['notes'], $r['created_at']]);
    }
    fclose($out);
    exit;
}

// =========================================================================
// 2. POST ACTIONS
// =========================================================================
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    $action = $_POST['action'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (!verify_csrf($token)) {
        $error = 'Invalid security token. Please reload and try again.';
    } else {
        try {
            if ($action === 'toggle_active') {
                $wsId = (int)($_POST['workshop_id'] ?? 0);
                if ($wsId > 0) {
                    $pdo->prepare("UPDATE workshops SET is_active = (1 - is_active), updated_at = NOW() WHERE id = ?")->execute([$wsId]);
                    $success = 'Workshop visibility updated.';
                }
            } elseif ($action === 'toggle_featured') {
                $wsId = (int)($_POST['workshop_id'] ?? 0);
                if ($wsId > 0) {
                    $pdo->prepare("UPDATE workshops SET is_featured = (1 - is_featured), updated_at = NOW() WHERE id = ?")->execute([$wsId]);
                    $success = 'Homepage featured status updated.';
                }
            } elseif ($action === 'update_workshop_status') {
                $wsId = (int)($_POST['workshop_id'] ?? 0);
                $newStatus = trim((string)($_POST['status'] ?? ''));
                $allowed = ['open', 'coming-soon', 'full', 'archived'];
                if ($wsId > 0 && in_array($newStatus, $allowed, true)) {
                    $pdo->prepare("UPDATE workshops SET status = ?, updated_at = NOW() WHERE id = ?")->execute([$newStatus, $wsId]);
                    $success = 'Workshop registration status changed to "' . ucwords(str_replace('-', ' ', $newStatus)) . '".';
                }
            } elseif ($action === 'duplicate_workshop') {
                $wsId = (int)($_POST['workshop_id'] ?? 0);
                if ($wsId > 0) {
                    $st = $pdo->prepare("SELECT * FROM workshops WHERE id = ?");
                    $st->execute([$wsId]);
                    $orig = $st->fetch(PDO::FETCH_ASSOC);
                    if ($orig) {
                        $newSlug = $orig['slug'] . '-copy';
                        $idx = 1;
                        while (true) {
                            $chk = $pdo->prepare("SELECT id FROM workshops WHERE slug = ?");
                            $chk->execute([$newSlug]);
                            if (!$chk->fetch()) break;
                            $idx++;
                            $newSlug = $orig['slug'] . '-copy-' . $idx;
                        }
                        $ins = $pdo->prepare("INSERT INTO workshops (
                            slug, title, subtitle, level, category, mode, duration, schedule_date, location,
                            price, price_label, status, max_seats, image, description, outcomes_json,
                            is_featured, sort_order, is_active
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'coming-soon', ?, ?, ?, ?, 0, ?, 0)");
                        $ins->execute([
                            $newSlug,
                            $orig['title'] . ' (Copy)',
                            $orig['subtitle'],
                            $orig['level'],
                            $orig['category'],
                            $orig['mode'],
                            $orig['duration'],
                            $orig['schedule_date'],
                            $orig['location'],
                            $orig['price'],
                            $orig['price_label'],
                            $orig['max_seats'],
                            $orig['image'],
                            $orig['description'],
                            $orig['outcomes_json'],
                            (int)$orig['sort_order'] + 1
                        ]);
                        $success = 'Workshop duplicated as hidden draft.';
                    }
                }
            } elseif ($action === 'delete_workshop') {
                $wsId = (int)($_POST['workshop_id'] ?? 0);
                if ($wsId > 0) {
                    $bkCheck = $pdo->prepare("SELECT COUNT(*) FROM workshop_bookings WHERE workshop_id = ? AND booking_type = 'booking'");
                    $bkCheck->execute([$wsId]);
                    $bkCount = (int)$bkCheck->fetchColumn();
                    if ($bkCount > 0) {
                        $error = "Cannot delete workshop because {$bkCount} attendee booking(s) exist. Set its status to Archived or remove its bookings first.";
                    } else {
                        $imgRow = $pdo->prepare("SELECT image FROM workshops WHERE id = ?");
                        $imgRow->execute([$wsId]);
                        $imgPath = $imgRow->fetchColumn();

                        $pdo->beginTransaction();
                        $pdo->prepare("DELETE FROM workshop_bookings WHERE workshop_id = ? AND booking_type = 'waitlist'")->execute([$wsId]);
                        $pdo->prepare("DELETE FROM workshops WHERE id = ?")->execute([$wsId]);
                        $pdo->commit();

                        if ($imgPath && strpos($imgPath, 'assets/workshops/') === 0) {
                            $refChk = $pdo->prepare("SELECT COUNT(*) FROM workshops WHERE image = ?");
                            $refChk->execute([$imgPath]);
                            if ((int)$refChk->fetchColumn() === 0) {
                                delete_workshop_image_file($imgPath);
                            }
                        }
                        $success = 'Workshop deleted successfully.';
                    }
                }
            } elseif ($action === 'update_booking_status') {
                $activeTab = 'bookings';
                $bookingId = (int)($_POST['booking_id'] ?? 0);
                $newBookingStatus = trim((string)($_POST['booking_status'] ?? ''));
                if ($bookingId > 0 && in_array($newBookingStatus, ['confirmed', 'pending', 'cancelled'], true)) {
                    $pdo->prepare("UPDATE workshop_bookings SET status = ?, updated_at = NOW() WHERE id = ? AND booking_type = 'booking'")
                        ->execute([$newBookingStatus, $bookingId]);
                    $success = 'Booking status updated to "' . ucfirst($newBookingStatus) . '".';
                }
            } elseif ($action === 'delete_booking') {
                $activeTab = ($_POST['return_tab'] ?? 'bookings') === 'waitlist' ? 'waitlist' : 'bookings';
                $bookingId = (int)($_POST['booking_id'] ?? 0);
                if ($bookingId > 0) {
                    $pdo->prepare("DELETE FROM workshop_bookings WHERE id = ?")->execute([$bookingId]);
                    $success = 'Entry deleted successfully.';
                }
            }
            if ($error === '' && $success !== '' && function_exists('clear_workshops_cache')) {
                clear_workshops_cache();
            }
        } catch (Throwable $e) {
            $error = 'Database error: ' . $e->getMessage();
        }
    }
}

// =========================================================================
// 3. KPI METRICS & FILTERED QUERIES
// =========================================================================
$kpiRow = $pdo->query("SELECT
    (SELECT COUNT(*) FROM workshops) AS total_workshops,
    (SELECT COUNT(*) FROM workshops WHERE is_active = 1 AND status = 'open') AS open_workshops,
    (SELECT COUNT(*) FROM workshop_bookings WHERE booking_type = 'booking' AND status IN ('confirmed', 'pending')) AS total_bookings,
    (SELECT COALESCE(SUM(seats), 0) FROM workshop_bookings WHERE booking_type = 'booking' AND status IN ('confirmed', 'pending')) AS reserved_seats,
    (SELECT COALESCE(SUM(amount_total), 0) FROM workshop_bookings WHERE booking_type = 'booking' AND status IN ('confirmed', 'pending')) AS total_revenue,
    (SELECT COUNT(*) FROM workshop_bookings WHERE booking_type = 'waitlist') AS waitlist_total
")->fetch(PDO::FETCH_ASSOC) ?: [];

$search = trim((string)($_GET['search'] ?? ''));
$statusFilter = trim((string)($_GET['status_filter'] ?? ''));
$workshopFilter = (int)($_GET['workshop_id'] ?? 0);

// Fetch all workshops for dropdowns & table
$wsWhere = [];
$wsParams = [];
if ($activeTab === 'workshops') {
    if ($search !== '') {
        $wsWhere[] = "(w.title LIKE ? OR w.category LIKE ? OR w.level LIKE ? OR w.mode LIKE ?)";
        $wild = "%$search%";
        $wsParams = array_merge($wsParams, [$wild, $wild, $wild, $wild]);
    }
    if ($statusFilter !== '') {
        $wsWhere[] = "w.status = ?";
        $wsParams[] = $statusFilter;
    }
}
$wsWhereSql = !empty($wsWhere) ? 'WHERE ' . implode(' AND ', $wsWhere) : '';

$wsSql = "SELECT w.*,
        COALESCE(SUM(CASE WHEN wb.booking_type = 'booking' AND wb.status IN ('pending', 'confirmed') THEN wb.seats ELSE 0 END), 0) AS booked_seats,
        COALESCE(SUM(CASE WHEN wb.booking_type = 'waitlist' THEN 1 ELSE 0 END), 0) AS waitlist_count
    FROM workshops w
    LEFT JOIN workshop_bookings wb ON wb.workshop_id = w.id
    {$wsWhereSql}
    GROUP BY w.id
    ORDER BY w.sort_order ASC, w.id DESC";
$wsStmt = $pdo->prepare($wsSql);
$wsStmt->execute($wsParams);
$workshopsList = $wsStmt->fetchAll(PDO::FETCH_ASSOC);

$allWorkshopNames = $pdo->query("SELECT id, title FROM workshops ORDER BY sort_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

// Fetch bookings when on bookings tab
$bookingsList = [];
if ($activeTab === 'bookings') {
    $bkWhere = ["wb.booking_type = 'booking'"];
    $bkParams = [];
    if ($workshopFilter > 0) {
        $bkWhere[] = "wb.workshop_id = ?";
        $bkParams[] = $workshopFilter;
    }
    if ($statusFilter !== '') {
        $bkWhere[] = "wb.status = ?";
        $bkParams[] = $statusFilter;
    }
    if ($search !== '') {
        $bkWhere[] = "(wb.booking_ref LIKE ? OR wb.attendee_name LIKE ? OR wb.attendee_email LIKE ? OR wb.attendee_phone LIKE ? OR wb.workshop_title LIKE ?)";
        $wild = "%$search%";
        $bkParams = array_merge($bkParams, [$wild, $wild, $wild, $wild, $wild]);
    }
    $bkStmt = $pdo->prepare("SELECT wb.* FROM workshop_bookings wb WHERE " . implode(' AND ', $bkWhere) . " ORDER BY wb.created_at DESC LIMIT 200");
    $bkStmt->execute($bkParams);
    $bookingsList = $bkStmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fetch waitlist when on waitlist tab
$waitlistRows = [];
if ($activeTab === 'waitlist') {
    $wlWhere = ["wb.booking_type = 'waitlist'"];
    $wlParams = [];
    if ($workshopFilter > 0) {
        $wlWhere[] = "wb.workshop_id = ?";
        $wlParams[] = $workshopFilter;
    }
    if ($search !== '') {
        $wlWhere[] = "(wb.attendee_email LIKE ? OR wb.workshop_title LIKE ? OR wb.booking_ref LIKE ?)";
        $wild = "%$search%";
        $wlParams = array_merge($wlParams, [$wild, $wild, $wild]);
    }
    $wlStmt = $pdo->prepare("SELECT wb.* FROM workshop_bookings wb WHERE " . implode(' AND ', $wlWhere) . " ORDER BY wb.created_at DESC LIMIT 300");
    $wlStmt->execute($wlParams);
    $waitlistRows = $wlStmt->fetchAll(PDO::FETCH_ASSOC);
}

render_admin_header('Workshops & Academy', 'workshops');
?>

<style>
.ws-tabs {
    display: flex;
    gap: 10px;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 22px;
    flex-wrap: wrap;
}
.ws-tab {
    padding: 10px 18px;
    text-decoration: none;
    color: var(--text-muted);
    font-weight: 600;
    font-size: 13.5px;
    border-bottom: 2px solid transparent;
    transition: all 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.ws-tab.active {
    color: var(--gold-dark, #A47B33);
    border-bottom-color: var(--gold, #C7A66A);
}
.ws-tab-count {
    font-size: 11px;
    padding: 2px 8px;
    border-radius: 999px;
    background: rgba(199, 166, 106, 0.16);
    color: var(--text-main);
}
.ws-table-region {
    overflow: auto;
    max-width: 100%;
    container-type: inline-size;
}
.ws-thumb {
    width: 56px;
    height: 44px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid var(--border-color);
}
.ws-seat-bar {
    width: 110px;
    height: 6px;
    background: rgba(140, 118, 107, 0.2);
    border-radius: 999px;
    overflow: hidden;
    margin-top: 5px;
}
.ws-seat-fill {
    height: 100%;
    background: var(--gold, #C7A66A);
}
.ws-inline-select {
    padding: 5px 9px;
    border-radius: 8px;
    border: 1px solid var(--border-color);
    background: var(--bg-main);
    color: var(--text-main);
    font-size: 12px;
    font-weight: 600;
}
</style>

<div class="action-bar" style="margin-bottom:22px;">
    <p style="margin:0; color:var(--text-muted); font-size:13.5px; max-width:660px;">
        Manage live masterclasses, toggle Open vs Coming Soon registration, track seat bookings, and view waitlist leads.
    </p>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="../workshops.php" target="_blank" class="btn btn-outline btn-sm">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/></svg>
            <span>View Public Page</span>
        </a>
        <a href="workshop-editor.php" class="btn btn-primary btn-sm">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
            <span>+ Create Workshop</span>
        </a>
    </div>
</div>

<?php if ($success !== ''): ?>
    <div class="alert alert-success" style="display:flex; justify-content:space-between; align-items:center;">
        <span>✓ <?php echo htmlspecialchars($success); ?></span>
        <button type="button" onclick="this.parentElement.remove()" aria-label="Dismiss message" style="background:none;border:none;color:inherit;cursor:pointer;font-size:16px;">&times;</button>
    </div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="alert alert-danger" style="display:flex; justify-content:space-between; align-items:center;">
        <span>✕ <?php echo htmlspecialchars($error); ?></span>
        <button type="button" onclick="this.parentElement.remove()" aria-label="Dismiss error" style="background:none;border:none;color:inherit;cursor:pointer;font-size:16px;">&times;</button>
    </div>
<?php endif; ?>

<!-- KPI Grid -->
<div class="metrics-grid" style="margin-bottom:24px;">
    <div class="metric-card">
        <div class="metric-info">
            <div class="metric-title">Total Workshops</div>
            <div class="metric-value"><?php echo (int)($kpiRow['total_workshops'] ?? 0); ?></div>
            <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px;">
                <strong style="color:#10B981;"><?php echo (int)($kpiRow['open_workshops'] ?? 0); ?></strong> open for registration
            </div>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-info">
            <div class="metric-title">Confirmed Bookings</div>
            <div class="metric-value"><?php echo (int)($kpiRow['total_bookings'] ?? 0); ?></div>
            <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px;">
                <strong><?php echo (int)($kpiRow['reserved_seats'] ?? 0); ?></strong> total seats reserved
            </div>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-info">
            <div class="metric-title">Workshop Revenue</div>
            <div class="metric-value" style="color:var(--gold-text);">₹<?php echo number_format((float)($kpiRow['total_revenue'] ?? 0), 0); ?></div>
            <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px;">From confirmed &amp; pending seats</div>
        </div>
    </div>
    <div class="metric-card">
        <div class="metric-info">
            <div class="metric-title">Waitlist Leads</div>
            <div class="metric-value"><?php echo (int)($kpiRow['waitlist_total'] ?? 0); ?></div>
            <div style="font-size:11.5px; color:var(--text-muted); margin-top:6px;">Notify Me signups across courses</div>
        </div>
    </div>
</div>

<!-- Navigation Tabs -->
<div class="ws-tabs" role="tablist">
    <a href="workshops.php?tab=workshops" class="ws-tab <?php echo $activeTab === 'workshops' ? 'active' : ''; ?>">
        <span>Masterclasses</span>
        <span class="ws-tab-count"><?php echo (int)($kpiRow['total_workshops'] ?? 0); ?></span>
    </a>
    <a href="workshops.php?tab=bookings" class="ws-tab <?php echo $activeTab === 'bookings' ? 'active' : ''; ?>">
        <span>Seat Bookings</span>
        <span class="ws-tab-count"><?php echo (int)($kpiRow['total_bookings'] ?? 0); ?></span>
    </a>
    <a href="workshops.php?tab=waitlist" class="ws-tab <?php echo $activeTab === 'waitlist' ? 'active' : ''; ?>">
        <span>Waitlist Leads</span>
        <span class="ws-tab-count"><?php echo (int)($kpiRow['waitlist_total'] ?? 0); ?></span>
    </a>
</div>

<div class="card" style="padding:20px;">
    <!-- Filter Bar -->
    <form method="GET" action="workshops.php" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; justify-content:space-between; margin-bottom:18px;">
        <input type="hidden" name="tab" value="<?php echo htmlspecialchars($activeTab); ?>">
        <div style="display:flex; gap:10px; flex-wrap:wrap; flex:1;">
            <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Search title, email, ref, or phone..." style="min-width:220px; padding:8px 12px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-main); color:var(--text-main);">
            <?php if ($activeTab !== 'workshops'): ?>
                <select name="workshop_id" style="padding:8px 12px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-main); color:var(--text-main);">
                    <option value="">All Workshops</option>
                    <?php foreach ($allWorkshopNames as $wn): ?>
                        <option value="<?php echo (int)$wn['id']; ?>" <?php echo $workshopFilter === (int)$wn['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($wn['title']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
            <?php if ($activeTab === 'workshops'): ?>
                <select name="status_filter" style="padding:8px 12px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-main); color:var(--text-main);">
                    <option value="">All Statuses</option>
                    <option value="open" <?php echo $statusFilter === 'open' ? 'selected' : ''; ?>>Open</option>
                    <option value="coming-soon" <?php echo $statusFilter === 'coming-soon' ? 'selected' : ''; ?>>Coming Soon</option>
                    <option value="full" <?php echo $statusFilter === 'full' ? 'selected' : ''; ?>>Full / Sold Out</option>
                    <option value="archived" <?php echo $statusFilter === 'archived' ? 'selected' : ''; ?>>Archived</option>
                </select>
            <?php elseif ($activeTab === 'bookings'): ?>
                <select name="status_filter" style="padding:8px 12px; border:1px solid var(--border-color); border-radius:8px; background:var(--bg-main); color:var(--text-main);">
                    <option value="">All Booking Statuses</option>
                    <option value="confirmed" <?php echo $statusFilter === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                    <option value="pending" <?php echo $statusFilter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="cancelled" <?php echo $statusFilter === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                </select>
            <?php endif; ?>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
            <?php if ($search !== '' || $statusFilter !== '' || $workshopFilter > 0): ?>
                <a href="workshops.php?tab=<?php echo htmlspecialchars($activeTab); ?>" class="btn btn-outline btn-sm">Reset</a>
            <?php endif; ?>
        </div>

        <?php if ($activeTab === 'bookings'): ?>
            <a href="workshops.php?action=export_bookings_csv<?php echo $workshopFilter > 0 ? '&workshop_id=' . $workshopFilter : ''; ?>" class="btn btn-outline btn-sm">Export CSV</a>
        <?php elseif ($activeTab === 'waitlist'): ?>
            <a href="workshops.php?action=export_waitlist_csv<?php echo $workshopFilter > 0 ? '&workshop_id=' . $workshopFilter : ''; ?>" class="btn btn-outline btn-sm">Export Waitlist CSV</a>
        <?php endif; ?>
    </form>

    <?php if ($activeTab === 'workshops'): ?>
        <div tabindex="0" role="region" aria-labelledby="ws-table-caption" class="ws-table-region">
            <table class="data-table" style="width:100%;">
                <caption id="ws-table-caption" style="text-align:left; font-size:12px; color:var(--text-muted); padding-bottom:10px;">Workshops and masterclasses managed in RT Chocos Admin</caption>
                <thead>
                    <tr>
                        <th>Workshop</th>
                        <th>Schedule &amp; Mode</th>
                        <th>Price</th>
                        <th>Seats &amp; Waitlist</th>
                        <th>Registration Status</th>
                        <th>Visibility</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($workshopsList)): ?>
                        <tr><td colspan="7" style="text-align:center; padding:30px; color:var(--text-muted);">No workshops found matching your filter.</td></tr>
                    <?php else: ?>
                        <?php foreach ($workshopsList as $w):
                            $ws = normalize_workshop_row($w);
                            $imgUrl = '../' . ltrim($ws['image'] ?: 'assets/truffle_workshop.png', '/');
                            $maxS = (int)$ws['max_seats'];
                            $bkS = (int)$ws['booked_seats'];
                            $pct = $maxS > 0 ? min(100, (int)round(($bkS / $maxS) * 100)) : 0;
                        ?>
                        <tr>
                            <th>
                                <div style="display:flex; align-items:center; gap:12px;">
                                    <img src="<?php echo htmlspecialchars($imgUrl); ?>" alt="" class="ws-thumb">
                                    <div>
                                        <div style="font-weight:700; color:var(--text-main);">
                                            <?php echo htmlspecialchars($ws['title']); ?>
                                        </div>
                                        <div style="font-size:11.5px; color:var(--text-muted); margin-top:2px;">
                                            <?php echo htmlspecialchars($ws['category']); ?> &bull; <?php echo htmlspecialchars($ws['level']); ?> &bull; <?php echo htmlspecialchars($ws['duration']); ?>
                                        </div>
                                    </div>
                                </div>
                            </th>
                            <td style="font-size:12.5px;">
                                <div style="font-weight:600;"><?php echo htmlspecialchars($ws['mode'] ?: 'Online'); ?></div>
                                <div style="color:var(--text-muted); font-size:11.5px; margin-top:2px;">
                                    <?php echo htmlspecialchars($ws['schedule_date'] ?: 'Date TBA'); ?>
                                </div>
                            </td>
                            <td style="font-weight:700; color:var(--gold-dark, #A47B33);">
                                <?php echo htmlspecialchars($ws['formatted_price']); ?>
                            </td>
                            <td>
                                <div style="font-size:12.5px; font-weight:600;">
                                    <?php echo $maxS > 0 ? "{$bkS} / {$maxS} booked" : "{$bkS} booked (∞)"; ?>
                                </div>
                                <?php if ($maxS > 0): ?>
                                    <div class="ws-seat-bar"><div class="ws-seat-fill" style="width:<?php echo $pct; ?>%;"></div></div>
                                <?php endif; ?>
                                <div style="font-size:11px; color:var(--text-muted); margin-top:4px;">
                                    <a href="workshops.php?tab=waitlist&workshop_id=<?php echo $ws['id']; ?>" style="color:inherit;">
                                        <?php echo $ws['waitlist_count']; ?> on waitlist
                                    </a>
                                </div>
                            </td>
                            <td>
                                <form method="POST" action="workshops.php" style="margin:0;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="update_workshop_status">
                                    <input type="hidden" name="workshop_id" value="<?php echo $ws['id']; ?>">
                                    <select name="status" class="ws-inline-select" onchange="this.form.submit()" aria-label="Change status for <?php echo htmlspecialchars($ws['title']); ?>">
                                        <option value="coming-soon" <?php echo $ws['status'] === 'coming-soon' ? 'selected' : ''; ?>>Coming Soon</option>
                                        <option value="open" <?php echo $ws['status'] === 'open' ? 'selected' : ''; ?>>Open for Booking</option>
                                        <option value="full" <?php echo $ws['status'] === 'full' ? 'selected' : ''; ?>>Sold Out / Full</option>
                                        <option value="archived" <?php echo $ws['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:4px; align-items:flex-start;">
                                    <form method="POST" action="workshops.php" style="margin:0;">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                        <input type="hidden" name="action" value="toggle_active">
                                        <input type="hidden" name="workshop_id" value="<?php echo $ws['id']; ?>">
                                        <button type="submit" class="status-badge <?php echo $ws['is_active'] ? 'published' : 'draft'; ?>" style="border:none; cursor:pointer;">
                                            <?php echo $ws['is_active'] ? 'Visible' : 'Hidden'; ?>
                                        </button>
                                    </form>
                                    <form method="POST" action="workshops.php" style="margin:0;">
                                        <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                        <input type="hidden" name="action" value="toggle_featured">
                                        <input type="hidden" name="workshop_id" value="<?php echo $ws['id']; ?>">
                                        <button type="submit" style="background:none; border:none; padding:0; font-size:11px; cursor:pointer; color:<?php echo $ws['is_featured'] ? 'var(--gold, #C7A66A)' : 'var(--text-muted)'; ?>;">
                                            <?php echo $ws['is_featured'] ? '★ Homepage Featured' : '☆ Not Featured'; ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td style="text-align:right; white-space:nowrap;">
                                <a href="workshop-editor.php?id=<?php echo $ws['id']; ?>" class="btn btn-outline btn-sm">Edit</a>
                                <a href="workshops.php?tab=bookings&workshop_id=<?php echo $ws['id']; ?>" class="btn btn-outline btn-sm">Bookings</a>
                                <form method="POST" action="workshops.php" style="display:inline; margin:0;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="duplicate_workshop">
                                    <input type="hidden" name="workshop_id" value="<?php echo $ws['id']; ?>">
                                    <button type="submit" class="btn btn-outline btn-sm" title="Duplicate Workshop">Copy</button>
                                </form>
                                <form method="POST" action="workshops.php" style="display:inline; margin:0;" onsubmit="return confirm('Delete this workshop permanently?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="delete_workshop">
                                    <input type="hidden" name="workshop_id" value="<?php echo $ws['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php elseif ($activeTab === 'bookings'): ?>
        <div tabindex="0" role="region" aria-labelledby="bk-table-caption" class="ws-table-region">
            <table class="data-table" style="width:100%;">
                <caption id="bk-table-caption" style="text-align:left; font-size:12px; color:var(--text-muted); padding-bottom:10px;">Attendee workshop reservations</caption>
                <thead>
                    <tr>
                        <th>Ref &amp; Date</th>
                        <th>Attendee</th>
                        <th>Workshop</th>
                        <th>Seats &amp; Total</th>
                        <th>Notes</th>
                        <th>Status</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookingsList)): ?>
                        <tr><td colspan="7" style="text-align:center; padding:30px; color:var(--text-muted);">No workshop bookings found yet. Open a workshop's status to accept reservations.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookingsList as $b): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($b['booking_ref']); ?></strong>
                                <div style="font-size:11.5px; color:var(--text-muted);"><?php echo date('d M Y, h:i A', strtotime($b['created_at'])); ?></div>
                            </td>
                            <td>
                                <div style="font-weight:600;"><?php echo htmlspecialchars($b['attendee_name']); ?></div>
                                <div style="font-size:12px;"><a href="mailto:<?php echo htmlspecialchars($b['attendee_email']); ?>"><?php echo htmlspecialchars($b['attendee_email']); ?></a></div>
                                <div style="font-size:11.5px; color:var(--text-muted);"><?php echo htmlspecialchars($b['attendee_phone']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($b['workshop_title']); ?></td>
                            <td>
                                <strong><?php echo (int)$b['seats']; ?> seat(s)</strong>
                                <div style="font-size:12px; color:var(--gold-dark, #A47B33);">₹<?php echo number_format((float)$b['amount_total'], 0); ?></div>
                            </td>
                            <td style="max-width:220px; font-size:12px; color:var(--text-muted);">
                                <?php echo htmlspecialchars($b['notes'] ?: '—'); ?>
                            </td>
                            <td>
                                <form method="POST" action="workshops.php?tab=bookings" style="margin:0;">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="update_booking_status">
                                    <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                                    <select name="booking_status" class="ws-inline-select" onchange="this.form.submit()">
                                        <option value="confirmed" <?php echo $b['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="pending" <?php echo $b['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="cancelled" <?php echo $b['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                </form>
                            </td>
                            <td style="text-align:right;">
                                <form method="POST" action="workshops.php?tab=bookings" style="display:inline;" onsubmit="return confirm('Delete this booking record?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="delete_booking">
                                    <input type="hidden" name="return_tab" value="bookings">
                                    <input type="hidden" name="booking_id" value="<?php echo (int)$b['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    <?php else: ?>
        <div tabindex="0" role="region" aria-labelledby="wl-table-caption" class="ws-table-region">
            <table class="data-table" style="width:100%;">
                <caption id="wl-table-caption" style="text-align:left; font-size:12px; color:var(--text-muted); padding-bottom:10px;">Workshop Notify Me waitlist signups</caption>
                <thead>
                    <tr>
                        <th>Ref</th>
                        <th>Email</th>
                        <th>Workshop</th>
                        <th>Source</th>
                        <th>Joined At</th>
                        <th style="text-align:right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($waitlistRows)): ?>
                        <tr><td colspan="6" style="text-align:center; padding:30px; color:var(--text-muted);">No workshop waitlist leads recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($waitlistRows as $wl): ?>
                        <tr>
                            <td><code><?php echo htmlspecialchars($wl['booking_ref']); ?></code></td>
                            <td>
                                <a href="mailto:<?php echo htmlspecialchars($wl['attendee_email']); ?>?subject=<?php echo rawurlencode('Registrations Opening: ' . $wl['workshop_title']); ?>" style="font-weight:600;">
                                    <?php echo htmlspecialchars($wl['attendee_email']); ?>
                                </a>
                            </td>
                            <td><?php echo htmlspecialchars($wl['workshop_title']); ?></td>
                            <td style="font-size:12px; color:var(--text-muted);"><?php echo htmlspecialchars($wl['notes'] ?: 'Workshop Waitlist'); ?></td>
                            <td style="font-size:12px; color:var(--text-muted);"><?php echo date('d M Y, h:i A', strtotime($wl['created_at'])); ?></td>
                            <td style="text-align:right;">
                                <form method="POST" action="workshops.php?tab=waitlist" style="display:inline;" onsubmit="return confirm('Remove this waitlist lead?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                    <input type="hidden" name="action" value="delete_booking">
                                    <input type="hidden" name="return_tab" value="waitlist">
                                    <input type="hidden" name="booking_id" value="<?php echo (int)$wl['id']; ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php render_admin_footer(); ?>
