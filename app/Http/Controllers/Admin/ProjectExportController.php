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

        // Kumulatif seluruh periode di proyek ini untuk pekerja ini
        $allWorkerDetails = PayrollDetail::whereHas('payroll', fn($q) => $q->where('project_id', $project->id))
            ->where('worker_id', $detail->worker_id)
            ->get();

        $cumulativeStats = [
            'total_period_count' => $allWorkerDetails->pluck('payroll_id')->unique()->count(),
            'total_days_worked'  => $allWorkerDetails->sum('total_hari_hadir'),
            'total_gross'        => $allWorkerDetails->sum('gross_amount'),
            'total_kasbon'       => $allWorkerDetails->sum('kasbon_deduction'),
            'total_net'          => $allWorkerDetails->sum('net_amount'),
        ];

        return view('pages.admin.payroll.slip', compact('project', 'payroll', 'detail', 'cumulativeStats'));
    }

    public function rekapSlip(Project $project, Payroll $payroll)
    {
        $payroll->load(['details.worker', 'details.allocations.workItem', 'generatedBy']);

        // Total per periode ini (seminggu yang dipilih)
        $periodStats = [
            'total_workers' => $payroll->totalWorkers(),
            'total_gross'   => $payroll->totalGross(),
            'total_kasbon'  => $payroll->totalKasbonDeduction(),
            'total_net'     => $payroll->totalNet(),
        ];

        // Total periode semuanya (seluruh periode penggajian proyek sejauh ini)
        $allPayrolls = $project->payrolls()->with('details')->get();
        $grandTotalStats = [
            'total_period_count' => $allPayrolls->count(),
            'total_workers_sum'  => $allPayrolls->sum(fn($p) => $p->totalWorkers()),
            'total_gross_sum'    => $allPayrolls->sum(fn($p) => $p->totalGross()),
            'total_kasbon_sum'   => $allPayrolls->sum(fn($p) => $p->totalKasbonDeduction()),
            'total_net_sum'      => $allPayrolls->sum(fn($p) => $p->totalNet()),
        ];

        return view('pages.admin.payroll.rekap-slip', compact('project', 'payroll', 'periodStats', 'grandTotalStats'));
    }

    public function rekapSemuaPeriode(Project $project)
    {
        $payrolls = $project->payrolls()->with(['details.worker', 'generatedBy'])->oldest('period_start')->get();

        // Group details by worker to show cumulative summary per worker across all periods
        $allDetails = PayrollDetail::whereHas('payroll', fn($q) => $q->where('project_id', $project->id))
            ->with(['worker', 'payroll'])
            ->get();

        $workerSummaries = $allDetails->groupBy('worker_id')->map(function ($details) {
            $worker = $details->first()->worker;
            return [
                'worker'       => $worker,
                'period_count' => $details->pluck('payroll_id')->unique()->count(),
                'total_days'   => $details->sum('total_hari_hadir'),
                'total_gross'  => $details->sum('gross_amount'),
                'total_kasbon' => $details->sum('kasbon_deduction'),
                'total_net'    => $details->sum('net_amount'),
            ];
        });

        $grandTotalStats = [
            'total_period_count' => $payrolls->count(),
            'total_workers'      => $workerSummaries->count(),
            'total_days_sum'     => $allDetails->sum('total_hari_hadir'),
            'total_gross_sum'    => $allDetails->sum('gross_amount'),
            'total_kasbon_sum'   => $allDetails->sum('kasbon_deduction'),
            'total_net_sum'      => $allDetails->sum('net_amount'),
        ];

        return view('pages.admin.payroll.rekap-semua', compact('project', 'payrolls', 'workerSummaries', 'grandTotalStats'));
    }
}
