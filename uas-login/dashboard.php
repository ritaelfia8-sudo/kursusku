<?php
require 'includes/functions.php';
$user  = require_login($pdo);
$title = 'Profil Saya';
require 'includes/header.php';
?>
<div class="card">
  <h1>Profil Saya</h1>
  <p class="muted">Dashboard setelah berhasil login.</p>
  <table class="info">
    <tr><th>Nama</th><td><?= e($user['nama']) ?></td></tr>
    <tr><th>Username</th><td><?= e($user['username']) ?></td></tr>
    <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
    <tr><th>Role</th><td><span class="badge <?= e($user['role']) ?>"><?= e($user['role']) ?></span></td></tr>
    <tr><th>Terdaftar</th><td><?= e($user['created_at']) ?></td></tr>
  </table>
  <form action="logout.php" method="post">
    <?= csrf_field() ?>
    <button class="btn danger">Logout</button>
  </form>
</div>
<?php require 'includes/footer.php'; ?>
