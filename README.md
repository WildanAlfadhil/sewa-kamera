# Sistem Rental Kamera - Dokumentasi

## Deskripsi Sistem

Sistem Rental Kamera adalah aplikasi web berbasis PHP yang dirancang untuk mengelola proses penyewaan kamera dan lensa profesional. Sistem ini mencakup manajemen inventaris, pelanggan, transaksi rental, dan pencatatan pengembalian dengan perhitungan denda otomatis.

## Fitur Utama

### 1. **Manajemen Master Data**
- **Kamera**: Tambah, edit, hapus data kamera dengan detail merk, kategori, stok, harga sewa, dan kondisi
- **Lensa**: Manajemen lensa dengan fitur serupa kamera
- **Kategori**: Kelola kategori produk (DSLR, Mirrorless, Wide Angle, dll)
- **Pelanggan**: Kelola data pelanggan lengkap dengan NIK, no HP, dan alamat

### 2. **Transaksi Rental**
- Buat rental baru dengan pemilihan pelanggan
- Tentukan tanggal sewa dan tanggal pengembalian
- Tambah multiple items (kamera dan lensa) dalam satu transaksi
- Edit tanggal rental jika diperlukan
- Tampilan detail rental dengan ringkasan biaya otomatis
- Status tracking: Disewa / Dikembalikan

### 3. **Pengembalian & Denda**
- Input pengembalian dengan auto-calculation denda keterlambatan
- Catat kondisi barang (Baik/Rusak)
- Dashboard pengembalian dengan ringkasan denda per transaksi
- Total biaya rental + denda otomatis dihitung

### 4. **Dashboard**
- Statistik real-time: Total kamera, total lensa, rental hari ini, pendapatan hari ini
- Layout responsif dan user-friendly
- Navigasi menu yang intuitif

## Struktur Folder

```
sewakamera/
├── admin/
│   └── index.php                 (Dashboard Admin)
├── api/
│   ├── get-kamera.php           (API get daftar kamera)
│   └── get-lensa.php            (API get daftar lensa)
├── assets/
│   └── default/
│       ├── css/
│       ├── js/
│       └── images/
├── config/
│   ├── database.php             (Koneksi database + .env loader)
│   └── menu.json               (Konfigurasi menu dan modul)
├── kamera/
│   ├── index.php               (Daftar kamera)
│   ├── add.php                 (Tambah kamera)
│   ├── edit.php                (Edit kamera)
│   └── delete.php              (Hapus kamera)
├── lensa/
│   ├── index.php               (Daftar lensa)
│   ├── add.php                 (Tambah lensa)
│   ├── edit.php                (Edit lensa)
│   └── delete.php              (Hapus lensa)
├── kategori/
│   ├── index.php               (Daftar kategori)
│   ├── add.php                 (Tambah kategori)
│   ├── edit.php                (Edit kategori)
│   └── delete.php              (Hapus kategori)
├── pelanggan/
│   ├── index.php               (Daftar pelanggan)
│   ├── add.php                 (Tambah pelanggan)
│   ├── edit.php                (Edit pelanggan)
│   └── delete.php              (Hapus pelanggan)
├── transaksi/
│   ├── index.php               (Daftar rental)
│   ├── add.php                 (Buat rental baru)
│   ├── detail.php              (Detail rental + tambah item)
│   ├── edit.php                (Edit tanggal rental)
│   └── detaildelete.php        (Hapus item dari rental)
├── pengembalian/
│   ├── index.php               (Daftar pengembalian)
│   ├── add.php                 (Input pengembalian baru)
│   └── detail.php              (Detail pengembalian)
├── lib/
│   ├── auth.php                (Autentikasi & autorisasi)
│   └── functions.php           (Helper functions)
├── views/
│   └── default/
│       ├── header.php
│       ├── sidebar.php         (Menu & navigasi)
│       ├── topnav.php
│       ├── footer.php
│       └── lainnya...
├── vendor/                      (Composer dependencies)
├── .env                        (Konfigurasi environment)
├── composer.json
└── index.php                   (Dashboard utama)
```

## Database Schema

### Tabel Kamera
```sql
CREATE TABLE kamera (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_kamera VARCHAR(30) UNIQUE,
  nama_kamera VARCHAR(150),
  merk VARCHAR(100),
  kategori_id INT,
  stok INT,
  harga_sewa INT,
  kondisi ENUM('baik','rusak','maintenance'),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Lensa
```sql
CREATE TABLE lensa (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_lensa VARCHAR(30) UNIQUE,
  nama_lensa VARCHAR(150),
  merk VARCHAR(100),
  kategori_id INT,
  stok INT,
  harga_sewa INT,
  kondisi ENUM('baik','rusak','maintenance'),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Kategori
```sql
CREATE TABLE kategori (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama_kategori VARCHAR(100)
);
```

### Tabel Pelanggan
```sql
CREATE TABLE pelanggan (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(150),
  nik VARCHAR(50),
  no_hp VARCHAR(20),
  alamat TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Transaksi
```sql
CREATE TABLE transaksi (
  id INT PRIMARY KEY AUTO_INCREMENT,
  kode_transaksi VARCHAR(50),
  pelanggan_id INT,
  tgl_sewa DATE,
  tgl_kembali DATE,
  total INT DEFAULT 0,
  status ENUM('disewa','dikembalikan'),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

### Tabel Detail Transaksi
```sql
CREATE TABLE detail_transaksi (
  id INT PRIMARY KEY AUTO_INCREMENT,
  transaksi_id INT,
  jenis ENUM('kamera','lensa'),
  barang_id INT,
  qty INT,
  harga INT,
  subtotal INT
);
```

### Tabel Pengembalian
```sql
CREATE TABLE pengembalian (
  id INT PRIMARY KEY AUTO_INCREMENT,
  transaksi_id INT,
  tgl_dikembalikan DATE,
  terlambat INT,
  denda INT,
  kondisi_barang ENUM('baik','rusak')
);
```

### Tabel Users
```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nama VARCHAR(100),
  username VARCHAR(50) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin','petugas'),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Konfigurasi

### File .env
```env
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
DB_NAME=db_rental_kamera
DB_PORT=3306
BASE_PATH=/galih/sewakamera
THEME=default
```

### File config/menu.json
```json
{
  "roles": {
    "admin": {
      "label": "admin",
      "dashboard": "admin/index.php",
      "permissions": ["read", "create", "update", "delete"]
    }
  },
  "modules": {
    "kamera": { "allowed_roles": ["admin"] },
    "lensa": { "allowed_roles": ["admin"] },
    "kategori": { "allowed_roles": ["admin"] },
    "transaksi": { "allowed_roles": ["admin"] },
    "pengembalian": { "allowed_roles": ["admin"] },
    "pelanggan": { "allowed_roles": ["admin"] }
  }
}
```

## Cara Penggunaan

### 1. Setup Awal
1. Install PHP 7.4+ dan MySQL 5.7+
2. Clone/copy projek ke htdocs XAMPP
3. Buat database `db_rental_kamera`
4. Import struktur tabel (lihat section Database Schema)
5. Update file `.env` dengan konfigurasi database Anda
6. Akses aplikasi di `http://localhost/galih/sewakamera`

### 2. Alur Kerja Rental

**Langkah 1: Setup Master Data**
- Buka Menu Master Data > Kategori
- Tambahkan kategori (DSLR, Mirrorless, Standard, Tele, dll)
- Menu > Kamera > Tambah Kamera (minimal 2-3 item untuk testing)
- Menu > Lensa > Tambah Lensa (minimal 2-3 item)
- Menu > Pelanggan > Tambah Pelanggan (minimal 1-2 pelanggan)

**Langkah 2: Buat Rental Baru**
- Buka Menu Transaksi > Rental Baru
- Pilih pelanggan
- Tentukan tanggal sewa dan kembali
- Klik "Buat Rental"
- Di halaman detail, klik "Tambah Item"
- Pilih jenis (Kamera/Lensa), pilih barang, qty, harga otomatis terisi
- Klik "Tambah" (repeat untuk item lain)

**Langkah 3: Catat Pengembalian**
- Buka Menu Transaksi > Pengembalian
- Klik "Input Pengembalian"
- Pilih transaksi yang akan dikembalikan
- Masukkan tanggal pengembalian (sistem otomatis hitung denda jika terlambat)
- Catat kondisi barang
- Klik "Simpan Pengembalian"
- Lihat ringkasan denda di halaman detail pengembalian

**Langkah 4: Monitoring**
- Dashboard menampilkan statistik real-time
- Buka transaksi > lihat semua rental status
- Buka pengembalian > lihat semua pengembalian + denda

## Fitur Keamanan

1. **Password Hashing**: Menggunakan `password_hash()` PHP
2. **CSRF Protection**: Token CSRF di setiap form
3. **SQL Injection Prevention**: Menggunakan `mysqli_real_escape_string()` dan prepared statements
4. **XSS Prevention**: Menggunakan `htmlspecialchars()` untuk output
5. **Session Management**: Validasi session user untuk setiap akses
6. **Role-based Access Control**: Hanya admin yang bisa akses (extensible)

## Teknologi yang Digunakan

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript Vanilla
- **HTTP Method**: GET, POST
- **Dependency Manager**: Composer (PHP Dotenv)
- **Framework Styling**: Custom CSS (no Bootstrap atau Tailwind)

## Troubleshooting

### 1. Koneksi Database Gagal
- Periksa konfigurasi .env
- Pastikan MySQL berjalan
- Verifikasi user/password database

### 2. Redirect Loop
- Pastikan file `index.php` ada di folder `admin/`
- Periksa `BASE_PATH` di `.env`

### 3. API Get Kamera/Lensa Tidak Bekerja
- Pastikan folder `api/` sudah ada
- Pastikan file `api/get-kamera.php` dan `api/get-lensa.php` ada
- Buka console browser F12 untuk cek error

### 4. Form Tidak Bisa Disubmit
- Pastikan CSRF token valid
- Cek `session_start()` dipanggil di awal file
- Pastikan method POST di form

## Pengembangan Lebih Lanjut

### Fitur yang Bisa Ditambahkan
1. **Laporan & Export**: Export rental/pengembalian ke PDF/Excel
2. **Payment Gateway**: Integrasi pembayaran online
3. **Email Notification**: Kirim reminder rental dan denda
4. **Mobile App**: Develop mobile app untuk rental tracking
5. **Multi-user Dashboard**: Berbeda view untuk admin vs petugas
6. **Booking Sistem**: Pelanggan bisa booking online
7. **QR Code**: Track kamera via QR code
8. **Analytics**: Dashboard dengan chart/grafik rental trends

### Optimasi Performa
1. Implementasi caching (Redis)
2. Database indexing untuk query besar
3. Pagination untuk list yang panjang
4. Asset minification (CSS/JS)
5. API caching untuk get-kamera/get-lensa

## Support & Kontribusi

Jika menemukan bug atau ingin berkontribusi:
1. Report issue dengan detail reproduksi
2. Submit pull request dengan deskripsi lengkap
3. Follow coding standards yang sudah ada

---

**Terakhir diupdate**: 25 Januari 2026
**Versi**: 1.0
**Status**: Production Ready
