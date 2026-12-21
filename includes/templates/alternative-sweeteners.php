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
  <!-- Subtle Botanical Cacao Engraving Watermark (bottom-left, matching studio concept) -->
  <div class="cs-botanical-watermark" aria-hidden="true">
    <img src="<?php echo $pathPrefix; ?>assets/cacao_botanical_sketch.jpg" alt="" loading="lazy" decoding="async">
  </div>
  <div class="cs-ambient-glow" aria-hidden="true"></div>

  <main class="cs-container">
    <div class="cs-layout">
      <!-- ================================================================
           LEFT COLUMN: EDITORIAL HEADER + INTERACTIVE CONSTELLATION + CTAs
           ================================================================ -->
      <section class="cs-left" aria-label="Chocolate Ingredient Constellation">
        <header class="cs-header">
          <div class="cs-eyebrow-row">
            <a href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation" class="cs-eyebrow-link">
              <span aria-hidden="true">&larr;</span>
              <span>Innovation Lab</span>
            </a>
          </div>
          <h1 class="cs-title">The Chocolate Ingredient<br>Constellation</h1>
          <p class="cs-subtitle">A visual knowledge system of sweeteners for bean-to-bar chocolate.</p>
          <span class="cs-title-rule" aria-hidden="true"></span>
        </header>

        <!-- Radial Interactive Constellation Stage -->
        <div class="cs-constellation-stage" id="csStage">
          <div class="cs-constellation-canvas" id="csCanvas">
            <!-- Orbital arcs, subtle gold dust, and radial connectors rendered via JS -->
            <svg class="cs-constellation-svg" id="csSvg" viewBox="0 0 820 640" preserveAspectRatio="xMidYMid meet" aria-hidden="true"></svg>

            <!-- Center Medallion -->
            <button type="button" class="cs-center-orb" id="csCenterOrb" aria-label="Reset filter and view all sweeteners">
              <span class="cs-center-ring" aria-hidden="true"></span>
              <span class="cs-center-photo">
                <img src="<?php echo $pathPrefix; ?>assets/sweeteners/center-chocolate.jpg" alt="Tempered dark chocolate chunks">
              </span>
              <span class="cs-center-label">Sweeteners<br>in Chocolate</span>
            </button>

            <!-- Dynamic Category Orbs & Sweetener Leaf Nodes mounted here -->
            <div class="cs-nodes-layer" id="csNodesLayer"></div>
          </div>
        </div>

        <!-- Mobile / Small-Screen Touch Navigator (clean pill selector below compact orb ring) -->
        <div class="cs-mobile-nav" id="csMobileNav" aria-label="Browse sweeteners by category">
          <div class="cs-mobile-cats" id="csMobileCats" role="tablist"></div>
          <div class="cs-mobile-items" id="csMobileItems"></div>
        </div>

        <!-- Bottom-Left Controls Bar (matches reference concept) -->
        <div class="cs-actions-bar">
          <div class="cs-func-wrap">
            <button type="button" class="cs-btn-primary" id="csFuncToggle" aria-haspopup="true" aria-expanded="false">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="6" cy="18" r="2.2"/><circle cx="18" cy="6" r="2.2"/><circle cx="18" cy="18" r="2.2"/>
                <path d="M7.8 16.4L16.2 7.6"/><path d="M8.2 18h7.6"/>
              </svg>
              <span id="csFuncLabel">Explore by Function</span>
              <svg class="cs-caret" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>

            <div class="cs-func-menu" id="csFuncMenu" role="menu" aria-label="Filter sweeteners by function">
              <button type="button" class="cs-func-item active" data-fn="all" role="menuitemradio" aria-checked="true">
                <span class="cs-fn-dot" style="background:#112F1E;"></span>
                <span class="cs-fn-copy"><strong>All Sweeteners</strong><small>16 profiles &middot; 6 clusters</small></span>
              </button>
              <button type="button" class="cs-func-item" data-fn="bulk-snap" role="menuitemradio" aria-checked="false">
                <span class="cs-fn-dot" style="background:#B8860B;"></span>
                <span class="cs-fn-copy"><strong>1:1 Bulk &amp; Crisp Snap</strong><small>Structural sucrose replacements</small></span>
              </button>
              <button type="button" class="cs-func-item" data-fn="low-cal" role="menuitemradio" aria-checked="false">
                <span class="cs-fn-dot" style="background:#235436;"></span>
                <span class="cs-fn-copy"><strong>Low / Zero-Calorie</strong><small>GI 0–5 &amp; reduced energy</small></span>
              </button>
              <button type="button" class="cs-func-item" data-fn="monsoon-safe" role="menuitemradio" aria-checked="false">
                <span class="cs-fn-dot" style="background:#14637F;"></span>
                <span class="cs-fn-copy"><strong>Monsoon-Safe (Low RH)</strong><small>Low stickiness in coastal humidity</small></span>
              </button>
              <button type="button" class="cs-func-item" data-fn="fssai-ok" role="menuitemradio" aria-checked="false">
                <span class="cs-fn-dot" style="background:#15663A;"></span>
                <span class="cs-fn-copy"><strong>FSSAI Permitted (IN)</strong><small>Approved without NSF filing</small></span>
              </button>
              <button type="button" class="cs-func-item" data-fn="craft" role="menuitemradio" aria-checked="false">
                <span class="cs-fn-dot" style="background:#8B5A2B;"></span>
                <span class="cs-fn-copy"><strong>Clean-Label Craft</strong><small>Unrefined Indian heritage sugars</small></span>
              </button>
              <button type="button" class="cs-func-item" data-fn="trace" role="menuitemradio" aria-checked="false">
                <span class="cs-fn-dot" style="background:#9A5B00;"></span>
                <span class="cs-fn-copy"><strong>Trace Co-Sweeteners</strong><small>High-intensity, zero bulk</small></span>
              </button>
            </div>
          </div>

          <button type="button" class="cs-btn-compare" id="csOpenCompare">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="m16 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
              <path d="m2 16 3-8 3 8c-.87.65-1.92 1-3 1s-2.13-.35-3-1Z"/>
              <path d="M7 21h10"/><path d="M12 3v18"/><path d="M3 7h2c2 0 5-1 7-2 2 1 5 2 7 2h2"/>
            </svg>
            <span>Compare Sweeteners</span>
          </button>

          <button type="button" class="cs-filter-reset" id="csFilterReset" hidden>
            <span id="csFilterCount"></span>
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <!-- Subtle Status Legend -->
        <div class="cs-legend" aria-label="FSSAI status legend">
          <span class="cs-legend-item"><i class="ok"></i>Permitted (IN)</span>
          <span class="cs-legend-item"><i class="nsf"></i>NSF Approval Req.</span>
          <span class="cs-legend-item"><i class="ban"></i>Restricted in Choco (IN)</span>
          <span class="cs-legend-note">Shared roles glow together when selected</span>
        </div>
      </section>

      <!-- ================================================================
           RIGHT COLUMN: STICKY EDITORIAL KNOWLEDGE CARD
           ================================================================ -->
      <aside class="cs-right" aria-label="Selected sweetener knowledge sheet">
        <article class="cs-detail-card" id="csDetailCard">
          <!-- Hero Photo Banner with Circular Prev/Next Arrows -->
          <div class="cs-card-hero">
            <img id="csHeroImg" class="cs-hero-img" src="<?php echo $pathPrefix; ?>assets/sweeteners/hero-khandsari.jpg" alt="Khandsari Sugar">
            <div class="cs-hero-scrim" aria-hidden="true"></div>
            <span class="cs-card-counter" id="csCounter">01 / 16</span>
            <div class="cs-hero-arrows">
              <button type="button" class="cs-nav-circle" id="csPrevBtn" aria-label="Previous sweetener" title="Previous (&larr;)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
              </button>
              <button type="button" class="cs-nav-circle" id="csNextBtn" aria-label="Next sweetener" title="Next (&rarr;)">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
              </button>
            </div>
          </div>

          <div class="cs-card-body">
            <div class="cs-card-kicker-row">
              <span class="cs-card-kicker" id="csKicker">TRADITIONAL &amp; UNREFINED</span>
              <span class="cs-fssai-badge ok" id="csFssaiBadge"><i class="cs-status-dot"></i>Permitted</span>
            </div>

            <h2 class="cs-card-title" id="csTitle">Khandsari Sugar</h2>
            <p class="cs-card-sub" id="csSub">Desi Khand &nbsp;|&nbsp; Unrefined Cane Sugar</p>

            <!-- 4 Pill Tabs matching reference concept -->
            <div class="cs-tabs-bar" id="csTabsBar" role="tablist" aria-label="Sweetener details">
              <button type="button" class="cs-tab active" data-tab="glance" role="tab" aria-selected="true">At a Glance</button>
              <button type="button" class="cs-tab" data-tab="chocolate" role="tab" aria-selected="false">In Chocolate</button>
              <button type="button" class="cs-tab" data-tab="processing" role="tab" aria-selected="false">Processing</button>
              <button type="button" class="cs-tab" data-tab="expert" role="tab" aria-selected="false">Expert View</button>
            </div>

            <!-- Dynamic Tab Panel -->
            <div class="cs-tab-panel" id="csTabPanel" role="tabpanel" aria-live="polite"></div>
          </div>
        </article>
      </aside>
    </div>
  </main>

  <!-- ================================================================
       SIDE-BY-SIDE COMPARE & BLEND SIMULATOR MODAL
       ================================================================ -->
  <div class="cs-modal-backdrop" id="csCompareModal" aria-hidden="true">
    <div class="cs-modal" role="dialog" aria-modal="true" aria-labelledby="csModalTitle">
      <div class="cs-modal-head">
        <div>
          <span class="cs-modal-eyebrow">Side-by-Side Comparison &amp; Synergy</span>
          <h3 id="csModalTitle">Compare Sweeteners</h3>
        </div>
        <button type="button" class="cs-modal-close" id="csCloseCompare" aria-label="Close comparison">&times;</button>
      </div>

      <div class="cs-compare-selectors">
        <div class="cs-select-group">
          <label for="csSelectA">Sweetener A</label>
          <select id="csSelectA"></select>
        </div>
        <span class="cs-vs-badge" aria-hidden="true">VS</span>
        <div class="cs-select-group">
          <label for="csSelectB">Sweetener B</label>
          <select id="csSelectB"></select>
        </div>
      </div>

      <div class="cs-modal-climate">
        <span>Climate context:</span>
        <div class="cs-mini-switch" role="group" aria-label="Comparison climate">
          <button type="button" class="cs-mini-sw active" data-clim="ideal">Ideal Lab</button>
          <button type="button" class="cs-mini-sw" data-clim="monsoon">Monsoon 85% RH</button>
        </div>
      </div>

      <div id="csCompareBody"></div>
    </div>
  </div>
</div>

<script defer src="<?php echo $pathPrefix; ?>js/pages/alternative-sweeteners.js?v=<?php echo $asJsVer; ?>"></script>
