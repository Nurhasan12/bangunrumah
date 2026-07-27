{{-- ══════════════════════ TAB CATATAN PEMBELIAN BAHAN ══════════════════════ --}}
<div x-show="tab==='pembelian'" class="space-y-5">
    @php
        $purchases = $project->materialPurchases()->with('allocations.material')->latest('purchase_date')->get();
        $totalPembelian = $purchases->sum('total_price');
    @endphp

    {{-- Header Stats & Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-emerald-600"></i>
                Catatan Pembelian Bahan / Material
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Riwayat transaksi pembelian bahan beserta pemotongan anggaran RAB material proyek.
            </p>
        </div>
        <div class="flex items-center gap-3">
            <div class="text-right">
                <div class="text-[10px] uppercase font-bold text-slate-400">Total Pengeluaran Bahan</div>
                <div class="text-sm font-black text-emerald-700">Rp {{ number_format($totalPembelian) }}</div>
            </div>
            <button @click="$dispatch('open-modal','add-purchase-modal')"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Pembelian
            </button>
        </div>
    </div>

    @if ($purchases->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-14 text-center">
            <i data-lucide="shopping-bag" class="w-10 h-10 text-slate-300 mx-auto mb-3"></i>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum ada catatan pembelian bahan</p>
            <p class="text-xs text-slate-400 mb-4">Klik tombol di bawah untuk mencatat transaksi pembelian bahan material baru</p>
            <button @click="$dispatch('open-modal','add-purchase-modal')"
                class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition-all shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Catat Pembelian Pertama
            </button>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-xs">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50 text-slate-400 font-semibold uppercase">
                        <th class="text-left px-5 py-3">Tanggal Beli</th>
                        <th class="text-left px-3 py-3">Bahan yang Dibeli</th>
                        <th class="text-right px-3 py-3">Harga Satuan</th>
                        <th class="text-center px-3 py-3">Jumlah</th>
                        <th class="text-right px-3 py-3">Total Harga</th>
                        <th class="text-left px-3 py-3">Keperluan / Catatan</th>
                        <th class="text-left px-3 py-3">Pemotongan Anggaran</th>
                        <th class="text-center px-5 py-3 w-20">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($purchases as $p)
                        <tr class="table-row-hover">
                            <td class="px-5 py-3.5 font-medium text-slate-600 whitespace-nowrap">
                                {{ $p->purchase_date ? $p->purchase_date->format('d M Y') : '-' }}
                            </td>
                            <td class="px-3 py-3.5 font-bold text-slate-800">
                                {{ $p->item_name }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-medium text-slate-600 whitespace-nowrap">
                                Rp {{ number_format($p->unit_price) }}
                            </td>
                            <td class="px-3 py-3.5 text-center font-bold text-slate-700 whitespace-nowrap">
                                {{ number_format($p->quantity, 2) }}
                            </td>
                            <td class="px-3 py-3.5 text-right font-extrabold text-emerald-700 whitespace-nowrap">
                                Rp {{ number_format($p->total_price) }}
                            </td>
                            <td class="px-3 py-3.5 text-slate-500 italic max-w-xs truncate">
                                {{ $p->purpose ?? '-' }}
                            </td>
                            <td class="px-3 py-3.5">
                                <div class="space-y-1">
                                    @if ($p->allocation_mode === 'manual')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-primary-100 text-primary-800 border border-primary-200">
                                            🎯 Manual
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            ⚡ Otomatis
                                        </span>
                                    @endif

                                    @if ($p->allocations->isNotEmpty())
                                        <div class="text-[10px] text-slate-500 bg-slate-50 p-1.5 rounded-lg border border-slate-200 max-w-[200px]">
                                            @foreach ($p->allocations as $alloc)
                                                <div class="truncate">
                                                    • {{ $alloc->material ? $alloc->material->name : 'Bahan' }}:
                                                    <strong class="text-slate-700">Rp {{ number_format($alloc->amount) }}</strong>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1">
                                    @php
                                        $allocMap = [];
                                        foreach ($p->allocations as $al) {
                                            $allocMap[$al->material_id] = $al->amount;
                                        }
                                    @endphp
                                    <button type="button" x-data
                                        @click="$dispatch('edit-purchase', {
                                            id: {{ $p->id }},
                                            item_name: '{{ addslashes($p->item_name) }}',
                                            purchase_date: '{{ $p->purchase_date ? $p->purchase_date->toDateString() : '' }}',
                                            unit_price: {{ $p->unit_price }},
                                            quantity: {{ $p->quantity }},
                                            total_price: {{ $p->total_price }},
                                            purpose: '{{ addslashes($p->purpose ?? '') }}',
                                            allocation_mode: '{{ $p->allocation_mode }}',
                                            allocations: {{ json_encode($allocMap) }}
                                        }); $dispatch('open-modal', 'edit-purchase-modal')"
                                        class="text-slate-400 hover:text-emerald-600 p-1.5 rounded-lg hover:bg-emerald-50 transition-all"
                                        title="Edit Pembelian">
                                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                    </button>

                                    <form action="{{ route('admin.projects.purchases.destroy', [$project, $p]) }}"
                                        method="POST" onsubmit="return confirm('Hapus catatan pembelian {{ addslashes($p->item_name) }}? Pemotongan anggaran akan dikembalikan.')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="text-slate-400 hover:text-red-600 p-1.5 rounded-lg hover:bg-red-50 transition-all"
                                            title="Hapus Pembelian">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
