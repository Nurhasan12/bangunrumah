<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Services\RabExcelExporter;
use Illuminate\Http\Request;

class ProjectExportController extends Controller
{
    public function exportExcel(Project $project, RabExcelExporter $exporter)
    {
        $filePath = $exporter->export($project);
        $filename = 'RAB_' . str_replace(' ', '_', $project->name) . '_' . date('Y-m-d') . '.xlsx';

        return response()->download($filePath, $filename)->deleteFileAfterSend(true);
    }

    public function slipGaji(Project $project, Payroll $payroll, PayrollDetail $detail)
    {
        $detail->load(['worker', 'payroll.project']);

        return view('pages.admin.payroll.slip', compact('project', 'payroll', 'detail'));
    }
}
