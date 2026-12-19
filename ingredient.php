<?php
// ingredient.php — Dedicated Luxury Single Ingredient Innovation Article for RT Chocos Innovation Lab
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
    header('Location: ../innovation-lab.php#ingredient-innovation');
    exit;
}

if (strtolower($slug) === 'alternative-sugars') {
    $pathPrefix = "../";
    $pageTitle = "Alternative Sweeteners — Chocolate R&D Bench | RT Chocos Innovation Lab";
    $pageDescription = "Explore how 10 alternative sweeteners behave in bean-to-bar chocolate and Indian (FSSAI) law — interactive R&D bench sheet, snap testing, sweetness curves, and 2-sweetener synergy mixer by RT Chocos.";
    $pageKeywords = "alternative sweeteners chocolate, sugar-free chocolate India, FSSAI sweeteners chocolate, allulose erythritol monk fruit chocolate, chocolate R&D expert, RT Chocos Innovation Lab";
    $canonicalUrl = "https://www.rtchocos.com/ingredient/alternative-sugars";
    $schemaType = "WebPage";
    $breadcrumbs = [
        ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
        ['name' => 'Innovation Lab', 'item' => 'https://www.rtchocos.com/innovation-lab'],
        ['name' => 'Ingredient Innovation', 'item' => 'https://www.rtchocos.com/innovation-lab#ingredient-innovation'],
        ['name' => 'Alternative Sweeteners', 'item' => $canonicalUrl]
    ];
    define('RT_ALLOW_ALT_SWEETENERS', true);
    include __DIR__ . '/includes/templates/header.php';
    require __DIR__ . '/includes/templates/alternative-sweeteners.php';
    include __DIR__ . '/includes/templates/footer.php';
    exit;
}

$pdo = get_db();
$isAdmin = function_exists('is_admin_logged_in') && is_admin_logged_in();

$stmt = $pdo->prepare("SELECT * FROM lab_ingredient_categories WHERE slug = ? OR (id = ? AND id > 0) LIMIT 1");
$stmt->execute([$slug, is_numeric($slug) ? (int)$slug : 0]);
$ing = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ing || ((int)$ing['is_active'] === 0 && !$isAdmin)) {
    http_response_code(404);
    $pathPrefix = "../";
    if (file_exists(__DIR__ . '/error.php')) {
        include __DIR__ . '/error.php';
    } else {
        echo "<h1>404 — Ingredient Guide Not Found</h1><p><a href='../innovation-lab#ingredient-innovation'>Return to Innovation Lab</a></p>";
    }
    exit;
}
$isAdminPreview = ((int)$ing['is_active'] === 0 && $isAdmin);
$pathPrefix = "../";

$curatedIngSpecs = [
    1 => [
        'taxonomy' => 'Alphonso Mango, Jamun (Black Plum) & Pink Guava',
        'origin' => 'Ratnagiri, Konkan Belt & Allahabad Orchards',
        'chemistry' => 'Natural fruit sweetness, tangy citric and malic acidity, and gentle pectin binding',
        'temperDelta' => 'Requires slow, gentle continuous tempering for surface shine and bloom resistance',
        'pairings' => ['70% Kerala Dark', '55% Malabar Milk', 'Spiced Tropical Ganache']
    ],
    2 => [
        'taxonomy' => 'Malabar Cashews, Mamra Almonds & Chironji Seeds',
        'origin' => 'Malabar Coast, Kashmir Valley & Central India Agroforestry',
        'chemistry' => 'Silky natural monounsaturated nut oils, roasted pyrazines, and velvety mouthfeel',
        'temperDelta' => 'Eutectic softening offset by Beta-V seed crystal stabilization',
        'pairings' => ['Stone-Ground Cashew Praline', 'Roasted Almond Dragees', 'Dark Truffle Fillings']
    ],
    3 => [
        'taxonomy' => 'Artisanal Khandsari Cane Sugar, Palmyra Palm Jaggery & Forest Honey',
        'origin' => 'Western Uttar Pradesh & Southern Tamil Nadu Coastal Groves',
        'chemistry' => 'Warm molasses notes, unbleached sucrose crystals, and rich natural trace minerals',
        'temperDelta' => 'Standard Beta-V Matrix (Moisture Activity Aw strictly under 0.35)',
        'pairings' => ['Single-Origin Dark Cacao', 'Warm Spice Botanical Bars', 'Artisan Caramel Creams']
    ],
    4 => [
        'taxonomy' => 'A2 Vedic Cow Milk, Fresh Kerala Coconut Milk & Stone-Milled Oat Powders',
        'origin' => 'Gujarat Vedic Dairies & Coastal Kerala Agroforestry Groves',
        'chemistry' => 'Creamy medium-chain triglycerides and gentle A2 beta-casein proteins',
        'temperDelta' => '-1.2°C Quick-Melt Palatal Shift for instant silky glide',
        'pairings' => ['Malted Milk Chocolate', 'Vegan White Ganache', 'Creamy Coconut Mousse']
    ],
    5 => [
        'taxonomy' => 'Wayanad Black Pepper, Idukki Green Cardamom & Star Anise',
        'origin' => 'Wayanad High Ranges & Idukki Cardamom Hills (Western Ghats)',
        'chemistry' => 'Warm essential terpene volatiles, piperine notes, and floral cineole esters',
        'temperDelta' => 'Preserves crisp acoustic fracture without altering fat crystallization',
        'pairings' => ['72% High-Tannin Dark', 'Cardamom Sea-Salt Bars', 'Winter Solstice Edition']
    ]
];

$specs = $curatedIngSpecs[$ing['id']] ?? [
    'taxonomy' => 'Indigenous Botanical Cultivar',
    'origin' => 'Native Indian Terroir & Agroforestry',
    'chemistry' => 'Natural Bio-actives & Compatible Lipid Triglycerides',
    'temperDelta' => 'Standard Beta-V Polymorphic Alignment',
    'pairings' => ['Single-Origin Kerala Dark', 'Artisan Milk Chocolate', 'Pastry Ganache']
];

$pageTitle = htmlspecialchars($ing['title']) . " | Ingredient Innovation | RT Chocos Innovation Lab";
$pageDescription = htmlspecialchars(!empty($ing['description']) ? $ing['description'] : 'Exploring regional Indian fruits, nuts, unrefined sugars, and spices in chocolate making.');
$pageKeywords = htmlspecialchars($ing['title']) . ", chocolate R&D expert, Indian chocolate ingredients, chocolate formulation India, RT Chocos Innovation Lab";
$pageImage = $ing['image_path'] ?: 'assets/images/placeholder.jpg';
$pageType = 'article';
$canonicalUrl = "https://www.rtchocos.com/ingredient/" . rawurlencode($ing['slug']);
$breadcrumbs = [
    ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
    ['name' => 'Innovation Lab', 'item' => 'https://www.rtchocos.com/innovation-lab'],
    ['name' => 'Ingredient Innovation', 'item' => 'https://www.rtchocos.com/innovation-lab#ingredient-innovation'],
    ['name' => $ing['title'], 'item' => $canonicalUrl]
];

$relatedStmt = $pdo->prepare("SELECT id, title, slug, image_path, description FROM lab_ingredient_categories WHERE id != ? AND is_active = 1 ORDER BY sort_order ASC, id ASC LIMIT 3");
$relatedStmt->execute([$ing['id']]);
$relatedIngredients = $relatedStmt->fetchAll(PDO::FETCH_ASSOC);

$headings_list = [];
if (!empty($ing['full_content']) && trim($ing['full_content'])) {
    $articleContent = parse_lab_markdown($ing['full_content']);
} else {
    $fullMarkdown = "## Botanical Profile & Indian Terroir\n\n"
        . (!empty($ing['description']) ? $ing['description'] : "Exploring locally grown Indian crops, botanicals, and sweeteners to uncover how their natural volatile notes, moisture dynamics, and texture profile integrate with single-estate cocoa.") . "\n\n";

    $fullMarkdown .= "## Key Varietals & Sourcing Regions\n\n";
    if (!empty($ing['key_varietals'])) {
        $fullMarkdown .= $ing['key_varietals'] . "\n\n";
    } else {
        $fullMarkdown .= "- **Cultivars:** " . ($specs['taxonomy'] ?? 'Artisanal Single-Origin') . "\n"
            . "- **Geographical Terroir:** " . ($specs['origin'] ?? 'Indian Estates') . "\n\n";
    }

    $fullMarkdown .= "## Scientific Behavior & Lipid Interaction\n\n";
    if (!empty($ing['science_behavior'])) {
        $fullMarkdown .= $ing['science_behavior'] . "\n\n";
    } else {
        $fullMarkdown .= "When introduced to stone melangers alongside single-origin cocoa butter, this ingredient exhibits unique biochemical properties:\n\n"
            . "- **Natural Bio-actives & Flavor Volatiles:** " . ($specs['chemistry'] ?? 'Lipid-soluble volatile aromatic compounds') . "\n"
            . "- **Tempering & Crystal Impact:** " . ($specs['temperDelta'] ?? 'Neutral to ±0.4°C tempering variance') . "\n\n";
    }

    $fullMarkdown .= "## Confectionery & Bean-to-Bar Applications\n\n";
    if (!empty($ing['applications'])) {
        $fullMarkdown .= $ing['applications'] . "\n\n";
    } else {
        $fullMarkdown .= "Ideal applications tested inside the RT Chocos research kitchen:\n\n"
            . "- Micro-batch single-origin chocolate inclusion bars\n"
            . "- Stone-ground dairy-free ganaches and silky bonbon fillings\n"
            . "- Artisanal spreads balancing natural lipid eutectic curves\n\n";
    }

    $fullMarkdown .= "## Kitchen Sensory Notes & Recommended Pairings\n\n";
    if (!empty($ing['lab_notes'])) {
        $fullMarkdown .= $ing['lab_notes'] . "\n\n";
    } else {
        $fullMarkdown .= "Our formulation educators recommend balancing this ingredient with:\n\n";
        if (!empty($specs['pairings'])) {
            foreach ($specs['pairings'] as $pairing) {
                $fullMarkdown .= "- **Recommended Pairing:** " . $pairing . "\n";
            }
        } else {
            $fullMarkdown .= "- **Recommended Pairing:** 68% Malabar Single Estate Dark Chocolate\n";
        }
        $fullMarkdown .= "\n";
    }

    $articleContent = parse_lab_markdown($fullMarkdown);
}

$rawImg = !empty($ing['image_path']) ? $ing['image_path'] : 'assets/images/placeholder.jpg';
$resolvedImg = (strpos($rawImg, 'http') === 0 || strpos($rawImg, '/') === 0 || strpos($rawImg, '../') === 0) ? $rawImg : ($pathPrefix . $rawImg);

include 'includes/templates/header.php';
require_once __DIR__ . '/includes/templates/lab-article-layout.php';

echo '<div id="readingProgressBar" style="position:fixed; top:0; left:0; width:0; height:4px; background:var(--gold, #C7A66A); z-index:99999; transition:width 0.1s ease;"></div>';

$relatedHtml = '';
if (!empty($relatedIngredients)) {
    $relatedCards = array_map(function ($ri) {
        return [
            'slug' => $ri['slug'],
            'url_prefix' => 'ingredient/',
            'image_path' => $ri['image_path'],
            'badge' => 'INGREDIENT',
            'badge_color' => 'var(--gold, #C7A66A)',
            'title' => $ri['title'],
            'excerpt' => $ri['description'] ?: '',
            'cta' => 'Explore Guide',
        ];
    }, $relatedIngredients);
    $relatedHtml = '<div style="background:#FAF8F5; border-top:1px solid #EDE7DB; padding:64px 24px; margin-top:40px;"><div style="max-width:1140px; margin:0 auto;">'
        . '<div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:32px; flex-wrap:wrap; gap:16px;">'
        . '<div><span style="font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--gold, #C7A66A); display:block; margin-bottom:4px;">Indigenous Palette</span>'
        . '<h3 style="font-family:\'Playfair Display\', Georgia, serif; font-size:28px; font-weight:700; color:#122217; margin:0;">More Botanical &amp; Ingredient Studies</h3></div>'
        . '<a href="' . $pathPrefix . 'innovation-lab#ingredient-innovation" style="font-size:12px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--gold, #C7A66A); text-decoration:none;">View All Ingredients &rarr;</a>'
        . '</div><div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:28px;">'
        . rt_render_lab_related_cards($relatedCards, $pathPrefix)
        . '</div></div></div>';
}

$labArticle = [
    'preview_notice' => 'This ingredient profile is currently <strong>HIDDEN (Draft)</strong> from public visitors.',
    'edit_href' => 'admin/innovation-lab.php#ingredients',
    'back_href' => 'innovation-lab#ingredient-innovation',
    'cat_badge' => 'INGREDIENT INNOVATION',
    'status_color' => 'green',
    'status_label' => 'SOURCED IN INDIA',
    'title' => $ing['title'],
    'lead_deck' => $ing['description'] ?? '',
    'meta_code' => 'ING #' . (int)$ing['id'],
    'meta_items' => ['Indigenous Terroir Study', '3 min read', 'RT Chocos Kitchen Research'],
    'raw_img' => $rawImg,
    'resolved_img' => $resolvedImg,
    'share_heading' => 'Share Study:',
    'share_title' => $ing['title'] . ' | RT Chocos Ingredient Innovation',
    'author_eyebrow' => 'Ingredient Sourcing & Research',
    'callout_title' => 'Taste These Flavors',
    'callout_desc' => 'Taste how we translate these regional Indian fruits, nuts, sugars, and botanicals into fresh artisanal chocolates.',
    'callout_btn' => 'Explore Our Products',
    'copy_msg' => 'Ingredient link copied to clipboard!',
    'related_inline' => false,
    'related_html' => $relatedHtml,
];

include 'includes/templates/lab-article-layout.php';
include 'includes/templates/footer.php';
?>
