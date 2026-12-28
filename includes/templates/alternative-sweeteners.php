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
       SECTION 1: BEYOND SUGAR — EXACT ARTWORK + LIVE DROPLET & HOTSPOT STAGE
       ====================================================================== -->
  <section class="sw-hero" id="swHero" aria-label="Beyond Sugar — Alternative Sweeteners">
    <!-- Full-Bleed Ambient Mirror Backdrop (extends emerald bokeh, sunlight flare & molten chocolate seamlessly edge-to-edge) -->
    <div class="sw-splash-ambient" aria-hidden="true">
      <img src="<?php echo $pathPrefix; ?>assets/sweeteners/beyond-sugar-splash-hero.jpg" alt="" loading="eager" decoding="async">
    </div>
    <div class="sw-ambient-scrim" aria-hidden="true"></div>
    <div class="sw-hero-sunbleed" aria-hidden="true"></div>

    <!-- Semantic SEO/screen-reader heading (artwork carries the visual title) -->
    <h1 class="sw-sr-only">Beyond Sugar — A deeper look at alternative sweeteners for better chocolate.</h1>

    <!-- Shifting Stage Shell (glides smoothly left on desktop when the right Category Panel opens) -->
    <div class="sw-hero-shell" id="swHeroShell">
      <!-- Exact 1600x901 Interactive Artwork Stage flanked by edge-matched mirrored ambient wings -->
      <div class="sw-splash-viewport">
        <div class="sw-stage-row">
          <div class="sw-splash-wing sw-wing-left" aria-hidden="true">
            <img src="<?php echo $pathPrefix; ?>assets/sweeteners/beyond-sugar-splash-hero.jpg" alt="" loading="eager" decoding="async">
          </div>

          <div class="sw-splash-stage" id="swSplashStage">
            <img
              class="sw-splash-img"
              id="swSplashImg"
              src="<?php echo $pathPrefix; ?>assets/sweeteners/beyond-sugar-splash-hero.jpg"
              alt="Beyond Sugar: green cacao leaf with dewdrops dripping golden nectar into swirling dark molten chocolate, alongside High-Intensity Sweeteners, Bulk Sweeteners, Rare Sugars, Polyols, and Functional Sweeteners"
              width="1600"
              height="901"
              loading="eager"
              decoding="async"
              fetchpriority="high"
            >

            <!-- Soft Animated Sun-Ray Flare & Dewdrop Atmosphere -->
            <div class="sw-sunflare" aria-hidden="true"></div>

            <!-- DPR-Scaled Real-Time Physics Canvas: Falling Leaf Droplets, Crown Spray & Chocolate Ripples -->
            <canvas class="sw-splash-canvas" id="swSplashCanvas" aria-hidden="true"></canvas>

            <!-- Interactive Leaf / Droplet / Pool Tap Target (triggers a live nectar drip cascade) -->
            <button
              type="button"
              class="sw-drip-trigger"
              id="swDripTrigger"
              aria-label="Release a golden nectar drop from the cacao leaf into the molten chocolate"
              title="Click to release a drop"
            ></button>

            <!-- 5 Pixel-Locked Interactive Medallion Hotspots (mounted by JS over real circles) -->
            <div class="sw-hotspots-layer" id="swHotspotsLayer" aria-label="Interactive sweetener categories"></div>
          </div>

          <div class="sw-splash-wing sw-wing-right" aria-hidden="true">
            <img src="<?php echo $pathPrefix; ?>assets/sweeteners/beyond-sugar-splash-hero.jpg" alt="" loading="eager" decoding="async">
          </div>
        </div>
      </div>

      <!-- Calm Translucent Action Bar Beneath the Artwork (stays steady — never replaced by a downside panel) -->
      <div class="sw-hero-bar" id="swHeroBar">
        <div class="sw-hero-bar-inner">
          <a href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation" class="sw-bar-back">
            <span aria-hidden="true">&larr;</span>
            <span>Innovation Lab</span>
          </a>

          <div class="sw-bar-center">
            <button type="button" class="sw-bar-cta" id="swExploreBtn">
              <span>Explore All 16 Ingredients</span>
              <span class="sw-cta-arrow" aria-hidden="true">&rarr;</span>
            </button>
            <button type="button" class="sw-bar-chip" id="swTradQuickBtn">
              <span class="sw-bar-dot" aria-hidden="true"></span>
              <span>Traditional &amp; Unrefined (4)</span>
            </button>
            <button type="button" class="sw-bar-drip-btn" id="swBarDripBtn" title="Trigger a fresh drop from the leaf">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                <path d="M12 2.2C12 2.2 5 10.1 5 14.8a7 7 0 0 0 14 0C19 10.1 12 2.2 12 2.2Z"/>
              </svg>
              <span>Drip</span>
            </button>
          </div>

          <div class="sw-bar-right">
            <button type="button" class="sw-sound-btn" id="swSoundToggle" aria-pressed="false" title="Toggle liquid drop sound">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" id="swSoundIcon" aria-hidden="true">
                <path d="M11 5 6 9H2v6h4l5 4V5Z"/><line x1="23" y1="9" x2="17" y2="15"/><line x1="17" y1="9" x2="23" y2="15"/>
              </svg>
              <span id="swSoundLabel">Sound Off</span>
            </button>
            <button type="button" class="sw-bar-compare" id="swBarCompareBtn">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
                <path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
              </svg>
              <span>Compare</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Clean Mobile / Touch Quick Grid (hidden on desktop > 780px; taps open Right Category Panel) -->
      <div class="sw-mobile-cats" id="swMobileCats" aria-label="Sweetener category shortcuts"></div>
    </div>

    <!-- Mobile/Tablet Backdrop for Right Category Panel -->
    <div class="sw-cp-backdrop" id="swPanelBackdrop" aria-hidden="true"></div>

    <!-- Sleek Right-Side Botanical Category Panel (slides in from right & gently shifts hero stage left) -->
    <aside class="sw-cat-panel" id="swCatPanel" aria-hidden="true" aria-label="Category overview">
      <div class="sw-cp-head">
        <div class="sw-cp-toprow">
          <span class="sw-cp-kicker" id="swCpKicker">03 &middot; Bulk Sweeteners</span>
          <div class="sw-cp-nav">
            <button type="button" class="sw-cp-iconbtn" id="swCpPrev" aria-label="Previous category" title="Previous category">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button type="button" class="sw-cp-iconbtn" id="swCpNext" aria-label="Next category" title="Next category">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
            <button type="button" class="sw-cp-iconbtn" id="swCpClose" aria-label="Close panel" title="Close (Esc)">&times;</button>
          </div>
        </div>
        <h2 class="sw-cp-title" id="swCpTitle">Bulk Sweeteners</h2>
        <p class="sw-cp-desc" id="swCpDesc"></p>
        <div class="sw-cp-metrics" id="swCpMetrics"></div>
      </div>

      <div class="sw-cp-scroll" id="swCpList"></div>

      <div class="sw-cp-foot">
        <button type="button" class="sw-cp-cta" id="swCpCta">
          <span>View in Directory</span>
          <span aria-hidden="true">&rarr;</span>
        </button>
        <button type="button" class="sw-cp-compare" id="swCpCompare" title="Compare sweeteners">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
            <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
            <path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
          </svg>
          <span>Compare</span>
        </button>
      </div>
    </aside>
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
