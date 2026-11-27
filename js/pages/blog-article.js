/* js/pages/blog-article.js - Blog article comments, TOC scroll-spy & lightbox */
function publishThisArticleNow(blogId) {
    if (!confirm('Make this article visible to the public now?')) return;
    const form = new FormData();
    form.append('action', 'toggle_publish');
    form.append('blog_id', blogId);
    form.append('is_published', '1');
    form.append('csrf_token', window.BLOG_ADMIN_CSRF || '');
    fetch('../admin/blog-editor.php', { method: 'POST', body: form })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Article is now published and visible to the public!');
                location.reload();
            } else {
                alert('Failed to publish: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(err => alert('Network error: ' + err.message));
}

// Initialize comments for this article page.
(function() {
  var articleKey = window.BLOG_ARTICLE_KEY || '';
  if (articleKey) {
    currentBlogArticleId = articleKey;
    renderBlogComments();
  }
})();

// Scroll Progress, TOC scanner, and Lightbox listeners
document.addEventListener('DOMContentLoaded', function() {
    const content = document.getElementById('blog-article-content');
    const tocList = document.getElementById('tocList');
    const tocSidebar = document.getElementById('tocSidebar');
    const progressBar = document.getElementById('readingProgressBar');
    
    if (!content) return;

    // 1. DYNAMIC TABLE OF CONTENTS SCROLL SPY
    const headings = content.querySelectorAll('h2, h3');
    if (headings.length > 0 && tocList && tocSidebar) {
        // Scroll spy trigger
        window.addEventListener('scroll', () => {
            const scrollPos = window.scrollY + 120;
            let activeId = '';
            
            headings.forEach(heading => {
                if (heading.offsetTop <= scrollPos) {
                    activeId = heading.id;
                }
            });
            
            const tocItems = tocList.querySelectorAll('.toc-item');
            tocItems.forEach(item => {
                const link = item.querySelector('a');
                if (link && link.getAttribute('href') === '#' + activeId) {
                    item.classList.add('active');
                } else {
                    item.classList.remove('active');
                }
            });
        });
    }

    // 2. SCROLL PROGRESS INDICATOR
    window.addEventListener('scroll', () => {
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        if (docHeight > 0 && progressBar) {
            const progress = (window.scrollY / docHeight) * 100;
            progressBar.style.width = progress + '%';
        }
    });

    // 3. IMAGE LIGHTBOX INITIALIZER
    const articleImages = content.querySelectorAll('img');
    const lightbox = document.getElementById('lightboxModal');
    const lightboxImg = document.getElementById('lightboxImg');
    
    articleImages.forEach(img => {
        img.style.cursor = 'zoom-in';
        img.addEventListener('click', (e) => {
            e.stopPropagation();
            lightboxImg.src = img.src;
            lightbox.classList.add('show');
        });
    });
});

function closeLightbox() {
    const lightbox = document.getElementById('lightboxModal');
    if (lightbox) {
        lightbox.classList.remove('show');
    }
}

// Copy URL link helper
function copyArticleLink() {
    navigator.clipboard.writeText(window.location.href)
        .then(() => alert('Article link copied to clipboard!'))
        .catch(() => alert('Failed to copy link.'));
}
