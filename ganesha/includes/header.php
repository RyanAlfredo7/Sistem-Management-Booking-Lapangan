<?php
// header.php : kepala HTML + sidebar ungu. Variabel $judul & $aktif diisi oleh halaman pemanggil.
$menu = [
  'master.php?t=customer'       => ['Pelanggan', '☺'],
  'booking_baru.php' => ['Booking Baru', '＋'],
  'booking.php'      => ['Daftar Booking', '▦'],
  'top_spender.php'  => ['Top Spender', '★'],
  'master.php?t=lapangan'       => ['Lapangan', '▭'],
  'master.php?t=jenis_lapangan' => ['Jenis Lapangan', '▤'],
  'master.php?t=time_slot'      => ['Time Slot', '◷'],
  'master.php?t=paymentMethod' => ['Metode Bayar', '✦'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul) ?> - Ganesha Badminton Center</title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<aside class="sidebar">
  <div class="logo">GBC</div>
  <?php foreach ($menu as $url => [$nama, $ikon]): ?>
    <a href="<?= $url ?>" class="<?= $aktif === $url ? 'on' : '' ?>">
      <span class="ikon"><?= $ikon ?></span><?= $nama ?>
    </a>
  <?php endforeach; ?>
</aside>
<main class="main">
  <header class="topbar">
    <h1><?= e($judul) ?></h1>
    <div class="crumb">Beranda &gt; <b><?= e($judul) ?></b></div>
  </header>
