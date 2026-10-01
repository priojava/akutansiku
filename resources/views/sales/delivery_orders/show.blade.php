@extends('layouts.app')

@section('title', 'Detail Surat Jalan ' . $deliveryOrder->do_number)

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('sales.delivery_orders') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Surat Jalan">&larr; Kembali ke Daftar DO</a>
            </div>
            <div class="flex items-center space-x-3 mt-1">
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $deliveryOrder->do_number }}</h1>
                @if($deliveryOrder->status === 'invoiced')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                        Sudah Difakturkan
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 border border-emerald-200">
                        Terkirim (Siap Tagih)
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Tanggal Kirim: {{ date('d M Y', strtotime($deliveryOrder->date)) }} &bull; Petugas Ekspedisi: {{ $deliveryOrder->creator->name ?? 'System' }}</p>
        </div>
        <div class="flex items-center space-x-2">
            @if($deliveryOrder->status !== 'invoiced')
                <a href="{{ route('sales.invoices.create', ['do_id' => $deliveryOrder->id]) }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Faktur DO: {{ $deliveryOrder->do_number }}">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>+ Terbitkan Faktur Penjualan</span>
                </a>
            @endif
            <button onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Surat Jalan</span>
            </button>
        </div>
    </div>

    <!-- Info Pelanggan, Gudang & Pesanan SO -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pelanggan / Customer</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $deliveryOrder->customer->name ?? '-' }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $deliveryOrder->customer->phone ?? '-' }}</div>
            <div class="text-xs text-slate-600 mt-2">
                <span class="font-bold text-slate-400 uppercase text-[10px] block">Alamat Pengiriman:</span>
                {{ $deliveryOrder->shipping_address ?? $deliveryOrder->customer->address ?? '-' }}
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Gudang Pengirim</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $deliveryOrder->warehouse->name ?? '-' }}</div>
            <div class="text-xs text-slate-500 mt-1">Kode: {{ $deliveryOrder->warehouse->code ?? '-' }}</div>
            <div class="text-xs text-slate-500 mt-1">Lokasi: {{ $deliveryOrder->warehouse->address ?? 'Pusat' }}</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Referensi Pesanan & Faktur</div>
            <div class="text-xs text-slate-700 mt-2 space-y-1">
                <div>
                    <span class="text-slate-400">Pesanan SO:</span>
                    @if($deliveryOrder->salesOrder)
                        <a href="{{ route('sales.orders.show', $deliveryOrder->salesOrder->id) }}" class="font-bold text-blue-600 hover:underline open-in-tab ml-1">
                            {{ $deliveryOrder->salesOrder->so_number }}
                        </a>
                    @else
                        <span class="italic text-slate-400 ml-1">Tanpa SO</span>
                    @endif
                </div>
                <div>
                    <span class="text-slate-400">Faktur Tagihan:</span>
                    @if($deliveryOrder->invoices->count() > 0)
                        @foreach($deliveryOrder->invoices as $inv)
                            <a href="{{ route('sales.invoices.show', $inv->id) }}" class="font-bold text-indigo-600 hover:underline open-in-tab ml-1">
                                {{ $inv->invoice_number }}
                            </a>
                        @endforeach
                    @else
                        <span class="text-amber-600 font-semibold ml-1">Belum Difakturkan</span>
                    @endif
                </div>
            </div>
            @if($deliveryOrder->notes)
                <div class="mt-3 pt-2 border-t border-slate-100 text-xs text-slate-500 italic">
                    "{{ $deliveryOrder->notes }}"
                </div>
            @endif
        </div>
    </div>

    <!-- Tabel Rincian Barang Dikirim -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">Fisik Barang yang Telah Keluar dari Gudang</h3>
            <span class="text-xs text-slate-400">{{ $deliveryOrder->items->count() }} Item Terkirim</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Nama Barang / SKU</th>
                        <th class="px-6 py-3.5 text-center">Satuan</th>
                        <th class="px-6 py-3.5 text-right font-bold text-indigo-600">Kuantitas Terkirim</th>
                        <th class="px-6 py-3.5 text-right">Harga Pokok (HPP)</th>
                        <th class="px-6 py-3.5 text-right">Subtotal HPP</th>
                        <th class="px-6 py-3.5">Catatan Item</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($deliveryOrder->items as $row)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $row->item->name ?? '-' }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $row->item->code ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-medium text-slate-600">
                                {{ $row->item->unit->symbol ?? 'Pcs' }}
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold text-indigo-600 text-sm">
                                {{ number_format($row->quantity, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold">
                                Rp {{ number_format($row->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($row->subtotal_cogs, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $row->notes ?? '-' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200/80 font-bold text-slate-800">
                    <tr>
                        <td colspan="4" class="px-6 py-3.5 text-right uppercase text-xs text-slate-500">Total HPP Barang Keluar:</td>
                        <td class="px-6 py-3.5 text-right font-black text-indigo-700 text-sm">Rp {{ number_format($deliveryOrder->total_cogs_amount, 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Jurnal Akuntansi Double Entry Otomatis (Accurate V2 HPP) -->
    @if($deliveryOrder->journalEntry)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-book-journal-whills text-indigo-600"></i>
                    <h3 class="font-extrabold text-slate-900 text-sm">Jurnal Akuntansi Pengakuan HPP Otomatis</h3>
                </div>
                <span class="font-mono font-bold text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                    {{ $deliveryOrder->journalEntry->entry_number }}
                </span>
            </div>

            <div class="border border-slate-100 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs text-slate-700">
                    <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Akun GL</th>
                            <th class="px-4 py-2.5">Deskripsi / Memo</th>
                            <th class="px-4 py-2.5 text-right">Debit</th>
                            <th class="px-4 py-2.5 text-right">Kredit</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        @foreach($deliveryOrder->journalEntry->items as $jItem)
                            <tr>
                                <td class="px-4 py-2.5 font-bold {{ $jItem->debit > 0 ? 'text-slate-900' : 'text-slate-700 pl-8' }}">
                                    {{ $jItem->account->code ?? '' }} - {{ $jItem->account->name ?? '' }}
                                </td>
                                <td class="px-4 py-2.5 font-sans text-slate-500">{{ $jItem->memo }}</td>
                                <td class="px-4 py-2.5 text-right font-bold {{ $jItem->debit > 0 ? 'text-indigo-600' : 'text-slate-300' }}">
                                    {{ $jItem->debit > 0 ? 'Rp ' . number_format($jItem->debit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-bold {{ $jItem->credit > 0 ? 'text-slate-900' : 'text-slate-300' }}">
                                    {{ $jItem->credit > 0 ? 'Rp ' . number_format($jItem->credit, 0, ',', '.') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="text-[11px] text-slate-400 mt-2 italic">* Standard Accurate ERP: Persediaan berkurang di Kredit dan Beban Pokok Penjualan bertambah di Debit pada saat pengiriman fisik barang.</p>
        </div>
    @endif

</div>
@endsection
