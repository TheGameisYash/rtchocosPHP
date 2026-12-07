<?php
// includes/templates/lab-article-layout.php - Shared luxury editorial layout for Experiment, Failed Batch, and Ingredient articles
// Expects $labArticle config array plus $pathPrefix, $isAdmin, $isAdminPreview, $articleContent, $headings_list.
$blogCssPath = dirname(__DIR__, 2) . '/css/pages/blog-article.css';
$cssPath = dirname(__DIR__, 2) . '/css/pages/lab-article.css';
$jsPath = dirname(__DIR__, 2) . '/js/pages/lab-article.js';
$articleUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'rtchocos.com') . ($_SERVER['REQUEST_URI'] ?? '');
?>
<link rel="stylesheet" href="<?php echo $pathPrefix; ?>css/pages/blog-article.css?v=<?php echo file_exists($blogCssPath) ? filemtime($blogCssPath) : '1'; ?>">
<link rel="stylesheet" href="<?php echo $pathPrefix; ?>css/pages/lab-article.css?v=<?php echo file_exists($cssPath) ? filemtime($cssPath) : '1'; ?>">

<?php if (!empty($isAdminPreview)): ?>
    <div style="background:#1c1511; border-bottom:2px solid var(--gold, #C7A66A); padding:10px 24px; position:sticky; top:0; z-index:9999;">
        <div style="max-width:1200px; margin:0 auto; display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
            <div style="display:flex; align-items:center; gap:10px; color:#f7ede2; font-size:13.5px;">
                <span style="background:#eab308; color:#000; font-size:11px; font-weight:800; text-transform:uppercase; padding:3px 8px; border-radius:20px;">Admin Preview</span>
                <span><?php echo $labArticle['preview_notice']; ?></span>
            </div>
            <a href="<?php echo $pathPrefix . htmlspecialchars($labArticle['edit_href']); ?>" style="background:var(--gold, #C7A66A); color:#111; font-size:12.5px; font-weight:700; padding:6px 14px; border-radius:6px; text-decoration:none;">
                Edit in Admin ↗
            </a>
        </div>
    </div>
<?php endif; ?>

<div id="page-blog-article" class="page active">

  <!-- 1. EDITORIAL HERO (1140px Aligned Grid) -->
  <section class="exp-hero-section">
    <div class="exp-hero-inner">
      <div class="exp-nav-bar">
        <a class="exp-back-btn" href="<?php echo $pathPrefix . htmlspecialchars($labArticle['back_href']); ?>">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
          <span>Back to Innovation Lab</span>
        </a>

        <div class="exp-hero-badges">
          <span class="exp-cat-badge"><?php echo htmlspecialchars($labArticle['cat_badge']); ?></span>
          <span class="exp-status-pill <?php echo htmlspecialchars($labArticle['status_color']); ?>">
            <span class="exp-status-dot <?php echo htmlspecialchars($labArticle['status_color']); ?>"></span>
            <span><?php echo htmlspecialchars($labArticle['status_label']); ?></span>
          </span>
        </div>
      </div>

      <div class="exp-hero-text">
        <h1 class="exp-main-title"><?php echo htmlspecialchars($labArticle['title']); ?></h1>

        <?php if (!empty($labArticle['lead_deck'])): ?>
          <p class="exp-lead-deck"><?php echo htmlspecialchars($labArticle['lead_deck']); ?></p>
        <?php endif; ?>

        <div class="exp-meta-strip">
          <span class="exp-meta-batch"><?php echo htmlspecialchars($labArticle['meta_code']); ?></span>
          <?php foreach ($labArticle['meta_items'] as $metaItem): ?>
            <span class="exp-meta-sep">•</span>
            <span><?php echo htmlspecialchars($metaItem); ?></span>
          <?php endforeach; ?>
          <?php if (!empty($isAdmin)): ?>
            <span class="exp-meta-sep">•</span>
            <a href="<?php echo $pathPrefix . htmlspecialchars($labArticle['edit_href']); ?>" class="exp-admin-link">✏️ Edit in Admin</a>
          <?php endif; ?>
        </div>
      </div>

      <?php if (!empty($labArticle['raw_img'])): ?>
        <div class="exp-hero-cover-frame" onclick="openLightbox('<?php echo htmlspecialchars($labArticle['resolved_img']); ?>')">
          <img id="blog-article-image" src="<?php echo htmlspecialchars($labArticle['resolved_img']); ?>" alt="<?php echo htmlspecialchars($labArticle['title']); ?>" onerror="this.parentElement.style.display='none';" />
          <div class="exp-cover-zoom-hint">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/><line x1="11" y1="8" x2="11" y2="14"/><line x1="8" y1="11" x2="14" y2="11"/></svg>
            <span>Click to expand visual</span>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- 2. ARTICLE SECTION -->
  <div class="section blog-article-section">
    <div class="article-layout-wrapper">
        <main class="article-main-body">
            <div id="blog-article-content">
                <?php echo $articleContent; ?>
            </div>

            <div class="share-container">
                <span class="share-title"><?php echo htmlspecialchars($labArticle['share_heading']); ?></span>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($articleUrl); ?>&text=<?php echo urlencode($labArticle['share_title']); ?>" target="_blank" class="share-btn tw" title="Share on Twitter">Twitter</a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($articleUrl); ?>" target="_blank" class="share-btn fb" title="Share on Facebook">Facebook</a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode($articleUrl); ?>" target="_blank" class="share-btn ln" title="Share on LinkedIn">LinkedIn</a>
                <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($labArticle['share_title'] . ' - ' . $articleUrl); ?>" target="_blank" class="share-btn wa" title="Share via WhatsApp">WhatsApp</a>
                <button type="button" class="share-btn copy" onclick="copyArticleLink()" title="Copy Link">Copy Link</button>
            </div>

            <div style="background:#FAF7F2; border-radius:20px; padding:24px; margin-top:40px; margin-bottom:24px; box-shadow:0 4px 16px rgba(59,42,34,0.06); display:flex; gap:20px; align-items:center; flex-wrap:wrap;">
                <img src="<?php echo $pathPrefix; ?>assets/myphoto.jpg" alt="Aarti Saluja Sahni — founder and expert chocolate educator at RT Chocos India" style="width:90px; height:90px; border-radius:50%; object-fit:cover; border:3px solid #5C4033; flex-shrink:0;">
                <div style="flex:1; min-width:240px;">
                    <span style="font-size:11px; font-weight:600; text-transform:uppercase; color:var(--gold, #C7A66A); letter-spacing:0.08em; display:block; margin-bottom:4px;"><?php echo htmlspecialchars($labArticle['author_eyebrow']); ?></span>
                    <h4 style="font-family:'Cormorant Garamond',serif; font-size:22px; font-weight:700; color:#3B2A22; margin:0 0 8px;">Aarti Saluja Sahni &amp; The RT Chocos Kitchen</h4>
                    <p style="font-family:var(--font-sans, sans-serif); font-size:13.5px; line-height:1.6; color:#5C4033; font-weight:300; margin:0 0 12px;">
                        Certified chocolate educator and formulation researcher testing bean-to-bar boundaries, tropical fat structures, and indigenous Indian botanical pairings.
                    </p>
                    <a href="<?php echo $pathPrefix; ?>innovation-lab" class="btn-outline" style="text-decoration:none; padding:6px 14px; font-size:12px; display:inline-block;">Explore Innovation Lab</a>
                </div>
            </div>
        </main>

        <aside class="article-sidebar" id="tocSidebar">
            <?php if (!empty($headings_list)): ?>
                <div class="toc-box">
                    <div class="toc-title">On this page</div>
                    <ul class="toc-list" id="tocList">
                        <?php foreach ($headings_list as $h): ?>
                            <li class="toc-item <?php echo $h['level'] === 3 ? 'indent-h3' : ''; ?>">
                                <a href="#<?php echo htmlspecialchars($h['slug']); ?>"><?php echo htmlspecialchars($h['text']); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="exp-sidebar-callout">
                <h4><?php echo htmlspecialchars($labArticle['callout_title']); ?></h4>
                <p><?php echo htmlspecialchars($labArticle['callout_desc']); ?></p>
                <a href="<?php echo $pathPrefix; ?>shop">
                    <span><?php echo htmlspecialchars($labArticle['callout_btn']); ?></span>
                    <span>&rarr;</span>
                </a>
            </div>
        </aside>
    </div>

    <?php if (!empty($labArticle['related_inline'])): ?>
        <?php echo $labArticle['related_html']; ?>
    <?php endif; ?>
  </div>

  <?php if (empty($labArticle['related_inline']) && !empty($labArticle['related_html'])): ?>
      <?php echo $labArticle['related_html']; ?>
  <?php endif; ?>
</div>

<div id="lightboxModal" onclick="closeLightbox()">
    <img id="lightboxImg" src="" alt="Enlarged visual">
</div>

<script>window.LAB_COPY_MSG = <?php echo json_encode($labArticle['copy_msg']); ?>;</script>
<script src="<?php echo $pathPrefix; ?>js/pages/lab-article.js?v=<?php echo file_exists($jsPath) ? filemtime($jsPath) : '1'; ?>"></script>
<?php
// Render a reusable related-cards strip used by lab case-study pages
if (!function_exists('rt_render_lab_related_cards')) {
    function rt_render_lab_related_cards(array $cards, $pathPrefix, $fallbackImg = 'assets/images/placeholder.jpg') {
        $html = '';
        foreach ($cards as $c) {
            $relImg = !empty($c['image_path']) ? $c['image_path'] : $fallbackImg;
            $relImgUrl = (strpos($relImg, 'http') === 0 || strpos($relImg, '/') === 0 || strpos($relImg, '../') === 0) ? $relImg : ($pathPrefix . $relImg);
            $relLink = $pathPrefix . $c['url_prefix'] . $c['slug'];
            $html .= '<a href="' . htmlspecialchars($relLink) . '" class="related-card">'
                . '<div style="height:190px; overflow:hidden; background:#ECE4DA;">'
                . '<img src="' . htmlspecialchars($relImgUrl) . '" style="width:100%; height:100%; object-fit:cover;" loading="lazy" onerror="this.src=\'' . $pathPrefix . 'assets/images/placeholder.jpg\';">'
                . '</div>'
                . '<div style="padding:20px; flex:1; display:flex; flex-direction:column;">'
                . '<span style="font-size:10.5px; font-weight:700; text-transform:uppercase; letter-spacing:0.08em; color:' . htmlspecialchars($c['badge_color']) . '; margin-bottom:6px;">' . htmlspecialchars($c['badge']) . '</span>'
                . '<h4 style="font-family:\'Playfair Display\', Georgia, serif; font-size:18px; font-weight:700; color:#122217; margin:0 0 8px; line-height:1.3;">' . htmlspecialchars($c['title']) . '</h4>'
                . '<p style="font-size:13px; color:#5C4033; line-height:1.55; margin:0; flex:1;">' . htmlspecialchars(mb_strimwidth($c['excerpt'] ?: '', 0, 110, '...')) . '</p>'
                . '<div style="margin-top:14px; font-size:11.5px; font-weight:700; color:var(--gold, #C7A66A); display:flex; align-items:center; gap:4px;">'
                . '<span>' . htmlspecialchars($c['cta']) . '</span><span>&rarr;</span>'
                . '</div></div></a>';
        }
        return $html;
    }
}
?>
