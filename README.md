# Sistem Informasi Antrian Salon

Aplikasi web sederhana berbasis **PHP Native + MySQL** untuk mengelola antrian salon.

## Fitur
- Login admin.
- CRUD data pelanggan.
- Pelanggan mengambil nomor antrian otomatis.
- Admin memanggil nomor antrian berikutnya.
- Daftar antrian menunggu dan antrian sedang dilayani.
- Riwayat pelayanan pelanggan.
- Laporan jumlah pelanggan per hari.

## Teknologi
- PHP Native
- MySQL
- HTML, CSS, JavaScript
- Bootstrap 5

## Struktur Folder
```bash
sistem-antrian-salon/
├── admin/
│   ├── dashboard.php
│   ├── laporan.php
│   ├── pelanggan.php
│   └── panggil-antrian.php
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/
│   └── database.php
├── includes/
│   ├── auth.php
│   ├── footer.php
│   ├── functions.php
│   └── header.php
├── pelanggan/
│   ├── ambil-antrian.php
│   └── daftar-antrian.php
├── database.sql
├── index.php
├── login.php
└── logout.php
```

## Cara Menjalankan
1. Buat database dan tabel:
   - Import file `database.sql` ke MySQL.
2. Sesuaikan konfigurasi database di `config/database.php`.
3. Jalankan aplikasi di web server lokal (Apache/Nginx + PHP).
4. Login admin:
   - Username: `admin`
   - Password: `admin123`
