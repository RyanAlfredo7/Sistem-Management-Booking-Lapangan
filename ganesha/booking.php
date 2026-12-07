<?php
// booking.php : daftar semua pemesanan + pencarian tanggal booking + ubah status pembayaran.
require 'config.php';
$judul = 'Daftar Booking';
$aktif = 'booking.php';

// Kata kunci pencarian tanggal
$tanggal = $_GET['tanggal'] ?? $_POST['tanggal'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $peta = ['Paid' => 'Confirmed', 'Unpaid' => 'Pending', 'Refund' => 'Cancelled'];
  $st = $_POST['status'] ?? '';
  $id = $_POST['id'] ?? '';

  if (isset($peta[$st]) && $id !== '') {
    $pdo->beginTransaction();
    try {
      $pdo->prepare('UPDATE payment SET payment_status=? WHERE booking_ID=?')->execute([$st, $id]);
      $pdo->prepare('UPDATE booking SET bookingStatus=? WHERE booking_ID=?')->execute([$peta[$st], $id]);
      $pdo->commit();
    } catch (Exception $ex) {
      $pdo->rollBack();
    }
  }
  header('Location: booking.php' . ($tanggal !== '' ? '?tanggal=' . urlencode($tanggal) : ''));
  exit;
}

// Satu baris per booking; detail lapangan digabung dengan GROUP_CONCAT
$sql = "SELECT b.booking_ID, b.booking_date, b.bookingStatus, c.nama_customer, c.no_telepon,
               p.payment_status, p.totalBayar, m.paymentMethod,
               GROUP_CONCAT(
                 CONCAT(l.nama_Lapangan, ' ', TIME_FORMAT(t.start_time, '%H:%i'), '-', TIME_FORMAT(t.end_Time, '%H:%i'))
                 ORDER BY t.start_time SEPARATOR '<br>'
               ) AS detail
        FROM booking b
        JOIN customer c ON c.customer_id = b.customer_ID
        JOIN payment p ON p.booking_ID = b.booking_ID
        JOIN paymentMethod m ON m.method_Id = p.payment_method
        JOIN detail_booking d ON d.booking_ID = b.booking_ID
        JOIN lapangan l ON l.lapangan_Id = d.lapangan_ID
        JOIN time_slot t ON t.time_ID = d.time_ID";

// Tambahkan filter tanggal jika diisi
$params = [];
if ($tanggal !== '') {
    $sql .= " WHERE DATE(b.booking_date) = :tanggal";
    $params['tanggal'] = $tanggal;
}

$sql .= " GROUP BY b.booking_ID ORDER BY b.booking_ID DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$data = $stmt->fetchAll();

include 'includes/header.php';
?>

<form method="GET">
    <input type="date" name="tanggal" value="<?= e($tanggal) ?>">
    <button type="submit">Cari</button>
    <?php if ($tanggal !== ''): ?>
        <a href="booking.php" btn sm batal">Reset</a>
    <?php endif; ?>
</form>
<?php if (isset($_GET['ok'])): ?>
  <div class="alert ok">Booking <?= e($_GET['ok']) ?> berhasil dibuat.</div>
<?php endif; ?>

<div class="card">

  <table>
    <tr>
      <th>ID</th>
      <th>Tanggal</th>
      <th>Pelanggan</th>
      <th>Lapangan &amp; Jam</th>
      <th>Total</th>
      <th>Metode</th>
      <th>Status</th>
      <th>Ubah Pembayaran</th>
    </tr>

    <?php if (count($data) > 0): ?>
      <?php foreach ($data as $r): ?>
        <tr>
          <td><?= e($r['booking_ID']) ?></td>
          <td><?= date('d M Y', strtotime($r['booking_date'])) ?></td>
          <td>
            <?= e($r['nama_customer']) ?><br>
            <small><?= e($r['no_telepon']) ?></small>
          </td>
          <td><?= $r['detail'] /* berasal dari data master */ ?></td>
          <td><?= rp($r['totalBayar']) ?></td>
          <td><?= e($r['paymentMethod']) ?></td>
          <td>
            <span class="pill <?= strtolower($r['payment_status']) ?>">
              <?= e($r['bookingStatus']) ?> / <?= e($r['payment_status']) ?>
            </span>
          </td>
          <td>
            <form method="post" class="inline">
              <input type="hidden" name="id" value="<?= e($r['booking_ID']) ?>">
              <input type="hidden" name="tanggal" value="<?= e($tanggal) ?>">
              <select name="status">
                <?php foreach (['Paid', 'Unpaid', 'Refund'] as $s): ?>
                  <option <?= $s === $r['payment_status'] ? 'selected' : '' ?>>
                    <?= $s ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button class="btn sm" type="submit">Simpan</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="8" style="text-align:center; padding:20px;">
          <?= $tanggal !== ''
          ? 'Tidak ada booking pada tanggal ' . e(date('d M Y', strtotime($tanggal))) . '.'
          : 'Belum ada data booking.' ?>
        </td>
      </tr>
    <?php endif; ?>
  </table>
</div>

<?php include 'includes/footer.php'; ?>
