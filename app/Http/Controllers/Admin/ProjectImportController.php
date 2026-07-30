<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\WorkCategory;
use App\Models\WorkItem;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ProjectImportController extends Controller
{
    public function import(Request $request, Project $project)
    {
        $request->validate([
            'excel_file' => 'required_without:file|file|mimes:xlsx,xls,csv|max:20480',
            'file'       => 'required_without:excel_file|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        $file = $request->file('excel_file') ?? $request->file('file');
        if (!$file) {
            return back()->with('error', 'File Excel tidak ditemukan.');
        }

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());

            $createdCategories = 0;
            $createdWorkItems = 0;
            $createdMaterials = 0;

            DB::transaction(function () use ($spreadsheet, $project, &$createdCategories, &$createdWorkItems, &$createdMaterials) {

                $categoryMap = [];

                $parseMoney = function ($val) {
                    if (is_null($val)) return 0;
                    $clean = str_replace(['Rp', ' ', '.', ','], ['', '', '', ''], (string) $val);
                    return (int) $clean;
                };

                $parsePercent = function ($val) {
                    if (is_null($val)) return 0;
                    $clean = str_replace(['%', ' '], ['', ''], (string) $val);
                    return (int) round((float) $clean);
                };

                $mapStatus = function ($val) {
                    $val = strtolower(trim((string) $val));
                    if (str_contains($val, 'selesai')) return 'selesai';
                    if (str_contains($val, 'proses')) return 'proses';
                    return 'belum_mulai';
                };

                $mapFloor = function ($name) {
                    $n = strtolower($name);
                    if (str_contains($n, 'lantai 1') || str_contains($n, 'lt 1') || str_contains($n, 'lt. 1')) return 'lantai_1';
                    if (str_contains($n, 'lantai 2') || str_contains($n, 'lt 2') || str_contains($n, 'lt. 2')) return 'lantai_2';
                    if (str_contains($n, 'lantai 3') || str_contains($n, 'lt 3') || str_contains($n, 'lt. 3')) return 'lantai_3';
                    if (str_contains($n, 'halaman')) return 'halaman';
                    if (str_contains($n, 'garasi')) return 'garasi';
                    if (str_contains($n, 'finishing')) return 'finishing';
                    return 'umum';
                };

                $getOrCreateCategory = function ($name, $floor = 'umum', $kode = null) use ($project, &$categoryMap, &$createdCategories) {
                    $name = trim($name);
                    if (empty($name)) {
                        $name = 'Kategori Umum';
                    }
                    $floor = strtolower(trim($floor));
                    $key = strtolower($name) . '|' . $floor;

                    if (isset($categoryMap[$key])) {
                        return $categoryMap[$key];
                    }

                    $cat = WorkCategory::firstOrCreate(
                        [
                            'project_id' => $project->id,
                            'name'       => $name,
                            'floor'      => $floor,
                        ],
                        [
                            'kode'       => $kode,
                            'sort_order' => count($categoryMap) + 1,
                        ]
                    );

                    if ($cat->wasRecentlyCreated) {
                        $createdCategories++;
                    }

                    $categoryMap[$key] = $cat;
                    return $cat;
                };

                // -------------------------------------------------------------
                // 1. READ TRACKING JASA FOR STATUS & PROGRESS MAPPING
                // -------------------------------------------------------------
                $trackingStatusMap = [];
                $sheetTracking = $spreadsheet->getSheetByName('Tracking Jasa')
                    ?? $spreadsheet->getSheetByName('REKAPITULASI DANA')
                    ?? $spreadsheet->getSheetByName('REKAP');

                if ($sheetTracking) {
                    $rows = $sheetTracking->toArray(null, true, true, true);
                    $headerFound = false;
                    foreach ($rows as $rIdx => $row) {
                        $a = trim((string) ($row['A'] ?? ''));
                        $b = trim((string) ($row['B'] ?? ''));
                        $c = trim((string) ($row['C'] ?? ''));
                        $d = trim((string) ($row['D'] ?? ''));
                        $e = trim((string) ($row['E'] ?? ''));
                        $g = trim((string) ($row['G'] ?? ''));
                        $h = trim((string) ($row['H'] ?? ''));

                        if (strtolower($a) === 'no' || str_contains(strtolower($c), 'pekerjaan')) {
                            $headerFound = true;
                            continue;
                        }

                        if ($headerFound && !empty($c) && is_numeric($a)) {
                            $trackingStatusMap[strtolower($c)] = [
                                'kode'             => $b,
                                'budget_jasa'      => $parseMoney($d),
                                'status'           => $mapStatus($e),
                                'progress_percent' => $parsePercent($g),
                                'jasa_terpakai'    => $parseMoney($h),
                            ];
                        }
                    }
                }

                // -------------------------------------------------------------
                // 2. PARSE RAB SHEET FOR CLEAN HIGH-LEVEL WORK ITEMS
                // -------------------------------------------------------------
                $sheetRAB = $spreadsheet->getSheetByName('RAB');
                if ($sheetRAB) {
                    $rows = $sheetRAB->toArray(null, true, true, true);

                    $currentMajorKode = '';
                    $currentMajorName = '';
                    $currentCategoryName = '';
                    $currentSectionName = '';
                    $currentFloor = 'umum';
                    $lastWorkItem = null;

                    foreach ($rows as $rIdx => $row) {
                        $a = trim((string) ($row['A'] ?? ''));
                        $b = trim((string) ($row['B'] ?? ''));
                        $c = trim((string) ($row['C'] ?? ''));
                        $h = trim((string) ($row['H'] ?? ''));
                        $i = trim((string) ($row['I'] ?? ''));
                        $l = trim((string) ($row['L'] ?? ''));
                        $m = trim((string) ($row['M'] ?? ''));

                        if ($rIdx < 6 || strtolower($a) === 'no.') continue;

                        // Major Group Header (e.g. A="C", B="Pekerjaan Struktur")
                        if (!empty($a) && ctype_alpha($a) && strlen($a) <= 2 && !empty($b)) {
                            $currentMajorKode = $a;
                            $currentMajorName = $b;
                            $currentCategoryName = $b;
                            $currentSectionName = '';
                            $currentFloor = $mapFloor($b);
                            $lastWorkItem = null;
                            continue;
                        }

                        // Category or Section Header (e.g. B="Struktur Lantai 1" or B="Pekerjaan Fondasi")
                        if (empty($a) && !empty($b) && !is_numeric($b) && strtolower($b) !== 'jumlah sub' && !str_contains(strtolower($b), 'total')) {
                            if (str_contains(strtolower($b), 'lantai') || str_contains(strtolower($b), 'struktur') || str_contains(strtolower($b), 'dinding') || str_contains(strtolower($b), 'plafond') || str_contains(strtolower($b), 'finishing') || str_contains(strtolower($b), 'atap')) {
                                $currentCategoryName = $b;
                                $currentFloor = $mapFloor($b);
                                $currentSectionName = '';
                            } else {
                                $currentSectionName = $b;
                            }
                            $lastWorkItem = null;
                            continue;
                        }

                        // Row with Item No (e.g. B="1", C="Fondasi 80 x 80 x 60 cm")
                        if (!empty($b) && is_numeric($b) && !empty($c)) {
                            $catName = !empty($currentCategoryName) ? $currentCategoryName : 'Pekerjaan Umum';
                            $cat = $getOrCreateCategory($catName, $currentFloor, $currentMajorKode ?: null);

                            // High-level item name: use $currentSectionName (e.g. Pekerjaan Fondasi, Pekerjaan Sloof, Pekerjaan Kolom, Pekerjaan Balok) if set, otherwise $c
                            $itemName = !empty($currentSectionName) ? $currentSectionName : $c;

                            $budgetJasa = $parseMoney($m);
                            $vol = (float) str_replace([' ', ','], ['', '.'], $i);
                            $unit = $h ?: 'ls';

                            $trackInfo = $trackingStatusMap[strtolower($catName)]
                                ?? $trackingStatusMap[strtolower($currentMajorName)]
                                ?? null;

                            $lastWorkItem = WorkItem::where('category_id', $cat->id)->where('name', $itemName)->first();
                            if ($lastWorkItem) {
                                $lastWorkItem->increment('budget_jasa', $budgetJasa);
                            } else {
                                $lastWorkItem = WorkItem::create([
                                    'category_id'      => $cat->id,
                                    'name'             => $itemName,
                                    'budget_jasa'      => $budgetJasa,
                                    'status'           => $trackInfo['status'] ?? 'belum_mulai',
                                    'progress_percent' => $trackInfo['progress_percent'] ?? 0,
                                    'jasa_terpakai'    => 0,
                                ]);
                                $createdWorkItems++;
                            }
                        }

                        // Sub-row under an item (e.g. C="- Beton", M="Rp 925,000")
                        if (empty($a) && empty($b) && !empty($c) && $lastWorkItem) {
                            $subJasa = $parseMoney($m);
                            if ($subJasa > 0) {
                                $lastWorkItem->increment('budget_jasa', $subJasa);
                            }
                        }
                    }
                } else if ($sheetTracking) {
                    // Fallback to sheetTracking if RAB sheet doesn't exist
                    $rows = $sheetTracking->toArray(null, true, true, true);
                    $headerFound = false;

                    foreach ($rows as $rIdx => $row) {
                        $a = trim((string) ($row['A'] ?? ''));
                        $b = trim((string) ($row['B'] ?? ''));
                        $c = trim((string) ($row['C'] ?? ''));
                        $d = trim((string) ($row['D'] ?? ''));
                        $e = trim((string) ($row['E'] ?? ''));
                        $g = trim((string) ($row['G'] ?? ''));
                        $h = trim((string) ($row['H'] ?? ''));
                        $j = trim((string) ($row['J'] ?? ''));

                        if (strtolower($a) === 'no' || str_contains(strtolower($c), 'pekerjaan')) {
                            $headerFound = true;
                            continue;
                        }

                        if ($headerFound && !empty($c) && is_numeric($a)) {
                            $floor = $mapFloor($c);
                            $cat = $getOrCreateCategory($c, $floor, $b ?: null);

                            WorkItem::updateOrCreate(
                                [
                                    'category_id' => $cat->id,
                                    'name'        => $c,
                                ],
                                [
                                    'budget_jasa'      => $parseMoney($d),
                                    'status'           => $mapStatus($e),
                                    'progress_percent' => $parsePercent($g),
                                    'jasa_terpakai'    => $parseMoney($h),
                                    'catatan'          => $j ?: null,
                                ]
                            );

                            $createdWorkItems++;
                        }
                    }
                }

                // -------------------------------------------------------------
                // 3. IMPORT DETAIL BAHAN (MATERIALS)
                // -------------------------------------------------------------
                $sheetBahan = $spreadsheet->getSheetByName('Detail Bahan')
                    ?? $spreadsheet->getSheetByName('Bahan')
                    ?? $spreadsheet->getSheetByName('Material');

                if ($sheetBahan) {
                    $rows = $sheetBahan->toArray(null, true, true, true);
                    $headerFound = false;
                    $currentCatName = 'Pekerjaan Bahan';
                    $currentFloor = 'umum';

                    foreach ($rows as $rIdx => $row) {
                        $a = trim((string) ($row['A'] ?? ''));
                        $b = trim((string) ($row['B'] ?? ''));
                        $c = trim((string) ($row['C'] ?? ''));
                        $d = trim((string) ($row['D'] ?? ''));
                        $e = trim((string) ($row['E'] ?? ''));
                        $f = trim((string) ($row['F'] ?? ''));
                        $g = trim((string) ($row['G'] ?? ''));
                        $h = trim((string) ($row['H'] ?? ''));
                        $j = trim((string) ($row['J'] ?? ''));

                        if (strtolower($a) === 'no' || str_contains(strtolower($b), 'uraian pekerjaan')) {
                            $headerFound = true;
                            continue;
                        }

                        if ($headerFound) {
                            if (empty($a) && !empty($b) && !str_contains(strtolower($b), 'jumlah') && !str_contains(strtolower($b), 'grand total') && !str_contains(strtolower($b), 'keterangan')) {
                                if (str_contains(strtolower($b), 'lantai')) {
                                    $currentFloor = $mapFloor($b);
                                }
                                $currentCatName = ltrim($b, '- ');
                                continue;
                            }

                            if (!empty($a) && is_numeric($a) && !empty($b)) {
                                $matName = ltrim($b, '- ');
                                $cat = $getOrCreateCategory($currentCatName, $currentFloor);

                                // Try to match work_item under this category
                                $workItem = WorkItem::where('category_id', $cat->id)
                                    ->where(function($q) use ($currentCatName) {
                                        $q->where('name', $currentCatName)
                                          ->orWhere('name', 'LIKE', '%' . $currentCatName . '%');
                                    })->first();

                                $vol = (float) str_replace([' ', ','], ['', '.'], $d);
                                $price = $parseMoney($e);
                                $budgetBahan = $parseMoney($f);

                                if ($price <= 0 && $vol > 0 && $budgetBahan > 0) {
                                    $price = (int) round($budgetBahan / $vol);
                                }

                                $statusPembelian = 'belum_beli';
                                $gLower = strtolower($g);
                                if (str_contains($gLower, 'lengkap') || str_contains($gLower, 'lunas')) {
                                    $statusPembelian = 'lengkap';
                                } elseif (str_contains($gLower, 'proses') || str_contains($gLower, 'sebagian')) {
                                    $statusPembelian = 'sebagian';
                                }

                                $bahanTerpakaiVal = $parseMoney($h);

                                Material::updateOrCreate(
                                    [
                                        'category_id' => $cat->id,
                                        'name'        => $matName,
                                    ],
                                    [
                                        'work_item_id'     => $workItem ? $workItem->id : null,
                                        'unit'             => $c ?: 'ls',
                                        'volume'           => $vol,
                                        'unit_price'       => $price,
                                        'status_pembelian' => $statusPembelian,
                                        'bahan_terpakai'   => $bahanTerpakaiVal > 0 ? (float)$bahanTerpakaiVal : 0,
                                        'catatan'          => $j ?: null,
                                    ]
                                );

                                $createdMaterials++;
                            }
                        }
                    }
                }
            });

            return back()->with('success', "Berhasil mengimpor RAB & Tracking Excel! Ditambahkan/Diperbarui: {$createdCategories} Kategori, {$createdWorkItems} Pekerjaan Jasa, dan {$createdMaterials} Bahan Material.");
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal mengimpor file Excel: ' . $e->getMessage());
        }
    }
}
