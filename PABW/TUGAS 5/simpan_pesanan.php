<?php
include 'koneksi.php';
$nama=$_POST['nama_pemesan']??''; $alamat=$_POST['alamat']??''; $hp=$_POST['no_hp']??'';
$produk=$_POST['produk']??''; $jumlah=(int)($_POST['jumlah']??0); $catatan=$_POST['catatan']??'';

$harga_produk = [
    "Telor Gabus (1 kg)" => 60000, "Kacang Bandung (5 kg)" => 110000, "Keripik Singkong (1 kg)" => 25000,
    "Kuping Gajah (bungkus)" => 20000, "Astor Coklat (4 kg)" => 85000, "Astor Vanila (4 kg)" => 85000,
    "Astor Stroberi (4 kg)" => 85000, "Telor Gabus (2K)" => 2000, "Kacang Bandung (2K)" => 2000,
    "Keripik Singkong (2K)" => 2000, "Kuping Gajah (2K)" => 2000, "Astor (2K)" => 2000,
];
$total = ($harga_produk[$produk]??0) * $jumlah;

$stmt = mysqli_prepare($koneksi, "INSERT INTO pesanan (nama_pemesan, alamat, no_hp, produk, jumlah, total_harga, catatan) VALUES (?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssssiis", $nama, $alamat, $hp, $produk, $jumlah, $total, $catatan);
$sukses = mysqli_stmt_execute($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Berhasil</title>
<style>
  body { background: #5d2e0c url('gambar/background-toko.jpg') center/cover fixed; min-height: 100vh; font-family:sans-serif; display:flex; align-items:center; justify-content:center; }
  body::before { content:""; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.55); z-index:-1; }
  .box { background: #fff; padding: 40px; border-radius: 15px; text-align: center; max-width: 500px; }
  h1 { color: #8b4513; margin-bottom: 20px; }
  p { margin-bottom: 10px; }
  .btn-wa { display: inline-block; background: #25d366; color: #fff; padding: 12px 24px; border-radius: 30px; text-decoration: none; font-weight: bold; margin-top: 20px; }
</style>
</head>
<body>
<div class="box">
  <?php if ($sukses): ?>
    <h1>✅ Pesanan Berhasil!</h1>
    <p>Terima kasih, <strong><?= htmlspecialchars($nama) ?></strong>.</p>
    <p>Total: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>
    <a class="btn-wa" target="_blank" href="https://wa.me/6281234567890?text=Konfirmasi%20Pesanan%20Toko%20M%20Rasya%20a.n%20<?= urlencode($nama) ?>">💬 Konfirmasi via WA</a>
    <br><br><a href="index.html" style="color:#8b4513;">← Kembali</a>
  <?php else: ?>
    <h1>❌ Gagal</h1>
    <a href="pesan.php" style="color:#8b4513;">← Coba Lagi</a>
  <?php endif; ?>
</div>
</body>
</html>