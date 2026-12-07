<?php
// booking_baru.php : memilih lapangan + time slot + data pelanggan, lalu menyimpan ke MySQL.
require 'config.php';
$judul = 'Booking Baru'; $aktif = 'booking_baru.php';
$tgl   = $_GET['tgl'] ?? date('Y-m-d');
$error = '';

// ---------- A. PROSES SIMPAN (saat tombol "Buat Booking" ditekan) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $tgl    = $_POST['tgl'];
    $slots  = $_POST['slot'] ?? [];                       // format tiap item: "L001|T001"
    $cid    = trim($_POST['customer_id'] ?? '');
    $metode = $_POST['metode'];
    $status = $_POST['status'];                           // Paid / Unpaid
    if (!$slots)                          throw new Exception('Pilih minimal satu time slot.');
    if ($cid === '')                      throw new Exception('Pilih pelanggan terlebih dahulu.');
    if ($tgl < date('Y-m-d'))             throw new Exception('Tanggal tidak boleh di masa lalu.');

     if ($tgl < date('Y-m-d'))   throw new Exception('Tanggal tidak boleh di masa lalu.');

    // Slot yang jamnya sudah lewat tidak boleh dibooking (hanya untuk hari ini)
    if ($tgl === date('Y-m-d')) {
      $cekJam = $pdo->prepare('SELECT start_time FROM time_slot WHERE time_ID=?');
      foreach ($slots as $item) {
        $tid = explode('|', $item)[1];
        $cekJam->execute([$tid]);
        if ($cekJam->fetchColumn() <= date('H:i:s')) {
          throw new Exception('Slot yang sudah lewat tidak bisa dibooking.');
        }
      }
    }

    // Pastikan pelanggan benar-benar ada di tabel customer
    $cekCust = $pdo->prepare('SELECT customer_id FROM customer WHERE customer_id=?');
    $cekCust->execute([$cid]);
    if (!$cekCust->fetchColumn()) {
      throw new Exception('Data pelanggan tidak ditemukan.');
    }
    $pdo->beginTransaction();

    // Booking: status mengikuti pembayaran (R14): Paid -> Confirmed, Unpaid -> Pending
    $bid = nextId($pdo, 'booking', 'booking_ID', 'B');
    $pdo->prepare('INSERT INTO booking VALUES (?,?,?,?)')
        ->execute([$bid, $cid, $tgl, $status === 'Paid' ? 'Confirmed' : 'Pending']);

    // 3) Detail booking: cek bentrok (R10), hitung subtotal (R9)
    $total = 0;
    $cek = $pdo->prepare("SELECT COUNT(*) FROM detail_booking d
        JOIN booking b ON b.booking_ID=d.booking_ID
        JOIN time_slot lama ON lama.time_ID=d.time_ID
        JOIN time_slot baru ON baru.time_ID=?
        WHERE d.lapangan_ID=? AND b.booking_date=? AND b.bookingStatus<>'Cancelled'
          AND lama.start_time < baru.end_Time AND lama.end_Time > baru.start_time");  // rumus tumpang tindih
    $hrg = $pdo->prepare('SELECT l.price*t.durasi FROM lapangan l, time_slot t WHERE l.lapangan_ID=? AND t.time_ID=?');
    $jam = $pdo->prepare('SELECT end_Time FROM time_slot WHERE time_ID=?');
    foreach ($slots as $s) {
      [$lid, $tid] = explode('|', $s);
      $jam->execute([$tid]);
      if ($tgl === date('Y-m-d') && $jam->fetchColumn() <= date('H:i:s'))
        throw new Exception("Slot $tid sudah lewat, tidak bisa dibooking.");

      $cek->execute([$tid, $lid, $tgl]);
      if ($cek->fetchColumn() > 0) throw new Exception("Slot $lid / $tid sudah dipesan orang lain.");
      $hrg->execute([$lid, $tid]);
      $sub = $hrg->fetchColumn();
      $total += $sub;
      $pdo->prepare('INSERT INTO detail_booking VALUES (?,?,?,?,?)')
          ->execute([$bid, $lid, $tid, nextId($pdo, 'detail_booking', 'detailBooking_ID', 'DB'), $sub]);
    }

    // 4) Pembayaran: totalBayar = jumlah semua subTotal (R11)
    $pdo->prepare('INSERT INTO payment VALUES (?,?,?,?,?,?)')
        ->execute([nextId($pdo, 'payment', 'payment_ID', 'P'), $bid, date('Y-m-d'), $metode, $status, $total]);

    $pdo->commit();
    header("Location: booking.php?ok=$bid"); exit;
  } catch (Exception $ex) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    $error = $ex->getMessage();
  }
}

// ---------- B. AMBIL DATA UNTUK DITAMPILKAN ----------
$lapangan = $pdo->query('SELECT l.*, j.jenis_lapangan FROM lapangan l
                         LEFT JOIN jenis_lapangan j ON j.id_jenisLapangan = l.jenisLapangan ORDER BY l.lapangan_Id')->fetchAll();
$slots = $pdo->query('SELECT * FROM time_slot ORDER BY start_time')->fetchAll();
$metodeList = $pdo->query('SELECT * FROM paymentMethod')->fetchAll();
$pelangganList = $pdo->query('SELECT customer_id, nama_customer, no_telepon FROM customer ORDER BY nama_customer ASC')->fetchAll();

// Slot yang sudah terpesan pada tanggal terpilih
$q = $pdo->prepare("
    SELECT d.lapangan_ID, d.time_ID
    FROM detail_booking d
    JOIN booking b USING(booking_ID)
    WHERE b.booking_date = ?
    AND b.bookingStatus <> 'Cancelled'
");

$q->execute([$tgl]);

// Ambil semua booking pada tanggal terpilih
$bookingHariIni = $q->fetchAll();

// Menyimpan slot yang sudah terpakai
$terpakai = [];

foreach ($bookingHariIni as $r) {
    $terpakai[$r['lapangan_ID'].'|'.$r['time_ID']] = true;
}

include 'includes/header.php';
?>
<?php if (empty($bookingHariIni)): ?>
    <div class="alert alert-info">
        Belum ada pemesanan untuk tanggal
        <?= date('d M Y', strtotime($tgl)) ?>.
        Semua jadwal tersedia.
    </div>
<?php endif; ?>

<!-- Deretan tab tanggal (7 hari ke depan) -->
<nav class="tabs">
  <?php for ($i = 0; $i < 7; $i++):
    $d = date('Y-m-d', strtotime("+$i day"));
    $label = $i == 0 ? 'Hari ini' : ($i == 1 ? 'Besok' : date('D, j', strtotime($d))); ?>
    <a href="?tgl=<?= $d ?>" class="<?= $d === $tgl ? 'on' : '' ?>"><?= $label ?></a>
  <?php endfor; ?>
</nav>

<form method="post" class="grid2">
  <input type="hidden" name="tgl" value="<?= e($tgl) ?>">

  <!-- KIRI: kartu tiap lapangan berisi tombol time slot -->
  <section>
    <?php if (!$lapangan): ?><div class="alert">Belum ada data lapangan. Isi lewat menu Lapangan, atau jalankan data_awal.sql.</div><?php endif; ?>
    <?php foreach ($lapangan as $l): ?>
      <div class="court">
        <div class="court-head">
          <b><?= e($l['nama_Lapangan']) ?></b>
          <span class="badge"><?= e($l['jenis_lapangan']) ?></span>
          <span class="harga"><?= rp($l['price']) ?>/jam</span>
        </div>
        <div class="slots">
          <?php foreach ($slots as $t):
          $kode  = $l['lapangan_Id'].'|'.$t['time_ID'];
          $lewat = ($tgl === date('Y-m-d') && $t['start_time'] <= date('H:i:s'));
          $off   = isset($terpakai[$kode]) || $lewat; ?>
          <label class="slot <?= $off ? 'off' : '' ?>">
              <input type="checkbox" name="slot[]" value="<?= $kode ?>" <?= $off ? 'disabled' : '' ?>
                     data-nama="<?= e($l['nama_Lapangan']) ?> (<?= substr($t['start_time'],0,5) ?>-<?= substr($t['end_Time'],0,5) ?>)"
                     data-harga="<?= $l['price'] * $t['durasi'] ?>">
              <span><?= substr($t['start_time'],0,5) ?> - <?= substr($t['end_Time'],0,5) ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- KANAN: panel data pelanggan, invoice, dan pembayaran -->
  <aside class="panel">
    <h3>Booking Baru</h3>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>

    <label for="customer_id">Nama Pelanggan</label>
    <select name="customer_id" id="customer_id" required>
    <option value="">-- Pilih Pelanggan --</option>
    <?php foreach ($pelangganList as $p): ?>
    <option value="<?= e($p['customer_id']) ?>"
          data-telp="<?= e($p['no_telepon']) ?>"
          <?= (($_POST['customer_id'] ?? '') === $p['customer_id']) ? 'selected' : '' ?>>
          <?= e($p['nama_customer']) ?>
    </option>   <?php endforeach; ?>
    </select>
    <small><a href="master.php?t=customer">Belum terdaftar? Tambah di menu Pelanggan</a></small>

    <label for="telp_tampil">Nomor Telepon Pelanggan</label>
    <input type="text" id="telp_tampil" placeholder="Otomatis terisi setelah memilih nama" readonly>
    <div class="invoice">

    <div class="invoice">
      <div class="center">Invoice (<?= date('d M Y', strtotime($tgl)) ?>)</div>
      <div id="baris"><small>Belum ada slot dipilih</small></div>
      <div class="total"><span>Total</span><b id="total">Rp0</b></div>
    </div>

    <label>Status Pembayaran</label>
    <select name="status"><option>Unpaid</option><option>Paid</option></select>
    <label>Metode Pembayaran</label>
    <select name="metode">
      <?php foreach ($metodeList as $m): ?>
        <option value="<?= e($m['method_Id']) ?>"><?= e($m['paymentMethod']) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Buat Booking</button>
  </aside>
</form>

<script>
// Skrip kecil: menghitung invoice secara langsung saat slot dicentang.
const cek = document.querySelectorAll('.slot input');
const rp = n => 'Rp' + n.toLocaleString('id-ID');
function hitung() {
  let total = 0, html = '';
  cek.forEach(c => { if (c.checked) {
    total += +c.dataset.harga;
    html += `<div class="row"><span>${c.dataset.nama}</span><span>${rp(+c.dataset.harga)}</span></div>`;
  }});
  document.getElementById('baris').innerHTML = html || '<small>Belum ada slot dipilih</small>';
  document.getElementById('total').textContent = rp(total);
}
cek.forEach(c => c.addEventListener('change', hitung));
</script>


<script>
const selPelanggan = document.getElementById('customer_id');
const telpTampil   = document.getElementById('telp_tampil');

function updateTelp() {
  const opt = selPelanggan.options[selPelanggan.selectedIndex];
  telpTampil.value = (opt && opt.dataset.telp) ? opt.dataset.telp : '';
}

selPelanggan.addEventListener('change', updateTelp);
updateTelp(); // sinkron jika form gagal submit dan kembali ke halaman
</script>
<?php include 'includes/footer.php'; ?>
