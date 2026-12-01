<?php
// includes/data/catalog-fallback.php - Curated fallback catalog & image resolvers for Shop & Product pages

function rt_get_curated_shop_catalog(): array {
  // Preset catalog products matching the reference design
  $curatedCatalog = [
      [
          'id' => 6,
          'name' => 'Almond Halwa Spread',
          'slug' => 'almond-halwa-spread',
          'category' => 'Spreads & Nut Butters',
          'category_key' => 'spreads',
          'short_description' => 'The richness of traditional almond halwa, reimagined in a smooth, indulgent spread.',
          'image' => 'assets/products/almond_halwa_spread.jpg',
          'price' => 380,
          'sale_price' => 349,
          'customizable' => true
      ],
      [
          'id' => 7,
          'name' => 'Cashew Coconut Spread',
          'slug' => 'cashew-coconut-spread',
          'category' => 'Spreads & Nut Butters',
          'category_key' => 'spreads',
          'short_description' => 'A delicate blend of roasted cashews and coconut with a naturally indulgent character.',
          'image' => 'assets/products/cashew_coconut_spread.jpg',
          'price' => 390,
          'sale_price' => 360,
          'customizable' => true
      ],
      [
          'id' => 8,
          'name' => 'Crunchy Almond Spread',
          'slug' => 'crunchy-almond-spread',
          'category' => 'Spreads & Nut Butters',
          'category_key' => 'spreads',
          'short_description' => 'Roasted almonds combined with a delightful crunch for a memorable bite.',
          'image' => 'assets/products/crunchy_almond_spread.jpg',
          'price' => 370,
          'sale_price' => 340,
          'customizable' => true
      ],
      [
          'id' => 9,
          'name' => 'Almond Spread',
          'slug' => 'almond-spread',
          'category' => 'Spreads & Nut Butters',
          'category_key' => 'spreads',
          'short_description' => 'Classic, creamy and crafted around the richness of premium almonds.',
          'image' => 'assets/products/almond_spread.jpg',
          'price' => 350,
          'sale_price' => 325,
          'customizable' => true
      ],
      [
          'id' => 10,
          'name' => 'Almond Bark',
          'slug' => 'almond-bark',
          'category' => 'Chocolates',
          'category_key' => 'chocolates',
          'short_description' => 'Premium chocolate layered with roasted almonds for an indulgent, textured bite.',
          'image' => 'assets/products/almond_bark.jpg',
          'price' => 420,
          'sale_price' => 390,
          'customizable' => true
      ],
      [
          'id' => 11,
          'name' => 'Bean to Bar Dark Chocolate',
          'slug' => 'bean-to-bar-dark-chocolate',
          'category' => 'Chocolates',
          'category_key' => 'chocolates',
          'short_description' => 'Crafted from carefully sourced cocoa for a rich and refined chocolate experience.',
          'image' => 'assets/products/bean_to_bar_dark.jpg',
          'price' => 290,
          'sale_price' => 265,
          'customizable' => true
      ],
      [
          'id' => 12,
          'name' => 'Bean to Bar Milk Chocolate',
          'slug' => 'bean-to-bar-milk-chocolate',
          'category' => 'Chocolates',
          'category_key' => 'chocolates',
          'short_description' => 'Smooth, creamy and beautifully balanced for a luxurious chocolate experience.',
          'image' => 'assets/products/bean_to_bar_milk.jpg',
          'price' => 280,
          'sale_price' => 255,
          'customizable' => true
      ],
      [
          'id' => 13,
          'name' => 'Bean to Bar White Chocolate',
          'slug' => 'bean-to-bar-white-chocolate',
          'category' => 'Chocolates',
          'category_key' => 'chocolates',
          'short_description' => 'Rich, velvety and delicately crafted for a refined indulgence.',
          'image' => 'assets/products/bean_to_bar_white.jpg',
          'price' => 295,
          'sale_price' => 270,
          'customizable' => true
      ],
      [
          'id' => 14,
          'name' => 'Dates Powder',
          'slug' => 'dates-powder',
          'category' => 'Ingredients',
          'category_key' => 'ingredients',
          'short_description' => 'Natural dates transformed into a versatile powder with rich, caramel-like notes.',
          'image' => 'assets/products/dates_powder.jpg',
          'price' => 260,
          'sale_price' => 230,
          'customizable' => true
      ],
      [
          'id' => 15,
          'name' => 'Handcrafted Chocolates',
          'slug' => 'handcrafted-chocolates',
          'category' => 'Corporate & Gifting',
          'category_key' => 'gifting',
          'short_description' => 'Artisan chocolates designed for celebrations, gifting and special occasions.',
          'image' => 'assets/products/handcrafted_chocolates.jpg',
          'price' => 650,
          'sale_price' => 599,
          'customizable' => true
      ]
  ];

  return $curatedCatalog;
}


function rt_get_curated_product_fallback(): array {
  // Fallback curated catalog products matching shop definitions
  $curatedCatalogFallback = [
      'almond-halwa-spread' => [
          'id' => 6,
          'name' => 'Almond Halwa Spread',
          'slug' => 'almond-halwa-spread',
          'category' => 'Spreads & Nut Butters',
          'short_description' => 'The richness of traditional almond halwa, reimagined in a smooth, indulgent spread.',
          'long_description' => "Our signature Almond Halwa Spread is an artisanal reinterpretation of India's beloved royal dessert. Slow-roasted California almonds are stone-ground with fragrant green cardamom, organic raw sugar, and pure cacao butter to produce a velvety, melt-in-the-mouth texture. Completely palm-oil free and 100% natural.",
          'image_main' => 'assets/products/almond_halwa_spread.jpg',
          'image_gallery' => '[]',
          'price' => 380,
          'sale_price' => 349,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'cashew-coconut-spread' => [
          'id' => 7,
          'name' => 'Cashew Coconut Spread',
          'slug' => 'cashew-coconut-spread',
          'category' => 'Spreads & Nut Butters',
          'short_description' => 'A delicate blend of roasted cashews and coconut with a naturally indulgent character.',
          'long_description' => 'Slow-roasted Goan cashews paired with desiccated coastal coconut and cold-pressed cacao butter. Smooth, rich, and naturally creamy with a mild tropical sweetness.',
          'image_main' => 'assets/products/cashew_coconut_spread.jpg',
          'image_gallery' => '[]',
          'price' => 390,
          'sale_price' => 360,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'crunchy-almond-spread' => [
          'id' => 8,
          'name' => 'Crunchy Almond Spread',
          'slug' => 'crunchy-almond-spread',
          'category' => 'Spreads & Nut Butters',
          'short_description' => 'Roasted almonds combined with a delightful crunch for a memorable bite.',
          'long_description' => 'Stone-ground almond butter enriched with crushed roasted almond nibs for an exquisite textural crunch. Clean label, rich in protein, and free from hydrogenated fats.',
          'image_main' => 'assets/products/crunchy_almond_spread.jpg',
          'image_gallery' => '[]',
          'price' => 370,
          'sale_price' => 340,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'almond-spread' => [
          'id' => 9,
          'name' => 'Crunchy Almond Spread',
          'slug' => 'almond-spread',
          'category' => 'Spreads & Nut Butters',
          'short_description' => 'Roasted almonds combined with a delightful crunch for a memorable bite.',
          'long_description' => 'Stone-ground almond butter enriched with crushed roasted almond nibs for an exquisite textural crunch. Clean label, rich in protein, and free from hydrogenated fats.',
          'image_main' => 'assets/products/crunchy_almond_spread.jpg',
          'image_gallery' => '[]',
          'price' => 370,
          'sale_price' => 340,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'classic-almond-spread' => [
          'id' => 8,
          'name' => 'Classic Almond Butter Spread',
          'slug' => 'classic-almond-spread',
          'category' => 'Spreads & Nut Butters',
          'short_description' => 'Classic, creamy and crafted around the richness of premium slow-roasted almonds.',
          'long_description' => 'Stone-ground for 24 hours to achieve an ultra-smooth, creamy texture. Made solely with high-grade California almonds and a touch of sea salt. Free from hydrogenated oils and artificial preservatives.',
          'image_main' => 'assets/products/almond_spread.jpg',
          'image_gallery' => '[]',
          'price' => 350,
          'sale_price' => 325,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'almond-bark' => [
          'id' => 10,
          'name' => 'Almond Bark',
          'slug' => 'almond-bark',
          'category' => 'Chocolates',
          'short_description' => 'Premium chocolate layered with roasted almonds for an indulgent, textured bite.',
          'long_description' => 'Our Artisan Almond Bark combines single-origin dark and milk chocolate slabs with freshly roasted, lightly salted Californian almonds. Hand-cracked into rustic pieces, each bite delivers a rich snap and nutty crunch.',
          'image_main' => 'assets/products/almond_bark.jpg',
          'image_gallery' => '[]',
          'price' => 420,
          'sale_price' => 390,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'bean-to-bar-dark-chocolate' => [
          'id' => 11,
          'name' => 'Bean to Bar Dark Chocolate',
          'slug' => 'bean-to-bar-dark-chocolate',
          'category' => 'Chocolates',
          'short_description' => 'Crafted from carefully sourced cocoa for a rich and refined chocolate experience.',
          'long_description' => 'Handcrafted using 72% single-estate Indian cacao beans from Idukki, Kerala. Roasted to highlight deep notes of red berry, toasted oak, and malted cocoa with a silky, slow melt.',
          'image_main' => 'assets/products/bean_to_bar_dark.jpg',
          'image_gallery' => '[]',
          'price' => 290,
          'sale_price' => 265,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'bean-to-bar-milk-chocolate' => [
          'id' => 12,
          'name' => 'Bean to Bar Milk Chocolate',
          'slug' => 'bean-to-bar-milk-chocolate',
          'category' => 'Chocolates',
          'short_description' => 'Smooth, creamy and beautifully balanced for a luxurious chocolate experience.',
          'long_description' => 'A sophisticated 55% dark-milk chocolate crafted from Indian cacao and whole milk solids, caramelized gently during conching for warm caramel undertones and honey finish.',
          'image_main' => 'assets/products/bean_to_bar_milk.jpg',
          'image_gallery' => '[]',
          'price' => 280,
          'sale_price' => 255,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'bean-to-bar-white-chocolate' => [
          'id' => 13,
          'name' => 'Bean to Bar White Chocolate',
          'slug' => 'bean-to-bar-white-chocolate',
          'category' => 'Chocolates',
          'short_description' => 'Rich, velvety and delicately crafted for a refined indulgence.',
          'long_description' => 'Made from cold-pressed, unrefined cocoa butter, whole milk, and real Bourbon vanilla bean specks. Wonderfully balanced sweetness with creamy floral complexity.',
          'image_main' => 'assets/products/bean_to_bar_white.jpg',
          'image_gallery' => '[]',
          'price' => 295,
          'sale_price' => 270,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'dates-powder' => [
          'id' => 14,
          'name' => 'Dates Powder',
          'slug' => 'dates-powder',
          'category' => 'Ingredients',
          'short_description' => 'Natural dates transformed into a versatile powder with rich, caramel-like notes.',
          'long_description' => '100% pure dehydrated Arabian dates ground into a superfine, golden-brown culinary powder. A wholesome, nutrient-dense natural sweetener packed with fiber, potassium, and warm caramel notes.',
          'image_main' => 'assets/products/dates_powder.jpg',
          'image_gallery' => '[]',
          'price' => 260,
          'sale_price' => 230,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'handcrafted-chocolates' => [
          'id' => 15,
          'name' => 'Handcrafted Chocolates',
          'slug' => 'handcrafted-chocolates',
          'category' => 'Corporate & Gifting',
          'short_description' => 'Artisan chocolates designed for celebrations, gifting and special occasions.',
          'long_description' => 'An opulent assortment of handcrafted bonbons, single-origin pralines, and gianduja truffles. Hand-decorated with natural cocoa butter pigments and packaged in our signature keepsake gift box.',
          'image_main' => 'assets/products/handcrafted_chocolates.jpg',
          'image_gallery' => '[]',
          'price' => 650,
          'sale_price' => 599,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'customized-chocolate-inclusion-bar' => [
          'id' => 17,
          'name' => 'Customized Chocolate Inclusion Bar',
          'slug' => 'customized-chocolate-inclusion-bar',
          'category' => 'Chocolates',
          'short_description' => 'Bespoke single-origin craft chocolate bars tailored with premium nuts, spices, and custom corporate sleeves.',
          'long_description' => 'Handcrafted bean-to-bar inclusion slabs customized with roasted nuts, Himalayan pink salt, candied peel, or botanical infusions. Complete with custom embossed wrappers for brands and corporate clients.',
          'image_main' => 'assets/products/custom_branding_showcase.jpg',
          'image_gallery' => '[]',
          'price' => 450,
          'sale_price' => 410,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'hazelnut-spread-clean-label-product-healthy-gifting' => [
          'id' => 18,
          'name' => 'Hazelnut Spread | Clean Label Product | Healthy Gifting',
          'slug' => 'hazelnut-spread-clean-label-product-healthy-gifting',
          'category' => 'Spreads & Nut Butters',
          'short_description' => 'A clean-label, slow-roasted hazelnut and dark chocolate spread crafted without palm oil.',
          'long_description' => 'Made with 60% slow-roasted hazelnuts, single-origin cacao, and unrefined coconut sugar. Silky, deeply nutty, and free from palm oil or chemical stabilizers.',
          'image_main' => 'assets/products/hazelnut_spread.jpg',
          'image_gallery' => '[]',
          'price' => 420,
          'sale_price' => 385,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'gourmet-stuffed-dates-gift-box' => [
          'id' => 19,
          'name' => 'Gourmet Stuffed Dates Gift Box',
          'slug' => 'gourmet-stuffed-dates-gift-box',
          'category' => 'Corporate & Gifting',
          'short_description' => 'Hand-selected jumbo Medjool dates stuffed with roasted nuts and dipped in artisan dark chocolate.',
          'long_description' => 'Premium imported Medjool dates filled with roasted pistachio, almond slivers, and candied citrus peel, hand-dipped in 70% single-origin dark chocolate. Elegantly packaged in a keepsake gift chest.',
          'image_main' => 'assets/products/gourmet_stuffed_dates.jpg',
          'image_gallery' => '[]',
          'price' => 750,
          'sale_price' => 699,
          'stock_quantity' => 100,
          'is_active' => 1
      ],
      'the-rocher-collection' => [
          'id' => 20,
          'name' => 'The Rocher Collection',
          'slug' => 'the-rocher-collection',
          'category' => 'Corporate & Gifting',
          'short_description' => 'Spherical hazelnut praline truffles coated in crushed roasted nuts and crisp chocolate glaze.',
          'long_description' => 'An artisan homage to the classic Rocher: a whole roasted hazelnut centered in velvety hazelnut gianduja, wrapped in a wafer shell and enrobed in milk chocolate with roasted hazelnut nibs.',
          'image_main' => 'assets/products/the_rocher_collection.jpg',
          'image_gallery' => '[]',
          'price' => 680,
          'sale_price' => 620,
          'stock_quantity' => 100,
          'is_active' => 1
      ]
  ];

    return $curatedCatalogFallback;
}

if (!function_exists('resolveShopCatalogImage')) {
    function resolveShopCatalogImage($img, $slug = '') {
        if (!empty($img)) {
            if (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0 || strpos($img, 'data:') === 0) {
                return $img;
            }
            return ltrim($img, '/');
        }
        $rootDir = dirname(__DIR__, 2);
        if (!empty($slug)) {
            $slugPng = 'assets/products/' . str_replace('-', '_', $slug) . '.png';
            if (file_exists($rootDir . '/' . $slugPng)) {
                return $slugPng;
            }
            $slugJpg = 'assets/products/' . str_replace('-', '_', $slug) . '.jpg';
            if (file_exists($rootDir . '/' . $slugJpg)) {
                return $slugJpg;
            }
        }
        return 'assets/premium_chocolate.png';
    }
}

if (!function_exists('resolveProductImageSafe')) {
    function resolveProductImageSafe($img, $slug = '', $pathPrefix = '') {
        $resolved = resolveShopCatalogImage($img, $slug);
        if (strpos($resolved, 'http://') === 0 || strpos($resolved, 'https://') === 0 || strpos($resolved, 'data:') === 0) {
            return $resolved;
        }
        return $pathPrefix . ltrim($resolved, '/');
    }
}
