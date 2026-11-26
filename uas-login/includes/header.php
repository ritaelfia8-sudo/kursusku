<?php
$user  = $user ?? current_user($pdo);
$title = $title ?? 'UAS Project';
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<nav class="nav">
  <a class="brand" href="index.php">UAS Project</a>
  <div class="links">
    <a href="index.php">Beranda</a>
    <?php if ($user): ?>
      <a href="dashboard.php">Profil Saya</a>
      <?php if ($user['role'] === 'admin'): ?><a href="admin.php">Data User</a><?php endif; ?>
      <form action="logout.php" method="post" class="inline">
        <?= csrf_field() ?>
        <button class="btn-link">Logout (<?= e($user['username']) ?>)</button>
      </form>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Daftar</a>
    <?php endif; ?>
  </div>
</nav>
<main class="container">
<?php foreach (['success', 'error'] as $t): if ($m = flash($t)): ?>
  <div class="alert <?= $t ?>"><?= e($m) ?></div>
<?php endif; endforeach; ?>
