@extends('layouts.app')

@section('title', 'Laporan Penjualan & Analitik')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-chart-pie text-emerald-600"></i>
                <span>Laporan Penjualan & Analitik Bisnis</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Analisis omset penjualan, keuntungan kotor produk, dan performa item terlaris</p>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('sales.pos') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-cash-register"></i>
                <span>Buka Kasir (POS)</span>
            </a>
            <button type="button" onclick="window.print()" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Laporan</span>
            </button>
        </div>
    </div>

    <!-- Filter Periode Tanggal -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs print:hidden">
        <form method="GET" action="{{ route('reports.sales') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center space-x-2 text-xs">
                <span class="font-bold text-slate-700">Periode:</span>
                <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <span class="text-slate-400">s/d</span>
                <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-semibold focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                <button type="submit" class="px-4 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold transition cursor-pointer">
                    Terapkan
                </button>
            </div>
            <div class="text-xs text-slate-500">
                <span>Total: <strong class="text-slate-800">{{ $totalTransactions }} Transaksi</strong></span>
            </div>
        </form>
    </div>

    <!-- KPI Ringkasan Keuangan Penjualan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Omset Penjualan</p>
                <p class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Penjualan kotor periode ini</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-receipt"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Laba Kotor</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($grossProfit, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Omset dikurangi HPP modal</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-coins"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Kas Masuk (Lunas)</p>
                <p class="text-2xl font-black text-teal-600 mt-1">Rp {{ number_format($totalPaid, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Sudah diterima di kas/bank</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Piutang Pelanggan</p>
                <p class="text-2xl font-black {{ $totalUnpaid > 0 ? 'text-amber-600' : 'text-slate-800' }} mt-1">
                    Rp {{ number_format($totalUnpaid, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">Tagihan belum dilunasi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl {{ $totalUnpaid > 0 ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center text-lg">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
    </div>

    <!-- TABEL 1: 10 PRODUK TERLARIS (TOP SELLING ITEMS) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-trophy text-amber-500 text-sm"></i>
                <h3 class="font-bold text-slate-900 text-xs sm:text-sm">10 Produk Paling Laris & Keuntungan</h3>
            </div>
            <span class="text-[11px] text-slate-400">Berdasarkan Total Pendapatan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase tracking-wider font-bold text-[10px] bg-slate-50/75">
                        <th class="py-3 px-4">Peringkat</th>
                        <th class="py-3 px-4">Nama Produk</th>
                        <th class="py-3 px-4 text-center">Qty Terjual</th>
                        <th class="py-3 px-4 text-right">Total Omset</th>
                        <th class="py-3 px-4 text-right">Total HPP Modal</th>
                        <th class="py-3 px-4 text-right">Laba Kotor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($topProducts as $idx => $tp)
                    @php
                        $itemProfit = $tp->total_revenue - $tp->total_cogs;
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3 px-4 font-bold text-slate-500 font-mono">
                            @if($idx === 0)
                                <span class="w-5 h-5 rounded-full bg-amber-400 text-white inline-flex items-center justify-center text-[10px]">1</span>
                            @elseif($idx === 1)
                                <span class="w-5 h-5 rounded-full bg-slate-300 text-slate-700 inline-flex items-center justify-center text-[10px]">2</span>
                            @elseif($idx === 2)
                                <span class="w-5 h-5 rounded-full bg-amber-600 text-white inline-flex items-center justify-center text-[10px]">3</span>
                            @else
                                <span class="ml-1.5">{{ $idx + 1 }}</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-bold text-slate-900">
                            {{ $tp->product_name }}
                        </td>
                        <td class="py-3 px-4 text-center font-mono font-bold text-slate-800">
                            {{ number_format($tp->total_qty, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                            Rp {{ number_format($tp->total_revenue, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono text-slate-500">
                            Rp {{ number_format($tp->total_cogs, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-extrabold text-emerald-600">
                            Rp {{ number_format($itemProfit, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-slate-400">
                            Belum ada data penjualan pada periode tanggal yang dipilih.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- TABEL 2: RINCIAN TRANSAKSI PENJUALAN PERIODE INI -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <div class="flex items-center space-x-2">
                <i class="fa-solid fa-list-check text-blue-600 text-sm"></i>
                <h3 class="font-bold text-slate-900 text-xs sm:text-sm">Rincian Transaksi Penjualan</h3>
            </div>
            <a href="{{ route('sales.index') }}" class="text-xs text-blue-600 hover:underline font-semibold">
                Buka Riwayat Lengkap &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-400 uppercase tracking-wider font-bold text-[10px] bg-slate-50/75">
                        <th class="py-3 px-4">No. Invoice</th>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Pelanggan</th>
                        <th class="py-3 px-4">Metode</th>
                        <th class="py-3 px-4 text-right">Total Transaksi</th>
                        <th class="py-3 px-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentSales as $sale)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3 px-4 font-mono font-bold text-blue-600">
                            <a href="{{ route('sales.show', $sale->id) }}" class="hover:underline">
                                {{ $sale->invoice_number }}
                            </a>
                        </td>
                        <td class="py-3 px-4 text-slate-600">
                            {{ $sale->date->format('d/m/Y') }}
                        </td>
                        <td class="py-3 px-4 text-slate-800 font-semibold">
                            {{ $sale->contact ? $sale->contact->name : 'Pelanggan Umum' }}
                        </td>
                        <td class="py-3 px-4 uppercase text-slate-500 font-mono text-[10px]">
                            {{ $sale->payment_type }}
                        </td>
                        <td class="py-3 px-4 text-right font-mono font-bold text-slate-900">
                            Rp {{ number_format($sale->total_amount, 0, ',', '.') }}
                        </td>
                        <td class="py-3 px-4 text-center">
                            @if($sale->payment_status === 'paid')
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">LUNAS</span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">BELUM LUNAS</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-6 text-slate-400">
                            Tidak ada transaksi penjualan pada rentang tanggal ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection

