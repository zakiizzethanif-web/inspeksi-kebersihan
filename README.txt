CLEANTRACK - SISTEM PENGAWASAN KEBERSIHAN
==========================================

Aplikasi PHP + MySQL untuk XAMPP.
Nama database: db_kebersihan

FITUR
- Dashboard ringkasan pemeriksaan dan rata-rata skor area.
- Form checklist 40 indikator berdasarkan dokumen CHECKLIST PENGAWASAN KEBERSIHAN.
- Skor 1 sampai 4 untuk setiap indikator.
- Perhitungan otomatis total skor, rata-rata, dan persentase kepatuhan.
- Pencatatan temuan otomatis untuk skor 1-2 atau indikator yang memiliki catatan.
- Pengelolaan tindak lanjut, PIC, target selesai, dan status Open/Closed.
- Detail pemeriksaan dan laporan berdasarkan periode tanggal.
- Tampilan responsif dan tombol cetak / simpan PDF melalui browser.

CARA INSTALASI DI XAMPP
1. Ekstrak folder db_kebersihan ke:
   C:\xampp\htdocs\db_kebersihan
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin:
   http://localhost/phpmyadmin
4. Pilih menu Import, pilih file database.sql dari folder aplikasi, lalu klik Import.
   File SQL akan membuat database db_kebersihan beserta tabel dan 40 indikator.
5. Buka aplikasi:
   http://localhost/db_kebersihan

KONFIGURASI DATABASE
File: config/database.php
Default XAMPP:
- host: localhost
- database: db_kebersihan
- username: root
- password: (kosong)

Jika MySQL Anda memakai password, ubah variabel $pass.

CATATAN
- Aplikasi ini merupakan starter internal berbasis lokal, belum dilengkapi login/role pengguna.
- Jangan letakkan di hosting publik sebelum menambahkan autentikasi, proteksi akses, backup, dan pengamanan tambahan.
- Skala skor mengikuti dokumen: 4 Sangat Baik, 3 Baik, 2 Kurang, 1 Buruk.
- Persentase kepatuhan dihitung: total skor / skor maksimum x 100%.
