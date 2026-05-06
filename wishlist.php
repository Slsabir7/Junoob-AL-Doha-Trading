<?php
$pageTitle = 'Wishlist - Junoob AL Doha Trading';
require_once 'includes/header.php';
?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">My Wishlist</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Wishlist</span></div></div></div>
<section class="section"><div class="container">
  <div id="wishlistContainer">
    <div class="text-center py-5"><div style="font-size:60px;">❤️</div><h4>Loading wishlist...</h4></div>
  </div>
</div></section>
<script>
function renderWishlist(){
  var w=JSON.parse(localStorage.getItem('junoob_wishlist')||'[]');
  var c=document.getElementById('wishlistContainer');
  if(w.length===0){c.innerHTML='<div class="text-center py-5"><div style="font-size:60px;">💔</div><h4>Your wishlist is empty</h4><p style="color:var(--text-light);">Save products you love!</p><a href="products.php" class="btn-primary-custom mt-3"><i class="bi bi-grid me-2"></i>Browse Products</a></div>';return;}
  c.innerHTML='<div class="row g-4">'+w.map(function(i){
    return '<div class="col-md-6 col-lg-4"><div class="product-card"><div class="product-img-wrapper"><img src="'+(i.image||'assets/images/placeholder.png')+'" alt="'+i.name+'" onerror="this.src=\'assets/images/placeholder.png\'"></div><div class="product-body"><h3 class="product-title">'+i.name+'</h3><div class="product-footer"><span class="product-price-current">QAR '+parseFloat(i.price).toFixed(2)+'</span><div class="d-flex gap-2"><button class="btn-add-cart" onclick="addToCart('+i.id+',\''+i.name+'\','+i.price+',\''+i.image+'\')"><i class="bi bi-bag-plus"></i></button><button class="product-action-btn wishlisted" onclick="toggleWishlist('+i.id+',\''+i.name+'\','+i.price+',\''+i.image+'\');renderWishlist()"><i class="bi bi-heart-fill"></i></button></div></div></div></div></div>';
  }).join('')+'</div>';
}
document.addEventListener('DOMContentLoaded',renderWishlist);
</script>
<?php require_once 'includes/footer.php'; ?>
