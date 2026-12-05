/* admin/assets/js/lab-editor-common.js - Shared interactive behavior for Lab Word editors */
(function (global) {
    'use strict';

    global.initLabEditor = function (cfg) {
        const isEdit = Boolean(cfg.isEdit);
        const formId = cfg.formId;
        const endpoint = cfg.endpoint;
        global.wordEditorEndpoint = endpoint;
        const idField = cfg.idField;
        const csrfToken = cfg.csrfToken;
        const defaultTitle = cfg.defaultTitle || 'Title';
        const defaultSlug = cfg.defaultSlug || 'slug';
        const defaultExcerpt = cfg.defaultExcerpt || '';
        const defaultCategory = cfg.defaultCategory || '';
        const categoryInputId = cfg.categoryInputId || null;
        const defaultBadge = cfg.defaultBadge || '';
        const badgeInputId = cfg.badgeInputId || null;

        document.addEventListener('DOMContentLoaded', function () {
            if (typeof global.initWordEditor === 'function') {
                global.initWordEditor(cfg.initialContent || '');
            }

            const drawer = document.getElementById('settingsDrawer');
            const toggleBtn = document.getElementById('drawerToggle');
            const closeBtn = document.getElementById('closeDrawerBtn');
            if (toggleBtn && drawer) {
                toggleBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    drawer.classList.toggle('collapsed');
                });
            }
            if (closeBtn && drawer) {
                closeBtn.addEventListener('click', function () {
                    drawer.classList.add('collapsed');
                });
            }

            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');
            if (titleInput && slugInput && !isEdit) {
                titleInput.addEventListener('input', function () {
                    const clean = titleInput.value.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
                    slugInput.value = clean;
                    global.syncSlugPreview(clean);
                });
            }

            document.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                    e.preventDefault();
                    submitEditorForm();
                }
            });

            const form = document.getElementById(formId);
            if (form) {
                form.addEventListener('submit', function () {
                    if (global.syncWordEditorContent) {
                        global.syncWordEditorContent();
                    }
                });
            }
        });

        global.syncCanvasTitle = function (val) {
            const titleEl = document.getElementById('title');
            if (titleEl) titleEl.value = val;
            const seoTitle = document.getElementById('seoPreviewTitle');
            if (seoTitle) seoTitle.innerText = (val || defaultTitle) + ' | RT Chocos';
            if (!isEdit) {
                const clean = val.toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/\s+/g, '-');
                const slugEl = document.getElementById('slug');
                if (slugEl) slugEl.value = clean;
                global.syncSlugPreview(clean);
            }
        };

        global.syncTitleDrawer = function (val) {
            const canvasTitle = document.getElementById('canvasTitleInput');
            if (canvasTitle) canvasTitle.value = val;
            const seoTitle = document.getElementById('seoPreviewTitle');
            if (seoTitle) seoTitle.innerText = (val || defaultTitle) + ' | RT Chocos';
        };

        global.syncSlugPreview = function (slug) {
            const preview = document.getElementById('permalinkSlugPreview');
            const seoSlug = document.getElementById('seoSlugText');
            if (preview) preview.innerText = slug || defaultSlug;
            if (seoSlug) seoSlug.innerText = slug || defaultSlug;
        };

        global.syncSeoSnippet = function (val) {
            const seoExcerpt = document.getElementById('seoPreviewExcerpt');
            if (seoExcerpt) seoExcerpt.innerText = val || defaultExcerpt;
        };

        global.syncDrawerVisibility = function (checked) {
            document.getElementById('isActiveHiddenInput').value = checked ? '1' : '0';
            document.getElementById('topbarVisibilityToggle').checked = checked;
            global.updateVisibilityBadges(checked);
        };

        global.updateVisibilityBadges = function (isActive) {
            const badge = document.getElementById('topbarVisibilityBadge');
            const icon = document.getElementById('topbarVisibilityIcon');
            const label = document.getElementById('topbarVisibilityLabel');
            const hint = document.getElementById('drawerVisibilityHint');
            if (isActive) {
                badge.className = 'status-badge published';
                badge.style.background = '';
                badge.style.color = '';
                badge.style.borderColor = '';
                icon.innerText = '👁️';
                label.innerText = 'Visible (Public)';
                if (hint) hint.innerText = 'Visible to public on website';
            } else {
                badge.className = 'status-badge draft';
                badge.style.background = 'rgba(217, 119, 6, 0.15)';
                badge.style.color = '#d97706';
                badge.style.borderColor = 'rgba(217, 119, 6, 0.3)';
                icon.innerText = '🔒';
                label.innerText = 'Hidden (Draft)';
                if (hint) hint.innerText = 'Hidden from public (Draft)';
            }
        };

        function toggleActive(itemId, checked) {
            document.getElementById('drawerVisibilityToggle').checked = checked;
            document.getElementById('isActiveHiddenInput').value = checked ? '1' : '0';
            global.updateVisibilityBadges(checked);

            if (itemId > 0) {
                const fd = new FormData();
                fd.append('csrf_token', csrfToken);
                fd.append('action', 'toggle_active');
                fd.append(idField, itemId);
                fd.append('is_active', checked ? 1 : 0);
                fetch(endpoint, { method: 'POST', body: fd })
                    .then(function (r) { return r.json(); })
                    .then(function (d) { if (!d.success) alert(d.message || 'Error updating status'); })
                    .catch(function () { alert('Network error while toggling status'); });
            }
        }

        function submitEditorForm(actionType) {
            if (global.syncWordEditorContent) {
                global.syncWordEditorContent();
            } else {
                const editorDoc = document.getElementById('wordEditorDoc');
                const hiddenContent = document.getElementById('content');
                if (editorDoc && hiddenContent) {
                    hiddenContent.value = global.cleanHtmlForSave ? global.cleanHtmlForSave(editorDoc.innerHTML) : editorDoc.innerHTML;
                }
            }
            const form = document.getElementById(formId);
            if (form) {
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    const drawer = document.getElementById('settingsDrawer');
                    if (drawer) {
                        drawer.classList.remove('collapsed');
                    }
                    form.reportValidity();
                    return;
                }
                if (actionType === 'exit') {
                    let exitInput = document.getElementById('saveAndExitInput');
                    if (!exitInput) {
                        exitInput = document.createElement('input');
                        exitInput.type = 'hidden';
                        exitInput.name = 'save_and_exit';
                        exitInput.id = 'saveAndExitInput';
                        exitInput.value = '1';
                        form.appendChild(exitInput);
                    }
                }
                if (typeof global.__isEditorDirty !== 'undefined') {
                    global.__isEditorDirty = false;
                }
                form.submit();
            }
        }

        global.previewFile = function (input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0] && preview) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.style.display = 'block';
                    preview.querySelector('img').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        };

        global.openFullPreview = function () {
            const overlay = document.getElementById('fullPreviewOverlay');
            const title = (document.getElementById('canvasTitleInput') || {}).value || defaultTitle;
            const editorDoc = document.getElementById('wordEditorDoc');

            document.getElementById('previewFullTitle').innerText = title;
            const catTarget = document.getElementById('previewFullCategory');
            if (catTarget) {
                const catEl = categoryInputId ? document.getElementById(categoryInputId) : null;
                catTarget.innerText = (catEl && catEl.value) ? catEl.value : defaultCategory;
            }
            const badgeTarget = document.getElementById('previewFullBadge');
            if (badgeTarget) {
                const badgeEl = badgeInputId ? document.getElementById(badgeInputId) : null;
                badgeTarget.innerText = (badgeEl && badgeEl.value) ? badgeEl.value : defaultBadge;
            }
            document.getElementById('previewFullContent').innerHTML = editorDoc
                ? (global.cleanHtmlForSave ? global.cleanHtmlForSave(editorDoc.innerHTML) : editorDoc.innerHTML)
                : '';

            const previewImg = document.querySelector('#header-preview img');
            const headerWrap = document.getElementById('previewFullHeaderImg');
            const previewSrc = previewImg ? (previewImg.getAttribute('src') || '') : '';
            if (previewImg && previewSrc && previewImg.src !== window.location.href) {
                headerWrap.style.display = 'block';
                headerWrap.querySelector('img').src = previewImg.src;
            } else {
                headerWrap.style.display = 'none';
            }
            overlay.style.display = 'block';
        };

        global.closeFullPreview = function () {
            document.getElementById('fullPreviewOverlay').style.display = 'none';
        };

        if (cfg.toggleFnName) global[cfg.toggleFnName] = toggleActive;
        if (cfg.submitFnName) global[cfg.submitFnName] = submitEditorForm;
    };
})(window);
