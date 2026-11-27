/* js/pages/work-with-us.js - Interactive modal & hero video controls */
/**
 * Interactive Hub Nucleus Dynamic Focus on Card Hover
 */
function highlightHubNode(nodeId, tag, title, sub) {
  const nucleus = document.getElementById('orbital-nucleus');
  const tagEl = document.getElementById('nucleus-tag');
  const titleEl = document.getElementById('nucleus-title');
  const subEl = document.getElementById('nucleus-sub');
  const spoke = document.getElementById('spoke-' + nodeId);
  
  if (nucleus && tagEl && titleEl && subEl) {
    nucleus.style.borderColor = '#d4af37';
    nucleus.style.boxShadow = '0 0 0 7px rgba(212, 175, 55, 0.2), 0 0 35px rgba(212, 175, 55, 0.45)';
    nucleus.style.transform = 'translate(-50%, -50%) scale(1.08)';
    tagEl.innerText = tag;
    tagEl.style.color = '#d4af37';
    titleEl.innerHTML = title;
    subEl.innerText = sub;
    subEl.style.color = '#8b5a2b';
  }
  if (spoke) {
    spoke.style.stroke = '#d4af37';
    spoke.style.strokeWidth = '2.2';
    spoke.style.strokeDasharray = 'none';
  }
}

function resetHubNode() {
  const nucleus = document.getElementById('orbital-nucleus');
  const tagEl = document.getElementById('nucleus-tag');
  const titleEl = document.getElementById('nucleus-title');
  const subEl = document.getElementById('nucleus-sub');
  
  if (nucleus && tagEl && titleEl && subEl) {
    nucleus.style.borderColor = '';
    nucleus.style.boxShadow = '';
    nucleus.style.transform = '';
    tagEl.innerText = 'THE NUCLEUS';
    tagEl.style.color = '';
    titleEl.innerHTML = 'THE<br>QUESTION';
    subEl.innerText = 'Curiosity starts here';
    subEl.style.color = '';
  }
  for (let i = 1; i <= 5; i++) {
    const spoke = document.getElementById('spoke-' + i);
    if (spoke) {
      spoke.style.stroke = '';
      spoke.style.strokeWidth = '';
      spoke.style.strokeDasharray = '';
    }
  }
}

/**
 * Consultation Modal Management (Open, Close, Pre-select)
 */
function openConsultationModal(serviceArea) {
  const modal = document.getElementById('consultation-modal');
  if (!modal) return;

  if (serviceArea) {
    const selectElem = document.getElementById('modal-service-select');
    if (selectElem) {
      for (let i = 0; i < selectElem.options.length; i++) {
        const opt = selectElem.options[i];
        if (opt.value.toLowerCase().includes(serviceArea.toLowerCase()) || 
            opt.text.toLowerCase().includes(serviceArea.toLowerCase())) {
          selectElem.selectedIndex = i;
          break;
        }
      }
    }
  }

  modal.classList.add('is-open');
  modal.setAttribute('aria-hidden', 'false');
  document.body.style.overflow = 'hidden';
}

function closeConsultationModal() {
  const modal = document.getElementById('consultation-modal');
  if (!modal) return;
  modal.classList.remove('is-open');
  modal.setAttribute('aria-hidden', 'true');
  document.body.style.overflow = '';
}

function handleModalBackdropClick(e) {
  if (e.target.id === 'consultation-modal') {
    closeConsultationModal();
  }
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeConsultationModal();
  }
});

// Alias for backwards-compatibility with existing card click handlers
function selectCollabArea(areaName) {
  openConsultationModal(areaName);
}

if (window.WORK_WITH_US_HAS_STATUS) {
  window.addEventListener('DOMContentLoaded', function() {
    openConsultationModal();
  });
}

function toggleWwuVideoPlay() {
  const vid = document.getElementById('wwuHeroVideo');
  const playIcon = document.getElementById('wwuVidPlayIcon');
  const pauseIcon = document.getElementById('wwuVidPauseIcon');
  if (!vid) return;

  if (vid.paused) {
    vid.play().then(() => {
      if (playIcon) playIcon.style.display = 'none';
      if (pauseIcon) pauseIcon.style.display = 'block';
    }).catch(() => {});
  } else {
    vid.pause();
    if (playIcon) playIcon.style.display = 'block';
    if (pauseIcon) pauseIcon.style.display = 'none';
  }
}

function toggleWwuVideoSound() {
  const vid = document.getElementById('wwuHeroVideo');
  const mutedIcon = document.getElementById('wwuVidMutedIcon');
  const soundIcon = document.getElementById('wwuVidSoundIcon');
  if (!vid) return;

  vid.muted = !vid.muted;
  if (vid.muted) {
    if (mutedIcon) mutedIcon.style.display = 'block';
    if (soundIcon) soundIcon.style.display = 'none';
  } else {
    if (mutedIcon) mutedIcon.style.display = 'none';
    if (soundIcon) soundIcon.style.display = 'block';
  }
}

// Auto-sync control icons if user or browser interacts
document.addEventListener('DOMContentLoaded', function() {
  const vid = document.getElementById('wwuHeroVideo');
  if (!vid) return;
  
  vid.addEventListener('play', function() {
    const playIcon = document.getElementById('wwuVidPlayIcon');
    const pauseIcon = document.getElementById('wwuVidPauseIcon');
    if (playIcon) playIcon.style.display = 'none';
    if (pauseIcon) pauseIcon.style.display = 'block';
  });

  vid.addEventListener('pause', function() {
    const playIcon = document.getElementById('wwuVidPlayIcon');
    const pauseIcon = document.getElementById('wwuVidPauseIcon');
    if (playIcon) playIcon.style.display = 'block';
    if (pauseIcon) pauseIcon.style.display = 'none';
  });
});
