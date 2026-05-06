<?php
$pageTitle = 'Register - Junoob AL Doha Trading';
require_once 'includes/db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(isset($_SESSION['user_id'])) { header('Location: account.php'); exit; }
$error = ''; $success = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
  $name = sanitize($_POST['name'] ?? '');
  $email = sanitize($_POST['email'] ?? '');
  $phone = sanitize($_POST['phone'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm = $_POST['confirm_password'] ?? '';
  if(strlen($name)<2) { $error='Name must be at least 2 characters.'; }
  elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) { $error='Invalid email address.'; }
  elseif(strlen($password)<6) { $error='Password must be at least 6 characters.'; }
  elseif($password!==$confirm) { $error='Passwords do not match.'; }
  else {
    $check = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $check->execute([$email]);
    if($check->fetch()) { $error='Email already registered. Please login.'; }
    else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO users (name,email,phone,password) VALUES (?,?,?,?)");
      $stmt->execute([$name,$email,$phone,$hash]);
      $_SESSION['user_id'] = $pdo->lastInsertId();
      $_SESSION['user_name'] = $name;
      $_SESSION['user_email'] = $email;
      header('Location: account.php'); exit;
    }
  }
}
require_once 'includes/header.php'; ?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">Create Account</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Register</span></div></div></div>
<section class="section"><div class="container"><div class="row justify-content-center">
  <div class="col-md-7 col-lg-6">
    <div class="p-5 rounded-4 shadow-lg" style="background:var(--white);border:1px solid var(--border);">
      <div class="text-center mb-4"><div style="font-size:48px;">👤</div><h2 style="font-family:'Playfair Display',serif;color:var(--text-dark);">Join Junoob</h2><p style="color:var(--text-light);font-size:14px;">Create your account and start shopping</p></div>
      <?php if($error): ?><div class="alert alert-danger rounded-3 py-2 px-3" style="font-size:14px;"><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="row g-3">
          <div class="col-12"><label class="form-label-custom">Full Name *</label><input type="text" name="name" class="form-control-custom" placeholder="Ahmed Al-Rashidi" required value="<?= htmlspecialchars($_POST['name']??'') ?>"></div>
          <div class="col-12"><label class="form-label-custom">Email Address *</label><input type="email" name="email" class="form-control-custom" placeholder="your@email.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>"></div>
          <div class="col-12"><label class="form-label-custom">Phone Number</label><input type="tel" name="phone" class="form-control-custom" placeholder="+974-55xxxxxx" value="<?= htmlspecialchars($_POST['phone']??'') ?>"></div>
          <div class="col-md-6"><label class="form-label-custom">Password *</label><input type="password" name="password" class="form-control-custom" placeholder="Min 6 characters" required></div>
          <div class="col-md-6"><label class="form-label-custom">Confirm Password *</label><input type="password" name="confirm_password" class="form-control-custom" placeholder="Repeat password" required></div>
          <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" required id="terms"><label class="form-check-label" for="terms" style="font-size:13px;color:var(--text-light);">I agree to the <a href="#" style="color:var(--gold);">Terms & Conditions</a></label></div></div>
          <div class="col-12"><button type="submit" class="btn-primary-custom w-100 justify-content-center py-3"><i class="bi bi-person-plus me-2"></i>Create Account</button></div>
        </div>
      </form>
      <div class="text-center mt-4"><p style="color:var(--text-light);font-size:14px;">Already have an account? <a href="login.php" style="color:var(--gold);font-weight:600;">Login here</a></p></div>
    </div>
  </div>
</div></div></section>
<?php require_once 'includes/footer.php'; ?>
