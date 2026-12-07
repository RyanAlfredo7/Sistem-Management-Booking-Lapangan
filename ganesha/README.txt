==============================================================
 GANESHA BADMINTON CENTER (GBC)
 Aplikasi Web Booking Lapangan Badminton
 PHP (PDO) + MySQL
==============================================================


1. TENTANG APLIKASI
--------------------------------------------------------------
Aplikasi web untuk mengelola pemesanan lapangan badminton:
- Membuat booking baru (pilih tanggal, lapangan, dan time slot)
- Melihat daftar booking, mencari berdasarkan tanggal
- Mengubah status pembayaran (Paid / Unpaid / Refund)
- Mengelola data master (CRUD): Pelanggan, Lapangan, Jenis
  Lapangan, Time Slot, dan Metode Bayar
- Melihat 5 pelanggan dengan total belanja terbesar (Top Spender)


2. KEBUTUHAN SISTEM
--------------------------------------------------------------
- XAMPP (Apache + MySQL/MariaDB), atau paket sejenis (Laragon, WAMP)
- PHP 7.4 atau lebih baru (disarankan PHP 8.x) dengan ekstensi
  PDO MySQL aktif (sudah aktif secara bawaan di XAMPP)
- Browser modern (Chrome, Edge, Firefox)
- Teks editor, misalnya VS Code (opsional)


3. STRUKTUR FOLDER
--------------------------------------------------------------
ganesha/
|-- assets/
|   |-- style.css            -> tampilan (CSS)
|-- includes/
|   |-- header.php           -> kepala HTML + sidebar menu
|   |-- footer.php           -> penutup HTML
|-- booking_baru.php         -> form booking baru
|-- booking.php              -> daftar booking + ubah pembayaran
|-- master.php               -> CRUD data master (5 tabel)
|-- top_spender.php          -> 5 pelanggan dengan belanja terbesar
|-- config.php               -> koneksi database + fungsi bantu
|-- cek_koneksi.php          -> tes koneksi ke database
|-- index.php                -> halaman awal (menuju booking_baru.php)
|-- SCRIPSQLBOOKING.sql      -> skrip database (struktur + data awal)
|-- README.txt               -> panduan ini


4. LANGKAH INSTALASI
--------------------------------------------------------------

LANGKAH 1 - Jalankan XAMPP
  a. Buka XAMPP Control Panel.
  b. Klik "Start" pada modul Apache dan MySQL sampai keduanya
     berwarna hijau.
  c. Catat nomor port MySQL (lihat kolom "Port(s)").
     Bawaan XAMPP adalah 3306. Aplikasi ini diatur memakai 3308
     (lihat Langkah 4).

LANGKAH 2 - Letakkan folder aplikasi
  Salin folder "ganesha" ke dalam folder htdocs XAMPP:
      C:\xampp\htdocs\ganesha

LANGKAH 3 - Impor database
  a. Buka browser, akses: http://localhost/phpmyadmin
     (jika MySQL memakai port selain 3306 dan phpMyAdmin tidak
     bisa terhubung, lihat bagian Pemecahan Masalah).
  b. Klik tab "Import" lalu pilih file SCRIPSQLBOOKING.sql.
     Jika skrip tidak membuat database sendiri, buat dulu database
     baru bernama:  db_bookingbadminton
     (collation: utf8mb4_general_ci), pilih database tersebut,
     lalu impor file SQL.
  c. Klik "Go/Kirim". Pastikan muncul tabel-tabel berikut:
     customer, jenis_lapangan, lapangan, time_slot, paymentMethod,
     booking, detail_booking, payment.

LANGKAH 4 - Sesuaikan koneksi di config.php
  Buka config.php lalu periksa bagian berikut:

      mysql:host=127.0.0.1;port=3308;dbname=db_bookingbadminton
      user     : root
      password : (isi sesuai password MySQL kamu)

  Yang perlu disesuaikan dengan komputer kamu:
  - port      -> samakan dengan port MySQL di XAMPP
                 (umumnya 3306; ubah 3308 menjadi 3306 jika perlu)
  - user      -> bawaan XAMPP: root
  - password  -> bawaan XAMPP: kosong ('')
  - dbname    -> harus sama dengan nama database hasil impor

LANGKAH 5 - Tes koneksi (opsional tapi disarankan)
  Buka di browser:
      http://localhost/ganesha/cek_koneksi.php
  Jika koneksi berhasil, aplikasi siap dipakai.

LANGKAH 6 - Buka aplikasi
      http://localhost/ganesha/
  Halaman awal otomatis menuju form "Booking Baru".


5. CARA MENGGUNAKAN
--------------------------------------------------------------

A. Membuat booking baru  (menu "Booking Baru")
   1. Pilih tanggal pada tab di bagian atas (7 hari ke depan).
   2. Centang satu atau lebih time slot pada kartu lapangan.
      Slot berwarna abu-abu berarti sudah dipesan.
   3. Isi nomor telepon (9-15 digit angka) dan nama pelanggan.
      Jika nomor telepon sudah terdaftar, pelanggan lama dipakai.
   4. Pilih status pembayaran (Paid / Unpaid) dan metode bayar.
   5. Klik "Buat Booking". Invoice dihitung otomatis.

B. Melihat dan mengubah booking  (menu "Daftar Booking")
   - Gunakan kolom tanggal lalu klik "Cari" untuk memfilter.
   - Klik "Reset" untuk menampilkan semua booking kembali.
   - Ubah status pembayaran pada kolom "Ubah Pembayaran", lalu
     klik "Simpan". Status booking mengikuti pembayaran:

       Payment status | Booking status
       ---------------+---------------
       Paid           | Confirmed
       Unpaid         | Pending
       Refund         | Cancelled

C. Mengelola data master  (menu Pelanggan, Lapangan, dll.)
   - Isi form di sisi kiri lalu klik "Simpan" untuk menambah data.
   - Klik "Ubah" pada baris tabel untuk mengedit, "Hapus" untuk
     menghapus.
   - Data yang masih dipakai tabel lain tidak bisa dihapus.
   - Time slot: jam operasional 08:00 - 22:00, durasi kelipatan
     1 jam. Durasi dihitung otomatis.

D. Top Spender
   Buka langsung lewat alamat:
      http://localhost/ganesha/top_spender.php
   Filter periode: Semua waktu / Tahun ini / Bulan ini.
   Hanya booking berstatus Confirmed (Paid) yang dihitung.


6. ATURAN BISNIS
--------------------------------------------------------------
- Tidak boleh booking di tanggal yang sudah lewat.
- Slot yang jamnya bertumpang tindih pada lapangan dan tanggal
  yang sama otomatis ditolak (booking Cancelled tidak dihitung).
- Subtotal = tarif lapangan per jam x durasi slot.
- Total bayar = jumlah seluruh subtotal dalam satu booking.
- Proses simpan memakai transaksi: jika satu langkah gagal,
  seluruh data dibatalkan.
- Zona waktu: Asia/Makassar (WITA).


7. PEMECAHAN MASALAH
--------------------------------------------------------------
Masalah : "SQLSTATE[HY000] [2002] Connection refused / timed out"
Solusi  : - Pastikan MySQL di XAMPP berstatus Start (hijau).
          - Cek port MySQL, samakan dengan nilai port di config.php.

Masalah : "SQLSTATE[HY000] [1045] Access denied for user 'root'"
Solusi  : Username atau password di config.php salah. Samakan
          dengan akun MySQL kamu (XAMPP bawaan: root, tanpa
          password).

Masalah : "SQLSTATE[HY000] [1049] Unknown database"
Solusi  : Database belum dibuat atau namanya berbeda. Impor
          SCRIPSQLBOOKING.sql dan samakan dbname di config.php.

Masalah : "Table ... doesn't exist"
Solusi  : Impor database belum lengkap. Impor ulang file SQL.

Masalah : Halaman tampil tanpa warna / tata letak berantakan
Solusi  : Pastikan folder assets/style.css ada, lalu refresh
          dengan Ctrl+F5.

Masalah : "Failed opening required 'config.php'" / 404
Solusi  : Pastikan folder berada di htdocs dan URL benar:
          http://localhost/ganesha/

Masalah : Apache tidak bisa Start (port 80 dipakai program lain)
Solusi  : Tutup program yang memakai port 80 (Skype, IIS, dll.)
          atau ubah port Apache di httpd.conf.

Masalah : Tulisan "Warning: Undefined variable"
Solusi  : Ada variabel yang belum didefinisikan. Periksa kembali
          kode yang diedit (misalnya sisa variabel $cari di
          booking.php).


8. CATATAN KEAMANAN
--------------------------------------------------------------
- Jangan mengunggah config.php yang berisi password asli ke
  GitHub atau layanan publik.
- Untuk penggunaan sungguhan, jangan memakai akun "root" dan
  tambahkan sistem login serta token CSRF.
- Aplikasi ini ditujukan untuk pembelajaran / lingkungan lokal.


9. INFORMASI TAMBAHAN
--------------------------------------------------------------
Nama aplikasi : Ganesha Badminton Center (GBC)
Teknologi     : PHP, PDO, MySQL, HTML, CSS, JavaScript
Database      : db_bookingbadminton
Pembuat       : (isi nama kamu / kelompok)
Mata kuliah   : (isi nama mata kuliah)
