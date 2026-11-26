# Test Case Manual - Pertemuan 10

| No | Skenario | Input utama | Hasil yang diharapkan | Hasil aktual | Status |
|----|----------|-------------|-----------------------|--------------|--------|
| 1 | Simpan data valid | WEB-101, Web Dasar, 300000, open | Data tersimpan, redirect ke index, pesan sukses | Data tersimpan di MySQL dan tampil di daftar /courses | Lulus |
| 2 | Kode kosong | code kosong | Validasi gagal, data tidak tersimpan | Browser menahan dengan pesan "Harap isi bidang ini", data tidak masuk tabel | Lulus |
| 3 | Kode duplikat | WEB-101 kedua kali | Ditolak oleh rule unique | (isi setelah dites) | (belum dites) |
| 4 | Nama kosong | name kosong | Validasi gagal | (isi setelah dites) | (belum dites) |
| 5 | Biaya negatif | fee = -1000 | Ditolak karena min:0 | (isi setelah dites) | (belum dites) |
| 6 | Kuota 0 | quota = 0 | Ditolak karena min:1 | (isi setelah dites) | (belum dites) |
| 7 | Status tidak valid | ubah manual menjadi active | Ditolak karena hanya draft/open/closed | (isi setelah dites) | (belum dites) |
| 8 | Daftar tampil ulang | Reload /courses | Data tetap ada karena berasal dari MySQL | (isi setelah dites) | (belum dites) |