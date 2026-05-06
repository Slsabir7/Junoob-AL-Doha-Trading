<?php
session_start(); require_once '../includes/db.php';
if(!isset($_SESSION['admin_id'])){header('Location:login.php');exit;}
if(isset($_GET['read'])){$pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([intval($_GET['read'])]);}
if(isset($_GET['delete'])){$pdo->prepare("DELETE FROM contact_messages WHERE id=?")->execute([intval($_GET['delete'])]);header('Location:messages.php');exit;}
$msgs=$pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
include 'partials/admin_header.php'; ?>
<h1 style="font-family:'Playfair Display',serif;font-size:1.8rem;margin-bottom:24px;">Contact Messages</h1>
<div class="data-table">
  <div class="data-table-header"><h3>Messages (<?= count($msgs) ?>)</h3></div>
  <table><thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Action</th></tr></thead>
  <tbody>
    <?php foreach($msgs as $m): ?>
    <tr style="<?= !$m['is_read']?'background:rgba(200,151,58,0.05);font-weight:600;':'' ?>">
      <td><?= htmlspecialchars($m['name']) ?><?php if(!$m['is_read']): ?><span class="badge ms-2" style="background:var(--gold);color:var(--navy);font-size:10px;">NEW</span><?php endif; ?></td>
      <td><a href="mailto:<?= htmlspecialchars($m['email']) ?>" style="color:var(--gold);"><?= htmlspecialchars($m['email']) ?></a></td>
      <td><?= htmlspecialchars($m['subject']??'—') ?></td>
      <td style="max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= htmlspecialchars($m['message']) ?></td>
      <td style="font-size:13px;color:#6c757d;white-space:nowrap;"><?= date('d M Y H:i',strtotime($m['created_at'])) ?></td>
      <td>
        <div class="d-flex gap-2">
          <?php if(!$m['is_read']): ?><a href="messages.php?read=<?= $m['id'] ?>" class="btn btn-sm" style="background:#EAFAF1;color:#2ECC71;border-radius:6px;" title="Mark read"><i class="bi bi-check2"></i></a><?php endif; ?>
          <a href="https://wa.me/<?= preg_replace('/[^0-9]/','',$m['phone']??'') ?>" target="_blank" class="btn btn-sm" style="background:#E8F5E9;color:#25D366;border-radius:6px;" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
          <a href="messages.php?delete=<?= $m['id'] ?>" onclick="return confirm('Delete?')" class="btn btn-sm" style="background:#FDEDEC;color:#E74C3C;border-radius:6px;"><i class="bi bi-trash"></i></a>
        </div>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
