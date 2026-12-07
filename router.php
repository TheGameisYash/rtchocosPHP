<?php
// router.php — Dev-only router for PHP built-in server.
// Emulates .htaccess rewrite rules locally for clean URLs, sitemap, blog articles, experiments, failed batches, and ingredients.

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Block direct HTTP access to internal admin include libraries
if (preg_match('#^/admin/includes(?:/|$)#i', $uri)) {
    http_response_code(403);
    exit('Forbidden');
}

// Enforce trailing slash on /admin directory for correct relative path resolution
if ($uri === '/admin') {
    header('Location: /admin/');
    return true;
}

// Enforce trailing slash rules

// Route direct /login and /login.php navigation to admin login
if ($uri === '/login' || $uri === '/login.php') {
    header('Location: /admin/login.php');
    return true;
}

// Route direct index.php navigation to root /
if ($uri === '/index.php') {
    $qs = !empty($_SERVER['QUERY_STRING']) ? ('?' . $_SERVER['QUERY_STRING']) : '';
    header('Location: /' . $qs, true, 301);
    return true;
}

// Legacy API/media endpoint mapping
$legacyEndpointAliases = [
    'api_blogs.php' => 'api/blogs.php',
    'api_cart.php' => 'api/cart.php',
    'api_comments.php' => 'api/comments.php',
    'send_contact.php' => 'api/contact.php',
    'subscribe.php' => 'api/subscribe.php',
    'api_ai.php' => 'api/ai/chat.php',
    'api_generate_class_fact.php' => 'api/ai/class-fact.php',
    'api_generate_insight.php' => 'api/ai/insight.php',
    'api_generate_spotlight.php' => 'api/ai/spotlight.php',
    'blog_image.php' => 'api/media/blog-image.php',
    'product_image.php' => 'api/media/product-image.php',
];

// Route legacy root endpoint requests directly BEFORE extensionless PHP redirects
$uriTrimmed = ltrim($uri, '/');
if (isset($legacyEndpointAliases[$uriTrimmed])) {
    include __DIR__ . '/' . $legacyEndpointAliases[$uriTrimmed];
    return true;
}

// Redirect direct .php GET requests to extensionless (except admin/api/scripts)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('#^/([a-zA-Z0-9_\-]+)\.php$#', $uri, $m)) {
    if (!in_array($m[1], ['test_blog', 'router', 'db_setup']) && !str_starts_with($m[1], 'api_')) {
        $qs = !empty($_SERVER['QUERY_STRING']) ? ('?' . $_SERVER['QUERY_STRING']) : '';
        header('Location: /' . $m[1] . $qs, true, 301);
        return true;
    }
}

// Redirect trailing slash on clean single-segment URLs & aliases (e.g. /blog/, /products/, /academy/ -> /blog, /products, /academy)
if (preg_match('#^/(blog|shop|about|workshops|chocopedia|gallery|contact|innovation-lab|work-with-us|faq|indian-chocolate-brands|products|all-products|academy|classes|masterclasses|journal|the-cacao-journal|cacao-journal|recipes|formulations|work-with-me|consulting|lab|innovation|maintenance)/+$#', $uri, $m)) {
    $qs = !empty($_SERVER['QUERY_STRING']) ? ('?' . $_SERVER['QUERY_STRING']) : '';
    header('Location: /' . $m[1] . $qs, true, 301);
    return true;
}

// Redirect trailing slash on clean detail URLs (e.g. /blog/slug/ -> /blog/slug)
if (preg_match('#^/(blog|shop|product|experiment|lab|failed-batch|case-study|ingredient)/([^/]+)/+$#', $uri, $m)) {
    $qs = !empty($_SERVER['QUERY_STRING']) ? ('?' . $_SERVER['QUERY_STRING']) : '';
    header('Location: /' . $m[1] . '/' . $m[2] . $qs, true, 301);
    return true;
}

// Route clean aliases
if ($uri === '/products' || $uri === '/products/' || $uri === '/all-products') {
    include __DIR__ . '/shop.php';
    return true;
}
if ($uri === '/academy' || $uri === '/academy/' || $uri === '/classes' || $uri === '/masterclasses') {
    include __DIR__ . '/workshops.php';
    return true;
}
if ($uri === '/journal' || $uri === '/journal/' || $uri === '/the-cacao-journal') {
    include __DIR__ . '/blog.php';
    return true;
}
if ($uri === '/recipes' || $uri === '/recipes/' || $uri === '/formulations') {
    include __DIR__ . '/gallery.php';
    return true;
}
if ($uri === '/work-with-me' || $uri === '/consulting') {
    include __DIR__ . '/work-with-us.php';
    return true;
}
if ($uri === '/lab' || $uri === '/lab/' || $uri === '/innovation') {
    include __DIR__ . '/innovation-lab.php';
    return true;
}

// Check Beta Website Lockdown
require_once __DIR__ . '/includes/core/db.php';
require_once __DIR__ . '/includes/security/beta_lock.php';
check_beta_lock();

// Route clean /maintenance URL
if ($uri === '/maintenance' || $uri === '/maintenance/') {
    include __DIR__ . '/maintenance.php';
    return true;
}



// Match the sitemap rewrite
if ($uri === '/sitemap.xml') {
    include __DIR__ . '/sitemap.php';
    return true;
}

// Route /innovation-lab, /experiment, and /lab to innovation-lab.php
if (preg_match('#^/(?:experiment|lab|innovation-lab)/?$#', $uri)) {
    include __DIR__ . '/innovation-lab.php';
    return true;
}

// Route clean experiment URLs: /experiment/{slug} or /lab/{slug}
if (preg_match('#^/(?:experiment|lab)/([^/]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    include __DIR__ . '/experiment.php';
    return true;
}

// Route /failed-batch and /ingredient base URLs to innovation-lab anchors
if (preg_match('#^/failed-batch/?$#', $uri)) {
    header('Location: /innovation-lab#failed-experiments', true, 301);
    return true;
}
if (preg_match('#^/ingredient/?$#', $uri)) {
    header('Location: /innovation-lab#ingredient-innovation', true, 301);
    return true;
}

// Route clean failed batch URLs: /failed-batch/{slug} or /case-study/{slug}
if (preg_match('#^/(?:failed-batch|case-study)/([^/]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    include __DIR__ . '/failed-batch.php';
    return true;
}

// Route clean ingredient URLs: /ingredient/{slug}
if (preg_match('#^/ingredient/([^/]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    include __DIR__ . '/ingredient.php';
    return true;
}

// Serve static files requested from subpaths like /shop/style.css, /product/style.css, /blog/style.css, /experiment/assets/..., /failed-batch/css/...
if (preg_match('#^/(?:shop|product|blog|experiment|lab|failed-batch|case-study|ingredient)/((?:style\.css|favicon\.[a-z]+|(?:css|js|assets|data)/.+))$#', $uri, $m)) {
    $realStaticPath = __DIR__ . '/' . $m[1];
    if (file_exists($realStaticPath)) {
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'svg' => 'image/svg+xml',
            'webp' => 'image/webp',
            'woff2' => 'font/woff2',
            'woff' => 'font/woff',
            'ico' => 'image/x-icon'
        ];
        $ext = strtolower(pathinfo($realStaticPath, PATHINFO_EXTENSION));
        if (isset($mimeTypes[$ext])) {
            header('Content-Type: ' . $mimeTypes[$ext]);
        }
        readfile($realStaticPath);
        return true;
    }
}

// Route API & contact requests from subpaths like /shop/api/cart.php, /blog/api/ai/chat.php, or legacy /blog/api_ai.php
if (preg_match('#^/(?:shop|product|blog|experiment|lab|failed-batch|ingredient)/(api/[a-zA-Z0-9_/\-]+\.php|[a-zA-Z0-9_\-]+\.php)$#', $uri, $m)) {
    $subTarget = $legacyEndpointAliases[$m[1]] ?? $m[1];
    $apiFile = __DIR__ . '/' . $subTarget;
    if (file_exists($apiFile)) {
        include $apiFile;
        return true;
    }
}

// Cart & checkout removed -> redirect cleanly to /shop
if ($uri === '/cart' || $uri === '/cart/' || $uri === '/checkout' || $uri === '/checkout/' || preg_match('#^/(?:shop|blog)/(cart|checkout)\.php$#', $uri)) {
    header('Location: /shop', true, 302);
    return true;
}

// Handle accidental nested /shop/shop/{slug} redirects
if (preg_match('#^/(?:shop|blog)/(?:shop|blog)/([a-zA-Z0-9_\-]+)/?$#', $uri, $m)) {
    header('Location: /shop/' . $m[1], true, 301);
    return true;
}

// Route clean shop product URLs: /shop/{slug} or /product/{slug}
if (preg_match('#^/(?:shop|product)/([a-zA-Z0-9_\-]+)/?$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    include __DIR__ . '/product.php';
    return true;
}

// Route clean blog URLs: /blog/{slug}
if (preg_match('#^/blog/([^/]+)/?$#', $uri, $m)) {
    $articleKey = $m[1];
    include __DIR__ . '/blog-article.php';
    return true;
}

// Route clean listicle URL
if (preg_match('#^/indian-chocolate-brands/?$#', $uri)) {
    include __DIR__ . '/brand-listicle.php';
    return true;
}

// Route physical /blog folder request to blog.php (and /cacao-journal alias)
if ($uri === '/blog' || $uri === '/blog/' || $uri === '/cacao-journal' || $uri === '/cacao-journal/' || $uri === '/cacao-journal.php') {
    include __DIR__ . '/blog.php';
    return true;
}

// Route physical /shop folder request or clean /shop to shop.php
if ($uri === '/shop' || $uri === '/shop/') {
    include __DIR__ . '/shop.php';
    return true;
}

// If it's a real file or directory, serve directly
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Local clean URL mapping (e.g. /about -> about.php, /workshops -> workshops.php, /chocopedia -> chocopedia.php)
if ($uri !== '/' && preg_match('#^/([^/]+)$#', $uri, $m)) {
    $file = __DIR__ . '/' . $m[1] . '.php';
    if (file_exists($file)) {
        include $file;
        return true;
    }
}

// Shop category/main routing: /shop
if (preg_match('#^/shop/?$#', $uri)) {
    include __DIR__ . '/shop.php';
    return true;
}

// Product detail routing: /shop/{slug} → set slug and include product logic
if (preg_match('#^/shop/([^/]+)$#', $uri, $m)) {
    $_GET['slug'] = $m[1];
    include __DIR__ . '/product.php';
    return true;
}

// Route missing blog images to api/media/blog-image.php
if (preg_match('#^/assets/blogs/(.+)$#', $uri, $m)) {
    if (!file_exists(__DIR__ . $uri)) {
        $_GET['file'] = $m[1];
        include __DIR__ . '/api/media/blog-image.php';
        return true;
    }
}

// Route missing product images to api/media/product-image.php
if (preg_match('#^/assets/products/(.+)$#', $uri, $m)) {
    if (!file_exists(__DIR__ . $uri)) {
        $_GET['file'] = $m[1];
        include __DIR__ . '/api/media/product-image.php';
        return true;
    }
}

// Route missing workshop images to api/media/workshop-image.php
if (preg_match('#^/assets/workshops/(.+)$#', $uri, $m)) {
    if (!file_exists(__DIR__ . $uri)) {
        $_GET['file'] = $m[1];
        include __DIR__ . '/api/media/workshop-image.php';
        return true;
    }
}

// Route missing innovation lab images to api/media/lab-image.php
if (preg_match('#^/assets/images/(.+)$#', $uri, $m)) {
    if (!file_exists(__DIR__ . $uri)) {
        $_GET['file'] = $m[1];
        include __DIR__ . '/api/media/lab-image.php';
        return true;
    }
}

// Route missing maintenance images to api/media/maintenance-image.php
if (preg_match('#^/assets/maintenance/(.+)$#', $uri, $m)) {
    if (!file_exists(__DIR__ . $uri)) {
        $_GET['file'] = $m[1];
        include __DIR__ . '/api/media/maintenance-image.php';
        return true;
    }
}

// Route clean listicle URL
if (preg_match('#^/indian-chocolate-brands/?$#', $uri)) {
    include __DIR__ . '/brand-listicle.php';
    return true;
}

// Clean API routing: /api/{endpoint} or /api/{sub/endpoint}.php
if (preg_match('#^/api/([a-zA-Z0-9_/\-]+?)(?:\.php)?$#', $uri, $m)) {
    $apiFile = __DIR__ . '/api/' . $m[1] . '.php';
    if (file_exists($apiFile)) {
        include $apiFile;
        return true;
    }
}

// Return 404 for unknown non-file routes instead of falling back to index.php
if ($uri !== '/' && !file_exists(__DIR__ . $uri)) {
    http_response_code(404);
    echo '404 Not Found';
    return true;
}

// Default: serve the requested URI as-is via the built-in server
return false;
?>
