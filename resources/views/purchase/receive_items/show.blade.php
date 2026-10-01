@extends('layouts.app')

@section('title', 'Detail Penerimaan ' . $receiveItem->ri_number)

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('purchase.receive_items') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Penerimaan Barang">&larr; Kembali ke Daftar RI</a>
            </div>
            <div class="flex items-center space-x-3 mt-1">
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $receiveItem->ri_number }}</h1>
                @if($receiveItem->status === 'invoiced')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-800 border border-blue-200">
                        Sudah Difakturkan
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 border border-amber-200">
                        Menunggu Faktur Tagihan
                    </span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Tanggal Masuk: {{ date('d M Y', strtotime($receiveItem->date)) }} &bull; Petugas Penerima: {{ $receiveItem->creator->name ?? 'System' }}</p>
        </div>
        <div class="flex items-center space-x-2">
            @if($receiveItem->status !== 'invoiced')
                <a href="{{ route('purchase.invoices.create', ['ri_id' => $receiveItem->id]) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition flex items-center space-x-1.5 cursor-pointer open-in-tab" data-tab-title="Faktur: {{ $receiveItem->ri_number }}">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>+ Buat Faktur Tagihan (Bill)</span>
                </a>
            @endif
            <button onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Bukti Penerimaan</span>
            </button>
        </div>
    </div>

    <!-- Info Vendor, Gudang & Surat Jalan -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Pemasok / Vendor</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $receiveItem->vendor->name ?? '-' }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $receiveItem->vendor->phone ?? '-' }}</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Gudang Penerima</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $receiveItem->warehouse->name ?? '-' }}</div>
            <div class="text-xs text-slate-500 mt-1">Kode: {{ $receiveItem->warehouse->code ?? '-' }}</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Surat Jalan & PO</div>
            <div class="text-sm font-extrabold text-slate-900 mt-1">SJ: {{ $receiveItem->delivery_order_number ?? '-' }}</div>
            <div class="text-xs text-slate-500 mt-1">
                @if($receiveItem->purchaseOrder)
                    PO: <a href="{{ route('purchase.orders.show', $receiveItem->purchaseOrder->id) }}" class="text-blue-600 hover:underline open-in-tab">{{ $receiveItem->purchaseOrder->po_number }}</a>
                @else
                    PO: Tanpa PO
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Barang yang Diterima -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">Fisik Barang yang Telah Masuk Gudang</h3>
            <span class="text-xs text-slate-400">{{ $receiveItem->items->count() }} Item</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Nama Barang / SKU</th>
                        <th class="px-6 py-3.5 text-center">Satuan</th>
                        <th class="px-6 py-3.5 text-right font-bold text-emerald-600">Kuantitas Diterima</th>
                        <th class="px-6 py-3.5 text-right">Harga Pokok (HPP)</th>
                        <th class="px-6 py-3.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($receiveItem->items as $row)
                        <tr class="hover:bg-slate-50/50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-900">{{ $row->item->name ?? '-' }}</div>
                                <div class="font-mono text-[10px] text-slate-400">{{ $row->item->code ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-medium text-slate-600">
                                {{ $row->item->unit->symbol ?? 'Pcs' }}
                            </td>
                            <td class="px-6 py-4 text-right font-extrabold text-emerald-600 text-sm">
                                +{{ number_format($row->quantity, 0) }}
                            </td>
                            <td class="px-6 py-4 text-right font-semibold">
                                Rp {{ number_format($row->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($row->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200/80 font-bold text-slate-800">
                    <tr>
                        <td colspan="4" class="px-6 py-3.5 text-right uppercase text-xs text-slate-500">Total Nilai Persediaan Masuk:</td>
                        <td class="px-6 py-3.5 text-right font-black text-emerald-600 text-sm">Rp {{ number_format($receiveItem->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Jurnal Akuntansi Double Entry Otomatis -->
    @if($receiveItem->journalEntry)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-book-journal-whills text-emerald-600"></i>
                    <h3 class="font-extrabold text-slate-900 text-sm">Jurnal Akuntansi Otomatis (Double Entry)</h3>
                </div>
                <span class="font-mono font-bold text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                    {{ $receiveItem->journalEntry->entry_number }}
                </span>
            </div>

            <div class="border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="px-4 py-2.5">Kode & Nama Akun Perkiraan</th>
                            <th class="px-4 py-2.5 text-right text-emerald-600">Debit (Rp)</th>
                            <th class="px-4 py-2.5 text-right text-rose-600">Kredit (Rp)</th>
                            <th class="px-4 py-2.5">Keterangan Baris</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($receiveItem->journalEntry->items as $ji)
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-slate-800">
                                    <span class="font-mono text-slate-500">{{ $ji->account->code ?? '' }}</span> &bull; {{ $ji->account->name ?? '' }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold {{ $ji->debit > 0 ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $ji->debit > 0 ? number_format($ji->debit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold {{ $ji->credit > 0 ? 'text-slate-900' : 'text-slate-400' }}">
                                    {{ $ji->credit > 0 ? number_format($ji->credit, 0, ',', '.') : '-' }}
                                </td>
                                <td class="px-4 py-2.5 text-slate-500 text-[11px]">{{ $ji->memo ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="text-[11px] text-slate-400 mt-2 italic">
                *Akun Hutang Belum Ditagih akan otomatis dibalik dan ditutup saat Faktur Pembelian (Bill) dibuat.
            </div>
        </div>
    @endif

</div>
@endsection
