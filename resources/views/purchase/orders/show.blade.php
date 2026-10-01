@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $order->po_number)

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('purchase.orders') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Daftar PO">&larr; Kembali ke Daftar PO</a>
            </div>
            <div class="flex items-center space-x-3 mt-1">
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $order->po_number }}</h1>
                @php
                    $statusBadge = match($order->status) {
                        'ordered' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'partially_received' => 'bg-blue-50 text-blue-800 border-blue-200',
                        'received' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'closed' => 'bg-slate-100 text-slate-700 border-slate-200',
                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                    };
                    $statusLabel = match($order->status) {
                        'ordered' => 'Menunggu Kedatangan Barang',
                        'partially_received' => 'Sebagian Diterima',
                        'received' => 'Lengkap Diterima',
                        'closed' => 'Ditutup',
                        default => 'Batal',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusBadge }}">
                    {{ $statusLabel }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Tanggal Pesanan: {{ date('d M Y', strtotime($order->date)) }} &bull; Dibuat oleh: {{ $order->creator->name ?? 'System' }}</p>
        </div>
        <div class="flex items-center space-x-2">
            @if(in_array($order->status, ['ordered', 'partially_received']))
                <a href="{{ route('purchase.receive_items.create', ['po_id' => $order->id]) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Terima: {{ $order->po_number }}">
                    <i class="fa-solid fa-dolly"></i>
                    <span>+ Terima Barang ke Gudang</span>
                </a>
            @endif
            <button onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak PO</span>
            </button>
        </div>
    </div>

    <!-- Info Vendor & Gudang -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Informasi Pemasok (Vendor)</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $order->vendor->name ?? '-' }}</div>
            <div class="text-xs text-slate-600 mt-1 space-y-0.5">
                <div><i class="fa-solid fa-phone text-slate-400 w-4"></i> {{ $order->vendor->phone ?? '-' }}</div>
                <div><i class="fa-solid fa-envelope text-slate-400 w-4"></i> {{ $order->vendor->email ?? '-' }}</div>
                <div><i class="fa-solid fa-location-dot text-slate-400 w-4"></i> {{ $order->vendor->address ?? '-' }}</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Lokasi Gudang Penerima</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $order->warehouse->name ?? '-' }}</div>
            <div class="text-xs text-slate-600 mt-1 space-y-0.5">
                <div><i class="fa-solid fa-barcode text-slate-400 w-4"></i> Kode: {{ $order->warehouse->code ?? '-' }}</div>
                <div><i class="fa-solid fa-map-pin text-slate-400 w-4"></i> Alamat: {{ $order->warehouse->address ?? 'Pusat' }}</div>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Barang PO -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">Rincian Barang yang Dipesan</h3>
            <span class="text-xs text-slate-400">{{ $order->items->count() }} Item Terdaftar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Nama Barang / SKU</th>
                        <th class="px-6 py-3.5 text-center">Satuan</th>
                        <th class="px-6 py-3.5 text-right">Dipesan</th>
                        <th class="px-6 py-3.5 text-right text-emerald-600">Diterima Fisik</th>
                        <th class="px-6 py-3.5 text-right text-amber-600">Sisa Belum Datang</th>
                        <th class="px-6 py-3.5 text-right">Harga Beli</th>
                        <th class="px-6 py-3.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $row)
                        @php
                            $remaining = max(0, (float)$row->quantity - (float)$row->received_qty);
                        @endphp
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $row->item->name ?? '-' }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $row->item->code ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-medium text-slate-600">
                                {{ $row->item->unit->symbol ?? 'Pcs' }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-800">
                                {{ number_format($row->quantity, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-emerald-600">
                                {{ number_format($row->received_qty, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-amber-600">
                                {{ number_format($remaining, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold">
                                Rp {{ number_format($row->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($row->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200/80 font-bold text-slate-800">
                    <tr>
                        <td colspan="6" class="px-6 py-3 text-right uppercase text-[10px] text-slate-500">Subtotal:</td>
                        <td class="px-6 py-3 text-right">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if($order->discount_amount > 0)
                        <tr>
                            <td colspan="6" class="px-6 py-2 text-right uppercase text-[10px] text-slate-500">Diskon Global:</td>
                            <td class="px-6 py-2 text-right text-rose-600">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if($order->tax_amount > 0)
                        <tr>
                            <td colspan="6" class="px-6 py-2 text-right uppercase text-[10px] text-slate-500">Pajak (PPN):</td>
                            <td class="px-6 py-2 text-right text-slate-700">+ Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="border-t border-slate-200 text-sm">
                        <td colspan="6" class="px-6 py-4 text-right font-black uppercase text-xs text-slate-900">Total Nilai Pesanan:</td>
                        <td class="px-6 py-4 text-right font-black text-blue-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Riwayat Penerimaan Barang (RI) Terkait -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
        <h3 class="font-extrabold text-slate-900 text-sm mb-3">Dokumen Penerimaan Barang (RI) Terkait</h3>
        @if($order->receiveItems->count() > 0)
            <div class="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
                @foreach($order->receiveItems as $ri)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-50/80 transition">
                        <div>
                            <a href="{{ route('purchase.receive_items.show', $ri->id) }}" class="font-mono font-bold text-blue-600 hover:underline open-in-tab" data-tab-title="RI: {{ $ri->ri_number }}">
                                {{ $ri->ri_number }}
                            </a>
                            <div class="text-xs text-slate-400 mt-0.5">Tanggal Masuk: {{ date('d M Y', strtotime($ri->date)) }} &bull; Surat Jalan: {{ $ri->delivery_order_number ?? '-' }}</div>
                        </div>
                        <div class="text-right">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">Stok Masuk</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 text-center text-slate-400 text-xs">
                Belum ada pengiriman barang yang diterima dari vendor untuk pesanan ini.
            </div>
        @endif
    </div>

</div>
@endsection
