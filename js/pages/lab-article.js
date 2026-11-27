/* js/pages/lab-article.js - Shared scroll-spy, reading progress & lightbox for Lab articles */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const content = document.getElementById('blog-article-content');
        const tocList = document.getElementById('tocList');
        const tocSidebar = document.getElementById('tocSidebar');
        const progressBar = document.getElementById('readingProgressBar');

        if (!content) return;

        const headings = content.querySelectorAll('h2, h3');
        if (headings.length > 0 && tocList && tocSidebar) {
            window.addEventListener('scroll', function () {
                const scrollPos = window.scrollY + 140;
                let activeId = '';

                headings.forEach(function (heading) {
                    if (heading.offsetTop <= scrollPos) {
                        activeId = heading.id;
                    }
                });

                const tocItems = tocList.querySelectorAll('.toc-item');
                tocItems.forEach(function (item) {
                    const link = item.querySelector('a');
                    if (link && link.getAttribute('href') === '#' + activeId) {
                        item.classList.add('active');
                    } else {
                        item.classList.remove('active');
                    }
                });
            });
        } else if (tocSidebar) {
            tocSidebar.style.display = 'none';
        }

        if (progressBar) {
            window.addEventListener('scroll', function () {
                const totalHeight = document.documentElement.scrollHeight - window.innerHeight;
                if (totalHeight > 0) {
                    const progress = Math.min(100, Math.max(0, (window.scrollY / totalHeight) * 100));
                    progressBar.style.width = progress + '%';
                }
            });
        }
    });

    window.openLightbox = function (src) {
        const modal = document.getElementById('lightboxModal');
        const img = document.getElementById('lightboxImg');
        if (modal && img) {
            img.src = src;
            modal.classList.add('open');
        }
    };

    window.closeLightbox = function () {
        const modal = document.getElementById('lightboxModal');
        if (modal) modal.classList.remove('open');
    };

    window.copyArticleLink = function (customMsg) {
        const msg = customMsg || window.LAB_COPY_MSG || 'Link copied to clipboard!';
        navigator.clipboard.writeText(window.location.href).then(function () {
            if (typeof showToast === 'function') {
                showToast(msg);
            } else {
                alert(msg);
            }
        });
    };
})();
