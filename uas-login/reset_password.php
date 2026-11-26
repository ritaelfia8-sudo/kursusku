<?php
require 'includes/functions.php';
$token = $_GET['token'] ?? ($_POST['token'] ?? '');
$st = $pdo->prepare("SELECT id FROM users WHERE reset_token=? AND reset_expires > NOW()");
$st->execute([hash('sha256', $token)]);
$u = $st->fetch();

$errors = [];
if ($u && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $p1 = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
    if (strlen($p1) < 8) $errors[] = 'Password minimal 8 karakter.';
    if ($p1 !== $p2) $errors[] = 'Konfirmasi password tidak sama.';
    if (!$errors) {
        $pdo->prepare("UPDATE users SET password=?, reset_token=NULL, reset_expires=NULL, remember_token=NULL, remember_expires=NULL WHERE id=?")
            ->execute([password_hash($p1, PASSWORD_DEFAULT), $u['id']]);
        flash('success', 'Password berhasil diubah. Silakan login.');
        redirect('login.php');
    }
}
$title = 'Reset Password';
require 'includes/header.php';
?>
<div class="card narrow">
  <h1>Reset Password</h1>
  <?php if (!$u): ?>
    <div class="alert error">Tautan tidak valid atau sudah kedaluwarsa.</div>
    <p><a href="forgot_password.php">Minta tautan baru</a></p>
  <?php else: ?>
    <?php foreach ($errors as $er): ?><div class="alert error"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= e($token) ?>">
      <label for="password">Password Baru</label>
      <div class="pw">
        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
        <button type="button" class="toggle" data-target="password">Lihat</button>
      </div>
      <label for="password2">Ulangi Password Baru</label>
      <div class="pw">
        <input type="password" id="password2" name="password2" required minlength="8" autocomplete="new-password">
        <button type="button" class="toggle" data-target="password2">Lihat</button>
      </div>
      <button class="btn full">Simpan Password</button>
    </form>
  <?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
