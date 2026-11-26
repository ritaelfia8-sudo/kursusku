<?php
require 'includes/functions.php';
$title = 'Beranda';
require 'includes/header.php';
?>
<div class="card">
  <h1>Selamat datang</h1>
  <?php if ($user): ?>
    <p>Halo, <strong><?= e($user['nama']) ?></strong>! Kamu sudah login.</p>
    <p><a class="btn" href="dashboard.php">Buka Profil Saya</a></p>
  <?php else: ?>
    <p>Ini project UAS: sistem login dengan password hash, remember me, dan lupa password.</p>
    <p><a class="btn" href="login.php">Login</a> <a class="btn secondary" href="register.php">Daftar</a></p>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
