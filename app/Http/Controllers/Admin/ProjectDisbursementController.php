<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectDisbursement;
use Illuminate\Http\Request;

class ProjectDisbursementController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'disbursement_date' => ['required', 'date'],
            'amount'            => ['required', 'numeric', 'min:1'],
            'target_type'       => ['required', 'in:umum,jasa,bahan'],
            'work_category_id'  => ['nullable', 'exists:work_categories,id'],
            'notes'             => ['nullable', 'string', 'max:1000'],
        ]);

        $project->disbursements()->create([
            ...$validated,
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.projects.show', [$project, 'tab' => 'pencairan'])
            ->with('success', 'Catatan pencairan dana termin berhasil disimpan.');
    }

    public function update(Request $request, Project $project, ProjectDisbursement $disbursement)
    {
        abort_if($disbursement->project_id !== $project->id, 404);

        $validated = $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'disbursement_date' => ['required', 'date'],
            'amount'            => ['required', 'numeric', 'min:1'],
            'target_type'       => ['required', 'in:umum,jasa,bahan'],
            'work_category_id'  => ['nullable', 'exists:work_categories,id'],
            'notes'             => ['nullable', 'string', 'max:1000'],
        ]);

        $disbursement->update($validated);

        return redirect()
            ->route('admin.projects.show', [$project, 'tab' => 'pencairan'])
            ->with('success', 'Catatan pencairan dana termin berhasil diperbarui.');
    }

    public function destroy(Project $project, ProjectDisbursement $disbursement)
    {
        abort_if($disbursement->project_id !== $project->id, 404);

        $disbursement->delete();

        return redirect()
            ->route('admin.projects.show', [$project, 'tab' => 'pencairan'])
            ->with('success', 'Catatan pencairan dana termin berhasil dihapus.');
    }
}
