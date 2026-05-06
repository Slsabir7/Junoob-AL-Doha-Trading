<?php
$pageTitle = 'My Account - Junoob AL Doha Trading';
require_once 'includes/header.php';
if(!$isLoggedIn){header('Location:login.php');exit;}
$uid=$_SESSION['user_id'];
if($_SERVER['REQUEST_METHOD']==='POST'){
  $n=sanitize($_POST['name']??''); $ph=sanitize($_POST['phone']??''); $addr=sanitize($_POST['address']??'');
  $pdo->prepare("UPDATE users SET name=?,phone=?,address=? WHERE id=?")->execute([$n,$ph,$addr,$uid]);
  $_SESSION['user_name']=$n;
  $msg='<div class="alert alert-success rounded-3">✅ Profile updated!</div>';
}
if(isset($_POST['change_password'])){
  $cur=$_POST['current_password']??''; $new=$_POST['new_password']??''; $con=$_POST['confirm_password']??'';
  $user=$pdo->prepare("SELECT password FROM users WHERE id=?"); $user->execute([$uid]); $user=$user->fetch();
  if(!password_verify($cur,$user['password'])){$pmsg='<div class="alert alert-danger rounded-3">❌ Current password is wrong.</div>';}
  elseif($new!==$con){$pmsg='<div class="alert alert-danger rounded-3">❌ New passwords do not match.</div>';}
  elseif(strlen($new)<6){$pmsg='<div class="alert alert-danger rounded-3">❌ Password must be 6+ characters.</div>';}
  else{$pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([password_hash($new,PASSWORD_DEFAULT),$uid]);$pmsg='<div class="alert alert-success rounded-3">✅ Password changed!</div>';}
}
$user=$pdo->prepare("SELECT * FROM users WHERE id=?"); $user->execute([$uid]); $user=$user->fetch();
$orders=$pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC LIMIT 10"); $orders->execute([$uid]); $orders=$orders->fetchAll();
?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">My Account</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Account</span></div></div></div>
<section class="section"><div class="container">
<ul class="nav nav-pills mb-4 gap-2" id="accountTabs">
  <li class="nav-item"><a class="nav-link active" data-bs-toggle="pill" href="#tab-profile" style="background:transparent;color:var(--text-dark);border:2px solid var(--border);border-radius:50px;">👤 Profile</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tab-orders" style="background:transparent;color:var(--text-dark);border:2px solid var(--border);border-radius:50px;">📦 My Orders</a></li>
  <li class="nav-item"><a class="nav-link" data-bs-toggle="pill" href="#tab-password" style="background:transparent;color:var(--text-dark);border:2px solid var(--border);border-radius:50px;">🔒 Password</a></li>
</ul>
<div class="tab-content">
  <div class="tab-pane fade show active" id="tab-profile">
    <div class="row justify-content-center"><div class="col-lg-6">
      <div class="p-4 rounded-4" style="background:var(--white);border:1px solid var(--border);">
        <div class="text-center mb-4"><div style="width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-size:32px;font-weight:700;color:var(--navy);margin:0 auto;"><?= strtoupper(substr($user['name'],0,1)) ?></div><h4 class="mt-2"><?= htmlspecialchars($user['name']) ?></h4><p style="color:var(--text-light);font-size:13px;"><?= htmlspecialchars($user['email']) ?></p></div>
        <?= $msg??'' ?>
        <form method="POST">
          <div class="mb-3"><label class="form-label-custom">Full Name</label><input type="text" name="name" class="form-control-custom" value="<?= htmlspecialchars($user['name']) ?>" required></div>
          <div class="mb-3"><label class="form-label-custom">Phone</label><input type="tel" name="phone" class="form-control-custom" value="<?= htmlspecialchars($user['phone']??'') ?>"></div>
          <div class="mb-4"><label class="form-label-custom">Address</label><textarea name="address" class="form-control-custom" rows="3"><?= htmlspecialchars($user['address']??'') ?></textarea></div>
          <button type="submit" class="btn-primary-custom w-100 justify-content-center"><i class="bi bi-check-circle me-2"></i>Update Profile</button>
        </form>
      </div>
    </div></div>
  </div>
  <div class="tab-pane fade" id="tab-orders">
    <?php if(empty($orders)): ?><div class="text-center py-5"><div style="font-size:60px;">📦</div><h4>No orders yet</h4><a href="products.php" class="btn-primary-custom mt-3">Start Shopping</a></div>
    <?php else: ?>
    <div class="data-table"><table><thead><tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th></tr></thead><tbody>
      <?php foreach($orders as $o): ?>
      <tr><td><strong><?= htmlspecialchars($o['order_number']) ?></strong></td><td style="font-size:13px;color:var(--text-light);"><?= date('d M Y',strtotime($o['created_at'])) ?></td><td style="font-weight:700;color:var(--gold-dark);">QAR <?= number_format($o['final_price'],2) ?></td><td><span class="status-badge status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td><td><a href="order_confirmation.php?id=<?= $o['id'] ?>" style="color:var(--gold);font-size:13px;"><i class="bi bi-eye me-1"></i>View</a></td></tr>
      <?php endforeach; ?>
    </tbody></table></div>
    <?php endif; ?>
  </div>
  <div class="tab-pane fade" id="tab-password">
    <div class="row justify-content-center"><div class="col-lg-6">
      <div class="p-4 rounded-4" style="background:var(--white);border:1px solid var(--border);">
        <h4 style="margin-bottom:20px;">Change Password</h4>
        <?= $pmsg??'' ?>
        <form method="POST">
          <input type="hidden" name="change_password" value="1">
          <div class="mb-3"><label class="form-label-custom">Current Password</label><input type="password" name="current_password" class="form-control-custom" required></div>
          <div class="mb-3"><label class="form-label-custom">New Password</label><input type="password" name="new_password" class="form-control-custom" required minlength="6"></div>
          <div class="mb-4"><label class="form-label-custom">Confirm New Password</label><input type="password" name="confirm_password" class="form-control-custom" required></div>
          <button type="submit" class="btn-primary-custom w-100 justify-content-center"><i class="bi bi-lock me-2"></i>Change Password</button>
        </form>
      </div>
    </div></div>
  </div>
</div>
</div></section>
<?php require_once 'includes/footer.php'; ?>
