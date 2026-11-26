<?php
require 'includes/functions.php';
$user  = require_admin($pdo);
$users = $pdo->query("SELECT id, nama, username, email, role, created_at FROM users ORDER BY id")->fetchAll();
$title = 'Data User';
require 'includes/header.php';
?>
<div class="card">
  <h1>Data User (Admin)</h1>
  <div class="scroll">
  <table class="grid">
    <tr><th>ID</th><th>Nama</th><th>Username</th><th>Email</th><th>Role</th><th>Terdaftar</th></tr>
    <?php foreach ($users as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['username']) ?></td>
        <td><?= e($r['email']) ?></td><td><span class="badge <?= e($r['role']) ?>"><?= e($r['role']) ?></span></td>
        <td><?= e($r['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
