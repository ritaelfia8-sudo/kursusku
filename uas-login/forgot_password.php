<?php
require 'includes/functions.php';
$link = null; $sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $st = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $st->execute([$email]);
    if ($u = $st->fetch()) {
        $token = bin2hex(random_bytes(32));
        $pdo->prepare("UPDATE users SET reset_token=?, reset_expires=DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE id=?")
            ->execute([hash('sha256', $token), $u['id']]);
        $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        $link = "http://{$_SERVER['HTTP_HOST']}{$dir}/reset_password.php?token={$token}";
        // Produksi: kirim $link lewat email (PHPMailer/SMTP)
    }
    $sent = true; // pesan sama agar email terdaftar tidak bisa ditebak
}
$title = 'Lupa Password';
require 'includes/header.php';
?>
<div class="card narrow">
  <h1>Lupa Password</h1>
  <?php if ($sent): ?>
    <div class="alert success">Jika email terdaftar, tautan reset password sudah dibuat (berlaku 1 jam).</div>
    <?php if ($link && DEMO_SHOW_RESET_LINK): ?>
      <div class="alert info"><strong>Mode demo:</strong> klik tautan ini untuk reset password<br>
        <a href="<?= e($link) ?>">Reset password sekarang</a></div>
    <?php endif; ?>
  <?php endif; ?>
  <form method="post">
    <?= csrf_field() ?>
    <label for="email">Email terdaftar</label>
    <input type="email" id="email" name="email" required autofocus>
    <button class="btn full">Buat Tautan Reset</button>
  </form>
  <p class="muted"><a href="login.php">Kembali ke login</a></p>
</div>
<?php require 'includes/footer.php'; ?>
