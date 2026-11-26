# KeuanganUMKM

Aplikasi pembukuan UMKM berbasis PHP Native + MySQL dengan pencatatan jurnal berpasangan (double-entry).

## Fitur
- Login pengguna
- Dashboard saldo kas/bank, pendapatan, beban, dan laba/rugi
- Bagan akun standar UMKM
- Pencatatan jurnal dengan validasi debit = kredit di browser dan server
- Penyimpanan jurnal menggunakan PDO transaction (commit/rollback)
- Laporan laba rugi, neraca, dan ringkasan arus kas
- Filter periode dan cetak laporan

## Persyaratan
- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.0 atau lebih baru
- Browser modern

## Cara menjalankan
1. Ekstrak folder `KeuanganUMKM` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan Apache dan MySQL.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab Import, pilih file `database.sql` dari folder aplikasi, lalu klik Import/Go.
5. Buka `config/database.php`. Sesuaikan host, nama database, username, dan password MySQL jika berbeda.
6. Buka `http://localhost/KeuanganUMKM/login.php`.
7. Login awal: username `admin`, password `password`.

## Cara uji jurnal
Contoh transaksi penjualan tunai Rp500.000:
- Kas: Debit 500000
- Penjualan: Kredit 500000

Total debit dan kredit harus sama. Jika berbeda, aplikasi menolak penyimpanan. Jika penyimpanan gagal, seluruh proses dibatalkan sehingga tidak ada jurnal setengah tersimpan.

## Catatan akuntansi
- Saldo akun dihitung dari jurnal yang tersimpan.
- Neraca memasukkan laba/rugi berjalan ke ekuitas.
- Laporan arus kas saat ini merupakan ringkasan kas masuk/keluar akun Kas dan Bank, belum klasifikasi aktivitas operasi, investasi, dan pendanaan.
- Aplikasi ini merupakan fondasi tugas pembelajaran. Sebelum dipakai untuk pembukuan resmi, perlu penambahan fitur tutup buku, audit log, hak akses, backup, dan pengujian akuntansi lebih lanjut.
