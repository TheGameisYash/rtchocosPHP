<?php
  if (session_status() === PHP_SESSION_NONE) {
      session_start();
  }
  require_once __DIR__ . '/includes/core/db.php';

  require_once __DIR__ . '/includes/data/catalog-fallback.php';
  $curatedCatalogFallback = rt_get_curated_product_fallback();

  // Get product slug or id from URL
  $slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
  $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

  $product = null;
  $pdo = null;

  try {
      $pdo = get_db();
      if (!empty($slug)) {
          $stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND is_active = 1 LIMIT 1");
          $stmt->execute([$slug]);
          $product = $stmt->fetch(PDO::FETCH_ASSOC);
      } elseif ($id > 0) {
          $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1 LIMIT 1");
          $stmt->execute([$id]);
          $product = $stmt->fetch(PDO::FETCH_ASSOC);
          if ($product) {
              $slug = $product['slug'];
          }
      }
  } catch (Exception $e) {
      $product = null;
  }

  // Graceful fallback to curated catalog if DB lookup returned nothing
  if (!$product) {
      if (!empty($slug) && isset($curatedCatalogFallback[$slug])) {
          $product = $curatedCatalogFallback[$slug];
      } elseif ($id > 0) {
          foreach ($curatedCatalogFallback as $cp) {
              if ($cp['id'] === $id) {
                  $product = $cp;
                  $slug = $cp['slug'];
                  break;
              }
          }
      } elseif (empty($slug) && empty($id)) {
          // If completely empty, redirect to shop
          header('Location: shop.php');
          exit;
      }
  }

  // Path prefix detection (must run before error.php include on nested /shop/ or /product/ URLs)
  $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
  $pathPrefix = (strpos($requestPath, '/shop/') !== false || strpos($requestPath, '/product/') !== false) ? '../' : '';

  if (!$product) {
      header('HTTP/1.0 404 Not Found');
      include __DIR__ . '/error.php';
      exit;
  }


  // Auto-generate SEO metadata if blank
  $autoTitle = $product['name'] . " | Buy Bean-to-Bar Chocolate Online | RT Chocos India";
  $autoDesc = substr("Buy " . $product['name'] . " — premium " . strtolower($product['category'] ?? 'Chocolate') . " from RT Chocos, India's first bean-to-bar chocolate academy. Artisan quality, ethically sourced Indian cacao.", 0, 155);

  $pageTitle = !empty($product['meta_title']) ? $product['meta_title'] : $autoTitle;
  $pageDescription = !empty($product['meta_description']) ? $product['meta_description'] : $autoDesc;
  $pageKeywords = !empty($product['meta_keywords']) ? $product['meta_keywords'] : "buy " . strtolower($product['name']) . ", " . strtolower($product['category'] ?? 'craft chocolate') . " India, bean to bar chocolate online, RT Chocos shop, craft chocolate India";

  $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
  $host = $_SERVER['HTTP_HOST'] ?? 'www.rtchocos.com';
  $canonicalUrl = $protocol . "://" . $host . "/shop/" . $product['slug'];

  $breadcrumbs = [
      ['name' => 'Home', 'item' => 'https://www.rtchocos.com/'],
      ['name' => 'Shop', 'item' => 'https://www.rtchocos.com/shop.php'],
      ['name' => $product['category'] ?? 'Chocolates', 'item' => 'https://www.rtchocos.com/shop.php?category=' . urlencode($product['category'] ?? 'Chocolates')],
      ['name' => $product['name'], 'item' => $canonicalUrl]
  ];

  include __DIR__ . '/includes/templates/header.php';

  // Parse image gallery with validation
  $gallery = [];
  if (!empty($product['image_gallery'])) {
      $gallery = json_decode($product['image_gallery'], true) ?: [];
  }
  
  $allImages = [];
  $mainResolved = resolveProductImageSafe($product['image_main'] ?? '', $product['slug'], $pathPrefix);
  $allImages[] = $mainResolved;

  foreach ($gallery as $gImg) {
      $res = resolveProductImageSafe($gImg, '', $pathPrefix);
      if ($res && !in_array($res, $allImages)) {
          $allImages[] = $res;
      }
  }

  // Display price
  $displayPrice = (!empty($product['sale_price']) && $product['sale_price'] > 0) ? $product['sale_price'] : ($product['price'] ?? 0);
  $hasDiscount = (!empty($product['sale_price']) && $product['sale_price'] > 0 && $product['sale_price'] < $product['price']);

  // Related products (same category, exclude current)
  $relatedProducts = [];
  if ($pdo) {
      try {
          $relStmt = $pdo->prepare("SELECT id, slug, name, short_description, price, sale_price, category, image_main FROM products WHERE category = ? AND id != ? AND is_active = 1 ORDER BY RAND() LIMIT 3");
          $relStmt->execute([$product['category'] ?? 'Chocolates', $product['id'] ?? 0]);
          $relatedProducts = $relStmt->fetchAll(PDO::FETCH_ASSOC);
      } catch (Exception $e) {
          $relatedProducts = [];
      }
  }
  if (empty($relatedProducts)) {
      // Fallback from curated catalog
      foreach ($curatedCatalogFallback as $fallbackProd) {
          if (($fallbackProd['slug'] ?? '') !== $product['slug'] && ($fallbackProd['category'] ?? '') === ($product['category'] ?? '')) {
              $relatedProducts[] = $fallbackProd;
              if (count($relatedProducts) >= 3) break;
          }
      }
  }

  // Find a related blog article (match category keyword in title/excerpt)
  $relatedBlog = null;
  if ($pdo) {
      try {
          $categoryKeyword = '%' . strtolower(explode(' ', $product['category'] ?? 'chocolate')[0]) . '%';
          $blogStmt = $pdo->prepare("SELECT slug, title FROM blogs WHERE is_published = 1 AND (LOWER(title) LIKE ? OR LOWER(excerpt) LIKE ?) ORDER BY RAND() LIMIT 1");
          $blogStmt->execute([$categoryKeyword, $categoryKeyword]);
          $relatedBlog = $blogStmt->fetch(PDO::FETCH_ASSOC);
      } catch (Exception $e) {}
  }
?>

<main>
<div id="page-product" class="page active" style="padding-top:100px;">
  <div class="section">
    <!-- Breadcrumb text -->
    <div style="font-family:'Jost',sans-serif; font-size:13px; color:var(--brown-light); margin-bottom:24px; font-weight:300;">
      <a href="<?php echo $pathPrefix ?: './'; ?>" style="color:var(--brown-light); text-decoration:none;">Home</a> › 
      <a href="<?php echo $pathPrefix; ?>shop" style="color:var(--brown-light); text-decoration:none;">Shop</a> › 
      <a href="<?php echo $pathPrefix; ?>shop?category=<?php echo urlencode($product['category'] ?? 'Chocolates'); ?>" style="color:var(--brown-light); text-decoration:none;"><?php echo htmlspecialchars($product['category'] ?? 'Chocolates'); ?></a> › 
      <span style="color:var(--brown); font-weight:600;"><?php echo htmlspecialchars($product['name']); ?></span>
    </div>

<style>
  .product-layout-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 48px;
    align-items: start;
  }
  .product-gallery-sticky {
    position: sticky;
    top: 90px;
  }
  .product-main-image-wrap {
    position: relative;
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 16px;
    box-shadow: 0 12px 36px rgba(59,42,34,0.12), 0 2px 8px rgba(0,0,0,0.04);
    background: #FAF6F0;
    aspect-ratio: 4 / 3;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid rgba(197, 160, 89, 0.25);
    cursor: crosshair;
  }
  .product-main-img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    image-rendering: -webkit-optimize-contrast;
    image-rendering: crisp-edges;
    transform-origin: center center;
    transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.2s ease;
  }
  .product-zoom-badge {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(12, 30, 20, 0.8);
    backdrop-filter: blur(8px);
    color: #F8E7BE;
    font-family: 'Jost', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 5px 11px;
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    pointer-events: none;
    opacity: 0.9;
    transition: opacity 0.2s ease;
    border: 1px solid rgba(232, 184, 92, 0.3);
  }
  .product-main-image-wrap:hover .product-zoom-badge {
    opacity: 0;
  }
  .product-thumb-strip {
    display: flex;
    gap: 12px;
    overflow-x: auto;
    flex-wrap: wrap;
    -webkit-overflow-scrolling: touch;
    padding-bottom: 4px;
  }
  .product-thumb-item {
    width: 74px;
    height: 74px;
    object-fit: cover;
    border-radius: 12px;
    cursor: pointer;
    border: 2px solid transparent;
    opacity: 0.75;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    flex-shrink: 0;
    background: #FAF6F0;
  }
  .product-thumb-item:hover,
  .product-thumb-item.active {
    opacity: 1;
    border-color: #C5A059;
    box-shadow: 0 4px 14px rgba(197, 160, 89, 0.35);
    transform: translateY(-2px);
  }
  .product-action-row {
    display: flex;
    gap: 12px;
    align-items: center;
    margin-bottom: 18px;
    flex-wrap: wrap;
  }
  @media (max-width: 900px) {
    .product-layout-grid {
      grid-template-columns: 1fr !important;
      gap: 32px !important;
    }
    .product-gallery-sticky {
      position: static !important;
    }
    .product-action-row {
      flex-direction: column !important;
      align-items: stretch !important;
      gap: 10px !important;
    }
    .product-action-row .btn-primary,
    .product-action-row .btn-outline {
      width: 100% !important;
      justify-content: center !important;
      text-align: center !important;
      padding: 13px 20px !important;
    }
    .product-qty-stepper {
      width: 100% !important;
      justify-content: center !important;
    }
    .product-thumb-strip {
      flex-wrap: nowrap !important;
    }
  }
</style>

    <div class="product-layout-grid">
      <!-- Image Gallery Column -->
      <div class="product-gallery-sticky">
        <?php if (!empty($allImages)): 
          $mainImgSrc = $allImages[0];
        ?>
        <div id="product-main-image" class="product-main-image-wrap">
          <img id="main-img" 
               src="<?php echo htmlspecialchars($mainImgSrc); ?>" 
               alt="<?php echo htmlspecialchars($product['name']); ?> — Bean-to-Bar Chocolate, RT Chocos India" 
               class="product-main-img"
               loading="eager"
               fetchpriority="high"
               decoding="async"
               onerror="this.onerror=null;this.src='<?php echo $pathPrefix; ?>assets/premium_chocolate.png';">
          <div class="product-zoom-badge">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line><line x1="11" y1="8" x2="11" y2="14"></line><line x1="8" y1="11" x2="14" y2="11"></line></svg>
            <span>Hover or Tap to Inspect</span>
          </div>
        </div>
        <?php if (count($allImages) > 1): ?>
        <div class="product-thumb-strip">
          <?php foreach ($allImages as $idx => $img): ?>
          <img src="<?php echo htmlspecialchars($img); ?>" 
               alt="<?php echo htmlspecialchars($product['name']); ?> view <?php echo $idx + 1; ?>" 
               loading="lazy"
               class="product-thumb-item <?php echo $idx === 0 ? 'active' : ''; ?>"
               onclick="switchProductMainImage(this, '<?php echo htmlspecialchars(addslashes($img)); ?>')"
               onerror="this.style.display='none';">
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>

      <!-- Product Details Column -->
      <div>
        <div class="section-label" style="margin-bottom:8px;"><?php echo htmlspecialchars($product['category'] ?? 'Artisanal Selection'); ?></div>
        <h1 style="font-family:'Cormorant Garamond',serif; font-size:clamp(28px, 4vw, 38px); font-weight:700; color:var(--brown); margin-bottom:12px; line-height:1.2;">
          <?php echo htmlspecialchars($product['name']); ?>
        </h1>
        
        <div style="font-family:'Jost',sans-serif; font-size:28px; font-weight:700; color:var(--brown); margin-bottom:16px;">
          ₹<?php echo number_format($displayPrice, 0); ?>
          <?php if ($hasDiscount): ?>
          <span style="font-size:16px; font-weight:400; color:var(--brown-light); text-decoration:line-through; margin-left:8px;">₹<?php echo number_format($product['price'], 0); ?></span>
          <span style="font-size:13px; font-weight:600; color:#27ae60; margin-left:8px;">
            <?php echo round((1 - $product['sale_price'] / $product['price']) * 100); ?>% OFF
          </span>
          <?php endif; ?>
        </div>

        <?php if (!empty($product['short_description'])): ?>
        <p style="font-family:'Jost',sans-serif; font-size:15px; line-height:1.7; color:var(--brown-light); font-weight:300; margin-bottom:20px;">
          <?php echo htmlspecialchars($product['short_description']); ?>
        </p>
        <?php endif; ?>

        <!-- Mode-Aware Order / Add to Cart Actions -->
        <?php 
          $prodStoreMode = get_site_setting('store_mode', 'retail');
          $prodBulkPhone = get_site_setting('bulk_enquiry_phone', '+919140238741');
          $prodBulkMOQ = get_site_setting('bulk_min_order_qty', '50 Units');
          $numericMOQ = (int)filter_var($prodBulkMOQ, FILTER_SANITIZE_NUMBER_INT) ?: 50;
          $defaultQty = ($prodStoreMode === 'bulk') ? $numericMOQ : 1;
        ?>

        <?php if ($prodStoreMode === 'bulk'): ?>
        <div style="background: rgba(229,179,88,0.1); border: 1px solid rgba(229,179,88,0.35); border-radius: 8px; padding: 14px 18px; margin-bottom: 20px;">
          <div style="font-weight: 700; color: #8C6D23; font-size: 14px; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span>📦 B2B Wholesale &amp; Corporate Gifting</span>
            <span style="font-size: 11px; background: #E5B358; color: #07150E; padding: 2px 8px; border-radius: 12px; font-weight: 800;">MOQ: <?php echo htmlspecialchars($prodBulkMOQ); ?></span>
          </div>
          <p style="font-size: 13px; color: var(--brown-light); margin: 0; line-height: 1.5;">
            Custom branding, festive gift packaging, and tiered volume pricing available. Minimum order quantity: <strong><?php echo htmlspecialchars($prodBulkMOQ); ?></strong>.
          </p>
        </div>
        <?php endif; ?>

        <?php if (!isset($product['stock_quantity']) || (int)$product['stock_quantity'] != 0): ?>
        <div class="product-action-row">
          <div class="product-qty-stepper" style="display:flex; align-items:center; gap:0; border:1px solid rgba(59,42,34,0.15); border-radius:8px; overflow:hidden;">
            <button onclick="updateQty(-1)" style="width:44px; height:44px; min-width:44px; min-height:44px; border:none; background:var(--cream); cursor:pointer; font-size:20px; font-weight:600; color:var(--brown); display:inline-flex; align-items:center; justify-content:center;">−</button>
            <input id="qty-input" type="number" value="<?php echo $defaultQty; ?>" min="<?php echo ($prodStoreMode === 'bulk') ? $numericMOQ : 1; ?>" max="<?php echo max(5000, (int)($product['stock_quantity'] ?? 5000)); ?>" style="width:60px; height:44px; border:none; text-align:center; font-family:'Jost',sans-serif; font-size:16px; font-weight:600; color:var(--brown); outline:none;">
            <button onclick="updateQty(1)" style="width:44px; height:44px; min-width:44px; min-height:44px; border:none; background:var(--cream); cursor:pointer; font-size:20px; font-weight:600; color:var(--brown); display:inline-flex; align-items:center; justify-content:center;">+</button>
          </div>

          <?php if ($prodStoreMode === 'bulk'): ?>
            <a id="btn-order-wa" href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $prodBulkPhone); ?>?text=Hello%20RT%20Chocos!%20I%20have%20a%20bulk%20enquiry%20for%20<?php echo urlencode($product['name']); ?>%20(Requested%20Qty:%20<?php echo $defaultQty; ?>%20Units)." target="_blank" class="btn-primary product-primary-bulk-cta" style="text-decoration:none; padding:13px 22px; display:inline-flex; align-items:center; justify-content:center; gap:8px; background:linear-gradient(135deg, #1b4d2e 0%, #0d2617 100%); border:1px solid #d4af37; color:#FFFFFF; font-weight:700; width:100%; border-radius:8px;">
              <span>💬 Instant WhatsApp Quote &rarr;</span>
            </a>
            <div class="product-secondary-actions-row" style="display:flex; gap:10px; width:100%;">
              <a href="<?php echo $pathPrefix; ?>shop#bulk-enquiry" class="btn-outline product-secondary-bulk-btn" style="flex:1; text-decoration:none; padding:11px 10px; font-size:12px; font-weight:600; text-align:center; display:inline-flex; align-items:center; justify-content:center;">
                Custom RFP &rarr;
              </a>
            </div>
          <?php else: ?>
            <a id="btn-order-wa" href="https://wa.me/919140238741?text=Hello%20RT%20Chocos!%20I%20would%20like%20to%20order%20<?php echo urlencode($product['name']); ?>%20(Qty:%201)." target="_blank" rel="noopener" class="btn-primary" style="text-decoration:none; padding:12px 28px; display:inline-flex; align-items:center; justify-content:center; gap:8px; background:linear-gradient(135deg, #1b4d2e 0%, #0d2617 100%); border:1px solid #d4af37; color:#FFFFFF; font-weight:700; border-radius:8px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
              </svg>
              <span>Order via WhatsApp</span>
            </a>
            <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $prodBulkPhone); ?>?text=Hello%20RT%20Chocos!%20I%20have%20a%20bulk%20enquiry%20for%20<?php echo urlencode($product['name']); ?>%20(MOQ%20<?php echo urlencode($prodBulkMOQ); ?>)." target="_blank" class="btn-outline" style="text-decoration:none; padding:12px 18px; border-color:var(--gold-light); color:var(--text-main); font-weight:600; display:inline-flex; align-items:center; gap:6px; border-radius:8px;">
              <span>📦 Bulk Inquiry (MOQ: <?php echo htmlspecialchars($prodBulkMOQ); ?>)</span>
            </a>
          <?php endif; ?>
        </div>

        <!-- Value Guarantee Strip -->
        <div style="display:flex; flex-wrap:wrap; gap:16px; margin: 0 0 20px; font-size:12px; color:var(--brown-light); font-weight:500;">
          <span>❄️ Chilled Insulated Packaging</span>
          <span>🌿 100% Pure Cocoa Butter</span>
          <span>🚀 Express Pan-India Dispatch</span>
        </div>
        <?php else: ?>
        <p style="color:#c0392b; font-weight:600; font-size:15px; margin-bottom:24px;">Currently Out of Stock</p>
        <?php endif; ?>

        <!-- Long Description -->
        <?php if (!empty($product['long_description'])): ?>
        <div style="margin-top:20px; padding-top:20px; border-top:1px solid rgba(59,42,34,0.08);">
          <h3 style="font-family:'Cormorant Garamond',serif; font-size:22px; font-weight:600; color:var(--brown); margin-bottom:12px;">About This Creation</h3>
          <div style="font-family:'Jost',sans-serif; font-size:14.5px; line-height:1.8; color:var(--brown-light); font-weight:300;">
            <?php $cleanDesc = preg_replace('/(\r?\n\s*){2,}/', "\n\n", trim($product['long_description'])); echo nl2br(htmlspecialchars($cleanDesc)); ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- Internal Links -->
        <div style="margin-top:24px; padding-top:20px; border-top:1px solid rgba(59,42,34,0.08);">
          <?php if ($relatedBlog): ?>
          <p style="font-size:13px; color:var(--brown-light); margin-bottom:6px;">
            📖 Related Article: <a href="<?php echo $pathPrefix; ?>blog/<?php echo htmlspecialchars($relatedBlog['slug']); ?>" style="color:var(--brown); font-weight:500;"><?php echo htmlspecialchars($relatedBlog['title']); ?></a>
          </p>
          <?php endif; ?>
          <p style="font-size:13px; color:var(--brown-light);">
            Have questions? <a href="<?php echo $pathPrefix; ?>contact" style="color:var(--brown); font-weight:500;">Contact our Chocolatier concierge</a>
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Related Products -->
  <?php if (!empty($relatedProducts)): ?>
  <section style="background:var(--green-50); padding: 48px 0; margin-top: 48px;">
    <div class="section" style="text-align:center;">
      <div class="section-label">You May Also Like</div>
      <h2 class="section-title">Related Creations</h2>
      <div class="divider" style="margin:16px auto 32px;"></div>
      <div class="grid-3" style="text-align:left;">
        <?php foreach ($relatedProducts as $rp): 
          $rpPrice = (!empty($rp['sale_price']) && $rp['sale_price'] > 0) ? $rp['sale_price'] : ($rp['price'] ?? 0);
          $rpImg = resolveProductImageSafe($rp['image_main'] ?? '', $rp['slug'] ?? '', $pathPrefix);
          $rpLink = $pathPrefix . 'product.php?slug=' . urlencode($rp['slug']);
        ?>
        <a href="<?php echo $rpLink; ?>" style="text-decoration:none; color:inherit; display:block;">
          <div class="why-card" style="cursor:pointer; height:100%; border-radius:16px; overflow:hidden; transition:transform 0.3s ease, box-shadow 0.3s ease; box-shadow:0 4px 16px rgba(0,0,0,0.06);">
            <div class="why-card-img-wrapper" style="height:210px; overflow:hidden; background:#FAF6F0;">
              <img src="<?php echo htmlspecialchars($rpImg); ?>" 
                   alt="<?php echo htmlspecialchars($rp['name']); ?> — RT Chocos" 
                   loading="lazy" 
                   style="width:100%; height:100%; object-fit:cover; transition:transform 0.4s ease;"
                   onerror="this.onerror=null;this.src='<?php echo $pathPrefix; ?>assets/premium_chocolate.png';">
            </div>
            <div class="why-card-text" style="padding:18px;">
              <h4 style="font-family:'Cormorant Garamond',serif; font-size:18px; font-weight:700; color:var(--brown); margin-bottom:6px;"><?php echo htmlspecialchars($rp['name']); ?></h4>
              <p style="font-family:'Jost',sans-serif; font-weight:700; font-size:16px; color:var(--brown);">₹<?php echo number_format($rpPrice, 0); ?></p>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>



</div>
</main>

<!-- Interactive Image Gallery & Cart Scripts -->
<script>
// Thumbnail image switcher
function switchProductMainImage(thumbEl, newSrc) {
  var mainImg = document.getElementById('main-img');
  if (!mainImg) return;
  
  mainImg.style.opacity = '0.35';
  setTimeout(function() {
    mainImg.src = newSrc;
    mainImg.style.opacity = '1';
  }, 100);

  document.querySelectorAll('.product-thumb-item').forEach(function(el) {
    el.classList.remove('active');
  });
  if (thumbEl) thumbEl.classList.add('active');
}

// Interactive hover-zoom on main product image
document.addEventListener('DOMContentLoaded', function() {
  var wrap = document.getElementById('product-main-image');
  var img = document.getElementById('main-img');
  if (!wrap || !img) return;

  wrap.addEventListener('mousemove', function(e) {
    var rect = wrap.getBoundingClientRect();
    var x = ((e.clientX - rect.left) / rect.width) * 100;
    var y = ((e.clientY - rect.top) / rect.height) * 100;
    img.style.transformOrigin = x + '% ' + y + '%';
    img.style.transform = 'scale(1.75)';
  });

  wrap.addEventListener('mouseleave', function() {
    img.style.transformOrigin = 'center center';
    img.style.transform = 'scale(1)';
  });
});

function updateQty(delta) {
  var input = document.getElementById('qty-input');
  if (!input) return;
  var val = parseInt(input.value) + delta;
  var min = parseInt(input.min) || 1;
  var max = parseInt(input.max) || 9999;
  if (val < min) val = min;
  if (val > max) val = max;
  input.value = val;

  // Update WhatsApp direct order link with current quantity
  var waBtn = document.getElementById('btn-order-wa');
  if (waBtn) {
    var prodName = <?php echo json_encode($product['name']); ?>;
    var isBulk = <?php echo json_encode($prodStoreMode === 'bulk'); ?>;
    if (isBulk) {
      var phone = <?php echo json_encode(preg_replace('/[^0-9]/', '', $prodBulkPhone)); ?>;
      waBtn.href = 'https://wa.me/' + phone + '?text=' + encodeURIComponent('Hello RT Chocos! I have a bulk enquiry for ' + prodName + ' (Requested Qty: ' + val + ' Units).');
    } else {
      waBtn.href = 'https://wa.me/919140238741?text=' + encodeURIComponent('Hello RT Chocos! I would like to order ' + prodName + ' (Qty: ' + val + ').');
    }
  }
}

, 5000);
}
</script>

<?php
// Product JSON-LD Schema
$productImages = array_map(function($img) {
    if (strpos($img, 'http') === 0) return $img;
    return 'https://www.rtchocos.com/' . ltrim($img, '/.');
}, $allImages);

$productSchemaData = [
    "@context" => "https://schema.org",
    "@type" => "Product",
    "name" => $product['name'],
    "image" => $productImages,
    "description" => $product['short_description'] ?: ($product['long_description'] ?? $product['name']),
    "sku" => "RTCHOCOS-" . ($product['id'] ?? 'PROD'),
    "brand" => [
        "@type" => "Brand",
        "name" => "RT Chocos"
    ],
    "offers" => [
        "@type" => "Offer",
        "url" => $canonicalUrl,
        "priceCurrency" => "INR",
        "price" => number_format($displayPrice, 2, '.', ''),
        "availability" => (!isset($product['stock_quantity']) || $product['stock_quantity'] != 0) ? "https://schema.org/InStock" : "https://schema.org/OutOfStock",
        "seller" => [
            "@type" => "Organization",
            "name" => "RT Chocos"
        ]
    ]
];

echo '<script type="application/ld+json">' . "\n";
echo json_encode($productSchemaData, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
echo "\n" . '</script>' . "\n";



include __DIR__ . '/includes/templates/footer.php';
?>
