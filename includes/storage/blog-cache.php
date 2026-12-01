<?php
// includes/blog-cache.php - Cache management for blogs fallback

function get_cache_dir() {
    $dir = dirname(__DIR__, 2) . '/data/cache';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
        
        // Add .htaccess to secure cache directory
        $htaccessFile = $dir . '/.htaccess';
        if (!file_exists($htaccessFile)) {
            file_put_contents($htaccessFile, "Deny from all");
        }
    }
    return $dir;
}

function _rt_sanitize_cache_slug($slug) {
    return preg_replace('/[^a-z0-9\-_]/i', '', (string)$slug);
}

function _rt_write_json_cache($filename, $data) {
    try {
        $filePath = get_cache_dir() . '/' . $filename;
        file_put_contents($filePath, json_encode($data, JSON_UNESCAPED_SLASHES));
        return true;
    } catch (Exception $e) {
        error_log("Failed to write cache '$filename': " . $e->getMessage());
        return false;
    }
}

function _rt_read_json_cache($filename, $ttl = 3600) {
    try {
        $filePath = get_cache_dir() . '/' . $filename;
        if (file_exists($filePath) && (time() - filemtime($filePath) < $ttl)) {
            $data = file_get_contents($filePath);
            return json_decode($data, true);
        }
    } catch (Exception $e) {
        error_log("Failed to read cache '$filename': " . $e->getMessage());
    }
    return null;
}

function cache_blog_list($blogs) {
    return _rt_write_json_cache('blogs.json', $blogs);
}

function get_cached_blog_list($ttl = 3600) {
    return _rt_read_json_cache('blogs.json', $ttl);
}

function cache_blog_article($slug, $data) {
    return _rt_write_json_cache('article-' . _rt_sanitize_cache_slug($slug) . '.json', $data);
}

function get_cached_blog_article($slug, $ttl = 3600) {
    return _rt_read_json_cache('article-' . _rt_sanitize_cache_slug($slug) . '.json', $ttl);
}

function cache_related_articles($slug, $articles) {
    return _rt_write_json_cache('related-' . _rt_sanitize_cache_slug($slug) . '.json', $articles);
}

function get_cached_related_articles($slug, $ttl = 1800) {
    return _rt_read_json_cache('related-' . _rt_sanitize_cache_slug($slug) . '.json', $ttl);
}

function cache_blog_comments($slug, $comments) {
    return _rt_write_json_cache('comments-' . _rt_sanitize_cache_slug($slug) . '.json', $comments);
}

function get_cached_blog_comments($slug, $ttl = 1800) {
    return _rt_read_json_cache('comments-' . _rt_sanitize_cache_slug($slug) . '.json', $ttl);
}

function clear_comments_cache($slug = null) {
    if ($slug !== null && $slug !== '') {
        return _rt_delete_cache_glob('comments-' . _rt_sanitize_cache_slug($slug) . '.json');
    }
    return _rt_delete_cache_glob('comments-*.json');
}

function _rt_delete_cache_glob($pattern) {
    try {
        $dir = get_cache_dir();
        $files = glob($dir . '/' . $pattern);
        if ($files) {
            foreach ($files as $f) {
                if (is_file($f)) {
                    @unlink($f);
                }
            }
        }
        return true;
    } catch (Exception $e) {
        error_log("Failed to clear cache '$pattern': " . $e->getMessage());
        return false;
    }
}

function cache_shop_products($products) {
    return _rt_write_json_cache('shop_products.json', $products);
}

function get_cached_shop_products($ttl = 1800) {
    return _rt_read_json_cache('shop_products.json', $ttl);
}

function cache_product_detail($slug, $product) {
    return _rt_write_json_cache('product-' . _rt_sanitize_cache_slug($slug) . '.json', $product);
}

function get_cached_product_detail($slug, $ttl = 1800) {
    return _rt_read_json_cache('product-' . _rt_sanitize_cache_slug($slug) . '.json', $ttl);
}

function clear_catalog_cache($slug = null) {
    _rt_delete_cache_glob('shop_products.json');
    if ($slug !== null && $slug !== '') {
        return _rt_delete_cache_glob('product-' . _rt_sanitize_cache_slug($slug) . '.json');
    }
    return _rt_delete_cache_glob('product-*.json');
}

function cache_public_workshops($key, $workshops) {
    return _rt_write_json_cache('workshops_' . _rt_sanitize_cache_slug($key) . '.json', $workshops);
}

function get_cached_public_workshops($key, $ttl = 1800) {
    return _rt_read_json_cache('workshops_' . _rt_sanitize_cache_slug($key) . '.json', $ttl);
}

function clear_workshops_cache() {
    return _rt_delete_cache_glob('workshops_*.json');
}

function cache_faqs_list($category, $faqs) {
    return _rt_write_json_cache('faqs_' . _rt_sanitize_cache_slug($category) . '.json', $faqs);
}

function get_cached_faqs_list($category, $ttl = 1800) {
    return _rt_read_json_cache('faqs_' . _rt_sanitize_cache_slug($category) . '.json', $ttl);
}

function clear_faqs_cache() {
    return _rt_delete_cache_glob('faqs_*.json');
}

function clear_blog_cache($slug = null) {
    try {
        $dir = get_cache_dir();
        // Clear blog list cache
        $listFile = $dir . '/blogs.json';
        if (file_exists($listFile)) {
            @unlink($listFile);
        }

        // Always clear related-articles caches because new/edited posts can affect other articles
        $relatedFiles = glob($dir . '/related-*.json');
        if ($relatedFiles) {
            foreach ($relatedFiles as $rf) {
                if (is_file($rf)) {
                    @unlink($rf);
                }
            }
        }

        if ($slug !== null) {
            $safeSlug = _rt_sanitize_cache_slug($slug);
            $artFile = $dir . '/article-' . $safeSlug . '.json';
            if (file_exists($artFile)) {
                @unlink($artFile);
            }
        } else {
            // Clear all cached articles
            $files = glob($dir . '/article-*.json');
            if ($files) {
                foreach ($files as $f) {
                    if (is_file($f)) {
                        @unlink($f);
                    }
                }
            }
        }
        return true;
    } catch (Exception $e) {
        error_log("Failed to clear blog cache: " . $e->getMessage());
        return false;
    }
}
?>
