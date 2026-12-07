<?php
// master.php : CRUD (Tambah, Lihat, Ubah, Hapus) untuk semua data master.
// Cukup satu file: perilaku tiap tabel diatur lewat array $cfg di bawah.
require 'config.php';

// ---------- A. KONFIGURASI TABEL ----------
// pk = kolom kunci, prefix = awalan ID otomatis, field = kolom yang diisi pengguna
// field: kolom => [label, tipe input, (opsional) SQL pilihan untuk dropdown]
$cfg = [
  'customer' => ['judul'=>'Pelanggan', 'pk'=>'customer_id', 'prefix'=>'C',
    'field'=>['nama_customer'=>['Nama','text'], 'no_telepon'=>['No. Telepon','tel']],
    'list'=>'SELECT customer_id AS ID, nama_customer AS Nama, no_telepon AS Telepon FROM customer ORDER BY 1'],
  'jenis_lapangan' => ['judul'=>'Jenis Lapangan', 'pk'=>'id_jenisLapangan', 'prefix'=>'JL',
    'field'=>['jenis_lapangan'=>['Nama Jenis','text']],
    'list'=>'SELECT id_jenisLapangan AS ID, jenis_lapangan AS Jenis FROM jenis_lapangan ORDER BY 1'],
  'lapangan' => ['judul'=>'Lapangan', 'pk'=>'lapangan_Id', 'prefix'=>'L',
    'field'=>['nama_Lapangan'=>['Nama Lapangan','text'],
              'jenisLapangan'=>['Jenis','select','SELECT id_jenisLapangan, jenis_lapangan FROM jenis_lapangan'],
              'price'=>['Tarif per Jam (Rp)','number']],
    'list'=>'SELECT l.lapangan_Id AS ID, nama_Lapangan AS Nama, jenis_lapangan AS Jenis, price AS Tarif
             FROM lapangan l LEFT JOIN jenis_lapangan j ON j.id_jenisLapangan = l.jenisLapangan ORDER BY 1'],
  'time_slot' => ['judul'=>'Time Slot', 'pk'=>'time_ID', 'prefix'=>'T',
    'field'=>['start_time'=>['Jam Mulai','time'], 'end_Time'=>['Jam Selesai','time']],
    'list'=>"SELECT time_ID AS ID, TIME_FORMAT(start_time,'%H:%i') AS Mulai, TIME_FORMAT(end_Time,'%H:%i') AS Selesai,
             CONCAT(durasi,' jam') AS Durasi FROM time_slot ORDER BY start_time"],
  'paymentMethod' => ['judul'=>'Metode Bayar', 'pk'=>'method_Id', 'prefix'=>'PM',
    'field'=>['paymentMethod'=>['Nama Metode','text']],
    'list'=>'SELECT method_Id AS ID, paymentMethod AS Metode FROM paymentMethod ORDER BY 1'],
];

// Tabel yang diminta dibatasi daftar putih di atas (mencegah akses tabel lain)
$t = $_GET['t'] ?? 'customer';
if (!isset($cfg[$t])) $t = 'customer';
$c = $cfg[$t]; $pk = $c['pk'];
$error = ''; $nilai = [];

// ---------- B. PROSES FORM (simpan / hapus) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $id = $_POST['id'] ?? '';
    if ($_POST['aksi'] === 'hapus') {
      // Data yang masih dipakai tabel lain ditolak oleh Foreign Key (kode SQLSTATE 23000)
      try { $pdo->prepare("DELETE FROM $t WHERE $pk=?")->execute([$id]); }
      catch (PDOException $x) {
        if ($x->getCode() == '23000') throw new Exception('Data tidak bisa dihapus karena masih dipakai di tabel lain.');
        throw $x;
      }
      $pesan = 'Data dihapus.';
    } else {
      // Ambil & validasi semua kolom wajib
      foreach ($c['field'] as $col => $f) {
        $nilai[$col] = trim($_POST[$col] ?? '');
        if ($nilai[$col] === '') throw new Exception($f[0] . ' wajib diisi.');
      }
      if ($t === 'customer' && !preg_match('/^\d{9,15}$/', $nilai['no_telepon']))
        throw new Exception('No. telepon harus 9-15 digit angka.');
      if ($t === 'customer') {   // kolom no_telepon di databasemu tidak UNIQUE, jadi dicek lewat kode
        $q = $pdo->prepare('SELECT COUNT(*) FROM customer WHERE no_telepon=? AND customer_id<>?');
        $q->execute([$nilai['no_telepon'], $id]);
        if ($q->fetchColumn() > 0) throw new Exception('Nomor telepon sudah terdaftar.');
      }
      if ($t === 'lapangan' && $nilai['price'] <= 0)
        throw new Exception('Tarif harus lebih dari 0.');

      // Aturan khusus time slot: R6 (08:00-22:00) + durasi turunan dihitung otomatis
      if ($t === 'time_slot') {
        [$h1,$m1] = explode(':', $nilai['start_time']); [$h2,$m2] = explode(':', $nilai['end_Time']);
        $mulai = $h1*60 + $m1; $selesai = $h2*60 + $m2;
        if ($mulai < 480 || $selesai > 1320) throw new Exception('Jam harus berada dalam 08:00 - 22:00.');
        if ($selesai <= $mulai)              throw new Exception('Jam selesai harus setelah jam mulai.');
        if (($selesai - $mulai) % 60)        throw new Exception('Durasi harus kelipatan 1 jam.');
        $nilai['durasi'] = ($selesai - $mulai) / 60;
        if ($id !== '') {                    // slot yang sudah dipakai booking tidak boleh diubah (subtotal lama jadi salah)
          $q = $pdo->prepare('SELECT COUNT(*) FROM detail_booking WHERE time_ID=?'); $q->execute([$id]);
          if ($q->fetchColumn() > 0) throw new Exception('Slot ini sudah dipakai booking. Buat slot baru saja.');
        }
      }

      if ($id === '') {   // TAMBAH: ID dibuat otomatis (C005, L005, dst.)
        $cols = array_keys($nilai);
        $sql = "INSERT INTO $t ($pk," . implode(',', $cols) . ") VALUES (?" . str_repeat(',?', count($cols)) . ")";
        $pdo->prepare($sql)->execute(array_merge([nextId($pdo, $t, $pk, $c['prefix'])], array_values($nilai)));
        $pesan = 'Data ditambahkan.';
      } else {            // UBAH
        $set = implode(',', array_map(fn($k) => "$k=?", array_keys($nilai)));
        $pdo->prepare("UPDATE $t SET $set WHERE $pk=?")->execute(array_merge(array_values($nilai), [$id]));
        $pesan = 'Data diperbarui.';
      }
    }
    header("Location: master.php?t=$t&pesan=" . urlencode($pesan)); exit;
  } catch (PDOException $x) {
    $error = $x->getCode() == '23000' ? 'Data duplikat (nomor telepon / nama sudah ada).' : 'Kesalahan database.';
    $nilai += ['_id' => $_POST['id'] ?? ''];
  } catch (Exception $x) {
    $error = $x->getMessage(); $nilai += ['_id' => $_POST['id'] ?? ''];
  }
}

// ---------- C. DATA UNTUK TAMPILAN ----------
// Mode ubah: isi form dengan data yang dipilih (?edit=ID)
$eid = $nilai['_id'] ?? ($_GET['edit'] ?? '');
if ($eid !== '' && !$nilai) {
  $q = $pdo->prepare("SELECT * FROM $t WHERE $pk=?"); $q->execute([$eid]);
  $nilai = $q->fetch() ?: [];
}
$rows = $pdo->query($c['list'])->fetchAll();
$judul = $c['judul']; $aktif = "master.php?t=$t";
include 'includes/header.php';
?>
<?php if (isset($_GET['pesan'])): ?><div class="alert ok"><?= e($_GET['pesan']) ?></div><?php endif; ?>

<div class="crud">
  <!-- Form tambah / ubah -->
  <form method="post" class="panel">
    <h3><?= $eid === '' ? 'Tambah' : 'Ubah' ?> <?= e($judul) ?></h3>
    <?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <input type="hidden" name="aksi" value="simpan">
    <input type="hidden" name="id" value="<?= e($eid) ?>">
    <?php foreach ($c['field'] as $col => $f): ?>
      <label><?= e($f[0]) ?></label>
      <?php if ($f[1] === 'select'): ?>
        <select name="<?= $col ?>">
          <?php foreach ($pdo->query($f[2])->fetchAll(PDO::FETCH_NUM) as [$val, $teks]): ?>
            <option value="<?= e($val) ?>" <?= ($nilai[$col] ?? '') === $val ? 'selected' : '' ?>><?= e($teks) ?></option>
          <?php endforeach; ?>
        </select>
      <?php else:
        $v = $nilai[$col] ?? '';
        if ($f[1] === 'time') $v = substr($v, 0, 5);          // 08:00:00 -> 08:00
        ?>
        <input type="<?= $f[1] ?>" name="<?= $col ?>" value="<?= e($v) ?>"
               <?= $f[1] === 'time' ? 'min="08:00" max="22:00"' : '' ?>
               <?= $f[1] === 'number' ? 'min="0" step="1000"' : '' ?> required>
      <?php endif; ?>
    <?php endforeach; ?>
    <?php if ($t === 'time_slot'): ?><small>Durasi dihitung otomatis. Jam operasional 08:00 - 22:00.</small><?php endif; ?>
    <button class="btn" type="submit">Simpan</button>
    <?php if ($eid !== ''): ?><a class="btn batal" href="master.php?t=<?= $t ?>">Batal</a><?php endif; ?>
  </form>

  <!-- Tabel data -->
  <div class="card"><table>
    <tr><?php foreach (array_keys($rows[0] ?? ['ID'=>1]) as $h): ?><th><?= e($h) ?></th><?php endforeach; ?><th>Aksi</th></tr>
    <?php foreach ($rows as $r): ?><tr>
      <?php foreach ($r as $k => $v): ?><td><?= $k === 'Tarif' ? rp($v) : e($v) ?></td><?php endforeach; ?>
      <td class="inline">
        <a class="btn sm" href="?t=<?= $t ?>&edit=<?= e($r['ID']) ?>">Ubah</a>
        <form method="post" onsubmit="return confirm('Hapus data ini?')">
          <input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= e($r['ID']) ?>">
          <button class="btn sm hapus">Hapus</button>
        </form>
      </td>
    </tr><?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="9">Belum ada data. Tambahkan lewat form di samping.</td></tr><?php endif; ?>
  </table></div>
</div>
<?php include 'includes/footer.php'; ?>
