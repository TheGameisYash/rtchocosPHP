<?php
if (!defined('RT_ALLOW_ALT_SWEETENERS')) {
    http_response_code(403);
    exit('Forbidden');
}
?>
<style>
  /* =========================================================================
     RT CHOCOS — ALTERNATIVE SWEETENERS (SITE-MATCHED EDITORIAL R&D BENCH)
     Scoped strictly under #alt-sweeteners-page to match RT Chocos palette
     (#F6F1EA ivory, #112217 forest green, #B8860B / #D4AF37 antique gold)
     and site typography (Playfair Display, Inter, IBM Plex Mono).
     ========================================================================= */
  #alt-sweeteners-page {
    --as-bg: #F6F1EA;
    --as-surface: #FAF6EF;
    --as-card: #FFFFFF;
    --as-forest: #112217;
    --as-forest-deep: #0B1811;
    --as-emerald-accent: #235436;
    --as-text: #1F2E25;
    --as-secondary: #3E5246;
    --as-muted: #5C6F63;
    --as-gold: #B8860B;
    --as-gold-soft: rgba(184, 134, 11, 0.11);
    --as-gold-bright: #D4AF37;
    --as-line: rgba(18, 34, 23, 0.11);
    --as-line-strong: rgba(18, 34, 23, 0.24);
    --as-gold-line: rgba(184, 134, 11, 0.34);
    --as-hover: rgba(35, 84, 54, 0.035);

    /* Accessible High-Contrast Semantic Status Colors on Cream */
    --as-ok: #15663A;
    --as-ok-bg: rgba(21, 102, 58, 0.09);
    --as-nsf: #9A5B00;
    --as-nsf-bg: rgba(184, 134, 11, 0.13);
    --as-ban: #A62C24;
    --as-ban-bg: rgba(166, 44, 36, 0.09);
    --as-high: #B35412;
    --as-monsoon: #14637F;
    --as-monsoon-bg: rgba(20, 99, 127, 0.09);

    --as-serif: 'Playfair Display', Georgia, serif;
    --as-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    --as-mono: 'IBM Plex Mono', ui-monospace, monospace;
    --as-ease: cubic-bezier(0.22, 1, 0.36, 1);

    background-color: var(--as-bg);
    color: var(--as-text);
    font-family: var(--as-sans);
    font-size: 14px;
    line-height: 1.55;
    padding-top: 108px;
    padding-bottom: 96px;
    min-height: 100vh;
    position: relative;
    transition: background-color 0.35s ease;
  }

  body:has(#beta-staging-banner) #alt-sweeteners-page {
    padding-top: 142px;
  }

  #alt-sweeteners-page.monsoon-mode {
    background-image: radial-gradient(circle at 84% 0%, rgba(20, 99, 127, 0.08), transparent 46%);
  }

  #alt-sweeteners-page *,
  #alt-sweeteners-page *::before,
  #alt-sweeteners-page *::after {
    box-sizing: border-box;
  }

  /* Main Container */
  .as-container {
    max-width: 1140px;
    margin: 0 auto;
    padding: 28px 28px 36px;
  }

  /* Top Navigation & Breadcrumb Row (Matches Lab Article pages) */
  .as-nav-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px 20px;
    margin-bottom: 28px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--as-line);
  }

  .as-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 15px;
    border-radius: 999px;
    border: 1px solid var(--as-line-strong);
    background: var(--as-card);
    color: var(--as-forest);
    font-family: var(--as-sans);
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s var(--as-ease);
  }

  .as-back-btn:hover {
    background: var(--as-forest);
    color: #FAF6EF;
    border-color: var(--as-forest);
    transform: translateX(-2px);
  }

  .as-breadcrumb {
    font-family: var(--as-mono);
    font-size: 10.5px;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--as-muted);
  }

  .as-breadcrumb a {
    color: var(--as-muted);
    text-decoration: none;
    transition: color 0.2s ease;
  }

  .as-breadcrumb a:hover {
    color: var(--as-gold);
  }

  .as-breadcrumb span {
    color: var(--as-forest);
    font-weight: 600;
  }

  /* Hero Section */
  #alt-sweeteners-page .as-hero {
    margin-bottom: 34px !important;
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    max-width: none !important;
    width: auto !important;
  }

  #alt-sweeteners-page #listRoot {
    padding: 0 !important;
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    max-width: none !important;
    width: auto !important;
  }

  .as-eyebrow {
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: var(--as-gold);
    margin-bottom: 10px;
  }

  .as-hero h1 {
    font-family: var(--as-serif);
    font-size: clamp(34px, 4.6vw, 52px);
    font-weight: 700;
    line-height: 1.08;
    color: var(--as-forest);
    letter-spacing: -0.015em;
    margin: 0 0 14px;
  }

  .as-hero-sub {
    max-width: 680px;
    font-size: 15.5px;
    color: var(--as-secondary);
    line-height: 1.65;
    margin: 0 0 24px;
  }

  /* Quiet Action Strip beneath Hero */
  .as-hero-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 16px 26px;
  }

  .as-primer-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--as-forest);
    border: 1px solid var(--as-forest);
    border-radius: 999px;
    padding: 9px 18px;
    color: #FAF6EF;
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(17, 34, 23, 0.14);
    transition: all 0.22s var(--as-ease);
  }

  .as-primer-link:hover {
    background: var(--as-emerald-accent);
    border-color: var(--as-emerald-accent);
    transform: translateY(-1px);
  }

  .as-goal-inline {
    display: inline-flex;
    align-items: center;
    gap: 10px;
  }

  .as-goal-inline label {
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 500;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--as-muted);
  }

  .as-goal-select {
    appearance: none;
    -webkit-appearance: none;
    background-color: var(--as-card);
    border: 1px solid var(--as-line-strong);
    border-radius: 8px;
    color: var(--as-forest);
    font-family: var(--as-sans);
    font-size: 13px;
    font-weight: 500;
    padding: 7px 30px 7px 12px;
    cursor: pointer;
    outline: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23112217' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
  }

  .as-goal-select:hover,
  .as-goal-select:focus {
    border-color: var(--as-gold);
    box-shadow: 0 0 0 3px var(--as-gold-soft);
  }

  /* Category Tabs & Climate Toggle Bar */
  .as-tab-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 14px 20px;
    border-bottom: 1px solid var(--as-line-strong);
    margin-bottom: 10px;
  }

  .as-category-tabs {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 22px;
  }

  .as-cat-tab {
    position: relative;
    background: none;
    border: none;
    padding: 13px 0;
    font-family: var(--as-mono);
    font-size: 11px;
    font-weight: 500;
    letter-spacing: 0.07em;
    text-transform: uppercase;
    color: var(--as-muted);
    cursor: pointer;
    transition: color 0.2s ease;
  }

  .as-cat-tab:hover {
    color: var(--as-forest);
  }

  .as-cat-tab.active {
    color: var(--as-forest);
    font-weight: 600;
  }

  .as-cat-tab.active::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: -1px;
    height: 2.5px;
    background: var(--as-gold);
  }

  .as-cat-tab.tab-all {
    font-size: 10.5px;
  }

  .as-climate-switch {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px;
    border-radius: 999px;
    background: #EAE2D3;
    border: 1px solid var(--as-line);
    margin-bottom: 8px;
  }

  .as-climate-btn {
    border: none;
    background: transparent;
    color: var(--as-secondary);
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    padding: 6px 12px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  .as-climate-btn.active-ideal {
    background: var(--as-forest);
    color: #FAF6EF;
    box-shadow: 0 2px 6px rgba(17, 34, 23, 0.18);
  }

  .as-climate-btn.active-monsoon {
    background: var(--as-monsoon);
    color: #FFFFFF;
    box-shadow: 0 2px 6px rgba(20, 99, 127, 0.24);
  }

  /* Monsoon Notice Banner */
  .as-monsoon-notice {
    display: none;
    align-items: center;
    gap: 10px;
    padding: 11px 16px;
    margin: 14px 0 10px;
    border-radius: 8px;
    background: var(--as-monsoon-bg);
    border: 1px solid rgba(20, 99, 127, 0.22);
    border-left: 3px solid var(--as-monsoon);
    color: #0F4B61;
    font-size: 13px;
  }

  #alt-sweeteners-page.monsoon-mode .as-monsoon-notice {
    display: flex;
  }

  /* Editorial Index List */
  .as-group-subhead {
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--as-gold);
    padding: 26px 0 10px;
    border-bottom: 1px solid var(--as-line-strong);
  }

  .as-editorial-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 14px;
  }

  .as-sw-row {
    position: relative;
    display: grid;
    grid-template-columns: minmax(220px, 1.05fr) minmax(300px, 1.85fr) auto;
    gap: 24px;
    align-items: center;
    padding: 22px 24px;
    background: var(--as-card);
    border: 1px solid var(--as-line);
    border-radius: 12px;
    box-shadow: 0 3px 14px rgba(17, 34, 23, 0.04);
    cursor: pointer;
    overflow: hidden;
    transition: transform 0.22s var(--as-ease), box-shadow 0.22s var(--as-ease), border-color 0.22s var(--as-ease), opacity 0.22s ease;
  }

  .as-sw-row::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 3px;
    background: var(--as-gold);
    opacity: 0;
    transition: opacity 0.22s var(--as-ease);
  }

  .as-sw-row:hover {
    transform: translateY(-2px);
    border-color: var(--as-gold-line);
    box-shadow: 0 10px 26px rgba(17, 34, 23, 0.08);
  }

  .as-sw-row:hover::before {
    opacity: 1;
  }

  .as-sw-row.role-dim {
    opacity: 0.42;
  }
  .as-sw-row.role-dim:hover {
    opacity: 0.82;
  }
  .as-sw-row.role-primary {
    border-color: rgba(21, 102, 58, 0.35);
    background: #FDFEFD;
  }
  .as-sw-row.role-primary::before {
    background: var(--as-ok);
    opacity: 1;
  }
  .as-sw-row.role-co {
    border-color: var(--as-gold-line);
  }
  .as-sw-row.role-co::before {
    background: var(--as-gold);
    opacity: 1;
  }

  /* Zone 1: Identity */
  .as-zone-identity {
    display: flex;
    flex-direction: column;
    gap: 4px;
  }

  .as-title-line {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }

  .as-sw-name {
    font-family: var(--as-serif);
    font-size: 23px;
    font-weight: 700;
    color: var(--as-forest);
    line-height: 1.15;
    margin: 0;
  }

  .as-role-tag {
    font-family: var(--as-mono);
    font-size: 9.5px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 2px 8px;
    border-radius: 999px;
  }
  .as-role-tag-primary {
    color: var(--as-ok);
    background: var(--as-ok-bg);
  }
  .as-role-tag-co {
    color: var(--as-nsf);
    background: var(--as-nsf-bg);
  }

  .as-sw-sub {
    font-size: 12.5px;
    color: var(--as-muted);
  }

  .as-fssai-inline {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-top: 4px;
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }

  .as-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    flex-shrink: 0;
    display: inline-block;
  }

  .as-fssai-ok { color: var(--as-ok); }
  .as-fssai-ok .as-dot { background: var(--as-ok); }
  .as-fssai-nsf { color: var(--as-nsf); }
  .as-fssai-nsf .as-dot { background: var(--as-nsf); }
  .as-fssai-ban { color: var(--as-ban); }
  .as-fssai-ban .as-dot { background: var(--as-ban); }

  /* Zone 2: Metrics & Truth */
  .as-zone-metrics {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .as-stat-strip {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px 14px;
    font-family: var(--as-mono);
    font-size: 11.5px;
    font-weight: 500;
    color: var(--as-forest);
  }

  .as-stat-item {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .as-stat-key {
    color: var(--as-muted);
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }

  .as-stat-sep {
    color: rgba(18, 34, 23, 0.22);
    user-select: none;
  }

  .as-risk-low { color: var(--as-ok); }
  .as-risk-low .as-dot { background: var(--as-ok); }
  .as-risk-mod { color: var(--as-nsf); }
  .as-risk-mod .as-dot { background: var(--as-nsf); }
  .as-risk-high { color: var(--as-high); }
  .as-risk-high .as-dot { background: var(--as-high); }
  .as-risk-vhigh { color: var(--as-ban); }
  .as-risk-vhigh .as-dot { background: var(--as-ban); }

  #alt-sweeteners-page.monsoon-mode .as-risk-vhigh .as-dot {
    animation: asPulseDot 1.4s infinite ease-in-out;
  }

  @keyframes asPulseDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.35; transform: scale(1.45); }
  }

  .as-short-truth {
    font-size: 13.5px;
    color: var(--as-secondary);
    line-height: 1.55;
    margin: 0;
  }

  .as-micro-bar-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 2px;
  }

  .as-micro-bar-track {
    width: 82px;
    height: 3px;
    background: rgba(18, 34, 23, 0.10);
    border-radius: 99px;
    overflow: hidden;
  }

  .as-micro-bar-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--as-emerald-accent), var(--as-gold));
  }

  .as-micro-bar-label {
    font-family: var(--as-mono);
    font-size: 9.5px;
    color: var(--as-muted);
    letter-spacing: 0.04em;
  }

  /* Zone 3: Actions */
  .as-zone-actions {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .as-btn-mix {
    height: 34px;
    padding: 0 14px;
    border-radius: 999px;
    border: 1px solid var(--as-line-strong);
    background: var(--as-surface);
    color: var(--as-forest);
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 500;
    letter-spacing: 0.05em;
    cursor: pointer;
    transition: all 0.18s ease;
    white-space: nowrap;
  }

  .as-btn-mix:hover {
    border-color: var(--as-gold);
    background: var(--as-gold-soft);
    color: var(--as-forest);
  }

  .as-btn-mix.in-mix {
    background: var(--as-forest);
    border-color: var(--as-forest);
    color: #F4E0A2;
    font-weight: 600;
  }

  .as-inspect-cue {
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--as-emerald-accent);
    white-space: nowrap;
    transition: transform 0.2s var(--as-ease), color 0.2s ease;
  }

  .as-sw-row:hover .as-inspect-cue {
    color: var(--as-gold);
    transform: translateX(3px);
  }

  /* Slide-Over Bench Sheet Drawer */
  .as-drawer-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(8, 18, 12, 0.56);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 10020;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
  }

  .as-drawer-backdrop.open {
    opacity: 1;
    pointer-events: auto;
  }

  .as-drawer {
    position: fixed;
    top: 0;
    right: 0;
    width: min(600px, 100vw);
    height: 100vh;
    height: 100dvh;
    background: var(--as-surface);
    border-left: 1px solid var(--as-gold-line);
    box-shadow: -18px 0 54px rgba(10, 22, 14, 0.28);
    z-index: 10030;
    display: flex;
    flex-direction: column;
    transform: translateX(100%);
    transition: transform 0.3s var(--as-ease);
  }

  .as-drawer.open {
    transform: translateX(0);
  }

  .as-drawer-head {
    padding: 24px 28px 18px;
    background: var(--as-forest);
    color: #FAF6EF;
    border-bottom: 1px solid rgba(212, 175, 55, 0.28);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 16px;
  }

  .as-drawer-title {
    font-family: var(--as-serif);
    font-size: 30px;
    font-weight: 700;
    line-height: 1.1;
    color: #FAF6EF;
    margin: 0;
  }

  .as-drawer-sub {
    font-size: 12.5px;
    color: rgba(250, 246, 239, 0.72);
    margin-top: 4px;
    margin-bottom: 12px;
  }

  .as-drawer-meta-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
  }

  .as-fssai-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 4px 10px;
    border-radius: 999px;
  }

  .as-fssai-pill.ok { background: rgba(111, 211, 155, 0.16); color: #8AE6B3; }
  .as-fssai-pill.nsf { background: rgba(234, 182, 100, 0.18); color: #F5CE87; }
  .as-fssai-pill.ban { background: rgba(232, 124, 116, 0.20); color: #FFA8A1; }

  .as-drawer-head .as-btn-mix {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(212, 175, 55, 0.42);
    color: #FAF6EF;
  }

  .as-drawer-head .as-btn-mix:hover {
    background: rgba(212, 175, 55, 0.2);
    border-color: #D4AF37;
    color: #FFFFFF;
  }

  .as-drawer-head .as-btn-mix.in-mix {
    background: #D4AF37;
    border-color: #D4AF37;
    color: #112217;
  }

  .as-drawer-nav {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
  }

  .as-icon-btn {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(212, 175, 55, 0.30);
    color: #FAF6EF;
    width: 34px;
    height: 34px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.16s ease;
  }

  .as-icon-btn:hover {
    border-color: #D4AF37;
    background: rgba(212, 175, 55, 0.18);
    color: #FFFFFF;
  }

  .as-modal-card .as-icon-btn {
    background: var(--as-bg);
    border-color: var(--as-line-strong);
    color: var(--as-forest);
  }

  .as-modal-card .as-icon-btn:hover {
    background: var(--as-forest);
    border-color: var(--as-forest);
    color: #FAF6EF;
  }

  .as-drawer-tabs {
    display: flex;
    gap: 24px;
    padding: 0 28px;
    border-bottom: 1px solid var(--as-line);
    background: var(--as-card);
  }

  .as-d-tab {
    background: none;
    border: none;
    border-bottom: 2.5px solid transparent;
    color: var(--as-muted);
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 13px 0;
    cursor: pointer;
    transition: color 0.18s ease, border-color 0.18s ease;
  }

  .as-d-tab:hover { color: var(--as-forest); }
  .as-d-tab.active {
    color: var(--as-forest);
    font-weight: 600;
    border-bottom-color: var(--as-gold);
  }

  .as-drawer-body {
    padding: 24px 28px 40px;
    overflow-y: auto;
    flex: 1;
  }

  .as-stat-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 10px;
    margin-bottom: 22px;
  }

  .as-stat-card {
    background: var(--as-card);
    border: 1px solid var(--as-line);
    border-radius: 8px;
    padding: 12px 14px;
  }

  .as-stat-card-label {
    font-family: var(--as-mono);
    font-size: 9.5px;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--as-muted);
    margin-bottom: 4px;
  }

  .as-stat-card-val {
    font-family: var(--as-mono);
    font-size: 13.5px;
    color: var(--as-forest);
    font-weight: 600;
  }

  .as-section-block {
    margin-bottom: 22px;
  }

  .as-section-block h5 {
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--as-gold);
    margin: 0 0 7px;
  }

  .as-section-block p {
    font-size: 13.5px;
    color: var(--as-secondary);
    line-height: 1.65;
    margin: 0;
  }

  .as-fssai-card {
    background: var(--as-card);
    border: 1px solid var(--as-line);
    border-left: 3px solid var(--as-gold);
    border-radius: 8px;
    padding: 16px 18px;
  }

  .as-fssai-card.restricted {
    border-left-color: var(--as-ban);
    background: rgba(166, 44, 36, 0.05);
    border-color: rgba(166, 44, 36, 0.22);
  }

  .as-fssai-card h5 {
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--as-forest);
    margin: 0 0 6px;
  }

  .as-fssai-card p {
    font-size: 13px;
    color: var(--as-secondary);
    line-height: 1.6;
    margin: 0;
  }

  .as-fssai-extra {
    margin-top: 12px;
    padding-top: 12px;
    border-top: 1px dashed var(--as-line-strong);
    font-size: 12.5px;
    color: var(--as-muted);
    line-height: 1.55;
  }

  /* Lab Cards inside Drawer Tab 2 */
  .as-lab-panel {
    background: var(--as-card);
    border: 1px solid var(--as-line);
    border-radius: 10px;
    padding: 16px 18px;
    margin-bottom: 16px;
  }

  .as-lab-panel-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
  }

  .as-lab-panel-title {
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--as-gold);
  }

  .as-snap-stage {
    display: flex;
    align-items: center;
    gap: 18px;
  }

  .as-choco-bar {
    width: 96px;
    height: 64px;
    border-radius: 6px;
    background: linear-gradient(145deg, #4b2d1f, #2b170e);
    border: 1px solid rgba(212, 175, 55, 0.45);
    position: relative;
    cursor: pointer;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    box-shadow: 0 6px 14px rgba(17, 34, 23, 0.16);
    transition: transform 0.15s ease;
  }

  .as-choco-bar:hover { transform: scale(1.03); }
  .as-choco-bar::before {
    content: '';
    position: absolute;
    inset: 6px;
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 3px;
  }

  .as-choco-bar.snapped { animation: asSnapShake 0.35s ease; }

  .as-crack-svg {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    transition: opacity 0.15s ease;
  }

  .as-choco-bar.snapped .as-crack-svg { opacity: 1; }

  @keyframes asSnapShake {
    0% { transform: scale(1); }
    30% { transform: scale(0.95) rotate(-2deg); }
    65% { transform: scale(1.03) rotate(1.5deg); }
    100% { transform: scale(1); }
  }

  .as-btn-mini {
    background: var(--as-forest);
    border: 1px solid var(--as-forest);
    color: #FAF6EF;
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 6px 12px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.16s ease;
  }

  .as-btn-mini:hover { background: var(--as-emerald-accent); border-color: var(--as-emerald-accent); }

  .as-curve-svg {
    width: 100%;
    height: 118px;
    display: block;
    background: #FAF6EF;
    border-radius: 6px;
    padding: 4px;
  }

  .as-curve-legend {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    font-family: var(--as-mono);
    font-size: 10px;
    color: var(--as-muted);
    margin-top: 8px;
  }

  .as-matrix-2x2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
  }

  .as-matrix-cell {
    background: var(--as-card);
    border: 1px solid var(--as-line);
    border-radius: 8px;
    padding: 13px 14px;
  }

  .as-matrix-cell h6 {
    font-family: var(--as-mono);
    font-size: 9.5px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--as-gold);
    margin: 0 0 5px;
  }

  .as-matrix-cell p {
    font-size: 12.5px;
    color: var(--as-secondary);
    line-height: 1.5;
    margin: 0;
  }

  /* Myth vs Reality & Bench Quote */
  .as-myth-switch {
    display: inline-flex;
    background: #EAE2D3;
    border: 1px solid var(--as-line);
    border-radius: 6px;
    padding: 3px;
    margin-bottom: 12px;
  }

  .as-myth-btn {
    border: none;
    background: transparent;
    color: var(--as-secondary);
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 6px 12px;
    border-radius: 4px;
    cursor: pointer;
  }

  .as-myth-btn.active {
    background: var(--as-forest);
    color: #FAF6EF;
    font-weight: 600;
  }

  .as-mistakes-list {
    list-style: none;
    margin: 8px 0 0;
    padding: 0;
  }

  .as-mistakes-list li {
    font-size: 13px;
    color: var(--as-secondary);
    padding-left: 16px;
    position: relative;
    margin-bottom: 7px;
    line-height: 1.5;
  }

  .as-mistakes-list li::before {
    content: '×';
    position: absolute;
    left: 0;
    color: var(--as-ban);
    font-weight: 700;
  }

  .as-bench-quote {
    background: var(--as-forest);
    border: 1px solid rgba(212, 175, 55, 0.35);
    border-radius: 10px;
    padding: 20px 22px;
    margin-top: 18px;
  }

  .as-bench-quote-label {
    font-family: var(--as-mono);
    font-size: 9.5px;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #D4AF37;
    margin-bottom: 8px;
  }

  .as-bench-quote p {
    font-family: var(--as-serif);
    font-size: 18px;
    font-style: italic;
    color: #FAF6EF;
    line-height: 1.5;
    margin: 0;
  }

  /* Floating Bench Mixer Pill (Signature Deep Forest Green) */
  .as-mixer-pill {
    position: fixed;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%) translateY(150%);
    z-index: 9990;
    display: flex;
    align-items: center;
    gap: 12px;
    background: rgba(17, 34, 23, 0.96);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border: 1px solid rgba(212, 175, 55, 0.42);
    border-radius: 999px;
    padding: 9px 14px 9px 18px;
    box-shadow: 0 16px 44px rgba(11, 24, 17, 0.38);
    transition: transform 0.28s var(--as-ease);
    max-width: calc(100vw - 24px);
  }

  .as-mixer-pill.visible {
    transform: translateX(-50%) translateY(0);
  }

  .as-mixer-label {
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: #D4AF37;
  }

  .as-mixer-slot {
    font-size: 12.5px;
    color: #FAF6EF;
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(212, 175, 55, 0.28);
    padding: 5px 11px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
  }

  .as-mixer-slot.empty {
    color: rgba(250, 246, 239, 0.55);
    border-style: dashed;
  }

  .as-slot-x {
    cursor: pointer;
    color: rgba(250, 246, 239, 0.65);
    font-weight: 700;
  }
  .as-slot-x:hover { color: #FFA8A1; }

  .as-btn-eval {
    background: #D4AF37;
    color: #112217;
    border: none;
    font-family: var(--as-mono);
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    padding: 8px 14px;
    border-radius: 999px;
    cursor: pointer;
    white-space: nowrap;
  }

  .as-btn-eval:disabled {
    opacity: 0.42;
    cursor: not-allowed;
  }

  .as-btn-clear {
    background: none;
    border: none;
    color: rgba(250, 246, 239, 0.7);
    font-size: 12px;
    cursor: pointer;
    padding: 4px 6px;
  }
  .as-btn-clear:hover { color: #FFFFFF; }

  /* Shared Modals */
  .as-modal-backdrop {
    position: fixed;
    inset: 0;
    background: rgba(8, 18, 12, 0.62);
    backdrop-filter: blur(5px);
    -webkit-backdrop-filter: blur(5px);
    z-index: 10040;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .as-modal-backdrop.open { display: flex; }

  .as-modal-card {
    width: min(620px, 100%);
    max-height: 88vh;
    overflow-y: auto;
    background: var(--as-surface);
    border: 1px solid var(--as-gold-line);
    border-radius: 14px;
    padding: 28px;
    box-shadow: 0 24px 64px rgba(8, 18, 12, 0.34);
  }

  .as-primer-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    margin-top: 18px;
  }

  .as-primer-card {
    background: var(--as-card);
    border: 1px solid var(--as-line);
    border-radius: 10px;
    padding: 16px;
  }

  .as-primer-num {
    font-family: var(--as-mono);
    font-size: 10px;
    font-weight: 600;
    color: var(--as-gold);
    letter-spacing: 0.12em;
    margin-bottom: 5px;
  }

  .as-primer-card h4 {
    font-family: var(--as-serif);
    font-size: 17px;
    font-weight: 700;
    color: var(--as-forest);
    margin: 0 0 6px;
  }

  .as-primer-card p {
    font-size: 12.5px;
    color: var(--as-secondary);
    line-height: 1.55;
    margin: 0;
  }

  .as-meter-row { margin-bottom: 14px; }
  .as-meter-head {
    display: flex;
    justify-content: space-between;
    font-family: var(--as-mono);
    font-size: 11px;
    font-weight: 500;
    color: var(--as-forest);
    margin-bottom: 5px;
  }
  .as-meter-track {
    height: 7px;
    background: rgba(18, 34, 23, 0.10);
    border-radius: 999px;
    overflow: hidden;
  }
  .as-meter-fill {
    height: 100%;
    background: var(--as-emerald-accent);
    border-radius: 999px;
    transition: width 0.4s ease;
  }

  .as-modal-flag {
    margin-top: 14px;
    padding: 12px 14px;
    border-radius: 8px;
    font-size: 12.5px;
    background: var(--as-ban-bg);
    border: 1px solid rgba(166, 44, 36, 0.30);
    color: #7D1E18;
    line-height: 1.5;
  }

  /* Responsive */
  @media (max-width: 860px) {
    .as-sw-row {
      grid-template-columns: 1fr;
      gap: 12px;
      padding: 20px 18px;
    }
    .as-zone-actions {
      justify-content: space-between;
      padding-top: 8px;
      border-top: 1px dashed var(--as-line);
    }
  }

  @media (max-width: 768px) {
    #alt-sweeteners-page {
      padding-top: 24px;
      padding-bottom: 136px;
    }
    body:has(#beta-staging-banner) #alt-sweeteners-page {
      padding-top: 56px;
    }
    .as-container { padding: 18px 16px 28px; }
    .as-breadcrumb { display: none; }
    .as-hero-actions {
      flex-direction: column;
      align-items: stretch;
      gap: 12px;
    }
    .as-primer-link {
      justify-content: center;
      width: 100%;
    }
    .as-goal-inline {
      flex-direction: column;
      align-items: flex-start;
      gap: 6px;
      width: 100%;
    }
    .as-goal-inline label {
      white-space: nowrap;
    }
    .as-goal-select {
      width: 100%;
    }
    .as-tab-bar {
      flex-direction: column;
      align-items: flex-start;
      gap: 10px;
      border-bottom: none;
    }
    .as-category-tabs {
      flex-wrap: nowrap;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
      width: 100%;
      gap: 18px;
      border-bottom: 1px solid var(--as-line-strong);
      padding-bottom: 1px;
    }
    .as-category-tabs::-webkit-scrollbar {
      display: none;
    }
    .as-cat-tab {
      white-space: nowrap;
      flex-shrink: 0;
    }
    .as-climate-switch {
      margin-bottom: 4px;
    }
    .as-primer-grid, .as-stat-grid-3, .as-matrix-2x2 { grid-template-columns: 1fr; }
    .as-drawer-head, .as-drawer-tabs, .as-drawer-body { padding-left: 20px; padding-right: 20px; }
    .as-mixer-pill {
      bottom: calc(68px + env(safe-area-inset-bottom, 0px));
      width: calc(100vw - 24px);
      max-width: 390px;
      flex-wrap: wrap;
      border-radius: 16px;
      justify-content: center;
      padding: 10px 12px;
      gap: 7px 8px;
    }
    .as-mixer-label {
      width: 100%;
      text-align: center;
      font-size: 9.5px;
    }
    .as-mixer-slot {
      font-size: 11.5px;
      padding: 4px 10px;
    }
    .as-btn-eval {
      padding: 7px 14px;
      font-size: 10px;
    }
  }
</style>

<div id="alt-sweeteners-page">
  <main class="as-container">
    <!-- Back link & Breadcrumb -->
    <div class="as-nav-row">
      <a class="as-back-btn" href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
        <span>Back to Innovation Lab</span>
      </a>
      <div class="as-breadcrumb">
        <a href="<?php echo $pathPrefix; ?>innovation-lab">INNOVATION LAB</a>
        &nbsp;/&nbsp;
        <a href="<?php echo $pathPrefix; ?>innovation-lab#ingredient-innovation">INGREDIENTS</a>
        &nbsp;/&nbsp;
        <span>ALTERNATIVE SWEETENERS</span>
      </div>
    </div>

    <!-- Calm Editorial Hero -->
    <section class="as-hero">
      <div class="as-eyebrow">INGREDIENT INNOVATION &middot; R&amp;D BENCH</div>
      <h1>Alternative Sweeteners</h1>
      <p class="as-hero-sub">
        Sugar is 30–50% of a bar’s structure. Explore how 10 alternatives behave in bean-to-bar chocolate and Indian (FSSAI) law.
      </p>

      <div class="as-hero-actions">
        <button type="button" class="as-primer-link" id="btnOpenPrimer">4 Jobs Sugar Does (30s Primer) &rarr;</button>

        <div class="as-goal-inline">
          <label for="goalSelect">What are you making?</label>
          <select id="goalSelect" class="as-goal-select">
            <option value="none">All Applications</option>
            <option value="craft">Clean-Label Indian Craft Bar</option>
            <option value="clean-milk">Zero-Sugar Clean Milk Bar</option>
            <option value="crisp-dark">High-Snap Sugar-Free Dark</option>
            <option value="fruit">Fruit-Sweetened / No Refined Sugar</option>
          </select>
        </div>
      </div>
    </section>

    <!-- Category Tabs & Climate Stress-Test -->
    <nav class="as-tab-bar" aria-label="Sweetener categories and climate toggle">
      <div class="as-category-tabs" id="categoryTabs">
        <button type="button" class="as-cat-tab active" data-group="unrefined">01 &middot; Unrefined &amp; Traditional (4)</button>
        <button type="button" class="as-cat-tab" data-group="bulking">02 &middot; Zero &amp; Low-Cal Bulk (4)</button>
        <button type="button" class="as-cat-tab" data-group="intense">03 &middot; High-Intensity (2)</button>
        <button type="button" class="as-cat-tab tab-all" data-group="all">View All (10)</button>
      </div>

      <div class="as-climate-switch" role="group" aria-label="Climate Stress-Test">
        <button type="button" class="as-climate-btn active-ideal" id="btnIdeal">Ideal Lab</button>
        <button type="button" class="as-climate-btn" id="btnMonsoon">Monsoon (85% RH)</button>
      </div>
    </nav>

    <div class="as-monsoon-notice" role="status">
      <strong>Monsoon Stress-Test (32°C &middot; 85% RH):</strong>
      Humidity risk indicators reflect coastal Indian monsoon conditions; critical items pulse gently.
    </div>

    <!-- Editorial Index List -->
    <section id="listRoot" aria-live="polite"></section>
  </main>

  <!-- 3-Tab Slide-Over Bench Sheet Drawer -->
  <div class="as-drawer-backdrop" id="drawerBackdrop"></div>
  <aside class="as-drawer" id="drawer" aria-hidden="true">
    <div class="as-drawer-head">
      <div>
        <h2 class="as-drawer-title" id="dTitle"></h2>
        <div class="as-drawer-sub" id="dSub"></div>
        <div class="as-drawer-meta-row">
          <span class="as-fssai-pill" id="dFssaiPill"></span>
          <button type="button" class="as-btn-mix" id="dMixBtn">+ Mix</button>
        </div>
      </div>
      <div class="as-drawer-nav">
        <button type="button" class="as-icon-btn" id="btnPrev" title="Previous sweetener">&larr;</button>
        <button type="button" class="as-icon-btn" id="btnNext" title="Next sweetener">&rarr;</button>
        <button type="button" class="as-icon-btn" id="btnCloseDrawer" title="Close (Esc)">&times;</button>
      </div>
    </div>
    <div class="as-drawer-tabs">
      <button type="button" class="as-d-tab active" data-tab="basics">01. Basics &amp; FSSAI</button>
      <button type="button" class="as-d-tab" data-tab="matrix">02. In Chocolate</button>
      <button type="button" class="as-d-tab" data-tab="bench">03. Bench Notes</button>
    </div>
    <div class="as-drawer-body" id="drawerBody"></div>
  </aside>

  <!-- Floating Bench Mixer Pill -->
  <div class="as-mixer-pill" id="mixerPill">
    <span class="as-mixer-label">Bench Mixer</span>
    <span class="as-mixer-slot empty" id="slot1">Slot 1</span>
    <span style="color:rgba(250,246,239,0.55);font-family:var(--as-mono);">+</span>
    <span class="as-mixer-slot empty" id="slot2">Slot 2</span>
    <button type="button" class="as-btn-eval" id="btnEval" disabled>Evaluate Blend</button>
    <button type="button" class="as-btn-clear" id="btnClearMix">Clear</button>
  </div>

  <!-- 30-Second Primer Modal -->
  <div class="as-modal-backdrop" id="primerModal">
    <div class="as-modal-card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
        <div>
          <div class="as-eyebrow" style="margin-bottom:4px;">30-Second Primer</div>
          <h3 style="font-family:var(--as-serif);font-size:26px;font-weight:700;color:var(--as-forest);margin:0;">The 4 Jobs Sugar Does in Chocolate</h3>
        </div>
        <button type="button" class="as-icon-btn" id="btnClosePrimer" title="Close">&times;</button>
      </div>
      <div class="as-primer-grid">
        <div class="as-primer-card">
          <div class="as-primer-num">01 / VOLUME &amp; FLOW</div>
          <h4>Builds Bulk &amp; Silky Flow</h4>
          <p>Finely ground sugar crystals (~20 microns) suspend in cocoa butter so chocolate flows smoothly into moulds and melts cleanly on the tongue.</p>
        </div>
        <div class="as-primer-card">
          <div class="as-primer-num">02 / STRUCTURE</div>
          <h4>Creates the Crisp Snap</h4>
          <p>Dry, hard crystals lock with tempered cocoa butter to create a clean break. Softer or fibrous substitutes noticeably dampen snap.</p>
        </div>
        <div class="as-primer-card">
          <div class="as-primer-num">03 / HYGROSCOPICITY</div>
          <h4>Controls Moisture</h4>
          <p>Even 1–2% extra moisture makes chocolate seize into a thick paste. White sugar stays dry; many alternatives pull monsoon humidity from the air.</p>
        </div>
        <div class="as-primer-card">
          <div class="as-primer-num">04 / FLAVOUR CHEMISTRY</div>
          <h4>Shapes Browning &amp; Notes</h4>
          <p>During warm refining, reducing sugars react with milk proteins (Maillard browning) to create caramel notes—sometimes far faster than expected.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- 45-Pair Bench Mixer Synergy Modal -->
  <div class="as-modal-backdrop" id="mixerModal">
    <div class="as-modal-card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px;">
        <div>
          <div class="as-eyebrow" style="margin-bottom:4px;">2-Sweetener Synergy Check</div>
          <h3 id="mTitle" style="font-family:var(--as-serif);font-size:26px;font-weight:700;color:var(--as-forest);margin:0;"></h3>
        </div>
        <button type="button" class="as-icon-btn" id="btnCloseMixer" title="Close">&times;</button>
      </div>
      <div id="mBody"></div>
    </div>
  </div>
</div>

<script>
(() => {
  /* =========================================================================
     DATA — ALL 10 VERIFIED SWEETENERS & EXACT FSSAI RULES
     ========================================================================= */
  const GROUPS = [
    { id: 'unrefined', label: '01 · Unrefined & Traditional' },
    { id: 'bulking', label: '02 · Zero & Low-Calorie Bulking Systems' },
    { id: 'intense', label: '03 · High-Intensity Co-Sweeteners' }
  ];

  const SWEETENERS = [
    {
      id: 'khandsari',
      group: 'unrefined',
      name: 'Khandsari Sugar',
      sub: 'Desi Khand · Sulphurless Cane',
      fssaiTag: 'FSSAI Permitted',
      fssaiType: 'ok',
      sweetness: '~95–100%',
      gi: 'GI ~60–65',
      calories: '~3.8–4.0 kcal/g',
      riskIdeal: { label: 'Moderate', cls: 'as-risk-mod' },
      riskMonsoon: { label: 'High', cls: 'as-risk-high' },
      shortTruth: 'The closest 1:1 clean-label swap for white sugar in Indian bean-to-bar—crisp snap with a gentle warm cane note.',
      roles: { craft: 'primary', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'none' },
      origin: 'Traditional Indian unrefined cane sugar made without sulphur bleaching or chemical refining. It remains roughly 95%+ sucrose with trace natural molasses.',
      fssaiDetail: 'Permitted conventional cane sugar under FSSAI standards. Counts as added sugar on nutrition labels.',
      snapScore: 92,
      snapType: 'crisp',
      snapText: 'Crisp, clean break—virtually identical to refined white sucrose.',
      curvePath: 'M 10 92 Q 70 18, 150 26 T 340 76',
      curveNote: 'Fast, clean onset with a brief warm molasses tail.',
      matrix: {
        mouthfeel: 'Grinds cleanly to ~20 microns in a stone melanger with silky melt.',
        snap: 'Hard sucrose crystals lock cleanly with tempered cocoa butter.',
        heat: 'Handles standard 45°C–55°C refining and conching without premature browning.',
        climate: 'Holds slightly more residual moisture than white sugar; store sealed in monsoon.'
      },
      myth: 'Unrefined khandsari is low-GI and safe for sugar-free claims.',
      reality: 'It is still ~95%+ sucrose with a GI close to white sugar. Makers choose it for sulphurless purity and gentle Indian terroir—not low-GI claims.',
      sweetSpot: '30%–45% in dark or milk bars (nearly 1:1 with refined sugar).',
      mistakes: ['Leaving bags open in coastal humidity before grinding.', 'Expecting it to lower total sugar values on the nutrition panel.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'If you want a clean Indian label without fighting moisture seizing or masking delicate single-estate cacao, sulphurless khandsari is the most reliable workhorse.',
      metrics: { snap: 92, clean: 90, monsoon: 62, bulk: true }
    },
    {
      id: 'coconut',
      group: 'unrefined',
      name: 'Coconut Sugar',
      sub: 'Dehydrated Palm Blossom Sap',
      fssaiTag: 'FSSAI Permitted',
      fssaiType: 'ok',
      sweetness: '~90%',
      gi: 'GI 35–54',
      calories: '~3.8 kcal/g',
      riskIdeal: { label: 'High', cls: 'as-risk-high' },
      riskMonsoon: { label: 'Very High', cls: 'as-risk-vhigh' },
      shortTruth: 'Rich caramel-toffee notes for dark bars, but still 70–80% sucrose—use it for flavour, not diabetic claims.',
      roles: { craft: 'primary', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'co' },
      origin: 'Dehydrated sap tapped from coconut palm flower buds. Chemically it is still 70–80% sucrose alongside small amounts of glucose, fructose, and trace minerals.',
      fssaiDetail: 'Permitted natural sugar. Counts as added sugar on Indian nutrition panels.',
      snapScore: 80,
      snapType: 'firm',
      snapText: 'Good structural snap when properly pre-dried and refined.',
      curvePath: 'M 10 94 Q 85 28, 175 30 T 340 62',
      curveNote: 'Slightly slower onset than white sugar with lingering caramel-butterscotch warmth.',
      matrix: {
        mouthfeel: 'Slightly rustic, warm palate; pairs well with earthy or nutty cacao origins.',
        snap: 'Solid snap, though high residual moisture can soften set and dull gloss.',
        heat: 'Natural glucose/fructose speeds up Maillard browning in milk chocolate.',
        climate: 'Pulls moisture quickly in coastal humidity—thickens melanger paste if undried.'
      },
      myth: 'Coconut sugar has a flat GI of 35 and works as a diabetic-safe swap.',
      reality: 'The famous GI 35 comes from a single Philippine study; the University of Sydney GI database measured it at ~54—close to regular sugar because it is 70–80% sucrose.',
      sweetSpot: '25%–40% in bold dark bars (65%–75% cacao) where caramel notes complement the bean.',
      mistakes: ['Adding straight from the bag during monsoon without low-heat pre-drying.', 'Pairing with delicate floral single-estate beans—it can overpower subtle fruit notes.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'A quick low-temperature pre-dry before coconut sugar hits the stone melanger saves hours of fighting a thick, stubborn batch.',
      metrics: { snap: 80, clean: 82, monsoon: 38, bulk: true }
    },
    {
      id: 'jaggery',
      group: 'unrefined',
      name: 'Palm Jaggery',
      sub: 'Karupatti · Palmyra Sap',
      fssaiTag: 'FSSAI Permitted',
      fssaiType: 'ok',
      sweetness: '~80–90%',
      gi: 'GI ~40–55',
      calories: '~3.8 kcal/g',
      riskIdeal: { label: 'Very High', cls: 'as-risk-vhigh' },
      riskMonsoon: { label: 'Critical', cls: 'as-risk-vhigh' },
      shortTruth: 'Deep, smoky South Indian heritage flavour—its natural invert sugars pull monsoon moisture aggressively.',
      roles: { craft: 'co', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'none' },
      origin: 'Evaporated sap from palmyra palm trees, deeply rooted in South Indian culinary heritage. Contains sucrose plus natural invert sugars (free glucose and fructose) and minerals.',
      fssaiDetail: 'Permitted traditional sweetener. Counts as added sugar; batch moisture and composition vary widely by producer.',
      snapScore: 68,
      snapType: 'soft',
      snapText: 'Slightly softer, rustic break due to invert sugar content.',
      curvePath: 'M 10 95 Q 95 34, 190 36 T 340 54',
      curveNote: 'Deep smoky molasses curve that lingers long after the chocolate melts.',
      matrix: {
        mouthfeel: 'Rich, earthy, and complex; requires longer refining to eliminate coarse grit.',
        snap: 'Invert sugars interfere with tight crystal packing, softening snap slightly.',
        heat: 'High reducing sugars darken colour and intensify smoky notes if overheated.',
        climate: 'Very high risk of seizing in the melanger and sticky surface bloom in humid storage.'
      },
      myth: 'Powdered palm jaggery can be swapped 1:1 for cane sugar in any craft bar.',
      reality: 'Even "dry" jaggery powder holds hidden moisture and invert sugars that thicken chocolate fast unless thoroughly dehydrated first.',
      sweetSpot: '20%–35% in bold South Indian dark bars, or blended 50:50 with khandsari for stability.',
      mistakes: ['Skipping dehydration and fine sieving before refining.', 'Packing in paper-only wrappers without a moisture-barrier foil inner layer.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Wonderful for distinctive South Indian origin bars—just dehydrate it thoroughly, test batch-to-batch moisture, and lock finished bars in airtight foil.',
      metrics: { snap: 68, clean: 76, monsoon: 22, bulk: true }
    },
    {
      id: 'date',
      group: 'unrefined',
      name: 'Date Sugar',
      sub: 'Whole Dehydrated Date Powder',
      fssaiTag: 'FSSAI Permitted',
      fssaiType: 'ok',
      sweetness: '~60–70%',
      gi: 'GI ~42–55',
      calories: '~3.0–3.5 kcal/g',
      riskIdeal: { label: 'High', cls: 'as-risk-high' },
      riskMonsoon: { label: 'Very High', cls: 'as-risk-vhigh' },
      shortTruth: 'Whole ground dried dates with 8–10% natural fibre—soaks up cocoa butter and thickens chocolate fast.',
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'primary' },
      origin: 'Whole dried dates finely ground into a powder—not an extracted crystalline sugar. It retains all natural fruit sugars plus 8–10% insoluble plant fibre.',
      fssaiDetail: 'Permitted whole fruit ingredient. Allows "no refined sugar / fruit-sweetened" positioning (total natural sugars still declared).',
      snapScore: 58,
      snapType: 'soft',
      snapText: 'Soft, cushioned break rather than a glassy snap.',
      curvePath: 'M 10 95 Q 105 44, 200 42 T 340 60',
      curveNote: 'Mild, rounded fruit sweetness with soft chewy texture on the finish.',
      matrix: {
        mouthfeel: 'Insoluble fibre does not dissolve in saliva—creates a rustic, slightly chewy mouthfeel.',
        snap: 'Fibre disrupts crystal rigidity, yielding a softer, denser bar.',
        heat: 'High viscosity during refining generates extra friction heat; monitor melanger closely.',
        climate: 'Fruit solids and fibre absorb ambient moisture quickly; clumps if unsealed.'
      },
      myth: 'Date powder melts smoothly just like brown sugar once refined in a melanger.',
      reality: 'Its 8–10% plant fibre acts like a tiny sponge, soaking up cocoa butter and spiking viscosity unless you add extra fat.',
      sweetSpot: '20%–30% paired with +4% to +8% extra cocoa butter to restore moulding flow.',
      mistakes: ['Using standard fat percentages—the melted chocolate turns too thick to mould cleanly.', 'Expecting a mirror gloss and glassy snap.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Think of date powder as a whole fruit ingredient, not a sugar. Adjust your cocoa butter upward and embrace the softer, fruit-forward bite.',
      metrics: { snap: 58, clean: 80, monsoon: 35, bulk: true }
    },
    {
      id: 'allulose',
      group: 'bulking',
      name: 'Allulose',
      sub: 'D-Psicose · Rare Sugar',
      fssaiTag: 'NSF Approval Req.',
      fssaiType: 'nsf',
      sweetness: '~70%',
      gi: 'GI 0',
      calories: '~0.4 kcal/g',
      riskIdeal: { label: 'Very High', cls: 'as-risk-vhigh' },
      riskMonsoon: { label: 'Critical', cls: 'as-risk-vhigh' },
      shortTruth: 'Cleanest-tasting sugar-free base with zero cooling effect—but sets softer and hates Indian humidity.',
      roles: { craft: 'none', 'clean-milk': 'primary', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'A rare sugar naturally present in tiny amounts in figs and raisins, commercially produced by enzymatically converting fructose. Absorbed by the body but barely metabolised (~0.4 kcal/g, GI 0).',
      fssaiDetail: 'Regulated under FSSAI Non-Specified Food / Food Ingredient (NSF/FI) Regulations, 2017. Approvals are applicant- and category-specific—commercial brands must source from a supplier holding a valid NSF approval covering chocolate. US FDA "added sugar" exemptions do not automatically apply in India.',
      snapScore: 62,
      snapType: 'soft',
      snapText: 'Noticeably softer snap due to sub-zero glass transition temperature (Tg ≈ -6.5°C).',
      curvePath: 'M 10 92 Q 72 26, 155 32 T 340 78',
      curveNote: 'Remarkably close to sucrose—clean onset, zero cooling chill, zero bitter tail.',
      matrix: {
        mouthfeel: 'Silky, creamy melt with zero grittiness and zero minty cooling.',
        snap: 'Low glass transition temperature keeps the matrix slightly flexible—better in milk bars or blends.',
        heat: 'It is a reducing sugar (ketohexose) and triggers Maillard browning with milk proteins early—keep refining under 45°C.',
        climate: 'Highly hygroscopic—bars turn tacky quickly in coastal Indian humidity without high-barrier foil.'
      },
      myth: 'Allulose is a 1:1 drop-in swap for white sugar that caramelises above 45°C.',
      reality: 'Dry caramelisation starts much higher, but Maillard browning with milk proteins starts early above 45°C. Plus, the 30% sweetness gap makes solo allulose taste flat.',
      sweetSpot: '22%–28% (25% sweet spot) paired with 0.08%–0.25% monk fruit extract.',
      mistakes: ['Refining milk chocolate above 45°C—causes rapid browning and thickening.', 'Using weak packaging in Mumbai/coastal climates—surface stickiness sets in fast.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'At ~25% in a clean-label milk chocolate with a tiny touch of monk fruit, allulose delivers the most natural sugar-free melt—just respect the 45°C ceiling and airtight foil.',
      metrics: { snap: 62, clean: 96, monsoon: 24, bulk: true }
    },
    {
      id: 'erythritol',
      group: 'bulking',
      name: 'Erythritol',
      sub: 'INS 968 · Fermented Polyol',
      fssaiTag: 'FSSAI Permitted*',
      fssaiType: 'ok',
      sweetness: '~70%',
      gi: 'GI 0',
      calories: '~0.2 kcal/g',
      riskIdeal: { label: 'Low', cls: 'as-risk-low' },
      riskMonsoon: { label: 'Low', cls: 'as-risk-low' },
      shortTruth: 'Dry, crisp snap and monsoon-stable—but creates a distinct minty cooling effect above 20–25%.',
      roles: { craft: 'none', 'clean-milk': 'co', 'crisp-dark': 'primary', fruit: 'none' },
      origin: 'A 4-carbon sugar alcohol (polyol) produced by natural fermentation of glucose. Virtually zero calories (~0.2 kcal/g) and zero glycemic impact.',
      fssaiDetail: 'Permitted polyol (INS 968). Under FSSAI Labelling and Display Regulations, any product containing 10% or more polyols must carry the mandatory declaration: "Polyols may have laxative effect"—even though erythritol is clinically much gentler (~90% absorbed in the small intestine) than maltitol.',
      snapScore: 90,
      snapType: 'crisp',
      snapText: 'Firm, dry, crisp snap—holds structure well even in humid climates.',
      curvePath: 'M 10 92 Q 65 28, 145 34 T 340 86',
      curveNote: 'Clean sweetness accompanied by a noticeable cooling sensation on the tongue.',
      matrix: {
        mouthfeel: 'Strong negative heat of solution (-42.9 cal/g) pulls heat from saliva, creating a minty chill.',
        snap: 'Excellent crystal hardness and dry break; resists sticking.',
        heat: 'Heat-stable during refining; does not trigger Maillard browning.',
        climate: 'Very low hygroscopicity—one of the safest sugar-free bases for Indian monsoon.'
      },
      myth: 'Erythritol causes the same severe stomach upset as maltitol because both carry the laxative warning.',
      reality: 'The label warning is a blanket FSSAI rule for ≥10% polyols. Clinically, ~90% of erythritol is absorbed before reaching the colon, making it far gentler than maltitol.',
      sweetSpot: '15%–22% blended with allulose or inulin to keep cooling subtle while preserving snap.',
      mistakes: ['Using 30%+ solo erythritol—leads to overpowering cooling and gritty recrystallisation.', 'Forgetting the mandatory FSSAI ≥10% polyol warning on the back of the pack.'],
      voiceLabel: 'R&D Perspective',
      voiceNote: 'Rarely ideal at 100% replacement, but as a 15%–20% structural partner alongside allulose or fibre, erythritol solves both snap and monsoon stickiness.',
      metrics: { snap: 90, clean: 60, monsoon: 92, bulk: true }
    },
    {
      id: 'maltitol',
      group: 'bulking',
      name: 'Maltitol',
      sub: 'INS 965 · Disaccharide Polyol',
      fssaiTag: 'FSSAI Permitted*',
      fssaiType: 'ok',
      sweetness: '~75–90%',
      gi: 'GI ~35',
      calories: '~2.1–2.4 kcal/g',
      riskIdeal: { label: 'Low', cls: 'as-risk-low' },
      riskMonsoon: { label: 'Low', cls: 'as-risk-low' },
      shortTruth: 'Mass-market sugar-free workhorse with 1:1 snap—but carries real blood-sugar impact and strong gut distress.',
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'A disaccharide sugar alcohol made by hydrogenating maltose derived from starch. It is the primary sweetener inside most commercial supermarket "sugar-free" chocolates.',
      fssaiDetail: 'Permitted polyol (INS 965). Mandatory FSSAI declaration "Polyols may have laxative effect" applies at ≥10% usage. Clinically ferments heavily in the large intestine above ~30–50 g/day.',
      snapScore: 94,
      snapType: 'crisp',
      snapText: 'Near-identical glassy snap and sheen to regular white sugar.',
      curvePath: 'M 10 92 Q 68 20, 152 24 T 340 78',
      curveNote: 'Very close to table sugar with minimal cooling sensation.',
      matrix: {
        mouthfeel: 'Smooth, familiar melt with almost no cooling effect—why big factories love it.',
        snap: 'Near 1:1 structural replacement for sucrose in both dark and milk bars.',
        heat: 'Stable under normal conching; behaves predictably on industrial tempering lines.',
        climate: 'Low moisture pickup and long commercial shelf life.'
      },
      myth: 'Maltitol chocolate is zero-impact and keto-friendly because the front of the pack says "No Added Sugar".',
      reality: 'Crystalline maltitol has a GI of ~35 (maltitol syrup up to ~52) and ~2.1–2.4 kcal/g—part of it digests into glucose, and the rest ferments aggressively in the gut.',
      sweetSpot: '30%–45% in cost-sensitive mass-market bars (increasingly phased out by clean-label craft brands).',
      mistakes: ['Marketing maltitol bars as "keto" or "zero glycemic impact".', 'Ignoring serving-size gut tolerance limits for consumers.'],
      voiceLabel: 'R&D Perspective',
      voiceNote: 'Technically effortless in chocolate, which explains its supermarket dominance—but modern clean-label makers increasingly avoid it due to GI and digestive backlash.',
      metrics: { snap: 94, clean: 86, monsoon: 90, bulk: true }
    },
    {
      id: 'inulin',
      group: 'bulking',
      name: 'Chicory Root Inulin',
      sub: 'Prebiotic Dietary Fibre',
      fssaiTag: 'FSSAI Permitted',
      fssaiType: 'ok',
      sweetness: '~0–50%',
      gi: 'GI ~0–5',
      calories: '~1.5–2.0 kcal/g',
      riskIdeal: { label: 'High', cls: 'as-risk-high' },
      riskMonsoon: { label: 'Very High', cls: 'as-risk-vhigh' },
      shortTruth: 'A structural fibre, not a solo sweetener—chain length (DP) dictates whether it adds sweetness or thick viscosity.',
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'A soluble prebiotic dietary fibre (chains of fructose units) extracted from chicory root. Used as a bulking and fibre-enrichment ingredient rather than a standalone sweetener.',
      fssaiDetail: 'Permitted dietary fibre ingredient under FSSAI. Supports "Source of Fibre" or "High Fibre" claims when threshold levels are met.',
      snapScore: 76,
      snapType: 'firm',
      snapText: 'Adds structural body and firms up softer bases, though high doses feel dense.',
      curvePath: 'M 10 96 Q 110 64, 210 64 T 340 84',
      curveNote: 'Short-chain (oligofructose) gives mild sweetness; long-chain is nearly neutral.',
      matrix: {
        mouthfeel: 'Long-chain (DP > 23) adds creamy body but can feel pasty and spike viscosity sharply.',
        snap: 'Helps restore firmness when blended with softer sweeteners.',
        heat: 'Fine powders can clump if added too quickly to warm cocoa liquor.',
        climate: 'Hygroscopic—absorbs ambient moisture readily and causes thickening if stored poorly.'
      },
      myth: 'All chicory root inulin behaves the same in a chocolate recipe.',
      reality: 'Performance depends completely on Degree of Polymerisation (DP): short-chain (DP < 10) is mildly sweet and fluid, while long-chain (DP > 23) is unsweet and thickens paste dramatically.',
      sweetSpot: '8%–18% as a co-bulker alongside erythritol or allulose, balanced with cocoa butter & lecithin.',
      mistakes: ['Ordering generic "inulin" without specifying chain length (DP) on the spec sheet.', 'Overloading >20% per bar—triggers noticeable bloating in sensitive consumers.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Always check the DP grade on the CoA first. Omitting inulin altogether can actually keep milk chocolate viscosity cleaner and gut tolerance safer when allulose + milk powders already carry the body.',
      metrics: { snap: 76, clean: 84, monsoon: 40, bulk: true }
    },
    {
      id: 'monkfruit',
      group: 'intense',
      name: 'Monk Fruit Extract',
      sub: 'Luo Han Guo · Mogroside V',
      fssaiTag: 'NSF Approval Req.',
      fssaiType: 'nsf',
      sweetness: '150–250×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      riskIdeal: { label: 'Low', cls: 'as-risk-low' },
      riskMonsoon: { label: 'Low', cls: 'as-risk-low' },
      shortTruth: 'Pure zero-calorie sweetness with zero bulk—always a trace partner to close the 30% gap of allulose or erythritol.',
      roles: { craft: 'none', 'clean-milk': 'co', 'crisp-dark': 'co', fruit: 'none' },
      origin: 'A zero-calorie extract from the Siraitia grosvenorii fruit. Its intense sweetness comes from natural antioxidant compounds called mogrosides (primarily Mogroside V).',
      fssaiDetail: 'Regulated under FSSAI Non-Specified Food / Food Ingredient (NSF/FI) Regulations, 2017. Commercial brands must source from a supplier holding an active, category-appropriate NSF approval.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'N/A — Zero Bulk. Used under 0.25%, so it contributes no physical structure or snap.',
      curvePath: 'M 10 95 Q 115 24, 215 22 T 340 48',
      curveNote: 'Slightly delayed onset with a clean, rounded sweetness that lingers gently.',
      matrix: {
        mouthfeel: 'High-purity Mogroside V blends seamlessly with cocoa butter and milk fat.',
        snap: 'Zero structural impact—depends 100% on the bulking sweetener it is paired with.',
        heat: 'Heat-stable throughout standard chocolate refining and conching.',
        climate: 'Used in tiny fractions (<0.25%), so it has negligible effect on bar humidity risk.'
      },
      myth: 'You can make a 2-ingredient chocolate bar using just cacao and pure monk fruit extract.',
      reality: 'At 200× sweetness, you only need ~0.15% extract—leaving a massive 30%–40% missing volume hole. It must always be paired with a bulking base.',
      sweetSpot: '0.08%–0.25% (pre-blended evenly into the dry powders before entering the melanger).',
      mistakes: ['Buying cheap low-purity extracts (<25% Mogroside V)—introduces noticeable melon or herbal off-notes.', 'Dropping trace extract straight into cocoa liquor without pre-dispersing—causes uneven sweet spots.'],
      voiceLabel: 'From My Bench',
      voiceNote: 'Always verify the Mogroside V % on the CoA. Higher-purity extract looks expensive per kg, but at 0.1%–0.2% dosage it costs pennies per bar and keeps the finish dead clean.',
      metrics: { snap: 0, clean: 92, monsoon: 95, bulk: false }
    },
    {
      id: 'stevia',
      group: 'intense',
      name: 'Stevia',
      sub: 'INS 960 · Reb A vs. Reb M',
      fssaiTag: 'Restricted in Choco',
      fssaiType: 'ban',
      sweetness: '200–350×',
      gi: 'GI 0',
      calories: '0 kcal/g',
      riskIdeal: { label: 'Low', cls: 'as-risk-low' },
      riskMonsoon: { label: 'Low', cls: 'as-risk-low' },
      shortTruth: 'Common in imported sugar-free bars (Reb M is far cleaner than Reb A)—but NOT permitted in Indian chocolate under FSSAI.',
      roles: { craft: 'none', 'clean-milk': 'none', 'crisp-dark': 'none', fruit: 'none' },
      origin: 'Zero-calorie sweet compounds (steviol glycosides) extracted from Stevia rebaudiana leaves. Older Reb A extracts often taste bitter/licorice-like, while newer Reb M tastes far closer to sugar.',
      fssaiDetail: 'CRITICAL INDIA RULE: Under FSSAI’s November 23, 2023 clarification (File No. RCD-12005/1/2021-Regulatory-FSSAI), steviol glycosides (INS 960) are NOT permitted in Cocoa & Chocolate products (FCS 5.1.3) or Imitation Chocolate (FCS 5.1.4), and FBOs cannot bypass this via the NSF approval route.',
      fssaiExtra: 'Why you still see it on Indian shelves: Some small brands rely on outdated 2015–16 draft rules, declare ground stevia leaf as an herb, or register bars as Proprietary Foods / Health Supplements—all of which carry real compliance and quick-commerce delisting risk.',
      snapScore: 0,
      snapType: 'nobulk',
      snapText: 'N/A — Zero Bulk. Used in trace fractions only; contributes zero snap or volume.',
      curvePath: 'M 10 96 Q 130 26, 230 22 T 340 42',
      curveNote: 'Delayed onset; Reb A leaves a bitter/licorice tail, whereas Reb M finishes much cleaner.',
      matrix: {
        mouthfeel: 'Reb A clashes with dark chocolate bitterness; Reb M integrates much more smoothly.',
        snap: 'No structural contribution—entirely dependent on its bulking partner.',
        heat: 'Stable under normal chocolate processing temperatures.',
        climate: 'Trace dosage (<0.2%) has no impact on moisture absorption.'
      },
      myth: 'Stevia is approved across India, so any Indian chocolate brand can legally use INS 960.',
      reality: 'Stevia is approved for drinks, tabletop sachets, and select foods—NOT standard chocolate (FCS 5.1.3 / 5.1.4). Essential for decoding imported bars, but off-limits for compliant Indian chocolate scaling.',
      sweetSpot: 'Global R&D reference only: 0.05%–0.15% Reb M paired with a bulking base (outside India).',
      mistakes: ['Formulating a new Indian commercial chocolate SKU with INS 960.', 'Using cheap Reb A in high-percentage dark chocolate—amplifies astringent bitterness.'],
      voiceLabel: 'R&D Perspective',
      voiceNote: 'Every Indian food technologist should understand Reb A vs. Reb M for global label literacy—while steering commercial Indian chocolate formulations away from INS 960 to avoid compliance headaches.',
      metrics: { snap: 0, clean: 64, monsoon: 95, bulk: false }
    }
  ];

  const pageEl = document.getElementById('alt-sweeteners-page');
  let activeGroup = 'unrefined';
  let activeGoal = 'none';
  let isMonsoon = false;
  let currentDrawerId = null;
  let currentTab = 'basics';
  let mythView = 'myth';
  let mixSlots = [];

  /* Web Audio Synthesized Chocolate Snap */
  let audioCtx = null;
  function playSnapSound(type) {
    try {
      if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (audioCtx.state === 'suspended') audioCtx.resume();
      const now = audioCtx.currentTime;
      const duration = type === 'crisp' ? 0.065 : type === 'firm' ? 0.085 : 0.11;
      const bufferSize = Math.floor(audioCtx.sampleRate * duration);
      const buffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
      const data = buffer.getChannelData(0);
      for (let i = 0; i < bufferSize; i++) {
        const decay = Math.pow(1 - i / bufferSize, type === 'crisp' ? 3.5 : type === 'firm' ? 2.4 : 1.6);
        data[i] = (Math.random() * 2 - 1) * decay;
      }
      const noise = audioCtx.createBufferSource();
      noise.buffer = buffer;

      const filter = audioCtx.createBiquadFilter();
      filter.type = 'bandpass';
      filter.frequency.value = type === 'crisp' ? 2400 : type === 'firm' ? 1450 : 620;
      filter.Q.value = type === 'crisp' ? 1.4 : 0.9;

      const gain = audioCtx.createGain();
      gain.gain.setValueAtTime(type === 'crisp' ? 0.65 : type === 'firm' ? 0.5 : 0.38, now);
      gain.gain.exponentialRampToValueAtTime(0.001, now + duration);

      noise.connect(filter);
      filter.connect(gain);
      gain.connect(audioCtx.destination);
      noise.start(now);
    } catch (e) {}
  }

  /* Render Editorial Index List */
  function renderList() {
    const root = document.getElementById('listRoot');
    root.innerHTML = '';

    const groupsToRender = activeGroup === 'all'
      ? GROUPS
      : GROUPS.filter(g => g.id === activeGroup);

    groupsToRender.forEach(group => {
      if (activeGroup === 'all') {
        const sub = document.createElement('div');
        sub.className = 'as-group-subhead';
        sub.textContent = group.label;
        root.appendChild(sub);
      }

      const list = document.createElement('div');
      list.className = 'as-editorial-list';

      const items = SWEETENERS.filter(s => s.group === group.id);
      list.innerHTML = items.map(s => {
        const risk = isMonsoon ? s.riskMonsoon : s.riskIdeal;
        const inMix = mixSlots.includes(s.id);
        const fssaiCls = s.fssaiType === 'ok' ? 'as-fssai-ok' : s.fssaiType === 'nsf' ? 'as-fssai-nsf' : 'as-fssai-ban';

        let roleCls = '';
        let roleBadge = '';
        if (activeGoal !== 'none') {
          const r = s.roles[activeGoal];
          if (r === 'primary') {
            roleCls = 'role-primary';
            roleBadge = '<span class="as-role-tag as-role-tag-primary">Primary</span>';
          } else if (r === 'co') {
            roleCls = 'role-co';
            roleBadge = '<span class="as-role-tag as-role-tag-co">Co-Sweetener</span>';
          } else {
            roleCls = 'role-dim';
          }
        }

        const snapBarHtml = s.metrics.bulk
          ? `<div class="as-micro-bar-wrap">
               <div class="as-micro-bar-track"><div class="as-micro-bar-fill" style="width:${s.snapScore}%"></div></div>
               <span class="as-micro-bar-label">Snap ${s.snapScore}/100</span>
             </div>`
          : `<div class="as-micro-bar-wrap"><span class="as-micro-bar-label">Zero-Bulk Co-Sweetener &middot; Trace Use</span></div>`;

        return `
          <article class="as-sw-row ${roleCls}" data-id="${s.id}" tabindex="0" role="button" aria-label="Inspect ${s.name}">
            <div class="as-zone-identity">
              <div class="as-title-line">
                <h2 class="as-sw-name">${s.name}</h2>
                ${roleBadge}
              </div>
              <div class="as-sw-sub">${s.sub}</div>
              <div class="as-fssai-inline ${fssaiCls}">
                <span class="as-dot"></span>${s.fssaiTag}
              </div>
            </div>

            <div class="as-zone-metrics">
              <div class="as-stat-strip">
                <span class="as-stat-item"><span class="as-stat-key">Sweet</span> ${s.sweetness}</span>
                <span class="as-stat-sep">|</span>
                <span class="as-stat-item">${s.gi}</span>
                <span class="as-stat-sep">|</span>
                <span class="as-stat-item ${risk.cls}"><span class="as-dot"></span>${risk.label} Humidity</span>
              </div>
              <p class="as-short-truth">${s.shortTruth}</p>
              ${snapBarHtml}
            </div>

            <div class="as-zone-actions">
              <button type="button" class="as-btn-mix ${inMix ? 'in-mix' : ''}" data-blend="${s.id}" title="Add to Bench Mixer">
                ${inMix ? '&#10003; In Mix' : '+ Mix'}
              </button>
              <span class="as-inspect-cue">Inspect &rarr;</span>
            </div>
          </article>
        `;
      }).join('');

      root.appendChild(list);
    });

    root.querySelectorAll('.as-sw-row').forEach(row => {
      row.addEventListener('click', e => {
        if (e.target.closest('[data-blend]')) return;
        openDrawer(row.dataset.id);
      });
      row.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openDrawer(row.dataset.id);
        }
      });
    });

    root.querySelectorAll('[data-blend]').forEach(btn => {
      btn.addEventListener('click', e => {
        e.stopPropagation();
        toggleMix(btn.dataset.blend);
      });
    });
  }

  /* Slide-Over Bench Sheet Drawer */
  function openDrawer(id) {
    currentDrawerId = id;
    mythView = 'myth';
    renderDrawer();
    document.getElementById('drawerBackdrop').classList.add('open');
    document.getElementById('drawer').classList.add('open');
    document.getElementById('drawer').setAttribute('aria-hidden', 'false');
  }

  function closeDrawer() {
    document.getElementById('drawerBackdrop').classList.remove('open');
    document.getElementById('drawer').classList.remove('open');
    document.getElementById('drawer').setAttribute('aria-hidden', 'true');
  }

  function renderDrawer() {
    const s = SWEETENERS.find(x => x.id === currentDrawerId);
    if (!s) return;

    document.getElementById('dTitle').textContent = s.name;
    document.getElementById('dSub').textContent = s.sub;

    const pill = document.getElementById('dFssaiPill');
    pill.className = `as-fssai-pill ${s.fssaiType}`;
    pill.innerHTML = `<span class="as-dot" style="background:currentColor;"></span>${s.fssaiTag}`;

    const dMixBtn = document.getElementById('dMixBtn');
    const inMix = mixSlots.includes(s.id);
    dMixBtn.className = `as-btn-mix ${inMix ? 'in-mix' : ''}`;
    dMixBtn.innerHTML = inMix ? '&#10003; In Bench Mixer' : '+ Add to Bench Mixer';

    document.querySelectorAll('.as-d-tab').forEach(b => {
      b.classList.toggle('active', b.dataset.tab === currentTab);
    });

    const body = document.getElementById('drawerBody');
    if (currentTab === 'basics') {
      body.innerHTML = `
        <div class="as-stat-grid-3">
          <div class="as-stat-card"><div class="as-stat-card-label">Sweetness</div><div class="as-stat-card-val">${s.sweetness}</div></div>
          <div class="as-stat-card"><div class="as-stat-card-label">Glycemic</div><div class="as-stat-card-val">${s.gi}</div></div>
          <div class="as-stat-card"><div class="as-stat-card-label">Energy</div><div class="as-stat-card-val">${s.calories}</div></div>
        </div>
        <div class="as-section-block">
          <h5>What It Is &amp; Origin</h5>
          <p>${s.origin}</p>
        </div>
        <div class="as-fssai-card ${s.fssaiType === 'ban' ? 'restricted' : ''}">
          <h5>India (FSSAI) Regulatory Reality</h5>
          <p>${s.fssaiDetail}</p>
          ${s.fssaiExtra ? `<div class="as-fssai-extra">${s.fssaiExtra}</div>` : ''}
        </div>
      `;
    } else if (currentTab === 'matrix') {
      const snapBlock = s.snapType === 'nobulk'
        ? `
          <div class="as-snap-stage">
            <div class="as-choco-bar" style="opacity:0.5;cursor:default;">
              <span style="font-family:var(--as-mono);font-size:9.5px;color:#E7CB8B;text-align:center;">ZERO BULK<br/>TRACE ONLY</span>
            </div>
            <p style="font-size:13px;color:var(--as-secondary);margin:0;">${s.snapText}</p>
          </div>`
        : `
          <div class="as-snap-stage">
            <div class="as-choco-bar" id="snapSpecimen" title="Click to test snap">
              <svg class="as-crack-svg" viewBox="0 0 96 64" fill="none">
                <path d="M46 0 L52 22 L43 38 L55 64" stroke="#E7CB8B" stroke-width="2" stroke-linecap="round"/>
                <path d="M52 22 L66 28" stroke="#E7CB8B" stroke-width="1.2" opacity="0.75"/>
              </svg>
              <span style="font-family:var(--as-mono);font-size:9.5px;color:#E7CB8B;letter-spacing:0.08em;">CLICK</span>
            </div>
            <div>
              <div style="font-family:var(--as-mono);font-size:11.5px;font-weight:600;color:var(--as-forest);margin-bottom:4px;">Snap Score: ${s.snapScore}/100</div>
              <p style="font-size:12.5px;color:var(--as-secondary);margin:0 0 9px;">${s.snapText}</p>
              <button type="button" class="as-btn-mini" id="btnSnap">Test the Snap &#128266;</button>
            </div>
          </div>`;

      body.innerHTML = `
        <div class="as-lab-panel">
          <div class="as-lab-panel-head">
            <span class="as-lab-panel-title">Interactive Chocolate Specimen</span>
            <span style="font-family:var(--as-mono);font-size:9.5px;color:var(--as-muted);">WEB AUDIO</span>
          </div>
          ${snapBlock}
        </div>

        <div class="as-lab-panel">
          <div class="as-lab-panel-head">
            <span class="as-lab-panel-title">0s–15s Palate Sweetness Curve</span>
            <button type="button" class="as-btn-mini" id="btnReplayCurve">Replay</button>
          </div>
          <svg class="as-curve-svg" viewBox="0 0 360 112">
            <line x1="10" y1="96" x2="345" y2="96" stroke="rgba(18,34,23,0.16)" stroke-width="1"/>
            <path d="M 10 92 Q 65 18, 145 24 T 340 82" fill="none" stroke="rgba(18,34,23,0.30)" stroke-width="1.5" stroke-dasharray="4 4"/>
            <path id="activeCurve" d="${s.curvePath}" fill="none" stroke="#B8860B" stroke-width="2.6" stroke-linecap="round" style="stroke-dasharray:420;stroke-dashoffset:0;"/>
            <text x="12" y="109" fill="#5C6F63" font-size="9" font-family="IBM Plex Mono">0s</text>
            <text x="165" y="109" fill="#5C6F63" font-size="9" font-family="IBM Plex Mono">7s</text>
            <text x="325" y="109" fill="#5C6F63" font-size="9" font-family="IBM Plex Mono">15s</text>
          </svg>
          <div class="as-curve-legend">
            <span><span style="color:#B8860B;">━━</span> ${s.name}</span>
            <span><span style="color:rgba(18,34,23,0.45);">╌╌</span> White Sugar (Sucrose)</span>
          </div>
          <p style="font-size:12.5px;color:var(--as-secondary);margin:8px 0 0;">${s.curveNote}</p>
        </div>

        <div class="as-matrix-2x2">
          <div class="as-matrix-cell"><h6>Mouthfeel &amp; Melt</h6><p>${s.matrix.mouthfeel}</p></div>
          <div class="as-matrix-cell"><h6>Snap &amp; Structure</h6><p>${s.matrix.snap}</p></div>
          <div class="as-matrix-cell"><h6>Refining &amp; Heat</h6><p>${s.matrix.heat}</p></div>
          <div class="as-matrix-cell"><h6>Climate &amp; Shelf Life</h6><p>${s.matrix.climate}</p></div>
        </div>
      `;

      if (s.snapType !== 'nobulk') {
        const triggerSnap = () => {
          const el = document.getElementById('snapSpecimen');
          el.classList.remove('snapped');
          void el.offsetWidth;
          el.classList.add('snapped');
          playSnapSound(s.snapType);
        };
        document.getElementById('snapSpecimen').addEventListener('click', triggerSnap);
        document.getElementById('btnSnap').addEventListener('click', triggerSnap);
      }

      document.getElementById('btnReplayCurve').addEventListener('click', () => {
        const path = document.getElementById('activeCurve');
        path.style.transition = 'none';
        path.style.strokeDashoffset = '420';
        void path.getBoundingClientRect();
        path.style.transition = 'stroke-dashoffset 1.2s ease';
        path.style.strokeDashoffset = '0';
      });
    } else {
      body.innerHTML = `
        <div class="as-lab-panel">
          <div class="as-myth-switch">
            <button type="button" class="as-myth-btn ${mythView === 'myth' ? 'active' : ''}" data-mv="myth">Common Myth</button>
            <button type="button" class="as-myth-btn ${mythView === 'reality' ? 'active' : ''}" data-mv="reality">Lab Reality</button>
          </div>
          <p style="font-size:13.5px;color:${mythView === 'myth' ? 'var(--as-nsf)' : 'var(--as-forest)'};line-height:1.6;margin:0;">
            ${mythView === 'myth' ? `“${s.myth}”` : s.reality}
          </p>
        </div>

        <div class="as-section-block">
          <h5>Formulation Sweet Spot</h5>
          <p>${s.sweetSpot}</p>
        </div>

        <div class="as-section-block">
          <h5>2 Mistakes to Avoid</h5>
          <ul class="as-mistakes-list">
            ${s.mistakes.map(m => `<li>${m}</li>`).join('')}
          </ul>
        </div>

        <div class="as-bench-quote">
          <div class="as-bench-quote-label">${s.voiceLabel}</div>
          <p>“${s.voiceNote}”</p>
        </div>
      `;

      body.querySelectorAll('[data-mv]').forEach(btn => {
        btn.addEventListener('click', () => {
          mythView = btn.dataset.mv;
          renderDrawer();
        });
      });
    }
  }

  /* Floating Bench Mixer & 45-Pair Synergy Evaluator */
  function toggleMix(id) {
    if (mixSlots.includes(id)) {
      mixSlots = mixSlots.filter(x => x !== id);
    } else {
      if (mixSlots.length >= 2) mixSlots.shift();
      mixSlots.push(id);
    }
    renderMixerPill();
    renderList();
    if (currentDrawerId) renderDrawer();
  }

  function renderMixerPill() {
    const pill = document.getElementById('mixerPill');
    const s1 = document.getElementById('slot1');
    const s2 = document.getElementById('slot2');
    const btnEval = document.getElementById('btnEval');

    pill.classList.toggle('visible', mixSlots.length > 0);
    btnEval.disabled = mixSlots.length < 2;

    if (mixSlots[0]) {
      const sw = SWEETENERS.find(x => x.id === mixSlots[0]);
      s1.className = 'as-mixer-slot';
      s1.innerHTML = `${sw.name} <span class="as-slot-x" data-rm="${sw.id}">&times;</span>`;
    } else {
      s1.className = 'as-mixer-slot empty';
      s1.textContent = 'Slot 1';
    }

    if (mixSlots[1]) {
      const sw = SWEETENERS.find(x => x.id === mixSlots[1]);
      s2.className = 'as-mixer-slot';
      s2.innerHTML = `${sw.name} <span class="as-slot-x" data-rm="${sw.id}">&times;</span>`;
    } else {
      s2.className = 'as-mixer-slot empty';
      s2.textContent = 'Slot 2';
    }

    pill.querySelectorAll('[data-rm]').forEach(x => {
      x.addEventListener('click', () => toggleMix(x.dataset.rm));
    });
  }

  function evaluateBlend() {
    if (mixSlots.length < 2) return;
    const a = SWEETENERS.find(x => x.id === mixSlots[0]);
    const b = SWEETENERS.find(x => x.id === mixSlots[1]);
    const ids = [a.id, b.id].sort().join('+');

    let snap = 0, clean = 0, monsoon = 0, verdict = '', flag = '';

    if (!a.metrics.bulk && !b.metrics.bulk) {
      snap = 0; clean = 78; monsoon = 95;
      verdict = 'Both ingredients are high-intensity trace extracts with zero physical bulk. You cannot mould a chocolate bar with this pair alone—you must add a bulking base such as allulose, erythritol, or khandsari.';
      flag = 'Formulation Warning: Zero-bulk combination. Cannot form a solid bar matrix without a primary bulking sweetener.';
    } else {
      const bulkItems = [a, b].filter(x => x.metrics.bulk);
      snap = Math.round(bulkItems.reduce((acc, x) => acc + x.metrics.snap, 0) / bulkItems.length);
      clean = Math.round((a.metrics.clean + b.metrics.clean) / 2);
      monsoon = Math.round(bulkItems.reduce((acc, x) => acc + x.metrics.monsoon, 0) / bulkItems.length);
      if (isMonsoon) monsoon = Math.max(12, monsoon - 15);

      if (ids === 'allulose+monkfruit') {
        snap = 65; clean = 96; monsoon = isMonsoon ? 20 : 30;
        verdict = 'Gold-standard clean-label sugar-free milk chocolate pairing. Allulose supplies the silky bulk (~25%) while monk fruit (~0.1%–0.2%) closes the 30% sweetness gap cleanly with zero cooling effect. Keep refining under 45°C and use high-barrier foil.';
      } else if (ids === 'allulose+erythritol') {
        snap = 78; clean = 80; monsoon = isMonsoon ? 48 : 62;
        verdict = 'Smart structural compromise: erythritol firms up allulose’s soft snap and lowers moisture stickiness, while allulose dilutes erythritol’s minty cooling effect. Add a trace of monk fruit if you need full sucrose-level sweetness.';
      } else if (ids === 'erythritol+inulin') {
        snap = 84; clean = 74; monsoon = isMonsoon ? 54 : 68;
        verdict = 'Classic European-style sugar-free dark chocolate system. Good snap and added dietary fibre, though monitor total inulin % for viscosity and gut comfort, and remember the mandatory FSSAI ≥10% polyol warning.';
      } else if (ids === 'jaggery+khandsari' || ids === 'coconut+khandsari') {
        snap = 86; clean = 88; monsoon = isMonsoon ? 42 : 56;
        verdict = 'Balanced Indian craft blend: khandsari stabilizes snap and moisture behaviour while the palm/coconut component contributes warm caramel-molasses depth without overwhelming single-estate cacao.';
      } else {
        verdict = `Combining ${a.name} with ${b.name} balances ${a.metrics.bulk && b.metrics.bulk ? 'two distinct bulking profiles' : 'a bulking matrix with trace sweetness amplification'}. Run a 1 kg melanger trial to check viscosity, snap, and 14-day ambient humidity stability before scaling.`;
      }
    }

    if (a.id === 'stevia' || b.id === 'stevia') {
      flag = 'FSSAI Compliance Alert: Steviol glycosides (INS 960) are NOT permitted in standard Indian chocolate (FCS 5.1.3 / 5.1.4) per FSSAI’s Nov 23, 2023 clarification.';
    }

    document.getElementById('mTitle').textContent = `${a.name} + ${b.name}`;
    document.getElementById('mBody').innerHTML = `
      <div class="as-meter-row">
        <div class="as-meter-head"><span>Predicted Bar Snap</span><span>${snap}/100</span></div>
        <div class="as-meter-track"><div class="as-meter-fill" style="width:${snap}%"></div></div>
      </div>
      <div class="as-meter-row">
        <div class="as-meter-head"><span>Clean Palate Finish</span><span>${clean}/100</span></div>
        <div class="as-meter-track"><div class="as-meter-fill" style="width:${clean}%"></div></div>
      </div>
      <div class="as-meter-row">
        <div class="as-meter-head"><span>${isMonsoon ? 'Indian Monsoon Stability (32°C · 85% RH)' : 'Ambient Humidity Stability'}</span><span>${monsoon}/100</span></div>
        <div class="as-meter-track"><div class="as-meter-fill" style="width:${monsoon}%;background:${monsoon < 45 ? 'var(--as-ban)' : 'var(--as-ok)'}"></div></div>
      </div>
      <p style="font-size:13.5px;color:var(--as-secondary);line-height:1.65;margin:16px 0 0;">${verdict}</p>
      ${flag ? `<div class="as-modal-flag">${flag}</div>` : ''}
    `;
    document.getElementById('mixerModal').classList.add('open');
  }

  /* Event Wiring */
  document.querySelectorAll('#categoryTabs .as-cat-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      activeGroup = tab.dataset.group;
      document.querySelectorAll('#categoryTabs .as-cat-tab').forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      renderList();
    });
  });

  document.getElementById('goalSelect').addEventListener('change', e => {
    activeGoal = e.target.value;
    renderList();
  });

  document.getElementById('btnIdeal').addEventListener('click', () => {
    isMonsoon = false;
    pageEl.classList.remove('monsoon-mode');
    document.getElementById('btnIdeal').classList.add('active-ideal');
    document.getElementById('btnMonsoon').classList.remove('active-monsoon');
    renderList();
  });

  document.getElementById('btnMonsoon').addEventListener('click', () => {
    isMonsoon = true;
    pageEl.classList.add('monsoon-mode');
    document.getElementById('btnMonsoon').classList.add('active-monsoon');
    document.getElementById('btnIdeal').classList.remove('active-ideal');
    renderList();
  });

  document.getElementById('btnOpenPrimer').addEventListener('click', () => {
    document.getElementById('primerModal').classList.add('open');
  });
  document.getElementById('btnClosePrimer').addEventListener('click', () => {
    document.getElementById('primerModal').classList.remove('open');
  });
  document.getElementById('primerModal').addEventListener('click', e => {
    if (e.target === e.currentTarget) e.currentTarget.classList.remove('open');
  });

  document.querySelectorAll('.as-d-tab').forEach(btn => {
    btn.addEventListener('click', () => {
      currentTab = btn.dataset.tab;
      renderDrawer();
    });
  });

  document.getElementById('dMixBtn').addEventListener('click', () => {
    if (currentDrawerId) toggleMix(currentDrawerId);
  });

  document.getElementById('btnCloseDrawer').addEventListener('click', closeDrawer);
  document.getElementById('drawerBackdrop').addEventListener('click', closeDrawer);

  document.getElementById('btnPrev').addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(x => x.id === currentDrawerId);
    currentDrawerId = SWEETENERS[(idx - 1 + SWEETENERS.length) % SWEETENERS.length].id;
    mythView = 'myth';
    renderDrawer();
  });

  document.getElementById('btnNext').addEventListener('click', () => {
    const idx = SWEETENERS.findIndex(x => x.id === currentDrawerId);
    currentDrawerId = SWEETENERS[(idx + 1) % SWEETENERS.length].id;
    mythView = 'myth';
    renderDrawer();
  });

  document.getElementById('btnEval').addEventListener('click', evaluateBlend);
  document.getElementById('btnClearMix').addEventListener('click', () => {
    mixSlots = [];
    renderMixerPill();
    renderList();
    if (currentDrawerId) renderDrawer();
  });

  document.getElementById('btnCloseMixer').addEventListener('click', () => {
    document.getElementById('mixerModal').classList.remove('open');
  });
  document.getElementById('mixerModal').addEventListener('click', e => {
    if (e.target === e.currentTarget) e.currentTarget.classList.remove('open');
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
      closeDrawer();
      document.getElementById('primerModal').classList.remove('open');
      document.getElementById('mixerModal').classList.remove('open');
    }
  });

  renderList();
})();
</script>
