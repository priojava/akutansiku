@extends('layouts.app')

@section('title', 'Riwayat Stock Opname (Penyesuaian Persediaan)')

@section('content')
<div class="space-y-6">

    <!-- Flash Alert -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-emerald-600"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
            <button @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif
    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs flex items-center justify-between shadow-xs">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
            <button @click="$el.parentElement.remove()" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('inventory.items') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Master Barang">&larr; Kembali ke Master Barang</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Penyesuaian Persediaan (Stock Opname)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Sinkronisasi stok fisik gudang dengan sistem & otomatisasi jurnal selisih persediaan</p>
        </div>
        <div>
            <a href="{{ route('inventory.adjustments.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Form Opname" data-tab-icon="fa-solid fa-sliders">
                <i class="fa-solid fa-plus"></i>
                <span>+ Buat Penyesuaian Stok</span>
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">Nomor Dokumen</th>
                        <th class="px-6 py-4">Tanggal Opname</th>
                        <th class="px-6 py-4">Gudang</th>
                        <th class="px-6 py-4">Alasan / Keterangan</th>
                        <th class="px-6 py-4 text-center">Item Terkoreksi</th>
                        <th class="px-6 py-4 text-center">Jurnal Otomatis</th>
                        <th class="px-6 py-4 text-right">Petugas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($adjustments as $adj)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-mono font-bold text-blue-600">
                                {{ $adj->adjustment_number }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ date('d M Y', strtotime($adj->date)) }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ $adj->warehouse->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <div class="font-semibold">{{ $adj->reason }}</div>
                                @if($adj->notes)
                                    <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $adj->notes }}</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $adj->items->count() }} Item
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($adj->journal_entry_id)
                                    <a href="{{ route('reports.journal') }}" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition open-in-tab" data-tab-title="Jurnal Umum">
                                        <i class="fa-solid fa-book-journal-whills mr-1"></i> Terjurnal
                                    </a>
                                @else
                                    <span class="text-slate-400 text-xs">Tanpa Selisih Nilai</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-slate-500">
                                {{ $adj->creator->name ?? 'System' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                Belum ada riwayat penyesuaian persediaan / stock opname.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($adjustments->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $adjustments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
