@extends('layouts.app')

@section('title', 'Faktur Penjualan #' . $sale->invoice_number)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Action Toolbar (Tidak ikut ter-print) -->
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs print:hidden">
        <div class="flex items-center space-x-2">
            <a href="{{ route('sales.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Riwayat</span>
            </a>
            <a href="{{ route('sales.pos') }}" class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-cash-register"></i>
                <span>+ Buka Kasir</span>
            </a>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('sales.thermal', $sale->id) }}" target="_blank" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white rounded-xl text-xs font-semibold shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Struk Thermal (58/80mm)</span>
            </a>
            <button type="button" onclick="window.print()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-xs transition flex items-center space-x-1.5 cursor-pointer">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Cetak Faktur (A4 / PDF)</span>
            </button>
        </div>
    </div>

    <!-- AREA FAKTUR INVOICE RESMI (Printable) -->
    <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm text-slate-800 print:border-none print:shadow-none print:p-0">
        
        <!-- Header Faktur -->
        <div class="flex flex-wrap justify-between items-start gap-6 pb-8 border-b border-slate-100">
            <div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">{{ $company->name }}</h2>
                @if($company->address)
                    <p class="text-xs text-slate-500 mt-1 max-w-sm">{{ $company->address }}</p>
                @endif
                <div class="flex items-center gap-3 text-[11px] text-slate-500 mt-1.5">
                    @if($company->phone) <span><i class="fa-solid fa-phone text-slate-400 mr-1"></i>{{ $company->phone }}</span> @endif
                    @if($company->email) <span><i class="fa-solid fa-envelope text-slate-400 mr-1"></i>{{ $company->email }}</span> @endif
                </div>
            </div>

            <div class="text-right">
                <span class="text-2xl sm:text-3xl font-black text-blue-600 tracking-wider uppercase block">FAKTUR PENJUALAN</span>
                <span class="font-mono font-bold text-sm text-slate-700 mt-1 block">#{{ $sale->invoice_number }}</span>
                
                <!-- Cap Status -->
                <div class="mt-2 inline-block">
                    @if($sale->payment_status === 'paid')
                        <span class="px-3.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-emerald-100 text-emerald-800 border border-emerald-300">
                            ✓ LUNAS
                        </span>
                    @else
                        <span class="px-3.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-rose-100 text-rose-800 border border-rose-300">
                            BELUM LUNAS
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Info Transaksi & Pelanggan -->
        <div class="grid grid-cols-2 gap-6 py-6 text-xs border-b border-slate-100">
            <div>
                <p class="font-bold text-slate-400 uppercase tracking-wider text-[10px] mb-1">Ditagihkan Kepada:</p>
                <p class="font-extrabold text-slate-900 text-sm">{{ $sale->contact ? $sale->contact->name : 'Pelanggan Umum (Walk-in)' }}</p>
                @if($sale->contact && $sale->contact->phone)
                    <p class="text-slate-500 mt-0.5">{{ $sale->contact->phone }}</p>
                @endif
                @if($sale->contact && $sale->contact->address)
                    <p class="text-slate-500 mt-0.5">{{ $sale->contact->address }}</p>
                @endif
            </div>

            <div class="space-y-1.5 text-right">
                <div class="flex justify-between sm:justify-end gap-4 text-slate-500">
                    <span>Tanggal:</span>
                    <span class="font-bold text-slate-800">{{ $sale->date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between sm:justify-end gap-4 text-slate-500">
                    <span>Metode Bayar:</span>
                    <span class="font-bold text-slate-800 uppercase">{{ $sale->payment_type }}</span>
                </div>
                @if($sale->due_date && $sale->payment_status !== 'paid')
                <div class="flex justify-between sm:justify-end gap-4 text-rose-600 font-bold">
                    <span>Jatuh Tempo:</span>
                    <span>{{ $sale->due_date->format('d M Y') }}</span>
                </div>
                @endif
                @if($sale->creator)
                <div class="flex justify-between sm:justify-end gap-4 text-slate-400 text-[11px]">
                    <span>Kasir / Petugas:</span>
                    <span>{{ $sale->creator->name }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Tabel Item Barang -->
        <div class="py-6">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b-2 border-slate-200 text-slate-400 uppercase tracking-wider font-bold text-[10px]">
                        <th class="py-2.5">No</th>
                        <th class="py-2.5">Deskripsi Produk / Layanan</th>
                        <th class="py-2.5 text-center">Kuantitas</th>
                        <th class="py-2.5 text-right">Harga Satuan</th>
                        <th class="py-2.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($sale->items as $idx => $item)
                    <tr>
                        <td class="py-3 text-slate-400 font-mono">{{ $idx + 1 }}</td>
                        <td class="py-3">
                            <span class="font-bold text-slate-900 block">{{ $item->product_name }}</span>
                            @if($item->product && $item->product->sku)
                                <span class="text-[10px] text-slate-400 font-mono">{{ $item->product->sku }}</span>
                            @endif
                        </td>
                        <td class="py-3 text-center font-mono font-bold text-slate-800">
                            {{ number_format($item->quantity, 0, ',', '.') }} {{ $item->unit }}
                        </td>
                        <td class="py-3 text-right font-mono text-slate-600">
                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="py-3 text-right font-mono font-bold text-slate-900">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total & Summary -->
        <div class="pt-4 border-t-2 border-slate-200 flex flex-wrap justify-between items-start gap-6">
            <div class="text-xs text-slate-500 max-w-xs space-y-1">
                @if($sale->notes)
                    <p class="font-bold text-slate-700">Catatan:</p>
                    <p class="text-slate-500 italic">{{ $sale->notes }}</p>
                @endif
                <p class="pt-2 text-[11px] text-slate-400">Terima kasih atas kepercayaan Anda bertransaksi dengan kami.</p>
            </div>

            <div class="w-full sm:w-72 space-y-2 text-xs">
                <div class="flex justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span class="font-mono font-bold text-slate-800">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
                </div>

                @if($sale->discount_amount > 0)
                <div class="flex justify-between text-rose-600">
                    <span>Diskon</span>
                    <span class="font-mono font-bold">-Rp {{ number_format($sale->discount_amount, 0, ',', '.') }}</span>
                </div>
                @endif

                @if($sale->tax_amount > 0)
                <div class="flex justify-between text-slate-600">
                    <span>Pajak</span>
                    <span class="font-mono font-bold">+Rp {{ number_format($sale->tax_amount, 0, ',', '.') }}</span>
                </div>
                @endif

                <div class="flex justify-between items-baseline pt-2 border-t border-slate-200 text-slate-900">
                    <span class="font-black text-sm">TOTAL TAGIHAN</span>
                    <span class="font-black text-xl text-blue-600 font-mono">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between text-slate-600 pt-1">
                    <span>Jumlah Dibayar</span>
                    <span class="font-mono font-bold text-emerald-700">Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</span>
                </div>

                @if($sale->change_amount > 0)
                <div class="flex justify-between text-slate-500 text-[11px]">
                    <span>Kembalian</span>
                    <span class="font-mono">Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</span>
                </div>
                @endif

                @if($sale->payment_status !== 'paid')
                <div class="flex justify-between text-rose-600 font-extrabold pt-2 border-t border-rose-200 text-sm">
                    <span>SISA PIUTANG</span>
                    <span class="font-mono">Rp {{ number_format($sale->remaining_amount, 0, ',', '.') }}</span>
                </div>
                @endif
            </div>
        </div>

    </div>

</div>
@endsection

