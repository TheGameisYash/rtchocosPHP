<?php
// sitemap.php - Dynamic XML Sitemap Generator
header("Content-Type: application/xml; charset=utf-8");
require_once __DIR__ . '/includes/core/db.php';

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

$baseUrl = rtrim(get_site_setting('site_url', 'https://www.rtchocos.com'), '/') . '/';

// Static pages
$today = date('Y-m-d');
$staticPages = [
    "" => ["priority" => "1.0", "changefreq" => "daily", "lastmod" => $today],
    "about" => ["priority" => "0.8", "changefreq" => "monthly", "lastmod" => $today],
    "workshops" => ["priority" => "0.9", "changefreq" => "weekly", "lastmod" => $today],
    "work-with-us" => ["priority" => "0.9", "changefreq" => "weekly", "lastmod" => $today],
    "shop" => ["priority" => "0.9", "changefreq" => "daily", "lastmod" => $today],
    "blog" => ["priority" => "0.9", "changefreq" => "daily", "lastmod" => $today],
    "chocopedia" => ["priority" => "0.8", "changefreq" => "weekly", "lastmod" => $today],
    "gallery" => ["priority" => "0.8", "changefreq" => "weekly", "lastmod" => $today],
    "faq" => ["priority" => "0.8", "changefreq" => "weekly", "lastmod" => $today],
    "indian-chocolate-brands" => ["priority" => "0.8", "changefreq" => "weekly", "lastmod" => $today],
    "contact" => ["priority" => "0.7", "changefreq" => "monthly", "lastmod" => $today]
];

if (get_site_setting('innovation_lab_mode', 'coming_soon') === 'live') {
    $staticPages["innovation-lab"] = ["priority" => "0.8", "changefreq" => "weekly", "lastmod" => $today];
}

foreach ($staticPages as $page => $meta) {
    echo "  <url>\n";
    echo "    <loc>" . $baseUrl . $page . "</loc>\n";
    echo "    <lastmod>" . $meta['lastmod'] . "</lastmod>\n";
    echo "    <changefreq>" . $meta['changefreq'] . "</changefreq>\n";
    echo "    <priority>" . $meta['priority'] . "</priority>\n";
    echo "  </url>\n";
}

// Blog articles & products
try {
    $pdo = get_db();
    $stmt = $pdo->query("SELECT slug, title, image_path, updated_at FROM blogs WHERE is_published = 1 ORDER BY updated_at DESC");
    $dbBlogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($dbBlogs as $blog) {
        $lastmod = date('Y-m-d', strtotime($blog['updated_at']));
        echo "  <url>\n";
        echo "    <loc>" . $baseUrl . "blog/" . htmlspecialchars($blog['slug']) . "</loc>\n";
        echo "    <lastmod>" . $lastmod . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        if (!empty($blog['image_path'])) {
            $imgUrl = $baseUrl . ltrim($blog['image_path'], '/.');
            echo "    <image:image>\n";
            echo "      <image:loc>" . htmlspecialchars($imgUrl) . "</image:loc>\n";
            echo "      <image:title>" . htmlspecialchars($blog['title']) . "</image:title>\n";
            echo "    </image:image>\n";
        }
        echo "  </url>\n";
    }

    // Dynamic Shop Products
    $pStmt = $pdo->query("SELECT slug, name, image_main, updated_at FROM products WHERE is_active = 1 ORDER BY updated_at DESC");
    $dbProducts = $pStmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($dbProducts as $product) {
        $lastmod = date('Y-m-d', strtotime($product['updated_at']));
        echo "  <url>\n";
        echo "    <loc>" . $baseUrl . "shop/" . htmlspecialchars($product['slug']) . "</loc>\n";
        echo "    <lastmod>" . $lastmod . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        if (!empty($product['image_main'])) {
            $imgUrl = $baseUrl . ltrim($product['image_main'], '/.');
            echo "    <image:image>\n";
            echo "      <image:loc>" . htmlspecialchars($imgUrl) . "</image:loc>\n";
            echo "      <image:title>" . htmlspecialchars($product['name']) . "</image:title>\n";
            echo "    </image:image>\n";
        }
        echo "  </url>\n";
    }

    // Dynamic Innovation Lab Pages (only when live)
    if (get_site_setting('innovation_lab_mode', 'coming_soon') === 'live') {
        $expStmt = $pdo->query("SELECT slug, title, image_path FROM lab_experiments WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
        foreach ($expStmt->fetchAll(PDO::FETCH_ASSOC) as $exp) {
            echo "  <url>\n";
            echo "    <loc>" . $baseUrl . "experiment/" . htmlspecialchars($exp['slug']) . "</loc>\n";
            echo "    <lastmod>" . $today . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.7</priority>\n";
            echo "  </url>\n";
        }
        $failStmt = $pdo->query("SELECT slug FROM lab_failed_batches WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
        foreach ($failStmt->fetchAll(PDO::FETCH_ASSOC) as $fail) {
            echo "  <url>\n";
            echo "    <loc>" . $baseUrl . "failed-batch/" . htmlspecialchars($fail['slug']) . "</loc>\n";
            echo "    <lastmod>" . $today . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.7</priority>\n";
            echo "  </url>\n";
        }
        $ingStmt = $pdo->query("SELECT slug FROM lab_ingredient_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
        foreach ($ingStmt->fetchAll(PDO::FETCH_ASSOC) as $ing) {
            echo "  <url>\n";
            echo "    <loc>" . $baseUrl . "ingredient/" . htmlspecialchars($ing['slug']) . "</loc>\n";
            echo "    <lastmod>" . $today . "</lastmod>\n";
            echo "    <changefreq>monthly</changefreq>\n";
            echo "    <priority>0.7</priority>\n";
            echo "  </url>\n";
        }
    }
} catch (Exception $e) {
    // Database failed fallback: static array
    require_once __DIR__ . '/includes/data/blog-data.php';
    foreach ($BLOGS as $slug => $meta) {
        echo "  <url>\n";
        echo "    <loc>" . $baseUrl . "blog/" . htmlspecialchars($slug) . "</loc>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.8</priority>\n";
        if (!empty($meta['image'])) {
            $imgUrl = $baseUrl . ltrim($meta['image'], '/.');
            echo "    <image:image>\n";
            echo "      <image:loc>" . htmlspecialchars($imgUrl) . "</image:loc>\n";
            echo "      <image:title>" . htmlspecialchars($meta['title']) . "</image:title>\n";
            echo "    </image:image>\n";
        }
        echo "  </url>\n";
    }
}

echo '</urlset>' . "\n";
?>
