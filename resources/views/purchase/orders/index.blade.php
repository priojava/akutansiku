@extends('layouts.app')

@section('title', 'Pesanan Pembelian (PO)')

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
                <span class="text-xs font-semibold text-slate-500">Pengadaan & Pembelian (AP)</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Pesanan Pembelian (Purchase Orders)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kontrak pesanan resmi ke vendor sebelum barang diterima di gudang</p>
        </div>
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('purchase.receive_items') }}" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Penerimaan Barang" data-tab-icon="fa-solid fa-dolly">
                <i class="fa-solid fa-dolly text-blue-600"></i>
                <span>Penerimaan Barang (RI)</span>
            </a>
            <a href="{{ route('purchase.invoices') }}" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Faktur Pembelian" data-tab-icon="fa-solid fa-file-invoice">
                <i class="fa-solid fa-file-invoice text-indigo-600"></i>
                <span>Faktur Pembelian (Bill)</span>
            </a>
            <a href="{{ route('purchase.orders.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Buat PO Baru" data-tab-icon="fa-solid fa-plus">
                <i class="fa-solid fa-plus"></i>
                <span>+ Buat Pesanan (PO)</span>
            </a>
        </div>
    </div>

    <!-- 3 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Total Purchase Order</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-file-contract"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-slate-900">{{ number_format($totalOrders) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Seluruh pesanan tercatat</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">PO Aktif Menunggu Datang</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-amber-600">{{ number_format($activeOrders) }} PO</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Status: Dipesan / Diterima Sebagian</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Nilai Komitmen Belanja</span>
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-coins"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-purple-700">Rp {{ number_format($totalOrderValue, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Total nilai barang PO aktif</div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('purchase.orders') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Filter Status -->
                <select name="status" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Status</option>
                    <option value="ordered" {{ request('status') == 'ordered' ? 'selected' : '' }}>Dipesan (Ordered)</option>
                    <option value="partially_received" {{ request('status') == 'partially_received' ? 'selected' : '' }}>Sebagian Diterima</option>
                    <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>Selesai Diterima</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>

                <!-- Filter Vendor -->
                <select name="vendor_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Vendor</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ request('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                    @endforeach
                </select>

                @if(request()->hasAny(['status', 'vendor_id', 'search']))
                    <a href="{{ route('purchase.orders') }}" class="text-xs text-rose-600 hover:text-rose-800 font-semibold px-2 py-1">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </a>
                @endif
            </div>

            <!-- Search Field -->
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor PO, vendor..."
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
                        <th class="px-5 py-3.5">Nomor PO</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5">Pemasok (Vendor)</th>
                        <th class="px-5 py-3.5">Gudang Tujuan</th>
                        <th class="px-5 py-3.5 text-right">Total Nilai</th>
                        <th class="px-5 py-3.5 text-center">Status Barang</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $po)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-4 font-mono font-bold text-blue-600">
                                <a href="{{ route('purchase.orders.show', $po->id) }}" class="hover:underline open-in-tab" data-tab-title="PO: {{ $po->po_number }}">
                                    {{ $po->po_number }}
                                </a>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ date('d M Y', strtotime($po->date)) }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-900">{{ $po->vendor->name ?? '-' }}</div>
                                <div class="text-[11px] text-slate-400">{{ $po->vendor->phone ?? '' }}</div>
                            </td>
                            <td class="px-5 py-4 text-slate-600 font-medium">
                                {{ $po->warehouse->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 text-right font-extrabold text-slate-900">
                                Rp {{ number_format($po->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @php
                                    $statusBadge = match($po->status) {
                                        'ordered' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'partially_received' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'received' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'closed' => 'bg-slate-100 text-slate-700 border-slate-200',
                                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                                    };
                                    $statusLabel = match($po->status) {
                                        'ordered' => 'Dipesan',
                                        'partially_received' => 'Sebagian Datang',
                                        'received' => 'Lengkap',
                                        'closed' => 'Ditutup',
                                        default => 'Batal',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1.5">
                                    <a href="{{ route('purchase.orders.show', $po->id) }}" class="p-1.5 bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 rounded-lg transition open-in-tab" title="Lihat Detail PO" data-tab-title="PO: {{ $po->po_number }}">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    @if($po->status === 'ordered')
                                        <a href="{{ route('purchase.receive_items.create', ['po_id' => $po->id]) }}" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg font-bold text-[10px] transition open-in-tab" data-tab-title="Terima: {{ $po->po_number }}">
                                            <i class="fa-solid fa-dolly mr-1"></i> Terima Barang
                                        </a>
                                        <form method="POST" action="{{ route('purchase.orders.destroy', $po->id) }}" onsubmit="return confirm('Hapus pesanan pembelian ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition" title="Hapus PO">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-file-invoice-dollar text-4xl mb-3 text-slate-300"></i>
                                <div class="font-bold text-slate-600 text-sm">Belum ada pesanan pembelian (PO)</div>
                                <div class="text-xs text-slate-400 mt-1">Klik tombol "+ Buat Pesanan (PO)" untuk membuat pesanan ke vendor.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
