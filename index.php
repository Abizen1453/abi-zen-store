<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

require 'functions.php';
$produk = query("SELECT * FROM produk ORDER BY id DESC");

if (isset($_POST['cari'])) {
    $produk = cari($_POST['keyword'] ?? '');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Produk - Abi Zen Store</title>
</head>
<body>
  <a href="logout.php">Logout</a>
  <h3>Daftar Produk - Abi Zen Store</h3>
  <p>Halo, <strong><?= htmlspecialchars($_SESSION['user'] ?? 'Admin'); ?></strong></p>

  <a href="tambah.php">Tambah Data Produk</a>
  <br><br>

  <form action="" method="POST">
    <input type="text" name="keyword" size="45" placeholder="masukkan kata kunci pencarian..." autocomplete="off" autofocus class="keyword">
    <button type="submit" name="cari" class="tombol-cari">Cari !</button>
  </form>
  <br>

  <div class="container">
    <table border="1" cellpadding="10" cellspacing="0">
      <tr>
        <th>#</th>
        <th>Gambar</th>
        <th>Kode</th>
        <th>Nama Produk</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Aksi</th>
      </tr>
      <?php if (empty($produk)) : ?>
        <tr>
          <td colspan="8">
            <p style="color: red; font-style: italic;">Data produk tidak ditemukan!</p>
          </td>
        </tr>
      <?php endif; ?>
      <?php $i = 1; foreach ($produk as $p) : ?>
        <tr>
          <td><?= $i++; ?></td>
          <td><img src="img/<?= htmlspecialchars(basename($p['gambar'])); ?>" width="70" alt="<?= htmlspecialchars($p['nama_produk']); ?>"></td>
          <td><?= htmlspecialchars($p['kode_produk']); ?></td>
          <td><?= htmlspecialchars($p['nama_produk']); ?></td>
          <td><?= htmlspecialchars($p['kategori']); ?></td>
          <td>Rp <?= number_format((int) $p['harga'], 0, ',', '.'); ?></td>
          <td><?= (int) $p['stok']; ?></td>
          <td><a href="detail.php?id=<?= (int) $p['id']; ?>">Lihat Detail</a></td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>

  <script src="js/script.js"></script>
</body>
</html>
