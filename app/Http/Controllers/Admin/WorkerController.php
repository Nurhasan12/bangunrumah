<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Worker;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function index()
    {
        $workers = Worker::orderBy('name')->get();

        return view('pages.admin.workers.index', compact('workers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'jabatan'    => 'required|in:tukang,kepala_tukang,laden,lainnya',
            'daily_rate' => 'required|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        Worker::create($validated);

        return back()->with('success', 'Pekerja berhasil ditambahkan!');
    }

    public function update(Request $request, Worker $worker)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'phone'      => 'nullable|string|max:20',
            'jabatan'    => 'required|in:tukang,kepala_tukang,laden,lainnya',
            'daily_rate' => 'required|integer|min:0',
            'is_active'  => 'boolean',
        ]);

        $worker->update($validated);

        return back()->with('success', 'Data pekerja berhasil diperbarui!');
    }

    public function destroy(Worker $worker)
    {
        $worker->delete();

        return back()->with('success', 'Pekerja berhasil dihapus.');
    }
}
