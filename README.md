# 📦 Sipang - Sistem Manajemen Peminjaman

Sipang adalah aplikasi web manajemen peminjaman barang/aset yang memungkinkan pengguna untuk mencatat, melacak, dan mengelola transaksi peminjaman dengan mudah. Aplikasi ini dibangun menggunakan **Laravel 13** dengan desain modern menggunakan **TailwindCSS** dan **Flowbite**.

## ✨ Fitur Utama

- **🔐 Sistem Autentikasi**: Login dan register untuk pengguna dengan kontrol akses berdasarkan role (User & Admin)
- **📊 Dashboard**: Visualisasi data peminjaman dengan grafik menggunakan Chart.js
- **📋 Manajemen Peminjaman**:
    - Pengguna dapat membuat, melihat, dan mengelola peminjaman mereka
    - Admin dapat melihat semua peminjaman di sistem
    - Tracking status peminjaman (ongoing/completed)
- **🏷️ Manajemen Kategori**: Admin dapat membuat dan mengelola kategori barang
- **📦 Manajemen Barang**: Admin dapat menambah, mengedit, dan menghapus barang/aset
- **👥 Manajemen Pengguna**: Admin dapat mengelola data pengguna sistem
- **📤 Import/Export Data**:
    - Ekspor data pengguna ke format Excel
    - Ekspor data barang ke format Excel
    - Ekspor data peminjaman ke format Excel
    - Impor data barang dari file Excel
- **📱 QR Code & Asset Tracking**:
    - Generate dan print QR code untuk setiap barang
    - Scanner QR code untuk tracking barang real-time
    - Melacak detail peminjaman melalui barcode item
- **⚙️ Pengaturan Profil**: Pengguna dapat mengubah data profil dan password mereka
- **📱 Responsive Design**: Tampilan yang optimal di desktop dan mobile devices

## 🛠️ Stack Teknologi

- **Backend**: Laravel 13 (PHP 8.3+)
- **Frontend**: TailwindCSS 4.3 + Flowbite 4.0
- **Build Tool**: Vite 8.0
- **Database**: MySQL
- **Chart Library**: Chart.js 4.5
- **Excel Library**: Laravel Excel (Maatwebsite\Excel)
- **Testing**: PHPUnit 12.5

## 📋 Requirements

- **PHP**: 8.3 atau lebih tinggi
- **Composer**: Untuk mengelola dependencies PHP
- **Node.js & npm**: Untuk mengelola dependencies JavaScript
- **Database**: MySQL

## 🚀 Instalasi & Setup

### 1. Clone Repository

```bash
git clone <repository-url>
cd sipang
```

### 2. Setup Otomatis (Recommended)

```bash
composer run setup
```

Script ini akan secara otomatis:

- Install PHP dependencies
- Setup file `.env`
- Generate application key
- Jalankan database migration
- Install npm dependencies
- Build frontend assets

### 3. Setup Manual

#### Install PHP Dependencies

```bash
composer install
```

#### Setup Environment File

```bash
cp .env.example .env
php artisan key:generate
```

#### Database Setup

```bash
php artisan migrate
# Optional: Jalankan seeder untuk data dummy
php artisan db:seed
```

#### Install Frontend Dependencies

```bash
npm install
npm run build
```

## 💻 Menjalankan Aplikasi

### Development Mode

```bash
composer run dev
```

Command ini akan menjalankan:

- Laravel Development Server (port 8000)
- Queue Listener
- Log Streamer (Pail)
- Vite Development Server

### Production Mode

```bash
npm run build
php artisan serve
```

Akses aplikasi di: **http://localhost:8000**

## 📁 Struktur Direktori

```
sipang/
├── app/
│   ├── Http/
│   │   └── Controllers/     # Request handlers
│   ├── Models/              # Data models (User, Loan, Item, Category, LoanDetail)
│   ├── Policies/            # Authorization policies
│   └── Providers/           # Service providers
├── database/
│   ├── migrations/          # Schema migrations
│   ├── factories/           # Model factories
│   └── seeders/             # Database seeders
├── resources/
│   ├── views/               # Blade templates
│   └── css/                 # Stylesheets (TailwindCSS)
├── routes/
│   └── web.php              # Web routes
├── public/                  # Public assets
├── config/                  # Configuration files
└── tests/                   # Unit & Feature tests
```

## 🔐 User Roles & Permissions

### User Role

- Login & register
- Melihat dashboard pribadi dengan statistik peminjaman mereka
- Membuat peminjaman baru
- Melihat riwayat peminjaman pribadi
- Mengubah profil dan password

### Admin Role

- Akses semua fitur User
- Mengelola semua pengguna (CRUD)
- Mengelola kategori barang (CRUD)
- Mengelola inventory barang (CRUD)
- Melihat semua peminjaman di sistem

## 🌐 Route & API Endpoints

### Public Routes

- `GET /login` - Halaman login
- `POST /login` - Submit login
- `POST /logout` - Logout
- `GET /register` - Halaman register
- `POST /register` - Submit register

### Authenticated Routes

- `GET /dashboard` - Dashboard user
- `GET /dashboard/settings` - Pengaturan profil
- `PUT /dashboard/settings` - Update profil
- `RESOURCE /dashboard/loans` - CRUD peminjaman

### Admin Routes (Requires Auth + Admin Role)

- `RESOURCE /dashboard/users` - Manajemen pengguna
- `RESOURCE /dashboard/items` - Manajemen barang
- `RESOURCE /dashboard/categories` - Manajemen kategori
- `GET /users/export` - Export data pengguna ke Excel
- `GET /items/export` - Export data barang ke Excel
- `GET /loans/export` - Export data peminjaman ke Excel
- `POST /items/import` - Import data barang dari Excel
- `GET /dashboard/items` - Generate dan tampilkan QR code semua barang
- `GET /items/print-tag` - Print semua QR code tags
- `GET /items/print-tag/:id` - Print QR code single item
- `GET /dashboard/scanner` - Halaman scanner QR code
- `GET /dashboard/scanner/result/:item_code` - Hasil tracking barang via QR code

## 📤 Import/Export Data

### Export Data

Admin dapat mengekspor data ke format Excel dari halaman manajemen masing-masing:

#### Export Pengguna

- **Endpoint**: `GET /users/export`
- **Columns**: No, Nama, NIP, Email, Role
- **File**: `users-[timestamp].xlsx`

#### Export Barang

- **Endpoint**: `GET /items/export`
- **Columns**: No, Nama Barang, Brand, Kode Barang, Kategori, ID Kategori, Kondisi, Status
- **File**: `items-[timestamp].xlsx`

#### Export Peminjaman

- **Endpoint**: `GET /loans/export`
- **Columns**: No, Kode Peminjaman, Peminjam, Tanggal Peminjaman, Tanggal Pengembalian, Status
- **File**: `loans-[timestamp].xlsx`

### Import Data

Admin dapat mengimpor data barang dari file Excel.

#### Import Barang

- **Endpoint**: `POST /items/import`
- **File Format**: Excel (.xlsx, .csv)
- **Required Columns**:
    - `category_id` (ID kategori yang sudah ada)
    - `item_name` (Nama barang)
    - `brand` (Brand/Merek)
    - `item_code` (Kode barang)
    - `condition` (Kondisi: baik/rusak ringan/rusak berat)
    - `status` (Status: tersedia/dipinjam)

**Contoh File Import:**

```
category_id,item_name,brand,item_code,condition,status
1,Asus Vivobook 14,Asus,LAP-2026-17829,bagus,tersedia
```

**Cara Menggunakan:**

1. Siapkan file Excel dengan format sesuai spesifikasi di atas
2. Buka halaman `Dashboard > Barang`
3. Klik tombol "Import Barang"
4. Pilih file Excel yang sudah disiapkan
5. Klik "Upload" untuk mengimpor data

## 📱 QR Code & Asset Tracking

Fitur scanner QR code memudahkan tracking dan manajemen aset secara real-time melalui qr-code item.

### Generate & Print QR Code

Admin dapat membuat dan mencetak QR code untuk setiap barang:

- **Endpoint Generate**: `GET /dashboard/items` - Halaman untuk generate QR code
- **Print Semua**: `GET /items/print-tag` - Cetak QR code untuk semua barang
- **Print Individual**: `GET /items/print-tag/:id` - Cetak QR code untuk barang tertentu

Setiap QR code berisi kode barang unik yang dapat dipindai untuk melacak informasi dan status peminjaman barang.

### Asset Tracking dengan Scanner

Admin dapat melacak status aset menggunakan scanner QR code:

- **Halaman Scanner**: `GET /dashboard/scanner` - Interface scanner QR code
- **Result Endpoint**: `GET /dashboard/scanner/result/:item_code` - Informasi detail tracking barang

**Informasi yang Ditampilkan:**

- Data barang (nama, brand, kode item, kategori, kondisi)
- Status saat ini (tersedia/dipinjam)
- Jika sedang dipinjam: nama peminjam, kode peminjaman, tanggal peminjaman

**Cara Menggunakan:**

1. Buka halaman `Dashboard > Tracking Asset Scanner`
2. kamera atau webcam untuk memindai QR code pada barang
3. Sistem akan menampilkan informasi detail dan status peminjaman barang secara real-time

## 🧪 Testing

```bash
# Jalankan semua test
composer run test

# Jalankan test specific file
php artisan test tests/Feature/LoginTest.php

# Jalankan dengan verbose output
php artisan test --verbose
```

## 🔧 Development

### Linting & Code Standards

```bash
# Format code dengan Laravel Pint
./vendor/bin/pint

# Check code standards
./vendor/bin/pint --test
```

### Asset Building

```bash
# Development (watch mode)
npm run dev

# Production (minified)
npm run build
```

### Database Commands

```bash
# Jalankan migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback

# Refresh database (reset & migrate)
php artisan migrate:refresh

# Seed database
php artisan db:seed
```

## 📊 Data Models

### User

- id, name, nip, email, password, role (user/admin), email_verified_at
- Relationship: hasMany(Loan)

### Loan

- id, user_id, loan_code, loan_date, return_date, status, created_at, updated_at
- Relationship: belongsTo(User), hasMany(LoanDetail)

### Item

- id, category_id, item_name, brand, item_code, condition, status, image, created_at, updated_at
- Relationship: belongsTo(Category), hasMany(LoanDetail)

### Category

- id, category_name, category_code, created_at, updated_at

### LoanDetail

- id, loan_id, item_id, loan_condition, return_condition
- Relationship: belongsTo(Loan), belongsTo(Item)

## 🐛 Troubleshooting

### Migration Errors

```bash
# Reset database completely
php artisan migrate:reset
php artisan migrate
```

### Permission Errors

```bash
# Fix storage permissions
chmod -R 775 storage bootstrap/cache
```

### Dependencies Issues

```bash
# Clear composer cache & reinstall
composer clear-cache
composer install

# Clear npm cache & reinstall
npm cache clean --force
npm install
```

## 📝 Environment Variables

Key environment variables di `.env`:

```
APP_NAME=Sipang
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Lihat `.env.example` untuk dokumentasi lengkap.

## 📄 License

The Sipang application is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 👨‍💻 Development Info

Aplikasi ini dikembangkan menggunakan best practices Laravel dan modern web development practices. Untuk kontribusi atau melaporkan bug, silakan buat issue di repository ini.

---

**Selamat menggunakan Sipang! 🎉**
