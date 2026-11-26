<?php
require 'includes/functions.php';
if (current_user($pdo)) redirect('dashboard.php');

$errors = []; $old = ['nama' => '', 'username' => '', 'email' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old['nama']     = trim($_POST['nama'] ?? '');
    $old['username'] = trim($_POST['username'] ?? '');
    $old['email']    = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if ($old['nama'] === '') $errors[] = 'Nama wajib diisi.';
    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $old['username'])) $errors[] = 'Username 3-30 karakter (huruf, angka, underscore).';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid.';
    if (strlen($pass) < 8) $errors[] = 'Password minimal 8 karakter.';
    if ($pass !== $pass2) $errors[] = 'Konfirmasi password tidak sama.';

    if (!$errors) {
        $st = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username=? OR email=?");
        $st->execute([$old['username'], $old['email']]);
        if ($st->fetchColumn() > 0) $errors[] = 'Username atau email sudah terdaftar.';
    }
    if (!$errors) {
        $pdo->prepare("INSERT INTO users (nama, username, email, password) VALUES (?,?,?,?)")
            ->execute([$old['nama'], $old['username'], $old['email'], password_hash($pass, PASSWORD_DEFAULT)]);
        flash('success', 'Pendaftaran berhasil. Silakan login.');
        redirect('login.php');
    }
}
$title = 'Daftar';
require 'includes/header.php';
?>
<div class="card narrow">
  <h1>Daftar Akun</h1>
  <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label for="nama">Nama Lengkap</label>
    <input type="text" id="nama" name="nama" value="<?= e($old['nama']) ?>" required>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" required autocomplete="username">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" required autocomplete="email">
    <label for="password">Password</label>
    <div class="pw">
      <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
      <button type="button" class="toggle" data-target="password">Lihat</button>
    </div>
    <label for="password2">Ulangi Password</label>
    <div class="pw">
      <input type="password" id="password2" name="password2" required minlength="8" autocomplete="new-password">
      <button type="button" class="toggle" data-target="password2">Lihat</button>
    </div>
    <button class="btn full">Daftar</button>
  </form>
  <p class="muted">Sudah punya akun? <a href="login.php">Login</a></p>
</div>
<?php require 'includes/footer.php'; ?>
