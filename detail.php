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
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk - Abi Zen Store</title>
</head>
<body>
  <h3>Detail Produk - Abi Zen Store</h3>
  <ul>
    <li><img src="img/<?= htmlspecialchars(basename($p['gambar'])); ?>" width="180" alt="<?= htmlspecialchars($p['nama_produk']); ?>"></li>
    <li>Kode Produk : <?= htmlspecialchars($p['kode_produk']); ?></li>
    <li>Nama Produk : <?= htmlspecialchars($p['nama_produk']); ?></li>
    <li>Kategori : <?= htmlspecialchars($p['kategori']); ?></li>
    <li>Harga : Rp <?= number_format((int) $p['harga'], 0, ',', '.'); ?></li>
    <li>Stok : <?= (int) $p['stok']; ?></li>
    <li>Deskripsi : <?= htmlspecialchars($p['deskripsi']); ?></li>
    <li>
      <a href="ubah.php?id=<?= (int) $p['id']; ?>">Ubah</a> |
      <a href="hapus.php?id=<?= (int) $p['id']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
    </li>
    <li><a href="index.php">Kembali ke Daftar Produk</a></li>
  </ul>
</body>
</html>
