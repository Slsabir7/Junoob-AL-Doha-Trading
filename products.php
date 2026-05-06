<?php
$pageTitle = 'Products - Junoob AL Doha Trading';
require_once 'includes/header.php';
$search = sanitize($_GET['search'] ?? '');
$cat = sanitize($_GET['cat'] ?? '');
$sort = sanitize($_GET['sort'] ?? 'newest');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;

$where = ['p.is_active=1'];
$params = [];
if ($search) { $where[] = '(p.name LIKE ? OR p.description LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
if ($cat) { $where[] = 'c.slug = ?'; $params[] = $cat; }
$whereStr = 'WHERE ' . implode(' AND ', $where);
$orderBy = match($sort) { 'price_asc'=>'p.price ASC', 'price_desc'=>'p.price DESC', 'name_asc'=>'p.name ASC', default=>'p.created_at DESC' };

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p LEFT JOIN categories c ON p.category_id=c.id $whereStr");
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$totalPages = ceil($total / $perPage);

$stmt = $pdo->prepare("SELECT p.*, c.name as cat_name, c.slug as cat_slug FROM products p LEFT JOIN categories c ON p.category_id=c.id $whereStr ORDER BY $orderBy LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$products = $stmt->fetchAll();
$categories = $pdo->query("SELECT * FROM categories WHERE is_active=1")->fetchAll();
?>
<div class="page-header">
  <div class="container page-header-content">
    <h1 class="page-title">Our Products</h1>
    <div class="breadcrumb-custom">
      <a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Products</span>
      <?php if($search): ?><span>/</span><span class="breadcrumb-current">Search: "<?= htmlspecialchars($search) ?>"</span><?php endif; ?>
    </div>
  </div>
</div>

<section class="section"><div class="container">
  <div class="row g-4">
    <!-- Filter Sidebar -->
    <div class="col-lg-3">
      <div class="filter-sidebar">
        <div class="filter-title">🔍 Filters</div>
        <div class="filter-section">
          <div class="filter-section-title">Search</div>
          <div class="search-bar-container" style="border-radius:var(--radius-sm);">
            <input type="text" id="filterSearch" class="search-bar-input" placeholder="Search products..." oninput="filterProducts()" value="<?= htmlspecialchars($search) ?>">
          </div>
        </div>
        <div class="filter-section">
          <div class="filter-section-title">Category</div>
          <select id="filterCategory" class="form-control-custom" onchange="filterProducts()">
            <option value="">All Categories</option>
            <?php foreach($categories as $c): ?>
            <option value="<?= htmlspecialchars($c['name']) ?>" <?= $cat===$c['slug']?'selected':'' ?>><?= htmlspecialchars($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="filter-section">
          <div class="filter-section-title">Sort By</div>
          <select id="filterSort" class="form-control-custom" onchange="filterProducts()">
            <option value="">Default</option>
            <option value="price_asc">Price: Low to High</option>
            <option value="price_desc">Price: High to Low</option>
            <option value="name_asc">Name: A-Z</option>
            <option value="name_desc">Name: Z-A</option>
          </select>
        </div>
        <div class="filter-section">
          <div class="filter-section-title">Max Price (QAR)</div>
          <input type="range" id="filterPrice" class="price-range w-100" min="0" max="500" value="500" oninput="document.getElementById('priceVal').textContent=this.value;filterProducts()">
          <div class="d-flex justify-content-between mt-2" style="font-size:12px;color:var(--text-light);">
            <span>QAR 0</span><span id="priceVal">500</span>
          </div>
        </div>
        <div class="filter-section">
          <button onclick="location.href='products.php'" class="btn-outline-gold w-100 justify-content-center"><i class="bi bi-x-circle me-2"></i>Clear Filters</button>
        </div>
      </div>
    </div>
    <!-- Products Grid -->
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div style="font-size:14px;color:var(--text-light);" id="productCount"><?= $total ?> products found</div>
        <select class="form-select form-select-sm" style="width:auto;" onchange="location.href='products.php?sort='+this.value+'&search=<?= urlencode($search) ?>&cat=<?= urlencode($cat) ?>'">
          <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest First</option>
          <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price: Low to High</option>
          <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price: High to Low</option>
          <option value="name_asc" <?= $sort==='name_asc'?'selected':'' ?>>Name: A-Z</option>
        </select>
      </div>
      <?php if(empty($products)): ?>
      <div class="text-center py-5"><div style="font-size:60px;">🔍</div><h4 class="mt-3">No products found</h4><p class="text-muted">Try adjusting your search or filters</p><a href="products.php" class="btn-primary-custom mt-3">View All Products</a></div>
      <?php else: ?>
      <div class="row g-4" id="productsGrid">
        <?php foreach($products as $p):
          $img = $p['image'] ? htmlspecialchars($p['image']) : '';
          $price = $p['sale_price'] ?? $p['price'];
        ?>
        <div class="col-md-6 col-lg-4 product-card-wrapper" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= $price ?>" data-category="<?= htmlspecialchars($p['cat_name']??'') ?>">
          <div class="product-card">
            <div class="product-img-wrapper">
              <img src="<?= $img ?: 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='assets/images/placeholder.png'">
              <div class="product-badges"><?php if($p['is_featured']): ?><span class="badge-featured">⭐</span><?php endif; ?><?php if($p['sale_price']): ?><span class="badge-sale">SALE</span><?php endif; ?></div>
              <div class="product-actions">
                <button class="product-action-btn" data-wishlist="<?= $p['id'] ?>" onclick="toggleWishlist(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= $price ?>,'<?= $img ?>')"><i class="bi bi-heart"></i></button>
                <a href="product.php?id=<?= $p['id'] ?>" class="product-action-btn"><i class="bi bi-eye"></i></a>
                <button class="product-action-btn" onclick="shareProduct('<?= addslashes($p['name']) ?>')"><i class="bi bi-share"></i></button>
              </div>
            </div>
            <div class="product-body">
              <div class="product-category"><?= htmlspecialchars($p['cat_name']??'') ?></div>
              <h3 class="product-title"><?= htmlspecialchars($p['name']) ?></h3>
              <p class="product-desc"><?= htmlspecialchars($p['description']) ?></p>
              <div class="product-rating"><span class="stars">★★★★★</span><span class="rating-count">(4.9)</span></div>
              <div class="product-footer">
                <div><span class="product-price-current">QAR <?= number_format($price,2) ?></span><?php if($p['sale_price']): ?><span class="product-price-original">QAR <?= number_format($p['price'],2) ?></span><?php endif; ?><div style="font-size:11px;color:var(--text-light);">per <?= $p['unit'] ?></div></div>
                <button class="btn-add-cart" onclick="addToCart(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= $price ?>,'<?= $img ?>','<?= $p['unit'] ?>')"><i class="bi bi-bag-plus"></i> Add</button>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <!-- Pagination -->
      <?php if($totalPages > 1): ?>
      <div class="d-flex justify-content-center mt-5 gap-2 flex-wrap">
        <?php for($i=1;$i<=$totalPages;$i++): ?>
        <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&cat=<?= urlencode($cat) ?>&sort=<?= urlencode($sort) ?>" class="<?= $i===$page?'btn-primary-custom':'btn-outline-gold' ?>" style="width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:50%;"><?= $i ?></a>
        <?php endfor; ?>
      </div>
      <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div></section>
<?php require_once 'includes/footer.php'; ?>
