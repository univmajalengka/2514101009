<?php
require 'koneksi.php';
require 'fungsi.php';

function kembali($pesan) {
    header('Location: index.php?error=' . urlencode($pesan));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') kembali('Permintaan tidak valid.');

$nama    = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
if ($nama === '' || $telepon === '' || $alamat === '') kembali('Data pembeli wajib diisi.');
if (empty($_POST['umur'])) kembali('Pembelian hanya untuk usia 18 tahun ke atas.');

// Ambil jumlah yang dipesan (hanya yang > 0)
$qty = [];
foreach (($_POST['qty'] ?? []) as $id => $jml) {
    $id = (int)$id; $jml = (int)$jml;
    if ($id > 0 && $jml > 0) $qty[$id] = $jml;
}
if (!$qty) kembali('Pilih minimal satu produk.');

try {
    $conn->begin_transaction();

    // Harga diambil dari database (bukan dari browser) agar tidak bisa dimanipulasi
    $ids = array_keys($qty);
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $conn->prepare("SELECT id, nama, harga, stok FROM produk WHERE id IN ($in) FOR UPDATE");
    $stmt->bind_param(str_repeat('i', count($ids)), ...$ids);
    $stmt->execute();
    $rows = [];
    foreach ($stmt->get_result() as $r) $rows[$r['id']] = $r;

    $totalBelanja = 0;
    $detail = [];
    foreach ($qty as $id => $jml) {
        if (!isset($rows[$id])) throw new Exception('Produk tidak ditemukan.');
        $r = $rows[$id];
        if ($jml > $r['stok']) throw new Exception('Stok ' . $r['nama'] . ' tidak mencukupi.');
        $sub = $r['harga'] * $jml;
        $totalBelanja += $sub;
        $detail[] = [$id, $r['nama'], $r['harga'], $jml, $sub];
    }

    // Hitung diskon dengan prosedur hitungDiskon()
    $diskon     = (int)round(hitungDiskon($totalBelanja));
    $totalBayar = $totalBelanja - $diskon;

    $s = $conn->prepare("INSERT INTO pesanan (nama_pembeli, telepon, alamat, total_belanja, diskon, total_bayar) VALUES (?,?,?,?,?,?)");
    $s->bind_param('sssiii', $nama, $telepon, $alamat, $totalBelanja, $diskon, $totalBayar);
    $s->execute();
    $pesananId = $conn->insert_id;

    $sd = $conn->prepare("INSERT INTO detail_pesanan (pesanan_id, produk_id, nama_produk, harga, jumlah, subtotal) VALUES (?,?,?,?,?,?)");
    $su = $conn->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
    foreach ($detail as [$pid, $pn, $ph, $pj, $psub]) {
        $sd->bind_param('iisiii', $pesananId, $pid, $pn, $ph, $pj, $psub);
        $sd->execute();
        $su->bind_param('ii', $pj, $pid);
        $su->execute();
    }

    $conn->commit();
    header('Location: sukses.php?id=' . $pesananId);
    exit;
} catch (Exception $e) {
    $conn->rollback();
    kembali($e->getMessage());
}
