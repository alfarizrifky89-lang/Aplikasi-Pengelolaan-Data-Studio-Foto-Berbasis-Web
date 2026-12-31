# Aplikasi Pengelolaan Data Studio Foto (versi Visual Studio Code)

Aplikasi web PHP + MySQL (XAMPP) untuk mengelola studio foto.

## Fitur
| Fitur | File | Keterangan |
|---|---|---|
| Login, Registrasi, Logout | `login.php`, `registrasi.php`, `logout.php` | Password di-hash, sesi aman, proteksi CSRF |
| Dashboard | `dashboard.php` | Ringkasan data + 5 sesi foto mendatang |
| **Paket Foto** | `paket.php` | Tambah, ubah, hapus, cari |
| **Data Pelanggan** | `pelanggan.php` | Tambah, ubah, hapus, cari |
| **Jadwal Booking** | `booking.php` | Buat booking, deteksi jadwal bentrok, konfirmasi, ubah jadwal, selesai, batal, filter status |
| **Pembayaran + Invoice** | `pembayaran.php`, `invoice.php` | Catat DP/cicilan/pelunasan, status otomatis, cetak invoice |
| **Laporan Penjualan** | `laporan.php` | Laporan hari/minggu/bulan/tahun ini, cetak / simpan PDF |

## Struktur folder
```
studio_foto/
├── index.php  login.php  registrasi.php  logout.php   <- halaman
├── dashboard.php  paket.php  pelanggan.php
├── booking.php  pembayaran.php  invoice.php  laporan.php
├── config/database.php        <- pengaturan koneksi MySQL
├── includes/                  <- fungsi bantu: bootstrap, helpers, auth, crud
├── views/                     <- TAMPILAN HTML tiap halaman
│   └── layouts/header.php, footer.php   <- kepala + menu samping, penutup
├── assets/css/style.css       <- semua desain/warna
├── assets/js/app.js           <- konfirmasi hapus/batal
├── database/studio_foto.sql   <- struktur + data awal database
└── .vscode/                   <- pengaturan & ekstensi yang disarankan
```

## Cara pemasangan

### 1. Siapkan XAMPP
1. Pasang XAMPP (PHP 8.0 atau lebih baru): https://www.apachefriends.org
2. Buka **XAMPP Control Panel**, klik **Start** pada **Apache** dan **MySQL** (keduanya harus hijau).

### 2. Salin project
Ekstrak zip, lalu salin folder **`studio_foto`** ke `C:\xampp\htdocs\`
sehingga file berada di `C:\xampp\htdocs\studio_foto\index.php`.

### 3. Import database
1. Buka http://localhost/phpmyadmin
2. Klik tab **Import** > **Choose File** > pilih `database/studio_foto.sql` > **Import**.
   (Database `studio_foto` dibuat otomatis. File ini aman di-import ulang.)

### 4. Buka di Visual Studio Code
1. Buka VS Code > **File > Open Folder** > pilih `C:\xampp\htdocs\studio_foto`.
2. Pasang ekstensi yang disarankan (muncul pop-up "Install recommended extensions" > Install).
   Yang utama: **PHP Intelephense**.
3. Edit file apa saja, simpan, lalu refresh browser (tidak perlu build).

### 5. Jalankan
Buka **http://localhost/studio_foto/**

Login bawaan:
- Username: `admin`
- Password: `admin123`

(Anda juga bisa membuat akun baru lewat tautan *Daftar di sini*.)

## Pengaturan database
Bawaan XAMPP: user `root`, tanpa password, port 3306. Bila berbeda, ubah `config/database.php`.

## Mengubah tampilan
- Warna, ukuran, tata letak: `assets/css/style.css` (variabel warna ada di bagian paling atas)
- Menu samping & kepala halaman: `views/layouts/header.php`
- Isi tiap halaman: file dengan nama yang sama di folder `views/`

## Pemecahan masalah
| Masalah | Solusi |
|---|---|
| "Koneksi database gagal" | Pastikan MySQL di XAMPP sudah Start dan SQL sudah di-import |
| MySQL tidak mau Start (port bentrok) | Ubah port di XAMPP, lalu samakan `DB_PORT` di `config/database.php` |
| Apache tidak mau Start | Port 80 dipakai aplikasi lain (Skype/IIS). Ubah port Apache atau matikan aplikasi tsb |
| Halaman 404 | Pastikan folder bernama `studio_foto` langsung di dalam `htdocs` |
| "Sesi formulir kedaluwarsa" | Muat ulang halaman (F5) lalu kirim ulang formulir |

## Alur status
- **Booking**: Menunggu Konfirmasi > Terjadwal > Selesai (dapat Dibatalkan dari Menunggu/Terjadwal; pembayaran terkait ikut Dibatalkan)
- **Pembayaran**: Belum Lunas > Cicilan Dicatat > Lunas > Invoice Tercetak
