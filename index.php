<?php
$pageTitle = 'Junoob AL Doha Trading - Premium Foods in Qatar';
require_once 'includes/header.php';
$featuredProducts = $pdo->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.is_featured=1 AND p.is_active=1 LIMIT 6")->fetchAll();
$categories = $pdo->query("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id=p.category_id WHERE c.is_active=1 GROUP BY c.id")->fetchAll();
$catIcons = ['Grains & Rice'=>'🌾','Spices'=>'🌶️','Dry Fruits'=>'🫘','Specialty Foods'=>'⭐'];
?>
<section class="hero-section" id="heroSlider">
  <div class="hero-bg-pattern"></div>
  <div class="container position-relative" style="z-index:2;">
    <div class="row align-items-center py-5" style="min-height:85vh;">
      <div class="col-lg-6 hero-content">
        <div class="hero-badge animate-in"><span>⭐</span> Qatar's #1 Premium Food Store</div>
        <h1 class="hero-title animate-in animate-delay-1">Premium <span class="highlight">Arabian Foods</span></h1>
        <p class="hero-subtitle animate-in animate-delay-2">Authentic flavors from across the Arab world, delivered fresh to your doorstep in Qatar.</p>
        <div class="d-flex gap-3 flex-wrap animate-in animate-delay-3">
          <a href="products.php" class="btn-hero-primary"><i class="bi bi-grid me-2"></i>Shop Now</a>
          <a href="https://wa.me/97455123456" target="_blank" class="btn-hero-secondary"><i class="bi bi-whatsapp me-2"></i>WhatsApp Us</a>
        </div>
        <div class="hero-stats animate-in animate-delay-4">
          <div><div class="hero-stat-number">500+</div><div class="hero-stat-label">Happy Customers</div></div>
          <div><div class="hero-stat-number">6+</div><div class="hero-stat-label">Premium Products</div></div>
          <div><div class="hero-stat-number">100%</div><div class="hero-stat-label">Quality Guaranteed</div></div>
        </div>
      </div>
      <div class="col-lg-6 d-none d-lg-flex justify-content-center position-relative">
        <div style="font-size:220px;line-height:1;filter:drop-shadow(0 20px 60px rgba(200,151,58,0.3));animation:float 4s ease-in-out infinite;" class="hero-main-emoji">🌾</div>
        <div class="hero-floating-card" style="top:5%;right:0;"><div style="font-size:11px;color:var(--gold);font-weight:700;">NEW ARRIVAL</div><div style="font-size:14px;font-weight:600;margin-top:3px;">Premium Basmati Rice</div><div style="font-size:18px;font-weight:800;color:var(--gold-light);">QAR 35.00/kg</div></div>
        <div class="hero-floating-card" style="bottom:15%;left:-5%;"><div style="font-size:18px;margin-bottom:4px;">⭐⭐⭐⭐⭐</div><div style="font-size:13px;font-weight:600;">"Best quality in Qatar!"</div><div style="font-size:11px;color:rgba(255,255,255,0.5);margin-top:2px;">— Verified Customer</div></div>
      </div>
    </div>
  </div>
</section>

<section style="background:var(--navy);padding:20px 0;border-bottom:1px solid var(--gold-dark);">
  <div class="container">
    <div class="row g-3 text-center">
      <?php foreach([['🚚','Free Delivery','On orders above QAR 200'],['🌿','100% Natural','No preservatives'],['⚡','Fast Delivery','Same day in Doha'],['🔒','Secure Payment','100% safe checkout']] as $f): ?>
      <div class="col-6 col-md-3"><div class="d-flex align-items-center justify-content-center gap-2"><span style="font-size:22px;"><?= $f[0] ?></span><div style="text-align:left;"><div style="font-size:13px;font-weight:700;color:var(--gold-light);"><?= $f[1] ?></div><div style="font-size:11px;color:rgba(255,255,255,0.4);"><?= $f[2] ?></div></div></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section"><div class="container">
  <div class="section-header" data-animate><div class="section-eyebrow">Browse</div><h2 class="section-title">Shop by Category</h2><p class="section-subtitle">Explore our premium food categories</p></div>
  <div class="row g-4">
    <?php foreach($categories as $cat): ?>
    <div class="col-6 col-md-3" data-animate><a href="products.php?cat=<?= urlencode($cat['slug']) ?>" class="category-card"><span class="category-icon"><?= $catIcons[$cat['name']] ?? '🛒' ?></span><div class="category-name"><?= htmlspecialchars($cat['name']) ?></div><div class="category-count"><?= $cat['product_count'] ?> Products</div></a></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="section" style="background:white;"><div class="container">
  <div class="section-header" data-animate><div class="section-eyebrow">Top Picks</div><h2 class="section-title">Featured Products</h2><p class="section-subtitle">Hand-selected premium products loved by our customers</p></div>
  <div class="row g-4" id="productsGrid">
    <?php foreach($featuredProducts as $p):
      $img = $p['image'] ? htmlspecialchars($p['image']) : '';
      $price = $p['sale_price'] ?? $p['price'];
    ?>
    <div class="col-lg-4 col-md-6" data-animate>
      <div class="product-card-wrapper" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= $price ?>" data-category="<?= htmlspecialchars($p['cat_name']??'') ?>">
        <div class="product-card">
          <div class="product-img-wrapper">
            <img src="<?= $img ?: 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='assets/images/placeholder.png'">
            <div class="product-badges"><?php if($p['is_featured']): ?><span class="badge-featured">⭐ Featured</span><?php endif; ?><?php if($p['sale_price']): ?><span class="badge-sale">SALE</span><?php endif; ?></div>
            <div class="product-actions">
              <button class="product-action-btn" data-wishlist="<?= $p['id'] ?>" onclick="toggleWishlist(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= $price ?>,'<?= $img ?>')" title="Wishlist"><i class="bi bi-heart"></i></button>
              <a href="product.php?id=<?= $p['id'] ?>" class="product-action-btn" title="View"><i class="bi bi-eye"></i></a>
              <button class="product-action-btn" onclick="shareProduct('<?= addslashes($p['name']) ?>')" title="Share"><i class="bi bi-share"></i></button>
            </div>
          </div>
          <div class="product-body">
            <div class="product-category"><?= htmlspecialchars($p['cat_name']??'General') ?></div>
            <h3 class="product-title"><?= htmlspecialchars($p['name']) ?></h3>
            <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>
            <div class="product-rating"><span class="stars">★★★★★</span><span class="rating-count">(4.9)</span></div>
            <div class="product-footer">
              <div><span class="product-price-current">QAR <?= number_format($price,2) ?></span><?php if($p['sale_price']): ?><span class="product-price-original">QAR <?= number_format($p['price'],2) ?></span><?php endif; ?><div style="font-size:11px;color:var(--text-light);margin-top:2px;">per <?= htmlspecialchars($p['unit']) ?></div></div>
              <button class="btn-add-cart" onclick="addToCart(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= $price ?>,'<?= $img ?>','<?= $p['unit'] ?>')"><i class="bi bi-bag-plus"></i> Add</button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="text-center mt-5"><a href="products.php" class="btn-primary-custom"><i class="bi bi-grid me-2"></i>View All Products</a></div>
</div></section>

<section class="section"><div class="container">
  <div class="section-header" data-animate><div class="section-eyebrow">Our Promise</div><h2 class="section-title">Why Choose Junoob?</h2></div>
  <div class="row g-4">
    <?php foreach([['🌿','100% Natural','All products are natural with no artificial additives.'],['🏆','Premium Quality','Sourced from trusted suppliers worldwide.'],['🚚','Fast Delivery','Same-day delivery available in Doha.'],['💬','24/7 Support','Always ready to help via WhatsApp.'],['🔒','Secure Payment','Your info is always safe and encrypted.'],['↩️','Easy Returns','Return within 7 days for a full refund.']] as $f): ?>
    <div class="col-md-4 col-sm-6" data-animate><div class="feature-card"><div class="feature-icon"><?= $f[0] ?></div><h4 class="feature-title"><?= $f[1] ?></h4><p class="feature-text"><?= $f[2] ?></p></div></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="section" style="background:var(--navy);"><div class="container">
  <div class="section-header" data-animate><div class="section-eyebrow" style="color:var(--gold);">Reviews</div><h2 class="section-title" style="color:white;">What Our Customers Say</h2></div>
  <div class="row g-4">
    <?php foreach([['Ahmed Al-Rashidi','Doha','The Basmati rice is exceptional! Best quality I found in Qatar. Will order again.'],['Fatima Hassan','Al Wakra','The spice mix is amazing. It transformed my cooking completely!'],['Mohammed Al-Kuwari','Al Khor','Fast delivery, great packaging, and the dry fruits are so fresh. Highly recommended!']] as $t): ?>
    <div class="col-md-4" data-animate><div class="p-4 rounded-4 h-100" style="background:rgba(255,255,255,0.05);border:1px solid rgba(200,151,58,0.2);"><div style="font-size:20px;margin-bottom:12px;">⭐⭐⭐⭐⭐</div><p style="color:rgba(255,255,255,0.7);font-size:14px;font-style:italic;margin-bottom:16px;">"<?= $t[2] ?>"</p><div class="d-flex align-items-center gap-3"><div style="width:44px;height:44px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--navy);"><?= strtoupper(substr($t[0],0,1)) ?></div><div><div style="font-weight:700;color:var(--gold-light);font-size:14px;"><?= $t[0] ?></div><div style="font-size:12px;color:rgba(255,255,255,0.4);"><?= $t[1] ?></div></div></div></div></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section style="background:linear-gradient(135deg,var(--gold-dark),var(--gold));padding:60px 0;"><div class="container text-center">
  <h2 style="font-family:'Playfair Display',serif;font-size:2.5rem;color:var(--navy);font-weight:900;margin-bottom:12px;">Special Offer!</h2>
  <p style="font-size:18px;color:rgba(10,22,40,0.7);margin-bottom:28px;">Use code <strong>WELCOME10</strong> for 10% off your first order!</p>
  <a href="products.php" class="btn-navy" style="font-size:16px;padding:14px 36px;border-radius:50px;"><i class="bi bi-bag me-2"></i>Shop Now &amp; Save</a>
</div></section>

<?php require_once 'includes/footer.php'; ?>
