<?php
date_default_timezone_set('Asia/Makassar'); // zona waktu Bali (WITA)
// config.php : koneksi MySQL (PDO) dan fungsi bantu yang dipakai semua halaman.
// Sesuaikan user/password jika MySQL kamu berbeda (XAMPP default: root, tanpa password).
$pdo = new PDO(
  'mysql:host=127.0.0.1;port=3308;dbname=db_bookingbadminton;charset=utf8mb4',
'root', 'Yan123',
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);

// Mengamankan teks sebelum ditampilkan (mencegah XSS)
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Format angka menjadi Rupiah, contoh: 80000 -> Rp80.000
function rp($n) { return 'Rp' . number_format((float)$n, 0, ',', '.'); }

// Membuat ID berikutnya, contoh: nextId($pdo,'booking','booking_ID','B') -> B005
function nextId($pdo, $table, $col, $prefix) {
  $max = $pdo->query("SELECT MAX($col) FROM $table")->fetchColumn();
  $n = $max ? (int)substr($max, strlen($prefix)) + 1 : 1;
  return $prefix . str_pad($n, 3, '0', STR_PAD_LEFT);
}
