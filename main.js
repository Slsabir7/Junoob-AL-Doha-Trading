// ============================================
// JUNOOB AL DOHA TRADING - Main JavaScript
// ============================================
'use strict';

let cart = JSON.parse(localStorage.getItem('junoob_cart') || '[]');
let wishlist = JSON.parse(localStorage.getItem('junoob_wishlist') || '[]');
let darkMode = localStorage.getItem('junoob_dark') === 'true';

document.addEventListener('DOMContentLoaded', () => {
  applyDarkMode();
  updateCartUI();
  updateWishlistUI();
  initAnimations();
  initNavbar();
  renderCartSidebar();
  updateCartCount();
  initHeroSlider();
  initRatingStars();
});

// DARK MODE
function applyDarkMode() {
  document.documentElement.setAttribute('data-theme', darkMode ? 'dark' : 'light');
  const toggle = document.getElementById('darkModeToggle');
  if (toggle) {
    toggle.classList.toggle('active', darkMode);
    const thumb = toggle.querySelector('.dark-mode-toggle-thumb');
    if (thumb) thumb.textContent = darkMode ? '🌙' : '☀️';
  }
}

function toggleDarkMode() {
  darkMode = !darkMode;
  localStorage.setItem('junoob_dark', darkMode);
  applyDarkMode();
  showToast(darkMode ? '🌙 Dark mode enabled' : '☀️ Light mode enabled', 'info');
}

// CART
function addToCart(id, name, price, image, unit) {
  unit = unit || 'kg';
  const existing = cart.find(function(i) { return i.id === id; });
  if (existing) {
    existing.qty++;
    showToast('🛒 ' + name + ' quantity updated!', 'success');
  } else {
    cart.push({ id: id, name: name, price: parseFloat(price), image: image, unit: unit, qty: 1 });
    showToast('✅ ' + name + ' added to cart!', 'success');
  }
  saveCart();
  updateCartUI();
  renderCartSidebar();
  openCart();
}

function removeFromCart(id) {
  cart = cart.filter(function(i) { return i.id !== id; });
  saveCart();
  updateCartUI();
  renderCartSidebar();
  showToast('🗑️ Item removed from cart', 'info');
}

function updateQty(id, delta) {
  const item = cart.find(function(i) { return i.id === id; });
  if (!item) return;
  item.qty = Math.max(1, item.qty + delta);
  saveCart();
  updateCartUI();
  renderCartSidebar();
}

function clearCart() {
  cart = [];
  saveCart();
  updateCartUI();
  renderCartSidebar();
}

function saveCart() { localStorage.setItem('junoob_cart', JSON.stringify(cart)); }

function getCartTotal() {
  return cart.reduce(function(sum, i) { return sum + i.price * i.qty; }, 0);
}

function getCartCount() {
  return cart.reduce(function(sum, i) { return sum + i.qty; }, 0);
}

function updateCartCount() {
  document.querySelectorAll('.cart-count').forEach(function(el) {
    var count = getCartCount();
    el.textContent = count;
    el.style.display = count > 0 ? 'flex' : 'none';
  });
}

function updateCartUI() { updateCartCount(); }

function openCart() {
  var sidebar = document.getElementById('cartSidebar');
  var overlay = document.getElementById('cartOverlay');
  if (sidebar) sidebar.classList.add('open');
  if (overlay) overlay.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeCart() {
  var sidebar = document.getElementById('cartSidebar');
  var overlay = document.getElementById('cartOverlay');
  if (sidebar) sidebar.classList.remove('open');
  if (overlay) overlay.classList.remove('show');
  document.body.style.overflow = '';
}

function renderCartSidebar() {
  var container = document.getElementById('cartItemsContainer');
  var emptyEl = document.getElementById('cartEmpty');
  var footerEl = document.getElementById('cartFooter');
  if (!container) return;

  if (cart.length === 0) {
    container.innerHTML = '';
    if (emptyEl) emptyEl.style.display = 'block';
    if (footerEl) footerEl.style.display = 'none';
    return;
  }

  if (emptyEl) emptyEl.style.display = 'none';
  if (footerEl) footerEl.style.display = 'block';

  var subtotal = getCartTotal();
  var shipping = subtotal > 200 ? 0 : 10;
  var total = subtotal + shipping;

  container.innerHTML = cart.map(function(item) {
    return '<div class="cart-item" data-id="' + item.id + '">' +
      '<img src="' + (item.image || 'assets/images/placeholder.png') + '" alt="' + item.name + '" class="cart-item-img" onerror="this.src=\'assets/images/placeholder.png\'">' +
      '<div class="cart-item-info">' +
        '<div class="cart-item-name">' + item.name + '</div>' +
        '<div class="cart-item-price">QAR ' + (item.price * item.qty).toFixed(2) + '</div>' +
        '<div class="qty-control">' +
          '<button class="qty-btn" onclick="updateQty(' + item.id + ', -1)">−</button>' +
          '<span class="qty-value">' + item.qty + '</span>' +
          '<button class="qty-btn" onclick="updateQty(' + item.id + ', 1)">+</button>' +
        '</div>' +
      '</div>' +
      '<button class="cart-remove-btn" onclick="removeFromCart(' + item.id + ')" title="Remove"><i class="bi bi-trash3"></i></button>' +
    '</div>';
  }).join('');

  var subtotalEl = document.getElementById('cartSubtotal');
  var shippingEl = document.getElementById('cartShipping');
  var totalEl = document.getElementById('cartTotal');
  if (subtotalEl) subtotalEl.textContent = 'QAR ' + subtotal.toFixed(2);
  if (shippingEl) shippingEl.textContent = shipping === 0 ? 'FREE' : 'QAR ' + shipping.toFixed(2);
  if (totalEl) totalEl.textContent = 'QAR ' + total.toFixed(2);
}

// WISHLIST
function toggleWishlist(id, name, price, image) {
  var idx = wishlist.findIndex(function(i) { return i.id === id; });
  if (idx > -1) {
    wishlist.splice(idx, 1);
    showToast('💔 ' + name + ' removed from wishlist', 'info');
  } else {
    wishlist.push({ id: id, name: name, price: parseFloat(price), image: image });
    showToast('❤️ ' + name + ' added to wishlist!', 'success');
  }
  saveWishlist();
  updateWishlistUI();
}

function isWishlisted(id) {
  return wishlist.some(function(i) { return i.id === id; });
}

function saveWishlist() { localStorage.setItem('junoob_wishlist', JSON.stringify(wishlist)); }

function updateWishlistUI() {
  document.querySelectorAll('[data-wishlist]').forEach(function(btn) {
    var id = parseInt(btn.dataset.wishlist);
    if (isWishlisted(id)) {
      btn.classList.add('wishlisted');
      btn.innerHTML = '<i class="bi bi-heart-fill"></i>';
    } else {
      btn.classList.remove('wishlisted');
      btn.innerHTML = '<i class="bi bi-heart"></i>';
    }
  });
  document.querySelectorAll('.wishlist-count').forEach(function(el) {
    el.textContent = wishlist.length;
  });
}

// TOAST
function showToast(message, type, duration) {
  type = type || 'success';
  duration = duration || 3500;
  var container = document.querySelector('.toast-container-custom');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container-custom';
    document.body.appendChild(container);
  }
  var icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };
  var toast = document.createElement('div');
  toast.className = 'toast-custom ' + type;
  toast.innerHTML = '<span class="toast-icon">' + (icons[type] || icons.success) + '</span><span class="toast-message">' + message + '</span>';
  container.appendChild(toast);
  setTimeout(function() {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(120%)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(function() { toast.remove(); }, 300);
  }, duration);
}

// NAVBAR
function initNavbar() {
  var navbar = document.querySelector('.navbar');
  if (!navbar) return;
  window.addEventListener('scroll', function() {
    navbar.classList.toggle('scrolled', window.scrollY > 50);
  });
  var currentPage = window.location.pathname.split('/').pop() || 'index.php';
  document.querySelectorAll('.navbar-nav .nav-link').forEach(function(link) {
    var href = link.getAttribute('href');
    if (href && currentPage === href) link.classList.add('active');
  });
}

// SEARCH
function performSearch() {
  var input = document.getElementById('searchInput');
  var query = input ? input.value.trim() : '';
  if (query) window.location.href = 'products.php?search=' + encodeURIComponent(query);
}

// ANIMATIONS
function initAnimations() {
  if (!window.IntersectionObserver) return;
  var observer = new IntersectionObserver(function(entries) {
    entries.forEach(function(entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-in');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('[data-animate]').forEach(function(el) { observer.observe(el); });
}

// HERO SLIDER
var heroSlide = 0;
var heroSlides = [
  { title: 'Premium <span class="highlight">Arabian Foods</span>', subtitle: 'Authentic flavors from across the Arab world, delivered fresh to your doorstep in Qatar.', emoji: '🌾' },
  { title: 'Finest <span class="highlight">Spices & Blends</span>', subtitle: 'Hand-selected spices from the finest sources, bringing authentic taste to every meal.', emoji: '🌶️' },
  { title: 'Premium <span class="highlight">Dry Fruits</span>', subtitle: 'Luxurious dry fruits and nuts, sourced from the finest orchards worldwide.', emoji: '🫘' }
];

function initHeroSlider() {
  var slider = document.getElementById('heroSlider');
  if (!slider) return;
  setInterval(function() {
    heroSlide = (heroSlide + 1) % heroSlides.length;
    var slide = heroSlides[heroSlide];
    var titleEl = slider.querySelector('.hero-title');
    var subtitleEl = slider.querySelector('.hero-subtitle');
    var emojiEl = slider.querySelector('.hero-main-emoji');
    [titleEl, subtitleEl, emojiEl].forEach(function(el) {
      if (el) { el.style.opacity = '0'; el.style.transform = 'translateY(20px)'; el.style.transition = 'all 0.4s ease'; }
    });
    setTimeout(function() {
      if (titleEl) titleEl.innerHTML = slide.title;
      if (subtitleEl) subtitleEl.textContent = slide.subtitle;
      if (emojiEl) emojiEl.textContent = slide.emoji;
      [titleEl, subtitleEl, emojiEl].forEach(function(el) {
        if (el) { el.style.opacity = '1'; el.style.transform = 'translateY(0)'; }
      });
    }, 400);
  }, 5000);
}

// RATING STARS
function initRatingStars() {
  document.querySelectorAll('.rating-input').forEach(function(container) {
    var stars = container.querySelectorAll('.star-input');
    stars.forEach(function(star, i) {
      star.addEventListener('mouseover', function() {
        stars.forEach(function(s, j) { s.classList.toggle('hovered', j <= i); });
      });
      star.addEventListener('mouseout', function() {
        stars.forEach(function(s) { s.classList.remove('hovered'); });
      });
      star.addEventListener('click', function() {
        container.dataset.rating = i + 1;
        stars.forEach(function(s, j) { s.classList.toggle('selected', j <= i); });
        var input = document.getElementById('ratingValue');
        if (input) input.value = i + 1;
      });
    });
  });
}

// FILTER
function filterProducts() {
  var searchEl = document.getElementById('filterSearch');
  var catEl = document.getElementById('filterCategory');
  var sortEl = document.getElementById('filterSort');
  var priceEl = document.getElementById('filterPrice');
  var search = searchEl ? searchEl.value.toLowerCase() : '';
  var category = catEl ? catEl.value : '';
  var sort = sortEl ? sortEl.value : '';
  var maxPrice = parseFloat(priceEl ? priceEl.value : 9999);

  var cards = document.querySelectorAll('.product-card-wrapper');
  var visible = 0;
  cards.forEach(function(card) {
    var name = (card.dataset.name || '').toLowerCase();
    var cat = card.dataset.category || '';
    var price = parseFloat(card.dataset.price || 0);
    var show = (!search || name.includes(search)) && (!category || cat === category) && price <= maxPrice;
    card.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  var countEl = document.getElementById('productCount');
  if (countEl) countEl.textContent = visible + ' products found';
}

// IMAGE PREVIEW
function previewImage(input, previewId) {
  var preview = document.getElementById(previewId);
  if (!preview || !input.files[0]) return;
  var reader = new FileReader();
  reader.onload = function(e) { preview.src = e.target.result; preview.style.display = 'block'; };
  reader.readAsDataURL(input.files[0]);
}

// DELETE CONFIRM
function confirmDelete(url, name) {
  name = name || 'this item';
  if (confirm('Are you sure you want to delete "' + name + '"?\nThis action cannot be undone.')) {
    window.location.href = url;
  }
}

// SCROLL TOP
window.addEventListener('scroll', function() {
  var btn = document.getElementById('scrollTopBtn');
  if (btn) btn.style.opacity = window.scrollY > 400 ? '1' : '0';
});

function scrollToTop() { window.scrollTo({ top: 0, behavior: 'smooth' }); }

function shareProduct(name, url) {
  if (navigator.share) {
    navigator.share({ title: name, url: url || window.location.href });
  } else {
    navigator.clipboard.writeText(url || window.location.href);
    showToast('🔗 Link copied to clipboard!', 'success');
  }
}
