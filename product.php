<?php
$pageTitle = 'Product - Junoob AL Doha Trading';
require_once 'includes/db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT p.*,c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id=c.id WHERE p.id=? AND p.is_active=1");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p) { header('Location: products.php'); exit; }
$pdo->prepare("UPDATE products SET views=views+1 WHERE id=?")->execute([$id]);
$pageTitle = htmlspecialchars($p['name']) . ' - Junoob AL Doha Trading';
$reviews = $pdo->prepare("SELECT r.*,u.name as user_name FROM reviews r JOIN users u ON r.user_id=u.id WHERE r.product_id=? AND r.is_approved=1 ORDER BY r.created_at DESC");
$reviews->execute([$id]); $reviews = $reviews->fetchAll();
$avgRating = count($reviews) ? array_sum(array_column($reviews,'rating'))/count($reviews) : 5;
$related = $pdo->prepare("SELECT * FROM products WHERE category_id=? AND id!=? AND is_active=1 LIMIT 4");
$related->execute([$p['category_id'],$id]); $related=$related->fetchAll();
$img = $p['image'] ? htmlspecialchars($p['image']) : '';
$price = $p['sale_price'] ?? $p['price'];
require_once 'includes/header.php'; ?>
<div class="page-header"><div class="container page-header-content"><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><a href="products.php">Products</a><span>/</span><span class="breadcrumb-current"><?= htmlspecialchars($p['name']) ?></span></div></div></div>
<section class="section"><div class="container">
  <div class="row g-5 align-items-start">
    <div class="col-lg-5">
      <div class="rounded-4 overflow-hidden" style="border:2px solid var(--border);background:var(--cream-dark);">
        <img src="<?= $img ?: 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="w-100" style="height:450px;object-fit:cover;" onerror="this.src='assets/images/placeholder.png'" id="mainProductImg">
      </div>
    </div>
    <div class="col-lg-7">
      <div style="font-size:13px;color:var(--gold);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;"><?= htmlspecialchars($p['cat_name']??'') ?></div>
      <h1 style="font-family:'Playfair Display',serif;font-size:2.2rem;color:var(--text-dark);margin-bottom:12px;"><?= htmlspecialchars($p['name']) ?></h1>
      <div class="d-flex align-items-center gap-3 mb-4">
        <div class="stars" style="font-size:18px;">★★★★★</div>
        <span style="color:var(--text-light);font-size:14px;">(<?= count($reviews) ?> reviews)</span>
        <span style="font-size:13px;color:var(--gold);"><i class="bi bi-eye me-1"></i><?= $p['views'] ?> views</span>
      </div>
      <div class="d-flex align-items-baseline gap-3 mb-4">
        <span style="font-family:'Playfair Display',serif;font-size:2.5rem;font-weight:700;color:var(--gold-dark);">QAR <?= number_format($price,2) ?></span>
        <?php if($p['sale_price']): ?><span style="font-size:1.2rem;color:var(--text-light);text-decoration:line-through;">QAR <?= number_format($p['price'],2) ?></span><span class="badge-sale">SAVE QAR <?= number_format($p['price']-$p['sale_price'],2) ?></span><?php endif; ?>
      </div>
      <div style="font-size:14px;color:var(--text-light);">per <?= htmlspecialchars($p['unit']) ?></div>
      <hr style="border-color:var(--border);margin:24px 0;">
      <p style="font-size:16px;color:var(--text-mid);line-height:1.8;margin-bottom:24px;"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
      <div class="d-flex align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-2" style="background:var(--cream-dark);border-radius:50px;padding:4px 8px;">
          <button onclick="var v=document.getElementById('qtyInput');v.value=Math.max(1,parseInt(v.value)-1)" class="qty-btn">−</button>
          <input type="number" id="qtyInput" value="1" min="1" max="<?= $p['stock'] ?>" style="width:50px;text-align:center;border:none;background:transparent;font-weight:700;color:var(--text-dark);">
          <button onclick="var v=document.getElementById('qtyInput');v.value=parseInt(v.value)+1" class="qty-btn">+</button>
        </div>
        <button onclick="var q=parseInt(document.getElementById('qtyInput').value);for(var i=0;i<q;i++)addToCart(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= $price ?>,'<?= $img ?>','<?= $p['unit'] ?>')" class="btn-primary-custom flex-grow-1 justify-content-center">
          <i class="bi bi-bag-plus me-2"></i>Add to Cart
        </button>
        <button class="product-action-btn" data-wishlist="<?= $p['id'] ?>" onclick="toggleWishlist(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>',<?= $price ?>,'<?= $img ?>')" style="width:50px;height:50px;"><i class="bi bi-heart"></i></button>
        <button class="product-action-btn" onclick="shareProduct('<?= addslashes($p['name']) ?>')" style="width:50px;height:50px;"><i class="bi bi-share"></i></button>
      </div>
      <a href="https://wa.me/97455123456?text=Hi! I want to order: <?= urlencode($p['name']) ?>" target="_blank" class="btn-outline-gold w-100 justify-content-center py-3 mb-4">
        <i class="bi bi-whatsapp me-2"></i>Order via WhatsApp
      </a>
      <div class="row g-3">
        <?php foreach([['🚚','Free Delivery','On orders above QAR 200'],['🔒','Secure Payment','100% safe & encrypted'],['↩️','Easy Returns','7-day return policy']] as $f): ?>
        <div class="col-4 text-center p-3 rounded-3" style="background:var(--cream-dark);"><div style="font-size:24px;"><?= $f[0] ?></div><div style="font-size:11px;font-weight:700;color:var(--text-dark);margin-top:4px;"><?= $f[1] ?></div><div style="font-size:10px;color:var(--text-light);"><?= $f[2] ?></div></div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Reviews -->
  <div class="mt-5 pt-5" style="border-top:2px solid var(--border);">
    <h2 style="font-family:'Playfair Display',serif;margin-bottom:32px;">Customer Reviews</h2>
    <?php if(empty($reviews)): ?><p style="color:var(--text-light);">No reviews yet. Be the first to review!</p>
    <?php else: ?>
    <div class="row g-4 mb-5">
      <?php foreach($reviews as $r): ?>
      <div class="col-md-6"><div class="p-4 rounded-4" style="background:var(--white);border:1px solid var(--border);">
        <div class="d-flex justify-content-between mb-2"><span style="font-weight:700;"><?= htmlspecialchars($r['user_name']) ?></span><span style="font-size:12px;color:var(--text-light);"><?= date('M d, Y',strtotime($r['created_at'])) ?></span></div>
        <div class="stars mb-2"><?= str_repeat('★',$r['rating']) . str_repeat('☆',5-$r['rating']) ?></div>
        <?php if($r['title']): ?><div style="font-weight:600;margin-bottom:6px;"><?= htmlspecialchars($r['title']) ?></div><?php endif; ?>
        <p style="font-size:14px;color:var(--text-mid);margin:0;"><?= htmlspecialchars($r['comment']) ?></p>
      </div></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="p-4 rounded-4" style="background:var(--cream-dark);border:1px solid var(--border);">
      <h4 style="margin-bottom:20px;">Write a Review</h4>
      <form method="POST" action="api/submit_review.php">
        <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
        <input type="hidden" id="ratingValue" name="rating" value="5">
        <div class="mb-3"><label class="form-label-custom">Rating</label>
          <div class="rating-input d-flex gap-2" style="font-size:32px;">
            <?php for($i=1;$i<=5;$i++): ?><span class="star-input cursor-pointer" style="color:var(--gold);cursor:pointer;">★</span><?php endfor; ?>
          </div>
        </div>
        <div class="mb-3"><label class="form-label-custom">Title</label><input type="text" name="title" class="form-control-custom" placeholder="Review title"></div>
        <div class="mb-3"><label class="form-label-custom">Comment *</label><textarea name="comment" class="form-control-custom" rows="4" placeholder="Share your experience..." required></textarea></div>
        <button type="submit" class="btn-primary-custom"><i class="bi bi-star me-2"></i>Submit Review</button>
      </form>
    </div>
    <?php else: ?><div class="text-center p-4 rounded-4" style="background:var(--cream-dark);border:1px solid var(--border);"><p style="color:var(--text-mid);">Please <a href="login.php" style="color:var(--gold);">login</a> to write a review.</p></div><?php endif; ?>
  </div>

  <!-- Related Products -->
  <?php if($related): ?>
  <div class="mt-5 pt-5" style="border-top:2px solid var(--border);">
    <h2 style="font-family:'Playfair Display',serif;margin-bottom:32px;">Related Products</h2>
    <div class="row g-4">
      <?php foreach($related as $rp):
        $rimg = $rp['image'] ? htmlspecialchars($rp['image']) : '';
        $rprice = $rp['sale_price'] ?? $rp['price'];
      ?>
      <div class="col-md-6 col-lg-3">
        <div class="product-card"><div class="product-img-wrapper"><img src="<?= $rimg ?: 'assets/images/placeholder.png' ?>" alt="<?= htmlspecialchars($rp['name']) ?>" onerror="this.src='assets/images/placeholder.png'"></div>
        <div class="product-body"><h3 class="product-title"><?= htmlspecialchars($rp['name']) ?></h3>
        <div class="product-footer"><span class="product-price-current">QAR <?= number_format($rprice,2) ?></span>
        <button class="btn-add-cart" onclick="addToCart(<?= $rp['id'] ?>,'<?= addslashes($rp['name']) ?>',<?= $rprice ?>,'<?= $rimg ?>','<?= $rp['unit'] ?>')"><i class="bi bi-bag-plus"></i></button></div></div></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
  <?php endif; ?>
</div></section>
<?php require_once 'includes/footer.php'; ?>
