# UAS Project Akhir – Sistem Login (PHP + MySQL)

## Fitur
- Login dengan password ter-hash (`password_hash` / `password_verify`)
- Hiding password (tombol Lihat/Sembunyi)
- Remember me (token acak, hash disimpan di DB, cookie HttpOnly 30 hari)
- Lupa password (token berlaku 1 jam, sekali pakai)
- Halaman Profil/Dashboard setelah login + tombol Logout / Login
- Tabel `users` (role user/admin) di database phpMyAdmin
- Navbar tetap bisa diakses di semua halaman
- Proteksi: prepared statement (PDO), CSRF token, escape output, regenerate session ID

## Cara menjalankan (Laragon)
1. Salin folder ini ke `C:\laragon\www\uas-login`
2. Buka Laragon, klik **Start All** (Apache/Nginx + MySQL)
3. Buka phpMyAdmin (`http://localhost/phpmyadmin`, atau klik kanan Laragon > MySQL/Database), lalu **Import** `database.sql`
   - Alternatif: buka HeidiSQL dari Laragon (tombol Database), lalu File > Run SQL file > pilih `database.sql`
4. Buka `http://localhost/uas-login/`
   - Jika Auto Virtual Host aktif: `http://uas-login.test`

## Konfigurasi
Default Laragon: user `root`, password kosong (sudah sesuai `config.php`).

## Akun contoh (password: `password`)
- admin / admin@example.com
- budi / budi@example.com
