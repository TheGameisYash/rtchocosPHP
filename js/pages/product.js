/* js/pages/product.js - Product gallery, hover zoom & WhatsApp quantity controls */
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
    var prodName = (window.PRODUCT_PAGE_CONFIG && window.PRODUCT_PAGE_CONFIG.name) || '';
    var isBulk = Boolean(window.PRODUCT_PAGE_CONFIG && window.PRODUCT_PAGE_CONFIG.isBulk);
    if (isBulk) {
      var phone = (window.PRODUCT_PAGE_CONFIG && window.PRODUCT_PAGE_CONFIG.phone) || '';
      waBtn.href = 'https://wa.me/' + phone + '?text=' + encodeURIComponent('Hello RT Chocos! I have a bulk enquiry for ' + prodName + ' (Requested Qty: ' + val + ' Units).');
    } else {
      waBtn.href = 'https://wa.me/919140238741?text=' + encodeURIComponent('Hello RT Chocos! I would like to order ' + prodName + ' (Qty: ' + val + ').');
    }
  }
}
