<?php
session_start(); require_once '../includes/db.php';
if(!isset($_SESSION['admin_id'])){header('Location:login.php');exit;}
if(isset($_GET['toggle'])){$u=$pdo->prepare("UPDATE users SET is_active=1-is_active WHERE id=?");$u->execute([intval($_GET['toggle'])]);header('Location:users.php');exit;}
$users=$pdo->query("SELECT u.*,COUNT(o.id) as order_count FROM users u LEFT JOIN orders o ON u.id=o.user_id GROUP BY u.id ORDER BY u.created_at DESC")->fetchAll();
include 'partials/admin_header.php'; ?>
<h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:24px;">Users Management</h1>
<div class="data-table">
  <div class="data-table-header"><h3>All Customers (<?= count($users) ?>)</h3></div>
  <table><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach($users as $u): ?>
    <tr>
      <td><div class="d-flex align-items-center gap-2"><div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-dark));display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--navy);"><?= strtoupper(substr($u['name'],0,1)) ?></div><?= htmlspecialchars($u['name']) ?></div></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td><?= htmlspecialchars($u['phone']??'—') ?></td>
      <td><span class="badge" style="background:rgba(200,151,58,0.15);color:var(--gold-dark);"><?= $u['order_count'] ?> orders</span></td>
      <td><?= $u['is_active']?'<span class="status-badge status-delivered">Active</span>':'<span class="status-badge status-cancelled">Inactive</span>' ?></td>
      <td style="font-size:13px;color:#6c757d;"><?= date('d M Y',strtotime($u['created_at'])) ?></td>
      <td><a href="users.php?toggle=<?= $u['id'] ?>" onclick="return confirm('Toggle user status?')" class="btn btn-sm" style="background:<?= $u['is_active']?'#FDEDEC;color:#E74C3C':'#EAFAF1;color:#2ECC71' ?>;border-radius:6px;"><i class="bi bi-toggle-<?= $u['is_active']?'on':'off' ?>"></i></a></td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
