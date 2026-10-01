@extends('layouts.app')

@section('title', 'Penerimaan Barang (RI)')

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
                <span class="text-xs font-semibold text-slate-500">Gudang & Penerimaan Barang</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Penerimaan Barang (Goods Receipt / RI)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Mencatat barang fisik masuk gudang, menambah stok & otomatisasi jurnal Hutang Belum Ditagih</p>
        </div>
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('purchase.orders') }}" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Daftar PO" data-tab-icon="fa-solid fa-file-contract">
                <i class="fa-solid fa-file-contract text-blue-600"></i>
                <span>Pesanan (PO)</span>
            </a>
            <a href="{{ route('purchase.receive_items.create') }}" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Terima Barang" data-tab-icon="fa-solid fa-plus">
                <i class="fa-solid fa-plus"></i>
                <span>+ Terima Barang Baru</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('purchase.receive_items') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Filter Vendor -->
                <select name="vendor_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Pemasok / Vendor</option>
                    @foreach($vendors as $v)
                        <option value="{{ $v->id }}" {{ request('vendor_id') == $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                    @endforeach
                </select>

                @if(request()->hasAny(['vendor_id', 'search']))
                    <a href="{{ route('purchase.receive_items') }}" class="text-xs text-rose-600 hover:text-rose-800 font-semibold px-2 py-1">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </a>
                @endif
            </div>

            <!-- Search Field -->
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor RI, surat jalan, vendor..."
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
                        <th class="px-5 py-3.5">Nomor Dokumen (RI)</th>
                        <th class="px-5 py-3.5">Tanggal Masuk</th>
                        <th class="px-5 py-3.5">Pemasok (Vendor)</th>
                        <th class="px-5 py-3.5">No. Surat Jalan Vendor</th>
                        <th class="px-5 py-3.5">Gudang Penerima</th>
                        <th class="px-5 py-3.5">Nomor PO Terkait</th>
                        <th class="px-5 py-3.5 text-center">Status Faktur</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($receiveItems as $ri)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="px-5 py-4 font-mono font-bold text-emerald-600">
                                <a href="{{ route('purchase.receive_items.show', $ri->id) }}" class="hover:underline open-in-tab" data-tab-title="RI: {{ $ri->ri_number }}">
                                    {{ $ri->ri_number }}
                                </a>
                            </td>
                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ date('d M Y', strtotime($ri->date)) }}
                            </td>
                            <td class="px-5 py-4 font-bold text-slate-900">
                                {{ $ri->vendor->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 font-mono text-slate-600">
                                {{ $ri->delivery_order_number ?? '-' }}
                            </td>
                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ $ri->warehouse->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 font-mono text-slate-600">
                                @if($ri->purchaseOrder)
                                    <a href="{{ route('purchase.orders.show', $ri->purchaseOrder->id) }}" class="text-blue-600 hover:underline open-in-tab" data-tab-title="PO: {{ $ri->purchaseOrder->po_number }}">
                                        {{ $ri->purchaseOrder->po_number }}
                                    </a>
                                @else
                                    <span class="text-slate-400">&mdash; (Tanpa PO)</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($ri->status === 'invoiced')
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                        Sudah Difakturkan
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                        Belum Ditagih
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1.5">
                                    <a href="{{ route('purchase.receive_items.show', $ri->id) }}" class="p-1.5 bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 rounded-lg transition open-in-tab" title="Lihat Detail RI" data-tab-title="RI: {{ $ri->ri_number }}">
                                        <i class="fa-solid fa-eye text-xs"></i>
                                    </a>
                                    @if($ri->status !== 'invoiced')
                                        <a href="{{ route('purchase.invoices.create', ['ri_id' => $ri->id]) }}" class="px-2.5 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold text-[10px] transition open-in-tab" data-tab-title="Buat Faktur: {{ $ri->ri_number }}">
                                            <i class="fa-solid fa-file-invoice mr-1"></i> Buat Faktur Tagihan
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-dolly text-4xl mb-3 text-slate-300"></i>
                                <div class="font-bold text-slate-600 text-sm">Belum ada penerimaan barang (RI)</div>
                                <div class="text-xs text-slate-400 mt-1">Klik "+ Terima Barang Baru" untuk mencatat barang tiba di gudang.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($receiveItems->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $receiveItems->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
