{{-- ══════════════════════ MODALS & SCRIPTS: OVERVIEW ══════════════════════ --}}

{{-- Global Modal: Import Excel RAB --}}
<div x-data="{ open: false }" x-show="open"
    @open-modal.window="if ($event.detail === 'import-excel-modal') open = true" @close-modal.window="open = false"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 modal-backdrop flex items-center justify-center p-4" x-cloak>
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md border border-slate-200" @click.stop>
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                Import Excel RAB (`RAB+TRACK.xlsx`)
            </h3>
            <button @click="open = false" type="button"
                class="text-slate-400 hover:text-slate-700 p-1 rounded-lg hover:bg-slate-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.projects.import-excel', $project) }}" method="POST"
            enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Pilih File Excel (.xlsx / .xls)
                    *</label>
                <input type="file" name="excel_file" accept=".xlsx, .xls" required
                    class="w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 transition-all border border-slate-200 rounded-xl">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                    class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="upload" class="w-4 h-4"></i> Process Import
                </button>
                <button type="button" @click="open = false"
                    class="px-5 py-2.5 text-sm text-slate-500 rounded-xl hover:bg-slate-100 transition-all">Batal</button>
            </div>
        </form>
    </div>
</div>

{{-- Chart.js Scripts --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const chartData = @json($chartData ?? ['labels' => [], 'budgetData' => [], 'terpakaiData' => []]);

        if (document.getElementById('budgetChart') && chartData.labels && chartData.labels.length > 0) {
            new Chart(document.getElementById('budgetChart'), {
                type: 'bar',
                data: {
                    labels: chartData.labels,
                    datasets: [{
                            label: 'Anggaran',
                            data: chartData.budgetData,
                            backgroundColor: 'rgba(99,102,241,0.18)',
                            borderColor: 'rgba(99,102,241,0.8)',
                            borderWidth: 2,
                            borderRadius: 6
                        },
                        {
                            label: 'Terpakai',
                            data: chartData.terpakaiData,
                            backgroundColor: 'rgba(245,158,11,0.18)',
                            borderColor: 'rgba(245,158,11,0.8)',
                            borderWidth: 2,
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ' Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: v => 'Rp ' + (v / 1e6).toFixed(1) + 'M',
                                font: {
                                    size: 10
                                }
                            },
                            grid: {
                                color: 'rgba(0,0,0,0.04)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        if (document.getElementById('progressChart')) {
            const p = {{ $progress }};
            new Chart(document.getElementById('progressChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Selesai', 'Sisa'],
                    datasets: [{
                        data: [p, 100 - p],
                        backgroundColor: ['rgba(99,102,241,0.85)', 'rgba(226,232,240,0.8)'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: {
                                    size: 11
                                }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: ctx => ctx.label + ': ' + ctx.parsed + '%'
                            }
                        }
                    }
                },
                plugins: [{
                    id: 'centerText',
                    beforeDraw(chart) {
                        const {
                            width,
                            height,
                            ctx
                        } = chart;
                        ctx.restore();
                        ctx.font = 'bold 28px Inter, sans-serif';
                        ctx.fillStyle = '#1e293b';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(p + '%', width / 2, height / 2);
                        ctx.save();
                    }
                }]
            });
        }

        setTimeout(() => {
            if (window.lucide) lucide.createIcons();
        }, 100);
    });
</script>
