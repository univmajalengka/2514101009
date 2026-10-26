<?php
$produk_list = [
    "Telor Gabus (1 kg)" => 60000, "Kacang Bandung (5 kg)" => 110000,
    "Keripik Singkong (1 kg)" => 25000, "Kuping Gajah (bungkus)" => 20000,
    "Astor Coklat (4 kg)" => 85000, "Astor Vanila (4 kg)" => 85000, "Astor Stroberi (4 kg)" => 85000,
    "Telor Gabus (2K)" => 2000, "Kacang Bandung (2K)" => 2000, "Keripik Singkong (2K)" => 2000,
    "Kuping Gajah (2K)" => 2000, "Astor (2K)" => 2000,
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pesan Kue - Toko Kue M Rasya</title>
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
  .form-pesan { background: rgba(255,255,255,0.97); max-width: 600px; margin: 40px auto; padding: 30px; border-radius: 15px; }
  .form-pesan h2 { color:#8b4513; margin-bottom:15px; }
  .form-group { margin-bottom:15px; }
  .form-group label { display:block; font-weight:bold; margin-bottom:5px; }
  .form-group input, .form-group select, .form-group textarea { width:100%; padding:10px; border:1px solid #ccc; border-radius:5px; }
  .form-row { display:grid; grid-template-columns:1fr 1fr; gap:15px; }
  .total-box { background:#8b4513; color:#ffd700; padding:15px; border-radius:8px; font-weight:bold; display:flex; justify-content:space-between; margin:20px 0; }
  .btn-submit { background:#ffd700; color:#8b4513; border:none; padding:12px; width:100%; font-weight:bold; border-radius:8px; cursor:pointer; }
</style>
</head>
<body>
<nav>
  <div class="logo">Toko Kue <span>M Rasya</span></div>
  <ul>
    <li><a href="index.html">Beranda</a></li>
    <li><a href="pesan.php" class="active">Pesan</a></li>
    <li><a href="daftar_pesanan.php">Daftar Pesanan</a></li>
  </ul>
</nav>
<div class="form-pesan">
  <h2>Form Pemesanan</h2>
  <form action="simpan_pesanan.php" method="POST">
    <div class="form-group"><label>Nama Pemesan *</label><input type="text" name="nama_pemesan" required></div>
    <div class="form-group"><label>Alamat Lengkap *</label><textarea name="alamat" required></textarea></div>
    <div class="form-group"><label>No HP *</label><input type="tel" name="no_hp" pattern="[0-9]{10,15}" required></div>
    <div class="form-row">
      <div class="form-group">
        <label>Pilih Produk *</label>
        <select id="produk" name="produk" required onchange="hitungTotal()">
          <option value="">-- Pilih --</option>
          <?php foreach ($produk_list as $nama => $harga): ?>
            <option value="<?= htmlspecialchars($nama) ?>" data-harga="<?= $harga ?>"><?= htmlspecialchars($nama) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Jumlah *</label><input type="number" id="jumlah" name="jumlah" min="1" value="1" required oninput="hitungTotal()"></div>
    </div>
    <div class="form-group"><label>Catatan</label><textarea name="catatan"></textarea></div>
    <div class="total-box"><span>Total:</span><span id="total">Rp 0</span></div>
    <button type="submit" class="btn-submit">🛒 Pesan Sekarang</button>
  </form>
</div>
<script>
function hitungTotal(){
  const s=document.getElementById('produk');
  const j=parseInt(document.getElementById('jumlah').value)||0;
  const h=parseInt(s.options[s.selectedIndex]?.dataset.harga||0);
  document.getElementById('total').textContent='Rp '+(h*j).toLocaleString('id-ID');
}
</script>
</body>
</html>