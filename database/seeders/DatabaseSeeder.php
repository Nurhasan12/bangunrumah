<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use App\Models\Material;
use App\Models\Worker;
use App\Models\ProjectWorker;
use App\Models\Kasbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Admin User ───────────────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Admin BangunRumah',
            'email'    => 'admin@bangunrumah.biz.id',
            'password' => Hash::make('adminbangunrumah1'),
            'role'     => 'admin',
            'phone'    => '085882835513',
            'email_verified_at' => now(),
        ]);

        // ─── Mandor User ──────────────────────────────────────────────────────
        $mandor = User::create([
            'name'     => 'Pak Parno',
            'email'    => 'mandor@bangunrumah.biz.id',
            'password' => Hash::make('mandorparno1'),
            'role'     => 'mandor',
            'phone'    => '0882006483337',
            'email_verified_at' => now(),
        ]);

        //     // ─── Workers ──────────────────────────────────────────────────────────
        //     $workers = collect([
        //         ['name' => 'Budi Santoso',    'jabatan' => 'kepala_tukang', 'daily_rate' => 200000, 'phone' => '081311112222'],
        //         ['name' => 'Slamet Riyadi',   'jabatan' => 'tukang',        'daily_rate' => 150000, 'phone' => '081333334444'],
        //         ['name' => 'Heri Gunawan',    'jabatan' => 'tukang',        'daily_rate' => 150000, 'phone' => null],
        //         ['name' => 'Wahyu Prasetyo',  'jabatan' => 'laden',         'daily_rate' => 100000, 'phone' => '081355556666'],
        //         ['name' => 'Andi Saputra',    'jabatan' => 'laden',         'daily_rate' => 100000, 'phone' => null],
        //     ])->map(fn($w) => Worker::create(array_merge($w, ['is_active' => true])));

        //     // ─── Project 1: Rumah Pak Diki ────────────────────────────────────────
        //     $project1 = Project::create([
        //         'name'                  => 'Rumah Pak Diki - Ciledug',
        //         'client_name'           => 'Bapak Diki Firmansyah',
        //         'location'              => 'Jl. Pahlawan No. 45, Ciledug, Tangerang',
        //         'start_date'            => '2026-03-01',
        //         'target_end_date'       => '2026-09-30',
        //         'status'                => 'berjalan',
        //         'total_budget_estimate' => 650_000_000,
        //         'description'           => 'Pembangunan rumah 2 lantai type 120/200, desain minimalis modern.',
        //         'created_by'            => $admin->id,
        //     ]);

        //     // Assign mandor ke proyek
        //     $project1->mandors()->attach($mandor->id);

        //     // Assign workers
        //     foreach ($workers as $worker) {
        //         ProjectWorker::create([
        //             'project_id'    => $project1->id,
        //             'worker_id'     => $worker->id,
        //             'assigned_date' => '2026-03-01',
        //             'is_active'     => true,
        //         ]);
        //     }

        //     // ─── Categories + Work Items + Materials for Project 1 ───────────────
        //     $this->seedProjectRAB($project1, $admin);

        //     // ─── Kasbon for Project 1 ─────────────────────────────────────────────
        //     Kasbon::create([
        //         'worker_id'  => $workers[0]->id,
        //         'project_id' => $project1->id,
        //         'date'       => '2026-06-15',
        //         'amount'     => 500_000,
        //         'reason'     => 'Kebutuhan keluarga mendesak',
        //         'status'     => 'belum_lunas',
        //     ]);
        //     Kasbon::create([
        //         'worker_id'  => $workers[1]->id,
        //         'project_id' => $project1->id,
        //         'date'       => '2026-06-20',
        //         'amount'     => 300_000,
        //         'reason'     => 'Biaya pengobatan',
        //         'status'     => 'lunas',
        //     ]);

        //     // ─── Project 2: Ruko Pak Hendra ───────────────────────────────────────
        //     $project2 = Project::create([
        //         'name'                  => 'Renovasi Dapur Bu Sari',
        //         'client_name'           => 'Ibu Sari Dewi',
        //         'location'              => 'Perumahan Bintaro Sektor 9, Tangerang Selatan',
        //         'start_date'            => '2026-06-01',
        //         'target_end_date'       => '2026-08-31',
        //         'status'                => 'berjalan',
        //         'total_budget_estimate' => 85_000_000,
        //         'description'           => 'Renovasi total dapur dan kamar mandi lantai 1.',
        //         'created_by'            => $admin->id,
        //     ]);

        //     $this->seedProject2RAB($project2, $admin);

        //     // ─── Project 3: Selesai ───────────────────────────────────────────────
        //     $project3 = Project::create([
        //         'name'                  => 'Pagar & Carport Pak Ridwan',
        //         'client_name'           => 'Bapak Ridwan Kamil Jr.',
        //         'location'              => 'Jl. Merdeka No. 7, Serpong, Tangerang',
        //         'start_date'            => '2026-01-15',
        //         'target_end_date'       => '2026-03-15',
        //         'status'                => 'selesai',
        //         'total_budget_estimate' => 45_000_000,
        //         'description'           => 'Pembangunan pagar besi hollow dan carport atap polycarbonate.',
        //         'created_by'            => $admin->id,
        //     ]);
        // }

        // private function seedProjectRAB(Project $project, User $admin): void
        // {
        //     // ── LANTAI 1 ─────────────────────────────────────────────────────────

        //     // 1. STRUKTUR
        //     $struktur = WorkCategory::create([
        //         'project_id' => $project->id,
        //         'kode'       => 'I',
        //         'name'       => 'Pekerjaan Struktur',
        //         'floor'      => 'lantai_1',
        //         'sort_order' => 1,
        //     ]);

        //     WorkItem::create(['category_id' => $struktur->id, 'name' => 'Pondasi Batu Kali', 'budget_jasa' => 18_000_000, 'status' => 'selesai', 'progress_percent' => 100, 'jasa_terpakai' => 18_000_000, 'sort_order' => 1]);
        //     WorkItem::create(['category_id' => $struktur->id, 'name' => 'Sloof 15x20cm', 'budget_jasa' => 8_500_000, 'status' => 'selesai', 'progress_percent' => 100, 'jasa_terpakai' => 8_500_000, 'sort_order' => 2]);
        //     WorkItem::create(['category_id' => $struktur->id, 'name' => 'Kolom 15x15cm', 'budget_jasa' => 12_000_000, 'status' => 'selesai', 'progress_percent' => 100, 'jasa_terpakai' => 12_000_000, 'sort_order' => 3]);
        //     WorkItem::create(['category_id' => $struktur->id, 'name' => 'Balok Ring 15x25cm', 'budget_jasa' => 9_000_000, 'status' => 'proses', 'progress_percent' => 60, 'detail_tahapan' => 'Pengecoran balok lantai 2 sedang berjalan', 'jasa_terpakai' => 5_400_000, 'sort_order' => 4]);
        //     WorkItem::create(['category_id' => $struktur->id, 'name' => 'Plat Lantai 2 (cor)', 'budget_jasa' => 22_000_000, 'status' => 'proses', 'progress_percent' => 40, 'detail_tahapan' => 'Pemasangan bekisting', 'jasa_terpakai' => 8_800_000, 'sort_order' => 5]);

        //     Material::create(['category_id' => $struktur->id, 'name' => 'Batu Kali', 'unit' => 'm3', 'volume' => 25, 'unit_price' => 320_000, 'status_pembelian' => 'lengkap', 'bahan_terpakai' => 25, 'sort_order' => 1]);
        //     Material::create(['category_id' => $struktur->id, 'name' => 'Semen PCC 50kg', 'unit' => 'sak', 'volume' => 120, 'unit_price' => 58_000, 'status_pembelian' => 'sebagian', 'bahan_terpakai' => 80, 'sort_order' => 2]);
        //     Material::create(['category_id' => $struktur->id, 'name' => 'Besi Beton ⌀12', 'unit' => 'batang', 'volume' => 200, 'unit_price' => 85_000, 'status_pembelian' => 'sebagian', 'bahan_terpakai' => 150, 'sort_order' => 3]);
        //     Material::create(['category_id' => $struktur->id, 'name' => 'Pasir Pasang', 'unit' => 'm3', 'volume' => 15, 'unit_price' => 180_000, 'status_pembelian' => 'lengkap', 'bahan_terpakai' => 15, 'sort_order' => 4]);

        //     // 2. DINDING
        //     $dinding = WorkCategory::create([
        //         'project_id' => $project->id,
        //         'kode'       => 'II',
        //         'name'       => 'Pekerjaan Dinding',
        //         'floor'      => 'lantai_1',
        //         'sort_order' => 2,
        //     ]);

        //     WorkItem::create(['category_id' => $dinding->id, 'name' => 'Pasangan Bata Merah', 'budget_jasa' => 15_000_000, 'status' => 'proses', 'progress_percent' => 75, 'detail_tahapan' => '3/4 bagian selesai', 'jasa_terpakai' => 11_250_000, 'sort_order' => 1]);
        //     WorkItem::create(['category_id' => $dinding->id, 'name' => 'Plesteran Dinding', 'budget_jasa' => 8_000_000, 'status' => 'proses', 'progress_percent' => 30, 'jasa_terpakai' => 2_400_000, 'sort_order' => 2]);
        //     WorkItem::create(['category_id' => $dinding->id, 'name' => 'Acian Dinding', 'budget_jasa' => 6_500_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 3]);
        //     WorkItem::create(['category_id' => $dinding->id, 'name' => 'Cat Tembok Dalam', 'budget_jasa' => 5_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 4]);

        //     Material::create(['category_id' => $dinding->id, 'name' => 'Bata Merah', 'unit' => 'pcs', 'volume' => 8000, 'unit_price' => 800, 'status_pembelian' => 'sebagian', 'bahan_terpakai' => 6000, 'sort_order' => 1]);
        //     Material::create(['category_id' => $dinding->id, 'name' => 'Semen Acian', 'unit' => 'sak', 'volume' => 40, 'unit_price' => 58_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 2]);
        //     Material::create(['category_id' => $dinding->id, 'name' => 'Cat Dulux 25kg', 'unit' => 'kaleng', 'volume' => 6, 'unit_price' => 750_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 3]);

        //     // ── LANTAI 2 ─────────────────────────────────────────────────────────

        //     $lt2Struktur = WorkCategory::create([
        //         'project_id' => $project->id,
        //         'kode'       => 'III',
        //         'name'       => 'Pekerjaan Struktur',
        //         'floor'      => 'lantai_2',
        //         'sort_order' => 1,
        //     ]);

        //     WorkItem::create(['category_id' => $lt2Struktur->id, 'name' => 'Kolom Lantai 2', 'budget_jasa' => 10_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 1]);
        //     WorkItem::create(['category_id' => $lt2Struktur->id, 'name' => 'Dinding Lantai 2', 'budget_jasa' => 14_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 2]);
        //     WorkItem::create(['category_id' => $lt2Struktur->id, 'name' => 'Atap Rangka Baja Ringan', 'budget_jasa' => 18_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 3]);

        //     Material::create(['category_id' => $lt2Struktur->id, 'name' => 'Baja Ringan 0.75mm', 'unit' => 'batang', 'volume' => 100, 'unit_price' => 95_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 1]);
        //     Material::create(['category_id' => $lt2Struktur->id, 'name' => 'Genteng Metal', 'unit' => 'm2', 'volume' => 60, 'unit_price' => 120_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 2]);

        //     // ── UMUM ─────────────────────────────────────────────────────────────

        //     $umum = WorkCategory::create([
        //         'project_id' => $project->id,
        //         'kode'       => 'IV',
        //         'name'       => 'Pekerjaan Finishing & Umum',
        //         'floor'      => 'umum',
        //         'sort_order' => 1,
        //     ]);

        //     WorkItem::create(['category_id' => $umum->id, 'name' => 'Pasang Keramik Lantai 60x60', 'budget_jasa' => 10_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 1]);
        //     WorkItem::create(['category_id' => $umum->id, 'name' => 'Instalasi Listrik', 'budget_jasa' => 12_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 2]);
        //     WorkItem::create(['category_id' => $umum->id, 'name' => 'Instalasi Air Bersih & Kotor', 'budget_jasa' => 8_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 3]);
        //     WorkItem::create(['category_id' => $umum->id, 'name' => 'Sanitasi & Toilet', 'budget_jasa' => 7_500_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 4]);

        //     Material::create(['category_id' => $umum->id, 'name' => 'Keramik Lantai 60x60 Roman', 'unit' => 'dus', 'volume' => 50, 'unit_price' => 185_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 1]);
        //     Material::create(['category_id' => $umum->id, 'name' => 'Kabel NYM 3x2.5mm', 'unit' => 'm', 'volume' => 200, 'unit_price' => 8_500, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 2]);
        //     Material::create(['category_id' => $umum->id, 'name' => 'Pipa PVC 3/4 inch', 'unit' => 'btg', 'volume' => 30, 'unit_price' => 45_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 3]);
        // }

        // private function seedProject2RAB(Project $project, User $admin): void
        // {
        //     $dapur = WorkCategory::create([
        //         'project_id' => $project->id,
        //         'kode'       => 'I',
        //         'name'       => 'Renovasi Dapur',
        //         'floor'      => 'lantai_1',
        //         'sort_order' => 1,
        //     ]);

        //     WorkItem::create(['category_id' => $dapur->id, 'name' => 'Bongkar & Buang Material Lama', 'budget_jasa' => 3_000_000, 'status' => 'selesai', 'progress_percent' => 100, 'jasa_terpakai' => 3_000_000, 'sort_order' => 1]);
        //     WorkItem::create(['category_id' => $dapur->id, 'name' => 'Pasang Keramik Dinding', 'budget_jasa' => 5_500_000, 'status' => 'proses', 'progress_percent' => 50, 'detail_tahapan' => 'Pemasangan keramik dinding 50%', 'jasa_terpakai' => 2_750_000, 'sort_order' => 2]);
        //     WorkItem::create(['category_id' => $dapur->id, 'name' => 'Pasang Kitchen Set', 'budget_jasa' => 8_000_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 3]);

        //     Material::create(['category_id' => $dapur->id, 'name' => 'Keramik Dinding Dapur 25x40', 'unit' => 'dus', 'volume' => 20, 'unit_price' => 145_000, 'status_pembelian' => 'sebagian', 'bahan_terpakai' => 10, 'sort_order' => 1]);
        //     Material::create(['category_id' => $dapur->id, 'name' => 'Kitchen Set Custom', 'unit' => 'set', 'volume' => 1, 'unit_price' => 15_000_000, 'status_pembelian' => 'belum_beli', 'bahan_terpakai' => 0, 'sort_order' => 2]);

        //     $kamar = WorkCategory::create([
        //         'project_id' => $project->id,
        //         'kode'       => 'II',
        //         'name'       => 'Renovasi Kamar Mandi',
        //         'floor'      => 'lantai_1',
        //         'sort_order' => 2,
        //     ]);

        //     WorkItem::create(['category_id' => $kamar->id, 'name' => 'Bongkar & Waterproofing', 'budget_jasa' => 4_000_000, 'status' => 'selesai', 'progress_percent' => 100, 'jasa_terpakai' => 4_000_000, 'sort_order' => 1]);
        //     WorkItem::create(['category_id' => $kamar->id, 'name' => 'Pasang Keramik KM', 'budget_jasa' => 6_000_000, 'status' => 'proses', 'progress_percent' => 70, 'jasa_terpakai' => 4_200_000, 'sort_order' => 2]);
        //     WorkItem::create(['category_id' => $kamar->id, 'name' => 'Pasang Sanitasi & Aksesori', 'budget_jasa' => 3_500_000, 'status' => 'belum_mulai', 'progress_percent' => 0, 'jasa_terpakai' => 0, 'sort_order' => 3]);
        // }
    }
}
