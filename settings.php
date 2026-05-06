<?php
session_start(); require_once '../includes/db.php';
if(!isset($_SESSION['admin_id'])){header('Location:login.php');exit;}
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  foreach($_POST as $k=>$v){
    if($k==='action') continue;
    $stmt=$pdo->prepare("INSERT INTO settings (setting_key,setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value=?");
    $stmt->execute([sanitize($k),sanitize($v),sanitize($v)]);
  }
  $msg='<div class="alert alert-success">✅ Settings saved!</div>';
}
$settings=[];
foreach($pdo->query("SELECT * FROM settings")->fetchAll() as $s) $settings[$s['setting_key']]=$s['setting_value'];
include 'partials/admin_header.php'; ?>
<h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:24px;">Store Settings</h1>
<?= $msg ?>
<form method="POST">
<div class="row g-4">
  <div class="col-lg-6"><div class="p-4 rounded-4" style="background:white;border:1px solid #e9ecef;">
    <h4 style="font-family:'Playfair Display',serif;margin-bottom:20px;color:var(--navy);">🏪 Store Info</h4>
    <?php foreach([['store_name','Store Name','Junoob AL Doha Trading'],['store_email','Email','info@junoob.com'],['store_phone','Phone','+974-55123456'],['store_whatsapp','WhatsApp Number','97455123456'],['store_address','Address','Al Wakra, Doha, Qatar']] as $f): ?>
    <div class="mb-3"><label class="form-label-custom"><?= $f[1] ?></label><input type="text" name="<?= $f[0] ?>" class="form-control-custom" value="<?= htmlspecialchars($settings[$f[0]]??$f[2]) ?>"></div>
    <?php endforeach; ?>
  </div></div>
  <div class="col-lg-6"><div class="p-4 rounded-4" style="background:white;border:1px solid #e9ecef;">
    <h4 style="font-family:'Playfair Display',serif;margin-bottom:20px;color:var(--navy);">💰 Pricing</h4>
    <?php foreach([['currency','Currency','QAR'],['currency_symbol','Currency Symbol','ر.ق'],['shipping_fee','Shipping Fee','10'],['free_shipping_above','Free Shipping Above','200']] as $f): ?>
    <div class="mb-3"><label class="form-label-custom"><?= $f[1] ?></label><input type="text" name="<?= $f[0] ?>" class="form-control-custom" value="<?= htmlspecialchars($settings[$f[0]]??$f[2]) ?>"></div>
    <?php endforeach; ?>
    <h4 style="font-family:'Playfair Display',serif;margin:24px 0 16px;color:var(--navy);">📱 Social Media</h4>
    <?php foreach([['facebook_url','Facebook URL',''],['instagram_url','Instagram URL',''],['twitter_url','Twitter URL','']] as $f): ?>
    <div class="mb-3"><label class="form-label-custom"><?= $f[1] ?></label><input type="url" name="<?= $f[0] ?>" class="form-control-custom" value="<?= htmlspecialchars($settings[$f[0]]??$f[2]) ?>" placeholder="https://..."></div>
    <?php endforeach; ?>
  </div></div>
  <div class="col-lg-6"><div class="p-4 rounded-4" style="background:white;border:1px solid #e9ecef;">
    <h4 style="font-family:'Playfair Display',serif;margin-bottom:20px;color:var(--navy);">🔐 Change Admin Password</h4>
    <div class="mb-3"><label class="form-label-custom">New Password</label><input type="password" id="newPwd" class="form-control-custom" placeholder="Leave blank to keep current" minlength="6"></div>
    <div class="mb-3"><label class="form-label-custom">Confirm Password</label><input type="password" id="confirmPwd" class="form-control-custom" placeholder="Repeat new password"></div>
    <button type="button" onclick="changeAdminPwd()" class="btn-outline-gold w-100 justify-content-center">Update Password</button>
    <div id="pwdMsg" class="mt-2" style="font-size:13px;"></div>
  </div></div>
</div>
<div class="mt-4"><button type="submit" class="btn-primary-custom" style="padding:14px 36px;font-size:16px;"><i class="bi bi-check-circle me-2"></i>Save All Settings</button></div>
</form>
<script>
function changeAdminPwd(){
  var p=document.getElementById('newPwd').value, c=document.getElementById('confirmPwd').value;
  var msg=document.getElementById('pwdMsg');
  if(!p){msg.innerHTML='<span style="color:red;">Enter a new password</span>';return;}
  if(p!==c){msg.innerHTML='<span style="color:red;">Passwords do not match</span>';return;}
  fetch('api/change_password.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({password:p})})
    .then(r=>r.json()).then(d=>{
      msg.innerHTML=d.success?'<span style="color:green;">✅ Password updated!</span>':'<span style="color:red;">Error: '+d.message+'</span>';
    });
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
