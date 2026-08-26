<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function index()
    {
        $workers = Worker::with('histories.changedBy')->orderBy('name')->get();

        return view('pages.admin.workers.index', compact('workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'jabatan'      => 'required',
            'salary_type'  => 'required|in:harian,mingguan,bulanan',
            'daily_rate'   => 'nullable|integer|min:0',
            'fixed_salary' => 'nullable|integer|min:0',
            'is_active'    => 'boolean',
        ]);

        // Harian: daily_rate wajib diisi
        if (($validated['salary_type'] ?? 'harian') === 'harian' && empty($validated['daily_rate'])) {
            return back()->withErrors(['daily_rate' => 'Upah/Hari wajib diisi untuk tipe gaji Harian.'])->withInput();
        }

        // Jika harian, hapus fixed_salary (tidak relevan)
        if (($validated['salary_type'] ?? 'harian') === 'harian') {
            $validated['fixed_salary'] = null;
        }

        // Default daily_rate ke 0 jika kosong (mingguan/bulanan)
        $validated['daily_rate'] = $validated['daily_rate'] ?? 0;

        Worker::create($validated);

        return back()->with('success', 'Pekerja berhasil ditambahkan!');
    }

    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'nullable|string|max:20',
            'jabatan'      => 'required',
            'salary_type'  => 'required|in:harian,mingguan,bulanan',
            'daily_rate'   => 'nullable|integer|min:0',
            'fixed_salary' => 'nullable|integer|min:0',
            'is_active'    => 'nullable|boolean',
        ]);

        // Harian: daily_rate wajib diisi
        if (($validated['salary_type'] ?? 'harian') === 'harian' && empty($validated['daily_rate'])) {
            return back()->withErrors(['daily_rate' => 'Upah/Hari wajib diisi untuk tipe gaji Harian.'])->withInput();
        }

        // Jika harian, hapus fixed_salary
        if (($validated['salary_type'] ?? 'harian') === 'harian') {
            $validated['fixed_salary'] = null;
        }

        // Default daily_rate ke 0 jika kosong (mingguan/bulanan)
        $validated['daily_rate'] = $validated['daily_rate'] ?? 0;

        $oldJabatan   = $worker->jabatan;
        $oldDailyRate = (int) $worker->daily_rate;

        $worker->update($validated);

        $newJabatan   = $worker->jabatan;
        $newDailyRate = (int) $worker->daily_rate;

        if ($oldJabatan !== $newJabatan || $oldDailyRate !== $newDailyRate) {
            $notesArr   = [];
            $changeType = 'perubahan_data';

            if ($oldJabatan !== $newJabatan) {
                $oldLab = Worker::jabatanLabelFor($oldJabatan);
                $newLab = Worker::jabatanLabelFor($newJabatan);
                $notesArr[] = "Jabatan: {$oldLab} ➔ {$newLab}";

                if (in_array($oldJabatan, ['kenek', 'laden']) && in_array($newJabatan, ['tukang', 'kepala_tukang'])) {
                    $changeType = 'promosi';
                } elseif ($oldJabatan === 'tukang' && $newJabatan === 'kepala_tukang') {
                    $changeType = 'promosi';
                } elseif ($oldJabatan === 'kepala_tukang' && $newJabatan === 'mandor') {
                    $changeType = 'promosi';
                } elseif ($oldJabatan === 'mandor' && $newJabatan === 'finance') {
                    $changeType = 'promosi';
                }
            }

            if ($oldDailyRate !== $newDailyRate) {
                $oldFmt = 'Rp ' . number_format($oldDailyRate);
                $newFmt = 'Rp ' . number_format($newDailyRate);
                $notesArr[] = "Upah: {$oldFmt} ➔ {$newFmt}";

                if ($newDailyRate > $oldDailyRate && $changeType !== 'promosi') {
                    $changeType = 'kenaikan_gaji';
                }
            }

            \App\Models\WorkerHistory::create([
                'worker_id'      => $worker->id,
                'change_type'    => $changeType,
                'old_jabatan'    => $oldJabatan,
                'new_jabatan'    => $newJabatan,
                'old_daily_rate' => $oldDailyRate,
                'new_daily_rate' => $newDailyRate,
                'effective_date' => today()->toDateString(),
                'notes'          => implode(' | ', $notesArr),
                'changed_by'     => auth()->id(),
            ]);
        }

        return back()->with('success', 'Data pekerja berhasil diperbarui!');
    }

    public function destroy(Worker $worker)
    {
        $workerName = $worker->name;
        $worker->update(['is_active' => false]);
        $worker->projectWorkers()->update(['is_active' => false]);
        $worker->delete(); // Soft delete: records in payroll_details, kasbons, and attendances are 100% preserved

        return back()->with('success', "Pekerja '{$workerName}' berhasil dihapus. Semua riwayat gaji, absensi, dan kasbon tetap tersimpan aman.");
    }
}
