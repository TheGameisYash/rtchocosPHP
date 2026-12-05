/**
 * js/gtm-datalayer.js
 * Global Google Tag Manager dataLayer tracker for RT Chocos.
 * Captures which page the user is on and exactly where/what they clicked,
 * without blocking UI responsiveness (passive listener) or exposing PII.
 */
(function () {
  'use strict';

  window.dataLayer = window.dataLayer || [];

  function inferPageType() {
    if (window.__RT_PAGE_CONTEXT && window.__RT_PAGE_CONTEXT.page_type) {
      return window.__RT_PAGE_CONTEXT.page_type;
    }
    var p = (window.location.pathname || '/').toLowerCase();
    if (p === '/' || p === '/index.php') return 'home';
    if (p.indexOf('/blog/') === 0) return 'blog_article';
    if (p === '/blog' || p === '/journal') return 'blog';
    if (p.indexOf('/shop/') === 0 || p.indexOf('/product/') === 0) return 'product';
    if (p === '/shop' || p === '/products') return 'shop';
    if (p === '/workshops' || p === '/academy') return 'workshops';
    if (p === '/gallery' || p === '/recipes') return 'gallery';
    if (p === '/chocopedia') return 'chocopedia';
    if (p === '/work-with-us' || p === '/consulting') return 'work_with_us';
    if (p === '/contact') return 'contact';
    if (p === '/faq') return 'faq';
    if (p.indexOf('/innovation-lab') === 0 || p.indexOf('/experiment/') === 0 || p.indexOf('/failed-batch/') === 0 || p.indexOf('/ingredient/') === 0) {
      return 'innovation_lab';
    }
    return 'page';
  }

  function sanitizeUrl(rawHref) {
    if (!rawHref) return '';
    if (rawHref.indexOf('javascript:') === 0) return 'javascript_action';
    if (rawHref.indexOf('#') === 0) return rawHref;
    try {
      var u = new URL(rawHref, window.location.origin);
      ['unlock', 'beta_pass', 'bypass', 'token', 'email', 'phone', 'text'].forEach(function (k) {
        u.searchParams.delete(k);
      });
      if (u.origin === window.location.origin) {
        return u.pathname + u.search + u.hash;
      }
      return u.origin + u.pathname;
    } catch (err) {
      return String(rawHref).slice(0, 120);
    }
  }

  function getPageContext() {
    var ctx = window.__RT_PAGE_CONTEXT || {};
    return {
      page_path: window.location.pathname || '/',
      page_query: sanitizeUrl(window.location.href),
      page_title: ctx.page_title || document.title || '',
      page_type: inferPageType(),
      device_type: window.innerWidth <= 768 ? 'mobile' : 'desktop'
    };
  }

  function cleanText(str) {
    return (str || '').replace(/\s+/g, ' ').trim().slice(0, 100);
  }

  function getClickLabel(el) {
    if (!el) return '';
    var explicit = el.getAttribute('data-gtm-label') || el.getAttribute('aria-label') || el.getAttribute('title');
    if (explicit) return cleanText(explicit);
    var heading = el.querySelector && el.querySelector('h1, h2, h3, h4, .nav-label, span');
    if (el.classList && (el.classList.contains('blog-card-link') || el.classList.contains('lux-product-card') || el.classList.contains('home-journal-card') || el.classList.contains('workshop-card')) && heading) {
      return cleanText(heading.textContent);
    }
    var txt = cleanText(el.textContent);
    if (txt) return txt;
    var img = el.querySelector && el.querySelector('img[alt]');
    return img ? cleanText(img.getAttribute('alt')) : '';
  }

  function detectSection(el) {
    var explicit = el.closest('[data-gtm-section]');
    if (explicit) return explicit.getAttribute('data-gtm-section');

    if (el.closest('#beta-staging-banner')) return 'beta_banner';
    if (el.closest('.site-announcement-strip')) return 'announcement_banner';
    if (el.closest('#mobile-menu')) return 'mobile_drawer';
    if (el.closest('.mobile-bottom-nav')) return 'mobile_bottom_nav';
    if (el.closest('#site-header')) return 'header_nav';
    if (el.closest('#ai-drawer')) return 'ai_drawer';
    if (el.closest('#workshopBookingModal, .wb-modal-backdrop')) return 'workshop_booking_modal';
    if (el.closest('#workshopNotifyModal, .wnm-modal-backdrop')) return 'workshop_notify_modal';
    if (el.closest('#hero, .blog-hero-lux, .shop-hero-lux, .workshops-hero-lux')) return 'hero';
    if (el.closest('#heroIngredientSpotlightCard')) return 'ingredient_spotlight';
    if (el.closest('.table-hotspot')) return 'workbench_hotspots';
    if (el.closest('#home-workshops, #workshops-grid')) return 'workshops_grid';
    if (el.closest('#flavor-wheel-sec')) return 'flavor_wheel';
    if (el.closest('#home-journal-sec')) return 'home_journal';
    if (el.closest('#catalog-filter-tabs, .store-mode-pill-bar')) return 'shop_filters';
    if (el.closest('#catalog-pagination')) return 'shop_pagination';
    if (el.closest('#luxCatalogGrid, .shop-catalog-lux')) return 'shop_catalog';
    if (el.closest('#page-product')) return 'product_detail';
    if (el.closest('#blog-filters, .blog-header-bar')) return 'blog_filters';
    if (el.closest('#blog-pagination')) return 'blog_pagination';
    if (el.closest('#blog-grid')) return 'blog_grid';
    if (el.closest('#page-blog-article')) return 'blog_article';
    if (el.closest('.faq-section, #faq-accordion')) return 'faq_section';
    if (el.closest('footer')) return 'footer';

    var sectionEl = el.closest('section[id], div[id^="page-"], main');
    if (sectionEl && sectionEl.id) return sectionEl.id;
    return 'page_body';
  }

  function buildSelector(el) {
    var parts = [];
    var curr = el;
    var depth = 0;
    while (curr && curr.nodeType === 1 && depth < 4 && curr.tagName !== 'BODY' && curr.tagName !== 'HTML') {
      var part = curr.tagName.toLowerCase();
      if (curr.id) {
        parts.unshift(part + '#' + curr.id);
        break;
      }
      var cls = typeof curr.className === 'string'
        ? curr.className.trim().split(/\s+/).filter(Boolean).slice(0, 2).join('.')
        : '';
      if (cls) part += '.' + cls;
      parts.unshift(part);
      curr = curr.parentElement;
      depth++;
    }
    return parts.join(' > ');
  }

  function pushEvent(payload) {
    var base = getPageContext();
    var merged = {};
    var k;
    for (k in base) {
      if (Object.prototype.hasOwnProperty.call(base, k)) merged[k] = base[k];
    }
    for (k in payload) {
      if (Object.prototype.hasOwnProperty.call(payload, k)) merged[k] = payload[k];
    }
    window.dataLayer.push(merged);
  }

  // Push initial page_context snapshot once DOM is interactive
  pushEvent({ event: 'rt_page_view' });

  var INTERACTIVE_SELECTOR = [
    'a',
    'button',
    '[role="button"]',
    'input[type="submit"]',
    '.table-hotspot',
    '.cat-tab-lux',
    '.filter-btn',
    '.lux-product-card',
    '.blog-card-link',
    '.home-journal-card',
    '.workshop-card',
    '.hero-ingredient-spotlight-card',
    '.faq-question'
  ].join(', ');

  document.addEventListener('click', function (e) {
    var rawTarget = e.target;
    if (!rawTarget || !rawTarget.closest) return;

    var el = rawTarget.closest(INTERACTIVE_SELECTOR);
    if (!el) return;

    var tag = el.tagName ? el.tagName.toLowerCase() : 'element';
    var hrefAttr = tag === 'a' ? el.getAttribute('href') : '';
    var clickUrl = hrefAttr ? sanitizeUrl(hrefAttr) : '';
    var section = detectSection(el);
    var label = getClickLabel(el);
    var vw = Math.max(window.innerWidth || 1, 1);
    var vh = Math.max(window.innerHeight || 1, 1);

    var elementType = 'button';
    if (el.classList.contains('filter-btn') || el.classList.contains('cat-tab-lux')) {
      elementType = 'filter';
    } else if (el.classList.contains('blog-page-btn') || el.classList.contains('page-btn-lux')) {
      elementType = 'pagination';
    } else if (el.classList.contains('table-hotspot')) {
      elementType = 'hotspot';
    } else if (el.classList.contains('blog-card-link') || el.classList.contains('lux-product-card') || el.classList.contains('home-journal-card') || el.classList.contains('workshop-card')) {
      elementType = 'card';
    } else if (tag === 'a') {
      elementType = 'link';
    }

    pushEvent({
      event: 'ui_click',
      click_section: section,
      click_element: elementType,
      click_text: label,
      click_id: el.id || '',
      click_url: clickUrl,
      click_selector: buildSelector(el),
      click_x_pct: typeof e.clientX === 'number' ? Math.round((e.clientX / vw) * 100) : null,
      click_y_pct: typeof e.clientY === 'number' ? Math.round((e.clientY / vh) * 100) : null
    });

    // Fire high-level named events for common GTM triggers
    if (hrefAttr && (hrefAttr.indexOf('wa.me') !== -1 || hrefAttr.indexOf('whatsapp.com') !== -1)) {
      pushEvent({
        event: 'whatsapp_click',
        click_section: section,
        click_text: label,
        click_url: clickUrl
      });
    } else if (section === 'header_nav' || section === 'mobile_drawer' || section === 'mobile_bottom_nav') {
      pushEvent({
        event: 'nav_click',
        nav_location: section,
        click_text: label,
        click_url: clickUrl,
        nav_key: el.getAttribute('data-page') || ''
      });
    } else if (el.classList.contains('nav-ai-trigger') || el.classList.contains('mobile-menu-ai-pill')) {
      pushEvent({
        event: 'ai_drawer_open',
        click_section: section
      });
    } else if (el.classList.contains('blog-card-link') || el.classList.contains('home-journal-card')) {
      pushEvent({
        event: 'blog_click',
        click_section: section,
        article_title: label,
        article_url: clickUrl,
        article_category: el.getAttribute('data-category') || ''
      });
    } else if (el.classList.contains('lux-product-card')) {
      pushEvent({
        event: 'product_click',
        click_section: section,
        product_name: label,
        product_url: clickUrl,
        product_category: el.getAttribute('data-category') || ''
      });
    } else if (section === 'blog_filters' && el.classList.contains('filter-btn')) {
      pushEvent({
        event: 'blog_filter',
        filter_value: el.getAttribute('data-filter') || label
      });
    } else if (section === 'blog_pagination' && el.classList.contains('blog-page-btn')) {
      pushEvent({
        event: 'blog_page_change',
        page_label: label
      });
    } else if (section === 'shop_filters' && el.classList.contains('cat-tab-lux')) {
      pushEvent({
        event: 'shop_filter',
        filter_value: el.getAttribute('data-category') || label
      });
    } else if (section === 'shop_pagination' && el.classList.contains('page-btn-lux')) {
      pushEvent({
        event: 'shop_page_change',
        page_label: label
      });
    }
  }, { capture: true, passive: true });

  // Track form submissions cleanly without any personal field values (privacy-by-design)
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || !form.tagName || form.tagName.toLowerCase() !== 'form') return;
    pushEvent({
      event: 'lead_form_submit',
      form_id: form.id || '',
      form_name: form.getAttribute('name') || form.className || 'website_form',
      click_section: detectSection(form)
    });
  }, { capture: true, passive: true });
})();
