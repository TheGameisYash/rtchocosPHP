# RT Chocos — Complete Technical Architecture & AI Reference Guide

> **Note for AI LLMs & Agents**: This document provides an exhaustive, single-file map of the entire codebase, routing model, database schema, and design patterns. Reading this file gives you complete contextual understanding of the repository without requiring full codebase scans.

---

## 1. System Overview & Technology Stack

**RT Chocos** (`rtchocos.com`) is built as a lightweight, high-performance web platform combining a content-managed blog, bean-to-bar chocolate academy, e-commerce shop, and admin CMS.

- **Backend**: Native PHP 8.x (No heavy framework dependencies for maximum performance & portability).
- **Database**: MySQL 8.x (PDO with prepared statements for security).
- **Frontend**: Standard HTML5, modular CSS (`css/` global core + `css/pages/` page-scoped stylesheets), vanilla JavaScript (`js/core.js`, `js/components.js`, `js/ai-assistant.js`).
- **Routing Engine**:
  - *Production (Apache)*: `.htaccess` mod_rewrite.
  - *Local Dev (PHP Built-in Server)*: `router.php`.
- **Environment Config**: Native `.env` loader via `includes/core/env_loader.php`.

---

## 2. Directory Structure & File Map

### Core Public Pages (Root Level)
| File | Role & Description |
| :--- | :--- |
| `index.php` | Homepage — Hero, Academy highlights, featured blog grid, workshop callouts, recipes showcase. |
| `about.php` | Founder profile (Aarti Saluja Sahni), bean-to-bar education background, consulting services. |
| `blog.php` | Blog Hub page — Displays published articles, category filter tabs, search bar. |
| `blog-article.php` | Full article renderer — Parses Markdown content via `includes/core/markdown.php`, renders breadcrumbs, author info, comments. |
| `gallery.php` | Recipe & Formulations Hub — Displays recipe cards, category filtering. |
| `workshops.php` | Academy workshops & masterclass registration details. |
| `shop.php` | E-commerce shop catalog — Products, prices, stock filters (`includes/data/catalog-fallback.php`). |
| `product.php` | Single product detail page — Image gallery, description, enquiry/order actions. |
| `innovation-lab.php` | Innovation Lab showcase — Experiments, Failed Batches, What-Ifs, Ingredients, Future Pillars. |
| `experiment.php` / `failed-batch.php` / `ingredient.php` | Lab case-study detail renderers sharing `includes/templates/lab-article-layout.php` & `includes/core/lab-markdown.php`. |
| `work-with-us.php` | B2B consulting & collaboration inquiry page. |
| `contact.php` | Contact form & inquiry page. |
| `faq.php` | Categorized FAQ page. |
| `brand-listicle.php` / `chocopedia.php` | Editorial listicle and A–Z chocolate encyclopedia landing pages. |
| `maintenance.php` | 503 maintenance mode page triggered via `includes/security/maintenance_check.php`. |
| `error.php` | Custom 404 / 500 error page. |
| `sitemap.php` | Dynamic XML sitemap generator for SEO search crawlers. |
| `robots.txt` / `llms.txt` | Crawler directives and LLM summary. |

### `api/` Directory (Backend JSON APIs, AI & Media Proxies)
| File | Role & Description |
| :--- | :--- |
| `api/blogs.php` | Cache-first JSON API endpoint (with ETag & static fallback) returning published blog articles. |
| `api/cart.php` | JSON API endpoint for cart operations. |
| `api/comments.php` | JSON API endpoint for fetching & submitting article comments. |
| `api/contact.php` | Contact form AJAX backend, DB storer, CSV backup & email notifier. |
| `api/subscribe.php` | Newsletter subscription AJAX backend, DB storer, CSV backup & email notifier. |
| `api/ai/chat.php` | CocoaGenius AI chat endpoint (uses `includes/core/ai-client.php`). |
| `api/ai/class-fact.php` | Workshop class fact generator & cache endpoint. |
| `api/ai/insight.php` | Homepage marquee cacao insight generator endpoint. |
| `api/ai/spotlight.php` | Ingredient spotlight rotate/regenerate API endpoint. |
| `api/media/blog-image.php` | Missing blog image proxy serving persistent `uploads_blogs/` or live fallback. |
| `api/media/product-image.php` | Missing product image proxy serving persistent `uploads_products/` or cross-environment sync. |

### `scripts/` Directory (Setup, Migrations, Maintenance & Tests)
| Path | Role & Description |
| :--- | :--- |
| `scripts/setup/db_setup.php` | Master database initialization & migration script. |
| `scripts/setup/setup_categories.php` / `setup_innovation_lab.php` | Feature setup and Innovation Lab table seeders. |
| `scripts/migrations/add_performance_indexes.php` / `fix_order_items_fk.php` | Schema & foreign-key migrations. |
| `scripts/maintenance/create_symlink.php` | Live host utility script syncing persistent upload directories. |
| `scripts/maintenance/create_backup.php` / `backup_all_content.php` / `generate_full_backup.php` | SQL/JSON/Markdown backup generators invoked by CLI or `admin/export-backup.php`. |
| `scripts/tests/test_blog.php` | CLI automated test suite verifying blog rendering, clean URL routing, APIs, and CSS rules. |

### System & Infrastructure Scripts
| File | Role & Description |
| :--- | :--- |
| `router.php` | Local dev server router — Maps clean extensionless URLs, subpath assets, APIs, and media proxies. |
| `start.bat` | Windows batch launcher script running `php -S localhost:8000 router.php`. |
| `.htaccess` / `htaccess.txt` | Production Apache configuration & legacy compatibility aliases (auto-synced via `includes/core/db.php`). |

### `includes/` Directory (Layered Shared PHP Architecture)
| Layer / File | Role & Description |
| :--- | :--- |
| `includes/core/` | `db.php` (PDO singleton & settings cache), `env_loader.php`, `csrf.php`, `mailer.php`, `ai-client.php`, `markdown.php`, `lab-markdown.php`. |
| `includes/security/` | `beta_lock.php`, `form_shield.php`, `maintenance_check.php`, `lab_gatekeeper.php`. |
| `includes/storage/` | `media-storage.php`, `blog-uploads.php`, `product-uploads.php`, `blog-cache.php`. |
| `includes/data/` | `blog-data.php`, `catalog-fallback.php`, `workshops_data.php`, `ingredient-library.php`. |
| `includes/components/` | `ai_drawer.php`, `workshop_booking_modal.php`, `workshop_notify_modal.php`, `faq-block.php`, `comments.php`, `ingredient_spotlight.php`. |
| `includes/templates/` | `header.php`, `footer.php`, `lab-article-layout.php`, `beta-lock-screen.php`. |

### `data/` & `css/` / `js/` Organization
| Path | Role & Description |
| :--- | :--- |
| `data/cache/` | Offline JSON cache store & per-IP rate-limit buckets (`rate_limits/`). |
| `css/` | 7 core global stylesheets (`variables.css`, `base.css`, `header-footer.css`, `components.css`, `ai-assistant.css`, `pages.css`, `mobile.css`) loaded directly in `header.php`. |
| `css/pages/` | Page-scoped stylesheets loaded only where needed (`landing-luxury.css`, `landing-sections-upgrade.css`, `bean-to-bar.css`, `shop-luxury.css`, `chocopedia.css`, `innovation-lab.css`, `innovation-lab-coming-soon.css`, `blog-article.css`, `lab-article.css`, `work-with-us.css`, `product.css`, `workshop-booking.css`, `maintenance.css`). |
| `js/` & `js/pages/` | Core frontend scripts + extracted page modules (`blog-article.js`, `lab-article.js`, `innovation-lab.js`, `innovation-lab-waitlist.js`, `work-with-us.js`, `product.js`, `maintenance.js`). |

### `admin/` Portal
| Path | Role & Description |
| :--- | :--- |
| `admin/` | CMS portal pages (`dashboard.php`, `blogs.php`, `blog-editor.php`, `products.php`, `product-editor.php`, `innovation-lab.php`, `*-editor.php`, etc.). |
| `admin/includes/` | Protected helpers (`auth.php`, `layout.php`, `lab-editor-helper.php`). |
| `admin/assets/{css,js}/` | Portal stylesheets (`admin-style.css`, `editor-style.css`, `innovation-lab.css`) & scripts (`word-editor.js`, `admin-bulk.js`, `lab-editor-common.js`, `innovation-lab.js`). |

---

## 3. Clean URL Routing Architecture

The site uses extensionless, clean URLs (e.g. `/blog` instead of `/blog.php`, `/about` instead of `/about.php`, `/blog/cocoa-ph` for articles).

### How Routing Works in Production (`.htaccess`)
```apache
# 1. Map /blog and /blog/ to root blog.php
RewriteRule ^blog/?$ blog.php [L]

# 2. Redirect explicit .php requests to clean extensionless URLs (SEO 301)
RewriteCond %{THE_REQUEST} ^[A-Z]{3,}\s/([^/.]+)\.php [NC]
RewriteRule ^ %1 [R=301,L]

# 3. Internally map extensionless requests (e.g. /about -> about.php)
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME}\.php -f
RewriteRule ^([^/.]+)/?$ $1.php [NC,L]

# 4. Route article slugs: /blog/{slug} -> blog-article.php?slug={slug}
RewriteRule ^blog/([^/]+)$ blog-article.php?slug=$1 [L,QSA]

# 5. Route missing blog images to api/media/blog-image.php
RewriteRule ^assets/blogs/(.+)$ api/media/blog-image.php?file=$1 [L,QSA]
```

### How Routing Works in Local Dev (`router.php`)
Because PHP's built-in server treats physical directories specially, `/blog` would return 404 without `router.php` because `blog` exists as a folder. `router.php` intercepts incoming requests:
```php
// If request is /blog, serve blog.php
if ($uri === '/blog' || $uri === '/blog/') {
    include __DIR__ . '/blog.php';
    return true;
}
// If request is /blog/{slug}, serve blog-article.php with $articleKey
if (preg_match('#^/blog/([^/]+)$#', $uri, $m)) {
    $articleKey = $m[1];
    include __DIR__ . '/blog-article.php';
    return true;
}
```

---

## 4. Complete Database Schema (10 Tables)

### 1. `admins`
Stores backend admin user credentials.
- `id` (INT, PK, Auto-increment)
- `username` (VARCHAR(50), Unique)
- `password` (VARCHAR(255), BCRYPT Hash)
- `created_at` (TIMESTAMP)

### 2. `blogs`
Core content repository for blog articles.
- `id` (INT, PK, Auto-increment)
- `slug` (VARCHAR(100), Unique)
- `title` (VARCHAR(255))
- `category` (VARCHAR(50))
- `excerpt` (TEXT)
- `content` (LONGTEXT, Markdown format)
- `image_path` (VARCHAR(255), Header image path)
- `thumbnail_path` (VARCHAR(255), Card thumbnail path)
- `body_class` (VARCHAR(100))
- `youtube_url` (VARCHAR(255))
- `read_time` (VARCHAR(50))
- `views` (INT, Default 0)
- `is_published` (TINYINT(1), Default 1)
- `scheduled_at` (TIMESTAMP, Nullable)
- `created_at` (TIMESTAMP)
- `updated_at` (TIMESTAMP)

### 3. `subscribers`
Newsletter email signups.
- `id` (INT, PK, Auto-increment)
- `email` (VARCHAR(150), Unique)
- `created_at` (TIMESTAMP)

### 4. `contacts`
Inquiries submitted via contact form.
- `id` (INT, PK, Auto-increment)
- `name` (VARCHAR(100))
- `email` (VARCHAR(150))
- `phone` (VARCHAR(50))
- `subject` (VARCHAR(150))
- `message` (TEXT)
- `is_read` (TINYINT(1), Default 0)
- `created_at` (TIMESTAMP)

### 5. `comments`
User comments on blog articles.
- `id` (INT, PK, Auto-increment)
- `blog_slug` (VARCHAR(100), Index)
- `name` (VARCHAR(100))
- `comment` (TEXT)
- `is_approved` (TINYINT(1), Default 1)
- `created_at` (TIMESTAMP)

### 6. `site_settings`
Key-value store for site configuration.
- `setting_key` (VARCHAR(100), PK)
- `setting_value` (TEXT)

### 7. `products`
E-commerce catalog items.
- `id` (INT, PK, Auto-increment)
- `slug` (VARCHAR(150), Unique)
- `name` (VARCHAR(255))
- `short_description` (TEXT)
- `long_description` (LONGTEXT)
- `price` (DECIMAL(10,2))
- `sale_price` (DECIMAL(10,2), Nullable)
- `category` (VARCHAR(100))
- `stock_quantity` (INT)
- `image_main` (VARCHAR(255))
- `image_gallery` (JSON)
- `meta_title`, `meta_description`, `meta_keywords`
- `is_featured`, `is_active`
- `created_at`, `updated_at`

### 8. `faqs`
Categorized Q&A items.
- `id` (INT, PK, Auto-increment)
- `question` (VARCHAR(255))
- `answer` (TEXT)
- `category` (ENUM: 'general', 'workshops', 'shop', 'shipping', 'courses')
- `display_order` (INT)
- `is_active` (TINYINT(1))

### 9. `media`
Admin media library file registry.
- `id` (INT, PK, Auto-increment)
- `filename` (VARCHAR(255))
- `path` (VARCHAR(255))
- `mime_type` (VARCHAR(100))
- `size` (INT)
- `uploaded_at` (TIMESTAMP)

### 10. `blog_tags` & `blog_tag_map`
Tagging system for articles.
- `blog_tags`: `id`, `name`, `slug`
- `blog_tag_map`: `blog_id`, `tag_id` (Composite PK)

---

## 5. Sub-directory Path Resolution Pattern (`$pathPrefix`)

Shared template files (`includes/templates/header.php`, `includes/templates/footer.php`) are included from both root-level files and nested clean-URL detail pages (such as `blog-article.php`, `product.php`, `experiment.php`).

To ensure CSS, JS, images, and links resolve correctly regardless of depth, every page defines a `$pathPrefix` string before including header/footer:

```php
// In root-level pages (e.g. blog.php):
$pathPrefix = "";

// In nested clean-URL pages (e.g. blog-article.php):
$pathPrefix = "../";

// In includes/templates/header.php:
<link rel="stylesheet" href="<?php echo $pathPrefix; ?>style.css">
<img src="<?php echo $pathPrefix; ?>assets/logo.png">
```

---

## 6. Development Workflow Guidelines

1. **Starting Local Server**: Run `start.bat` or `php -S localhost:8000 router.php`.
2. **Database Migrations**: Run `php scripts/setup/db_setup.php` to initialize or update tables locally.
3. **Automated Testing**: Run `php scripts/tests/test_blog.php` to execute the CLI test suite.
4. **Adding New Pages**: Create the root `.php` file and add clean URL rewrite rules to `.htaccess`, `htaccess.txt`, and `router.php`.
5. **Modifying Shared Layouts**: Always check `$pathPrefix` usage when editing `includes/templates/header.php` or `includes/templates/footer.php`.

---

## 7. Core Request & Data Flows

### Page Rendering Flow
1. Entry page (e.g., `index.php`) loads configuration (`includes/core/db.php`, `includes/core/env_loader.php`).
2. Sets page metadata (`$pageTitle`, `$pageDescription`) and fetches dynamic data via `get_db()`.
3. Includes `includes/templates/header.php`, renders page sections, and includes `includes/templates/footer.php`.

### API Request Flow
Frontend JS fetches JSON endpoints -> `includes/core/db.php` (`get_db()`) -> MySQL query / fallback cache -> JSON response.

### Authentication & CSRF Flow
- Admin login verifies bcrypt hashes against `admins` and stores authenticated session state.
- Protected endpoints and forms validate CSRF tokens using `hash_equals()`.

### Blog & Caching Flow
- Admin edits in `admin/blog-editor.php` update `blogs` and clear JSON caches via `includes/storage/blog-cache.php`.
- Public reads check file-based JSON caches (`data/cache/`) before falling back cleanly.
- Innovation Lab pages query `lab_experiments`, `lab_failed_batches`, `lab_what_if_questions`, `lab_ingredient_categories`, and `lab_future_pillars`.

### Code & Frontend Conventions
- **PHP**: Singleton PDO (`get_db()`), prepared statements, `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` output escaping.
- **JavaScript**: Vanilla ES6+ modules, IIFE scoping, Intersection Observer UI animations.
- **CSS**: Tokenized design system (`css/variables.css`, `css/base.css`, `css/components.css`, `css/header-footer.css`, and page stylesheets) imported through `style.css`.

### Related Documentation
- `docs/PROJECT_OVERVIEW.md` — Quick reference
- `docs/DATABASE_SCHEMA.md` — Complete schema
- `docs/README_SHOP_FAQ.md` — Shop & FAQ SQL notes
- `docs/blog_upload_guide.md` — Author publishing guide
