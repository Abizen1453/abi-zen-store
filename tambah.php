<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

require 'functions.php';

if (isset($_POST['tambah'])) {
    $hasil = tambah($_POST);
    if ($hasil > 0) {
        echo "<script>
            alert('Data produk berhasil ditambahkan!');
            document.location.href = 'index.php';
        </script>";
        exit;
    } elseif ($hasil === 0) {
        echo "<script>alert('Data produk gagal ditambahkan!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Produk - Abi Zen Store</title>
</head>
<body>
  <h3>Form Tambah Data Produk - Abi Zen Store</h3>
  <form action="" method="POST" enctype="multipart/form-data">
    <ul>
      <li>
        <label>Kode Produk :
          <input type="text" name="kode_produk" maxlength="9" autofocus required>
        </label>
      </li>
      <li>
        <label>Nama Produk :
          <input type="text" name="nama_produk" required>
        </label>
      </li>
      <li>
        <label>Kategori :
          <input type="text" name="kategori" required>
        </label>
      </li>
      <li>
        <label>Harga :
          <input type="number" name="harga" min="0" required>
        </label>
      </li>
      <li>
        <label>Stok :
          <input type="number" name="stok" min="0" required>
        </label>
      </li>
      <li>
        <label>Deskripsi :
          <textarea name="deskripsi" rows="4" cols="35" required></textarea>
        </label>
      </li>
      <li>
        <label>Gambar :
          <input type="file" name="gambar" class="gambar" onchange="previewImage()">
        </label>
        <img src="img/nophoto.jpg" width="120" style="display: block; margin-top: 8px;" class="img-preview" alt="Pratinjau Gambar">
      </li>
      <li>
        <button type="submit" name="tambah">Tambah Produk!</button>
      </li>
    </ul>
  </form>
  <p><a href="index.php">Kembali ke Daftar Produk</a></p>
  <script src="js/script.js"></script>
</body>
</html>
