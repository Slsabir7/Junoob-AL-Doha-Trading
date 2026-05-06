<?php
session_start(); require_once '../includes/db.php';
if(!isset($_SESSION['admin_id'])){header('Location:login.php');exit;}
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $act=$_POST['action']??'';
  if($act==='add'||$act==='edit'){
    $n=sanitize($_POST['name']??''); $desc=sanitize($_POST['description']??'');
    $slug=strtolower(preg_replace('/[^a-z0-9]+/','-',$n));
    if($act==='add'){$pdo->prepare("INSERT INTO categories (name,slug,description) VALUES (?,?,?)")->execute([$n,$slug,$desc]);$msg='<div class="alert alert-success">✅ Category added!</div>';}
    else{$pdo->prepare("UPDATE categories SET name=?,slug=?,description=? WHERE id=?")->execute([$n,$slug,$desc,intval($_POST['id'])]);$msg='<div class="alert alert-success">✅ Category updated!</div>';}
  } elseif($act==='delete'){$pdo->prepare("UPDATE categories SET is_active=0 WHERE id=?")->execute([intval($_POST['id'])]);$msg='<div class="alert alert-warning">Category deleted.</div>';}
}
$cats=$pdo->query("SELECT c.*,COUNT(p.id) as pcount FROM categories c LEFT JOIN products p ON c.id=p.category_id WHERE c.is_active=1 GROUP BY c.id")->fetchAll();
include 'partials/admin_header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin:0;">Categories</h1>
  <button onclick="document.getElementById('catModal').style.display='flex'" class="btn-primary-custom"><i class="bi bi-plus-lg me-2"></i>Add Category</button>
</div>
<?= $msg ?>
<div class="row g-4">
  <?php foreach($cats as $c): ?>
  <div class="col-md-4"><div class="stat-card" style="flex-direction:column;align-items:flex-start;">
    <div class="d-flex justify-content-between w-100 mb-2"><span style="font-size:24px;">🗂️</span><div class="d-flex gap-2">
      <form method="POST" style="display:inline;"><input type="hidden" name="action" value="edit"><input type="hidden" name="id" value="<?= $c['id'] ?>"><input type="hidden" name="name" value="<?= htmlspecialchars($c['name']) ?>"><input type="hidden" name="description" value="<?= htmlspecialchars($c['description']??'') ?>"><button type="button" onclick="editCat(<?= $c['id'] ?>,'<?= addslashes($c['name']) ?>','<?= addslashes($c['description']??'') ?>')" class="btn btn-sm" style="background:#EBF5FB;color:#3498DB;border-radius:6px;"><i class="bi bi-pencil"></i></button></form>
      <form method="POST" onsubmit="return confirm('Delete?')" style="display:inline;"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button type="submit" class="btn btn-sm" style="background:#FDEDEC;color:#E74C3C;border-radius:6px;"><i class="bi bi-trash"></i></button></form>
    </div></div>
    <div style="font-size:18px;font-weight:700;"><?= htmlspecialchars($c['name']) ?></div>
    <div style="font-size:13px;color:#6c757d;"><?= $c['pcount'] ?> products</div>
  </div></div>
  <?php endforeach; ?>
</div>
<div id="catModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:9999;align-items:center;justify-content:center;">
  <div style="background:white;border-radius:16px;padding:32px;max-width:500px;width:95%;">
    <div class="d-flex justify-content-between mb-4"><h3 id="catModalTitle" style="font-family:'Playfair Display',serif;">Add Category</h3><button onclick="document.getElementById('catModal').style.display='none'" style="background:none;border:none;font-size:24px;cursor:pointer;">×</button></div>
    <form method="POST" id="catForm">
      <input type="hidden" name="action" id="catAction" value="add">
      <input type="hidden" name="id" id="catId" value="">
      <div class="mb-3"><label class="form-label-custom">Name *</label><input type="text" name="name" id="catName" class="form-control-custom" required></div>
      <div class="mb-4"><label class="form-label-custom">Description</label><textarea name="description" id="catDesc" class="form-control-custom" rows="3"></textarea></div>
      <button type="submit" class="btn-primary-custom w-100 justify-content-center">Save Category</button>
    </form>
  </div>
</div>
<script>
function editCat(id,name,desc){
  document.getElementById('catAction').value='edit';
  document.getElementById('catId').value=id;
  document.getElementById('catName').value=name;
  document.getElementById('catDesc').value=desc;
  document.getElementById('catModalTitle').textContent='Edit Category';
  document.getElementById('catModal').style.display='flex';
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
