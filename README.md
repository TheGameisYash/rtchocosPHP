# RT Chocos — India's First Chocolate Blog & Academy

Welcome to **RT Chocos**, founded by certified chocolate educator and food consultant **Aarti Saluja Sahni**. This platform serves as India's premier bean-to-bar chocolate education portal, cocoa science journal, and artisan product showcase.

---

## 🚀 Quick Start (Local Development)

### Prerequisites
- PHP 8.0+
- MySQL / MariaDB (or Hostinger Remote DB configured in `.env`)

### Running the Application Locally
To start the local development server with clean URL routing enabled, simply run:

```bash
# Option 1: Double-click or run the batch script (Windows)
start.bat

# Option 2: Run directly via PHP command
php -S localhost:8000 router.php
```

Then open your browser and navigate to:
👉 **[http://localhost:8000/](http://localhost:8000/)**

> ⚠️ **Important**: Always pass `router.php` to `php -S`. Running without `router.php` will cause 404 errors on clean URLs like `/blog` or `/about` because `blog` is a physical directory in the repository.

---

## 🛠️ Project Stack & Architecture

- **Backend**: Native PHP (Modular procedural architecture, PDO prepared statements)
- **Database**: MySQL (`u219698334_RTchocos` on Hostinger / Local MySQL)
- **Frontend**: Vanilla HTML5, Modular CSS (`css/` core + `css/pages/` page-scoped sheets), Vanilla JavaScript (`js/core.js`, `js/components.js`, `js/ai-assistant.js`)
- **Web Server Routing**:
  - Apache / Hostinger: `.htaccess` (mod_rewrite)
  - Local PHP Dev Server: `router.php`
- **CI/CD Deployment**: GitHub Actions (`.github/workflows/deploy-beta.yml` -> SFTP sync to Hostinger)

---

## 📁 Key Directory Structure

```
RTchocosReal/
├── .agents/                  # AI Agent workspace instructions & guidelines
│   └── AGENTS.md
├── admin/                    # Admin Panel (CMS pages + includes/ + assets/)
├── api/                      # Backend JSON APIs, AI & Media Proxies
│   ├── ai/                   # chat.php, class-fact.php, insight.php, spotlight.php
│   ├── media/                # blog-image.php, product-image.php
│   ├── blogs.php
│   ├── cart.php
│   ├── comments.php
│   ├── contact.php
│   └── subscribe.php
├── scripts/                  # CLI tools organized by purpose
│   ├── setup/                # db_setup.php, setup_*.php
│   ├── migrations/           # add_performance_indexes.php, fix_order_items_fk.php
│   ├── maintenance/          # create_symlink.php, backup & export scripts
│   └── tests/                # test_blog.php automated suite
├── docs/                     # Documentation Center
│   ├── ARCHITECTURE.md
│   ├── DATABASE_SCHEMA.md
│   ├── PROJECT_OVERVIEW.md
│   ├── README_SHOP_FAQ.md
│   └── blog_upload_guide.md
├── assets/                   # Static images, videos, media
├── content/blog_posts/       # Markdown blog post fallback sources
├── css/                      # Core global stylesheets (variables, base, header-footer, components, ai-assistant, pages, mobile) + css/pages/ (page-scoped CSS)
├── js/                       # Core scripts (core, components, ai-assistant, gtm-datalayer) + js/pages/ (page scripts)
├── data/cache/               # Runtime JSON cache & rate-limit files
├── includes/                 # Layered shared PHP modules
│   ├── core/                 # db.php, env_loader.php, mailer.php, csrf.php, markdown.php, lab-markdown.php, ai-client.php
│   ├── security/             # beta_lock.php, form_shield.php, maintenance_check.php, lab_gatekeeper.php
│   ├── storage/              # blog-cache.php, media-storage.php, blog-uploads.php, product-uploads.php
│   ├── data/                 # blog-data.php, catalog-fallback.php, workshops_data.php, ingredient-library.php
│   ├── components/           # ai_drawer.php, workshop_booking_modal.php, workshop_notify_modal.php, faq-block.php, comments.php, ingredient_spotlight.php
│   └── templates/            # header.php, footer.php, lab-article-layout.php, beta-lock-screen.php
├── blog.php                  # Main blog list page
├── blog-article.php          # Full blog article renderer
├── index.php                 # Homepage
├── router.php                # Dev server URL router
├── start.bat                 # One-click dev server launcher script
└── style.css                 # Legacy CSS import hub (kept in sync with core CSS modules)
```

---

## 📚 Documentation & Reference Files

- [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md) — Full technical architecture, routing specs, database schemas, and AI reading guide.
- [docs/DATABASE_SCHEMA.md](docs/DATABASE_SCHEMA.md) — Complete MySQL schema reference.
- [docs/PROJECT_OVERVIEW.md](docs/PROJECT_OVERVIEW.md) — Quick architecture & feature overview.
- [docs/README_SHOP_FAQ.md](docs/README_SHOP_FAQ.md) — Guide for managing products & FAQs via SQL.
- [docs/blog_upload_guide.md](docs/blog_upload_guide.md) — Author blog upload & markdown formatting guide.
- [llms.txt](llms.txt) — LLM/AI high-level web overview.
- [.agents/AGENTS.md](.agents/AGENTS.md) — Coding rules and conventions for AI assistants.

---

## 🌿 Git Branch Strategy

- **`main`**: Production codebase (Live on `https://www.rtchocos.com/`).
- **`beta`**: Staging/testing branch (Auto-deployed to `https://beta.rtchocos.com` via GitHub Actions).
