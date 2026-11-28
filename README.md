# SIPUS SMKN 1 Langgam - Laravel Starter

Paket ini berisi source code inti untuk aplikasi **Sistem Informasi Perpustakaan Berbasis Web di SMKN 1 Langgam**.

Fitur:
- Dashboard admin/petugas
- OPAC / katalog online untuk pencarian buku
- Data buku / bibliografi
- Data anggota
- Peminjaman
- Pengembalian dan status terlambat
- Laporan
- Login admin/petugas

## Cara memasang

1. Buat proyek Laravel baru:

```bash
composer create-project laravel/laravel sipus-smkn1-langgam
cd sipus-smkn1-langgam
```

2. Salin folder `app`, `database`, `resources`, `routes`, dan `public` dari paket ini ke proyek Laravel Anda. Izinkan overwrite untuk file yang sama.

3. Atur database pada file `.env`:

```env
APP_NAME="SIPUS SMKN 1 Langgam"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipus_smkn1_langgam
DB_USERNAME=root
DB_PASSWORD=
```

4. Buat database `sipus_smkn1_langgam` di phpMyAdmin/MySQL.

5. Jalankan migration dan seeder:

```bash
php artisan migrate:fresh --seed
php artisan serve
```

6. Buka aplikasi:

- OPAC/Katalog: `http://127.0.0.1:8000/`
- Login Admin/Petugas: `http://127.0.0.1:8000/login`

Akun awal:

```text
Username: admin
Password: password
```

## Catatan

Kode ini dibuat sebagai starter aplikasi skripsi. Untuk produksi, tambahkan validasi keamanan lanjutan, backup database, pagination yang lebih rinci, logging, dan pengujian lebih lengkap.
