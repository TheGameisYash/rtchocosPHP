<?php
if (!defined('RT_ALLOW_ALT_SWEETENERS')) {
    http_response_code(403);
    exit('Forbidden');
}
$asCssAbs = dirname(__DIR__, 2) . '/css/pages/alternative-sweeteners.css';
$asJsAbs  = dirname(__DIR__, 2) . '/js/pages/alternative-sweeteners.js';
$asCssVer = file_exists($asCssAbs) ? filemtime($asCssAbs) : '1';
$asJsVer  = file_exists($asJsAbs) ? filemtime($asJsAbs) : '1';
?>
<link rel="stylesheet" href="<?php echo $pathPrefix; ?>css/pages/alternative-sweeteners.css?v=<?php echo $asCssVer; ?>">

<div id="alt-sweeteners-page" data-path-prefix="<?php echo htmlspecialchars($pathPrefix, ENT_QUOTES, 'UTF-8'); ?>">
  <!-- ======================================================================
       SECTION 1: BEYOND SUGAR — DARK BOTANICAL MACRO HERO
       ====================================================================== -->
  <section class="sw-hero" id="swHero" aria-label="Beyond Sugar — Alternative Sweeteners">
    <!-- Full-bleed macro cacao leaf & molten amber-chocolate droplet -->
    <div class="sw-hero-media" aria-hidden="true">
      <img class="sw-hero-bg" src="<?php echo $pathPrefix; ?>assets/sweeteners/beyond-sugar-hero.jpg" alt="" loading="eager" decoding="async" fetchpriority="high">
      <div class="sw-droplet-aura" id="swDropletAura"></div>
      <div class="sw-hero-scrim"></div>
    </div>

    <div class="sw-hero-inner">
      <!-- Quiet Top Breadcrumb -->
      <div class="sw-topbar">
        <a href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation" class="sw-back-link">
          <span aria-hidden="true">&larr;</span>
          <span>Innovation Lab</span>
        </a>
        <span class="sw-top-meta" aria-hidden="true">16 Sweeteners &middot; India (FSSAI) &middot; Chocolate R&amp;D</span>
      </div>

      <!-- 3-Column Cinematic Stage: Left Node Rail | Center Droplet Window | Right Title Block -->
      <div class="sw-hero-stage">
        <!-- Left Vertical Gold-Ring Node Rail (6 Categories) -->
        <nav class="sw-node-rail" id="swNodeRail" aria-label="Sweetener categories"></nav>

        <!-- Center Focal Window (keeps leaf & hanging droplet unobstructed) -->
        <div class="sw-hero-focal" aria-hidden="true"></div>

        <!-- Right Editorial Title & CTA Block -->
        <div class="sw-hero-copy-col">
          <h1 class="sw-hero-title">Beyond<br>Sugar</h1>
          <span class="sw-gold-rule" aria-hidden="true"></span>
          <p class="sw-hero-tagline">A deeper look at alternative<br>sweeteners for better chocolate.</p>

          <button type="button" class="sw-pill-cta" id="swExploreBtn">
            <span>Explore Ingredients</span>
            <span class="sw-cta-arrow" aria-hidden="true">&rarr;</span>
          </button>

          <!-- Quiet Live Preview for Active Node (click ingredient to open Knowledge Sheet) -->
          <div class="sw-active-preview" id="swActivePreview" aria-live="polite">
            <div class="sw-preview-meta" id="swPreviewMeta"></div>
            <div class="sw-preview-links" id="swPreviewLinks"></div>
          </div>
        </div>
      </div>

      <!-- Subtle Bottom Scroll Cue -->
      <button type="button" class="sw-scroll-cue" id="swScrollCue" aria-label="Scroll to ingredient directory">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="m6 9 6 6 6-6"/>
        </svg>
      </button>
    </div>
  </section>

  <!-- ======================================================================
       SECTION 2: CLEAN EDITORIAL INGREDIENT EXPLORER (All 16 Sweeteners)
       ====================================================================== -->
  <section class="sw-explorer" id="swExplorer" aria-label="Explore all 16 alternative sweeteners">
    <div class="sw-explorer-inner">
      <div class="sw-explorer-head">
        <div>
          <div class="sw-eyebrow-line">
            <span>Formulation Directory</span>
            <i aria-hidden="true"></i>
          </div>
          <h2 class="sw-explorer-title">Explore the Ingredients</h2>
          <p class="sw-explorer-sub">Select any sweetener to inspect its chocolate behaviour, snap test, sweetness curve, processing notes, and Indian (FSSAI) regulatory status.</p>
        </div>

        <div class="sw-explorer-actions">
          <div class="sw-climate-switch" role="group" aria-label="Climate context">
            <button type="button" class="sw-clim-btn active" data-clim-btn="ideal">Ideal Lab</button>
            <button type="button" class="sw-clim-btn" data-clim-btn="monsoon">Monsoon 85%</button>
          </div>
          <button type="button" class="sw-compare-trigger" id="swOpenCompare">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
              <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
              <path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
            </svg>
            <span>Compare Sweeteners</span>
          </button>
        </div>
      </div>

      <!-- Category Filter Tabs -->
      <div class="sw-cat-tabs" id="swCatTabs" role="tablist" aria-label="Filter by sweetener category"></div>

      <!-- Sweetener Cards Grid -->
      <div class="sw-grid" id="swGrid" aria-live="polite"></div>

      <!-- Quiet Status Legend -->
      <div class="sw-status-legend">
        <span><i class="ok"></i>FSSAI Permitted (India)</span>
        <span><i class="nsf"></i>NSF Approval Required (India)</span>
        <span><i class="ban"></i>Restricted in Standard Chocolate (FCS 5.1.3 / 5.1.4)</span>
      </div>
    </div>
  </section>

  <!-- ======================================================================
       SLIDE-OVER 4-TAB KNOWLEDGE SHEET DRAWER
       ====================================================================== -->
  <div class="sw-drawer-backdrop" id="swDrawerBackdrop" aria-hidden="true"></div>
  <aside class="sw-drawer" id="swDrawer" aria-hidden="true" aria-label="Sweetener knowledge sheet">
    <div class="sw-drawer-hero">
      <img id="swDrawerImg" src="<?php echo $pathPrefix; ?>assets/sweeteners/hero-khandsari.jpg" alt="Khandsari Sugar">
      <div class="sw-drawer-scrim" aria-hidden="true"></div>
      <span class="sw-drawer-counter" id="swDrawerCounter">01 / 16</span>
      <div class="sw-drawer-nav">
        <button type="button" class="sw-circle-btn" id="swPrevBtn" aria-label="Previous sweetener" title="Previous (&larr;)">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" class="sw-circle-btn" id="swNextBtn" aria-label="Next sweetener" title="Next (&rarr;)">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
        </button>
        <button type="button" class="sw-circle-btn" id="swCloseDrawer" aria-label="Close knowledge sheet" title="Close (Esc)">&times;</button>
      </div>
    </div>

    <div class="sw-drawer-body">
      <div class="sw-drawer-kicker-row">
        <span class="sw-drawer-kicker" id="swDrawerKicker">01 &middot; TRADITIONAL &amp; UNREFINED</span>
        <span class="sw-fssai-badge ok" id="swDrawerBadge"><i class="sw-dot"></i>Permitted</span>
      </div>
      <h2 class="sw-drawer-title" id="swDrawerTitle">Khandsari Sugar</h2>
      <p class="sw-drawer-sub" id="swDrawerSub">Desi Khand &nbsp;|&nbsp; Unrefined Cane Sugar</p>

      <div class="sw-tabs-bar" id="swTabsBar" role="tablist" aria-label="Sweetener sheet sections">
        <button type="button" class="sw-tab active" data-tab="glance" role="tab" aria-selected="true">At a Glance</button>
        <button type="button" class="sw-tab" data-tab="chocolate" role="tab" aria-selected="false">In Chocolate</button>
        <button type="button" class="sw-tab" data-tab="processing" role="tab" aria-selected="false">Processing</button>
        <button type="button" class="sw-tab" data-tab="expert" role="tab" aria-selected="false">Expert View</button>
      </div>

      <div class="sw-tab-panel" id="swTabPanel" role="tabpanel" aria-live="polite"></div>
    </div>
  </aside>

  <!-- ======================================================================
       SIDE-BY-SIDE COMPARE & SYNERGY MODAL
       ====================================================================== -->
  <div class="sw-modal-backdrop" id="swCompareModal" aria-hidden="true">
    <div class="sw-modal" role="dialog" aria-modal="true" aria-labelledby="swModalTitle">
      <div class="sw-modal-head">
        <div>
          <span class="sw-modal-eyebrow">Side-by-Side Comparison &amp; Synergy</span>
          <h3 id="swModalTitle">Compare Sweeteners</h3>
        </div>
        <button type="button" class="sw-modal-close" id="swCloseCompare" aria-label="Close comparison">&times;</button>
      </div>

      <div class="sw-compare-selectors">
        <div class="sw-select-group">
          <label for="swSelectA">Sweetener A</label>
          <select id="swSelectA"></select>
        </div>
        <span class="sw-vs-badge" aria-hidden="true">VS</span>
        <div class="sw-select-group">
          <label for="swSelectB">Sweetener B</label>
          <select id="swSelectB"></select>
        </div>
      </div>

      <div class="sw-modal-climate">
        <span>Climate context:</span>
        <div class="sw-climate-switch" role="group" aria-label="Comparison climate">
          <button type="button" class="sw-clim-btn active" data-modal-clim="ideal">Ideal Lab</button>
          <button type="button" class="sw-clim-btn" data-modal-clim="monsoon">Monsoon 85% RH</button>
        </div>
      </div>

      <div id="swCompareBody"></div>
    </div>
  </div>
</div>

<script defer src="<?php echo $pathPrefix; ?>js/pages/alternative-sweeteners.js?v=<?php echo $asJsVer; ?>"></script>
