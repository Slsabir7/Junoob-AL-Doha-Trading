<?php
$pageTitle = 'Checkout - Junoob AL Doha Trading';
require_once 'includes/header.php';
if(!$isLoggedIn) { header('Location: login.php'); exit; }
$userId = $_SESSION['user_id'];
$user = $pdo->prepare("SELECT * FROM users WHERE id=?");
$user->execute([$userId]); $user = $user->fetch();
?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">Checkout</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><a href="cart.php">Cart</a><span>/</span><span class="breadcrumb-current">Checkout</span></div></div></div>
<section class="section"><div class="container">
  <div class="row g-5">
    <div class="col-lg-7">
      <div class="p-4 rounded-4" style="background:var(--white);border:1px solid var(--border);">
        <h3 style="font-family:'Playfair Display',serif;margin-bottom:24px;">Shipping Information</h3>
        <form id="checkoutForm" onsubmit="placeOrder(event)">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label-custom">Full Name *</label><input type="text" name="shipping_name" class="form-control-custom" value="<?= htmlspecialchars($user['name']) ?>" required></div>
            <div class="col-md-6"><label class="form-label-custom">Phone *</label><input type="tel" name="shipping_phone" class="form-control-custom" value="<?= htmlspecialchars($user['phone']??'') ?>" required></div>
            <div class="col-12"><label class="form-label-custom">Delivery Address *</label><textarea name="shipping_address" class="form-control-custom" rows="3" required placeholder="Building, Street, Area..."><?= htmlspecialchars($user['address']??'') ?></textarea></div>
            <div class="col-md-6"><label class="form-label-custom">City *</label>
              <select name="shipping_city" class="form-control-custom" required>
                <?php foreach(['Doha','Al Wakra','Al Khor','Al Rayyan','Lusail','Dukhan','Mesaieed','Al Shamal','Al Shahaniya'] as $city): ?>
                <option><?= $city ?></option><?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-6"><label class="form-label-custom">Payment Method</label>
              <select name="payment_method" class="form-control-custom">
                <option value="cod">💵 Cash on Delivery</option>
                <option value="bank">🏦 Bank Transfer</option>
              </select>
            </div>
            <div class="col-12"><label class="form-label-custom">Coupon Code</label>
              <div class="d-flex gap-2">
                <input type="text" id="couponInput" class="form-control-custom" placeholder="Enter coupon code">
                <button type="button" onclick="applyCouponLocal()" class="btn-outline-gold" style="white-space:nowrap;">Apply</button>
              </div>
              <div id="couponMsg" class="mt-2" style="font-size:13px;"></div>
            </div>
            <div class="col-12"><label class="form-label-custom">Order Notes</label><textarea name="notes" class="form-control-custom" rows="3" placeholder="Special instructions..."></textarea></div>
          </div>
        </form>
      </div>
    </div>
    <div class="col-lg-5">
      <div class="p-4 rounded-4" style="background:var(--navy);border:1px solid var(--gold-dark);">
        <h3 style="font-family:'Playfair Display',serif;color:var(--gold-light);margin-bottom:24px;">Order Summary</h3>
        <div id="checkoutItems" style="max-height:300px;overflow-y:auto;margin-bottom:20px;"></div>
        <div style="border-top:1px solid rgba(255,255,255,0.1);padding-top:16px;">
          <div class="cart-summary-row" style="color:rgba(255,255,255,0.7);"><span>Subtotal</span><span id="co-subtotal">QAR 0.00</span></div>
          <div class="cart-summary-row" style="color:rgba(255,255,255,0.7);"><span>Shipping</span><span id="co-shipping">QAR 10.00</span></div>
          <div class="cart-summary-row" style="color:rgba(255,255,255,0.7);"><span>Discount</span><span id="co-discount">QAR 0.00</span></div>
          <div style="display:flex;justify-content:space-between;font-size:22px;font-weight:700;color:var(--gold-light);padding-top:16px;border-top:2px solid rgba(200,151,58,0.3);margin-top:12px;"><span>Total</span><span id="co-total">QAR 0.00</span></div>
        </div>
        <button onclick="placeOrder()" class="btn-primary-custom w-100 justify-content-center mt-4 py-3" style="font-size:16px;" id="placeOrderBtn">
          <i class="bi bi-check-circle me-2"></i>Place Order
        </button>
        <p style="font-size:12px;color:rgba(255,255,255,0.4);text-align:center;margin-top:12px;">🔒 Your order is secure and encrypted</p>
      </div>
    </div>
  </div>
</div></section>
<script>
var discount = 0;
function renderCheckoutItems() {
  var cart = JSON.parse(localStorage.getItem('junoob_cart')||'[]');
  var container = document.getElementById('checkoutItems');
  if(!container) return;
  if(cart.length===0) { container.innerHTML='<p style="color:rgba(255,255,255,0.4);text-align:center;">Cart is empty</p>'; return; }
  container.innerHTML = cart.map(function(i){
    return '<div style="display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);font-size:14px;"><span>'+i.name+' ×'+i.qty+'</span><span style="color:var(--gold-light);">QAR '+(i.price*i.qty).toFixed(2)+'</span></div>';
  }).join('');
  updateCheckoutTotals();
}
function updateCheckoutTotals() {
  var cart = JSON.parse(localStorage.getItem('junoob_cart')||'[]');
  var subtotal = cart.reduce(function(s,i){return s+i.price*i.qty;},0);
  var shipping = subtotal>200?0:10;
  var total = subtotal+shipping-discount;
  document.getElementById('co-subtotal').textContent='QAR '+subtotal.toFixed(2);
  document.getElementById('co-shipping').textContent=shipping===0?'FREE':'QAR '+shipping.toFixed(2);
  document.getElementById('co-discount').textContent='QAR '+discount.toFixed(2);
  document.getElementById('co-total').textContent='QAR '+Math.max(0,total).toFixed(2);
}
function applyCouponLocal() {
  var code = document.getElementById('couponInput').value.trim().toUpperCase();
  var msg = document.getElementById('couponMsg');
  var coupons = {'WELCOME10':{type:'pct',val:10},'SAVE20':{type:'fixed',val:20}};
  if(coupons[code]) {
    var c=coupons[code], cart=JSON.parse(localStorage.getItem('junoob_cart')||'[]');
    var sub=cart.reduce(function(s,i){return s+i.price*i.qty;},0);
    discount = c.type==='pct'?sub*(c.val/100):c.val;
    msg.innerHTML='<span style="color:var(--success);">✅ Coupon applied! Saved QAR '+discount.toFixed(2)+'</span>';
    updateCheckoutTotals();
  } else { msg.innerHTML='<span style="color:var(--danger);">❌ Invalid coupon code</span>'; }
}
function placeOrder() {
  var cart = JSON.parse(localStorage.getItem('junoob_cart')||'[]');
  if(cart.length===0) { showToast('Your cart is empty!','warning'); return; }
  var form = document.getElementById('checkoutForm');
  var data = new FormData(form);
  var subtotal = cart.reduce(function(s,i){return s+i.price*i.qty;},0);
  var shipping = subtotal>200?0:10;
  data.append('cart',JSON.stringify(cart));
  data.append('subtotal',subtotal.toFixed(2));
  data.append('shipping',shipping.toFixed(2));
  data.append('discount',discount.toFixed(2));
  data.append('total',(Math.max(0,subtotal+shipping-discount)).toFixed(2));
  var btn = document.getElementById('placeOrderBtn');
  btn.innerHTML='<span class="spinner-border spinner-border-sm me-2"></span>Placing Order...';
  btn.disabled=true;
  fetch('api/place_order.php',{method:'POST',body:data})
    .then(function(r){return r.json();})
    .then(function(d){
      if(d.success){localStorage.removeItem('junoob_cart');window.location.href='order_confirmation.php?id='+d.order_id;}
      else{showToast(d.message||'Error placing order','error');btn.innerHTML='<i class="bi bi-check-circle me-2"></i>Place Order';btn.disabled=false;}
    })
    .catch(function(){showToast('Network error. Try again.','error');btn.innerHTML='<i class="bi bi-check-circle me-2"></i>Place Order';btn.disabled=false;});
}
renderCheckoutItems();
</script>
<?php require_once 'includes/footer.php'; ?>
