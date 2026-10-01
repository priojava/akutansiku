@extends('layouts.app')

@section('title', 'Faktur Pembelian & Hutang Usaha')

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
                <span class="text-xs font-semibold text-slate-500">Hutang Usaha (Accounts Payable / AP)</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Faktur Pembelian (Purchase Invoices)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Catatan tagihan resmi vendor, pengakuan hutang dagang, dan klaim pajak PPN masukan</p>
        </div>
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('purchase.payments') }}" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Riwayat Bayar Hutang" data-tab-icon="fa-solid fa-money-bill-transfer">
                <i class="fa-solid fa-money-bill-transfer text-emerald-600"></i>
                <span>Riwayat Pembayaran</span>
            </a>
            <a href="{{ route('purchase.invoices.create') }}" class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Buat Faktur Beli" data-tab-icon="fa-solid fa-plus">
                <i class="fa-solid fa-plus"></i>
                <span>+ Buat Faktur Pembelian</span>
            </a>
        </div>
    </div>

    <!-- 3 KPI Cards Hutang Usaha -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Total Faktur Tagihan</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-file-invoice"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-slate-900">{{ number_format($totalInvoices) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Semua faktur tercatat</div>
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
                <span class="text-xs font-bold text-slate-500">Total Sisa Hutang Usaha</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-hand-holding-dollar"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-amber-700">Rp {{ number_format($totalPayableAmount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Kewajiban berjalan di Neraca</div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('purchase.invoices') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Filter Status -->
                <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Status Pelunasan</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Belum Lunas (Unpaid)</option>
                    <option value="partially_paid" {{ request('status') == 'partially_paid' ? 'selected' : '' }}>Sebagian Dibayar</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                </select>

                <!-- Filter Vendor -->
                <select name="vendor_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Vendor</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ request('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                    @endforeach
                </select>

                @if(request()->hasAny(['status', 'vendor_id', 'search']))
                    <a href="{{ route('purchase.invoices') }}" class="text-xs text-rose-600 hover:text-rose-800 font-semibold px-2 py-1">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </a>
                @endif
            </div>

            <!-- Search Field -->
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor faktur, vendor..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Nomor Faktur</th>
                        <th class="px-5 py-3.5">Tanggal & Jatuh Tempo</th>
                        <th class="px-5 py-3.5">Pemasok (Vendor)</th>
                        <th class="px-5 py-3.5">Termin</th>
                        <th class="px-5 py-3.5 text-right">Total Tagihan</th>
                        <th class="px-5 py-3.5 text-right text-rose-600">Sisa Hutang</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $inv)
                        @php
                            $isOverdue = $inv->due_date && $inv->due_date < now()->toDateString() && $inv->remaining_amount > 0;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ $isOverdue ? 'bg-rose-50/20' : '' }}">
                            <td class="px-5 py-4 font-mono font-bold text-indigo-600">
                                <a href="{{ route('purchase.invoices.show', $inv->id) }}" class="hover:underline open-in-tab" data-tab-title="Faktur: {{ $inv->invoice_number }}">
                                    {{ $inv->invoice_number }}
                                </a>
                                @if($inv->vendor_invoice_number)
                                    <div class="text-[10px] text-slate-400 font-normal">Faktur Vendor: {{ $inv->vendor_invoice_number }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-slate-800">{{ date('d M Y', strtotime($inv->date)) }}</div>
                                <div class="text-[10px] {{ $isOverdue ? 'text-rose-600 font-bold' : 'text-slate-400' }}">
                                    Jatuh Tempo: {{ $inv->due_date ? date('d M Y', strtotime($inv->due_date)) : '-' }}
                                    @if($isOverdue) (LEWAT) @endif
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $inv->vendor->name ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-600">
                                {{ $inv->payment_term }}
                            </td>
                            <td class="px-5 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($inv->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right font-black text-rose-600">
                                Rp {{ number_format($inv->remaining_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @php
                                    $statusBadge = match($inv->status) {
                                        'unpaid' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        'partially_paid' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $statusLabel = match($inv->status) {
                                        'unpaid' => 'Belum Lunas',
                                        'partially_paid' => 'Sebagian',
                                        'paid' => 'Lunas',
                                        default => 'Batal',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1.5">
                                    <a href="{{ route('purchase.invoices.show', $inv->id) }}" class="p-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-lg transition open-in-tab" title="Lihat Detail Faktur" data-tab-title="Faktur: {{ $inv->invoice_number }}">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    @if($inv->remaining_amount > 0)
                                        <a href="{{ route('purchase.invoices.show', $inv->id) }}#bayar" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[10px] transition open-in-tab" data-tab-title="Bayar: {{ $inv->invoice_number }}">
                                            <i class="fa-solid fa-money-bill-wave mr-1"></i> Bayar Hutang
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-file-invoice text-4xl mb-3 text-slate-300"></i>
                                <div class="font-bold text-slate-600 text-sm">Belum ada faktur pembelian / hutang vendor</div>
                                <div class="text-xs text-slate-400 mt-1">Klik "+ Buat Faktur Pembelian" untuk mencatat invoice dari vendor.</div>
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
