<?php
require_once __DIR__ . '/../config.php';

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function redirect($url) { header("Location: $url"); exit; }

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        die('Token CSRF tidak valid. Kembali dan coba lagi.');
    }
}

// flash('error', 'pesan') untuk set, flash('error') untuk ambil sekali
function flash($key, $value = null) {
    if ($value !== null) { $_SESSION['flash'][$key] = $value; return null; }
    $v = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $v;
}

function login_user($u) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $u['id'];
}

// ---- Remember me: simpan hash token di DB, token asli di cookie ----
function set_remember_cookie($pdo, $uid) {
    $token = bin2hex(random_bytes(32));
    $exp = time() + 60 * 60 * 24 * 30; // 30 hari
    $pdo->prepare("UPDATE users SET remember_token=?, remember_expires=? WHERE id=?")
        ->execute([hash('sha256', $token), date('Y-m-d H:i:s', $exp), $uid]);
    setcookie('remember', $uid . ':' . $token, ['expires' => $exp, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
}
function clear_remember($pdo, $uid = null) {
    if ($uid) $pdo->prepare("UPDATE users SET remember_token=NULL, remember_expires=NULL WHERE id=?")->execute([$uid]);
    setcookie('remember', '', time() - 3600, '/');
}

// Mengembalikan data user yang sedang login (dari session atau cookie remember) atau null
function current_user($pdo) {
    if (!empty($_SESSION['user_id'])) {
        $st = $pdo->prepare("SELECT * FROM users WHERE id=?");
        $st->execute([$_SESSION['user_id']]);
        $u = $st->fetch();
        if ($u) return $u;
        unset($_SESSION['user_id']);
    }
    if (!empty($_COOKIE['remember']) && strpos($_COOKIE['remember'], ':') !== false) {
        [$uid, $token] = explode(':', $_COOKIE['remember'], 2);
        $st = $pdo->prepare("SELECT * FROM users WHERE id=? AND remember_expires > NOW()");
        $st->execute([(int)$uid]);
        $u = $st->fetch();
        if ($u && $u['remember_token'] && hash_equals($u['remember_token'], hash('sha256', $token))) {
            login_user($u);
            return $u;
        }
        clear_remember($pdo);
    }
    return null;
}

function require_login($pdo) {
    $u = current_user($pdo);
    if (!$u) { flash('error', 'Silakan login terlebih dahulu.'); redirect('login.php'); }
    return $u;
}
function require_admin($pdo) {
    $u = require_login($pdo);
    if ($u['role'] !== 'admin') { http_response_code(403); die('Akses ditolak: khusus admin.'); }
    return $u;
}
