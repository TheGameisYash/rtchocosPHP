<?php
// innovation-lab.php - RT Chocos Innovation Lab Experience
$pathPrefix = "";
$isHome = false;
$pageTitle = "Chocolate Innovation Lab & R&D Experiments | RT Chocos India";
$pageDescription = "Inside RT Chocos' chocolate R&D lab in India: live formulation experiments, failed batch diagnostics, Indian cacao ingredients, and clean-label food science.";
$pageKeywords = "chocolate R&D expert, chocolate innovation lab India, chocolate formulation research, cocoa science experiments, failed batch chocolate diagnostics, RT Chocos";
$canonicalUrl = "https://www.rtchocos.com/innovation-lab";
$schemaType = "CollectionPage";
$breadcrumbs = [
    ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
    ['name' => 'Innovation Lab', 'item' => $canonicalUrl]
];

require_once __DIR__ . '/includes/core/db.php';
require_once __DIR__ . '/includes/security/lab_gatekeeper.php';

// Check Innovation Lab status & permissions
$labAccess = get_innovation_lab_access();

if ($labAccess['is_coming_soon']) {
    $pageTitle = "Innovation Lab — Coming Soon | RT Chocos";
    $pageDescription = "RT Chocos Chocolate Innovation Lab is currently in research and development. Join our priority waitlist to receive our inaugural formulation dispatch.";
    include 'includes/templates/header.php';
    ?>
    <link rel="stylesheet" href="css/pages/innovation-lab-coming-soon.css?v=<?php echo filemtime(__DIR__ . '/css/pages/innovation-lab-coming-soon.css'); ?>">

    <?php if ($labAccess['simulating_public']): ?>
    <div style="background: #11281A; border-bottom: 2px solid #E5B358; color: #FFFFFF; padding: 10px 20px; font-size: 13px; text-align: center; display: flex; align-items: center; justify-content: center; gap: 14px; position: sticky; top: 0; z-index: 999999;">
        <span>👁️ <strong>Simulating Public Visitor View:</strong> You are viewing the Coming Soon waitlist screen.</span>
        <a href="innovation-lab?preview=1" style="background: #E5B358; color: #07150E; padding: 4px 12px; border-radius: 4px; text-decoration: none; font-weight: 700; font-size: 12px;">Switch Back to Live Dev Page ↗</a>
    </div>
    <?php endif; ?>

    <main class="lab-cs-page">
      <div class="lab-cs-glow"></div>
      <div class="lab-cs-container">
        <!-- Floating Atelier Badge -->
        <div class="lab-cs-badge">
          <span class="lab-cs-pulse"></span>
          <span>Innovation Lab &middot; Coming Soon</span>
        </div>

        <!-- Headline & Narrative -->
        <h1 class="lab-cs-title">Crafting the Future of <em>Chocolate</em></h1>
        <p class="lab-cs-desc">
          We are developing new recipes, unique flavor pairings, and experimental creations. Our innovation space will open soon.
        </p>

        <!-- Early Access Notification Card -->
        <div class="lab-cs-waitlist-card">
          <div class="lab-cs-card-header">
            <h3 class="lab-cs-card-title">Be the first to know</h3>
            <p class="lab-cs-card-subtitle">
              Leave your email to be notified as soon as the Innovation Lab opens.
            </p>
          </div>

          <form id="labWaitlistForm" class="lab-cs-form" method="POST" action="api/subscribe.php">
            <?php require_once __DIR__ . '/includes/security/form_shield.php'; echo rt_form_shield_fields('subscribe'); ?>
            <input type="email" name="email" id="waitlistEmail" placeholder="Enter your email address..." required class="lab-cs-input" autocomplete="email" />
            <input type="hidden" name="source" value="Innovation Lab Waitlist" />
            <button type="submit" id="waitlistBtn" class="lab-cs-btn">
              <span>Notify Me</span>
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
            </button>
          </form>

          <div id="waitlistFeedback" class="lab-cs-feedback"></div>
        </div>

        <!-- Navigation Links for Continued Exploration -->
        <div class="lab-cs-links">
          <a href="shop" class="lab-cs-link-btn">
            <span>Explore Chocolates</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="workshops" class="lab-cs-link-btn">
            <span>View Workshops</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="blog" class="lab-cs-link-btn">
            <span>Read The Journal</span>
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
        </div>
      </div>
    </main>

    <script src="js/pages/innovation-lab-waitlist.js?v=<?php echo file_exists(__DIR__ . '/js/pages/innovation-lab-waitlist.js') ? filemtime(__DIR__ . '/js/pages/innovation-lab-waitlist.js') : '1'; ?>"></script>
    <?php
    include 'includes/templates/footer.php';
    exit;
}

// Fetch dynamic data from database
try {
    $pdo = get_db();

    // 1. Dynamic Site & Section Settings
    // Helper to safely load existing image or fallback
    function getSafeLabImg($path, $fallback) {
        $clean = trim((string)$path);
        if (!empty($clean) && file_exists(__DIR__ . '/' . $clean)) {
            return $clean;
        }
        return $fallback;
    }

    // Helper to extract a short, clean description snippet for preview cards (strips HTML and lists)
    function getLabCardSnippet($text, $maxLength = 110) {
        if (empty($text)) return '';
        $clean = trim(strip_tags(html_entity_decode((string)$text, ENT_QUOTES, 'UTF-8')));
        $clean = preg_replace('/\s+/', ' ', $clean);
        if (preg_match('/^([^.!?]+[.!?])/u', $clean, $m)) {
            $sentence = trim($m[1]);
            if (mb_strlen($sentence) >= 15 && mb_strlen($sentence) <= $maxLength) {
                return htmlspecialchars($sentence, ENT_QUOTES, 'UTF-8');
            }
        }
        if (mb_strlen($clean) > $maxLength) {
            $truncated = mb_substr($clean, 0, $maxLength);
            $lastSpace = mb_strrpos($truncated, ' ');
            if ($lastSpace !== false && $lastSpace > 40) {
                $truncated = mb_substr($truncated, 0, $lastSpace);
            }
            return htmlspecialchars(rtrim($truncated, ' .,;-') . '...', ENT_QUOTES, 'UTF-8');
        }
        return htmlspecialchars($clean, ENT_QUOTES, 'UTF-8');
    }

    $heroEyebrow = trim((string)get_site_setting('lab_hero_eyebrow', '')) ?: 'IDEAS · EXPERIMENTS · REAL TASTE';
    $heroTitle = trim((string)get_site_setting('lab_hero_title', '')) ?: 'Innovation Lab';
    $heroSubtitle = trim((string)get_site_setting('lab_hero_subtitle', '')) ?: 'Our creative kitchen where we test fresh ideas, local ingredients, and better ways to make honest chocolate.';
    $heroCtaText = trim((string)get_site_setting('lab_hero_cta_text', '')) ?: 'STEP INTO THE LAB';
    $heroCtaText = preg_replace('/(\s*[→→]|\s*&rarr;)+$/u', '', $heroCtaText);
    $heroCtaLink = trim((string)get_site_setting('lab_hero_cta_link', '')) ?: '#currently-in-lab';
    $stickyNoteText = trim((string)get_site_setting('lab_sticky_note', '')) ?: "Better Ingredients\nBigger Questions\nBrighter Chocolate";
    $heroImage = getSafeLabImg(get_site_setting('lab_hero_image', ''), 'assets/images/lab-hero.jpg');

    $whatIfEyebrow = trim((string)get_site_setting('lab_what_if_eyebrow', '')) ?: 'IDEAS WE ARE TESTING NEXT.';
    $whatIfHeading = trim((string)get_site_setting('lab_what_if_heading', '')) ?: 'What if?';
    $whatIfImage = getSafeLabImg(get_site_setting('lab_what_if_image', ''), 'assets/images/lab-what-if.jpg');

    $failedEyebrow = trim((string)get_site_setting('lab_failed_batch_eyebrow', '')) ?: 'WHEN THINGS GO WRONG, WE LEARN.';
    $failedHeading = trim((string)get_site_setting('lab_failed_batch_heading', '')) ?: 'From a Failed Batch to a New Idea';

    $ingredientEyebrow = trim((string)get_site_setting('lab_ingredient_eyebrow', '')) ?: 'LOCAL INGREDIENTS. FRESH FLAVORS. NEW IDEAS.';
    $ingredientHeading = trim((string)get_site_setting('lab_ingredient_heading', '')) ?: 'Ingredient Innovation';

    $futureEyebrow = trim((string)get_site_setting('lab_future_eyebrow', '')) ?: 'BIGGER DREAMS. BETTER CHOCOLATE.';
    $futureHeading = trim((string)get_site_setting('lab_future_heading', '')) ?: 'Future of Chocolate';
    $futureText = trim((string)get_site_setting('lab_future_text', '')) ?: 'Exploring sustainable ideas that support cocoa farmers, care for our soil, and bring clean, honest chocolate to everyone.';
    $futureCtaText = trim((string)get_site_setting('lab_future_cta_text', '')) ?: 'EXPLORE FUTURE IDEAS';
    $futureCtaText = preg_replace('/(\s*[→→]|\s*&rarr;)+$/u', '', $futureCtaText);
    $futureCtaLink = trim((string)get_site_setting('lab_future_cta_link', '')) ?: '#future-ideas';
    $futureImage = getSafeLabImg(get_site_setting('lab_future_image', ''), 'assets/images/lab-future.jpg');

    // 2. Query Experiments
    $experimentsStmt = $pdo->query("SELECT * FROM lab_experiments WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    $experiments = $experimentsStmt->fetchAll(PDO::FETCH_ASSOC);

    // 3. Query Failed Batches (Featured first)
    $failedStmt = $pdo->query("SELECT * FROM lab_failed_batches WHERE is_active = 1 ORDER BY is_featured DESC, sort_order ASC, id DESC");
    $failedBatches = $failedStmt->fetchAll(PDO::FETCH_ASSOC);
    $primaryFailed = !empty($failedBatches) ? $failedBatches[0] : null;

    // 4. Query What-If Questions
    $whatIfStmt = $pdo->query("SELECT * FROM lab_what_if_questions WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    $whatIfQuestions = $whatIfStmt->fetchAll(PDO::FETCH_ASSOC);

    // 5. Query Ingredient Categories
    $ingredientsStmt = $pdo->query("SELECT * FROM lab_ingredient_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    $ingredientCategories = $ingredientsStmt->fetchAll(PDO::FETCH_ASSOC);

    // 6. Query Future Pillars
    $pillarsStmt = $pdo->query("SELECT * FROM lab_future_pillars WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
    $futurePillars = $pillarsStmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    // Graceful fallback if database connection has temporary issue
    $experiments = [];
    $failedBatches = [];
    $primaryFailed = null;
    $whatIfQuestions = [];
    $ingredientCategories = [];
    $futurePillars = [];
}

include 'includes/templates/header.php';
?>
<link rel="stylesheet" href="css/pages/innovation-lab.css?v=<?php echo filemtime(__DIR__ . '/css/pages/innovation-lab.css'); ?>">
<?php if ($labAccess['is_preview_active']): ?>
<link rel="stylesheet" href="css/pages/innovation-lab-coming-soon.css?v=<?php echo filemtime(__DIR__ . '/css/pages/innovation-lab-coming-soon.css'); ?>">
<!-- Admin Floating Live Preview Mode Bar -->
<div class="lab-admin-preview-bar">
  <div class="lab-preview-container">
    <div class="lab-preview-left">
      <span class="preview-mode-pill">🔬 ADMIN PREVIEW ACTIVE</span>
      <span class="preview-mode-desc">The Innovation Lab is set to <strong>Coming Soon</strong> for public visitors. You are seeing the live development page because you are authorized.</span>
    </div>
    <div class="lab-preview-right">
      <a href="admin/innovation-lab.php" target="_blank" class="preview-nav-btn">Innovation CMS ↗</a>
      <a href="admin/settings.php" target="_blank" class="preview-nav-btn">Site Settings ↗</a>
      <a href="innovation-lab?view_as=public" class="preview-nav-btn preview-nav-btn-highlight" title="Simulate what public visitors see">View Public Screen 👁️</a>
    </div>
  </div>
</div>
<?php endif; ?>

<!-- Master Innovation Lab Page Container -->
<div class="lab-page-wrapper">

  <!-- =================================================================
       1. HERO SECTION
       ================================================================= -->
  <section class="lab-hero" id="lab-hero">
    <div class="lab-hero-left">
      <div class="lab-eyebrow">
        <span><?php echo htmlspecialchars($heroEyebrow); ?></span>
      </div>
      <h1 class="lab-hero-title"><?php echo htmlspecialchars($heroTitle); ?></h1>
      <p class="lab-hero-subtitle"><?php echo nl2br(htmlspecialchars($heroSubtitle)); ?></p>
      <a href="<?php echo htmlspecialchars($heroCtaLink); ?>" class="lab-hero-cta">
        <span><?php echo htmlspecialchars($heroCtaText); ?></span>
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </a>
    </div>

    <div class="lab-hero-right">
      <div class="lab-hero-media-card">
        <img src="<?php echo htmlspecialchars($heroImage); ?>" alt="RT Chocos Innovation Lab Workbench" class="lab-hero-img" loading="eager" />
        
        <?php if (!empty(trim($stickyNoteText))): ?>
        <div class="lab-sticky-note" title="Laboratory Working Mantra">
          <div class="lab-sticky-note-pin"></div>
          <div><?php echo nl2br(htmlspecialchars($stickyNoteText)); ?></div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- =================================================================
       2. EXPLORE THE LAB (SUB-NAV STRIP)
       ================================================================= -->
  <nav class="lab-subnav-strip" aria-label="Explore the Lab Categories">
    <div class="lab-subnav-inner">
      <div class="lab-subnav-header">EXPLORE<br>THE LAB</div>
      <ul class="lab-subnav-list">
        <li class="lab-subnav-item">
          <a href="#currently-in-lab" class="lab-subnav-link active" data-section="currently-in-lab" onclick="navigateLabSection('currently-in-lab', this, event)">
            <!-- Stacked Layers Icon -->
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <polygon points="12 2 2 7 12 12 22 7 12 2"/>
              <polyline points="2 12 12 17 22 12"/>
              <polyline points="2 17 12 22 22 17"/>
            </svg>
            <span>ALL LAB WORK</span>
            <span class="arrow-icon">→</span>
          </a>
        </li>
        <li class="lab-subnav-item">
          <a href="#ingredient-innovation" class="lab-subnav-link" data-section="ingredient-innovation" onclick="navigateLabSection('ingredient-innovation', this, event)">
            <!-- Leaf with Vein Icon -->
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/>
              <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/>
            </svg>
            <span>INGREDIENT INNOVATION</span>
            <span class="arrow-icon">→</span>
          </a>
        </li>
        <li class="lab-subnav-item">
          <a href="#what-if" class="lab-subnav-link" data-section="what-if" onclick="navigateLabSection('what-if', this, event)">
            <!-- Lightbulb with Rays Icon -->
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="1.5" x2="12" y2="3.5"/>
              <line x1="5.5" y1="4.5" x2="7.2" y2="6.2"/>
              <line x1="18.5" y1="4.5" x2="16.8" y2="6.2"/>
              <path d="M14.8 15c.2-.9.6-1.6 1.4-2.4 1-.9 1.4-2 1.4-3.2a5.6 5.6 0 0 0-11.2 0c0 1.2.4 2.3 1.4 3.2.8.8 1.2 1.5 1.4 2.4"/>
              <line x1="9.5" y1="18" x2="14.5" y2="18"/>
              <line x1="10.5" y1="21" x2="13.5" y2="21"/>
            </svg>
            <span>WHAT IF?</span>
            <span class="arrow-icon">→</span>
          </a>
        </li>
        <li class="lab-subnav-item">
          <a href="#failed-experiments" class="lab-subnav-link" data-section="failed-experiments" onclick="navigateLabSection('failed-experiments', this, event)">
            <!-- Flask / Chemical Beaker Icon -->
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M10 2v5.5L4.4 17.6A2 2 0 0 0 6.1 20h11.8a2 2 0 0 0 1.7-2.4L14 7.5V2"/>
              <line x1="8.5" y1="2" x2="15.5" y2="2"/>
            </svg>
            <span>FAILED BATCHES</span>
            <span class="arrow-icon">→</span>
          </a>
        </li>
        <li class="lab-subnav-item">
          <a href="#future-ideas" class="lab-subnav-link" data-section="future-ideas" onclick="navigateLabSection('future-ideas', this, event)">
            <!-- Sprouting Cocoa Tree / Plant Icon -->
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M6 21h12"/>
              <path d="M10 21a2 2 0 0 1 4 0"/>
              <path d="M12 19V11"/>
              <path d="M12 14c-2.5 0-4.5-1.5-4.5-4"/>
              <path d="M12 14c2.5 0 4.5-1.5 4.5-4"/>
              <circle cx="12" cy="6" r="2.2"/>
              <circle cx="7" cy="9.5" r="1.8"/>
              <circle cx="17" cy="9.5" r="1.8"/>
              <path d="M12 8.2V11"/>
            </svg>
            <span>FUTURE OF CHOCOLATE</span>
            <span class="arrow-icon">→</span>
          </a>
        </li>
      </ul>
    </div>
  </nav>

  <!-- =================================================================
       3. CURRENTLY IN THE LAB SECTION
       ================================================================= -->
  <section class="lab-section" id="currently-in-lab">
    <div class="lab-section-header-row">
      <div class="lab-section-title-wrap">
        <h2 class="lab-section-title">Currently in the Lab</h2>
        <div class="lab-section-rule"></div>
      </div>
      <a href="#currently-in-lab" class="lab-section-link" onclick="filterLabExperiments('all', null, event)">
        <span>VIEW ALL EXPERIMENTS</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <line x1="5" y1="12" x2="19" y2="12"></line>
          <polyline points="12 5 19 12 12 19"></polyline>
        </svg>
      </a>
    </div>

    <!-- Dynamic 4-Column Grid of Experiments -->
    <div class="lab-experiments-grid" id="experimentsGrid">
      <?php if (!empty($experiments)): ?>
        <?php foreach ($experiments as $exp): 
          $badgeColor = htmlspecialchars($exp['status_color'] ?: 'green');
          $expSlug = !empty($exp['slug']) ? $exp['slug'] : ('exp-' . $exp['id']);
          $expUrl = 'experiment/' . rawurlencode($expSlug);
        ?>
          <a href="<?php echo htmlspecialchars($expUrl); ?>" class="lab-exp-card" data-category="<?php echo htmlspecialchars($exp['category']); ?>">
            <div class="lab-exp-media">
              <img src="<?php echo htmlspecialchars($exp['image_path'] ?: 'assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($exp['title']); ?>" loading="lazy" />
              <div class="lab-status-badge">
                <span class="status-dot <?php echo $badgeColor; ?>"></span>
                <span><?php echo htmlspecialchars($exp['status_badge']); ?></span>
              </div>
            </div>
            <div class="lab-exp-content">
              <h3 class="lab-exp-title"><?php echo htmlspecialchars($exp['title']); ?></h3>
              <p class="lab-exp-desc"><?php echo htmlspecialchars($exp['description']); ?></p>
              <div class="lab-exp-footer">
                <span class="lab-exp-tags"><?php echo htmlspecialchars($exp['tags'] ?: 'TEST BATCH | RECIPE'); ?></span>
                <span class="lab-circle-btn" aria-hidden="true">&rarr;</span>
              </div>
            </div>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <p style="grid-column: 1/-1; text-align: center; color: #555; padding: 40px 0;">No active experiments found in the laboratory at this time.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- =================================================================
       4. TWO-COLUMN SPLIT: "WHAT IF?" & "FROM A FAILED BATCH TO A NEW INSIGHT"
       ================================================================= -->
  <section class="lab-split-section" id="ideas-and-failures">
    
    <!-- LEFT: WHAT IF? CARD -->
    <div class="lab-whatif-card" id="what-if">
      <div class="lab-whatif-header">
        <h2 class="lab-whatif-title"><?php echo htmlspecialchars($whatIfHeading); ?></h2>
        <div class="lab-eyebrow" style="margin-top: 6px; margin-bottom: 0;">
          <span><?php echo htmlspecialchars($whatIfEyebrow); ?></span>
        </div>
      </div>

      <div class="lab-whatif-body-split">
        <ul class="lab-whatif-list">
          <?php if (!empty($whatIfQuestions)): ?>
            <?php foreach ($whatIfQuestions as $q): ?>
              <li class="lab-whatif-item">
                <a href="<?php echo htmlspecialchars($q['link_url'] ?: '#currently-in-lab'); ?>" title="Explore question: <?php echo htmlspecialchars($q['question']); ?>">
                  <span class="lab-whatif-num"><?php echo htmlspecialchars($q['num_label']); ?></span>
                  <span class="lab-whatif-question"><?php echo htmlspecialchars($q['question']); ?></span>
                  <span class="lab-whatif-arrow">→</span>
                </a>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="lab-whatif-item" style="padding: 12px 0; color: #666;">No exploratory questions listed currently.</li>
          <?php endif; ?>
        </ul>

        <div class="lab-whatif-visual">
          <img src="<?php echo htmlspecialchars($whatIfImage ?: 'assets/images/lab-what-if.jpg'); ?>" alt="Artisanal chocolate sculpture with dried citrus and botanical accents" loading="lazy" />
        </div>
      </div>
    </div>

    <!-- RIGHT: FROM A FAILED BATCH TO A NEW INSIGHT CARD -->
    <div class="lab-failed-card" id="failed-experiments">
      <div class="lab-failed-header">
        <div class="lab-failed-header-top">
          <div>
            <h2 class="lab-failed-title"><?php echo htmlspecialchars($failedHeading); ?></h2>
            <div class="lab-eyebrow" style="margin-top: 6px; margin-bottom: 0;">
              <span><?php echo htmlspecialchars($failedEyebrow); ?></span>
            </div>
          </div>

          <?php if (count($failedBatches) > 1): ?>
            <div class="lab-failed-nav-controls">
              <span class="lab-failed-counter" id="failedBatchCounter">1 / <?php echo count($failedBatches); ?></span>
              <div class="lab-failed-nav-arrows">
                <button type="button" class="lab-failed-nav-btn" onclick="switchFailedSlide(-1)" aria-label="Previous failed batch" title="Previous case study">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
                </button>
                <button type="button" class="lab-failed-nav-btn" onclick="switchFailedSlide(1)" aria-label="Next failed batch" title="Next case study">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
                </button>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <?php if (count($failedBatches) > 1): ?>
          <div class="lab-failed-pills-bar" id="failedPillsBar" role="tablist" aria-label="Failed batch case studies">
            <?php foreach ($failedBatches as $idx => $fb): ?>
              <button type="button" class="lab-failed-pill <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="goToFailedSlide(<?php echo $idx; ?>)" data-pill-index="<?php echo $idx; ?>" role="tab" aria-selected="<?php echo $idx === 0 ? 'true' : 'false'; ?>" title="Switch to <?php echo htmlspecialchars($fb['title']); ?>">
                <span class="pill-dot"></span>
                <span class="pill-title"><?php echo htmlspecialchars($fb['title']); ?></span>
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <?php if (!empty($failedBatches)): ?>
        <div class="lab-failed-slides-wrap" id="failedSlidesWrap">
          <?php foreach ($failedBatches as $idx => $fb): 
            $failSlug = !empty($fb['slug']) ? $fb['slug'] : ('batch-' . $fb['id']);
            $failUrl = 'failed-batch/' . rawurlencode($failSlug);
          ?>
            <div class="lab-failed-slide <?php echo $idx === 0 ? 'active' : ''; ?>" data-slide-index="<?php echo $idx; ?>" role="tabpanel">
              <div class="lab-failed-inner-box">
                <a href="<?php echo htmlspecialchars($failUrl); ?>" class="lab-failed-img-wrap" style="display:block; text-decoration:none;" title="Read <?php echo htmlspecialchars($fb['title']); ?> case study">
                  <img src="<?php echo htmlspecialchars($fb['image_path'] ?: 'assets/images/lab-failed-batch.jpg'); ?>" alt="<?php echo htmlspecialchars($fb['title']); ?>" loading="lazy" />
                  <?php if (!empty($fb['is_featured'])): ?>
                    <span class="lab-failed-featured-pill">★ Featured Insight</span>
                  <?php endif; ?>
                </a>
                <div class="lab-failed-content">
                  <a href="<?php echo htmlspecialchars($failUrl); ?>" style="text-decoration:none; color:inherit;">
                    <div class="lab-failed-case-tag"><?php echo htmlspecialchars($fb['title']); ?></div>
                  </a>
                  
                  <div class="lab-failed-data-row">
                    <span class="label">1. What We Hoped For</span>
                    <span class="text"><?php echo getLabCardSnippet($fb['hypothesis']); ?></span>
                  </div>

                  <div class="lab-failed-data-row">
                    <span class="label">2. What Went Wrong</span>
                    <span class="text"><?php echo getLabCardSnippet($fb['what_happened']); ?></span>
                  </div>

                  <div class="lab-failed-data-row">
                    <span class="label">3. Why It Happened</span>
                    <span class="text"><?php echo getLabCardSnippet($fb['why_it_happened']); ?></span>
                  </div>

                  <div class="lab-failed-data-row">
                    <span class="label">4. What We Learned</span>
                    <span class="text"><?php echo getLabCardSnippet($fb['what_next']); ?></span>
                  </div>

                  <a href="<?php echo htmlspecialchars($failUrl); ?>" class="lab-failed-btn" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:space-between;">
                    <span>READ FULL STORY</span>
                    <span>&rarr;</span>
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="lab-failed-inner-box" style="padding: 24px; text-align: center; color: #666;">
          No failed batch case studies documented yet. All experiments are running smoothly!
        </div>
      <?php endif; ?>
    </div>

  </section>

  <!-- =================================================================
       5. INGREDIENT INNOVATION SECTION
       ================================================================= -->
  <section class="lab-ingredient-section" id="ingredient-innovation">
    <div class="lab-ingredient-inner">
      
      <!-- Header Top Row: Left (Eyebrow + Title + Category Pills + Subtext) and Right (Search Bar) -->
      <div class="lab-ingredient-header-top">
        <div class="lab-ingredient-header-left">
          <div class="lab-eyebrow" style="margin-bottom: 8px;">
            <span><?php echo htmlspecialchars($ingredientEyebrow); ?></span>
          </div>
          
          <div class="lab-ingredient-title-row">
            <h2 class="lab-ingredient-title"><?php echo htmlspecialchars($ingredientHeading); ?></h2>
            
            <!-- Category Filter Pills (circled next to title) -->
            <div class="lab-ingredient-pills-wrap" role="tablist" aria-label="Ingredient categories">
              <button type="button" class="lab-ing-pill active" data-filter="all" onclick="filterIngredientCategory('all', this)">All</button>
              <button type="button" class="lab-ing-pill" data-filter="indian-fruits" onclick="filterIngredientCategory('indian-fruits', this)">Fruits</button>
              <button type="button" class="lab-ing-pill" data-filter="nuts-seeds" onclick="filterIngredientCategory('nuts-seeds', this)">Nuts & Seeds</button>
              <button type="button" class="lab-ing-pill" data-filter="alternative-sugars" onclick="filterIngredientCategory('alternative-sugars', this)">Sugars</button>
              <button type="button" class="lab-ing-pill" data-filter="dairy-plant-based" onclick="filterIngredientCategory('dairy-plant-based', this)">Dairy & Vegan</button>
              <button type="button" class="lab-ing-pill" data-filter="botanicals-spices" onclick="filterIngredientCategory('botanicals-spices', this)">Spices</button>
            </div>
          </div>

          <p class="lab-ingredient-subtext">Testing local fruits, nuts, unrefined sugars, and spices to see how they blend naturally with Indian single-estate cocoa.</p>
        </div>

        <!-- Search Bar on Top Right (circled in blue oblong) -->
        <div class="lab-ingredient-search-wrap">
          <div class="lab-ingredient-search-inner">
            <svg class="lab-search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input 
              type="text" 
              id="labIngredientSearch" 
              class="lab-search-input" 
              placeholder="Search ingredients, sugars, spices..." 
              autocomplete="off" 
              oninput="handleIngredientSearch(this.value)"
              aria-label="Search laboratory ingredients"
            />
            <button type="button" id="labSearchClearBtn" class="lab-search-clear-btn" onclick="clearIngredientSearch()" title="Clear search" style="display: none;">✕</button>
          </div>
          <div class="lab-search-status-bar">
            <span id="labSearchCount" class="lab-search-counter"><?php echo count($ingredientCategories); ?> categories</span>
          </div>
        </div>
      </div>

      <!-- Auto-Floating Carousel with Prev/Next Navigation Arrows -->
      <div class="lab-carousel-wrapper" id="ingredientCarouselWrapper">
        <!-- Navigation Prev Button (drawn on left side) -->
        <button type="button" class="lab-carousel-arrow lab-carousel-prev" onclick="scrollIngredientCarousel(-1)" aria-label="Previous ingredients">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"></polyline>
          </svg>
        </button>

        <!-- Viewport Container -->
        <div class="lab-carousel-viewport" id="ingredientCarouselViewport">
          <div class="lab-carousel-track" id="ingredientCarouselTrack">
            <?php if (!empty($ingredientCategories)): ?>
              <!-- Primary Cards Set -->
              <?php foreach ($ingredientCategories as $cat): 
                $ingSlug = !empty($cat['slug']) ? $cat['slug'] : ('ing-' . $cat['id']);
                $ingUrl = 'ingredient/' . rawurlencode($ingSlug);
              ?>
                <a href="<?php echo htmlspecialchars($ingUrl); ?>" 
                   class="lab-ing-card" 
                   data-id="<?php echo (int)$cat['id']; ?>"
                   data-slug="<?php echo htmlspecialchars($cat['slug']); ?>"
                   data-url="<?php echo htmlspecialchars($ingUrl); ?>"
                   data-title="<?php echo htmlspecialchars(strtolower($cat['title'])); ?>"
                   data-desc="<?php echo htmlspecialchars(strtolower($cat['description'] ?? '')); ?>"
                   data-varietals="<?php echo htmlspecialchars(strtolower($cat['key_varietals'] ?? '')); ?>"
                   data-science="<?php echo htmlspecialchars(strtolower($cat['science_behavior'] ?? '')); ?>"
                   data-apps="<?php echo htmlspecialchars(strtolower($cat['applications'] ?? '')); ?>"
                   onclick="handleCardClick('<?php echo htmlspecialchars($ingUrl); ?>', event)" 
                   aria-label="Explore <?php echo htmlspecialchars($cat['title']); ?> guide">
                  <div class="lab-ing-photo-wrap">
                    <img src="<?php echo htmlspecialchars($cat['image_path'] ?: 'assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>" loading="lazy" />
                  </div>
                  <span class="lab-ing-label">
                    <span><?php echo htmlspecialchars($cat['title']); ?></span>
                    <span>&rarr;</span>
                  </span>
                </a>
              <?php endforeach; ?>

              <!-- Cloned Cards Set for Seamless Infinite Floating Loop -->
              <?php foreach ($ingredientCategories as $cat): 
                $ingSlug = !empty($cat['slug']) ? $cat['slug'] : ('ing-' . $cat['id']);
                $ingUrl = 'ingredient/' . rawurlencode($ingSlug);
              ?>
                <a href="<?php echo htmlspecialchars($ingUrl); ?>" 
                   class="lab-ing-card is-clone" 
                   data-id="<?php echo (int)$cat['id']; ?>"
                   data-slug="<?php echo htmlspecialchars($cat['slug']); ?>"
                   data-url="<?php echo htmlspecialchars($ingUrl); ?>"
                   data-title="<?php echo htmlspecialchars(strtolower($cat['title'])); ?>"
                   data-desc="<?php echo htmlspecialchars(strtolower($cat['description'] ?? '')); ?>"
                   data-varietals="<?php echo htmlspecialchars(strtolower($cat['key_varietals'] ?? '')); ?>"
                   data-science="<?php echo htmlspecialchars(strtolower($cat['science_behavior'] ?? '')); ?>"
                   data-apps="<?php echo htmlspecialchars(strtolower($cat['applications'] ?? '')); ?>"
                   onclick="handleCardClick('<?php echo htmlspecialchars($ingUrl); ?>', event)" 
                   aria-label="Explore <?php echo htmlspecialchars($cat['title']); ?> guide">
                  <div class="lab-ing-photo-wrap">
                    <img src="<?php echo htmlspecialchars($cat['image_path'] ?: 'assets/images/placeholder.jpg'); ?>" alt="<?php echo htmlspecialchars($cat['title']); ?>" loading="lazy" />
                  </div>
                  <span class="lab-ing-label">
                    <span><?php echo htmlspecialchars($cat['title']); ?></span>
                    <span>&rarr;</span>
                  </span>
                </a>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Navigation Next Button (drawn on right side) -->
        <button type="button" class="lab-carousel-arrow lab-carousel-next" onclick="scrollIngredientCarousel(1)" aria-label="Next ingredients">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="9 18 15 12 9 6"></polyline>
          </svg>
        </button>
      </div>

      <!-- No Results Feedback State -->
      <div id="ingredientNoResults" class="lab-ingredient-no-results" style="display: none;">
        <span class="no-results-icon">🔍</span>
        <h4>No matching ingredients found</h4>
        <p>No native ingredients matched "<span id="noResultsQuery"></span>". Try searching for "mango", "jaggery", "cashew", "kokum", or "cardamom".</p>
        <button type="button" onclick="clearIngredientSearch()" class="lab-reset-search-btn">Reset Filter</button>
      </div>

    </div>
  </section>

  <!-- =================================================================
       6. FUTURE OF CHOCOLATE SECTION
       ================================================================= -->
  <section class="lab-future-section" id="future-ideas">
    <div class="lab-future-grid">
      
      <!-- Left Column -->
      <div class="lab-future-left">
        <h2 class="lab-future-title"><?php echo htmlspecialchars($futureHeading); ?></h2>
        <div class="lab-eyebrow" style="margin-top: -6px; margin-bottom: 14px;">
          <span><?php echo htmlspecialchars($futureEyebrow); ?></span>
        </div>
        <p class="lab-future-text"><?php echo nl2br(htmlspecialchars($futureText)); ?></p>
        <a href="<?php echo htmlspecialchars($futureCtaLink); ?>" class="lab-future-cta">
          <span><?php echo htmlspecialchars($futureCtaText); ?></span>
          <span>→</span>
        </a>
      </div>

      <!-- Center Panoramic Image -->
      <div class="lab-future-mid">
        <img src="<?php echo htmlspecialchars($futureImage ?: 'assets/images/lab-future.jpg'); ?>" alt="Sustainable Cacao Agroforestry in Western Ghats" loading="lazy" />
      </div>

      <!-- Right Column: Future Pillars -->
      <div class="lab-future-right">
        <ul class="lab-pillars-list">
          <?php if (!empty($futurePillars)): ?>
            <?php foreach ($futurePillars as $idx => $pillar): ?>
              <li class="lab-pillar-item">
                <a href="<?php echo htmlspecialchars($pillar['link_url'] ?: '#future-ideas'); ?>" title="<?php echo htmlspecialchars($pillar['description'] ?: $pillar['title']); ?>">
                  <div class="lab-pillar-content">
                    <span class="lab-pillar-num"><?php echo sprintf('%02d', $idx + 1); ?></span>
                    <div class="lab-pillar-info">
                      <div class="lab-pillar-name"><?php echo htmlspecialchars($pillar['title']); ?></div>
                      <?php if (!empty($pillar['description'])): ?>
                        <div class="lab-pillar-desc"><?php echo htmlspecialchars($pillar['description']); ?></div>
                      <?php endif; ?>
                    </div>
                  </div>
                  <span class="arrow">→</span>
                </a>
              </li>
            <?php endforeach; ?>
          <?php endif; ?>
        </ul>
      </div>

    </div>
  </section>

</div> <!-- End .lab-page-wrapper -->

<!-- =================================================================
     MODAL: EXPERIMENT REPORT MODAL
     ================================================================= -->
<div id="experimentModal" class="lab-modal-overlay" onclick="closeModalOnOverlay(event, this)">
  <div class="lab-modal-container" role="dialog" aria-modal="true">
    <div class="lab-modal-header" id="modalExpHeader">
      <!-- Injected dynamically -->
    </div>
    <div class="lab-modal-body" id="modalExpBody">
      <!-- Injected dynamically -->
    </div>
  </div>
</div>

<!-- =================================================================
     MODAL: FAILED BATCH DEEP-DIVE MODAL
     ================================================================= -->
<div id="failedBatchModal" class="lab-modal-overlay" onclick="closeModalOnOverlay(event, this)">
  <div class="lab-modal-container" role="dialog" aria-modal="true">
    <div class="lab-modal-header" id="modalFailHeader">
      <!-- Injected dynamically -->
    </div>
    <div class="lab-modal-body" id="modalFailBody">
      <!-- Injected dynamically -->
    </div>
  </div>
</div>

<!-- =================================================================
     MODAL: INGREDIENT INNOVATION GUIDE MODAL
     ================================================================= -->
<div id="ingredientModal" class="lab-modal-overlay" onclick="closeModalOnOverlay(event, this)">
  <div class="lab-modal-container" role="dialog" aria-modal="true">
    <div class="lab-modal-header" id="modalIngHeader">
      <!-- Injected dynamically -->
    </div>
    <div class="lab-modal-body" id="modalIngBody">
      <!-- Injected dynamically -->
    </div>
  </div>
</div>

<!-- Floating Toast Notification -->
<div id="labToast" class="lab-toast" role="status" aria-live="polite">
  <span style="color: #22C55E; font-size: 14px;">✓</span>
  <span id="labToastMsg">Link copied to clipboard!</span>
</div>

<!-- Raw Client-Side Data Store for Instant Modal Rendering -->
<script>
window.LAB_EXPERIMENTS = <?php echo json_encode($experiments, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
window.LAB_FAILED_BATCHES = <?php echo json_encode($failedBatches, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
window.LAB_INGREDIENTS = <?php echo json_encode($ingredientCategories, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="js/pages/innovation-lab.js?v=<?php echo file_exists(__DIR__ . '/js/pages/innovation-lab.js') ? filemtime(__DIR__ . '/js/pages/innovation-lab.js') : '1'; ?>"></script>


<?php include 'includes/templates/footer.php'; ?>
