<?php

namespace App\Services;

use App\Models\Project;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class RabExcelExporter
{
    public function export(Project $project): string
    {
        $project->load([
            'workCategories.workItems',
            'workCategories.materials',
        ]);

        $spreadsheet = new Spreadsheet();

        // ══════════════════════ SHEET 1: Tracking Jasa ══════════════════════
        $sheetJasa = $spreadsheet->getActiveSheet();
        $sheetJasa->setTitle('Tracking Jasa');

        // Header info
        $sheetJasa->setCellValue('A1', 'TRACKING PROGRESS PEKERJAAN (JASA / TENAGA KERJA)');
        $sheetJasa->setCellValue('A2', 'Proyek: ' . $project->name);
        $sheetJasa->setCellValue('A3', 'Klien: ' . $project->client_name . ' | Lokasi: ' . $project->location);
        $sheetJasa->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        // Table headers
        $headersJasa = ['No', 'Kode', 'Nama Pekerjaan', 'Lantai', 'Dana Jasa (Rp)', 'Status', 'Progress (%)', 'Jasa Terpakai (Rp)', 'Sisa Dana (Rp)', 'Catatan'];
        $sheetJasa->fromArray($headersJasa, null, 'A5');
        $sheetJasa->getStyle('A5:J5')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheetJasa->getStyle('A5:J5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('4F46E5');

        $rowNum = 6;
        $no = 1;
        foreach ($project->workCategories as $cat) {
            foreach ($cat->workItems as $item) {
                $sheetJasa->setCellValue('A' . $rowNum, $no++);
                $sheetJasa->setCellValue('B' . $rowNum, $cat->kode ?? '-');
                $sheetJasa->setCellValue('C' . $rowNum, $item->name);
                $sheetJasa->setCellValue('D' . $rowNum, $cat->floorLabel());
                $sheetJasa->setCellValue('E' . $rowNum, $item->budget_jasa);
                $sheetJasa->setCellValue('F' . $rowNum, $item->statusLabel());
                $sheetJasa->setCellValue('G' . $rowNum, $item->progress_percent . '%');
                $sheetJasa->setCellValue('H' . $rowNum, $item->jasa_terpakai);
                $sheetJasa->setCellValue('I' . $rowNum, $item->sisaDana());
                $sheetJasa->setCellValue('J' . $rowNum, $item->catatan ?? '');
                $rowNum++;
            }
        }

        // Subtotal row
        $sheetJasa->setCellValue('A' . $rowNum, 'TOTAL');
        $sheetJasa->setCellValue('E' . $rowNum, $project->totalBudgetJasa());
        $sheetJasa->setCellValue('H' . $rowNum, $project->totalJasaTerpakai());
        $sheetJasa->setCellValue('I' . $rowNum, $project->totalBudgetJasa() - $project->totalJasaTerpakai());
        $sheetJasa->getStyle('A' . $rowNum . ':J' . $rowNum)->getFont()->setBold(true);

        foreach (range('A', 'J') as $col) {
            $sheetJasa->getColumnDimension($col)->setAutoSize(true);
        }

        // ══════════════════════ SHEET 2: Detail Bahan ══════════════════════
        $sheetBahan = $spreadsheet->createSheet();
        $sheetBahan->setTitle('Detail Bahan');

        $sheetBahan->setCellValue('A1', 'DETAIL TRACKING BAHAN / MATERIAL');
        $sheetBahan->setCellValue('A2', 'Proyek: ' . $project->name);
        $sheetBahan->getStyle('A1')->getFont()->setBold(true)->setSize(14);

        $headersBahan = ['No', 'Lantai', 'Kategori', 'Nama Bahan', 'Satuan', 'Volume', 'Harga Satuan (Rp)', 'Total (Rp)', 'Status Pembelian', 'Terpakai', 'Sisa (Rp)'];
        $sheetBahan->fromArray($headersBahan, null, 'A4');
        $sheetBahan->getStyle('A4:K4')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFF'));
        $sheetBahan->getStyle('A4:K4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('D97706');

        $rowNumB = 5;
        $noB = 1;
        foreach ($project->workCategories as $cat) {
            foreach ($cat->materials as $mat) {
                $sheetBahan->setCellValue('A' . $rowNumB, $noB++);
                $sheetBahan->setCellValue('B' . $rowNumB, $cat->floorLabel());
                $sheetBahan->setCellValue('C' . $rowNumB, $cat->name);
                $sheetBahan->setCellValue('D' . $rowNumB, $mat->name);
                $sheetBahan->setCellValue('E' . $rowNumB, $mat->unit);
                $sheetBahan->setCellValue('F' . $rowNumB, $mat->volume);
                $sheetBahan->setCellValue('G' . $rowNumB, $mat->unit_price);
                $sheetBahan->setCellValue('H' . $rowNumB, $mat->totalAnggaran());
                $sheetBahan->setCellValue('I' . $rowNumB, $mat->statusLabel());
                $sheetBahan->setCellValue('J' . $rowNumB, $mat->bahan_terpakai . ' ' . $mat->unit);
                $sheetBahan->setCellValue('K' . $rowNumB, $mat->sisaDana());
                $rowNumB++;
            }
        }

        foreach (range('A', 'K') as $col) {
            $sheetBahan->getColumnDimension($col)->setAutoSize(true);
        }

        // Save file to temporary path
        $tempPath = storage_path('app/temp_export_' . $project->id . '.xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempPath);

        return $tempPath;
    }
}
