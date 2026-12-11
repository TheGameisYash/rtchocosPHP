<?php
// failed-batch.php — Dedicated Luxury Single Failed Batch Case Study for RT Chocos Innovation Lab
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
    header('Location: ../innovation-lab.php#failed-experiments');
    exit;
}

$pdo = get_db();
$isAdmin = function_exists('is_admin_logged_in') && is_admin_logged_in();

$stmt = $pdo->prepare("SELECT * FROM lab_failed_batches WHERE slug = ? OR (id = ? AND id > 0) LIMIT 1");
$stmt->execute([$slug, is_numeric($slug) ? (int)$slug : 0]);
$fail = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$fail || ((int)$fail['is_active'] === 0 && !$isAdmin)) {
    http_response_code(404);
    $pathPrefix = "../";
    if (file_exists(__DIR__ . '/error.php')) {
        include __DIR__ . '/error.php';
    } else {
        echo "<h1>404 — Case Study Not Found</h1><p><a href='../innovation-lab#failed-experiments'>Return to Innovation Lab</a></p>";
    }
    exit;
}
$isAdminPreview = ((int)$fail['is_active'] === 0 && $isAdmin);
$pathPrefix = "../";

$curatedFailSpecs = [
    1 => [
        'batchRef' => 'FAIL-POSTMORTEM-01 · GUAVA-TRIAL',
        'defectMode' => 'Fruit Flavor Loss & Lipid Moisture Seizure',
        'trialScale' => '25 kg Pilot Melanger Run',
        'criticalMoisture' => 'Moisture reached 0.58 Aw (Target: under 0.35 Aw)',
        'viscosityImpact' => 'Chocolate mass thickened heavily during final stone-milling',
        'correctiveChecklist' => [
            'Cocoa Butter Barrier Coating: Lightly atomize all freeze-dried fruit inclusions with tempered cocoa butter before stone refining so delicate volatile aroma compounds remain trapped.',
            'Controlled Melanging Temperature: Maintain granite mill friction heat strictly under 38°C to prevent volatile citrus and terpene ester evaporation.',
            'Karl Fischer Pre-Inclusion Titration: Test every batch of dehydrated fruit to verify moisture activity (Aw < 0.32) before introducing into lipid mass.'
        ]
    ]
];

$failSpecs = $curatedFailSpecs[$fail['id']] ?? [
    'batchRef' => 'FAIL-CASE-0' . $fail['id'],
    'correctiveChecklist' => [
        'Formulation revision: Adjust solid-to-lipid ratio before initial melanging.',
        'Thermal discipline: Re-calibrate tempering curve parameters.',
        'Sensory sign-off: Conduct accelerated stability testing.'
    ]
];

$pageTitle = htmlspecialchars($fail['title']) . " | Failed Batch Case Study | RT Chocos Innovation Lab";
$pageDescription = htmlspecialchars(!empty($fail['what_happened']) ? $fail['what_happened'] : 'A transparent behind-the-scenes laboratory case study on what went wrong and how we fixed it.');
$pageKeywords = htmlspecialchars($fail['title']) . ", chocolate R&D expert, chocolate troubleshooting, fat bloom case study, chocolate formulation R&D, RT Chocos";
$pageImage = $fail['image_path'] ?: 'assets/images/lab-failed-batch.jpg';
$pageType = 'article';
$canonicalUrl = "https://www.rtchocos.com/failed-batch/" . rawurlencode($fail['slug']);
$breadcrumbs = [
    ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
    ['name' => 'Innovation Lab', 'item' => 'https://www.rtchocos.com/innovation-lab'],
    ['name' => 'Failed Batches', 'item' => 'https://www.rtchocos.com/innovation-lab#failed-experiments'],
    ['name' => $fail['title'], 'item' => $canonicalUrl]
];

$relatedStmt = $pdo->prepare("SELECT id, title, slug, badge_label, image_path, hypothesis, what_happened FROM lab_failed_batches WHERE id != ? AND is_active = 1 ORDER BY sort_order ASC, id DESC LIMIT 3");
$relatedStmt->execute([$fail['id']]);
$relatedFailures = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);

$extraExp = [];
if (count($relatedFailures) < 3) {
    $needed = 3 - count($relatedFailures);
    $extraExp = $pdo->query("SELECT id, title, slug, category, status_badge, status_color, image_path, description FROM lab_experiments WHERE is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT " . (int)$needed)->fetchAll(PDO::FETCH_ASSOC);
}

$headings_list = [];
if (!empty($fail['full_content']) && trim($fail['full_content'])) {
    $articleContent = parse_lab_markdown($fail['full_content']);
} else {
    $fullMarkdown = "## The Research Hypothesis\n\n"
        . (!empty($fail['hypothesis']) ? $fail['hypothesis'] : "We set out to formulate an ambitious batch testing novel fruit, fat, or botanical interactions in artisanal single-origin chocolate.") . "\n\n"
        . "## What Went Wrong (The Anomaly)\n\n"
        . (!empty($fail['what_happened']) ? $fail['what_happened'] : "During processing and stone-refining, unexpected rheological changes and sensory breakdown were recorded.") . "\n\n"
        . "## Why It Happened (The Chocolate Chemistry)\n\n"
        . (!empty($fail['why_it_happened']) ? $fail['why_it_happened'] : "Analysis indicated lipid-phase moisture migration and particle surface energy changes.") . "\n\n"
        . "## The Breakthrough & What We Learned\n\n"
        . (!empty($fail['what_next']) ? $fail['what_next'] : "Through careful adjustments, we transformed this laboratory failure into an actionable recipe standard.") . "\n\n";

    if (!empty($fail['full_story']) && trim($fail['full_story'])) {
        $fullMarkdown .= "## Behind the Scenes: Field Notes & Full Story\n\n" . $fail['full_story'] . "\n\n";
    }
    if (!empty($failSpecs['correctiveChecklist'])) {
        $fullMarkdown .= "## Preventative Protocols & Future Batch Standards\n\n";
        foreach ($failSpecs['correctiveChecklist'] as $rule) {
            $fullMarkdown .= "- **Standard Operating Rule:** " . $rule . "\n";
        }
        $fullMarkdown .= "\n";
    }
    $articleContent = parse_lab_markdown($fullMarkdown);
}

$caseCode = htmlspecialchars($failSpecs['batchRef'] ?? ('FAIL-CASE-0' . $fail['id']));
$rawImg = !empty($fail['image_path']) ? $fail['image_path'] : 'assets/images/lab-failed-batch.jpg';
$resolvedImg = (strpos($rawImg, 'http') === 0 || strpos($rawImg, '/') === 0 || strpos($rawImg, '../') === 0) ? $rawImg : ($pathPrefix . $rawImg);

include 'includes/templates/header.php';
require_once __DIR__ . '/includes/templates/lab-article-layout.php';

echo '<div id="readingProgressBar" style="position:fixed; top:0; left:0; width:0; height:4px; background:var(--gold, #C7A66A); z-index:99999; transition:width 0.1s ease;"></div>';

$cards = [];
foreach ($relatedFailures as $rf) {
    $cards[] = [
        'slug' => $rf['slug'],
        'url_prefix' => 'failed-batch/',
        'image_path' => !empty($rf['image_path']) ? $rf['image_path'] : 'assets/images/lab-failed-batch.jpg',
        'badge' => 'CASE STUDY',
        'badge_color' => '#B45309',
        'title' => $rf['title'],
        'excerpt' => $rf['hypothesis'] ?: '',
        'cta' => 'Read Case Study',
    ];
}
foreach ($extraExp as $ee) {
    $cards[] = [
        'slug' => $ee['slug'],
        'url_prefix' => 'experiment/',
        'image_path' => $ee['image_path'],
        'badge' => $ee['category'],
        'badge_color' => 'var(--gold, #C7A66A)',
        'title' => $ee['title'],
        'excerpt' => $ee['description'] ?: '',
        'cta' => 'Explore Experiment',
    ];
}

$relatedHtml = '';
if (!empty($cards)) {
    $relatedHtml = '<div style="background:#FAF8F5; border-top:1px solid #EDE7DB; padding:64px 24px; margin-top:40px;"><div style="max-width:1140px; margin:0 auto;">'
        . '<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:32px; flex-wrap:wrap; gap:16px;">'
        . '<div><span style="font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--gold, #C7A66A); display:block; margin-bottom:4px;">Scientific Continuity</span>'
        . '<h3 style="font-family:\'Playfair Display\', Georgia, serif; font-size:28px; font-weight:700; color:#122217; margin:0;">More Lab Case Studies &amp; Research</h3></div>'
        . '<a href="' . $pathPrefix . 'innovation-lab#failed-experiments" style="font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--gold, #C7A66A); text-decoration:none;">View All In Lab &rarr;</a>'
        . '</div><div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:28px;">'
        . rt_render_lab_related_cards($cards, $pathPrefix, 'assets/images/lab-failed-batch.jpg')
        . '</div></div></div>';
}

$labArticle = [
    'preview_notice' => 'This case study is currently <strong>HIDDEN (Draft)</strong> from public visitors.',
    'edit_href' => 'admin/innovation-lab.php#failed-batches',
    'back_href' => 'innovation-lab#failed-experiments',
    'cat_badge' => 'FAILED BATCH CASE STUDY',
    'status_color' => 'fail-amber',
    'status_label' => $fail['badge_label'] ?: 'LESSON LEARNED',
    'title' => $fail['title'],
    'lead_deck' => !empty($fail['hypothesis']) ? trim(strip_tags($fail['hypothesis'])) : '',
    'meta_code' => '#' . $caseCode,
    'meta_items' => ['Logged ' . date('M Y', strtotime($fail['created_at'])), '4 min read', 'RT Chocos Kitchen Post-Mortem'],
    'raw_img' => $rawImg,
    'resolved_img' => $resolvedImg,
    'share_heading' => 'Share Case Study:',
    'share_title' => $fail['title'] . ' | RT Chocos Innovation Lab',
    'author_eyebrow' => 'Research & Post-Mortem Formulation',
    'callout_title' => 'Taste Tested Recipes',
    'callout_desc' => 'Every breakthrough from our failed batches directly powers the artisanal bars in our products collection.',
    'callout_btn' => 'Explore Our Products',
    'copy_msg' => 'Case study link copied to clipboard!',
    'related_inline' => false,
    'related_html' => $relatedHtml,
];

include 'includes/templates/lab-article-layout.php';
include 'includes/templates/footer.php';
?>
