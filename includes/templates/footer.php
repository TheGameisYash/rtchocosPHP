<!-- --- FOOTER --- -->
<footer id="site-footer" class="footer-links-section">
  <div class="footer-grid">
    <div class="footer-brand-col">
      <a href="<?php echo $pathPrefix ?: './'; ?>" class="logo" style="text-decoration:none;display:inline-flex;flex-direction:column;align-items:flex-start;gap:6px;margin-bottom:16px;">
        <div style="display:inline-flex;flex-direction:column;align-items:center;gap:4px;">
          <svg class="logo-svg-emblem" width="24" height="50" viewBox="0 0 147 307" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M59 41L42 53L32 63L20 80L11 98L5 115L2 133L1 134L1 140L0 141L0 176L1 177L1 184L2 185L6 207L13 227L24 249L32 262L45 279L67 302L42 268L28 243L28 241L24 234L21 224L19 221L15 208L14 200L11 190L11 185L10 184L10 176L9 175L9 146L10 145L10 137L11 136L11 131L13 126L14 118L19 102L32 75L45 57L60 42ZM72 40L71 64L70 65L70 89L69 90L69 208L70 209L70 243L71 244L71 277L72 278L72 299L71 300L60 273L50 240L50 236L48 231L45 211L44 210L44 202L43 201L43 193L42 192L42 177L41 176L41 150L42 149L42 135L43 134L45 113L53 81L68 41L65 44L57 57L49 73L44 86L44 89L42 92L36 118L35 132L34 133L33 174L34 175L34 186L35 187L37 209L45 241L61 283L72 304L72 306L74 306L77 301L79 302L95 286L111 266L121 251L133 227L135 219L139 210L144 189L144 184L145 183L145 176L146 175L146 142L145 141L143 124L139 112L139 109L127 82L119 70L109 58L96 47L86 41L101 57L110 69L120 86L120 88L125 97L133 122L135 138L136 139L137 173L136 174L135 190L134 191L131 208L120 239L106 265L90 288L78 302L77 300L95 259L103 235L104 227L107 219L109 202L111 195L111 187L112 186L113 149L112 148L111 126L110 125L109 114L104 93L94 67L86 52L78 41L81 51L89 69L99 104L101 119L102 120L102 127L103 128L103 137L104 138L105 173L104 174L103 202L102 203L102 210L101 211L98 231L94 244L94 248L89 262L89 265L87 268L85 277L76 299L75 298L75 259L76 258L76 211L77 210L76 209L77 208L77 101L76 100L75 54L74 53L74 43L73 40ZM71 0L67 2L68 15L69 16L68 37L78 37L77 35L78 2L75 0Z" fill="#E2BC55" fill-rule="evenodd" />
          </svg>
          <span class="logo-title" style="font-family:'Cormorant Garamond','Playfair Display',serif;font-size:17.5px;color:#E2BC55;font-weight:650;letter-spacing:0.38em;margin-right:-0.38em;text-shadow:0 0 12px rgba(226,188,85,0.35);">RT CHOCOS</span>
        </div>
      </a>
      <p style="color:var(--text-secondary);font-size:13.5px;line-height:1.75;font-weight:400;max-width:260px;">India's chocolate learning platform for makers, learners, and enthusiasts. Bean-to-bar science, craft, and education.</p>
    </div>
    <div class="footer-links-wrap">
      <div class="footer-nav-col">
        <div class="footer-heading">Navigation</div>
        <a class="footer-link" href="<?php echo $pathPrefix ?: './'; ?>">Home</a>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>about">About Us</a>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>workshops" title="Chocolate Academy India">Chocolate Academy India</a>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>work-with-us" title="Work With Us — B2B & Consulting">Work With Us</a>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>contact">Contact Us</a>
      </div>
      <div class="footer-explore-col">
        <div class="footer-heading">Explore</div>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>innovation-lab" title="Chocolate Innovation Lab">Innovation Lab</a>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>chocopedia">Chocopedia</a>
        <a class="footer-link" href="<?php echo $pathPrefix; ?>gallery" title="Chocolate Recipes India">Recipes & Formulations</a>
      </div>
    </div>
    <div class="footer-dispatch-col">
      <div class="footer-heading">Newsletter</div>
      <p style="margin-bottom:14px; color:var(--text-secondary); font-size:13.5px; line-height:1.6; font-weight:400; max-width:280px;">Recipes, science &amp; exclusive workshop updates.</p>
      <form class="footer-newsletter-row" id="newsletter-footer-form" novalidate>
        <?php require_once dirname(__DIR__) . '/security/form_shield.php'; echo rt_form_shield_fields('subscribe'); ?>
        <input class="footer-newsletter-input" type="email" placeholder="Email" required />
        <button class="footer-newsletter-btn" type="submit" aria-label="Subscribe"><span class="desktop-only">&rarr;</span><span class="mobile-only">Subscribe &rarr;</span></button>
      </form>
      <div id="newsletter-footer-feedback" style="margin-top: 10px; display: none; font-size: 13px; font-weight: 400; line-height: 1.5; color: var(--accent); animation: fadeIn 0.3s ease;"></div>
      <a href="https://wa.me/919140238741?text=Hello%20RT%20Chocos!%20I%20would%20like%20to%20connect%20with%20the%20atelier." target="_blank" rel="noopener" class="footer-wa-concierge mobile-only-flex" title="Chat on WhatsApp">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
          <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
        </svg>
        <span>Direct WhatsApp Concierge &rarr;</span>
      </a>
      <div class="footer-heading" style="margin-top: 26px;">Connect With Us</div>
      <div class="social-icons">
        <a class="social-icon" href="https://www.instagram.com/rt.chocos/?hl=en" target="_blank" rel="noopener" aria-label="Instagram">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
            <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
            <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
          </svg>
        </a>
        <a class="social-icon" href="https://www.youtube.com/@RTCHOCOS" target="_blank" rel="noopener" aria-label="YouTube">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
            <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
          </svg>
        </a>
        <a class="social-icon" href="https://www.linkedin.com/in/aarti-saluja-sahni-8304637/" target="_blank" rel="noopener" aria-label="LinkedIn">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path>
            <rect x="2" y="9" width="4" height="12"></rect>
            <circle cx="4" cy="4" r="2"></circle>
          </svg>
        </a>
        <a class="social-icon" href="https://www.facebook.com/rtchocos" target="_blank" rel="noopener" aria-label="Facebook">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
          </svg>
        </a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">
    <span>&copy; <?php echo date('Y'); ?> RT Chocos. All rights reserved.</span>
    <span>Crafted with &hearts; from Mumbai</span>
  </div>
</footer>

<!-- Mobile Floating Bottom Navigation Bar (Home, Products, Journal, Academy, Menu) -->
<?php
  $navRoot = (isset($pathPrefix) && $pathPrefix !== '') ? $pathPrefix : '/';
  $footerCartCount = (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) ? array_sum($_SESSION['cart']) : ($cartCount ?? 0);
  $reqUri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
  $isCartActive = (strpos($reqUri, 'cart') !== false);
  $isShopActive = (preg_match('#/(?:shop|product)(?:\.php|/|$)#', $reqUri) === 1) && !$isCartActive;
  $isAcademyActive = (preg_match('#/(?:workshops|gallery)(?:\.php|/|$)#', $reqUri) === 1);
  $isJournalActive = (preg_match('#/(?:blog|article)(?:\.php|/|$)#', $reqUri) === 1) || (($activeNav ?? '') === 'journal');
  $isHomeActive = (($activeNav ?? '') === 'home' || $reqUri === '/' || $reqUri === '/index.php') && !$isCartActive && !$isShopActive && !$isAcademyActive && !$isJournalActive;
?>
<nav class="mobile-bottom-nav" aria-label="Mobile Quick Navigation">
  <a href="<?php echo $navRoot; ?>" class="mobile-bottom-item <?php echo $isHomeActive ? 'active' : ''; ?>">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
      <polyline points="9 22 9 12 15 12 15 22"></polyline>
    </svg>
    <span>Home</span>
  </a>
  <a href="<?php echo (isset($pathPrefix) && $pathPrefix !== '') ? $pathPrefix . 'shop' : '/shop'; ?>" class="mobile-bottom-item <?php echo $isShopActive ? 'active' : ''; ?>">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <rect x="3" y="3" width="18" height="18" rx="2.5"></rect>
      <line x1="3" y1="9" x2="21" y2="9"></line>
      <line x1="3" y1="15" x2="21" y2="15"></line>
      <line x1="9" y1="3" x2="9" y2="21"></line>
      <line x1="15" y1="3" x2="15" y2="21"></line>
    </svg>
    <span>Products</span>
  </a>
  <a href="<?php echo (isset($pathPrefix) && $pathPrefix !== '') ? $pathPrefix . 'blog' : '/blog'; ?>" class="mobile-bottom-item <?php echo $isJournalActive ? 'active' : ''; ?>" title="The Cacao Journal">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
      <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
    </svg>
    <span>Journal</span>
  </a>
  <a href="<?php echo (isset($pathPrefix) && $pathPrefix !== '') ? $pathPrefix . 'workshops' : '/workshops'; ?>" class="mobile-bottom-item <?php echo $isAcademyActive ? 'active' : ''; ?>">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
      <path d="M6 12v5c0 2 6 2 6 2s6 0 6-2v-5"></path>
    </svg>
    <span>Academy</span>
  </a>
  <button type="button" class="mobile-bottom-item mobile-bottom-menu-trigger" onclick="toggleMobileMenu()" aria-label="Toggle Navigation Menu">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
      <line x1="3" y1="12" x2="21" y2="12"></line>
      <line x1="3" y1="6" x2="21" y2="6"></line>
      <line x1="3" y1="18" x2="21" y2="18"></line>
    </svg>
    <span>Menu</span>
  </button>
</nav>



<?php if (get_site_setting('show_theme_tester', '0') === '1'): ?>
<!-- Theme Switcher Widget -->
<div id="theme-tester-widget" class="theme-tester">
  <button class="theme-tester-trigger" onclick="toggleThemeMenu()" aria-label="Toggle Color Palette Tester">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="palette-icon">
      <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 14.7255 3.09032 17.1962 4.85857 19C5.3442 19.4856 5.3442 20.2709 4.85857 20.7565L4.54289 21.0722C4.16786 21.4472 3.59374 21.4925 3.16709 21.1764C1.94236 20.269 1.1415 18.8475 1.02534 17.2458C0.843644 14.7401 1.77662 12.2155 3.52513 10.467C5.86828 8.12383 9.66728 8.12383 12.0104 10.467C14.3536 12.8102 14.3536 16.6092 12.0104 18.9523C11.1633 19.7994 10 20.4 9 21.4C8 22.4 9 22 12 22Z"/>
      <circle cx="7.5" cy="10.5" r="1.5" fill="currentColor"/>
      <circle cx="11.5" cy="7.5" r="1.5" fill="currentColor"/>
      <circle cx="16.5" cy="9.5" r="1.5" fill="currentColor"/>
      <circle cx="15.5" cy="14.5" r="1.5" fill="currentColor"/>
    </svg>
    <span>Theme Tester</span>
  </button>
  <div class="theme-tester-menu" id="theme-tester-menu">
    <div class="theme-menu-header">
      <h4>Select Color Palette</h4>
      <button class="theme-menu-close" onclick="toggleThemeMenu()">&times;</button>
    </div>
    <div class="theme-options">
      <!-- Option 1: Signature Roasted Cacao (Default) -->
      <div class="theme-option" onclick="selectTheme('theme-cream-forest')" data-theme-id="theme-cream-forest">
        <div class="theme-info">
          <span class="theme-name">1. Signature Roasted Cacao (Default)</span>
          <div class="theme-color-preview">
            <span style="background-color: #A8521D;"></span>
            <span style="background-color: #EEE6DA;"></span>
            <span style="background-color: #FAF6F0;"></span>
            <span style="background-color: #1F1209;"></span>
          </div>
        </div>
      </div>
      <!-- Option 2: Botanical Cacao &amp; Olive -->
      <div class="theme-option" onclick="selectTheme('theme-teal-sage')" data-theme-id="theme-teal-sage">
        <div class="theme-info">
          <span class="theme-name">2. Botanical Cacao &amp; Olive</span>
          <div class="theme-color-preview">
            <span style="background-color: #2B5838;"></span>
            <span style="background-color: #E2ECE2;"></span>
            <span style="background-color: #F4F7F4;"></span>
            <span style="background-color: #122116;"></span>
          </div>
        </div>
      </div>
      <!-- Option 3: Velvet Plum Cocoa -->
      <div class="theme-option" onclick="selectTheme('theme-lavender-mint')" data-theme-id="theme-lavender-mint">
        <div class="theme-info">
          <span class="theme-name">3. Velvet Plum Cocoa</span>
          <div class="theme-color-preview">
            <span style="background-color: #663A75;"></span>
            <span style="background-color: #E7DFEC;"></span>
            <span style="background-color: #F6F3F8;"></span>
            <span style="background-color: #1F0E29;"></span>
          </div>
        </div>
      </div>
      <!-- Option 4: Dark Chocolate Espresso -->
      <div class="theme-option" onclick="selectTheme('theme-peach-mint')" data-theme-id="theme-peach-mint">
        <div class="theme-info">
          <span class="theme-name">4. Dark Chocolate Espresso</span>
          <div class="theme-color-preview">
            <span style="background-color: #8B3E14;"></span>
            <span style="background-color: #ECE0D2;"></span>
            <span style="background-color: #F8F2EB;"></span>
            <span style="background-color: #1C0B03;"></span>
          </div>
        </div>
      </div>
      <!-- Option 5: Raw Cacao &amp; Pistachio -->
      <div class="theme-option" onclick="selectTheme('theme-original')" data-theme-id="theme-original">
        <div class="theme-info">
          <span class="theme-name">5. Raw Cacao &amp; Pistachio</span>
          <div class="theme-color-preview">
            <span style="background-color: #346142;"></span>
            <span style="background-color: #E0E9E0;"></span>
            <span style="background-color: #F3F6F3;"></span>
            <span style="background-color: #122417;"></span>
          </div>
        </div>
      </div>
      <!-- Option 6: Midnight Cacao &amp; Liquid Gold -->
      <div class="theme-option" onclick="selectTheme('theme-midnight-gold')" data-theme-id="theme-midnight-gold">
        <div class="theme-info">
          <span class="theme-name">6. Midnight Cacao &amp; Liquid Gold</span>
          <div class="theme-color-preview">
            <span style="background-color: #D4AF37;"></span>
            <span style="background-color: #171412;"></span>
            <span style="background-color: #0E0C0A;"></span>
            <span style="background-color: #F5ECE3;"></span>
          </div>
        </div>
      </div>
      <!-- Option 7: Vintage Ruby Cocoa -->
      <div class="theme-option" onclick="selectTheme('theme-royal-ruby')" data-theme-id="theme-royal-ruby">
        <div class="theme-info">
          <span class="theme-name">7. Vintage Ruby Cocoa</span>
          <div class="theme-color-preview">
            <span style="background-color: #8A2234;"></span>
            <span style="background-color: #ECE0E3;"></span>
            <span style="background-color: #F8F3F4;"></span>
            <span style="background-color: #21060B;"></span>
          </div>
        </div>
      </div>
      <!-- Option 8: Royal Sapphire Cacao -->
      <div class="theme-option" onclick="selectTheme('theme-sapphire-gold')" data-theme-id="theme-sapphire-gold">
        <div class="theme-info">
          <span class="theme-name">8. Royal Sapphire Cacao</span>
          <div class="theme-color-preview">
            <span style="background-color: #1C4170;"></span>
            <span style="background-color: #E0E8F4;"></span>
            <span style="background-color: #F3F6FA;"></span>
            <span style="background-color: #0A182E;"></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
function toggleThemeMenu() {
  const menu = document.getElementById('theme-tester-menu');
  if (menu) {
    menu.classList.toggle('open');
  }
}

function selectTheme(themeClass) {
  // 1. Remove all existing theme classes from HTML element
  const themes = [
    'theme-cream-forest',
    'theme-teal-sage',
    'theme-lavender-mint',
    'theme-peach-mint',
    'theme-original',
    'theme-midnight-gold',
    'theme-royal-ruby',
    'theme-sapphire-gold'
  ];
  themes.forEach(t => document.documentElement.classList.remove(t));

  // 2. Add the selected theme class
  if (themeClass) {
    document.documentElement.classList.add(themeClass);
    localStorage.setItem('rtchocos-color-theme', themeClass);
  } else {
    localStorage.removeItem('rtchocos-color-theme');
  }

  // 3. Update the active status in the tester menu UI
  document.querySelectorAll('.theme-option').forEach(opt => {
    if (opt.getAttribute('data-theme-id') === themeClass) {
      opt.classList.add('active');
    } else {
      opt.classList.remove('active');
    }
  });
}

// Set initial active state in the switcher UI on page load
document.addEventListener('DOMContentLoaded', () => {
  const savedTheme = localStorage.getItem('rtchocos-color-theme') || '';
  document.querySelectorAll('.theme-option').forEach(opt => {
    if (opt.getAttribute('data-theme-id') === savedTheme) {
      opt.classList.add('active');
    } else {
      opt.classList.remove('active');
    }
  });

  // Close menu if clicking outside
  document.addEventListener('click', (e) => {
    const widget = document.getElementById('theme-tester-widget');
    const menu = document.getElementById('theme-tester-menu');
    if (widget && !widget.contains(e.target) && menu && menu.classList.contains('open')) {
      menu.classList.remove('open');
    }
  });
});
</script>

<script src="<?php echo $pathPrefix; ?>js/anime.min.js"></script>
<script defer src="<?php echo $pathPrefix; ?>js/core.js?v=<?php echo filemtime(dirname(__DIR__, 2) . '/js/core.js'); ?>"></script>
<script defer src="<?php echo $pathPrefix; ?>js/components.js?v=<?php echo filemtime(dirname(__DIR__, 2) . '/js/components.js'); ?>"></script>
<script defer src="<?php echo $pathPrefix; ?>js/ai-assistant.js?v=<?php echo filemtime(dirname(__DIR__, 2) . '/js/ai-assistant.js'); ?>"></script>
<script defer src="<?php echo $pathPrefix; ?>js/gtm-datalayer.js?v=<?php echo file_exists(dirname(__DIR__, 2) . '/js/gtm-datalayer.js') ? filemtime(dirname(__DIR__, 2) . '/js/gtm-datalayer.js') : time(); ?>"></script>
<?php
  // Workshop Notification & Booking Modal components
  if (file_exists(dirname(__DIR__) . '/components/workshop_notify_modal.php')) {
      include dirname(__DIR__) . '/components/workshop_notify_modal.php';
  }
  if (file_exists(dirname(__DIR__) . '/components/workshop_booking_modal.php')) {
      include dirname(__DIR__) . '/components/workshop_booking_modal.php';
  }
?>
<?php
  $skipDirectGtag = (!empty($gtmContainerId) && get_site_setting('gtm_replace_gtag', '0') === '1');
  if (!$skipDirectGtag):
?>
<script async src="https://www.googletagmanager.com/gtag/js?id=G-6W5XE5DRJG"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-6W5XE5DRJG');
</script>
<?php endif; ?>
<?php
// Dynamic FAQPage schema output for any page utilizing includes/faq-block.php
if (!empty($GLOBALS['faqSchemaItems'])) {
    $faqEntities = [];
    foreach ($GLOBALS['faqSchemaItems'] as $item) {
        $faqEntities[] = [
            "@type" => "Question",
            "name" => $item['question'],
            "acceptedAnswer" => [
                "@type" => "Answer",
                "text" => $item['answer']
            ]
        ];
    }
    $faqSchema = [
        "@context" => "https://schema.org",
        "@type" => "FAQPage",
        "mainEntity" => $faqEntities
    ];
    echo '<script type="application/ld+json">' . "\n";
    echo json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    echo "\n" . '</script>' . "\n";
}
?>
</body>
</html>
