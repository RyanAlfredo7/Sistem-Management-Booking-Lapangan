
<?php
require 'config.php';

echo "Koneksi berhasil!<br>";

$db = $pdo->query("SELECT DATABASE()")->fetchColumn();

echo "Database aktif: " . $db . "<br>";

$tables = [
    'customer',
    'booking',
    'jenis_lapangan',
    'lapangan',
    'time_slot',
    'detail_booking',
    'paymentMethod',
    'payment'
];

foreach ($tables as $table) {
    $jumlah = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();

    echo "$table : $jumlah data<br>";
}
?>
