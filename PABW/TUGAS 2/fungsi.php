<?php
// Prosedur (fungsi) untuk menghitung diskon berdasarkan total belanja
function hitungDiskon($totalBelanja) {
    $diskon = 0;
    if ($totalBelanja >= 100000) {
        $diskon = 0.1 * $totalBelanja;   // Diskon 10% untuk >= Rp. 100.000
    } elseif ($totalBelanja >= 50000) {
        $diskon = 0.05 * $totalBelanja;  // Diskon 5% untuk >= Rp. 50.000
    }
    return $diskon;
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

function e($teks) {
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// Tampilan gambar produk; jika file belum ada, tampilkan nama sebagai placeholder
function gambarProduk($nama, $file) {
    if ($file && file_exists(__DIR__ . '/images/' . $file)) {
        return '<img src="images/' . e($file) . '" alt="' . e($nama) . '">';
    }
    return '<div class="ph"><span>' . e($nama) . '</span><small>ganti dengan gambar: images/' . e($file ?: 'nama-file.jpg') . '</small></div>';
}
