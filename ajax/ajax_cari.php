<?php
session_start();
if (!isset($_SESSION['login'])) {
    http_response_code(403);
    exit;
}

require '../functions.php';
$keyword = $_GET['keyword'] ?? '';
$produk  = $keyword === ''
    ? query("SELECT * FROM produk ORDER BY id DESC")
    : cari($keyword);
?>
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
