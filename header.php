<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/db.php';
$storeName = 'Junoob AL Doha Trading';
$whatsapp = '97455123456';
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $_SESSION['user_name'] ?? '';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle ?? $storeName) ?></title>
<meta name="description" content="Junoob AL Doha Trading - Premium food products in Qatar">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="navbar-top-bar">
  <div class="container d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
      <span><i class="bi bi-telephone-fill me-1"></i> +974-55123456</span>
      <span class="d-none d-md-inline"><i class="bi bi-envelope-fill me-1"></i> info@junoob.com</span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <span class="d-none d-md-inline"><i class="bi bi-truck me-1"></i> Free shipping above QAR 200</span>
      <button class="dark-mode-toggle" id="darkModeToggle" onclick="toggleDarkMode()" title="Toggle dark mode">
        <div class="dark-mode-toggle-thumb">☀️</div>
      </button>
    </div>
  </div>
</div>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <div class="brand-logo-icon">🌾</div>
      <div>
        <div class="brand-text-main"><?= $storeName ?></div>
        <div class="brand-text-sub">Qatar's Finest Foods</div>
      </div>
    </a>
    <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
      <i class="bi bi-list fs-2"></i>
    </button>
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav mx-auto gap-1">
        <li class="nav-item"><a class="nav-link <?= $currentPage==='index.php'?'active':'' ?>" href="index.php"><i class="bi bi-house me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='products.php'?'active':'' ?>" href="products.php"><i class="bi bi-grid me-1"></i>Products</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='wishlist.php'?'active':'' ?>" href="wishlist.php"><i class="bi bi-heart me-1"></i>Wishlist</a></li>
        <li class="nav-item"><a class="nav-link <?= $currentPage==='contact.php'?'active':'' ?>" href="contact.php"><i class="bi bi-envelope me-1"></i>Contact</a></li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <input type="text" id="searchInput" placeholder="Search..." class="form-control form-control-sm border-0 rounded-pill d-none d-lg-block" style="width:180px;background:rgba(255,255,255,0.1);color:white;" onkeypress="if(event.key==='Enter') performSearch()">
        <button onclick="openCart()" class="btn btn-sm position-relative border-0 cart-badge" style="background:rgba(255,255,255,0.1);color:white;padding:8px 14px;border-radius:50px;">
          <i class="bi bi-bag fs-5"></i>
          <span class="cart-count" style="display:none;"></span>
        </button>
        <?php if($isLoggedIn): ?>
        <div class="dropdown">
          <button class="btn btn-sm dropdown-toggle border-0" style="background:rgba(200,151,58,0.2);color:var(--gold-light);border-radius:50px;padding:8px 16px;" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars(explode(' ',$userName)[0]) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="account.php"><i class="bi bi-person me-2"></i>My Account</a></li>
            <li><a class="dropdown-item" href="orders.php"><i class="bi bi-bag-check me-2"></i>My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
          </ul>
        </div>
        <?php else: ?>
        <a href="login.php" class="btn-outline-gold" style="padding:8px 18px;font-size:13px;border-radius:50px;"><i class="bi bi-person me-1"></i>Login</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-sidebar" id="cartSidebar">
  <div class="cart-header">
    <h3><i class="bi bi-bag me-2"></i>Shopping Cart</h3>
    <button class="cart-close-btn" onclick="closeCart()"><i class="bi bi-x-lg"></i></button>
  </div>
  <div class="cart-items">
    <div class="cart-empty" id="cartEmpty">
      <span class="cart-empty-icon">🛒</span>
      <h5>Your cart is empty</h5>
      <p>Add some delicious products!</p>
      <a href="products.php" onclick="closeCart()" class="btn-primary-custom mt-3">Browse Products</a>
    </div>
    <div id="cartItemsContainer"></div>
  </div>
  <div class="cart-footer" id="cartFooter" style="display:none;">
    <div class="cart-summary-row"><span>Subtotal</span><span id="cartSubtotal">QAR 0.00</span></div>
    <div class="cart-summary-row"><span>Shipping</span><span id="cartShipping">QAR 10.00</span></div>
    <div class="cart-total-row"><span>Total</span><span id="cartTotal">QAR 0.00</span></div>
    <a href="checkout.php" onclick="closeCart()" class="btn-primary-custom w-100 justify-content-center mb-2"><i class="bi bi-credit-card me-2"></i>Checkout</a>
    <a href="cart.php" onclick="closeCart()" class="btn-outline-gold w-100 justify-content-center">View Full Cart</a>
  </div>
</div>
<div class="whatsapp-float">
  <div class="whatsapp-tooltip">Chat with us!</div>
  <a href="https://wa.me/<?= $whatsapp ?>" target="_blank" class="whatsapp-btn"><i class="bi bi-whatsapp"></i></a>
</div>
<button id="scrollTopBtn" onclick="scrollToTop()" style="position:fixed;bottom:95px;right:24px;z-index:9996;width:44px;height:44px;border-radius:50%;background:var(--navy);color:var(--gold);border:2px solid var(--gold);cursor:pointer;opacity:0;transition:opacity 0.3s;display:flex;align-items:center;justify-content:center;font-size:18px;"><i class="bi bi-arrow-up"></i></button>
