/* admin/assets/js/innovation-lab.js - Admin Innovation Lab tabs, rich editors & modals */
// Global Registry of all Rich Text Editors
window.LAB_RICH_EDITORS = {};

/**
 * Creates an enhanced native WYSIWYG editor with bullet formatting, templates, and color swatches
 */
function createRichEditor(mountId, textareaName, textareaId, options = {}) {
    const mountEl = document.getElementById(mountId);
    if (!mountEl) return null;

    const isFull = options.isFull !== false;
    const minHeight = options.minHeight || (isFull ? '180px' : '75px');
    const placeholder = options.placeholder || 'Enter text... Use • Bullet List for clean points.';

    const wrapper = document.createElement('div');
    wrapper.className = 'lab-rich-wrapper';

    // Build Toolbar
    let toolbarHtml = '<div class="lab-rich-toolbar">';

    if (isFull) {
        toolbarHtml += `
            <select class="lab-rich-select" data-role="formatBlock" title="Heading & Style">
                <option value="p">Normal Text</option>
                <option value="h3">Heading 3 (Section)</option>
                <option value="h4">Heading 4 (Subhead)</option>
                <option value="blockquote">Quote / Callout</option>
            </select>
            <div class="lab-rich-sep"></div>
        `;
    }

    toolbarHtml += `
        <button type="button" class="lab-rich-btn btn-bullet-highlight" data-cmd="insertUnorderedList" title="• Bullet Points List">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><circle cx="3.5" cy="6" r="1.5" fill="currentColor"></circle><circle cx="3.5" cy="12" r="1.5" fill="currentColor"></circle><circle cx="3.5" cy="18" r="1.5" fill="currentColor"></circle></svg>
            <span>• Bullet List</span>
        </button>
        <button type="button" class="lab-rich-btn" data-cmd="insertOrderedList" title="1. Numbered List">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><line x1="10" y1="6" x2="21" y2="6"></line><line x1="10" y1="12" x2="21" y2="12"></line><line x1="10" y1="18" x2="21" y2="18"></line><path d="M4 6h1v4M4 10h2"></path></svg>
            <span>1. Numbers</span>
        </button>
        <button type="button" class="lab-rich-btn btn-template-highlight" data-role="insertBulletsTemplate" title="Insert 3-Bullet Points Template">
            <span>+ 3 Bullets</span>
        </button>
        <div class="lab-rich-sep"></div>

        <button type="button" class="lab-rich-btn" data-cmd="bold" title="Bold (Ctrl+B)"><b>B</b></button>
        <button type="button" class="lab-rich-btn" data-cmd="italic" title="Italic (Ctrl+I)"><i>I</i></button>
        <button type="button" class="lab-rich-btn" data-cmd="underline" title="Underline (Ctrl+U)"><u>U</u></button>
    `;

    if (isFull) {
        toolbarHtml += `
            <button type="button" class="lab-rich-btn" data-cmd="strikeThrough" title="Strikethrough"><s>S</s></button>
            <div class="lab-rich-sep"></div>
            <button type="button" class="lab-rich-btn" data-color="#C7A66A" title="Gold Accent" style="color:#C7A66A; font-weight:800;">Gold</button>
            <button type="button" class="lab-rich-btn" data-color="#166534" title="Forest Green Accent" style="color:#166534; font-weight:800;">Green</button>
            <button type="button" class="lab-rich-btn" data-color="#9A6A38" title="Bronze Accent" style="color:#9A6A38; font-weight:800;">Bronze</button>
            <div class="lab-rich-sep"></div>
            <button type="button" class="lab-rich-btn" data-role="link" title="Insert Hyperlink">🔗 Link</button>
        `;
    }

    toolbarHtml += `
        <button type="button" class="lab-rich-btn" data-cmd="removeFormat" title="Clear Formatting">Tx</button>
        
        <button type="button" class="lab-rich-mode-btn" data-role="toggleMode" title="Switch between Visual WYSIWYG and HTML Source Code">
            👁️ Visual
        </button>
    </div>
    `;

    wrapper.innerHTML = toolbarHtml;

    // Body: Visual ContentEditable Div
    const visualBody = document.createElement('div');
    visualBody.className = 'lab-rich-body';
    visualBody.contentEditable = 'true';
    visualBody.spellcheck = true;
    visualBody.style.minHeight = minHeight;
    visualBody.setAttribute('placeholder', placeholder);

    // Backing Textarea (sent with POST form)
    const sourceTextarea = document.createElement('textarea');
    sourceTextarea.className = 'lab-rich-textarea-source';
    sourceTextarea.name = textareaName;
    sourceTextarea.id = textareaId;
    sourceTextarea.style.minHeight = minHeight;

    wrapper.appendChild(visualBody);
    wrapper.appendChild(sourceTextarea);
    mountEl.innerHTML = '';
    mountEl.appendChild(wrapper);

    let isCodeMode = false;
    const modeBtn = wrapper.querySelector('[data-role="toggleMode"]');

    // Toolbar Event Delegation
    wrapper.querySelector('.lab-rich-toolbar').addEventListener('click', function(e) {
        const btn = e.target.closest('button');
        if (!btn) return;

        // Mode switch
        if (btn.dataset.role === 'toggleMode') {
            e.preventDefault();
            isCodeMode = !isCodeMode;
            if (isCodeMode) {
                sourceTextarea.value = visualBody.innerHTML;
                visualBody.style.display = 'none';
                sourceTextarea.style.display = 'block';
                sourceTextarea.focus();
                btn.innerHTML = '&lt;/&gt; Code';
                btn.style.color = 'var(--gold, #C7A66A)';
            } else {
                visualBody.innerHTML = sourceTextarea.value;
                sourceTextarea.style.display = 'none';
                visualBody.style.display = 'block';
                visualBody.focus();
                btn.innerHTML = '👁️ Visual';
                btn.style.color = '';
            }
            return;
        }

        // Insert Bullets Template
        if (btn.dataset.role === 'insertBulletsTemplate') {
            e.preventDefault();
            visualBody.focus();
            const templateHtml = '<ul><li>First key observation or metric...</li><li>Second key finding or measurement...</li><li>Third actionable takeaway...</li></ul>';
            if (isCodeMode) {
                sourceTextarea.value += templateHtml;
                visualBody.innerHTML = sourceTextarea.value;
            } else {
                document.execCommand('insertHTML', false, templateHtml);
                sourceTextarea.value = visualBody.innerHTML;
            }
            updateLiveExpPreview();
            return;
        }

        if (isCodeMode) {
            alert('Switch to Visual mode to use toolbar formatting buttons, or edit HTML tags directly in code view.');
            return;
        }

        visualBody.focus();

        // Commands
        if (btn.dataset.cmd) {
            e.preventDefault();
            document.execCommand(btn.dataset.cmd, false, null);
            sourceTextarea.value = visualBody.innerHTML;
            updateLiveExpPreview();
            return;
        }

        // Color swatches
        if (btn.dataset.color) {
            e.preventDefault();
            document.execCommand('foreColor', false, btn.dataset.color);
            sourceTextarea.value = visualBody.innerHTML;
            updateLiveExpPreview();
            return;
        }

        // Link
        if (btn.dataset.role === 'link') {
            e.preventDefault();
            const url = prompt('Enter destination link URL (e.g. #currently-in-lab or https://):', 'https://');
            if (url) {
                document.execCommand('createLink', false, url);
                sourceTextarea.value = visualBody.innerHTML;
                updateLiveExpPreview();
            }
            return;
        }
    });

    // Format block dropdown
    const formatSelect = wrapper.querySelector('[data-role="formatBlock"]');
    if (formatSelect) {
        formatSelect.addEventListener('change', function() {
            if (isCodeMode) return;
            visualBody.focus();
            const tag = this.value;
            if (tag === 'p') {
                document.execCommand('formatBlock', false, '<p>');
            } else if (tag === 'h3') {
                document.execCommand('formatBlock', false, '<h3>');
            } else if (tag === 'h4') {
                document.execCommand('formatBlock', false, '<h4>');
            } else if (tag === 'blockquote') {
                document.execCommand('formatBlock', false, '<blockquote>');
            }
            sourceTextarea.value = visualBody.innerHTML;
            updateLiveExpPreview();
        });
    }

    // Input Sync
    visualBody.addEventListener('input', function() {
        sourceTextarea.value = visualBody.innerHTML;
        updateLiveExpPreview();
    });

    sourceTextarea.addEventListener('input', function() {
        visualBody.innerHTML = sourceTextarea.value;
        updateLiveExpPreview();
    });

    const editorObj = {
        textareaId,
        textareaName,
        visualBody,
        sourceTextarea,
        setHtml: function(html) {
            visualBody.innerHTML = html || '';
            sourceTextarea.value = html || '';
            if (isCodeMode) {
                isCodeMode = false;
                visualBody.style.display = 'block';
                sourceTextarea.style.display = 'none';
                if (modeBtn) {
                    modeBtn.innerHTML = '👁️ Visual';
                    modeBtn.style.color = '';
                }
            }
        },
        getHtml: function() {
            if (isCodeMode) return sourceTextarea.value;
            return visualBody.innerHTML;
        },
        sync: function() {
            if (isCodeMode) {
                visualBody.innerHTML = sourceTextarea.value;
            } else {
                sourceTextarea.value = visualBody.innerHTML;
            }
        }
    };

    window.LAB_RICH_EDITORS[textareaId] = editorObj;
    return editorObj;
}

// Helper to set editor content safely
function setRichEditorContent(editorId, html) {
    if (window.LAB_RICH_EDITORS[editorId]) {
        window.LAB_RICH_EDITORS[editorId].setHtml(html);
    } else {
        const el = document.getElementById(editorId);
        if (el) el.value = html || '';
    }
}

function getRichEditorContent(editorId) {
    if (window.LAB_RICH_EDITORS[editorId]) {
        return window.LAB_RICH_EDITORS[editorId].getHtml();
    }
    const el = document.getElementById(editorId);
    return el ? el.value : '';
}

// Initialize Editors on DOM Ready
document.addEventListener('DOMContentLoaded', function() {
    // 1. Experiment Editors (Matching Currently in the Lab Modal Cards)
    createRichEditor('mount_exp_hypothesis', 'hypothesis', 'exp_hypothesis', { isFull: false, minHeight: '68px', placeholder: 'What question are we trying to answer with this test batch?' });
    createRichEditor('mount_exp_findings', 'findings', 'exp_findings', { isFull: false, minHeight: '68px', placeholder: 'What happened when we made and tasted the chocolate?' });
    createRichEditor('mount_exp_methodology', 'methodology', 'exp_methodology', { isFull: false, minHeight: '68px', placeholder: 'How this helps make better, more delicious chocolate for you...' });
    createRichEditor('mount_exp_next_steps', 'next_steps', 'exp_next_steps', { isFull: false, minHeight: '68px', placeholder: 'The main lesson from this test batch...' });
    createRichEditor('mount_exp_full_content', 'full_content', 'exp_full_content', { isFull: true, minHeight: '220px', placeholder: 'Full kitchen notes, recipe details, tasting notes, bullet points...' });

    // 2. Failed Batch Editors (Matching From a Failed Batch to a New Idea Cards)
    createRichEditor('mount_failed_hypothesis', 'hypothesis', 'failed_hypothesis', { isFull: false, minHeight: '60px', placeholder: 'What we wanted to achieve with flavor and texture...' });
    createRichEditor('mount_failed_what_happened', 'what_happened', 'failed_what_happened', { isFull: false, minHeight: '60px', placeholder: 'What happened unexpectedly (flavor lost, chocolate seized, bloom)...' });
    createRichEditor('mount_failed_why', 'why_it_happened', 'failed_why', { isFull: false, minHeight: '60px', placeholder: 'The simple science of why it happened (moisture in fat matrix, sugar crystallization)...' });
    createRichEditor('mount_failed_what_next', 'what_next', 'failed_what_next', { isFull: false, minHeight: '60px', placeholder: 'The lesson and how we fixed the recipe for our next batch...' });
    createRichEditor('mount_failed_full_story', 'full_story', 'failed_full_story', { isFull: true, minHeight: '200px', placeholder: 'The full story and kitchen notes behind this test batch...' });

    // 3. Ingredient Category Editors (Matching Ingredient Innovation Cards)
    createRichEditor('mount_ing_desc', 'description', 'ing_desc', { isFull: false, minHeight: '65px', placeholder: 'What makes this ingredient special and unique...' });
    createRichEditor('mount_ing_applications', 'applications', 'ing_applications', { isFull: false, minHeight: '65px', placeholder: 'Where and how we use it in bars, ganaches, and spreads...' });
    createRichEditor('mount_ing_science_behavior', 'science_behavior', 'ing_science_behavior', { isFull: false, minHeight: '65px', placeholder: 'What challenges arise when blending with melted chocolate...' });
    createRichEditor('mount_ing_lab_notes', 'lab_notes', 'ing_lab_notes', { isFull: false, minHeight: '65px', placeholder: 'The single most important tip for working with this ingredient...' });

    // Pre-submit sync
    ['expForm', 'failedForm', 'ingForm'].forEach(formId => {
        const form = document.getElementById(formId);
        if (form) {
            form.addEventListener('submit', function() {
                Object.values(window.LAB_RICH_EDITORS).forEach(ed => {
                    if (ed && ed.sync) ed.sync();
                });
            });
        }
    });

    // Keyboard Shortcuts: Ctrl+S saves active form, Esc closes modal
    window.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && (e.key === 's' || e.key === 'S')) {
            const openModal = document.querySelector('.lab-modal-backdrop.open');
            if (openModal) {
                e.preventDefault();
                const form = openModal.querySelector('form');
                if (form) {
                    Object.values(window.LAB_RICH_EDITORS).forEach(ed => {
                        if (ed && ed.sync) ed.sync();
                    });
                    form.submit();
                }
            }
        }
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.lab-modal-backdrop.open');
            if (openModal) closeModal(openModal.id);
        }
    });

    // Auto-slugify listeners from titles
    const expTitle = document.getElementById('exp_title');
    if (expTitle) {
        expTitle.addEventListener('input', function() {
            if (!isExpEdit || !document.getElementById('exp_slug').value) {
                const clean = autoSlugify(expTitle.value);
                document.getElementById('exp_slug').value = clean;
                syncExpSlugPreview(clean);
            }
        });
    }

    const failedTitle = document.getElementById('failed_title');
    if (failedTitle) {
        failedTitle.addEventListener('input', function() {
            if (!isFailedEdit || !document.getElementById('failed_slug').value) {
                const clean = autoSlugify(failedTitle.value);
                document.getElementById('failed_slug').value = clean;
                syncFailedSlugPreview(clean);
            }
        });
    }

    const ingTitle = document.getElementById('ing_title');
    if (ingTitle) {
        ingTitle.addEventListener('input', function() {
            if (!isIngEdit || !document.getElementById('ing_slug').value) {
                const clean = autoSlugify(ingTitle.value);
                document.getElementById('ing_slug').value = clean;
                syncIngSlugPreview(clean);
            }
        });
    }
});

let isExpEdit = false;
let isFailedEdit = false;
let isIngEdit = false;

function autoSlugify(str) {
    return (str || '')
        .toLowerCase()
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/\s+/g, '-');
}

function syncExpSlugPreview(val) {
    const text = document.getElementById('exp_slug_text');
    if (text) text.innerText = val || 'slug-preview';
    const link = document.getElementById('exp_live_preview_link');
    if (link) {
        if (val) {
            link.href = '../experiment/' + encodeURIComponent(val);
            link.style.display = 'inline-block';
        } else {
            link.style.display = 'none';
        }
    }
}

function syncFailedSlugPreview(val) {
    const text = document.getElementById('failed_slug_text');
    if (text) text.innerText = val || 'slug-preview';
    const link = document.getElementById('failed_live_preview_link');
    if (link) {
        if (val) {
            link.href = '../failed-batch/' + encodeURIComponent(val);
            link.style.display = 'inline-block';
        } else {
            link.style.display = 'none';
        }
    }
}

function syncIngSlugPreview(val) {
    const text = document.getElementById('ing_slug_text');
    if (text) text.innerText = val || 'slug-preview';
    const link = document.getElementById('ing_live_preview_link');
    if (link) {
        if (val) {
            link.href = '../ingredient/' + encodeURIComponent(val);
            link.style.display = 'inline-block';
        } else {
            link.style.display = 'none';
        }
    }
}

/* =========================================================================
   STEPPER NAVIGATION CONTROLLERS
   ========================================================================= */
let currentExpStep = 0;
function switchExpStep(stepIndex) {
    currentExpStep = stepIndex;
    for (let i = 0; i <= 4; i++) {
        const panel = document.getElementById('exp_step_' + i);
        if (panel) panel.classList.toggle('active', i === stepIndex);
        const tab = document.querySelector('#experimentModal .lab-step-tab[data-step="' + i + '"]');
        if (tab) tab.classList.toggle('active', i === stepIndex);
    }
    const prevBtn = document.getElementById('exp_prev_btn');
    const nextBtn = document.getElementById('exp_next_btn');
    if (prevBtn) prevBtn.style.display = stepIndex > 0 ? 'inline-flex' : 'none';
    if (nextBtn) nextBtn.style.display = stepIndex < 4 ? 'inline-flex' : 'none';
    if (stepIndex === 4) updateLiveExpPreview();
}

function stepExp(delta) {
    const target = Math.max(0, Math.min(4, currentExpStep + delta));
    switchExpStep(target);
}

let currentFailedStep = 0;
function switchFailedStep(stepIndex) {
    currentFailedStep = stepIndex;
    for (let i = 0; i <= 2; i++) {
        const panel = document.getElementById('failed_step_' + i);
        if (panel) panel.classList.toggle('active', i === stepIndex);
        const tab = document.querySelector('#failedModal .lab-step-tab[data-step="' + i + '"]');
        if (tab) tab.classList.toggle('active', i === stepIndex);
    }
    const prevBtn = document.getElementById('failed_prev_btn');
    const nextBtn = document.getElementById('failed_next_btn');
    if (prevBtn) prevBtn.style.display = stepIndex > 0 ? 'inline-flex' : 'none';
    if (nextBtn) nextBtn.style.display = stepIndex < 2 ? 'inline-flex' : 'none';
}

function stepFailed(delta) {
    const target = Math.max(0, Math.min(2, currentFailedStep + delta));
    switchFailedStep(target);
}

let currentIngStep = 0;
function switchIngStep(stepIndex) {
    currentIngStep = stepIndex;
    for (let i = 0; i <= 1; i++) {
        const panel = document.getElementById('ing_step_' + i);
        if (panel) panel.classList.toggle('active', i === stepIndex);
        const tab = document.querySelector('#ingredientModal .lab-step-tab[data-step="' + i + '"]');
        if (tab) tab.classList.toggle('active', i === stepIndex);
    }
    const prevBtn = document.getElementById('ing_prev_btn');
    const nextBtn = document.getElementById('ing_next_btn');
    if (prevBtn) prevBtn.style.display = stepIndex > 0 ? 'inline-flex' : 'none';
    if (nextBtn) nextBtn.style.display = stepIndex < 1 ? 'inline-flex' : 'none';
}

function stepIng(delta) {
    const target = Math.max(0, Math.min(1, currentIngStep + delta));
    switchIngStep(target);
}

/* =========================================================================
   LIVE PREVIEWS & PRESET CHIPS
   ========================================================================= */
function updateLiveExpPreview() {
    const title = document.getElementById('exp_title')?.value || 'Experiment Title';
    const desc = document.getElementById('exp_desc')?.value || 'Inquiry question here...';
    const tags = document.getElementById('exp_tags')?.value || 'TAGS';
    const badge = document.getElementById('exp_status_badge')?.value || 'IN PROGRESS';
    const imgPath = document.getElementById('exp_img_text')?.value || 'assets/images/placeholder.jpg';

    const simTitle = document.getElementById('sim_card_title');
    const simDesc = document.getElementById('sim_card_desc');
    const simTags = document.getElementById('sim_card_tags');
    const simBadge = document.getElementById('sim_card_badge');
    const simImg = document.getElementById('sim_card_img');

    if (simTitle) simTitle.innerText = title;
    if (simDesc) simDesc.innerText = desc;
    if (simTags) simTags.innerText = tags;
    if (simBadge) simBadge.innerText = '● ' + badge;
    if (simImg) simImg.src = imgPath.startsWith('http') ? imgPath : ('../' + imgPath);

    // Quad text
    const q1 = document.getElementById('sim_quad_1');
    const q2 = document.getElementById('sim_quad_2');
    const q3 = document.getElementById('sim_quad_3');
    const q4 = document.getElementById('sim_quad_4');

    if (q1) q1.innerHTML = getRichEditorContent('exp_hypothesis') || '<em>Not set</em>';
    if (q2) q2.innerHTML = getRichEditorContent('exp_findings') || '<em>Not set</em>';
    if (q3) q3.innerHTML = getRichEditorContent('exp_methodology') || '<em>Not set</em>';
    if (q4) q4.innerHTML = getRichEditorContent('exp_next_steps') || '<em>Not set</em>';
}

function updateImgPreview(src, thumbId) {
    const thumb = document.getElementById(thumbId);
    if (!thumb) return;
    if (!src) {
        thumb.src = '../assets/images/placeholder.jpg';
        return;
    }
    thumb.src = src.startsWith('http') ? src : ('../' + src);
}

function setImgPreset(textInputId, thumbId, path) {
    const input = document.getElementById(textInputId);
    if (input) input.value = path;
    updateImgPreview(path, thumbId);
    updateLiveExpPreview();
}

function handleFilePreview(inputEl, thumbId, textInputId) {
    if (inputEl.files && inputEl.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const thumb = document.getElementById(thumbId);
            if (thumb) thumb.src = e.target.result;
            const textInput = document.getElementById(textInputId);
            if (textInput) textInput.dataset.pendingFile = inputEl.files[0].name;
            updateLiveExpPreview();
        };
        reader.readAsDataURL(inputEl.files[0]);
    }
}

function setTelemetryPreset(fieldId, val) {
    const el = document.getElementById(fieldId);
    if (el) {
        el.value = val;
        el.style.borderColor = 'var(--gold, #C7A66A)';
        setTimeout(() => el.style.borderColor = '', 600);
    }
}

/* =========================================================================
   TABLE INSTANT FILTERING (OPERATE MODE)
   ========================================================================= */
function filterExperimentsTable() {
    const normalizeCat = (v) => String(v || '').toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
    const query = (document.getElementById('expSearchInput')?.value || '').toLowerCase().trim();
    const cat = normalizeCat(document.getElementById('expCategoryFilter')?.value || '');
    const rows = document.querySelectorAll('#experimentsTable tbody .exp-row');
    let visible = 0;

    rows.forEach(r => {
        const title = r.dataset.title || '';
        const desc = r.dataset.desc || '';
        const tags = r.dataset.tags || '';
        const rCat = normalizeCat(r.dataset.cat || '');

        const matchesQuery = !query || title.includes(query) || desc.includes(query) || tags.includes(query);
        const matchesCat = !cat || rCat === cat;

        if (matchesQuery && matchesCat) {
            r.style.display = '';
            visible++;
        } else {
            r.style.display = 'none';
        }
    });

    const badge = document.getElementById('expCountBadge');
    if (badge) badge.innerText = `Showing ${visible} of ${rows.length}`;
}

function filterFailedBatchesTable() {
    const query = (document.getElementById('failedSearchInput')?.value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('#failedBatchesTable tbody .failed-row');
    let visible = 0;

    rows.forEach(r => {
        const title = r.dataset.title || '';
        const hypo = r.dataset.hypo || '';
        if (!query || title.includes(query) || hypo.includes(query)) {
            r.style.display = '';
            visible++;
        } else {
            r.style.display = 'none';
        }
    });

    const badge = document.getElementById('failedCountBadge');
    if (badge) badge.innerText = `Showing ${visible} of ${rows.length}`;
}

/* =========================================================================
   MODAL OPEN / CLOSE & CLONING
   ========================================================================= */
function openModal(id) {
    const m = document.getElementById(id);
    if (!m) return;
    m.style.display = 'flex';
    requestAnimationFrame(() => m.classList.add('open'));
}

function closeModal(id) {
    const m = document.getElementById(id);
    if (!m) return;
    m.classList.remove('open');
    setTimeout(() => { m.style.display = 'none'; }, 220);
}

function handleBackdropClick(e, id) {
    if (e.target.id === id) closeModal(id);
}

function openNewExperimentModal() {
    isExpEdit = false;
    document.getElementById('expModalTitle').innerText = 'New Experiment — Currently in the Lab';
    document.getElementById('exp_id').value = '0';
    document.getElementById('exp_title').value = '';
    document.getElementById('exp_slug').value = '';
    syncExpSlugPreview('');
    document.getElementById('exp_category').value = 'formulation-lab';
    document.getElementById('exp_status_badge').value = 'IN PROGRESS';
    document.getElementById('exp_status_color').value = 'green';
    document.getElementById('exp_desc').value = '';
    document.getElementById('exp_tags').value = 'FAT SYSTEMS | FORMULATION';
    document.getElementById('exp_sort_order').value = '0';
    document.getElementById('exp_existing_image').value = 'assets/images/placeholder.jpg';
    document.getElementById('exp_img_text').value = '';
    updateImgPreview('assets/images/placeholder.jpg', 'exp_preview_thumb');

    // Clear telemetry
    ['origin', 'polymorph', 'particle_size', 'conching', 'water_activity', 'batch_ref'].forEach(f => {
        const el = document.getElementById('exp_' + f);
        if (el) el.value = '';
    });

    // Clear rich text
    setRichEditorContent('exp_hypothesis', '');
    setRichEditorContent('exp_findings', '');
    setRichEditorContent('exp_methodology', '');
    setRichEditorContent('exp_next_steps', '');
    setRichEditorContent('exp_full_content', '');

    document.getElementById('exp_active').checked = true;
    switchExpStep(0);
    openModal('experimentModal');
}

function editExperiment(exp) {
    isExpEdit = true;
    document.getElementById('expModalTitle').innerText = 'Edit Lab Experiment: ' + (exp.title || '');
    document.getElementById('exp_id').value = exp.id;
    document.getElementById('exp_title').value = exp.title || '';
    document.getElementById('exp_slug').value = exp.slug || '';
    syncExpSlugPreview(exp.slug || '');
    document.getElementById('exp_category').value = exp.category || 'formulation-lab';
    document.getElementById('exp_status_badge').value = exp.status_badge || 'IN PROGRESS';
    document.getElementById('exp_status_color').value = exp.status_color || 'green';
    document.getElementById('exp_desc').value = exp.description || '';
    document.getElementById('exp_tags').value = exp.tags || '';
    document.getElementById('exp_sort_order').value = exp.sort_order || '0';
    document.getElementById('exp_existing_image').value = exp.image_path || '';
    document.getElementById('exp_img_text').value = exp.image_path || '';
    updateImgPreview(exp.image_path || '', 'exp_preview_thumb');

    // Telemetry fields
    document.getElementById('exp_origin').value = exp.origin || '';
    document.getElementById('exp_polymorph').value = exp.polymorph || '';
    document.getElementById('exp_particle_size').value = exp.particle_size || '';
    document.getElementById('exp_conching').value = exp.conching || '';
    document.getElementById('exp_water_activity').value = exp.water_activity || '';
    document.getElementById('exp_batch_ref').value = exp.batch_ref || '';

    // Populate rich text
    setRichEditorContent('exp_hypothesis', exp.hypothesis || '');
    setRichEditorContent('exp_findings', exp.findings || '');
    setRichEditorContent('exp_methodology', exp.methodology || '');
    setRichEditorContent('exp_next_steps', exp.next_steps || '');
    setRichEditorContent('exp_full_content', exp.full_content || '');

    document.getElementById('exp_active').checked = Number(exp.is_active) === 1;
    switchExpStep(0);
    openModal('experimentModal');
}

function cloneExperiment(exp) {
    editExperiment(exp);
    isExpEdit = false;
    document.getElementById('expModalTitle').innerText = 'Clone Experiment: ' + (exp.title || '') + ' (Copy)';
    document.getElementById('exp_id').value = '0';
    document.getElementById('exp_title').value = (exp.title || '') + ' (Copy)';
    const copySlug = (exp.slug || 'experiment') + '-copy';
    document.getElementById('exp_slug').value = copySlug;
    syncExpSlugPreview(copySlug);
    switchExpStep(0);
    openModal('experimentModal');
}

function openNewFailedBatchModal() {
    isFailedEdit = false;
    document.getElementById('failedModalTitle').innerText = 'Log Failed Batch — From a Failed Batch to a New Idea';
    document.getElementById('failed_id').value = '0';
    document.getElementById('failed_title').value = '';
    document.getElementById('failed_slug').value = '';
    syncFailedSlugPreview('');
    document.getElementById('failed_badge').value = 'BECAUSE FAILURE IS DATA.';
    document.getElementById('failed_existing_image').value = 'assets/images/lab-failed-batch.jpg';
    document.getElementById('failed_img_text').value = '';
    updateImgPreview('assets/images/lab-failed-batch.jpg', 'failed_preview_thumb');

    setRichEditorContent('failed_hypothesis', '');
    setRichEditorContent('failed_what_happened', '');
    setRichEditorContent('failed_why', '');
    setRichEditorContent('failed_what_next', '');
    setRichEditorContent('failed_full_story', '');

    document.getElementById('failed_featured').checked = false;
    document.getElementById('failed_active').checked = true;
    switchFailedStep(0);
    openModal('failedModal');
}

function editFailedBatch(fb) {
    isFailedEdit = true;
    document.getElementById('failedModalTitle').innerText = 'Edit Failed Batch: ' + fb.title;
    document.getElementById('failed_id').value = fb.id;
    document.getElementById('failed_title').value = fb.title || '';
    document.getElementById('failed_slug').value = fb.slug || '';
    syncFailedSlugPreview(fb.slug || '');
    document.getElementById('failed_badge').value = fb.badge_label || 'BECAUSE FAILURE IS DATA.';
    document.getElementById('failed_existing_image').value = fb.image_path || '';
    document.getElementById('failed_img_text').value = fb.image_path || '';
    updateImgPreview(fb.image_path || '', 'failed_preview_thumb');

    setRichEditorContent('failed_hypothesis', fb.hypothesis || '');
    setRichEditorContent('failed_what_happened', fb.what_happened || '');
    setRichEditorContent('failed_why', fb.why_it_happened || '');
    setRichEditorContent('failed_what_next', fb.what_next || '');
    setRichEditorContent('failed_full_story', fb.full_story || '');

    document.getElementById('failed_featured').checked = Number(fb.is_featured) === 1;
    document.getElementById('failed_active').checked = Number(fb.is_active) === 1;
    switchFailedStep(0);
    openModal('failedModal');
}

function openNewWhatIfModal() {
    document.getElementById('whatIfModalTitle').innerText = 'Add Question — What if?';
    document.getElementById('whatif_id').value = '0';
    document.getElementById('whatif_num').value = '0' + (((window.ADMIN_LAB_COUNTS && window.ADMIN_LAB_COUNTS.whatIf) || 0) + 1);
    document.getElementById('whatif_question').value = '';
    document.getElementById('whatif_link').value = '#currently-in-lab';
    document.getElementById('whatif_order').value = (((window.ADMIN_LAB_COUNTS && window.ADMIN_LAB_COUNTS.whatIf) || 0) + 1);
    document.getElementById('whatif_active').checked = true;
    openModal('whatIfModal');
}

function editWhatIf(q) {
    document.getElementById('whatIfModalTitle').innerText = 'Edit Question: ' + q.num_label;
    document.getElementById('whatif_id').value = q.id;
    document.getElementById('whatif_num').value = q.num_label || '';
    document.getElementById('whatif_question').value = q.question || '';
    document.getElementById('whatif_link').value = q.link_url || '';
    document.getElementById('whatif_order').value = q.sort_order || 0;
    document.getElementById('whatif_active').checked = Number(q.is_active) === 1;
    openModal('whatIfModal');
}

function openNewIngredientModal() {
    isIngEdit = false;
    document.getElementById('ingredientModalTitle').innerText = 'New Category — Ingredient Innovation';
    document.getElementById('ing_id').value = '0';
    document.getElementById('ing_title').value = '';
    document.getElementById('ing_slug').value = '';
    syncIngSlugPreview('');
    document.getElementById('ing_existing_image').value = 'assets/images/placeholder.jpg';
    document.getElementById('ing_img_text').value = '';
    document.getElementById('ing_link').value = '#currently-in-lab';
    const kvNew = document.getElementById('ing_key_varietals');
    if (kvNew) kvNew.value = '';
    document.getElementById('ing_order').value = (((window.ADMIN_LAB_COUNTS && window.ADMIN_LAB_COUNTS.ingredients) || 0) + 1);
    const activeEl = document.getElementById('ing_active');
    if (activeEl) activeEl.checked = true;
    updateImgPreview('assets/images/placeholder.jpg', 'ing_preview_thumb');

    setRichEditorContent('ing_desc', '');
    setRichEditorContent('ing_science_behavior', '');
    setRichEditorContent('ing_applications', '');
    setRichEditorContent('ing_lab_notes', '');

    switchIngStep(0);
    openModal('ingredientModal');
}

function editIngredient(ing) {
    isIngEdit = true;
    document.getElementById('ingredientModalTitle').innerText = 'Edit Ingredient: ' + ing.title;
    document.getElementById('ing_id').value = ing.id;
    document.getElementById('ing_title').value = ing.title || '';
    document.getElementById('ing_slug').value = ing.slug || '';
    syncIngSlugPreview(ing.slug || '');
    document.getElementById('ing_existing_image').value = ing.image_path || '';
    document.getElementById('ing_img_text').value = ing.image_path || '';
    document.getElementById('ing_link').value = ing.link_url || '#currently-in-lab';
    const kvEdit = document.getElementById('ing_key_varietals');
    if (kvEdit) kvEdit.value = ing.key_varietals || '';
    document.getElementById('ing_order').value = ing.sort_order || 0;
    const activeEl = document.getElementById('ing_active');
    if (activeEl) activeEl.checked = (ing.is_active === undefined || Number(ing.is_active) === 1);
    updateImgPreview(ing.image_path || '', 'ing_preview_thumb');

    setRichEditorContent('ing_desc', ing.description || '');
    setRichEditorContent('ing_science_behavior', ing.science_behavior || '');
    setRichEditorContent('ing_applications', ing.applications || '');
    setRichEditorContent('ing_lab_notes', ing.lab_notes || '');

    switchIngStep(0);
    openModal('ingredientModal');
}

function openNewPillarModal() {
    document.getElementById('pillarModalTitle').innerText = 'Add Future Pillar';
    document.getElementById('pillar_id').value = '0';
    document.getElementById('pillar_title').value = '';
    document.getElementById('pillar_desc').value = '';
    document.getElementById('pillar_link').value = '#future-ideas';
    document.getElementById('pillar_order').value = (((window.ADMIN_LAB_COUNTS && window.ADMIN_LAB_COUNTS.pillars) || 0) + 1);
    openModal('pillarModal');
}

function editPillar(pl) {
    document.getElementById('pillarModalTitle').innerText = 'Edit Pillar: ' + pl.title;
    document.getElementById('pillar_id').value = pl.id;
    document.getElementById('pillar_title').value = pl.title || '';
    document.getElementById('pillar_desc').value = pl.description || '';
    document.getElementById('pillar_link').value = pl.link_url || '#future-ideas';
    document.getElementById('pillar_order').value = pl.sort_order || 0;
    openModal('pillarModal');
}
