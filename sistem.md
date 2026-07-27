# PROMPT: Aplikasi Manajemen Proyek Konstruksi (Web-based)

> Cara pakai: copy seluruh isi file ini ke Claude Code (atau AI coding tool lain) sebagai instruksi awal. Bisa dikerjakan bertahap per FASE — jangan minta semua fitur sekaligus dalam satu prompt kalau project di-generate oleh AI, supaya hasilnya rapi dan bisa dicek satu-satu.

---

## 1. RINGKASAN PROJECT

Buatkan aplikasi web manajemen proyek konstruksi bernama **"SiMandor"** (atau nama lain yang lebih pas) untuk kontraktor/mandor kecil-menengah yang menangani beberapa proyek rumah/bangunan sekaligus.

Aplikasi ini menggantikan sistem tracking manual berbasis Excel (RAB, tracking progress jasa, tracking bahan) dan menambahkan fitur manajemen tenaga kerja (absensi, kasbon, penggajian) yang selama ini belum ada.

**Tujuan utama:**

1. Owner/admin bisa membuat & memantau banyak proyek dari satu dashboard.
2. Mandor bisa update progress pekerjaan & pembelian bahan langsung dari HP di lapangan.
3. Ada pencatatan tenaga kerja: absensi harian, kasbon, dan penggajian otomatis berdasarkan absensi + potongan kasbon.
4. Owner bisa lihat laporan keuangan proyek (anggaran vs terpakai) kapan saja, real-time.

---

## 2. TECH STACK

- **Backend**: Laravel 11 (PHP 8.2+)
- **Frontend**: Laravel Blade + Livewire 3 + Alpine.js (hindari SPA terpisah supaya development cepat)
- **Styling**: Tailwind CSS
- **Database**: MySQL
- **Chart**: Chart.js (untuk grafik progress & budget per lantai/kategori)
- **Auth**: Laravel Breeze/Fortify + role-based access (pakai package `spatie/laravel-permission`)
- **File upload**: local storage dulu (foto progress, nanti bisa upgrade ke S3-compatible)
- **Export**: Laravel Excel (maatwebsite/excel) untuk export ke .xlsx, dan barryvdh/laravel-dompdf untuk export PDF slip gaji

---

## 3. ROLE & HAK AKSES

| Role                                             | Hak Akses                                                                                                                                                                                         |
| ------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Owner/Admin**                                  | Full akses: kelola semua proyek, approve kasbon, generate & lihat semua penggajian, kelola user/mandor                                                                                            |
| **Mandor**                                       | Hanya proyek yang di-assign ke dia: update progress pekerjaan, update status pembelian bahan, input absensi harian pekerja, ajukan kasbon pekerja. Tidak bisa hapus proyek atau lihat proyek lain |
| **Pekerja/Tukang** _(opsional, fase belakangan)_ | Login sederhana (atau tanpa login, cukup di-list oleh mandor), read-only: lihat slip gaji sendiri, sisa kasbon sendiri                                                                            |

---

## 4. STRUKTUR DATABASE (Skema Utama)

```
projects
- id, name, client_name, location, start_date, target_end_date,
  status (persiapan/berjalan/selesai/ditunda), total_budget_estimate,
  description, created_by, timestamps

work_categories        -- kategori pekerjaan per proyek (Struktur, Dinding, Plafond, dst)
- id, project_id, kode, name, floor (lantai_1/lantai_2/umum), sort_order

work_items             -- ini yang jadi "Tracking Jasa"
- id, category_id, name, budget_jasa, status (belum_mulai/proses/selesai),
  progress_percent, detail_tahapan, jasa_terpakai, catatan, sort_order

materials              -- ini yang jadi "Detail Bahan"
- id, category_id (atau work_item_id kalau mau lebih granular), name, unit,
  volume, unit_price, status_pembelian (belum_beli/sebagian/lengkap),
  bahan_terpakai, catatan, sort_order

progress_logs          -- histori perubahan progress (fitur yang Excel gak bisa)
- id, work_item_id, old_progress, new_progress, note, photo_path,
  updated_by (user_id), created_at

workers                -- data tukang/pekerja
- id, name, phone, jabatan (tukang/kepala_tukang/laden/lainnya),
  daily_rate, is_active

project_workers        -- pivot: pekerja yang ditugaskan ke proyek tertentu
- id, project_id, worker_id, assigned_date, is_active

attendances             -- absensi harian
- id, worker_id, project_id, date, status (hadir/setengah_hari/izin/sakit/alpha),
  overtime_hours, notes, recorded_by

kasbon                  -- catatan kasbon/pinjaman pekerja
- id, worker_id, project_id, date, amount, reason,
  status (belum_lunas/lunas/dicicil), deducted_in_payroll_id (nullable)

payrolls                -- periode penggajian (biasanya mingguan/bulanan)
- id, project_id, period_start, period_end, status (draft/final/dibayar),
  generated_by, generated_at

payroll_details          -- rincian gaji per pekerja per periode
- id, payroll_id, worker_id, total_hari_hadir, daily_rate,
  gross_amount, overtime_amount, kasbon_deduction, net_amount, notes

users                    -- akun login (owner & mandor)
- id, name, email, password, role, phone

project_user             -- pivot: mandor yang di-assign ke proyek tertentu
- id, project_id, user_id
```

---

## 5. STRUKTUR HALAMAN & ALUR

### 5.1 Dashboard (halaman utama setelah login)

- Card ringkasan: total proyek aktif, total anggaran seluruh proyek, total terpakai, jumlah pekerja aktif
- List proyek dalam bentuk card, tiap card tampilkan: nama proyek, lokasi, progress keseluruhan (%), anggaran vs terpakai (progress bar), status
- Tombol **"+ Buat Proyek Baru"**
- Untuk role Mandor: hanya tampilkan proyek yang di-assign ke dia

### 5.2 Buat Proyek Baru

Form: Nama proyek, nama klien/pemilik, lokasi, tanggal mulai, target selesai, estimasi anggaran total, assign mandor (kalau role owner).

Setelah proyek dibuat, arahkan ke halaman "Setup RAB" dengan 2 opsi:

- **Import dari Excel** — upload file RAB (format mengikuti struktur file RAB yang sudah ada: kategori, item pekerjaan, volume, harga satuan bahan & jasa) → sistem parse otomatis jadi work_categories, work_items, materials
- **Input Manual** — tambah kategori satu-satu lewat form (nama kategori, pilih lantai, lalu tambah pekerjaan & bahan di dalamnya)

### 5.3 Detail Proyek (halaman inti, pakai tab navigation)

**Tab 1 — Overview / Dashboard Proyek**

- Grafik donut/bar: anggaran vs terpakai per lantai (Lantai 1, Lantai 2, Umum) — replikasi persis dari struktur "Detail Bahan" Excel yang sudah dibuat sebelumnya
- Grafik progress keseluruhan (rata-rata progress semua pekerjaan)
- Ringkasan: total dana jasa terpakai, total dana bahan terpakai, sisa anggaran
- Widget kasbon aktif (total kasbon belum lunas semua pekerja di proyek ini)

**Tab 2 — Tracking Jasa** _(setara sheet "Tracking Jasa" di Excel)_

- Tabel pekerjaan dikelompokkan per lantai (Lantai 1 / Lantai 2 / Umum), collapsible per kategori
- Kolom: Nama Pekerjaan, Dana Jasa, Status (dropdown: Belum Mulai/Proses/Selesai), Detail Tahapan (muncul kalau status = Proses), Progress %, Jasa Terpakai, Sisa Dana
- Baris otomatis berubah warna biru kalau status = Selesai (pakai kondisi CSS, bukan Excel conditional formatting lagi)
- Tiap kali status/progress diupdate → otomatis tersimpan ke `progress_logs` (histori)
- Tombol tambah pekerjaan baru langsung dari tabel (tanpa perlu ke Excel lagi)

**Tab 3 — Detail Bahan** _(setara sheet "Detail Bahan" di Excel)_

- Sama seperti Tracking Jasa tapi untuk material, dikelompokkan per lantai → kategori → sub bagian
- Kolom: Nama Bahan, Satuan, Volume, Harga Satuan, Total Anggaran, Status Pembelian (Belum Beli/Sebagian/Lengkap), Bahan Terpakai, Sisa Dana
- Subtotal otomatis per kategori dan per lantai (real-time, gak perlu rumus manual kaya di Excel)

**Tab 4 — Tenaga Kerja & Absensi**

- List pekerja yang ditugaskan ke proyek ini (bisa assign pekerja baru dari master data `workers`)
- **Input absensi harian**: pilih tanggal → centang/pilih status tiap pekerja (Hadir/Izin/Sakit/Alpha) + jam lembur kalau ada
- Kalender/rekap bulanan: total hari hadir tiap pekerja dalam sebulan
- Bisa diinput oleh mandor langsung dari HP di lokasi proyek tiap sore/pagi

**Tab 5 — Kasbon**

- List kasbon per pekerja: tanggal, jumlah, alasan, status (belum lunas/lunas/dicicil)
- Form tambah kasbon baru (pekerja, jumlah, alasan, tanggal)
- Kasbon yang belum lunas otomatis muncul sebagai potongan saat generate payroll

**Tab 6 — Penggajian (Payroll)**

- Pilih periode (mingguan/bulanan) → sistem **generate otomatis**:
    - Ambil total hari hadir tiap pekerja dari `attendances` pada periode tsb
    - Hitung gross = hari_hadir × daily_rate + lembur
    - Potong kasbon yang belum lunas (partial atau full, sesuai kebijakan)
    - Net = gross − potongan kasbon
- Tampilkan tabel rincian per pekerja, bisa diedit manual sebelum di-finalisasi
- Setelah difinalisasi → status kasbon terkait otomatis jadi "lunas" (atau "dicicil" kalau potongan sebagian)
- Cetak/export slip gaji per pekerja (PDF)

**Tab 7 — Laporan**

- Export laporan proyek ke Excel (format sama seperti Excel RAB yang sudah ada — Tracking Jasa & Detail Bahan)
- Export laporan gaji per periode ke PDF/Excel
- Filter laporan berdasarkan rentang tanggal

---

## 6. FITUR TAMBAHAN YANG BERGUNA (nice to have, kerjakan belakangan)

- Upload foto progress di tiap pekerjaan (bukti visual ke klien)
- Notifikasi kalau dana terpakai suatu kategori sudah mendekati/melebihi anggaran
- Halaman khusus untuk klien (read-only, opsional) — pemilik rumah bisa pantau progress rumahnya tanpa perlu akses penuh
- Multi-currency/format Rupiah otomatis di semua input angka
- Dark mode

---

## 7. URUTAN PENGERJAAN YANG DISARANKAN (kalau dikerjakan bertahap)

1. **Fase 1 — Fondasi:** Auth + role (Owner/Mandor), CRUD Project, struktur database lengkap
2. **Fase 2 — RAB Core:** CRUD kategori/pekerjaan/bahan manual + import dari Excel, tampilan Tab Tracking Jasa & Detail Bahan (statis dulu, belum grafik)
3. **Fase 3 — Dashboard & Grafik:** Overview proyek dengan Chart.js, dashboard utama multi-proyek
4. **Fase 4 — Tenaga Kerja:** Master pekerja, absensi harian, kasbon
5. **Fase 5 — Payroll:** Generate otomatis + slip gaji PDF
6. **Fase 6 — Laporan & Export:** Export Excel/PDF, histori progress_logs, upload foto

---

## 8. CATATAN PENTING UNTUK AI CODING TOOL

- Ikuti struktur data yang sudah ada di file Excel "RAB_rumah_bapak_Diki_Ciledug.xlsx" sebagai referensi format import (kategori → floor → pekerjaan → bahan)
- Semua input uang pakai format Rupiah (Rp #.##0) dan disimpan sebagai decimal/integer di database (bukan string)
- Gunakan soft delete untuk `projects`, `work_items`, `materials` (supaya data gak hilang permanen kalau kehapus gak sengaja)
- Prioritaskan mobile-friendly UI untuk Tab Absensi, Tracking Jasa, dan Detail Bahan — karena ini yang paling sering dipakai mandor langsung dari HP di lapangan
