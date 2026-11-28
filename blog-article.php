<?php
require_once __DIR__ . '/includes/data/blog-data.php';
require_once __DIR__ . '/includes/core/db.php';
require_once __DIR__ . '/includes/storage/blog-cache.php';
require_once __DIR__ . '/admin/includes/auth.php';

$articleKey = $articleKey ?? ($_GET['slug'] ?? ($_GET['article'] ?? null));

$post = null;
$markdown_content = '';
$isFromDb = false;
$isAdminPreview = false;

// Try to fetch from cache first for fast response, unless admin is logged in previewing drafts
if (isset($articleKey)) {
    $isAdmin = function_exists('is_admin_logged_in') && is_admin_logged_in();
    $cached = !$isAdmin ? get_cached_blog_article($articleKey, 1800) : null;

    if ($cached && !empty($cached['post'])) {
        if (isset($cached['post']['is_published']) && (int)$cached['post']['is_published'] === 0) {
            if ($isAdmin) {
                $isAdminPreview = true;
                $post = $cached['post'];
                $markdown_content = $cached['markdown_content'] ?? '';
                $isFromDb = true;
            } else {
                http_response_code(404);
                $pathPrefix = "../";
                include __DIR__ . '/error.php';
                exit;
            }
        } else {
            $post = $cached['post'];
            $markdown_content = $cached['markdown_content'] ?? '';
            $isFromDb = true;
        }
    } else {
        try {
            $pdo = get_db();
            $stmt = $pdo->prepare("SELECT * FROM blogs WHERE slug = ?");
            $stmt->execute([$articleKey]);
            $dbPost = $stmt->fetch();
            if ($dbPost) {
                // Check visibility / publish state
                if ((int)$dbPost['is_published'] === 0) {
                    if ($isAdmin) {
                        $isAdminPreview = true;
                    } else {
                        // Hidden post requested by public user -> 404 immediately
                        http_response_code(404);
                        $pathPrefix = "../";
                        include __DIR__ . '/error.php';
                        exit;
                    }
                }

                $post = [
                    'id' => (int)$dbPost['id'],
                    'title' => $dbPost['title'],
                    'category' => $dbPost['category'],
                    'date' => date('M Y', strtotime($dbPost['created_at'])),
                    'read' => $dbPost['read_time'] ?: '5 min',
                    'excerpt' => $dbPost['excerpt'],
                    'published' => $dbPost['created_at'],
                    'modified' => $dbPost['updated_at'],
                    'image' => $dbPost['image_path'],
                    'thumbnail' => $dbPost['thumbnail_path'] ?: $dbPost['image_path'],
                    'bodyClass' => $dbPost['body_class'] ?: '',
                    'youtube_url' => $dbPost['youtube_url'],
                    'is_published' => (int)$dbPost['is_published']
                ];
                $markdown_content = $dbPost['content'];
                $isFromDb = true;

                // Cache article if published
                if ((int)$dbPost['is_published'] === 1) {
                    cache_blog_article($articleKey, [
                        'post' => $post,
                        'markdown_content' => $markdown_content
                    ]);
                }
            }
        } catch (Throwable $e) {
            error_log("Database error fetching blog '$articleKey': " . $e->getMessage() . ". Checking cache fallback.");
            $cached = get_cached_blog_article($articleKey);
            if ($cached) {
                $post = $cached['post'];
                $markdown_content = $cached['markdown_content'];
                $isFromDb = true;
            }
        }
    }

    // Increment article views (Analytics) - only once per visitor session to eliminate DB row locking
    if (!empty($post['id']) && empty($_SESSION['viewed_article_' . $post['id']]) && empty($isAdminPreview)) {
        $_SESSION['viewed_article_' . $post['id']] = true;
        try {
            $pdo = get_db();
            $upStmt = $pdo->prepare("UPDATE blogs SET views = views + 1 WHERE id = ?");
            $upStmt->execute([$post['id']]);
        } catch (Throwable $ex) {
            // Non-blocking
        }
    }
}

// Fallback to static blog data array
if (!$post) {
    if (!isset($articleKey) || !isset($BLOGS[$articleKey])) {
        http_response_code(404);
        $pathPrefix = "../";
        include __DIR__ . '/error.php';
        exit;
    }
    $post = $BLOGS[$articleKey];
}

$pageTitle = $post['title'] . " | RT Chocos";
$pageDescription = $post['excerpt'];
$pageImage = $post['image'];
$pageType = 'article';
$bodyClass = $post['bodyClass'] ?? '';
$pathPrefix = "../";

$canonicalUrl = "https://www.rtchocos.com/blog/" . rawurlencode($articleKey);

$breadcrumbs = [
    ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
    ['name' => 'Blog', 'item' => 'https://www.rtchocos.com/blog'],
    ['name' => $post['title'], 'item' => $canonicalUrl]
];

$pageKeywords = htmlspecialchars($post['title']) . ", " . htmlspecialchars($post['category']) . ", Indian chocolate blog, India first chocolate blog, craft chocolate India, cocoa science, bean to bar chocolate India, chocolate academy India, chocolate education, RT Chocos, Aarti Saluja Sahni";

require_once __DIR__ . '/includes/core/markdown.php';

// Load markdown content from file if not loaded from DB
if (!$isFromDb) {
    $markdown_file = __DIR__ . '/content/blog_posts/' . $articleKey . '.md';
    $markdown_content = file_exists($markdown_file) ? file_get_contents($markdown_file) : '';
}

// Fetch related articles (limit 3) - cache-first to save DB connections
$relatedArticles = [];
$cachedRelated = (empty($isAdminPreview) && !empty($articleKey)) ? get_cached_related_articles($articleKey, 1800) : null;
if (is_array($cachedRelated)) {
    $relatedArticles = $cachedRelated;
} else {
    try {
        $pdo = get_db();
        if ($pdo instanceof PDO) {
            $currentId = !empty($post['id']) ? (int)$post['id'] : 0;
            $category = $post['category'] ?? '';
            $stmt = $pdo->prepare("SELECT id, title, slug, category, excerpt, thumbnail_path, created_at FROM blogs WHERE category = ? AND id != ? AND is_published = 1 ORDER BY created_at DESC LIMIT 3");
            $stmt->execute([$category, $currentId]);
            $relatedArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Fallback: If less than 2 category-matched items, grab any recent ones
            if (count($relatedArticles) < 2) {
                $stmt = $pdo->prepare("SELECT id, title, slug, category, excerpt, thumbnail_path, created_at FROM blogs WHERE id != ? AND is_published = 1 ORDER BY created_at DESC LIMIT 3");
                $stmt->execute([$currentId]);
                $relatedArticles = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            if (empty($isAdminPreview) && !empty($articleKey)) {
                cache_related_articles($articleKey, $relatedArticles);
            }
        }
    } catch (Throwable $e) {
        // Offline / DB fallback to stale cache if available
        if (!empty($articleKey)) {
            $staleRelated = get_cached_related_articles($articleKey, PHP_INT_MAX);
            if (is_array($staleRelated)) {
                $relatedArticles = $staleRelated;
            }
        }
    }
}

include __DIR__ . '/includes/templates/header.php';
?>

<!-- Reading Scroll Progress Bar -->
<div id="readingProgressBar" style="position:fixed; top:0; left:0; width:0; height:4px; background:var(--gold, #C7A66A); z-index:99999; transition:width 0.1s ease;"></div>

<link rel="stylesheet" href="<?php echo $pathPrefix; ?>css/pages/blog-article.css?v=<?php echo file_exists(__DIR__ . '/css/pages/blog-article.css') ? filemtime(__DIR__ . '/css/pages/blog-article.css') : '1'; ?>">

<?php if (!empty($isAdminPreview)): ?>
<div class="admin-preview-banner">
    <div class="admin-preview-content">
        <div style="display:flex; align-items:center; gap:10px; flex:1;">
            <span class="admin-preview-badge">Admin Preview Mode</span>
            <span class="admin-preview-text">This article is currently <strong>HIDDEN (Draft)</strong> from the public. Only logged-in administrators can view this page.</span>
        </div>
        <div style="display:flex; align-items:center; gap:8px;">
            <button type="button" onclick="publishThisArticleNow(<?php echo (int)($post['id'] ?? 0); ?>)" class="admin-preview-publish-btn" style="background:#15803d; color:#fff; border:none; border-radius:6px; font-weight:700; font-size:12.5px; padding:6px 14px; cursor:pointer; display:inline-flex; align-items:center; gap:6px; transition:background 0.2s;">
                <span>👁️</span> Make Visible (Publish)
            </button>
            <a href="../admin/blog-editor.php?id=<?php echo (int)($post['id'] ?? 0); ?>" class="admin-preview-edit-btn">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                Edit Article
            </a>
        </div>
    </div>
</div>
<script>window.BLOG_ADMIN_CSRF = <?php echo json_encode(generate_csrf()); ?>;</script>
<?php endif; ?>

<!-- --- BLOG ARTICLE SECTION --- -->
<div id="page-blog-article" class="page active">
  <div class="page-hero blog-page-hero">
    <div class="page-hero-content blog-article-hero-content">
      <a class="back-to-blog-btn" href="/blog">&larr; Back to Blog</a>
      
      <div class="article-hero-text-container" style="max-width: 760px; margin: 0 auto;">
        <!-- Visual Breadcrumbs Trail -->
        <div class="blog-breadcrumbs">
          <a href="/" style="color: inherit; text-decoration: none; opacity: 0.85;">Home</a>
          <span style="margin: 0 6px; opacity: 0.5;">&rsaquo;</span>
          <a href="/blog" style="color: inherit; text-decoration: none; opacity: 0.85;">Blog</a>
          <span style="margin: 0 6px; opacity: 0.5;">&rsaquo;</span>
          <span style="opacity: 0.7; font-weight: 500;"><?php echo htmlspecialchars($post['title']); ?></span>
        </div>

        <div class="article-category-badge" id="blog-article-category"><?php echo htmlspecialchars($post['category']); ?></div>
        <h1 id="blog-article-title" class="fade-up"><?php echo htmlspecialchars($post['title']); ?></h1>
        <p id="blog-article-meta" class="fade-up-d1"><?php echo htmlspecialchars($post['date']); ?> • <?php echo htmlspecialchars($post['read']); ?> read</p>
      </div>

      <?php if (!empty($post['image'])): 
        $heroImg = $post['image'];
        if (strpos($heroImg, 'http://') !== 0 && strpos($heroImg, 'https://') !== 0 && strpos($heroImg, '/') !== 0 && strpos($heroImg, '../') !== 0) {
            $heroImg = $pathPrefix . $heroImg;
        }
      ?>
      <img id="blog-article-image" src="<?php echo htmlspecialchars($heroImg); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';" />
      <div class="blog-article-image-fallback" style="display:none; justify-content:center; align-items:center; width:100%; height:320px; background:linear-gradient(145deg, var(--cream) 0%, var(--cream-dark) 100%); border-radius:12px; margin:24px 0; font-family:'Cormorant Garamond', serif; font-size:28px; font-style:italic; color:var(--brown-light); box-shadow: 0 12px 40px rgba(59, 42, 34, 0.12); border: 1px solid var(--cream-dark);">
          RT Chocos Chocolate Journal
      </div>
      <?php endif; ?>
    </div>
  </div>
  
  <div class="section blog-article-section">
    <div class="article-layout-wrapper">
        <!-- Main body text pane -->
        <div class="article-main-body">
            <!-- YouTube Video Embed -->
            <?php if (!empty($post['youtube_url'])): ?>
                <?php 
                    $ytUrl = $post['youtube_url'];
                    $videoId = null;
                    $regExp = '/^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/';
                    if (preg_match($regExp, $ytUrl, $matches)) {
                        if (isset($matches[2]) && strlen($matches[2]) === 11) {
                            $videoId = $matches[2];
                        }
                    }
                ?>
                <?php if ($videoId): ?>
                    <div class="blog-video-embed" style="margin-bottom: 32px; border-radius:12px; overflow:hidden; position:relative; padding-bottom:56.25%; height:0; box-shadow:0 10px 30px rgba(0,0,0,0.08);">
                        <iframe src="https://www.youtube.com/embed/<?php echo htmlspecialchars($videoId); ?>" 
                                frameborder="0" allowfullscreen
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                style="position:absolute; top:0; left:0; width:100%; height:100%; border:none;">
                        </iframe>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Article Body -->
            <div id="blog-article-content">
              <?php echo parse_markdown($markdown_content); ?>
            </div>
            
            <!-- Social Share Bar -->
            <?php 
                $articleUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'rtchocos.com') . ($_SERVER['REQUEST_URI'] ?? '');
                $shareTitle = $post['title'];
            ?>
            <div class="share-container">
                <span class="share-title">Share Article:</span>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($articleUrl); ?>&text=<?php echo urlencode($shareTitle); ?>" target="_blank" class="share-btn tw" title="Share on Twitter">Twitter</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($articleUrl); ?>" target="_blank" class="share-btn fb" title="Share on Facebook">Facebook</a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($articleUrl); ?>" target="_blank" class="share-btn ln" title="Share on LinkedIn">LinkedIn</a>
                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($shareTitle . ' - ' . $articleUrl); ?>" target="_blank" class="share-btn wa" title="Share via WhatsApp">WhatsApp</a>
                <button type="button" class="share-btn copy" onclick="copyArticleLink()" title="Copy Link">Copy Link</button>
            </div>

            <!-- Author Bio Box (E-E-A-T) -->
            <div style="background:var(--cream); border-radius:20px; padding:24px; margin-top:40px; margin-bottom:24px; box-shadow:0 4px 16px rgba(59,42,34,0.06); display:flex; gap:20px; align-items:center; flex-wrap:wrap;">
                <img src="<?php echo $pathPrefix; ?>assets/myphoto.jpg" alt="Aarti Saluja Sahni — founder and expert chocolate educator at RT Chocos India" style="width:90px; height:90px; border-radius:50%; object-fit:cover; border:3px solid var(--brown-light); flex-shrink:0;">
                <div style="flex:1; min-width:240px;">
                    <span style="font-size:11px; font-weight:600; text-transform:uppercase; color:var(--gold); letter-spacing:0.08em; display:block; margin-bottom:4px;">Written By The Founder</span>
                    <h4 style="font-family:'Cormorant Garamond',serif; font-size:22px; font-weight:700; color:var(--brown); margin:0 0 8px;">Aarti Saluja Sahni</h4>
                    <p style="font-family:var(--font-sans); font-size:13.5px; line-height:1.6; color:var(--brown-light); font-weight:300; margin:0 0 12px;">
                        Aarti is India's first chocolate blogger and a certified chocolate educator with 13+ years of bean-to-bar and cocoa science expertise. She has trained 2,000+ students and consults for craft chocolate brands across India.
                    </p>
                    <a href="<?php echo $pathPrefix; ?>about" class="btn-outline" style="text-decoration:none; padding:6px 14px; font-size:12px; display:inline-block;">About Aarti</a>
                </div>
            </div>

            <!-- Contextual FAQ Block -->
            <?php
            $faqCategory = 'general';
            if (stripos($post['category'], 'Beginner') !== false || stripos($post['category'], 'Business') !== false) {
                $faqCategory = 'courses';
            }
            $faqLimit = 3;
            include __DIR__ . '/includes/components/faq-block.php';
            ?>
            
            <!-- Comments Section -->
            <?php include __DIR__ . '/includes/components/comments.php'; ?>
        </div>

        <!-- Sticky Sidebar Panel (TOC - Server-side Rendered) -->
        <?php 
        global $headings_list;
        if (!empty($headings_list)): ?>
            <aside class="article-sidebar" id="tocSidebar">
                <div class="toc-box">
                    <div class="toc-title">On this page</div>
                    <ul class="toc-list" id="tocList">
                        <?php foreach ($headings_list as $h): ?>
                            <li class="toc-item <?php echo $h['level'] === 3 ? 'indent-h3' : ''; ?>">
                                <a href="#<?php echo $h['slug']; ?>"><?php echo htmlspecialchars($h['text']); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </aside>
        <?php endif; ?>
    </div>

    <!-- Related Articles Section (Bottom Grid) -->
    <?php if (!empty($relatedArticles)): ?>
        <div class="related-articles-section" style="margin-top: 60px; border-top: 1px solid var(--cream-dark); padding-top: 48px;">
            <h3 style="font-family: 'Cormorant Garamond', serif; font-size: 28px; margin-bottom: 24px; color: var(--brown); font-weight: 700;">Related Insights</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(265px, 1fr)); gap: 24px;">
                <?php foreach ($relatedArticles as $rel): 
                    $relThumb = $rel['thumbnail_path'] ?: 'assets/images/placeholder.jpg';
                    $relThumbUrl = $pathPrefix . $relThumb;
                    $relLink = $pathPrefix . "blog/" . $rel['slug'];
                ?>
                    <a href="<?php echo htmlspecialchars($relLink); ?>" class="related-card">
                        <div style="height:180px; overflow:hidden; background:linear-gradient(145deg, var(--cream) 0%, var(--cream-dark) 100%); display:flex; align-items:center; justify-content:center;">
                            <img src="<?php echo htmlspecialchars($relThumbUrl); ?>" style="width:100%; height:100%; object-fit:fill;" loading="lazy" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';">
                            <span style="display:none; font-family:'Cormorant Garamond', serif; font-size:18px; color:var(--brown-light); font-style:italic; text-align:center; padding:15px;">Chocolate Journal</span>
                        </div>
                        <div style="padding: 20px; display:flex; flex-direction:column; flex-grow:1;">
                            <span style="font-size:10px; font-weight:600; text-transform:uppercase; color:var(--gold); margin-bottom:6px;"><?php echo htmlspecialchars($rel['category']); ?></span>
                            <h4 style="font-size:15px; font-weight:600; color:var(--brown); margin-bottom:8px; line-height:1.4;"><?php echo htmlspecialchars($rel['title']); ?></h4>
                            <p style="font-size:13px; color:var(--brown-light); line-height:1.5; margin-bottom:0; display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?php echo htmlspecialchars($rel['excerpt']); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
  </div>
</div>

<!-- Image Lightbox Modal -->
<div id="lightboxModal" onclick="closeLightbox()">
    <img id="lightboxImg" src="" alt="Lightbox Preview">
</div>

<?php
include __DIR__ . '/includes/templates/footer.php';
?>

<script>window.BLOG_ARTICLE_KEY = <?php echo json_encode($articleKey ?? ''); ?>;</script>
<script src="<?php echo $pathPrefix; ?>js/pages/blog-article.js?v=<?php echo file_exists(__DIR__ . '/js/pages/blog-article.js') ? filemtime(__DIR__ . '/js/pages/blog-article.js') : '1'; ?>"></script>
