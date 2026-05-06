<?php
$pageTitle = 'Order Confirmed - Junoob AL Doha Trading';
require_once 'includes/header.php';
if(!$isLoggedIn){header('Location:login.php');exit;}
$id=intval($_GET['id']??0);
$order=$pdo->prepare("SELECT * FROM orders WHERE id=? AND user_id=?");
$order->execute([$id,$_SESSION['user_id']]); $order=$order->fetch();
if(!$order){header('Location:index.php');exit;}
$items=$pdo->prepare("SELECT * FROM order_items WHERE order_id=?");
$items->execute([$id]); $items=$items->fetchAll();
?>
<section class="section"><div class="container">
  <div class="text-center mb-5">
    <div style="font-size:80px;animation:float 3s ease-in-out infinite;">🎉</div>
    <h1 style="font-family:'Playfair Display',serif;font-size:3rem;color:var(--text-dark);margin:16px 0 8px;">Order Confirmed!</h1>
    <p style="font-size:18px;color:var(--text-light);">Thank you for your order. We'll process it right away!</p>
    <div class="d-inline-block mt-3 px-4 py-2 rounded-3" style="background:rgba(46,204,113,0.1);border:2px solid var(--success);color:var(--success);font-weight:700;">Order #<?= htmlspecialchars($order['order_number']) ?></div>
  </div>
  <div class="row g-4 justify-content-center">
    <div class="col-lg-7">
      <div class="p-4 rounded-4" style="background:var(--white);border:1px solid var(--border);">
        <h4 style="font-family:'Playfair Display',serif;margin-bottom:20px;">Order Details</h4>
        <?php foreach($items as $item): ?>
        <div class="d-flex justify-content-between py-3" style="border-bottom:1px solid var(--border);">
          <div><div style="font-weight:600;"><?= htmlspecialchars($item['product_name']) ?></div><div style="font-size:13px;color:var(--text-light);">Qty: <?= $item['quantity'] ?> × QAR <?= number_format($item['unit_price'],2) ?></div></div>
          <div style="font-weight:700;color:var(--gold-dark);">QAR <?= number_format($item['total_price'],2) ?></div>
        </div>
        <?php endforeach; ?>
        <div class="mt-3">
          <div class="cart-summary-row"><span>Subtotal</span><span>QAR <?= number_format($order['total_price'],2) ?></span></div>
          <div class="cart-summary-row"><span>Shipping</span><span><?= $order['shipping_fee']>0?'QAR '.number_format($order['shipping_fee'],2):'FREE' ?></span></div>
          <?php if($order['discount']>0): ?><div class="cart-summary-row" style="color:var(--success);"><span>Discount</span><span>-QAR <?= number_format($order['discount'],2) ?></span></div><?php endif; ?>
          <div style="display:flex;justify-content:space-between;font-size:20px;font-weight:700;color:var(--text-dark);padding-top:12px;border-top:2px solid var(--border);margin-top:8px;"><span>Total</span><span>QAR <?= number_format($order['final_price'],2) ?></span></div>
        </div>
      </div>
      <div class="p-4 rounded-4 mt-4" style="background:var(--white);border:1px solid var(--border);">
        <h4 style="font-family:'Playfair Display',serif;margin-bottom:16px;">Delivery To</h4>
        <p><strong><?= htmlspecialchars($order['shipping_name']) ?></strong><br><?= htmlspecialchars($order['shipping_phone']) ?><br><?= htmlspecialchars($order['shipping_address']) ?><br><?= htmlspecialchars($order['shipping_city']) ?></p>
        <div class="d-inline-block px-3 py-1 rounded-3" style="background:rgba(200,151,58,0.1);color:var(--gold-dark);font-size:13px;font-weight:600;">Payment: <?= strtoupper($order['payment_method']) ?></div>
      </div>
      <div class="d-flex gap-3 mt-4 flex-wrap">
        <a href="index.php" class="btn-primary-custom"><i class="bi bi-house me-2"></i>Continue Shopping</a>
        <a href="orders.php" class="btn-outline-gold"><i class="bi bi-bag-check me-2"></i>My Orders</a>
        <a href="https://wa.me/97455123456?text=Hi! My order number is <?= htmlspecialchars($order['order_number']) ?>" target="_blank" class="btn-navy"><i class="bi bi-whatsapp me-2"></i>Track via WhatsApp</a>
      </div>
    </div>
  </div>
</div></section>
<?php require_once 'includes/footer.php'; ?>
