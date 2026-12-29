<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

require 'functions.php';
$id = (int) $_GET['id'];
$data = query("SELECT * FROM produk WHERE id = $id");
if (empty($data)) {
    header('Location: index.php');
    exit;
}
$p = $data[0];

if (isset($_POST['ubah'])) {
    $hasil = ubah($_POST);
    if ($hasil >= 0) {
        echo "<script>
            alert('Data produk berhasil diubah!');
            document.location.href = 'index.php';
        </script>";
        exit;
    } else {
        echo "<script>alert('Data produk gagal diubah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah Produk - Abi Zen Store</title>
</head>
<body>
  <h3>Form Ubah Data Produk - Abi Zen Store</h3>
  <form action="" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= (int) $p['id']; ?>">
    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars(basename($p['gambar'])); ?>">
    <ul>
      <li>
        <label>Kode Produk :
          <input type="text" name="kode_produk" maxlength="9" required value="<?= htmlspecialchars($p['kode_produk']); ?>">
        </label>
      </li>
      <li>
        <label>Nama Produk :
          <input type="text" name="nama_produk" required value="<?= htmlspecialchars($p['nama_produk']); ?>">
        </label>
      </li>
      <li>
        <label>Kategori :
          <input type="text" name="kategori" required value="<?= htmlspecialchars($p['kategori']); ?>">
        </label>
      </li>
      <li>
        <label>Harga :
          <input type="number" name="harga" min="0" required value="<?= (int) $p['harga']; ?>">
        </label>
      </li>
      <li>
        <label>Stok :
          <input type="number" name="stok" min="0" required value="<?= (int) $p['stok']; ?>">
        </label>
      </li>
      <li>
        <label>Deskripsi :
          <textarea name="deskripsi" rows="4" cols="35" required><?= htmlspecialchars($p['deskripsi']); ?></textarea>
        </label>
      </li>
      <li>
        <label>Gambar :
          <input type="file" name="gambar" class="gambar" onchange="previewImage()">
        </label>
        <img src="img/<?= htmlspecialchars(basename($p['gambar'])); ?>" width="120" style="display: block; margin-top: 8px;" class="img-preview" alt="Pratinjau Gambar">
      </li>
      <li>
        <button type="submit" name="ubah">Ubah Produk!</button>
      </li>
    </ul>
  </form>
  <p><a href="detail.php?id=<?= (int) $p['id']; ?>">Kembali ke Detail Produk</a></p>
  <script src="js/script.js"></script>
</body>
</html>
