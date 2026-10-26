<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Daftar Pesanan</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',sans-serif; }
  body { background: #5d2e0c url('gambar/background-toko.jpg') center/cover fixed; min-height: 100vh; }
  body::before { content:""; position:fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.55); z-index:-1; }
  nav { background: rgba(139,69,19,0.95); padding: 15px 40px; display: flex; justify-content: space-between; align-items: center; }
  nav .logo { color:#fff; font-size:1.5rem; font-weight:bold; }
  nav .logo span { color:#ffd700; }
  nav ul { list-style:none; display:flex; gap:10px; }
  nav ul li a { color:#fff; text-decoration:none; padding:8px 16px; border-radius:6px; }
  nav ul li a.active { background:#ffd700; color:#8b4513; }
  .box { background: #fff; max-width: 1000px; margin: 40px auto; padding: 30px; border-radius: 15px; overflow-x: auto; }
  table { width: 100%; border-collapse: collapse; margin-top: 15px; }
  th { background: #8b4513; color: #ffd700; padding: 12px; text-align: left; }
  td { padding: 10px; border-bottom: 1px solid #ddd; }
</style>
</head>
<body>
<nav>
  <div class="logo">Toko Kue <span>M Rasya</span></div>
  <ul>
    <li><a href="index.html">Beranda</a></li>
    <li><a href="pesan.php">Pesan</a></li>
    <li><a href="daftar_pesanan.php" class="active">Daftar Pesanan</a></li>
  </ul>
</nav>
<div class="box">
  <h2>Daftar Pesanan Masuk</h2>
  <?php
    $q = mysqli_query($koneksi, "SELECT * FROM pesanan ORDER BY tanggal_pesan DESC");
    if (mysqli_num_rows($q) === 0) {
      echo "<p style='margin-top:15px;'>Belum ada pesanan.</p>";
    } else {
      echo "<table><tr><th>No</th><th>Nama</th><th>No HP</th><th>Produk</th><th>Total</th></tr>";
      $no=1;
      while ($r = mysqli_fetch_assoc($q)) {
        echo "<tr><td>{$no}</td><td>{$r['nama_pemesan']}</td><td>{$r['no_hp']}</td><td>{$r['produk']}</td><td>Rp ".number_format($r['total_harga'])."</td></tr>";
        $no++;
      }
      echo "</table>";
    }
  ?>
</div>
</body>
</html>