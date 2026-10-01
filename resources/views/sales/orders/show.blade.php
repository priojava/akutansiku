@extends('layouts.app')

@section('title', 'Detail Pesanan Penjualan ' . $order->so_number)

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('sales.orders') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Pesanan Penjualan">&larr; Kembali ke Daftar SO</a>
            </div>
            <div class="flex items-center space-x-3 mt-1">
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $order->so_number }}</h1>
                @php
                    $statusBadge = match($order->status) {
                        'ordered' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'partially_delivered' => 'bg-blue-50 text-blue-800 border-blue-200',
                        'delivered' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        'closed' => 'bg-slate-100 text-slate-700 border-slate-200',
                        default => 'bg-rose-50 text-rose-800 border-rose-200',
                    };
                    $statusLabel = match($order->status) {
                        'ordered' => 'Menunggu Pengiriman',
                        'partially_delivered' => 'Sebagian Terkirim',
                        'delivered' => 'Lengkap Terkirim',
                        'closed' => 'Selesai',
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
            @if(in_array($order->status, ['ordered', 'partially_delivered']))
                <a href="{{ route('sales.delivery_orders.create', ['so_id' => $order->id]) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Kirim: {{ $order->so_number }}">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>+ Kirim Barang (Buat DO)</span>
                </a>
            @endif
            <button onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak SO</span>
            </button>
        </div>
    </div>

    <!-- Info Pelanggan & Gudang Pengirim -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Informasi Pelanggan (Customer)</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $order->customer->name ?? '-' }}</div>
            <div class="text-xs text-slate-600 mt-1 space-y-0.5">
                <div><i class="fa-solid fa-phone text-slate-400 w-4"></i> {{ $order->customer->phone ?? '-' }}</div>
                <div><i class="fa-solid fa-envelope text-slate-400 w-4"></i> {{ $order->customer->email ?? '-' }}</div>
                <div><i class="fa-solid fa-location-dot text-slate-400 w-4"></i> {{ $order->customer->address ?? '-' }}</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Gudang Asal Pengiriman</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $order->warehouse->name ?? '-' }}</div>
            <div class="text-xs text-slate-600 mt-1 space-y-0.5">
                <div><i class="fa-solid fa-barcode text-slate-400 w-4"></i> Kode: {{ $order->warehouse->code ?? '-' }}</div>
                <div><i class="fa-solid fa-map-pin text-slate-400 w-4"></i> Alamat: {{ $order->warehouse->address ?? 'Pusat' }}</div>
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Barang Pesanan -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">Rincian Barang yang Dipesan Pelanggan</h3>
            <span class="text-xs text-slate-400">{{ $order->items->count() }} Item Terdaftar</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Nama Barang / SKU</th>
                        <th class="px-6 py-3.5 text-center">Satuan</th>
                        <th class="px-6 py-3.5 text-right">Dipesan</th>
                        <th class="px-6 py-3.5 text-right text-emerald-600">Terkirim</th>
                        <th class="px-6 py-3.5 text-right text-amber-600">Sisa Belum Kirim</th>
                        <th class="px-6 py-3.5 text-right">Harga Satuan</th>
                        <th class="px-6 py-3.5 text-right">Diskon %</th>
                        <th class="px-6 py-3.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $row)
                        @php
                            $remaining = max(0, (float)$row->quantity - (float)$row->delivered_qty);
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
                                {{ number_format($row->delivered_qty, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-amber-600">
                                {{ number_format($remaining, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold">
                                Rp {{ number_format($row->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-medium text-slate-500">
                                {{ $row->discount_percent > 0 ? $row->discount_percent . '%' : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($row->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Ringkasan Finansial Nilai SO -->
        <div class="p-6 bg-slate-50/60 border-t border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div class="text-xs text-slate-500 max-w-md">
                <span class="font-semibold text-slate-700">Catatan Pesanan:</span>
                <p class="mt-0.5 italic">{{ $order->notes ?? 'Tidak ada catatan tambahan.' }}</p>
            </div>
            <div class="w-full md:w-80 space-y-1.5 text-xs text-slate-700">
                <div class="flex justify-between py-1">
                    <span class="text-slate-500">Subtotal Barang:</span>
                    <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if($order->discount_amount > 0)
                    <div class="flex justify-between py-1 text-rose-600">
                        <span>Diskon Tambahan:</span>
                        <span class="font-semibold">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                @if($order->tax_amount > 0)
                    <div class="flex justify-between py-1">
                        <span class="text-slate-500">Pajak PPN ({{ $order->tax->name ?? 'PPN' }}):</span>
                        <span class="font-semibold">Rp {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between py-2 border-t border-slate-200 text-sm font-black text-slate-900">
                    <span>Total Nilai Pesanan:</span>
                    <span class="text-indigo-600">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Dokumen Terkait (Surat Jalan & Faktur) -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Surat Jalan Terkait -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <h4 class="font-extrabold text-slate-900 text-xs mb-3 flex items-center justify-between">
                <span>Surat Jalan Pengiriman (DO) Terkait</span>
                <span class="text-[10px] font-normal text-slate-400">{{ $order->deliveryOrders->count() }} Surat Jalan</span>
            </h4>
            @if($order->deliveryOrders->count() > 0)
                <div class="space-y-2">
                    @foreach($order->deliveryOrders as $do)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                            <div>
                                <a href="{{ route('sales.delivery_orders.show', $do->id) }}" class="font-bold text-indigo-600 hover:underline open-in-tab" data-tab-title="DO: {{ $do->do_number }}">
                                    {{ $do->do_number }}
                                </a>
                                <div class="text-[10px] text-slate-400">{{ date('d M Y', strtotime($do->date)) }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                {{ ucfirst($do->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 py-3 text-center">Belum ada pengiriman barang untuk pesanan ini.</p>
            @endif
        </div>

        <!-- Faktur Penjualan Terkait -->
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <h4 class="font-extrabold text-slate-900 text-xs mb-3 flex items-center justify-between">
                <span>Faktur Tagihan (SI) Terkait</span>
                <span class="text-[10px] font-normal text-slate-400">{{ $order->invoices->count() }} Faktur</span>
            </h4>
            @if($order->invoices->count() > 0)
                <div class="space-y-2">
                    @foreach($order->invoices as $inv)
                        <div class="flex items-center justify-between p-3 rounded-2xl bg-slate-50 border border-slate-100 text-xs">
                            <div>
                                <a href="{{ route('sales.invoices.show', $inv->id) }}" class="font-bold text-blue-600 hover:underline open-in-tab" data-tab-title="SI: {{ $inv->invoice_number }}">
                                    {{ $inv->invoice_number }}
                                </a>
                                <div class="text-[10px] text-slate-400">{{ date('d M Y', strtotime($inv->date)) }} &bull; Rp {{ number_format($inv->total_amount, 0, ',', '.') }}</div>
                            </div>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $inv->status == 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                {{ $inv->status == 'paid' ? 'Lunas' : 'Belum Lunas' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-slate-400 py-3 text-center">Belum ada faktur penagihan yang diterbitkan.</p>
            @endif
        </div>
    </div>

</div>
@endsection
