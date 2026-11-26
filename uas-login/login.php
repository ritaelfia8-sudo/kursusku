<?php
require 'includes/functions.php';
if (current_user($pdo)) redirect('dashboard.php');

$error = ''; $old = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $identity = trim($_POST['identity'] ?? '');
    $pass     = $_POST['password'] ?? '';
    $old      = $identity;

    $st = $pdo->prepare("SELECT * FROM users WHERE username=? OR email=? LIMIT 1");
    $st->execute([$identity, $identity]);
    $u = $st->fetch();

    if ($u && password_verify($pass, $u['password'])) {
        login_user($u);
        if (!empty($_POST['remember'])) set_remember_cookie($pdo, $u['id']);
        flash('success', 'Login berhasil. Selamat datang, ' . $u['nama'] . '!');
        redirect('dashboard.php');
    }
    $error = 'Username/email atau password salah.';
}
$title = 'Login';
require 'includes/header.php';
?>
<div class="card narrow">
  <h1>Login</h1>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="on">
    <?= csrf_field() ?>
    <label for="identity">Username atau Email</label>
    <input type="text" id="identity" name="identity" value="<?= e($old) ?>" required autocomplete="username" autofocus>

    <label for="password">Password</label>
    <div class="pw">
      <input type="password" id="password" name="password" required autocomplete="current-password">
      <button type="button" class="toggle" data-target="password">Lihat</button>
    </div>

    <div class="row">
      <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
      <a href="forgot_password.php">Lupa password?</a>
    </div>
    <button class="btn full">Login</button>
  </form>
  <p class="muted">Belum punya akun? <a href="register.php">Daftar</a></p>
</div>
<?php require 'includes/footer.php'; ?>
