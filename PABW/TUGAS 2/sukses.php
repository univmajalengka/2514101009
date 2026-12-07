<?php
require 'koneksi.php';
require 'fungsi.php';

$id = (int)($_GET['id'] ?? 0);

$s = $conn->prepare("SELECT * FROM pesanan WHERE id = ?");
$s->bind_param('i', $id);
$s->execute();
$p = $s->get_result()->fetch_assoc();

if (!$p) {
    header('Location: index.php');
    exit;
}

$d = $conn->prepare("SELECT * FROM detail_pesanan WHERE pesanan_id = ?");
$d->bind_param('i', $id);
$d->execute();
$detail = $d->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Terima Kasih - Tembakau & Co.</title>
<link rel="stylesheet" href="style.css">
<style>
  .centang{width:70px;height:70px;border:2px solid var(--gold);border-radius:50%;
           display:flex;align-items:center;justify-content:center;
           font-size:2rem;color:var(--gold2);margin:0 auto 18px}
  .tengah{text-align:center}
  .ucapan{font-size:1.9rem;color:var(--gold2);margin-bottom:8px}
  .sub{color:var(--muted);margin-bottom:6px}
  .catatan{margin-top:22px;padding:14px;border:1px dashed var(--line);border-radius:4px;
           font-size:.85rem;color:var(--muted);text-align:center}
</style>
</head>
<body>
<div class="box">

  <div class="tengah">
    <div class="centang">✓</div>
    <h1 class="ucapan">Terima kasih sudah berbelanja di toko kami!</h1>
    <p class="sub">Halo <b style="color:var(--text)"><?= e($p['nama_pembeli']) ?></b>, pesanan Anda berhasil kami terima.</p>
    <p class="sub">No. pesanan: <b style="color:var(--gold2)">#<?= (int)$p['id'] ?></b> &nbsp;•&nbsp; <?= e($p['tanggal']) ?></p>
  </div>

  <table>
    <tr><th>Produk</th><th class="r">Harga</th><th class="r">Qty</th><th class="r">Subtotal</th></tr>
    <?php foreach ($detail as $x): ?>
    <tr>
      <td><?= e($x['nama_produk']) ?></td>
      <td class="r"><?= rupiah($x['harga']) ?></td>
      <td class="r"><?= (int)$x['jumlah'] ?></td>
      <td class="r"><?= rupiah($x['subtotal']) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

  <div class="row"><span>Total belanja</span><span><?= rupiah($p['total_belanja']) ?></span></div>
  <div class="row diskon"><span>Diskon</span><span>− <?= rupiah($p['diskon']) ?></span></div>
  <div class="row total"><span>Total yang harus dibayar</span><span><?= rupiah($p['total_bayar']) ?></span></div>

  <div class="catatan">
    Pesanan Anda akan segera kami proses dan kami hubungi melalui nomor
    <b style="color:var(--text)"><?= e($p['telepon']) ?></b>.<br>
    Kami tunggu kedatangan Anda kembali.
  </div>

  <a class="btn" href="index.php">Kembali Berbelanja</a>
</div>
</body>
</html>
