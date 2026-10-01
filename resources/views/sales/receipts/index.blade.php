@extends('layouts.app')

@section('title', 'Riwayat Penerimaan Pelunasan Piutang (AR)')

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

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('sales.invoices') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Faktur Penjualan">&larr; Kembali ke Faktur Tagihan</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Riwayat Penerimaan Kas Piutang (Customer Receipts)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Daftar penerimaan uang kas/bank dari pelanggan yang telah memotong saldo piutang dan terjurnal otomatis.</p>
        </div>
        <div>
            <a href="{{ route('sales.invoices') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Faktur Penjualan">
                <i class="fa-solid fa-file-invoice"></i>
                <span>Lihat Faktur yang Belum Lunas</span>
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">Nomor Penerimaan</th>
                        <th class="px-6 py-4">Tanggal Terima</th>
                        <th class="px-6 py-4">Pelanggan (Customer)</th>
                        <th class="px-6 py-4">Nomor Faktur Terkait</th>
                        <th class="px-6 py-4">Akun Kas / Bank Masuk</th>
                        <th class="px-6 py-4 text-right">Potongan Diskon</th>
                        <th class="px-6 py-4 text-right">Nominal Diterima</th>
                        <th class="px-6 py-4 text-center">Status Jurnal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($receipts as $rc)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                {{ $rc->receipt_number }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ date('d M Y', strtotime($rc->date)) }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-900">
                                {{ $rc->customer->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 font-mono font-semibold text-blue-600">
                                @if($rc->invoice)
                                    <a href="{{ route('sales.invoices.show', $rc->invoice->id) }}" class="hover:underline open-in-tab" data-tab-title="Faktur: {{ $rc->invoice->invoice_number }}">
                                        {{ $rc->invoice->invoice_number }}
                                    </a>
                                @else
                                    <span class="text-slate-400">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ $rc->account->name ?? ($rc->paymentMethod->name ?? 'Kas') }}
                            </td>
                            <td class="px-6 py-4 text-right text-slate-500">
                                {{ $rc->discount_given > 0 ? 'Rp ' . number_format($rc->discount_given, 0, ',', '.') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-black text-emerald-600">
                                Rp {{ number_format($rc->amount_received, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($rc->journalEntry)
                                    <a href="{{ route('reports.journal') }}" class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 hover:bg-emerald-100 transition open-in-tab" data-tab-title="Jurnal Umum">
                                        <i class="fa-solid fa-book-journal-whills mr-1"></i> Terjurnal
                                    </a>
                                @else
                                    <span class="text-slate-400 text-xs">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-coins text-4xl mb-3 text-slate-300"></i>
                                <div class="font-bold text-slate-600 text-sm">Belum ada riwayat penerimaan kas pelunasan piutang</div>
                                <div class="text-xs text-slate-400 mt-1">Penerimaan kas dicatat melalui tombol di halaman detail Faktur Penjualan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($receipts->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $receipts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
