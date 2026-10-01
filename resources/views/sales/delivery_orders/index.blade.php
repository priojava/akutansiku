@extends('layouts.app')

@section('title', 'Surat Jalan / Pengiriman Barang (DO)')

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
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Surat Jalan / Pengiriman Barang</h1>
            <p class="text-xs text-slate-500 mt-0.5">Catat pengiriman fisik barang ke pelanggan & potong stok otomatis dengan penjurnalan HPP.</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('sales.delivery_orders.create') }}" class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition flex items-center space-x-2 cursor-pointer open-in-tab" data-tab-title="Buat Surat Jalan">
                <i class="fa-solid fa-truck-fast"></i>
                <span>+ Buat Surat Jalan (DO)</span>
            </a>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-3xl border border-slate-200/80 shadow-xs">
        <form method="GET" action="{{ route('sales.delivery_orders') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. DO atau Nama Pelanggan..." class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600">
            </div>
            <div>
                <select name="customer_id" class="w-full text-xs px-3.5 py-2.5 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600">
                    <option value="">-- Semua Pelanggan --</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}" {{ request('customer_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-xs transition">
                    <i class="fa-solid fa-filter mr-1"></i> Filter
                </button>
                @if(request()->anyFilled(['search', 'customer_id']))
                    <a href="{{ route('sales.delivery_orders') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold px-3 py-2.5 rounded-xl transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Data Table Surat Jalan (DO) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">No. Surat Jalan</th>
                        <th class="px-6 py-4">Tanggal Kirim</th>
                        <th class="px-6 py-4">Pelanggan</th>
                        <th class="px-6 py-4">Gudang Asal</th>
                        <th class="px-6 py-4">Referensi SO</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($deliveryOrders as $do)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="px-6 py-4 font-bold text-slate-900">
                                <a href="{{ route('sales.delivery_orders.show', $do->id) }}" class="text-indigo-600 hover:underline open-in-tab" data-tab-title="DO: {{ $do->do_number }}">
                                    {{ $do->do_number }}
                                </a>
                                <div class="text-[10px] text-slate-400 font-normal">{{ $do->items->count() }} item barang</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ date('d M Y', strtotime($do->date)) }}
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $do->customer->name ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">
                                    {{ $do->warehouse->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @if($do->salesOrder)
                                    <a href="{{ route('sales.orders.show', $do->salesOrder->id) }}" class="text-blue-600 font-semibold hover:underline open-in-tab" data-tab-title="SO: {{ $do->salesOrder->so_number }}">
                                        {{ $do->salesOrder->so_number }}
                                    </a>
                                @else
                                    <span class="text-slate-400 italic">Langsung (Tanpa SO)</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                @php
                                    $badge = match($do->status) {
                                        'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'invoiced' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $label = match($do->status) {
                                        'delivered' => 'Terkirim (Belum Tagih)',
                                        'invoiced' => 'Sudah Difakturkan',
                                        default => ucfirst($do->status),
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badge }}">
                                    {{ $label }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1.5">
                                    @if($do->status == 'delivered')
                                        <a href="{{ route('sales.invoices.create', ['do_id' => $do->id]) }}" class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition open-in-tab" data-tab-title="Faktur DO: {{ $do->do_number }}" title="Terbitkan Faktur Penjualan">
                                            <i class="fa-solid fa-file-invoice text-sm"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('sales.delivery_orders.show', $do->id) }}" class="p-1.5 text-slate-500 hover:text-slate-800 hover:bg-slate-100 rounded-lg transition open-in-tab" data-tab-title="DO: {{ $do->do_number }}" title="Detail Surat Jalan">
                                        <i class="fa-solid fa-eye text-sm"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-truck text-3xl mb-2 text-slate-300"></i>
                                <p class="text-xs">Belum ada dokumen surat jalan pengiriman barang.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($deliveryOrders->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $deliveryOrders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
