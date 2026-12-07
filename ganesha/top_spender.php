<?php
// top_spender.php : 5 pelanggan dengan total belanja terbesar.
// Hanya booking berstatus Confirmed (= pembayaran Paid) yang dihitung.
require 'config.php';
$judul = 'Top Spender'; $aktif = 'top_spender.php';

// Filter periode (whitelist)
$opsi = ['semua' => 'Semua waktu', 'tahun' => 'Tahun ini', 'bulan' => 'Bulan ini'];
$periode = $_GET['periode'] ?? 'semua';
if (!isset($opsi[$periode])) $periode = 'semua';

$filter = '';
if ($periode === 'bulan') {
  $filter = "AND YEAR(b.booking_date) = YEAR(CURDATE()) AND MONTH(b.booking_date) = MONTH(CURDATE())";
} elseif ($periode === 'tahun') {
  $filter = "AND YEAR(b.booking_date) = YEAR(CURDATE())";
}

$rows = $pdo->query("
  SELECT c.customer_id, c.nama_customer, c.no_telepon,
         COUNT(DISTINCT b.booking_ID) AS jumlah_booking,
         SUM(d.subTotal)              AS total_spend
  FROM booking b
  JOIN detail_booking d ON d.booking_ID  = b.booking_ID
  JOIN customer c       ON c.customer_id = b.customer_id
  WHERE b.bookingStatus = 'Confirmed'
  $filter
  GROUP BY c.customer_id, c.nama_customer, c.no_telepon
  ORDER BY total_spend DESC
  LIMIT 5
")->fetchAll();

$maks   = $rows ? (float)$rows[0]['total_spend'] : 0;
$medali = ['🥇', '🥈', '🥉'];

include 'includes/header.php';
?>
<style>
  .ts-list { background:#fff; border:1px solid #e5e7eb; border-radius:14px; overflow:hidden; max-width:900px; }
  .ts-row { display:grid; grid-template-columns:56px 1fr auto; gap:16px; align-items:center;
            padding:18px 22px; border-bottom:1px solid #e5e7eb; }
  .ts-row:last-child { border-bottom:0; }
  .ts-row.first { background:linear-gradient(90deg,#faf5ff,#fff); }
  .ts-rank { font-size:30px; text-align:center; line-height:1; }
  .ts-rank.plain { font-size:20px; font-weight:700; color:#6b7280; }
  .ts-nama { font-size:18px; font-weight:600; }
  .ts-info { color:#6b7280; font-size:14px; margin-top:2px; }
  .ts-bar { height:6px; background:#ede9fe; border-radius:99px; margin-top:10px; overflow:hidden; }
  .ts-bar span { display:block; height:100%; background:#6d28d9; border-radius:99px; }
  .ts-total { font-size:20px; font-weight:700; color:#16a34a; text-align:right; white-space:nowrap; }
  .ts-kosong { padding:48px 24px; text-align:center; color:#6b7280; }
  @media (max-width:640px) {
    .ts-row { grid-template-columns:40px 1fr; }
    .ts-total { grid-column:2; text-align:left; }
  }
</style>

<nav class="tabs">
  <?php foreach ($opsi as $kode => $label): ?>
    <a href="?periode=<?= $kode ?>" class="<?= $kode === $periode ? 'on' : '' ?>"><?= $label ?></a>
  <?php endforeach; ?>
</nav>

<div class="ts-list">
  <?php if (!$rows): ?>
    <div class="ts-kosong">Belum ada booking yang dibayar pada periode ini.</div>
  <?php else: foreach ($rows as $i => $r):
    $persen = $maks > 0 ? round($r['total_spend'] / $maks * 100) : 0; ?>
    <div class="ts-row <?= $i === 0 ? 'first' : '' ?>">
      <div class="ts-rank <?= $i < 3 ? '' : 'plain' ?>"><?= $i < 3 ? $medali[$i] : '#' . ($i + 1) ?></div>
      <div>
        <div class="ts-nama"><?= e($r['nama_customer']) ?></div>
        <div class="ts-info"><?= e($r['no_telepon']) ?> &middot; <?= (int)$r['jumlah_booking'] ?> booking</div>
        <div class="ts-bar"><span style="width:<?= $persen ?>%"></span></div>
      </div>
      <div class="ts-total"><?= rp($r['total_spend']) ?></div>
    </div>
  <?php endforeach; endif; ?>
</div>

<p><small>Hanya booking dengan status Confirmed (pembayaran Paid) yang dihitung.</small></p>

<?php include 'includes/footer.php'; ?>