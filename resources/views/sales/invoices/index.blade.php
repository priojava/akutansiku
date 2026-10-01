@extends('layouts.app')

@section('title', 'Faktur Penjualan & Piutang Usaha (AR)')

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
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">Accurate ERP V2</span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs font-semibold text-slate-500">Piutang Usaha (Accounts Receivable / AR)</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Faktur Penjualan (Sales Invoices)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Penagihan ke pelanggan, pengakuan omset/pendapatan, PPN keluaran, dan saldo piutang buku besar.</p>
        </div>
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('sales.receipts') }}" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Penerimaan Piutang">
                <i class="fa-solid fa-cash-register text-emerald-600"></i>
                <span>Riwayat Penerimaan Kas</span>
            </a>
            <a href="{{ route('sales.invoices.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Buat Faktur Penjualan">
                <i class="fa-solid fa-plus"></i>
                <span>+ Buat Faktur Penjualan</span>
            </a>
        </div>
    </div>

    <!-- 3 KPI Cards Piutang Usaha -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Total Faktur Diterbitkan</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-slate-900">{{ number_format($totalInvoices) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Semua faktur penjualan tercatat</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Faktur Belum Lunas</span>
                <div class="w-8 h-8 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-hourglass-half"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-rose-600">{{ number_format($unpaidInvoices) }} Faktur</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Status: Belum Dibayar / Sebagian</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Total Sisa Piutang Usaha</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-coins"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-emerald-700">Rp {{ number_format($totalReceivableAmount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Aset lancar piutang di Neraca</div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('sales.invoices') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Filter Status -->
                <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Status Pelunasan</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Belum Lunas (Unpaid)</option>
                    <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Sebagian Dibayar</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                </select>

                <!-- Filter Pelanggan -->
                <select name="customer_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Pelanggan</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center space-x-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Faktur / Pelanggan..." class="text-xs px-3.5 py-2 rounded-xl border border-slate-300 focus:ring-2 focus:ring-blue-500 focus:outline-none w-56">
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-3.5 py-2 rounded-xl shadow-xs transition">
                    Cari
                </button>
                @if(request()->anyFilled(['status', 'customer_id', 'search']))
                    <a href="{{ route('sales.invoices') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold px-2.5 py-2 rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Faktur Penjualan -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">No. Faktur</th>
                        <th class="px-6 py-4">Tanggal & Jatuh Tempo</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4 text-right">Total Tagihan</th>
                        <th class="px-6 py-4 text-right">Sisa Piutang</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">
                                <a href="{{ route('sales.invoices.show', $inv->id) }}" class="text-blue-600 hover:underline open-in-tab" data-tab-title="SI: {{ $inv->invoice_number }}">
                                    {{ $inv->invoice_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">Termin: {{ $inv->payment_term ?? 'Net 30' }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-slate-800 font-medium">{{ date('d M Y', strtotime($inv->date)) }}</div>
                                <div class="text-[10px] text-slate-400">Jatuh Tempo: {{ $inv->due_date ? date('d M Y', strtotime($inv->due_date)) : '-' }}</div>
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $inv->customer->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold {{ $inv->remaining_amount > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                Rp {{ number_format($inv->remaining_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $badge = match($inv->status) {
                                        'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'partially_paid' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                                    };
                                    $label = match($inv->status) {
                                        'paid' => 'Lunas',
                                        'partially_paid' => 'Sebagian',
                                        default => 'Belum Lunas',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1.5">
                                    <a href="{{ route('sales.invoices.show', $inv->id) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition open-in-tab" data-tab-title="SI: {{ $inv->invoice_number }}" title="Lihat Faktur & Catat Pembayaran">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-file-invoice text-3xl mb-2 text-slate-300"></i>
                                <p class="text-xs">Belum ada faktur penjualan yang diterbitkan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
