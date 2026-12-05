# CatatDuit

Aplikasi web sederhana untuk mencatat keuangan harian mahasiswa
dan memantau dompet investasi (saham, crypto, forex).

Dibuat dengan HTML, CSS, PHP, MySQL, dan XAMPP.
Tugas mata kuliah Pemrograman Berbasis Web.

## Fitur
- Catat pemasukan dan pengeluaran (tambah, lihat, ubah, hapus, cari)
- Dashboard: total pemasukan, total pengeluaran, sisa saldo
- Dompet investasi: harga crypto dan forex otomatis dari internet,
  harga saham diisi manual
- Hitung nilai sekarang dan untung/rugi investasi
- Riwayat kekayaan harian (saldo + investasi) di dashboard

## Database
Nama database: db_catatduit, berisi 3 tabel:
- transaksi : catatan pemasukan dan pengeluaran
- investasi : aset saham, crypto, dan forex
- kekayaan  : riwayat total saldo + investasi per hari

## Cara menjalankan
1. Install XAMPP, lalu Start Apache dan MySQL.
2. Salin folder ini ke C:\xampp\htdocs dengan nama catatduit.
3. Buka http://localhost/phpmyadmin, buat database baru
   dengan nama db_catatduit.
4. Klik database tersebut, pilih tab Import, pilih file
   database/db_catatduit.sql, lalu klik Import.
5. Buka http://localhost/catatduit di browser.

Catatan: harga crypto dan forex butuh koneksi internet.