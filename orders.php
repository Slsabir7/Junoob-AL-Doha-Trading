<?php
session_start(); require_once '../includes/db.php';
if(!isset($_SESSION['admin_id'])){header('Location:login.php');exit;}
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['order_id'])){
  $pdo->prepare("UPDATE orders SET status=? WHERE id=?")->execute([sanitize($_POST['status']),intval($_POST['order_id'])]);
}
$status=sanitize($_GET['status']??'');
$where=$status?"WHERE o.status='$status'":'';
$orders=$pdo->query("SELECT o.*,u.name as user_name,u.email as user_email FROM orders o LEFT JOIN users u ON o.user_id=u.id $where ORDER BY o.created_at DESC")->fetchAll();
$viewOrder=null;
if(isset($_GET['id'])){
  $s=$pdo->prepare("SELECT o.*,u.name as user_name FROM orders o LEFT JOIN users u ON o.user_id=u.id WHERE o.id=?");
  $s->execute([intval($_GET['id'])]); $viewOrder=$s->fetch();
  if($viewOrder){$items=$pdo->prepare("SELECT * FROM order_items WHERE order_id=?");$items->execute([$viewOrder['id']]);$viewOrder['items']=$items->fetchAll();}
}
include 'partials/admin_header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin:0;">Orders Management</h1>
  <div class="d-flex gap-2 flex-wrap">
    <?php foreach([''=>'All','pending'=>'Pending','confirmed'=>'Confirmed','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $k=>$v): ?>
    <a href="orders.php?status=<?= $k ?>" class="btn btn-sm <?= $status===$k?'btn-dark':'btn-outline-secondary' ?>" style="border-radius:50px;font-size:12px;"><?= $v ?></a>
    <?php endforeach; ?>
  </div>
</div>
<?php if($viewOrder): ?>
<div class="p-4 rounded-4 mb-4" style="background:white;border:2px solid var(--gold-dark);">
  <div class="d-flex justify-content-between mb-3"><h4>Order #<?= htmlspecialchars($viewOrder['order_number']) ?></h4><a href="orders.php" class="btn-outline-gold" style="padding:6px 16px;font-size:13px;">← Back</a></div>
  <div class="row g-3 mb-3">
    <div class="col-md-4"><strong>Customer:</strong> <?= htmlspecialchars($viewOrder['user_name']??$viewOrder['shipping_name']) ?></div>
    <div class="col-md-4"><strong>Phone:</strong> <?= htmlspecialchars($viewOrder['shipping_phone']) ?></div>
    <div class="col-md-4"><strong>City:</strong> <?= htmlspecialchars($viewOrder['shipping_city']) ?></div>
    <div class="col-12"><strong>Address:</strong> <?= htmlspecialchars($viewOrder['shipping_address']) ?></div>
  </div>
  <table class="table table-sm"><thead class="table-light"><tr><th>Product</th><th>Qty</th><th>Unit Price</th><th>Total</th></tr></thead><tbody>
    <?php foreach($viewOrder['items'] as $i): ?><tr><td><?= htmlspecialchars($i['product_name']) ?></td><td><?= $i['quantity'] ?></td><td>QAR <?= number_format($i['unit_price'],2) ?></td><td>QAR <?= number_format($i['total_price'],2) ?></td></tr><?php endforeach; ?>
  </tbody></table>
  <div class="d-flex justify-content-between mt-2 fw-bold"><span>Total: QAR <?= number_format($viewOrder['final_price'],2) ?></span><span>Status: <span class="status-badge status-<?= $viewOrder['status'] ?>"><?= ucfirst($viewOrder['status']) ?></span></span></div>
  <form method="POST" class="d-flex gap-2 mt-3 align-items-center">
    <input type="hidden" name="order_id" value="<?= $viewOrder['id'] ?>">
    <select name="status" class="form-select form-select-sm" style="width:auto;">
      <?php foreach(['pending','confirmed','processing','shipped','delivered','cancelled','refunded'] as $s): ?>
      <option value="<?= $s ?>" <?= $viewOrder['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn-primary-custom" style="padding:6px 16px;font-size:13px;"><i class="bi bi-check me-1"></i>Update</button>
  </form>
</div>
<?php endif; ?>
<div class="data-table">
  <div class="data-table-header"><h3>Orders (<?= count($orders) ?>)</h3></div>
  <table><thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Payment</th><th>Status</th><th>Date</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach($orders as $o): ?>
    <tr>
      <td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td>
      <td><?= htmlspecialchars($o['user_name']??$o['shipping_name']) ?><br><span style="font-size:12px;color:#6c757d;"><?= htmlspecialchars($o['shipping_city']) ?></span></td>
      <td style="font-weight:700;color:var(--gold-dark);">QAR <?= number_format($o['final_price'],2) ?></td>
      <td style="font-size:13px;text-transform:uppercase;"><?= $o['payment_method'] ?></td>
      <td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
      <td style="color:#6c757d;font-size:13px;"><?= date('d M Y H:i',strtotime($o['created_at'])) ?></td>
      <td><a href="orders.php?id=<?= $o['id'] ?>" class="btn btn-sm" style="background:#EBF5FB;color:#3498DB;border-radius:6px;"><i class="bi bi-eye"></i></a></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
