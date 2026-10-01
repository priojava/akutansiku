@extends('layouts.app')

@section('title', 'Kartu Stok Persediaan')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('inventory.items') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Master Barang">&larr; Kembali ke Master Barang</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Kartu Stok (Audit Log Mutasi)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Pantau jejak fisik keluar-masuk barang, saldo berjalan, dan referensi transaksi</p>
        </div>
        <div class="flex items-center space-x-2">
            <button onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print text-slate-500"></i>
                <span>Cetak Kartu Stok</span>
            </button>
        </div>
    </div>

    <!-- Filter Card Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('inventory.stock_card') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <!-- Pilih Barang -->
            <div class="lg:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Barang Persediaan <span class="text-rose-500">*</span></label>
                <select name="item_id" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @foreach($items as $itm)
                        <option value="{{ $itm->id }}" {{ $selectedItemId == $itm->id ? 'selected' : '' }}>
                            {{ $itm->code }} - {{ $itm->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Pilih Gudang -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Gudang</label>
                <select name="warehouse_id" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">-- Semua Gudang --</option>
                    @foreach($warehouses as $wh)
                        <option value="{{ $wh->id }}" {{ $selectedWarehouseId == $wh->id ? 'selected' : '' }}>
                            {{ $wh->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Tanggal Mulai -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
            </div>

            <!-- Tanggal Sampai & Submit -->
            <div class="flex items-center space-x-2">
                <div class="flex-1">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" value="{{ $endDate }}" 
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition shadow-xs self-end h-[38px]">
                    <i class="fa-solid fa-filter"></i>
                </button>
            </div>
        </form>
    </div>

    @if($selectedItem)
        <!-- Info Barang Header & Ringkasan -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs lg:col-span-2">
                <div class="text-[10px] uppercase font-bold text-slate-400">Informasi Produk</div>
                <div class="text-base font-extrabold text-slate-900 mt-1">{{ $selectedItem->name }}</div>
                <div class="text-xs text-slate-500 mt-0.5 flex items-center space-x-2">
                    <span class="font-mono font-bold bg-slate-100 px-2 py-0.5 rounded text-slate-700">SKU: {{ $selectedItem->code }}</span>
                    <span>&bull;</span>
                    <span>Satuan: {{ $selectedItem->unit->symbol ?? 'Pcs' }}</span>
                    <span>&bull;</span>
                    <span>HPP: Rp {{ number_format($selectedItem->cost_price, 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-[10px] uppercase font-bold text-slate-400">Saldo Awal Periode</div>
                <div class="text-xl font-black text-slate-800 mt-1">
                    {{ number_format($openingBalance, 0) }} <span class="text-xs font-normal text-slate-500">{{ $selectedItem->unit->symbol ?? 'Pcs' }}</span>
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5">Per {{ date('d M Y', strtotime($startDate)) }}</div>
            </div>

            <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
                <div class="text-[10px] uppercase font-bold text-slate-400">Saldo Akhir Berjalan</div>
                <div class="text-xl font-black text-emerald-600 mt-1">
                    {{ number_format($endingBalance, 0) }} <span class="text-xs font-normal text-emerald-700">{{ $selectedItem->unit->symbol ?? 'Pcs' }}</span>
                </div>
                <div class="text-[11px] text-slate-400 mt-0.5">Total Fisik Sisa</div>
            </div>
        </div>

        <!-- Table Kartu Stok -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                        <tr>
                            <th class="px-5 py-3.5">Waktu Transaksi</th>
                            <th class="px-5 py-3.5">Tipe Mutasi</th>
                            <th class="px-5 py-3.5">No. Referensi / Dokumen</th>
                            <th class="px-5 py-3.5">Gudang</th>
                            <th class="px-5 py-3.5 text-right text-emerald-600">Masuk (+)</th>
                            <th class="px-5 py-3.5 text-right text-rose-600">Keluar (-)</th>
                            <th class="px-5 py-3.5 text-right font-bold text-slate-900">Saldo Akhir</th>
                            <th class="px-5 py-3.5">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <!-- Baris Saldo Awal -->
                        <tr class="bg-slate-50/50 font-semibold text-slate-600">
                            <td class="px-5 py-3 font-mono text-[11px]">{{ date('d/m/Y', strtotime($startDate)) }}</td>
                            <td class="px-5 py-3"><span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-200 text-slate-700">SALDO AWAL</span></td>
                            <td class="px-5 py-3 font-mono text-[11px]">&mdash;</td>
                            <td class="px-5 py-3">{{ $selectedWarehouseId ? 'Gudang Terpilih' : 'Semua Gudang' }}</td>
                            <td class="px-5 py-3 text-right">&mdash;</td>
                            <td class="px-5 py-3 text-right">&mdash;</td>
                            <td class="px-5 py-3 text-right font-bold text-slate-900">{{ number_format($openingBalance, 0) }}</td>
                            <td class="px-5 py-3 text-slate-400 italic text-[11px]">Saldo awal sebelum {{ date('d M Y', strtotime($startDate)) }}</td>
                        </tr>

                        @php $runningBalance = $openingBalance; @endphp

                        @forelse($mutations as $m)
                            @php
                                $runningBalance += ((float) $m->qty_in - (float) $m->qty_out);
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-5 py-3.5 font-mono text-[11px]">
                                    <div>{{ date('d/m/Y', strtotime($m->date)) }}</div>
                                    <div class="text-[10px] text-slate-400">{{ substr($m->time, 0, 5) }}</div>
                                </td>
                                <td class="px-5 py-3.5">
                                    @php
                                        $typeBadge = match($m->type) {
                                            'initial' => 'bg-slate-100 text-slate-800 border-slate-200',
                                            'in', 'purchase' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'out', 'sales', 'pos' => 'bg-rose-50 text-rose-700 border-rose-200',
                                            'adjustment' => 'bg-amber-50 text-amber-800 border-amber-200',
                                            'transfer_in', 'transfer_out' => 'bg-blue-50 text-blue-700 border-blue-200',
                                            default => 'bg-slate-100 text-slate-700 border-slate-200',
                                        };
                                        $typeLabel = match($m->type) {
                                            'initial' => 'Saldo Awal',
                                            'in' => 'Barang Masuk',
                                            'purchase' => 'Beli (RI)',
                                            'out' => 'Barang Keluar',
                                            'sales' => 'Kirim Jual (DO)',
                                            'pos' => 'Kasir POS',
                                            'adjustment' => 'Stock Opname',
                                            'transfer_in' => 'Transfer Masuk',
                                            'transfer_out' => 'Transfer Keluar',
                                            default => strtoupper($m->type),
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $typeBadge }}">
                                        {{ $typeLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 font-mono font-bold text-slate-800 text-xs">
                                    {{ $m->reference_number ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-600">
                                    {{ $m->warehouse->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-emerald-600">
                                    {{ $m->qty_in > 0 ? '+' . number_format($m->qty_in, 0) : '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-rose-600">
                                    {{ $m->qty_out > 0 ? '-' . number_format($m->qty_out, 0) : '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right font-black text-slate-900">
                                    {{ number_format($runningBalance, 0) }}
                                </td>
                                <td class="px-5 py-3.5 text-slate-500 text-[11px]">
                                    <div>{{ $m->notes ?? '-' }}</div>
                                    @if($m->creator)
                                        <div class="text-[10px] text-slate-400">Oleh: {{ $m->creator->name }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-8 text-center text-slate-400">
                                    Tidak ada mutasi keluar/masuk dalam rentang tanggal ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="bg-slate-50 border-t border-slate-200/80 font-bold text-slate-800">
                        <tr>
                            <td colspan="4" class="px-5 py-3.5 text-right uppercase text-[10px] text-slate-500">Total Periode:</td>
                            <td class="px-5 py-3.5 text-right text-emerald-600 font-extrabold">+{{ number_format($totalIn, 0) }}</td>
                            <td class="px-5 py-3.5 text-right text-rose-600 font-extrabold">-{{ number_format($totalOut, 0) }}</td>
                            <td class="px-5 py-3.5 text-right font-black text-blue-700">{{ number_format($endingBalance, 0) }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center text-slate-400 shadow-xs">
            <i class="fa-solid fa-boxes-stacked text-4xl mb-3 text-slate-300"></i>
            <div class="font-bold text-slate-700 text-sm">Pilih barang persediaan terlebih dahulu</div>
            <div class="text-xs text-slate-400 mt-1">Gunakan form di atas untuk memilih barang dan melihat buku kartu stoknya.</div>
        </div>
    @endif

</div>
@endsection
