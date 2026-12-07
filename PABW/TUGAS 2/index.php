<?php
require 'koneksi.php';
require 'fungsi.php';
$produk = $conn->query("SELECT * FROM produk WHERE stok > 0 ORDER BY merek, nama")->fetch_all(MYSQLI_ASSOC);
$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Toko Roko Premium</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><div class="wrap">
  <div class="logo">Tembakau &amp; Co.</div>
  <div class="warn">Khusus usia 18 tahun ke atas</div>
</div></header>

<section class="hero"><div class="wrap">
  <h1>Koleksi Pilihan, Pelayanan Terbaik</h1>
  <p>Pesan langsung secara online dan nikmati diskon otomatis sesuai total belanja Anda.</p>
  <div class="promo">
    <div>Belanja ≥ Rp 50.000 &rarr; Diskon 5%</div>
    <div>Belanja ≥ Rp 100.000 &rarr; Diskon 10%</div>
  </div>
</div></section>

<main class="wrap">
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

<form action="proses_pesan.php" method="post" class="layout" id="formPesan">
  <section>
    <h2 style="margin-bottom:20px">Daftar Produk</h2>
    <div class="grid">
    <?php foreach ($produk as $p): ?>
      <div class="card">
        <div class="thumb"><?= gambarProduk($p['nama'], $p['gambar']) ?></div>
        <div class="info">
          <div class="merek"><?= e($p['merek']) ?></div>
          <h3><?= e($p['nama']) ?></h3>
          <div class="harga"><?= rupiah($p['harga']) ?></div>
          <div class="qty" data-harga="<?= (int)$p['harga'] ?>" data-nama="<?= e($p['nama']) ?>" data-stok="<?= (int)$p['stok'] ?>">
            <button type="button" class="min">−</button>
            <input type="number" name="qty[<?= (int)$p['id'] ?>]" value="0" min="0" max="<?= (int)$p['stok'] ?>">
            <button type="button" class="plus">+</button>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (!$produk): ?><p style="color:var(--muted)">Belum ada produk. Import database.sql terlebih dahulu.</p><?php endif; ?>
    </div>
  </section>

  <aside>
    <h2>Pesanan Anda</h2>
    <div id="daftar">Belum ada produk dipilih.</div>
    <div class="row"><span>Total belanja</span><span id="tBelanja">Rp 0</span></div>
    <div class="row diskon"><span>Diskon <span id="persen"></span></span><span id="tDiskon">− Rp 0</span></div>
    <div class="row total"><span>Total bayar</span><span id="tBayar">Rp 0</span></div>

    <label>Nama lengkap</label>
    <input type="text" name="nama" required maxlength="100">
    <label>No. telepon / WhatsApp</label>
    <input type="tel" name="telepon" required maxlength="20">
    <label>Alamat pengiriman</label>
    <textarea name="alamat" rows="3" required></textarea>

    <label class="cek"><input type="checkbox" name="umur" value="1" required>
      Saya menyatakan berusia minimal 18 tahun.</label>
    <button class="btn" id="btnPesan" type="submit" disabled>Pesan Sekarang</button>
  </aside>
</form>
</main>

<footer>© <?= date('Y') ?> Tembakau &amp; Co. — Merokok dapat membahayakan kesehatan Anda.</footer>

<script>
// Logika diskon sama dengan hitungDiskon() di PHP (server tetap menghitung ulang)
function hitungDiskon(total){
  if (total >= 100000) return {d: total*0.10, p: '10%'};
  if (total >= 50000)  return {d: total*0.05, p: '5%'};
  return {d: 0, p: ''};
}
const rp = n => 'Rp ' + Math.round(n).toLocaleString('id-ID');
const items = document.querySelectorAll('.qty');

function update(){
  let total = 0, html = '';
  items.forEach(el => {
    const q = parseInt(el.querySelector('input').value) || 0;
    if (q > 0){
      const sub = q * el.dataset.harga; total += sub;
      html += `<div><span>${el.dataset.nama} × ${q}</span><span>${rp(sub)}</span></div>`;
    }
  });
  const r = hitungDiskon(total);
  document.getElementById('daftar').innerHTML = html || 'Belum ada produk dipilih.';
  document.getElementById('tBelanja').textContent = rp(total);
  document.getElementById('persen').textContent = r.p ? '(' + r.p + ')' : '';
  document.getElementById('tDiskon').textContent = '− ' + rp(r.d);
  document.getElementById('tBayar').textContent = rp(total - r.d);
  document.getElementById('btnPesan').disabled = total <= 0;
}
items.forEach(el => {
  const inp = el.querySelector('input'), max = parseInt(el.dataset.stok);
  el.querySelector('.plus').onclick = () => { inp.value = Math.min(max, (parseInt(inp.value)||0) + 1); update(); };
  el.querySelector('.min').onclick  = () => { inp.value = Math.max(0, (parseInt(inp.value)||0) - 1); update(); };
  inp.oninput = () => { inp.value = Math.min(max, Math.max(0, parseInt(inp.value)||0)); update(); };
});
update();
</script>
</body>
</html>
