<?php
$pageTitle = 'Login - Junoob AL Doha Trading';
require_once 'includes/db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(isset($_SESSION['user_id'])) { header('Location: account.php'); exit; }
$error = '';
if($_SERVER['REQUEST_METHOD']==='POST') {
  $email = sanitize($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? AND is_active=1");
  $stmt->execute([$email]);
  $user = $stmt->fetch();
  if($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    header('Location: ' . ($_SESSION['redirect_after_login'] ?? 'account.php'));
    exit;
  } else { $error = 'Invalid email or password. Please try again.'; }
}
require_once 'includes/header.php'; ?>
<div class="page-header"><div class="container page-header-content"><h1 class="page-title">Login</h1><div class="breadcrumb-custom"><a href="index.php">Home</a><span>/</span><span class="breadcrumb-current">Login</span></div></div></div>
<section class="section"><div class="container"><div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="p-5 rounded-4 shadow-lg" style="background:var(--white);border:1px solid var(--border);">
      <div class="text-center mb-4">
        <div style="font-size:48px;">🔐</div>
        <h2 style="font-family:'Playfair Display',serif;color:var(--text-dark);">Welcome Back</h2>
        <p style="color:var(--text-light);font-size:14px;">Sign in to your account</p>
      </div>
      <?php if($error): ?><div class="alert alert-danger rounded-3 py-2 px-3" style="font-size:14px;"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div><?php endif; ?>
      <form method="POST">
        <div class="mb-3"><label class="form-label-custom">Email Address</label><input type="email" name="email" class="form-control-custom" placeholder="your@email.com" required value="<?= htmlspecialchars($_POST['email']??'') ?>"></div>
        <div class="mb-4"><label class="form-label-custom">Password</label><div class="position-relative"><input type="password" name="password" id="pwdInput" class="form-control-custom" placeholder="Your password" required><button type="button" onclick="var i=document.getElementById('pwdInput');i.type=i.type==='password'?'text':'password'" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);"><i class="bi bi-eye"></i></button></div></div>
        <button type="submit" class="btn-primary-custom w-100 justify-content-center py-3"><i class="bi bi-box-arrow-in-right me-2"></i>Login</button>
      </form>
      <div class="text-center mt-4"><p style="color:var(--text-light);font-size:14px;">Don't have an account? <a href="register.php" style="color:var(--gold);font-weight:600;">Register here</a></p></div>
      <hr style="border-color:var(--border);"><div class="text-center"><a href="https://wa.me/97455123456" target="_blank" class="btn-outline-gold w-100 justify-content-center"><i class="bi bi-whatsapp me-2"></i>Order via WhatsApp</a></div>
    </div>
  </div>
</div></div></section>
<?php require_once 'includes/footer.php'; ?>
