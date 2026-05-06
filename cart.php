<?php
$pageTitle = 'Cart - Junoob AL Doha Trading';
require_once 'includes/header.php';
?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">Shopping Cart</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Cart</span></div></div></div>
<section class="section"><div class="container">
  <div class="row g-5">
    <div class="col-lg-8" id="cartPageItems"></div>
    <div class="col-lg-4">
      <div class="p-4 rounded-4" style="background:var(--navy);border:1px solid var(--gold-dark);position:sticky;top:90px;">
        <h3 style="font-family:'Playfair Display',serif;color:var(--gold-light);margin-bottom:20px;">Order Summary</h3>
        <div id="cartPageSummary"></div>
        <a href="checkout.php" class="btn-primary-custom w-100 justify-content-center mt-4 py-3"><i class="bi bi-credit-card me-2"></i>Proceed to Checkout</a>
        <a href="products.php" class="btn-outline-gold w-100 justify-content-center mt-3">Continue Shopping</a>
      </div>
    </div>
  </div>
</div></section>
<script>
function renderCartPage(){
  var cart=JSON.parse(localStorage.getItem('junoob_cart')||'[]');
  var c=document.getElementById('cartPageItems');
  var s=document.getElementById('cartPageSummary');
  if(cart.length===0){
    c.innerHTML='<div class="text-center py-5"><div style="font-size:60px;">🛒</div><h4>Your cart is empty</h4><a href="products.php" class="btn-primary-custom mt-3">Shop Now</a></div>';
    s.innerHTML='<p style="color:rgba(255,255,255,0.5);text-align:center;">No items</p>'; return;
  }
  var sub=cart.reduce(function(a,i){return a+i.price*i.qty;},0);
  var ship=sub>200?0:10; var total=sub+ship;
  c.innerHTML='<div class="p-4 rounded-4" style="background:var(--white);border:1px solid var(--border);">'+
    '<table style="width:100%;border-collapse:collapse;"><thead><tr><th style="padding:12px;text-align:left;border-bottom:2px solid var(--border);font-size:13px;color:var(--text-light);">Product</th><th style="padding:12px;text-align:center;border-bottom:2px solid var(--border);font-size:13px;color:var(--text-light);">Qty</th><th style="padding:12px;text-align:right;border-bottom:2px solid var(--border);font-size:13px;color:var(--text-light);">Total</th></tr></thead><tbody>'+
    cart.map(function(i){return '<tr><td style="padding:16px 12px;border-bottom:1px solid var(--border);"><div class="d-flex align-items-center gap-3"><img src="'+(i.image||'assets/images/placeholder.png')+'" style="width:60px;height:60px;object-fit:cover;border-radius:8px;" onerror="this.src=\'assets/images/placeholder.png\'"><div><div style="font-weight:600;">'+ i.name+'</div><div style="font-size:13px;color:var(--text-light);">QAR '+i.price.toFixed(2)+'/'+i.unit+'</div></div></div></td><td style="padding:16px 12px;border-bottom:1px solid var(--border);text-align:center;"><div class="qty-control justify-content-center"><button class="qty-btn" onclick="updateQty('+i.id+',-1);renderCartPage()">−</button><span class="qty-value">'+i.qty+'</span><button class="qty-btn" onclick="updateQty('+i.id+',1);renderCartPage()">+</button></div></td><td style="padding:16px 12px;border-bottom:1px solid var(--border);text-align:right;"><div style="font-weight:700;color:var(--gold-dark);">QAR '+(i.price*i.qty).toFixed(2)+'</div><button onclick="removeFromCart('+i.id+');renderCartPage()" style="background:none;border:none;color:var(--danger);font-size:12px;cursor:pointer;margin-top:4px;"><i class="bi bi-trash"></i> Remove</button></td></tr>';}).join('')+
    '</tbody></table></div>';
  s.innerHTML='<div style="color:rgba(255,255,255,0.7);">'+
    '<div class="cart-summary-row"><span>Subtotal</span><span>QAR '+sub.toFixed(2)+'</span></div>'+
    '<div class="cart-summary-row"><span>Shipping</span><span>'+(ship===0?'FREE':'QAR '+ship.toFixed(2))+'</span></div>'+
    '</div><div style="display:flex;justify-content:space-between;font-size:20px;font-weight:700;color:var(--gold-light);padding-top:16px;border-top:2px solid rgba(200,151,58,0.3);margin-top:12px;"><span>Total</span><span>QAR '+total.toFixed(2)+'</span></div>'+
    (sub<200?'<p style="font-size:12px;color:rgba(255,255,255,0.4);margin-top:8px;">Add QAR '+(200-sub).toFixed(2)+' more for free shipping!</p>':'<p style="font-size:12px;color:#2ECC71;margin-top:8px;">🎉 You qualify for free shipping!</p>');
}
document.addEventListener('DOMContentLoaded',renderCartPage);
</script>
<?php require_once 'includes/footer.php'; ?>
