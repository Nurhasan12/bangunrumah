# SiMandor / BangunRumah — Dokumentasi Lengkap Aplikasi Web Manajemen Proyek Konstruksi & Penggajian Tukang

Aplikasi web profesional berbasis **Laravel 11/12** yang dirancang khusus untuk kontraktor dan mandor proyek konstruksi (bangunan rumah/gedung). Aplikasi ini menggantikan pencatatan Excel manual dengan sistem terintegrasi untuk pengelolaan proyek, RAB bertingkat, tracking bahan & progres pekerjaan, absensi harian/mingguan, kasbon pekerja, penggajian otomatis (payroll), serta halaman monitoring real-time untuk owner/klien.

---

## 📑 Daftar Isi
1. [Ringkasan & Fitur Utama](#-fitur-utama)
2. [Arsitektur & Tech Stack](#-arsitektur--tech-stack)
3. [Struktur Direktori Proyek](#-struktur-direktori-proyek)
4. [Skema Database & Relasi Model](#-skema-database--relasi-model)
5. [Alur Kerja & Rumus Perhitungan Sistem](#-alur-kerja--rumus-perhitungan-sistem)
6. [Role & Hak Akses (RBAC)](#-role--hak-akses-rbac)
7. [Panduan Instalasi Pengembangan Lokal](#-panduan-instalasi-pengembangan-lokal)
8. [Panduan Deployment Production & Hosting](#-panduan-deployment-production--hosting)
9. [Catatan Optimasi Performa](#-catatan-optimasi-performa)
10. [Troubleshooting & FAQ](#-troubleshooting--faq)

---

## 🌟 Fitur Utama

### 1. 🏗️ Manajemen Multi-Proyek & RAB (Rencana Anggaran Biaya)
- Pengelolaan banyak proyek konstruksi dalam satu dashboard (Status: *Persiapan, Berjalan, Selesai, Ditunda*).
- Setup RAB bertingkat berdasarkan **Kategori Pekerjaan & Lantai** (*Lantai 1, Lantai 2, Umum/Finishing*).
- **Import RAB dari Microsoft Excel (.xlsx)**: Parse otomatis struktur kategori, item pekerjaan, volume, dan harga satuan.
- **Export RAB ke Excel (.xlsx)**: Mengunduh susunan RAB dan rekap pengeluaran proyek kapan saja.

### 2. 📋 Tracking Jasa Pekerjaan & Pembelian Bahan Material
- **Tracking Jasa Pekerjaan**: Monitoring status (*Belum Mulai, Proses, Selesai*), persentase progress (%), alokasi dana jasa, dan histori perubahan (*progress logs*).
- **Tracking & Pembelian Bahan Material**:
  - Alokasi otomatis/custom pembelian bahan terhadap RAB.
  - Tracking status pembelian (*Belum Beli, Sebagian, Lengkap*).
  - Perhitungan profit belanja/toko dan breakdown per kategori belanja.

### 3. 📅 Absensi Harian & Grid 7-Hari Mingguan (Minggu ➔ Sabtu)
- **Grid Absensi 7 Hari Mingguan**: Input absensi seluruh tim pekerja sekaligus dari HP di lokasi proyek.
- Status kehadiran: *Hadir (1.0 hari)*, *Setengah Hari (0.5 hari)*, *Izin*, *Sakit*, dan *Alpha/Tidak Hadir*.
- Pencatatan **Jam Lembur** dan **Tarif Lembur Custom / Harian** per pekerja.

### 4. 💸 Manajemen Kasbon Pekerja & Alokasi Duit
- Pencatatan pinjaman/kasbon pekerja berdasarkan tanggal, jumlah, dan alasan.
- Skema alokasi fund source: **Duit Jasa** atau **Duit Bahan**.
- Pelunasan kasbon otomatis terintegrasi saat *generate payroll* atau pencatatan cicilan manual.

### 5. 💰 Penggajian Otomatis (Payroll) & Slip Gaji PDF
- **Generate Payroll Otomatis**: Menghitung akumulasi hari hadir + lemburan berdasarkan periode absensi.
- Tipe Penggajian: **Gaji Harian**, **Gaji Mingguan**, dan **Gaji Bulanan**.
- **Potongan Kasbon Otomatis**: Memotong sisa kasbon aktif secara otomatis dengan batas maksimal upah kotor (*gross pay*).
- **Cetak Slip Gaji per Pekerja (PDF)** dan Rekap Slip Gaji Semua Periode.

### 6. 🌐 Public Monitoring Online untuk Owner / Klien
- Kode Akses Unik per Proyek (contoh: `PRJ-XXXXXX`).
- Pemilik rumah / klien dapat memantau progress konstruksi, foto progress, dan statistik keuangan real-time via URL `/pantau/{code}` tanpa login.

### 7. 📊 Laporan Keuangan, Termin, & Prive Mandor
- Pencatatan **Termin / Pencairan Dana Klien** (Jasa, Bahan, Umum).
- Pencatatan **Prive / Penarikan Profit Mandor**.
- Export laporan komprehensif ke format PDF/Excel untuk *Overview, Jasa, Bahan, Belanja, Profit Margin, Pencairan, Absensi,* dan *Evaluasi*.

---

## 🛠️ Arsitektur & Tech Stack

- **Framework Backend**: Laravel 11 / 12 (PHP >= 8.2)
- **Frontend Layer**: Laravel Blade + Livewire 3 + Alpine.js
- **Styling**: Tailwind CSS v4 (Kompilasi Statis via Vite 8)
- **Database**: MySQL 8.0+ / MariaDB 10.4+
- **Bundler & Build Tool**: Vite 8
- **Export Engine**: `phpoffice/phpspreadsheet` & DomPDF / Native Print Layout
- **Icons & Modals**: Lucide Icons & SweetAlert2

---

## 📁 Struktur Direktori Proyek

```
bangunrumah/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── AttendanceController.php        # Kelola Absensi Proyek & Global
│   │   │   │   ├── DashboardController.php         # Dashboard Admin & Mandor
│   │   │   │   ├── KasbonController.php            # Pencatatan & Cicilan Kasbon
│   │   │   │   ├── LandingAdminController.php      # Kelola Content Landing Page
│   │   │   │   ├── MandorWithdrawalController.php # Prive & Penarikan Profit Mandor
│   │   │   │   ├── MaterialController.php          # CRUD Bahan Material RAB
│   │   │   │   ├── MaterialPurchaseController.php  # Pembelian & Belanja Bahan
│   │   │   │   ├── PayrollController.php           # Generate & Finalisasi Gaji
│   │   │   │   ├── ProjectController.php          # CRUD & Detail Proyek (10 Tab)
│   │   │   │   ├── ProjectDisbursementController.php # Pencairan Dana Termin
│   │   │   │   ├── ProjectExportController.php     # Export Excel & Slip Gaji PDF
│   │   │   │   ├── ProjectImportController.php     # Import RAB dari Excel
│   │   │   │   ├── ProjectReportController.php     # PDF Laporan per Tab Proyek
│   │   │   │   ├── PurchaseCategoryController.php  # Kategori Belanja Bahan
│   │   │   │   ├── UserController.php              # Kelola User & Hak Akses
│   │   │   │   ├── WorkCategoryController.php      # Kategori Pekerjaan RAB
│   │   │   │   ├── WorkerController.php            # Master Pekerja & Riwayat Karir
│   │   │   │   └── WorkItemController.php          # Tracking Item Pekerjaan Jasa
│   │   │   ├── LandingController.php               # Public Landing Page
│   │   │   └── PublicMonitoringController.php      # Monitoring Proyek Owner (/pantau)
│   ├── Models/
│   │   ├── Attendance.php              # Model Absensi Pekerja
│   │   ├── Kasbon.php                  # Model Pinjaman Kasbon
│   │   ├── KasbonAllocation.php        # Alokasi Kasbon ke Pekerjaan/Bahan
│   │   ├── KasbonPayment.php           # Pembayaran/Cicilan Kasbon
│   │   ├── LandingSetting.php          # Pengaturan Landing Page (Cached)
│   │   ├── MandorWithdrawal.php        # Prive / Penarikan Profit Mandor
│   │   ├── Material.php                # Master Bahan RAB
│   │   ├── MaterialPurchase.php        # Catatan Pembelian Bahan
│   │   ├── MaterialPurchaseAllocation.php # Alokasi Pembelian ke RAB
│   │   ├── Payroll.php                 # Periode Penggajian
│   │   ├── PayrollDetail.php           # Rincian Gaji per Pekerja
│   │   ├── ProgressLog.php             # Histori Update Progress Jasa
│   │   ├── Project.php                 # Model Proyek Utama (Computed Helpers)
│   │   ├── ProjectDisbursement.php     # Pencairan Dana / Termin
│   │   ├── ProjectWorker.php           # Pivot Pekerja Assigned ke Proyek
│   │   ├── User.php                    # User Account (Admin / Mandor)
│   │   ├── WorkCategory.php            # Kategori Pekerjaan RAB
│   │   ├── Worker.php                  # Master Data Pekerja/Tukang
│   │   ├── WorkerHistory.php           # Histori Promosi & Kenaikan Gaji Pekerja
│   │   └── WorkItem.php                # Item Pekerjaan Jasa RAB
├── database/
│   ├── migrations/                     # Skema Tabel & Indeks Performa
│   └── seeders/                        # Default Admin & Data Awal
├── public/
│   └── build/                          # Asset Statis Hasil Kompilasi Vite
├── resources/
│   ├── css/
│   │   └── app.css                     # Tailwind CSS v4 Custom Theme (@theme)
│   ├── js/
│   │   └── app.js                      # Entry JavaScript
│   └── views/
│       ├── layouts/
│       │   └── admin.blade.php         # Layout Utama Admin/Mandor (Vite Compiled)
│       └── pages/
│           ├── admin/
│           │   ├── dashboard.blade.php
│           │   ├── projects/
│           │   │   ├── index.blade.php
│           │   │   ├── show.blade.php  # Wrapper 10 Tab Proyek
│           │   │   └── partials/       # Partial 10 Tab & Modal Dialog
│           │   └── workers/
│           └── public/
│               └── monitoring-show.blade.php # Halaman Pantau Owner
├── routes/
│   └── web.php                         # Seluruh Rute Aplikasi
├── README.md                           # Dokumentasi Lengkap Proyek
└── sistem.md                           # Dokumentasi Spesifikasi Awal Sistem
```

---

## 🗄️ Skema Database & Relasi Model

```mermaid
erDiagram
    PROJECTS ||--o{ WORK_CATEGORIES : contains
    PROJECTS ||--o{ PROJECT_WORKERS : assigns
    PROJECTS ||--o{ MATERIAL_PURCHASES : records
    PROJECTS ||--o{ KASBONS : issues
    PROJECTS ||--o{ PAYROLLS : generates
    PROJECTS ||--o{ PROJECT_DISBURSEMENTS : receives
    PROJECTS ||--o{ MANDOR_WITHDRAWALS : withdraws

    WORK_CATEGORIES ||--o{ WORK_ITEMS : includes
    WORK_CATEGORIES ||--o{ MATERIALS : includes

    WORKERS ||--o{ PROJECT_WORKERS : assigned
    WORKERS ||--o{ ATTENDANCES : records
    WORKERS ||--o{ KASBONS : owes
    WORKERS ||--o{ PAYROLL_DETAILS : receives
    WORKERS ||--o{ WORKER_HISTORIES : tracks

    PAYROLLS ||--o{ PAYROLL_DETAILS : contains
    KASBONS ||--o{ KASBON_PAYMENTS : receives
    KASBONS ||--o{ KASBON_ALLOCATIONS : allocates
    MATERIAL_PURCHASES ||--o{ MATERIAL_PURCHASE_ALLOCATIONS : allocates
```

---

## 🧮 Alur Kerja & Rumus Perhitungan Sistem

### 1. Perhitungan Upah Kotor (Gross Pay)
- **Gaji Harian**:
  $$\text{Gross Pay} = (\text{Total Hari Hadir} \times \text{Daily Rate}) + \text{Total Upah Lembur}$$
  - *Status Hadir* = 1.0 hari
  - *Status Setengah Hari* = 0.5 hari
  - *Upah Lembur/Hari* = $\text{Jam Lembur} \times \text{Tarif Lembur/Jam}$ (Default tarif/jam = $\text{Daily Rate} / 8$).
- **Gaji Mingguan / Bulanan**:
  $$\text{Gross Pay} = \text{Fixed Salary} + \text{Total Upah Lembur}$$

### 2. Perhitungan Upah Bersih (Net Pay) & Potongan Kasbon
$$\text{Net Pay} = \max(0, \text{Gross Pay} - \text{Potongan Kasbon} - \text{Potongan Lain})$$
- Potongan kasbon secara otomatis dipatok maksimal senilai `Gross Pay` agar gaji bersih tidak minus.
- Sisa kasbon yang belum terpotong tetap tersimpan sebagai status `dicicil` atau `belum_lunas` untuk periode payroll berikutnya.

### 3. Perhitungan Ketahanan Kas (Payroll Runway Days)
$$\text{Runway Days Kas} = \lfloor \frac{\text{Sisa Kas Tangan}}{\text{Average Daily Burn Rate}} \rfloor$$
- **Daily Burn Rate**: Beban rata-rata upah harian aktual berdasarkan histori kehadiran tim pekerja di proyek.

---

## 👥 Role & Hak Akses (RBAC)

| Modul / Fitur | Role Owner / Admin | Role Mandor |
| --- | :---: | :---: |
| **Kelola Semua Proyek** | ✅ Full CRUD | ❌ Hanya Proyek Assigned |
| **Setup & Edit RAB** | ✅ Ya | ❌ Read-Only |
| **Input Absensi Pekerja** | ✅ Ya | ✅ Ya (Di Proyeknya) |
| **Catat Pembelian & Progress** | ✅ Ya | ✅ Ya (Di Proyeknya) |
| **Ajukan / Catat Kasbon** | ✅ Ya | ✅ Ya (Di Proyeknya) |
| **Generate & Bayar Payroll** | ✅ Ya | ❌ Tidak Bisa Finalisasi |
| **Pencairan Dana (Termin)** | ✅ Ya | ❌ Khusus Admin |
| **Prive / Penarikan Profit** | ✅ Ya | ❌ Khusus Admin |
| **Manajemen User & Landing** | ✅ Ya | ❌ Khusus Admin |

---

## 🚀 Panduan Instalasi Pengembangan Lokal

### 1. Prasyarat Sistem
- PHP >= 8.2 (ekstensi wajib: `pdo_mysql`, `mbstring`, `gd`, `xml`, `zip`, `bcmath`)
- Composer >= 2.x
- Node.js >= 18.x & NPM
- MySQL Server >= 8.0 / MariaDB >= 10.4

### 2. Langkah-Langkah Setup

```bash
# 1. Clone repository
git clone https://github.com/username/bangunrumah.git
cd bangunrumah

# 2. Install dependensi PHP & Node.js
composer install
npm install

# 3. Salin file environment
cp .env.example .env

# 4. Konfigurasi database di file .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bangunrumah
DB_USERNAME=root
DB_PASSWORD=

# 5. Generate Application Key
php artisan key:generate

# 6. Jalankan Migrasi Database & Seeder
php artisan migrate --seed

# 7. Kompilasi asset frontend
npm run build

# 8. Jalankan Local Server
php artisan serve
```

---

## ⚡ Panduan Deployment Production & Hosting

Agar aplikasi berjalan secepat kilat di server hosting / cPanel / VPS:

### 1. Kompilasi Asset Statis
Jalankan `npm run build` sebelum mengunggah file ke server production. Pastikan folder `public/build/` terunggah sepenuhnya.

### 2. Perintah Wajib di Server Hosting
Setelah mengunggah file update ke server production, jalankan perintah berikut:

```bash
# 1. Jalankan migrasi indeks database di hosting
php artisan migrate --force

# 2. Cache konfigurasi, route, dan tampilan Blade
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 3. Optimalkan Autoloader Composer
composer dump-autoload -o --no-dev
```

---

## 🛠️ Catatan Optimasi Performa

1. **Jumlah Query Terpangkas >90%**:
   Halaman Detail Proyek memuat 10 tab navigasi. Seluruh kueri Eloquent pada Controller menggunakan **Eager Loading** terpusat (`with(...)`) dan koleksi *in-memory* (`values()`), sehingga pemanggilan 10 tab hanya mengeksekusi **12–15 SQL queries** (sebelumnya >220 queries).

2. **Indeks Database Komposit**:
   Tabel `attendances`, `kasbons`, `payroll_details`, `materials`, `kasbon_allocations`, `material_purchase_allocations`, dan `projects` dilengkapi indeks komposit MySQL pada kolom pencarian tinggi (`project_id`, `date`, `status`, `public_code`).

3. **Kompilasi CSS Statis**:
   Menggunakan Vite static asset compilation yang memuat CSS terkompilasi langsung dari `public/build/assets/` tanpa rendering delay dari Play CDN.

---

## ❓ Troubleshooting & FAQ

### Q1: Kenapa tampilan di server hosting tidak berubah setelah update file?
**Jawab**: Jalankan perintah pembersihan cache di server hosting:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Q2: Error "Permission denied" pada folder storage di hosting?
**Jawab**: Berikan hak akses write (775 atau 755) pada direktori berikut:
```bash
chmod -R 775 storage bootstrap/cache
```

---

## 📄 Lisensi

Proyek ini dikembangkan di bawah lisensi [MIT License](LICENSE).
