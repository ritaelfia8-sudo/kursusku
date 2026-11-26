<?php
// Sesuaikan dengan MySQL kamu (default XAMPP: root tanpa password)
const DB_HOST = 'localhost';
const DB_NAME = 'uas_login';
const DB_USER = 'root';
const DB_PASS = '';

// true  = link reset password ditampilkan di layar (untuk demo/localhost tanpa email)
// false = seharusnya dikirim lewat email (butuh SMTP)
const DEMO_SHOW_RESET_LINK = true;

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL hidup & database.sql sudah diimport.');
}
