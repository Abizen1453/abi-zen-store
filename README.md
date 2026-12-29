# Abi Zen Store — Aplikasi Web Database Toko Online

Proyek Akhir UAS Mata Kuliah **Pengembangan Aplikasi Basis Data**  
Nama: **Jenal Abidin**  
NIM: **20230100234**

## Fitur Lengkap
- Autentikasi & Sesi (`registrasi.php`, `login.php`, `logout.php`) dengan `password_hash()`, `password_verify()`, dan `session_regenerate_id()`.
- CRUD Produk (`index.php`, `detail.php`, `tambah.php`, `ubah.php`, `hapus.php`) menggunakan Prepared Statements (`mysqli_prepare`).
- Upload Gambar + Pratinjau (`FileReader` di `js/script.js`) dengan validasi ekstensi (`jpg`, `jpeg`, `png`), MIME type, batas ukuran 5MB, `uniqid()`, dan fallback `img/nophoto.jpg`.
- Pencarian Data SQL `LIKE` & **AJAX Live Search** (`ajax/ajax_cari.php`).

## Cara Menjalankan di XAMPP
1. Ekstrak `abi-zen-store.zip` ke `C:\xampp\htdocs\abi-zen-store\`.
2. Aktifkan **Apache** dan **MySQL** di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin/`, buat database `abi_zen_store` (atau langsung impor `abi_zen_store.sql`).
4. Buka `http://localhost/abi-zen-store/registrasi.php` untuk membuat akun admin, lalu login di `login.php`.
