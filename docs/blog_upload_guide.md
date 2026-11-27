# RT Chocos — Author & Editor Blog Publishing Guide

This guide explains how to write, format, upload images, and publish new articles on the RT Chocos blog platform systematically using the custom Admin Block Editor.

---

## 1. Accessing & Using the Admin Block Editor

1. Navigate to `/admin/login.php` and sign in with your admin credentials.
2. In the admin navigation, click **Blogs** -> **New Article** (or edit an existing post).

The RT Chocos Admin Panel features a distraction-free split layout designed for systematic content creation:

1. **Top Actions Bar**:
   * **Back to List**: Safely return to the dashboard.
   * **Autosave Indicator**: Shows green when your drafts are safely saved to browser storage.
   * **Undo/Redo (Ctrl+Z / Ctrl+Y)**: Roll back text or block additions instantly.
   * **Immersive Preview**: Opens a 1:1 view matching exactly how the article will render on the public website.
   * **Drawer Toggle (Gear Icon)**: Collapses or expands the right-side Metadata Drawer to maximize writing space.

2. **Main Block Canvas (Left)**:
   * The writing area is a modular block editor. You can insert paragraph, heading, list, or image blocks directly.
   * **Inline Image Uploader**: Drag and drop images directly into image blocks inside the canvas. The system automatically performs an AJAX upload, saves the file to `/assets/blogs/inline-[timestamp].png` (max size 5MB), and registers it in the media library.

3. **Metadata Side-Drawer (Right)**:
   * Contains SEO fields, classification categories, scheduler, tags, and cover images.

---

## 2. Graphic Specifications & Image Management

| Image Type | Recommended Resolution | Aspect Ratio | Maximum File Size | Recommended Format | Purpose |
| :--- | :--- | :--- | :--- | :--- | :--- |
| **Header / Hero Image** | `1200 x 675 pixels` | **16:9** | `250 KB` | WebP or JPEG | Appears at the top of the detail article page |
| **Card Thumbnail** | `600 x 338 pixels` | **16:9** | `100 KB` | WebP or JPEG | Appears on the main grid listing page |
| **Inline Content Images** | `800 x auto pixels` | *Variable* | `150 KB` | WebP or JPEG | Inline illustrations within the article |

### Key Image Considerations
* **Strict Aspect Ratio**: Crop header and thumbnail images to **16:9** before uploading. The grid listing page uses `object-fit: fill` for size consistency.
* **Banner Typography Safety**: Keep text on header banners centered with at least a 10% side safety margin so it remains visible on mobile viewports.
* **Compression**: Run graphics through TinyPNG or squoosh.app before uploading.
* **Persistent Upload Storage**: Uploaded images are stored persistently in `/uploads_blogs/` outside `public_html` on Hostinger and dual-written to `assets/blogs/`. Missing local files fall back cleanly via the blog image proxy.

---

## 3. SEO & Metadata Optimization

Fill out the Settings Drawer fields as follows:

1. **Title**: Under **60 characters**, with primary target keywords near the start.
2. **URL Slug**: Clean lowercase handle with numbers and hyphens (`-`), e.g., `tempering-chocolate-guide`.
3. **Excerpt**: **120-160 characters** used as the card summary and HTML `meta description`.
4. **Google Search Listing Preview**: Check the live preview card at the bottom of the drawer.
5. **YouTube URL**: Optional video link (`https://youtube.com/watch?v=...`) that displays a video badge on grid cards.
6. **Body CSS Class**: Optional custom class (e.g., `cocoa-article`) for article-specific styles.

---

## 4. Categorization & Tags

* **Category Selection**: Choose one of `Science`, `Beginner Guide`, `Recipe`, `Artisan`, `Business Tips`, or `Industry Insights`.
* **Tag Manager**: Check existing tags or add new comma-separated tags (e.g., `ganache, tempering, dark-chocolate`).

---

## 5. Content Formatting (Markdown Cheatsheet)

The custom Markdown parser dynamically compiles your content and builds a Table of Contents (TOC) sidebar automatically.

### Headings
Do not use `#` (H1) in the body; it is reserved for the article title.
```markdown
## Section Title (H2 - main entry in TOC sidebar)
### Subsection (H3 - nested entry in TOC sidebar)
```

### Layout Modules

#### YouTube Video Embeds
```text
{{youtube:VIDEO_ID}}
```
*Example: `{{youtube:dQw4w9WgXcQ}}`*

#### Tables
```markdown
| Parameter | Dark Chocolate | Milk Chocolate | White Chocolate |
| :--- | :--- | :--- | :--- |
| **Cocoa %** | 70% - 85% | 35% - 45% | 0% (Butter only) |
| **Tempering Temp** | 31°C - 32°C | 29°C - 30°C | 28°C - 29°C |
```

#### Inline Image Alignment Modifiers
```markdown
![Left Floating Wrap](path/to/image.jpg){align=left}
![Centered Main Graphic](path/to/image.jpg){align=center}
![Right Floating Wrap](path/to/image.jpg){align=right}
```

#### Code Blocks
```text
Phase 1: Melt completely at 45°C - 50°C
Phase 2: Cool to seed crystal formation at 27°C
Phase 3: Reheat to working temperature at 31°C - 32°C
```

---

## 6. Systematic Publishing Steps

1. **Access Editor**: Log in to `/admin/` and click **New Article** (or edit an existing post).
2. **Setup Settings**: Click the gear icon to open the Settings Drawer. Enter Title, Excerpt, and Category.
3. **Upload Media**: Drop compressed **16:9 header** and **16:9 thumbnail** images into the settings dropzones.
4. **Draft Content**: Write your article in the Block Canvas with `##` H2 section headings.
5. **Map Tags**: Select existing tags or add comma-separated new tags.
6. **Schedule / Publish**: Leave the schedule date empty for immediate publish, or set a future timestamp; toggle **Publish Post** ON and save.
7. **Verify**: Open **Immersive Preview** and confirm the clean URL appears in `/sitemap.xml`.
