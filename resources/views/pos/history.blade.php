@extends('layouts.app')

@section('title', 'Riwayat Transaksi POS')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('pos.index') }}" class="text-xs font-semibold text-emerald-600 hover:underline open-in-tab" data-tab-title="Kasir POS">&larr; Kembali ke Layar Kasir</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Riwayat Transaksi Kasir (POS)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Seluruh transaksi penjualan langsung kasir ritel yang telah memotong stok dan menjurnal otomatis.</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('pos.index') }}" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Kasir POS">
                <i class="fa-solid fa-cash-register"></i>
                <span>Buka Kasir Sekarang</span>
            </a>
        </div>
    </div>

    <!-- 2 KPI Cards Ringkasan Hari Ini -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Omset Kasir Hari Ini</span>
                <div class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($totalSalesToday, 0, ',', '.') }}</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Penjualan retail terselesaikan hari ini</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Transaksi Hari Ini</span>
                <div class="text-2xl font-black text-slate-900 mt-1">{{ number_format($totalTrxToday) }} Struk</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Frekuensi transaksi belanja pelanggan</div>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl font-bold">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Toolbar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-xs">
        <form method="GET" action="{{ route('pos.history') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Struk atau Pelanggan..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <input type="date" name="date" value="{{ request('date') }}" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
            </div>
            <div>
                <select name="payment_method" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="">Semua Metode Bayar</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Tunai</option>
                    <option value="qris" {{ request('payment_method') == 'qris' ? 'selected' : '' }}>QRIS</option>
                    <option value="transfer" {{ request('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Kartu Debit/Kredit</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition">
                    <i class="fa-solid fa-filter mr-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'date', 'payment_method']))
                    <a href="{{ route('pos.history') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold px-3 py-2.5 rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Transaksi Kasir -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">No. Transaksi</th>
                        <th class="px-6 py-4">Waktu</th>
                        <th class="px-6 py-4">Kasir</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Metode Bayar</th>
                        <th class="px-6 py-4 text-right">Total Belanja</th>
                        <th class="px-6 py-4 text-center">Jurnal</th>
                        <th class="px-6 py-4 text-right">Struk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($transactions as $trx)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                {{ $trx->transaction_number }}
                                <div class="text-[10px] text-slate-400 font-sans font-normal">{{ $trx->items->count() }} item barang</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-slate-800">{{ date('d M Y', strtotime($trx->date)) }}</div>
                                <div class="text-[10px] text-slate-400 font-mono">{{ date('H:i', strtotime($trx->time)) }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $trx->creator->name ?? 'Kasir' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $trx->customer->name ?? 'Umum / Guest' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $trx->payment_method }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right font-black text-emerald-600 text-sm">
                                Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($trx->journalEntry)
                                    <a href="{{ route('reports.journal') }}" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition open-in-tab" data-tab-title="Jurnal Umum">
                                        <i class="fa-solid fa-book-journal-whills mr-1"></i> Terjurnal
                                    </a>
                                @else
                                    <span class="text-slate-400 text-xs">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('pos.receipt', $trx->id) }}" target="_blank" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Cetak Struk">
                                    <i class="fa-solid fa-print text-sm"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-receipt text-3xl mb-2 text-slate-300"></i>
                                <p class="text-xs">Belum ada data transaksi kasir POS.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transactions->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
