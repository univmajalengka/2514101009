<?php
// Halaman melihat data pesanan. Untuk dipakai sungguhan, lindungi dengan login/password.
require 'koneksi.php';
require 'fungsi.php';
$list = $conn->query("SELECT * FROM pesanan ORDER BY id DESC")->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Pesanan</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="wrap" style="padding-top:40px;padding-bottom:60px">
  <h1 style="color:var(--gold2)">Data Pesanan</h1>
  <div style="overflow-x:auto">
  <table>
    <tr><th>#</th><th>Tanggal</th><th>Pembeli</th><th>Telepon</th><th>Alamat</th><th class="r">Belanja</th><th class="r">Diskon</th><th class="r">Bayar</th></tr>
    <?php foreach ($list as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td><td><?= e($p['tanggal']) ?></td><td><?= e($p['nama_pembeli']) ?></td>
      <td><?= e($p['telepon']) ?></td><td><?= e($p['alamat']) ?></td>
      <td class="r"><?= rupiah($p['total_belanja']) ?></td><td class="r"><?= rupiah($p['diskon']) ?></td><td class="r"><?= rupiah($p['total_bayar']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table></div>
  <a href="index.php" style="color:var(--gold)">← Kembali ke toko</a>
</div>
</body></html>