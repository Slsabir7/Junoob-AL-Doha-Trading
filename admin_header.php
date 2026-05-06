<!DOCTYPE html><html lang="en"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Admin - Junoob AL Doha Trading</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="../assets/css/style.css">
</head><body style="background:#F0F2F5;">
<div class="admin-sidebar">
  <div style="padding:24px;border-bottom:1px solid rgba(200,151,58,0.2);"><div style="font-size:32px;">🌾</div><div class="brand-text-main" style="font-size:16px;">Junoob Admin</div></div>
  <nav style="padding:12px 0;flex:1;">
    <?php $links=[['index.php','bi-speedometer2','Dashboard'],['products.php','bi-box','Products'],['orders.php','bi-bag-check','Orders'],['users.php','bi-people','Users'],['categories.php','bi-grid','Categories'],['messages.php','bi-envelope','Messages'],['settings.php','bi-gear','Settings']]; foreach($links as $l): ?>
    <a href="<?= $l[0] ?>" class="admin-nav-item <?= basename($_SERVER['PHP_SELF'])===$l[0]?'active':'' ?>"><i class="bi <?= $l[1] ?>"></i><?= $l[2] ?></a>
    <?php endforeach; ?>
  </nav>
  <div style="padding:16px;border-top:1px solid rgba(200,151,58,0.2);"><a href="../index.php" class="admin-nav-item" target="_blank"><i class="bi bi-box-arrow-up-right"></i>View Store</a><a href="logout.php" class="admin-nav-item" style="color:rgba(231,76,60,0.8);"><i class="bi bi-box-arrow-right"></i>Logout</a></div>
</div>
<div class="admin-content">
