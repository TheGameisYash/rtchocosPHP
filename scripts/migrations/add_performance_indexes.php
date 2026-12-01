<?php
// scripts/migrations/add_performance_indexes.php - Add performance indexes to database tables
require_once dirname(__DIR__, 2) . '/includes/core/db.php';

try {
    $pdo = get_db();
    echo "Connected to database successfully.\n";

    $indexes = [
        ['blogs', 'idx_blogs_pub_date', 'CREATE INDEX idx_blogs_pub_date ON blogs (is_published, created_at)'],
        ['blogs', 'idx_blogs_cat', 'CREATE INDEX idx_blogs_cat ON blogs (category)'],
        ['contacts', 'idx_contacts_is_read', 'CREATE INDEX idx_contacts_is_read ON contacts (is_read)'],
        ['orders', 'idx_orders_status', 'CREATE INDEX idx_orders_status ON orders (order_status)'],
        ['orders', 'idx_orders_created', 'CREATE INDEX idx_orders_created ON orders (created_at)'],
        ['comments', 'idx_comments_slug_approved_date', 'CREATE INDEX idx_comments_slug_approved_date ON comments (blog_slug, is_approved, created_at)'],
        ['media', 'idx_media_uploaded_at', 'CREATE INDEX idx_media_uploaded_at ON media (uploaded_at)'],
        ['workshops', 'idx_workshops_featured_sort', 'CREATE INDEX idx_workshops_featured_sort ON workshops (is_active, is_featured, sort_order)']
    ];

    foreach ($indexes as $item) {
        list($table, $indexName, $sql) = $item;
        
        // Check if index already exists
        $checkStmt = $pdo->prepare("SHOW INDEX FROM `$table` WHERE Key_name = ?");
        $checkStmt->execute([$indexName]);
        if ($checkStmt->fetch()) {
            echo "Index '$indexName' on '$table' already exists. Skipping.\n";
            continue;
        }

        try {
            $pdo->exec($sql);
            echo "Successfully created index '$indexName' on '$table'.\n";
        } catch (Exception $ex) {
            echo "Could not create index '$indexName' on '$table': " . $ex->getMessage() . "\n";
        }
    }

    echo "Performance indexing completed.\n";
} catch (Exception $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
