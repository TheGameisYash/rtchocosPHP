<?php
  $pageTitle = "Chocolate Workshops & Classes | Chocolate Expert in India | RT Chocos";
  $pageDescription = "Learn chocolate making in Mumbai & online with Aarti Saluja Sahni, chocolate expert in India. Master bean-to-bar craft, tempering science & recipe formulation.";
  $pageKeywords = "chocolate workshops India, bean to bar classes Mumbai, chocolate expert in India, learn chocolate making, chocolate tempering course, chocolate formulation training, RT Chocos";
  $pathPrefix = "";
  $canonicalUrl = "https://www.rtchocos.com/workshops";
  $schemaType = "CollectionPage";
  
  $breadcrumbs = [
      ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
      ['name' => 'Workshops', 'item' => $canonicalUrl]
  ];
  
  
  include $pathPrefix . 'includes/templates/header.php';
?>

<!-- --- WORKSHOPS PAGE --- -->
<div id="page-workshops" class="page active">
  <!-- =========================================================================
       SECTION 1: HERO SECTION (Full-Size Luxury Hero — Matching Product Page)
       ========================================================================= -->
  <section class="workshop-hero-lux">
    <div class="workshop-hero-container">

      <!-- Left Column: Content, 4 Feature Badges, Action CTAs -->
      <div class="workshop-hero-left">
        <span class="workshop-hero-tag">RT Chocos Learning Studio &amp; Academy</span>
        <h1 class="workshop-hero-title">The Cacao Lab.<br>Master Bean-to-Bar Chocolate.</h1>
        <p class="workshop-hero-desc">
          A collection of premium, technical chocolate workshops and masterclasses. Learn bean-to-bar making, tempering science, and recipe formulation from expert Aarti Saluja Sahni.
        </p>

        <!-- 4 Luxury Value Badges (Same Architecture as Product Page Hero) -->
        <div class="workshop-hero-badges">
          <!-- 1: 7-Stage Process -->
          <div class="workshop-badge-item">
            <div class="workshop-badge-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"></circle>
                <polyline points="12 6 12 12 16 14"></polyline>
              </svg>
            </div>
            <span class="workshop-badge-label">7-Stage<br>Bean-to-Bar</span>
          </div>

          <!-- 2: Hands-on Studio -->
          <div class="workshop-badge-item">
            <div class="workshop-badge-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 11a8 8 0 0 0 16 0H4z"></path>
                <path d="M12 2v4"></path>
                <line x1="2" y1="20" x2="22" y2="20"></line>
              </svg>
            </div>
            <span class="workshop-badge-label">Hands-on<br>Studio Practice</span>
          </div>

          <!-- 3: Tempering & Formulation -->
          <div class="workshop-badge-item">
            <div class="workshop-badge-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
              </svg>
            </div>
            <span class="workshop-badge-label">Tempering<br>&amp; Formulation</span>
          </div>

          <!-- 4: Certification -->
          <div class="workshop-badge-item">
            <div class="workshop-badge-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                <polyline points="22 4 12 14.01 9 11.01"></polyline>
              </svg>
            </div>
            <span class="workshop-badge-label">Certification<br>&amp; Take-Home</span>
          </div>
        </div>

        <!-- Action CTAs -->
        <div class="workshop-hero-actions">
          <a href="#workshops-grid" class="btn-gold-lux">
            Explore Masterclasses &darr;
          </a>
          <a href="#learning-roadmap-title" class="btn-outline-lux">
            Learning Roadmap &rarr;
          </a>
        </div>
      </div>

      <!-- Right Visual Showcase (Desktop shows background image seamlessly; Mobile shows crisp image card) -->
      <div class="workshop-hero-showcase-wrap">
        <img src="assets/workshop_hero.png" alt="Bean-to-Bar Chocolate Making Process: Bean, Cleaning &amp; Sorting, Roasting, Winnowing, Grinding, Conching, Tempering" class="workshop-hero-mobile-photo" width="1024" height="426" loading="eager" />
      </div>
    </div>
  </section>
  <div class="section">
    <?php
      require_once 'includes/data/workshops_data.php';
      $activeWorkshops = get_public_workshops(null, false);
      $workshopCategories = [];
      $hasOpenWorkshops = false;
      foreach ($activeWorkshops as $aw) {
          $cat = trim((string)($aw['category'] ?? ''));
          if ($cat !== '' && !in_array($cat, $workshopCategories, true)) {
              $workshopCategories[] = $cat;
          }
          if (($aw['effective_status'] ?? '') === 'open') {
              $hasOpenWorkshops = true;
          }
      }
    ?>

    <div id="workshop-filters" role="group" aria-label="Filter workshops by category or status" style="display:flex; flex-wrap:wrap; gap:10px; justify-content:center; margin-bottom:28px;">
      <button type="button" class="filter-btn active" data-filter="all" onclick="filterWorkshops('all')">All Workshops</button>
      <?php if ($hasOpenWorkshops): ?>
        <button type="button" class="filter-btn" data-filter="open" onclick="filterWorkshops('open')">Registration Open</button>
      <?php endif; ?>
      <?php foreach ($workshopCategories as $catName): ?>
        <button type="button" class="filter-btn" data-filter="<?php echo htmlspecialchars($catName, ENT_QUOTES, 'UTF-8'); ?>" onclick="filterWorkshops('<?php echo htmlspecialchars($catName, ENT_QUOTES, 'UTF-8'); ?>')"><?php echo htmlspecialchars($catName); ?></button>
      <?php endforeach; ?>
    </div>

    <div class="grid-3" id="workshops-grid">
      <?php
        foreach ($activeWorkshops as $w) {
            echo renderWorkshopCard($w);
        }
      ?>
    </div>
    <p id="workshops-empty-filter" style="display:none; text-align:center; padding:32px 16px; color:var(--text-secondary);">No workshops match this filter right now. Try selecting "All Workshops".</p>

    <section class="seo-learning-section" aria-labelledby="learning-roadmap-title">
      <div class="section-label">What You Can Learn</div>
      <h2 id="learning-roadmap-title" class="section-title">A practical chocolate learning roadmap</h2>
      <p class="seo-learning-intro">RT Chocos connects technique with the food science behind it. The programme is being developed around four focused learning paths, from understanding cacao to producing consistent finished chocolate.</p>
      <div class="seo-topic-grid">
        <article class="seo-topic-card">
          <h3>Bean-to-Bar Foundations</h3>
          <p>Follow cacao through sorting, roasting, cracking, winnowing, refining and conching. Learn how origin and processing decisions shape flavour and texture.</p>
        </article>
        <article class="seo-topic-card">
          <h3>Tempering &amp; Crystal Science</h3>
          <p>Understand cocoa butter crystals, working temperatures and cooling. Diagnose dull finish, poor snap, streaks and fat bloom with repeatable methods.</p>
        </article>
        <article class="seo-topic-card">
          <h3>Bonbons, Ganache &amp; Fillings</h3>
          <p>Build balanced shells and centres while learning about emulsions, flavour infusion, water activity, shelf life and safe storage.</p>
        </article>
        <article class="seo-topic-card">
          <h3>Recipe &amp; Product Development</h3>
          <p>Move from an idea to a testable formulation. Explore ingredient function, percentages, batch records, sensory evaluation and production consistency.</p>
        </article>
      </div>
      <div class="seo-learning-cta">
        <p>While registrations are being prepared, start with the <a href="blog">RT Chocos chocolate blog</a> or explore our <a href="gallery">tested chocolate recipes</a>.</p>
      </div>
    </section>


  </div>
</div>

<!-- --- BLOG PAGE --- -->

<?php
  include $pathPrefix . 'includes/templates/footer.php';
?>
