<?php
// experiment.php — Dedicated Luxury Single Experiment Article for RT Chocos Innovation Lab
require_once __DIR__ . '/includes/core/db.php';
require_once __DIR__ . '/includes/security/lab_gatekeeper.php';
require_once __DIR__ . '/admin/includes/auth.php';
require_once __DIR__ . '/includes/core/lab-markdown.php';

$labAccess = get_innovation_lab_access();
if ($labAccess['is_coming_soon']) {
    header('Location: /innovation-lab.php');
    exit;
}

$slug = trim($_GET['slug'] ?? '');
if (empty($slug)) {
    header('Location: ../innovation-lab.php');
    exit;
}

$pdo = get_db();
$isAdmin = function_exists('is_admin_logged_in') && is_admin_logged_in();

$stmt = $pdo->prepare("SELECT * FROM lab_experiments WHERE slug = ? OR (id = ? AND id > 0) LIMIT 1");
$stmt->execute([$slug, is_numeric($slug) ? (int)$slug : 0]);
$exp = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$exp || ((int)$exp['is_active'] === 0 && !$isAdmin)) {
    http_response_code(404);
    $pathPrefix = "../";
    if (file_exists(__DIR__ . '/error.php')) {
        include __DIR__ . '/error.php';
    } else {
        echo "<h1>404 — Experiment Not Found</h1><p><a href='../innovation-lab'>Return to Innovation Lab</a></p>";
    }
    exit;
}
$isAdminPreview = ((int)$exp['is_active'] === 0 && $isAdmin);

$pathPrefix = "../";
$pageTitle = htmlspecialchars($exp['title']) . " | RT Chocos Innovation Lab";
$pageDescription = htmlspecialchars($exp['description'] ?: 'Active confectionery research and chocolate formulation experiment from the RT Chocos kitchen.');
$pageKeywords = htmlspecialchars($exp['title']) . ", chocolate R&D expert, chocolate formulation experiment, cocoa science India, RT Chocos Innovation Lab";
$pageImage = $exp['image_path'] ?: 'assets/images/placeholder.jpg';
$pageType = 'article';
$canonicalUrl = "https://www.rtchocos.com/experiment/" . rawurlencode($exp['slug']);
$breadcrumbs = [
    ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
    ['name' => 'Innovation Lab', 'item' => 'https://www.rtchocos.com/innovation-lab'],
    ['name' => $exp['title'], 'item' => $canonicalUrl]
];

$relatedStmt = $pdo->prepare("SELECT id, title, slug, category, status_badge, status_color, image_path, description, tags, batch_ref FROM lab_experiments WHERE id != ? AND is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 3");
$relatedStmt->execute([$exp['id']]);
$relatedExperiments = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);

$headings_list = [];
if (!empty($exp['full_content']) && trim($exp['full_content'])) {
    $articleContent = parse_lab_markdown($exp['full_content']);
} else {
    $fallbackMd = '';
    if (!empty($exp['hypothesis']))  $fallbackMd .= "## The Research Objective\n\n" . $exp['hypothesis'] . "\n\n";
    if (!empty($exp['findings']))    $fallbackMd .= "## Sensory Observations & Discoveries\n\n" . $exp['findings'] . "\n\n";
    if (!empty($exp['methodology'])) $fallbackMd .= "## Formulation Methodology & Impact\n\n" . $exp['methodology'] . "\n\n";
    if (!empty($exp['next_steps']))  $fallbackMd .= "## Key Recipe Takeaway & Next Steps\n\n" . $exp['next_steps'] . "\n\n";
    $articleContent = parse_lab_markdown($fallbackMd);
}

$badgeColor = htmlspecialchars($exp['status_color'] ?: 'green');
$batchCode = htmlspecialchars($exp['batch_ref'] ?: ('RT-EXP-0' . $exp['id']));
$rawImg = !empty($exp['image_path']) ? $exp['image_path'] : 'assets/images/placeholder.jpg';
$resolvedImg = (strpos($rawImg, 'http') === 0 || strpos($rawImg, '/') === 0 || strpos($rawImg, '../') === 0) ? $rawImg : ($pathPrefix . $rawImg);

include 'includes/templates/header.php';
require_once __DIR__ . '/includes/templates/lab-article-layout.php';

$relatedHtml = '';
if (!empty($relatedExperiments)) {
    $relatedCards = array_map(function ($rel) {
        return [
            'slug' => $rel['slug'],
            'url_prefix' => 'experiment/',
            'image_path' => $rel['image_path'],
            'badge' => $rel['category'],
            'badge_color' => 'var(--gold, #C7A66A)',
            'title' => $rel['title'],
            'excerpt' => $rel['description'],
            'cta' => 'Read Report',
        ];
    }, $relatedExperiments);
    $relatedHtml = '<div style="margin-top:64px; border-top:1px solid #EDE7DB; padding-top:48px;">'
        . '<div style="display:flex; justify-content:space-between; align-items:baseline; margin-bottom:24px;">'
        . '<h3 style="font-family:\'Cormorant Garamond\', serif; font-size:28px; margin:0; color:#3B2A22; font-weight:700;">More Experiments From the Lab</h3>'
        . '<a href="' . $pathPrefix . 'innovation-lab#currently-in-lab" style="font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--gold, #C7A66A); text-decoration:none;">View All Experiments &rarr;</a>'
        . '</div><div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(265px, 1fr)); gap:24px;">'
        . rt_render_lab_related_cards($relatedCards, $pathPrefix)
        . '</div></div>';
}

$labArticle = [
    'preview_notice' => 'This experiment is currently <strong>HIDDEN (Draft)</strong> from public visitors.',
    'edit_href' => 'admin/experiment-editor.php?id=' . (int)$exp['id'],
    'back_href' => 'innovation-lab',
    'cat_badge' => $exp['category'],
    'status_color' => $badgeColor,
    'status_label' => $exp['status_badge'] ?: 'IN PROGRESS',
    'title' => $exp['title'],
    'lead_deck' => $exp['description'] ?? '',
    'meta_code' => 'Batch #' . $batchCode,
    'meta_items' => ['Logged ' . date('M Y', strtotime($exp['created_at'])), '5 min read', 'RT Chocos Kitchen Research'],
    'raw_img' => $rawImg,
    'resolved_img' => $resolvedImg,
    'share_heading' => 'Share Report:',
    'share_title' => $exp['title'] . ' | RT Chocos Innovation Lab',
    'author_eyebrow' => 'Research & Formulation',
    'callout_title' => 'Curious About Our Chocolate?',
    'callout_desc' => 'Every chocolate bar we craft starts with experiments right here in our Innovation Lab. Taste the outcome in our chocolate shop.',
    'callout_btn' => 'Explore Chocolate Shop',
    'copy_msg' => 'Link copied to clipboard!',
    'related_inline' => true,
    'related_html' => $relatedHtml,
];

include 'includes/templates/lab-article-layout.php';
include 'includes/templates/footer.php';
?>
