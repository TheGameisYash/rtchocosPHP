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

<div id="alt-sweeteners-page">
  <!-- Subtle Falling Mist Overlay (Monsoon 85% RH Mode) -->
  <div class="as-monsoon-fx" id="asMonsoonFx" aria-hidden="true"></div>

  <!-- 3D Depth Stage Shell -->
  <div class="as-stage-shell" id="asStageShell">
    <main class="as-container">
      <!-- Top Bar -->
      <div class="as-nav-row">
        <a class="as-back-btn" href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
          <span>Innovation Lab</span>
        </a>
        <div class="as-breadcrumb">
          <a href="<?php echo $pathPrefix; ?>innovation-lab">LAB</a>
          &nbsp;/&nbsp;
          <a href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation">INGREDIENTS</a>
          &nbsp;/&nbsp;
          <span>ALTERNATIVE SWEETENERS</span>
        </div>
      </div>

      <!-- 1. COMPACT VISUAL HERO + 3D EXPLODED CHOCOLATE SLAB -->
      <section class="as-hero-grid" aria-label="Alternative Sweeteners 3D Studio">
        <div class="as-hero-copy">
          <div class="as-eyebrow">
            <span class="as-eyebrow-dot"></span>
            <span>Interactive 3D Lab</span>
          </div>
          <h1>Alternative<br><em>Sweeteners</em></h1>
          <p class="as-hero-sub">
            Sugar is <strong>30–50%</strong> of a bar. Tap a job to explode the 3D slab.
          </p>

          <div class="as-job-pills" id="asJobPills">
            <button type="button" class="as-job-pill" data-job="bulk">
              <span class="as-job-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="13" width="18" height="7" rx="2"/><path d="M5 13V8a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v5"/></svg>
              </span>
              <span class="as-job-meta"><strong>Volume</strong><em>30–50% mass</em></span>
            </button>
            <button type="button" class="as-job-pill" data-job="snap">
              <span class="as-job-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"/></svg>
              </span>
              <span class="as-job-meta"><strong>Crisp Snap</strong><em>Beta-V matrix</em></span>
            </button>
            <button type="button" class="as-job-pill" data-job="moisture">
              <span class="as-job-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2.7l5.6 5.6a8 8 0 1 1-11.2 0z"/></svg>
              </span>
              <span class="as-job-meta"><strong>Moisture</strong><em>&lt;2% seizes</em></span>
            </button>
            <button type="button" class="as-job-pill" data-job="flavour">
              <span class="as-job-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8.5 14.5A2.5 2.5 0 0 0 11 12c0-1.38-.5-2-1-3-1.07-2.14-.22-4.05 2-6 .5 2.5 2 4.9 4 6.5 2 1.6 3 3.5 3 5.5a7 7 0 1 1-14 0c0-1.15.43-2.29 1-3a2.5 2.5 0 0 0 2.5 2.5z"/></svg>
              </span>
              <span class="as-job-meta"><strong>Browning</strong><em>&lt;45°C ceiling</em></span>
            </button>
          </div>

          <!-- Ultra-Crisp Visual Explainer Card -->
          <div class="as-job-explainer" id="asJobExplainer" aria-live="polite">
            <div class="as-job-exp-head">
              <span class="as-job-exp-kicker" id="asJobKicker">Tap a job or drag the bar</span>
              <span class="as-job-exp-stat" id="asJobStat">Live 3D</span>
            </div>
            <p id="asJobDesc">See how cocoa butter, crystals, humidity &amp; heat lock together.</p>
            <div class="as-job-chips" id="asJobChips">
              <span class="as-mini-tag ok">&#10003; 10 Swaps</span>
              <span class="as-mini-tag gold">&#9878; 45 Blends</span>
              <span class="as-mini-tag blue">&#9729; 85% RH Test</span>
            </div>
          </div>
        </div>

        <!-- Interactive 3D Exploded Chocolate Slab -->
        <div class="as-hero-3d-panel" id="asHero3dPanel">
          <div class="as-3d-aura"></div>
          <div class="as-3d-orbit-ring"></div>

          <div class="as-3d-hud-top">
            <span class="as-3d-badge">3D Bar Anatomy</span>
            <span class="as-3d-hint">Drag &middot; Tap Layer</span>
          </div>

          <div class="as-3d-viewport" id="as3dViewport">
            <div class="as-slab-rig exploded floating" id="asSlabRig">
              <div class="as-slab-shadow"></div>

              <div class="as-slab-layer" data-layer="bulk" role="button" tabindex="0" aria-label="Layer 01 Volume">
                <div class="as-layer-top"></div>
                <div class="as-layer-front"></div>
                <div class="as-layer-right"></div>
                <span class="as-layer-chip">01 &middot; Volume</span>
              </div>

              <div class="as-slab-layer" data-layer="snap" role="button" tabindex="0" aria-label="Layer 02 Snap">
                <div class="as-layer-top"></div>
                <div class="as-layer-front"></div>
                <div class="as-layer-right"></div>
                <span class="as-layer-chip">02 &middot; Snap</span>
              </div>

              <div class="as-slab-layer" data-layer="moisture" role="button" tabindex="0" aria-label="Layer 03 Moisture">
                <div class="as-layer-top"></div>
                <div class="as-layer-front"></div>
                <div class="as-layer-right"></div>
                <span class="as-layer-chip">03 &middot; Moisture</span>
              </div>

              <div class="as-slab-layer" data-layer="flavour" role="button" tabindex="0" aria-label="Layer 04 Browning">
                <div class="as-layer-top">
                  <div class="as-slab-square"><svg viewBox="0 0 24 32" fill="none"><path d="M12 3C7 8 4 13 4 17.5C4 22.8 7.5 27.5 12 29.5C16.5 27.5 20 22.8 20 17.5C20 13 17 8 12 3Z" stroke="#E7CB8B" stroke-width="1.3"/></svg></div>
                  <div class="as-slab-square"></div>
                  <div class="as-slab-square"><svg viewBox="0 0 24 32" fill="none"><path d="M12 3C7 8 4 13 4 17.5C4 22.8 7.5 27.5 12 29.5C16.5 27.5 20 22.8 20 17.5C20 13 17 8 12 3Z" stroke="#E7CB8B" stroke-width="1.3"/></svg></div>
                  <div class="as-slab-square"></div>
                  <div class="as-slab-square"><svg viewBox="0 0 24 32" fill="none"><path d="M12 3C7 8 4 13 4 17.5C4 22.8 7.5 27.5 12 29.5C16.5 27.5 20 22.8 20 17.5C20 13 17 8 12 3Z" stroke="#E7CB8B" stroke-width="1.3"/></svg></div>
                  <div class="as-slab-square"></div>
                </div>
                <div class="as-layer-front"></div>
                <div class="as-layer-right"></div>
                <span class="as-layer-chip">04 &middot; Flavour</span>
              </div>
            </div>
          </div>

          <div class="as-3d-controls">
            <button type="button" class="as-3d-btn primary" id="asToggleExplode">Assemble Bar</button>
            <button type="button" class="as-3d-btn" id="asToggleSpin">Pause Spin</button>
            <button type="button" class="as-3d-btn" id="asResetOrbit">Reset</button>
          </div>
        </div>
      </section>

      <!-- 2. ANIMATED 3-MODE INTERACTIVE LANDSCAPE MAP -->
      <section class="as-landscape-card" aria-label="Interactive Sweetener Map">
        <div class="as-landscape-head">
          <div>
            <h2>Compare All 10 Visually</h2>
            <p>Switch axes to glide orbs live &mdash; tap any orb to open its 3D Lab.</p>
          </div>
          <div class="as-pill-switch" id="asMapModeSwitch" role="group" aria-label="Map axes">
            <button type="button" class="as-switch-btn active" data-map="snap-clean">Snap &times; Clean</button>
            <button type="button" class="as-switch-btn" data-map="sweet-gi">Sweet &times; Low GI</button>
            <button type="button" class="as-switch-btn" data-map="monsoon-snap">Monsoon &times; Snap</button>
          </div>
        </div>

        <div class="as-map-canvas" id="asMapCanvas">
          <div class="as-target-zone" id="asTargetZone"><span>Sweet Spot</span></div>
          <span class="as-axis-y" id="asAxisY">Clean Palate &uarr;</span>
          <span class="as-axis-x" id="asAxisX">Bar Snap &rarr;</span>
          <div class="as-map-tooltip" id="asMapTooltip"></div>
        </div>

        <div class="as-map-legend">
          <span class="as-legend-item"><span class="as-legend-dot" style="background:#1A7E48;"></span>Permitted</span>
          <span class="as-legend-item"><span class="as-legend-dot" style="background:#B8860B;"></span>NSF Req.</span>
          <span class="as-legend-item"><span class="as-legend-dot" style="background:#B8382F;"></span>Restricted (IN)</span>
          <span class="as-legend-item"><span class="as-legend-dot" style="background:#5C6F63;border-radius:2px;transform:rotate(45deg);width:8px;height:8px;"></span>Zero-Bulk</span>
        </div>
      </section>

      <!-- 3. VISUAL GOAL CHIPS, TABS, CLIMATE & VIEW SWITCH -->
      <section class="as-controls-wrap">
        <div class="as-goal-strip" id="asGoalStrip" role="group" aria-label="Pick your bar goal">
          <span class="as-goal-title">Goal</span>
          <button type="button" class="as-goal-chip active" data-goal="none">All</button>
          <button type="button" class="as-goal-chip" data-goal="craft">Craft Bar</button>
          <button type="button" class="as-goal-chip" data-goal="clean-milk">Clean Milk</button>
          <button type="button" class="as-goal-chip" data-goal="crisp-dark">Crisp Dark</button>
          <button type="button" class="as-goal-chip" data-goal="fruit">Fruit Bar</button>
        </div>

        <!-- Visual Equation Strip -->
        <div class="as-goal-blueprint" id="asGoalBlueprint" aria-live="polite"></div>

        <div class="as-tab-bar">
          <div class="as-category-tabs" id="categoryTabs">
            <button type="button" class="as-cat-tab active" data-group="unrefined">Unrefined <span>4</span></button>
            <button type="button" class="as-cat-tab" data-group="bulking">Bulking <span>4</span></button>
            <button type="button" class="as-cat-tab" data-group="intense">Intense <span>2</span></button>
            <button type="button" class="as-cat-tab" data-group="all">All <span>10</span></button>
          </div>

          <div class="as-right-switches">
            <div class="as-pill-switch" role="group" aria-label="Climate">
              <button type="button" class="as-switch-btn active" id="btnIdeal">Ideal</button>
              <button type="button" class="as-switch-btn" id="btnMonsoon">Monsoon 85%</button>
            </div>
            <div class="as-pill-switch" role="group" aria-label="View">
              <button type="button" class="as-switch-btn active" id="btnViewCards">3D Deck</button>
              <button type="button" class="as-switch-btn" id="btnViewTable">Table</button>
            </div>
          </div>
        </div>

        <div class="as-monsoon-notice" role="status">
          <span>&#9729;</span>
          <strong>32°C &middot; 85% RH Active</strong> &mdash; Risk bars &amp; blender scores updated for coastal monsoon.
        </div>
      </section>

      <!-- 4. 3D INTERACTIVE CARD DECK OR TABLE -->
      <section id="listRoot" aria-live="polite"></section>
    </main>
  </div>

  <!-- 5. 3D HINGED R&D DOSSIER DRAWER -->
  <div class="as-drawer-backdrop" id="drawerBackdrop"></div>
  <aside class="as-drawer" id="drawer" aria-hidden="true" aria-label="Sweetener 3D Dossier">
    <div class="as-drawer-head">
      <div>
        <div class="as-drawer-index" id="dIndex">1 / 10</div>
        <h2 class="as-drawer-title" id="dTitle"></h2>
        <div class="as-drawer-sub" id="dSub"></div>
        <div class="as-drawer-meta-row">
          <span class="as-fssai-pill" id="dFssaiPill"></span>
          <button type="button" class="as-btn-ghost" id="dMixBtn">+ Mix</button>
        </div>
      </div>
      <div class="as-drawer-nav">
        <button type="button" class="as-icon-btn" id="btnPrev" title="Previous (&larr;)">&larr;</button>
        <button type="button" class="as-icon-btn" id="btnNext" title="Next (&rarr;)">&rarr;</button>
        <button type="button" class="as-icon-btn" id="btnCloseDrawer" title="Close (Esc)">&times;</button>
      </div>
    </div>

    <div class="as-drawer-tabs" id="drawerTabs">
      <button type="button" class="as-d-tab active" data-tab="basics">01. Snapshot</button>
      <button type="button" class="as-d-tab" data-tab="matrix">02. 3D Lab</button>
      <button type="button" class="as-d-tab" data-tab="bench">03. Bench Tips</button>
      <span class="as-tab-underline" id="asTabUnderline"></span>
    </div>

    <div class="as-drawer-body-wrap">
      <div class="as-drawer-body" id="drawerBody"></div>
    </div>
  </aside>

  <!-- 6. FLOATING 3D BENCH MIXER PILL -->
  <div class="as-mixer-pill" id="mixerPill">
    <span class="as-mixer-label">Mixer</span>
    <span class="as-mixer-slot empty" id="slot1">Pick 1</span>
    <span style="color:rgba(250,246,239,0.55);font-family:var(--as-mono);">+</span>
    <span class="as-mixer-slot empty" id="slot2">Pick 2</span>
    <button type="button" class="as-btn-eval" id="btnEval" disabled>Blend &rarr;</button>
    <button type="button" class="as-btn-clear" id="btnClearMix">&times;</button>
  </div>

  <!-- 7. 3D SYNERGY LAB MODAL -->
  <div class="as-modal-backdrop" id="mixerModal">
    <div class="as-modal-card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:16px;">
        <div>
          <div class="as-eyebrow" style="margin-bottom:4px;">Blend Simulator</div>
          <h3 id="mTitle" style="font-family:var(--as-serif);font-size:28px;font-weight:700;color:var(--as-forest);margin:0;"></h3>
        </div>
        <button type="button" class="as-icon-btn" id="btnCloseMixer" title="Close">&times;</button>
      </div>
      <div id="mBody"></div>
    </div>
  </div>
</div>

<script defer src="<?php echo $pathPrefix; ?>js/pages/alternative-sweeteners.js?v=<?php echo $asJsVer; ?>"></script>
