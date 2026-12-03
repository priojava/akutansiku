@extends('layouts.app')

@section('title', 'Riwayat Penjualan & Invoice')

@section('content')
<div class="space-y-6" x-data="{
    modalPayOpen: false,
    payInvoice: {
        id: null,
        invoice_number: '',
        remaining: 0,
        amount: 0
    },
    openPay(id, invNumber, remaining) {
        this.payInvoice = {
            id: id,
            invoice_number: invNumber,
            remaining: remaining,
            amount: remaining
        };
        this.modalPayOpen = true;
    }
}">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-file-invoice-dollar text-emerald-600"></i>
                <span>Penjualan & Tagihan Invoice</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Daftar transaksi penjualan, invoice piutang tempo, dan status pembayaran pelanggan</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('products.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-boxes-stacked text-slate-500"></i>
                <span>Katalog Produk</span>
            </a>
            <a href="{{ route('sales.pos') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-cash-register"></i>
                <span>+ Buka Kasir (POS)</span>
            </a>
        </div>
    </div>

    <!-- Ringkasan Statistik KPI Penjualan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Omset Penjualan</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">Rp {{ number_format($totalSalesAmount, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">{{ number_format($totalTransactions, 0, ',', '.') }} total transaksi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-chart-line"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Piutang Belum Tertagih</p>
                <p class="text-2xl font-black {{ $totalUnpaidAmount > 0 ? 'text-amber-600' : 'text-slate-800' }} mt-1">
                    Rp {{ number_format($totalUnpaidAmount, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">Tagihan tempo / kredit</p>
            </div>
            <div class="w-12 h-12 rounded-2xl {{ $totalUnpaidAmount > 0 ? 'bg-amber-50 text-amber-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center text-lg">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Penjualan Hari Ini</p>
                <p class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($todaySalesAmount, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">{{ date('d M Y') }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-calendar-day"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Integrasi Buku Besar</p>
                <p class="text-base font-extrabold text-blue-700 mt-1">Otomatis Terjurnal</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Kas, Piutang & Laba Rugi</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-book-bookmark"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('sales.index') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    <option value="all">Semua Status Pembayaran</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Lunas</option>
                    <option value="unpaid" {{ request('status') === 'unpaid' ? 'selected' : '' }}>Belum Lunas (Piutang)</option>
                    <option value="partial" {{ request('status') === 'partial' ? 'selected' : '' }}>Dibayar Sebagian</option>
                </select>

                <div class="flex items-center space-x-1.5 text-xs text-slate-500 bg-slate-50 px-2.5 py-1 rounded-xl border border-slate-200">
                    <span>Dari:</span>
                    <input type="date" name="start_date" value="{{ request('start_date') }}" class="bg-transparent border-0 text-xs focus:ring-0 p-0 text-slate-700">
                    <span>s/d</span>
                    <input type="date" name="end_date" value="{{ request('end_date') }}" class="bg-transparent border-0 text-xs focus:ring-0 p-0 text-slate-700">
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="No invoice / nama pelanggan..."
                           class="w-56 sm:w-64 pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-slate-400 text-xs"></i>
                </div>
                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-xl text-xs font-semibold hover:bg-slate-900 transition">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status', 'start_date', 'end_date']))
                <a href="{{ route('sales.index') }}" class="px-2.5 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Riwayat Penjualan -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold text-[10px]">
                        <th class="py-3.5 px-4">No. Invoice</th>
                        <th class="py-3.5 px-4">Tanggal & Jam</th>
                        <th class="py-3.5 px-4">Pelanggan</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4 text-right">Total Transaksi</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sales as $s)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-blue-600">
                            <a href="{{ route('sales.show', $s->id) }}" class="hover:underline flex items-center gap-1.5">
                                <i class="fa-solid fa-receipt text-slate-400 text-[11px]"></i>
                                <span>{{ $s->invoice_number }}</span>
                            </a>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">
                            <span class="block font-medium">{{ $s->date->format('d M Y') }}</span>
                            <span class="text-[10px] text-slate-400 font-mono">{{ substr($s->time, 0, 5) }} WIB</span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-800">{{ $s->contact ? $s->contact->name : 'Pelanggan Umum (Walk-in)' }}</span>
                            @if($s->contact && $s->contact->phone)
                                <span class="block text-[10px] text-slate-400">{{ $s->contact->phone }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider
                                {{ $s->payment_type === 'cash' ? 'bg-emerald-50 text-emerald-700' : '' }}
                                {{ $s->payment_type === 'qris' ? 'bg-purple-50 text-purple-700' : '' }}
                                {{ $s->payment_type === 'transfer' ? 'bg-blue-50 text-blue-700' : '' }}
                                {{ $s->payment_type === 'credit' ? 'bg-amber-50 text-amber-700' : '' }}">
                                {{ $s->payment_type }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-mono">
                            <span class="font-extrabold text-slate-900 text-sm block">Rp {{ number_format($s->total_amount, 0, ',', '.') }}</span>
                            @if($s->payment_status !== 'paid')
                                <span class="text-[10px] text-rose-500 font-bold block">Sisa: Rp {{ number_format($s->remaining_amount, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($s->payment_status === 'paid')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-check text-[9px] mr-0.5"></i> LUNAS
                                </span>
                            @elseif($s->payment_status === 'partial')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-blue-100 text-blue-800">
                                    SEBAGIAN
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800">
                                    BELUM LUNAS
                                </span>
                                @if($s->due_date)
                                    <span class="block text-[9px] text-slate-400 mt-0.5">Jatuh Tempo: {{ $s->due_date->format('d/m/Y') }}</span>
                                @endif
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex items-center justify-center space-x-1.5">
                                <a href="{{ route('sales.show', $s->id) }}" class="p-1.5 text-slate-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Lihat Faktur Invoice A4">
                                    <i class="fa-solid fa-file-invoice"></i>
                                </a>
                                <a href="{{ route('sales.thermal', $s->id) }}" target="_blank" class="p-1.5 text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition" title="Cetak Struk Thermal (58/80mm)">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                                @if($s->payment_status !== 'paid')
                                <button type="button" @click="openPay({{ $s->id }}, '{{ $s->invoice_number }}', {{ (float) $s->remaining_amount }})" class="p-1.5 text-amber-600 hover:text-amber-800 hover:bg-amber-50 rounded-lg transition" title="Catat Pelunasan Piutang">
                                    <i class="fa-solid fa-hand-holding-dollar"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-receipt text-4xl mb-3 text-slate-300 block"></i>
                            <p class="font-bold text-slate-700 text-sm">Belum ada transaksi penjualan</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Mulai lakukan penjualan pertama menggunakan menu Kasir (POS) di atas.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($sales->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $sales->links() }}
        </div>
        @endif
    </div>

    <!-- MODAL CATAT PELUNASAN PIUTANG -->
    <div x-show="modalPayOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="modalPayOpen" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="modalPayOpen = false"></div>

            <div x-show="modalPayOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200">
                <form :action="'{{ url('/sales') }}/' + payInvoice.id + '/pay-debt'" method="POST">
                    @csrf
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-sm font-bold">
                                <i class="fa-solid fa-hand-holding-dollar"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Catat Pelunasan Piutang</h3>
                                <p class="text-[11px] text-slate-500" x-text="'Invoice #' + payInvoice.invoice_number"></p>
                            </div>
                        </div>
                        <button type="button" @click="modalPayOpen = false" class="text-slate-400 hover:text-slate-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="p-5 space-y-3 text-xs">
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 flex justify-between items-center">
                            <span class="text-amber-800 font-semibold">Sisa Tagihan Belum Lunas:</span>
                            <span class="font-bold text-amber-900 font-mono text-sm" x-text="'Rp ' + Number(payInvoice.remaining).toLocaleString('id-ID')"></span>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Jumlah yang Dibayarkan (Rp)</label>
                            <input type="number" step="any" name="paid_amount" x-model.number="payInvoice.amount" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="modalPayOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                            Simpan Pelunasan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

