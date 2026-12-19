<?php
if (!defined('RT_ALLOW_ALT_SWEETENERS')) {
    http_response_code(403);
    exit('Forbidden');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>RT CHOCOS — Alternative Sweeteners (Minimal Editorial Edition)</title>
  <meta name="description" content="Explore how 10 alternative sweeteners behave in bean-to-bar chocolate and Indian (FSSAI) law — interactive R&D bench sheet, snap testing, sweetness curves, and 2-sweetener synergy mixer by RT Chocos." />
  <link rel="icon" type="image/png" href="/assets/favicon.png" />
  <link rel="canonical" href="https://www.rtchocos.com/ingredient/alternative-sugars" />

  <!-- Google Fonts: Cormorant Garamond (Display Serif), Inter (Clean Sans), JetBrains Mono (Micro-Data) -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,500&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" />

  <style>
    /* =========================================================================
       1. DESIGN TOKENS — QUIET LUXURY EDITORIAL PALETTE
       ========================================================================= */
    :root {
      --bg-deep: #0b1812;
      --bg-surface: #102119;
      --bg-elevated: #14281f;
      --bg-hover: rgba(212, 179, 106, 0.045);

      --hairline: rgba(212, 179, 106, 0.14);
      --hairline-strong: rgba(212, 179, 106, 0.30);

      --gold: #d4b36a;
      --gold-bright: #e7cb8b;
      --gold-soft: rgba(212, 179, 106, 0.12);

      --ivory: #f2efe6;
      --sage: #a7b5ab;
      --sage-muted: #75867b;

      /* Semantic Status Dots */
      --emerald: #6fd39b;
      --emerald-bg: rgba(111, 211, 155, 0.10);
      --amber: #eab664;
      --amber-bg: rgba(234, 182, 100, 0.10);
      --coral: #e87c74;
      --coral-bg: rgba(232, 124, 116, 0.11);
      --monsoon: #7ec8e3;
      --monsoon-bg: rgba(126, 200, 227, 0.08);

      --font-serif: 'Cormorant Garamond', Georgia, serif;
      --font-sans: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      --font-mono: 'JetBrains Mono', ui-monospace, monospace;

      --radius-sm: 6px;
      --radius-md: 10px;
      --radius-lg: 14px;
      --ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      background-color: var(--bg-deep);
      color: var(--ivory);
      font-family: var(--font-sans);
      font-size: 14px;
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    body {
      min-height: 100vh;
      background-color: var(--bg-deep);
      padding-bottom: 108px;
      transition: background-image 0.45s ease;
    }

    body.monsoon-mode {
      background-image: radial-gradient(circle at 82% 0%, rgba(126, 200, 227, 0.09), transparent 48%);
    }

    /* =========================================================================
       2. ULTRA-CLEAN TOP BAR
       ========================================================================= */
    .topbar {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(11, 24, 18, 0.90);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--hairline);
    }

    .topbar-inner {
      max-width: 1120px;
      margin: 0 auto;
      padding: 16px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: var(--gold);
      font-family: var(--font-serif);
      font-size: 19px;
      font-weight: 600;
      letter-spacing: 0.16em;
    }

    .breadcrumb {
      font-family: var(--font-mono);
      font-size: 10.5px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--sage-muted);
    }

    .breadcrumb a {
      color: var(--sage-muted);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .breadcrumb a:hover {
      color: var(--gold-bright);
    }

    .breadcrumb span {
      color: var(--sage);
    }

    /* =========================================================================
       3. MAIN CONTAINER & CALM EDITORIAL HERO
       ========================================================================= */
    .container {
      max-width: 1120px;
      margin: 0 auto;
      padding: 48px 28px 32px;
    }

    .hero {
      margin-bottom: 40px;
    }

    .eyebrow {
      font-family: var(--font-mono);
      font-size: 10.5px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 10px;
    }

    .hero h1 {
      font-family: var(--font-serif);
      font-size: clamp(38px, 5vw, 54px);
      font-weight: 600;
      line-height: 1.04;
      color: var(--ivory);
      letter-spacing: -0.015em;
      margin-bottom: 14px;
    }

    .hero-sub {
      max-width: 680px;
      font-size: 15px;
      color: var(--sage);
      line-height: 1.6;
      margin-bottom: 24px;
    }

    /* Quiet Action Strip beneath Hero Subtitle */
    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 24px;
    }

    .primer-link {
      background: none;
      border: none;
      padding: 4px 0;
      color: var(--gold-bright);
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      border-bottom: 1px solid rgba(212, 179, 106, 0.35);
      transition: color 0.2s ease, border-color 0.2s ease;
    }

    .primer-link:hover {
      color: var(--ivory);
      border-bottom-color: var(--ivory);
    }

    .goal-inline {
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .goal-inline label {
      font-family: var(--font-mono);
      font-size: 10.5px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--sage-muted);
    }

    .goal-select {
      appearance: none;
      -webkit-appearance: none;
      background: transparent;
      border: none;
      border-bottom: 1px solid var(--hairline-strong);
      color: var(--ivory);
      font-family: var(--font-sans);
      font-size: 13px;
      font-weight: 500;
      padding: 4px 22px 4px 2px;
      cursor: pointer;
      outline: none;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23d4b36a' stroke-width='2'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
      background-repeat: no-repeat;
      background-position: right 2px center;
      transition: border-color 0.2s ease;
    }

    .goal-select:hover, .goal-select:focus {
      border-bottom-color: var(--gold);
    }

    .goal-select option {
      background: var(--bg-surface);
      color: var(--ivory);
    }

    /* =========================================================================
       4. FOCUSED CATEGORY TABS & CLIMATE TOGGLE BAR
       ========================================================================= */
    .tab-bar {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      border-bottom: 1px solid var(--hairline);
      margin-bottom: 8px;
    }

    .category-tabs {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 24px;
    }

    .cat-tab {
      position: relative;
      background: none;
      border: none;
      padding: 12px 0;
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--sage-muted);
      cursor: pointer;
      transition: color 0.2s ease;
    }

    .cat-tab:hover {
      color: var(--ivory);
    }

    .cat-tab.active {
      color: var(--gold-bright);
    }

    .cat-tab.active::after {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      bottom: -1px;
      height: 1.5px;
      background: var(--gold);
    }

    .cat-tab.tab-all {
      font-size: 10.5px;
      opacity: 0.78;
    }

    /* Minimal Climate Toggle */
    .climate-switch {
      display: inline-flex;
      align-items: center;
      gap: 4px;
      padding: 3px;
      border-radius: 999px;
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      margin-bottom: 8px;
    }

    .climate-btn {
      border: none;
      background: transparent;
      color: var(--sage-muted);
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      padding: 5px 11px;
      border-radius: 999px;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .climate-btn.active-ideal {
      background: var(--bg-elevated);
      color: var(--gold-bright);
    }

    .climate-btn.active-monsoon {
      background: rgba(126, 200, 227, 0.16);
      color: var(--monsoon);
    }

    /* Subtle 1-Line Monsoon Notice */
    .monsoon-notice {
      display: none;
      align-items: center;
      gap: 10px;
      padding: 10px 14px;
      margin: 14px 0 6px;
      border-radius: var(--radius-sm);
      background: var(--monsoon-bg);
      border-left: 2px solid var(--monsoon);
      color: #c9eaf7;
      font-size: 12.5px;
    }

    body.monsoon-mode .monsoon-notice {
      display: flex;
    }

    /* =========================================================================
       5. SPACIOUS EDITORIAL INDEX LIST (3 CLEAN ZONES PER ROW)
       ========================================================================= */
    .group-subhead {
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--gold);
      padding: 26px 0 8px;
      border-bottom: 1px solid var(--hairline);
    }

    .editorial-list {
      display: flex;
      flex-direction: column;
    }

    .sw-row {
      position: relative;
      display: grid;
      grid-template-columns: minmax(220px, 1.05fr) minmax(300px, 1.85fr) auto;
      gap: 24px;
      align-items: center;
      padding: 22px 12px;
      border-bottom: 1px solid var(--hairline);
      cursor: pointer;
      transition: background-color 0.22s var(--ease), opacity 0.22s ease;
    }

    /* Subtle left hairline accent on hover */
    .sw-row::before {
      content: '';
      position: absolute;
      left: 0;
      top: 14px;
      bottom: 14px;
      width: 2px;
      background: var(--gold);
      opacity: 0;
      transform: scaleY(0.4);
      transition: opacity 0.22s var(--ease), transform 0.22s var(--ease);
    }

    .sw-row:hover {
      background-color: var(--bg-hover);
    }

    .sw-row:hover::before {
      opacity: 1;
      transform: scaleY(1);
    }

    /* Goal Filtering States */
    .sw-row.role-dim {
      opacity: 0.34;
    }
    .sw-row.role-dim:hover {
      opacity: 0.72;
    }
    .sw-row.role-primary::before {
      background: var(--emerald);
      opacity: 1;
      transform: scaleY(1);
    }
    .sw-row.role-co::before {
      background: var(--gold);
      opacity: 1;
      transform: scaleY(1);
    }

    /* Zone 1: Identity */
    .zone-identity {
      display: flex;
      flex-direction: column;
      gap: 3px;
    }

    .sw-title-line {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .sw-name {
      font-family: var(--font-serif);
      font-size: 24px;
      font-weight: 600;
      color: var(--ivory);
      line-height: 1.1;
      letter-spacing: -0.01em;
    }

    .role-tag {
      font-family: var(--font-mono);
      font-size: 9.5px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 2px 7px;
      border-radius: 999px;
    }
    .role-tag-primary {
      color: var(--emerald);
      background: var(--emerald-bg);
    }
    .role-tag-co {
      color: var(--gold-bright);
      background: var(--gold-soft);
    }

    .sw-sub {
      font-size: 12px;
      color: var(--sage-muted);
    }

    .fssai-inline {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 4px;
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.06em;
      text-transform: uppercase;
    }

    .dot {
      width: 6px;
      height: 6px;
      border-radius: 50%;
      flex-shrink: 0;
      display: inline-block;
    }

    .fssai-ok { color: var(--emerald); }
    .fssai-ok .dot { background: var(--emerald); }
    .fssai-nsf { color: var(--amber); }
    .fssai-nsf .dot { background: var(--amber); }
    .fssai-ban { color: var(--coral); }
    .fssai-ban .dot { background: var(--coral); }

    /* Zone 2: Scannable Micro-Metrics & Insight */
    .zone-metrics {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .stat-strip {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px 16px;
      font-family: var(--font-mono);
      font-size: 11.5px;
      color: var(--ivory);
    }

    .stat-item {
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .stat-key {
      color: var(--sage-muted);
      font-size: 10px;
      text-transform: uppercase;
      letter-spacing: 0.06em;
    }

    .stat-sep {
      color: var(--hairline-strong);
      user-select: none;
    }

    .risk-low { color: var(--emerald); }
    .risk-low .dot { background: var(--emerald); }
    .risk-mod { color: var(--amber); }
    .risk-mod .dot { background: var(--amber); }
    .risk-high { color: #f2a266; }
    .risk-high .dot { background: #f2a266; }
    .risk-vhigh { color: var(--coral); }
    .risk-vhigh .dot { background: var(--coral); }

    body.monsoon-mode .risk-vhigh .dot {
      animation: pulseDot 1.4s infinite ease-in-out;
    }

    @keyframes pulseDot {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.35; transform: scale(1.45); }
    }

    .short-truth {
      font-size: 13.5px;
      color: var(--sage);
      line-height: 1.5;
    }

    /* Subtle Snap vs Stability Hairline Accent */
    .micro-bar-wrap {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 2px;
      opacity: 0.55;
      transition: opacity 0.2s ease;
    }

    .sw-row:hover .micro-bar-wrap {
      opacity: 1;
    }

    .micro-bar-track {
      width: 72px;
      height: 2px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 99px;
      overflow: hidden;
    }

    .micro-bar-fill {
      height: 100%;
      background: var(--gold);
    }

    .micro-bar-label {
      font-family: var(--font-mono);
      font-size: 9.5px;
      color: var(--sage-muted);
      letter-spacing: 0.04em;
    }

    /* Zone 3: Quiet Actions */
    .zone-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .btn-mix-circle {
      height: 32px;
      padding: 0 12px;
      border-radius: 999px;
      border: 1px solid var(--hairline-strong);
      background: transparent;
      color: var(--sage);
      font-family: var(--font-mono);
      font-size: 10.5px;
      letter-spacing: 0.06em;
      cursor: pointer;
      transition: all 0.18s ease;
      white-space: nowrap;
    }

    .btn-mix-circle:hover {
      border-color: var(--gold);
      color: var(--gold-bright);
    }

    .btn-mix-circle.in-mix {
      background: var(--gold);
      border-color: var(--gold);
      color: var(--bg-deep);
      font-weight: 600;
    }

    .inspect-cue {
      font-family: var(--font-mono);
      font-size: 10.5px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--gold);
      white-space: nowrap;
      transition: transform 0.2s var(--ease), color 0.2s ease;
    }

    .sw-row:hover .inspect-cue {
      color: var(--gold-bright);
      transform: translateX(3px);
    }

    /* =========================================================================
       6. 3-TAB SLIDE-OVER BENCH SHEET DRAWER
       ========================================================================= */
    .drawer-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(4, 10, 7, 0.72);
      backdrop-filter: blur(4px);
      z-index: 60;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease;
    }

    .drawer-backdrop.open {
      opacity: 1;
      pointer-events: auto;
    }

    .drawer {
      position: fixed;
      top: 0;
      right: 0;
      width: min(600px, 100vw);
      height: 100vh;
      background: #0d1c15;
      border-left: 1px solid var(--hairline-strong);
      box-shadow: -16px 0 48px rgba(0, 0, 0, 0.55);
      z-index: 70;
      display: flex;
      flex-direction: column;
      transform: translateX(100%);
      transition: transform 0.3s var(--ease);
    }

    .drawer.open {
      transform: translateX(0);
    }

    .drawer-head {
      padding: 24px 28px 18px;
      border-bottom: 1px solid var(--hairline);
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 16px;
    }

    .drawer-title {
      font-family: var(--font-serif);
      font-size: 32px;
      font-weight: 600;
      line-height: 1.08;
      color: var(--ivory);
    }

    .drawer-sub {
      font-size: 12.5px;
      color: var(--sage-muted);
      margin-top: 4px;
      margin-bottom: 10px;
    }

    .drawer-meta-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .fssai-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 3px 9px;
      border-radius: 999px;
    }

    .fssai-pill.ok { background: var(--emerald-bg); color: var(--emerald); }
    .fssai-pill.nsf { background: var(--amber-bg); color: var(--amber); }
    .fssai-pill.ban { background: var(--coral-bg); color: var(--coral); }

    .drawer-nav {
      display: flex;
      align-items: center;
      gap: 6px;
      flex-shrink: 0;
    }

    .icon-btn {
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      color: var(--sage);
      width: 32px;
      height: 32px;
      border-radius: var(--radius-sm);
      cursor: pointer;
      font-size: 14px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.16s ease;
    }

    .icon-btn:hover {
      border-color: var(--gold);
      color: var(--gold-bright);
    }

    .drawer-tabs {
      display: flex;
      gap: 24px;
      padding: 0 28px;
      border-bottom: 1px solid var(--hairline);
      background: rgba(11, 24, 18, 0.45);
    }

    .d-tab {
      background: none;
      border: none;
      border-bottom: 2px solid transparent;
      color: var(--sage-muted);
      font-family: var(--font-mono);
      font-size: 10.5px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 13px 0;
      cursor: pointer;
      transition: color 0.18s ease, border-color 0.18s ease;
    }

    .d-tab:hover { color: var(--ivory); }
    .d-tab.active {
      color: var(--gold-bright);
      border-bottom-color: var(--gold);
    }

    .drawer-body {
      padding: 24px 28px 40px;
      overflow-y: auto;
      flex: 1;
    }

    .stat-grid-3 {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 10px;
      margin-bottom: 22px;
    }

    .stat-card {
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-sm);
      padding: 12px 14px;
    }

    .stat-card-label {
      font-family: var(--font-mono);
      font-size: 9.5px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--sage-muted);
      margin-bottom: 4px;
    }

    .stat-card-val {
      font-family: var(--font-mono);
      font-size: 13.5px;
      color: var(--gold-bright);
      font-weight: 500;
    }

    .section-block {
      margin-bottom: 22px;
    }

    .section-block h5 {
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 7px;
    }

    .section-block p {
      font-size: 13.5px;
      color: var(--sage);
      line-height: 1.65;
    }

    .fssai-card {
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      border-left: 3px solid var(--gold);
      border-radius: var(--radius-sm);
      padding: 16px 18px;
    }

    .fssai-card.restricted {
      border-left-color: var(--coral);
      background: rgba(232, 124, 116, 0.05);
    }

    .fssai-card h5 {
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--ivory);
      margin-bottom: 6px;
    }

    .fssai-card p {
      font-size: 13px;
      color: var(--sage);
      line-height: 1.6;
    }

    .fssai-extra {
      margin-top: 12px;
      padding-top: 12px;
      border-top: 1px dashed var(--hairline);
      font-size: 12.5px;
      color: var(--sage-muted);
      line-height: 1.55;
    }

    /* Lab Cards inside Drawer Tab 2 */
    .lab-panel {
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-md);
      padding: 16px 18px;
      margin-bottom: 16px;
    }

    .lab-panel-head {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }

    .lab-panel-title {
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--gold);
    }

    .snap-stage {
      display: flex;
      align-items: center;
      gap: 18px;
    }

    .choco-bar {
      width: 96px;
      height: 64px;
      border-radius: 6px;
      background: linear-gradient(145deg, #4b2d1f, #2b170e);
      border: 1px solid rgba(212, 179, 106, 0.28);
      position: relative;
      cursor: pointer;
      flex-shrink: 0;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      transition: transform 0.15s ease;
    }

    .choco-bar:hover { transform: scale(1.03); }
    .choco-bar::before {
      content: '';
      position: absolute;
      inset: 6px;
      border: 1px solid rgba(255, 255, 255, 0.08);
      border-radius: 3px;
    }

    .choco-bar.snapped { animation: snapShake 0.35s ease; }

    .crack-svg {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      opacity: 0;
      transition: opacity 0.15s ease;
    }

    .choco-bar.snapped .crack-svg { opacity: 1; }

    @keyframes snapShake {
      0% { transform: scale(1); }
      30% { transform: scale(0.95) rotate(-2deg); }
      65% { transform: scale(1.03) rotate(1.5deg); }
      100% { transform: scale(1); }
    }

    .btn-mini {
      background: var(--gold-soft);
      border: 1px solid var(--hairline-strong);
      color: var(--gold-bright);
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 6px 11px;
      border-radius: var(--radius-sm);
      cursor: pointer;
      transition: background 0.16s ease;
    }

    .btn-mini:hover { background: rgba(212, 179, 106, 0.22); }

    .curve-svg {
      width: 100%;
      height: 116px;
      display: block;
    }

    .curve-legend {
      display: flex;
      gap: 16px;
      font-family: var(--font-mono);
      font-size: 10px;
      color: var(--sage-muted);
      margin-top: 6px;
    }

    .matrix-2x2 {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
    }

    .matrix-cell {
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-sm);
      padding: 13px 14px;
    }

    .matrix-cell h6 {
      font-family: var(--font-mono);
      font-size: 9.5px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 5px;
    }

    .matrix-cell p {
      font-size: 12.5px;
      color: var(--sage);
      line-height: 1.5;
    }

    /* Drawer Tab 3: Myth vs Reality & Signature Quote */
    .myth-switch {
      display: inline-flex;
      background: var(--bg-deep);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-sm);
      padding: 3px;
      margin-bottom: 12px;
    }

    .myth-btn {
      border: none;
      background: transparent;
      color: var(--sage-muted);
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 6px 12px;
      border-radius: 4px;
      cursor: pointer;
    }

    .myth-btn.active {
      background: var(--gold);
      color: var(--bg-deep);
      font-weight: 600;
    }

    .mistakes-list {
      list-style: none;
      margin-top: 8px;
    }

    .mistakes-list li {
      font-size: 13px;
      color: var(--sage);
      padding-left: 16px;
      position: relative;
      margin-bottom: 7px;
      line-height: 1.5;
    }

    .mistakes-list li::before {
      content: '×';
      position: absolute;
      left: 0;
      color: var(--coral);
      font-weight: 700;
    }

    .bench-quote {
      background: linear-gradient(135deg, rgba(212, 179, 106, 0.08), rgba(16, 33, 25, 0.9));
      border: 1px solid var(--hairline-strong);
      border-radius: var(--radius-md);
      padding: 18px 20px;
      margin-top: 18px;
    }

    .bench-quote-label {
      font-family: var(--font-mono);
      font-size: 9.5px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 6px;
    }

    .bench-quote p {
      font-family: var(--font-serif);
      font-size: 19px;
      font-style: italic;
      color: var(--ivory);
      line-height: 1.45;
    }

    /* =========================================================================
       7. FLOATING BENCH MIXER PILL & MODALS (PRIMER + SYNERGY)
       ========================================================================= */
    .mixer-pill {
      position: fixed;
      bottom: 22px;
      left: 50%;
      transform: translateX(-50%) translateY(130%);
      z-index: 50;
      display: flex;
      align-items: center;
      gap: 12px;
      background: rgba(15, 31, 24, 0.94);
      backdrop-filter: blur(14px);
      border: 1px solid var(--hairline-strong);
      border-radius: 999px;
      padding: 9px 14px 9px 18px;
      box-shadow: 0 16px 44px rgba(0, 0, 0, 0.58);
      transition: transform 0.28s var(--ease);
      max-width: calc(100vw - 24px);
    }

    .mixer-pill.visible {
      transform: translateX(-50%) translateY(0);
    }

    .mixer-label {
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--gold);
    }

    .mixer-slot {
      font-size: 12.5px;
      color: var(--ivory);
      background: var(--bg-deep);
      border: 1px solid var(--hairline);
      padding: 5px 11px;
      border-radius: 999px;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .mixer-slot.empty {
      color: var(--sage-muted);
      border-style: dashed;
    }

    .slot-x {
      cursor: pointer;
      color: var(--sage-muted);
      font-weight: 600;
    }
    .slot-x:hover { color: var(--coral); }

    .btn-eval {
      background: var(--gold);
      color: var(--bg-deep);
      border: none;
      font-family: var(--font-mono);
      font-size: 10.5px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 7px 14px;
      border-radius: 999px;
      cursor: pointer;
    }

    .btn-eval:disabled {
      opacity: 0.38;
      cursor: not-allowed;
    }

    .btn-clear {
      background: none;
      border: none;
      color: var(--sage-muted);
      font-size: 12px;
      cursor: pointer;
      padding: 4px 6px;
    }
    .btn-clear:hover { color: var(--ivory); }

    /* Shared Modal Backdrop & Card */
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(4, 10, 7, 0.78);
      backdrop-filter: blur(5px);
      z-index: 80;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .modal-backdrop.open { display: flex; }

    .modal-card {
      width: min(600px, 100%);
      max-height: 88vh;
      overflow-y: auto;
      background: #0e1e17;
      border: 1px solid var(--hairline-strong);
      border-radius: var(--radius-lg);
      padding: 28px;
      box-shadow: 0 24px 64px rgba(0, 0, 0, 0.65);
    }

    .primer-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-top: 18px;
    }

    .primer-card {
      background: var(--bg-surface);
      border: 1px solid var(--hairline);
      border-radius: var(--radius-md);
      padding: 16px;
    }

    .primer-num {
      font-family: var(--font-mono);
      font-size: 10px;
      color: var(--gold);
      letter-spacing: 0.12em;
      margin-bottom: 5px;
    }

    .primer-card h4 {
      font-size: 14px;
      font-weight: 600;
      color: var(--ivory);
      margin-bottom: 6px;
    }

    .primer-card p {
      font-size: 12.5px;
      color: var(--sage);
      line-height: 1.55;
    }

    .meter-row { margin-bottom: 14px; }
    .meter-head {
      display: flex;
      justify-content: space-between;
      font-family: var(--font-mono);
      font-size: 11px;
      color: var(--sage);
      margin-bottom: 5px;
    }
    .meter-track {
      height: 6px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 999px;
      overflow: hidden;
    }
    .meter-fill {
      height: 100%;
      background: var(--gold);
      border-radius: 999px;
      transition: width 0.4s ease;
    }

    .modal-flag {
      margin-top: 14px;
      padding: 12px 14px;
      border-radius: var(--radius-sm);
      font-size: 12.5px;
      background: var(--coral-bg);
      border: 1px solid rgba(232, 124, 116, 0.35);
      color: #f7b6b1;
      line-height: 1.5;
    }

    /* =========================================================================
       8. RESPONSIVE BREAKPOINTS
       ========================================================================= */
    @media (max-width: 860px) {
      .sw-row {
        grid-template-columns: 1fr;
        gap: 12px;
        padding: 20px 10px;
      }
      .zone-actions {
        justify-content: space-between;
        padding-top: 6px;
      }
      .breadcrumb { display: none; }
    }

    @media (max-width: 600px) {
      .topbar-inner { padding: 14px 18px; }
      .container { padding: 32px 18px 24px; }
      .category-tabs { gap: 16px; }
      .primer-grid, .stat-grid-3, .matrix-2x2 { grid-template-columns: 1fr; }
      .drawer-head, .drawer-tabs, .drawer-body { padding-left: 20px; padding-right: 20px; }
      .mixer-pill { flex-wrap: wrap; border-radius: 16px; justify-content: center; padding: 12px; }
    }
  </style>
</head>
<body>

  <!-- 1. ULTRA-CLEAN TOP BAR -->
  <header class="topbar">
    <div class="topbar-inner">
      <a class="brand" href="/">
        <svg width="20" height="26" viewBox="0 0 24 32" fill="none" aria-hidden="true">
          <path d="M12 2C6.5 6.5 3.5 11.8 3.5 16.5C3.5 22.2 7.2 27.5 12 30C16.8 27.5 20.5 22.2 20.5 16.5C20.5 11.8 17.5 6.5 12 2Z" stroke="#d4b36a" stroke-width="1.5"/>
          <path d="M12 4.5V27.5" stroke="#d4b36a" stroke-width="1.1" stroke-dasharray="2 2"/>
          <ellipse cx="12" cy="16" rx="4.5" ry="7.5" stroke="#d4b36a" stroke-width="1.1" opacity="0.65"/>
        </svg>
        RT CHOCOS
      </a>
      <div class="breadcrumb"><a href="/innovation-lab#ingredient-innovation">INNOVATION LAB</a> &nbsp;/&nbsp; <span>ALTERNATIVE SWEETENERS</span></div>
    </div>
  </header>

  <main class="container">
    <!-- 2. CALM EDITORIAL HERO -->
    <section class="hero">
      <div class="eyebrow">INGREDIENT INNOVATION · R&amp;D BENCH</div>
      <h1>Alternative Sweeteners</h1>
      <p class="hero-sub">
        Sugar is 30–50% of a bar’s structure. Explore how 10 alternatives behave in bean-to-bar chocolate and Indian (FSSAI) law.
      </p>

      <div class="hero-actions">
        <button class="primer-link" id="btnOpenPrimer">4 Jobs Sugar Does (30s Primer) →</button>

        <div class="goal-inline">
          <label for="goalSelect">What are you making?</label>
          <select id="goalSelect" class="goal-select">
            <option value="none">All Applications</option>
            <option value="craft">Clean-Label Indian Craft Bar</option>
            <option value="clean-milk">Zero-Sugar Clean Milk Bar</option>
            <option value="crisp-dark">High-Snap Sugar-Free Dark</option>
            <option value="fruit">Fruit-Sweetened / No Refined Sugar</option>
          </select>
        </div>
      </div>
    </section>

    <!-- 3. FOCUSED CATEGORY TABS & CLIMATE STRESS-TEST -->
    <nav class="tab-bar" aria-label="Sweetener categories and climate toggle">
      <div class="category-tabs" id="categoryTabs">
        <button class="cat-tab active" data-group="unrefined">01 · Unrefined &amp; Traditional (4)</button>
        <button class="cat-tab" data-group="bulking">02 · Zero &amp; Low-Cal Bulk (4)</button>
        <button class="cat-tab" data-group="intense">03 · High-Intensity (2)</button>
        <button class="cat-tab tab-all" data-group="all">View All (10)</button>
      </div>

      <div class="climate-switch" role="group" aria-label="Climate Stress-Test">
        <button class="climate-btn active-ideal" id="btnIdeal">Ideal Lab</button>
        <button class="climate-btn" id="btnMonsoon">Monsoon (85% RH)</button>
      </div>
    </nav>

    <div class="monsoon-notice" role="status">
      <strong>Monsoon Stress-Test (32°C · 85% RH):</strong>
      Humidity risk indicators reflect coastal Indian monsoon conditions; critical items pulse gently.
    </div>

    <!-- 4. SPACIOUS EDITORIAL INDEX LIST -->
    <section id="listRoot" aria-live="polite"></section>
  </main>

  <!-- 5. 3-TAB SLIDE-OVER BENCH SHEET DRAWER -->
  <div class="drawer-backdrop" id="drawerBackdrop"></div>
  <aside class="drawer" id="drawer" aria-hidden="true">
    <div class="drawer-head">
      <div>
        <h2 class="drawer-title" id="dTitle"></h2>
        <div class="drawer-sub" id="dSub"></div>
        <div class="drawer-meta-row">
          <span class="fssai-pill" id="dFssaiPill"></span>
          <button class="btn-mix-circle" id="dMixBtn">+ Mix</button>
        </div>
      </div>
      <div class="drawer-nav">
        <button class="icon-btn" id="btnPrev" title="Previous sweetener">←</button>
        <button class="icon-btn" id="btnNext" title="Next sweetener">→</button>
        <button class="icon-btn" id="btnCloseDrawer" title="Close (Esc)">✕</button>
      </div>
    </div>
    <div class="drawer-tabs">
      <button class="d-tab active" data-tab="basics">01. Basics &amp; FSSAI</button>
      <button class="d-tab" data-tab="matrix">02. In Chocolate</button>
      <button class="d-tab" data-tab="bench">03. Bench Notes</button>
    </div>
    <div class="drawer-body" id="drawerBody"></div>
  </aside>

  <!-- 6. DISCREET FLOATING BENCH MIXER PILL -->
  <div class="mixer-pill" id="mixerPill">
    <span class="mixer-label">Bench Mixer</span>
    <span class="mixer-slot empty" id="slot1">Slot 1</span>
    <span style="color:var(--sage-muted);font-family:var(--font-mono);">+</span>
    <span class="mixer-slot empty" id="slot2">Slot 2</span>
    <button class="btn-eval" id="btnEval" disabled>Evaluate Blend</button>
    <button class="btn-clear" id="btnClearMix">Clear</button>
  </div>

  <!-- 30-Second Primer Modal -->
  <div class="modal-backdrop" id="primerModal">
    <div class="modal-card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;">
        <div>
          <div class="eyebrow" style="margin-bottom:4px;">30-Second Primer</div>
          <h3 style="font-family:var(--font-serif);font-size:28px;font-weight:600;color:var(--ivory);">The 4 Jobs Sugar Does in Chocolate</h3>
        </div>
        <button class="icon-btn" id="btnClosePrimer" title="Close">✕</button>
      </div>
      <div class="primer-grid">
        <div class="primer-card">
          <div class="primer-num">01 / VOLUME &amp; FLOW</div>
          <h4>Builds Bulk &amp; Silky Flow</h4>
          <p>Finely ground sugar crystals (~20 microns) suspend in cocoa butter so chocolate flows smoothly into moulds and melts cleanly on the tongue.</p>
        </div>
        <div class="primer-card">
          <div class="primer-num">02 / STRUCTURE</div>
          <h4>Creates the Crisp Snap</h4>
          <p>Dry, hard crystals lock with tempered cocoa butter to create a clean break. Softer or fibrous substitutes noticeably dampen snap.</p>
        </div>
        <div class="primer-card">
          <div class="primer-num">03 / HYGROSCOPICITY</div>
          <h4>Controls Moisture</h4>
          <p>Even 1–2% extra moisture makes chocolate seize into a thick paste. White sugar stays dry; many alternatives pull monsoon humidity from the air.</p>
        </div>
        <div class="primer-card">
          <div class="primer-num">04 / FLAVOUR CHEMISTRY</div>
          <h4>Shapes Browning &amp; Notes</h4>
          <p>During warm refining, reducing sugars react with milk proteins (Maillard browning) to create caramel notes—sometimes far faster than expected.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- 45-Pair Bench Mixer Synergy Modal -->
  <div class="modal-backdrop" id="mixerModal">
    <div class="modal-card">
      <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:18px;">
        <div>
          <div class="eyebrow" style="margin-bottom:4px;">2-Sweetener Synergy Check</div>
          <h3 id="mTitle" style="font-family:var(--font-serif);font-size:28px;font-weight:600;color:var(--ivory);"></h3>
        </div>
        <button class="icon-btn" id="btnCloseMixer" title="Close">✕</button>
      </div>
      <div id="mBody"></div>
    </div>
  </div>

  <script>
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
        riskIdeal: { label: 'Moderate', cls: 'risk-mod' },
        riskMonsoon: { label: 'High', cls: 'risk-high' },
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
        riskIdeal: { label: 'High', cls: 'risk-high' },
        riskMonsoon: { label: 'Very High', cls: 'risk-vhigh' },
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
        riskIdeal: { label: 'Very High', cls: 'risk-vhigh' },
        riskMonsoon: { label: 'Critical', cls: 'risk-vhigh' },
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
        riskIdeal: { label: 'High', cls: 'risk-high' },
        riskMonsoon: { label: 'Very High', cls: 'risk-vhigh' },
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
        riskIdeal: { label: 'Very High', cls: 'risk-vhigh' },
        riskMonsoon: { label: 'Critical', cls: 'risk-vhigh' },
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
        riskIdeal: { label: 'Low', cls: 'risk-low' },
        riskMonsoon: { label: 'Low', cls: 'risk-low' },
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
        riskIdeal: { label: 'Low', cls: 'risk-low' },
        riskMonsoon: { label: 'Low', cls: 'risk-low' },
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
        riskIdeal: { label: 'High', cls: 'risk-high' },
        riskMonsoon: { label: 'Very High', cls: 'risk-vhigh' },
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
        riskIdeal: { label: 'Low', cls: 'risk-low' },
        riskMonsoon: { label: 'Low', cls: 'risk-low' },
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
        riskIdeal: { label: 'Low', cls: 'risk-low' },
        riskMonsoon: { label: 'Low', cls: 'risk-low' },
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

    /* =========================================================================
       STATE — DEFAULTS TO GROUP 1 (4 ITEMS) FOR CALM, UNCLUTTERED VIEW
       ========================================================================= */
    let activeGroup = 'unrefined';
    let activeGoal = 'none';
    let isMonsoon = false;
    let currentDrawerId = null;
    let currentTab = 'basics';
    let mythView = 'myth';
    let mixSlots = [];

    /* =========================================================================
       WEB AUDIO SYNTHESIZED CHOCOLATE SNAP
       ========================================================================= */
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

    /* =========================================================================
       RENDER EDITORIAL INDEX LIST
       ========================================================================= */
    function renderList() {
      const root = document.getElementById('listRoot');
      root.innerHTML = '';

      const groupsToRender = activeGroup === 'all'
        ? GROUPS
        : GROUPS.filter(g => g.id === activeGroup);

      groupsToRender.forEach(group => {
        if (activeGroup === 'all') {
          const sub = document.createElement('div');
          sub.className = 'group-subhead';
          sub.textContent = group.label;
          root.appendChild(sub);
        }

        const list = document.createElement('div');
        list.className = 'editorial-list';

        const items = SWEETENERS.filter(s => s.group === group.id);
        list.innerHTML = items.map(s => {
          const risk = isMonsoon ? s.riskMonsoon : s.riskIdeal;
          const inMix = mixSlots.includes(s.id);
          const fssaiCls = s.fssaiType === 'ok' ? 'fssai-ok' : s.fssaiType === 'nsf' ? 'fssai-nsf' : 'fssai-ban';

          let roleCls = '';
          let roleBadge = '';
          if (activeGoal !== 'none') {
            const r = s.roles[activeGoal];
            if (r === 'primary') {
              roleCls = 'role-primary';
              roleBadge = '<span class="role-tag role-tag-primary">Primary</span>';
            } else if (r === 'co') {
              roleCls = 'role-co';
              roleBadge = '<span class="role-tag role-tag-co">Co-Sweetener</span>';
            } else {
              roleCls = 'role-dim';
            }
          }

          const snapBarHtml = s.metrics.bulk
            ? `<div class="micro-bar-wrap">
                 <div class="micro-bar-track"><div class="micro-bar-fill" style="width:${s.snapScore}%"></div></div>
                 <span class="micro-bar-label">Snap ${s.snapScore}/100</span>
               </div>`
            : `<div class="micro-bar-wrap"><span class="micro-bar-label">Zero-Bulk Co-Sweetener · Trace Use</span></div>`;

          return `
            <article class="sw-row ${roleCls}" data-id="${s.id}" tabindex="0" role="button" aria-label="Inspect ${s.name}">
              <div class="zone-identity">
                <div class="sw-title-line">
                  <h2 class="sw-name">${s.name}</h2>
                  ${roleBadge}
                </div>
                <div class="sw-sub">${s.sub}</div>
                <div class="fssai-inline ${fssaiCls}">
                  <span class="dot"></span>${s.fssaiTag}
                </div>
              </div>

              <div class="zone-metrics">
                <div class="stat-strip">
                  <span class="stat-item"><span class="stat-key">Sweet</span> ${s.sweetness}</span>
                  <span class="stat-sep">|</span>
                  <span class="stat-item">${s.gi}</span>
                  <span class="stat-sep">|</span>
                  <span class="stat-item ${risk.cls}"><span class="dot"></span>${risk.label} Humidity</span>
                </div>
                <p class="short-truth">${s.shortTruth}</p>
                ${snapBarHtml}
              </div>

              <div class="zone-actions">
                <button class="btn-mix-circle ${inMix ? 'in-mix' : ''}" data-blend="${s.id}" title="Add to Bench Mixer">
                  ${inMix ? '✓ In Mix' : '+ Mix'}
                </button>
                <span class="inspect-cue">Inspect →</span>
              </div>
            </article>
          `;
        }).join('');

        root.appendChild(list);
      });

      // Row & Mix Button Listeners
      root.querySelectorAll('.sw-row').forEach(row => {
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

    /* =========================================================================
       SLIDE-OVER BENCH SHEET DRAWER
       ========================================================================= */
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
      pill.className = `fssai-pill ${s.fssaiType}`;
      pill.innerHTML = `<span class="dot" style="background:currentColor;"></span>${s.fssaiTag}`;

      const dMixBtn = document.getElementById('dMixBtn');
      const inMix = mixSlots.includes(s.id);
      dMixBtn.className = `btn-mix-circle ${inMix ? 'in-mix' : ''}`;
      dMixBtn.textContent = inMix ? '✓ In Bench Mixer' : '+ Add to Bench Mixer';

      document.querySelectorAll('.d-tab').forEach(b => {
        b.classList.toggle('active', b.dataset.tab === currentTab);
      });

      const body = document.getElementById('drawerBody');
      if (currentTab === 'basics') {
        body.innerHTML = `
          <div class="stat-grid-3">
            <div class="stat-card"><div class="stat-card-label">Sweetness</div><div class="stat-card-val">${s.sweetness}</div></div>
            <div class="stat-card"><div class="stat-card-label">Glycemic</div><div class="stat-card-val">${s.gi}</div></div>
            <div class="stat-card"><div class="stat-card-label">Energy</div><div class="stat-card-val">${s.calories}</div></div>
          </div>
          <div class="section-block">
            <h5>What It Is &amp; Origin</h5>
            <p>${s.origin}</p>
          </div>
          <div class="fssai-card ${s.fssaiType === 'ban' ? 'restricted' : ''}">
            <h5>India (FSSAI) Regulatory Reality</h5>
            <p>${s.fssaiDetail}</p>
            ${s.fssaiExtra ? `<div class="fssai-extra">${s.fssaiExtra}</div>` : ''}
          </div>
        `;
      } else if (currentTab === 'matrix') {
        const snapBlock = s.snapType === 'nobulk'
          ? `
            <div class="snap-stage">
              <div class="choco-bar" style="opacity:0.45;cursor:default;">
                <span style="font-family:var(--font-mono);font-size:9.5px;color:var(--gold);text-align:center;">ZERO BULK<br/>TRACE ONLY</span>
              </div>
              <p style="font-size:13px;color:var(--sage);">${s.snapText}</p>
            </div>`
          : `
            <div class="snap-stage">
              <div class="choco-bar" id="snapSpecimen" title="Click to test snap">
                <svg class="crack-svg" viewBox="0 0 96 64" fill="none">
                  <path d="M46 0 L52 22 L43 38 L55 64" stroke="#e7cb8b" stroke-width="2" stroke-linecap="round"/>
                  <path d="M52 22 L66 28" stroke="#e7cb8b" stroke-width="1.2" opacity="0.7"/>
                </svg>
                <span style="font-family:var(--font-mono);font-size:9.5px;color:var(--gold-bright);letter-spacing:0.08em;">CLICK</span>
              </div>
              <div>
                <div style="font-family:var(--font-mono);font-size:11.5px;color:var(--gold-bright);margin-bottom:4px;">Snap Score: ${s.snapScore}/100</div>
                <p style="font-size:12.5px;color:var(--sage);margin-bottom:9px;">${s.snapText}</p>
                <button class="btn-mini" id="btnSnap">Test the Snap 🔊</button>
              </div>
            </div>`;

        body.innerHTML = `
          <div class="lab-panel">
            <div class="lab-panel-head">
              <span class="lab-panel-title">Interactive Chocolate Specimen</span>
              <span style="font-family:var(--font-mono);font-size:9.5px;color:var(--sage-muted);">WEB AUDIO</span>
            </div>
            ${snapBlock}
          </div>

          <div class="lab-panel">
            <div class="lab-panel-head">
              <span class="lab-panel-title">0s–15s Palate Sweetness Curve</span>
              <button class="btn-mini" id="btnReplayCurve">Replay</button>
            </div>
            <svg class="curve-svg" viewBox="0 0 360 110">
              <line x1="10" y1="96" x2="345" y2="96" stroke="rgba(255,255,255,0.12)" stroke-width="1"/>
              <path d="M 10 92 Q 65 18, 145 24 T 340 82" fill="none" stroke="rgba(255,255,255,0.28)" stroke-width="1.5" stroke-dasharray="4 4"/>
              <path id="activeCurve" d="${s.curvePath}" fill="none" stroke="#d4b36a" stroke-width="2.5" stroke-linecap="round" style="stroke-dasharray:420;stroke-dashoffset:0;"/>
              <text x="12" y="108" fill="#75867b" font-size="9" font-family="JetBrains Mono">0s</text>
              <text x="165" y="108" fill="#75867b" font-size="9" font-family="JetBrains Mono">7s</text>
              <text x="325" y="108" fill="#75867b" font-size="9" font-family="JetBrains Mono">15s</text>
            </svg>
            <div class="curve-legend">
              <span><span style="color:#d4b36a;">━━</span> ${s.name}</span>
              <span><span style="color:rgba(255,255,255,0.45);">╌╌</span> White Sugar (Sucrose)</span>
            </div>
            <p style="font-size:12.5px;color:var(--sage);margin-top:8px;">${s.curveNote}</p>
          </div>

          <div class="matrix-2x2">
            <div class="matrix-cell"><h6>Mouthfeel &amp; Melt</h6><p>${s.matrix.mouthfeel}</p></div>
            <div class="matrix-cell"><h6>Snap &amp; Structure</h6><p>${s.matrix.snap}</p></div>
            <div class="matrix-cell"><h6>Refining &amp; Heat</h6><p>${s.matrix.heat}</p></div>
            <div class="matrix-cell"><h6>Climate &amp; Shelf Life</h6><p>${s.matrix.climate}</p></div>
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
          <div class="lab-panel">
            <div class="myth-switch">
              <button class="myth-btn ${mythView === 'myth' ? 'active' : ''}" data-mv="myth">Common Myth</button>
              <button class="myth-btn ${mythView === 'reality' ? 'active' : ''}" data-mv="reality">Lab Reality</button>
            </div>
            <p style="font-size:13.5px;color:${mythView === 'myth' ? 'var(--amber)' : 'var(--ivory)'};line-height:1.6;">
              ${mythView === 'myth' ? `“${s.myth}”` : s.reality}
            </p>
          </div>

          <div class="section-block">
            <h5>Formulation Sweet Spot</h5>
            <p>${s.sweetSpot}</p>
          </div>

          <div class="section-block">
            <h5>2 Mistakes to Avoid</h5>
            <ul class="mistakes-list">
              ${s.mistakes.map(m => `<li>${m}</li>`).join('')}
            </ul>
          </div>

          <div class="bench-quote">
            <div class="bench-quote-label">${s.voiceLabel}</div>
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

    /* =========================================================================
       FLOATING BENCH MIXER & 45-PAIR SYNERGY EVALUATOR
       ========================================================================= */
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
        s1.className = 'mixer-slot';
        s1.innerHTML = `${sw.name} <span class="slot-x" data-rm="${sw.id}">×</span>`;
      } else {
        s1.className = 'mixer-slot empty';
        s1.textContent = 'Slot 1';
      }

      if (mixSlots[1]) {
        const sw = SWEETENERS.find(x => x.id === mixSlots[1]);
        s2.className = 'mixer-slot';
        s2.innerHTML = `${sw.name} <span class="slot-x" data-rm="${sw.id}">×</span>`;
      } else {
        s2.className = 'mixer-slot empty';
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
        <div class="meter-row">
          <div class="meter-head"><span>Predicted Bar Snap</span><span>${snap}/100</span></div>
          <div class="meter-track"><div class="meter-fill" style="width:${snap}%"></div></div>
        </div>
        <div class="meter-row">
          <div class="meter-head"><span>Clean Palate Finish</span><span>${clean}/100</span></div>
          <div class="meter-track"><div class="meter-fill" style="width:${clean}%"></div></div>
        </div>
        <div class="meter-row">
          <div class="meter-head"><span>${isMonsoon ? 'Indian Monsoon Stability (32°C · 85% RH)' : 'Ambient Humidity Stability'}</span><span>${monsoon}/100</span></div>
          <div class="meter-track"><div class="meter-fill" style="width:${monsoon}%;background:${monsoon < 45 ? 'var(--coral)' : 'var(--emerald)'}"></div></div>
        </div>
        <p style="font-size:13.5px;color:var(--sage);line-height:1.65;margin-top:16px;">${verdict}</p>
        ${flag ? `<div class="modal-flag">${flag}</div>` : ''}
      `;
      document.getElementById('mixerModal').classList.add('open');
    }

    /* =========================================================================
       EVENT WIRING
       ========================================================================= */
    document.querySelectorAll('#categoryTabs .cat-tab').forEach(tab => {
      tab.addEventListener('click', () => {
        activeGroup = tab.dataset.group;
        document.querySelectorAll('#categoryTabs .cat-tab').forEach(t => t.classList.remove('active'));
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
      document.body.classList.remove('monsoon-mode');
      document.getElementById('btnIdeal').classList.add('active-ideal');
      document.getElementById('btnMonsoon').classList.remove('active-monsoon');
      renderList();
    });

    document.getElementById('btnMonsoon').addEventListener('click', () => {
      isMonsoon = true;
      document.body.classList.add('monsoon-mode');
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

    document.querySelectorAll('.d-tab').forEach(btn => {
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

    // Initial render
    renderList();
  </script>
</body>
</html>
