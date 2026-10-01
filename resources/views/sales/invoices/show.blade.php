@extends('layouts.app')

@section('title', 'Detail Faktur ' . $invoice->invoice_number)

@section('content')
<div class="space-y-6" x-data="{
    receiptModalOpen: false,
    amountReceived: {{ $invoice->remaining_amount }},
    discountGiven: 0
}">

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
                <a href="{{ route('sales.invoices') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Faktur Penjualan">&larr; Kembali ke Daftar Faktur</a>
            </div>
            <div class="flex items-center space-x-3 mt-1">
                <h1 class="text-xl sm:text-2xl font-black text-slate-900">{{ $invoice->invoice_number }}</h1>
                @php
                    $statusBadge = match($invoice->status) {
                        'unpaid' => 'bg-rose-50 text-rose-800 border-rose-200',
                        'partially_paid' => 'bg-amber-50 text-amber-800 border-amber-200',
                        'paid' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                    $statusLabel = match($invoice->status) {
                        'unpaid' => 'Belum Lunas',
                        'partially_paid' => 'Sebagian Dibayar',
                        'paid' => 'Lunas',
                        default => 'Batal',
                    };
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusBadge }}">
                    {{ $statusLabel }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-0.5">Tanggal Faktur: {{ date('d M Y', strtotime($invoice->date)) }} &bull; Termin: {{ $invoice->payment_term }} &bull; Jatuh Tempo: {{ $invoice->due_date ? date('d M Y', strtotime($invoice->due_date)) : '-' }}</p>
        </div>
        <div class="flex items-center space-x-2">
            @if($invoice->remaining_amount > 0)
                <button type="button" @click="receiptModalOpen = true" class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5 cursor-pointer">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    <span>+ Catat Penerimaan Kas (Pelunasan)</span>
                </button>
            @endif
            <button onclick="window.print()" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-print"></i>
                <span>Cetak Faktur</span>
            </button>
        </div>
    </div>

    <!-- Ringkasan Saldo Piutang Faktur -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Tagihan Faktur</div>
            <div class="text-xl font-black text-slate-900 mt-1">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Termasuk PPN & potongan diskon</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sudah Diterima (Kas Masuk)</div>
            <div class="text-xl font-black text-emerald-600 mt-1">Rp {{ number_format($invoice->paid_amount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Total uang pelunasan pelanggan</div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sisa Piutang Belum Tertagih</div>
            <div class="text-xl font-black text-rose-600 mt-1">Rp {{ number_format($invoice->remaining_amount, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Saldo tagihan yang masih terbuka</div>
        </div>
    </div>

    <!-- Info Pelanggan & Dokumen Asal -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Informasi Pelanggan (Customer)</div>
            <div class="text-base font-extrabold text-slate-900 mt-1">{{ $invoice->customer->name ?? '-' }}</div>
            <div class="text-xs text-slate-600 mt-1 space-y-0.5">
                <div><i class="fa-solid fa-phone text-slate-400 w-4"></i> {{ $invoice->customer->phone ?? '-' }}</div>
                <div><i class="fa-solid fa-envelope text-slate-400 w-4"></i> {{ $invoice->customer->email ?? '-' }}</div>
                <div><i class="fa-solid fa-location-dot text-slate-400 w-4"></i> {{ $invoice->customer->address ?? '-' }}</div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-xs">
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Referensi Dokumen & Gudang</div>
            <div class="text-xs text-slate-700 mt-1 space-y-1">
                <div>
                    <span class="text-slate-400">Surat Jalan (DO):</span>
                    @if($invoice->deliveryOrder)
                        <a href="{{ route('sales.delivery_orders.show', $invoice->deliveryOrder->id) }}" class="font-bold text-indigo-600 hover:underline open-in-tab ml-1">
                            {{ $invoice->deliveryOrder->do_number }}
                        </a>
                    @else
                        <span class="italic text-slate-400 ml-1">Langsung (Tanpa DO)</span>
                    @endif
                </div>
                <div>
                    <span class="text-slate-400">Pesanan SO:</span>
                    @if($invoice->salesOrder)
                        <a href="{{ route('sales.orders.show', $invoice->salesOrder->id) }}" class="font-bold text-blue-600 hover:underline open-in-tab ml-1">
                            {{ $invoice->salesOrder->so_number }}
                        </a>
                    @else
                        <span class="italic text-slate-400 ml-1">-</span>
                    @endif
                </div>
                <div>
                    <span class="text-slate-400">Gudang / Lokasi:</span>
                    <span class="font-semibold text-slate-800 ml-1">{{ $invoice->warehouse->name ?? '-' }}</span>
                </div>
                @if($invoice->notes)
                    <div class="pt-2 border-t border-slate-100 italic text-slate-500">
                        "{{ $invoice->notes }}"
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Rincian Barang yang Ditagihkan -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-sm">Rincian Barang / Jasa yang Ditagihkan</h3>
            <span class="text-xs text-slate-400">{{ $invoice->items->count() }} Baris Item</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-3.5">Nama Barang / SKU</th>
                        <th class="px-6 py-3.5 text-center">Satuan</th>
                        <th class="px-6 py-3.5 text-right">Kuantitas</th>
                        <th class="px-6 py-3.5 text-right">Harga Jual Satuan</th>
                        <th class="px-6 py-3.5 text-right">Diskon (%)</th>
                        <th class="px-6 py-3.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($invoice->items as $row)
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
                            <td class="px-6 py-4 text-right font-semibold">
                                Rp {{ number_format($row->unit_price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 text-right text-slate-500">
                                {{ $row->discount_percent > 0 ? $row->discount_percent . '%' : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right font-bold text-slate-900">
                                Rp {{ number_format($row->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-slate-50 border-t border-slate-200/80 font-bold text-slate-800">
                    <tr>
                        <td colspan="5" class="px-6 py-3 text-right uppercase text-[10px] text-slate-500">Subtotal:</td>
                        <td class="px-6 py-3 text-right">Rp {{ number_format($invoice->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @if($invoice->discount_amount > 0)
                        <tr>
                            <td colspan="5" class="px-6 py-2 text-right uppercase text-[10px] text-slate-500">Diskon Global:</td>
                            <td class="px-6 py-2 text-right text-rose-600">- Rp {{ number_format($invoice->discount_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    @if($invoice->tax_amount > 0)
                        <tr>
                            <td colspan="5" class="px-6 py-2 text-right uppercase text-[10px] text-slate-500">PPN Keluaran:</td>
                            <td class="px-6 py-2 text-right text-slate-700">+ Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                    <tr class="border-t border-slate-200 text-sm">
                        <td colspan="5" class="px-6 py-4 text-right font-black uppercase text-xs text-slate-900">Total Piutang Faktur:</td>
                        <td class="px-6 py-4 text-right font-black text-blue-700">Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Riwayat Penerimaan Pembayaran Pelanggan -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-extrabold text-slate-900 text-sm">Riwayat Pelunasan Piutang dari Pelanggan</h3>
            @if($invoice->remaining_amount > 0)
                <button type="button" @click="receiptModalOpen = true" class="text-xs font-bold text-emerald-600 hover:text-emerald-800 bg-emerald-50 px-3 py-1.5 rounded-xl border border-emerald-200 transition">
                    + Terima Kas Lagi
                </button>
            @endif
        </div>
        @if($invoice->receipts->count() > 0)
            <div class="divide-y divide-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
                @foreach($invoice->receipts as $rc)
                    <div class="p-4 flex items-center justify-between hover:bg-slate-50/80 transition">
                        <div>
                            <div class="font-mono font-bold text-slate-900 text-xs">{{ $rc->receipt_number }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5">
                                {{ date('d M Y', strtotime($rc->date)) }} &bull; Masuk ke: {{ $rc->account->name ?? 'Kas' }}
                                @if($rc->discount_given > 0)
                                    &bull; Diskon Pelunasan: Rp {{ number_format($rc->discount_given, 0, ',', '.') }}
                                @endif
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="font-black text-emerald-600 text-sm">Rp {{ number_format($rc->amount_received, 0, ',', '.') }}</div>
                            <div class="text-[10px] text-slate-400">Petugas: {{ $rc->creator->name ?? 'Kasir' }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 text-center text-slate-400 text-xs">
                Belum ada catatan penerimaan uang kas/bank untuk faktur ini.
            </div>
        @endif
    </div>

    <!-- Jurnal Akuntansi Double Entry Pengakuan Piutang & Penjualan -->
    @if($invoice->journalEntry)
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <i class="fa-solid fa-book-journal-whills text-blue-600"></i>
                    <h3 class="font-extrabold text-slate-900 text-sm">Jurnal Pengakuan Piutang & Penjualan (Double Entry)</h3>
                </div>
                <span class="font-mono font-bold text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg">
                    {{ $invoice->journalEntry->entry_number }}
                </span>
            </div>

            <div class="border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] font-bold">
                        <tr>
                            <th class="px-4 py-2.5">Kode & Nama Akun Perkiraan</th>
                            <th class="px-4 py-2.5 text-right text-blue-600">Debit (Rp)</th>
                            <th class="px-4 py-2.5 text-right text-slate-700">Kredit (Rp)</th>
                            <th class="px-4 py-2.5">Keterangan Baris</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($invoice->journalEntry->items as $ji)
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-slate-800">
                                    <span class="font-mono text-slate-500">{{ $ji->account->code ?? '' }}</span> &bull; {{ $ji->account->name ?? '' }}
                                </td>
                                <td class="px-4 py-2.5 text-right font-mono font-bold {{ $ji->debit > 0 ? 'text-blue-700' : 'text-slate-400' }}">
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
        </div>
    @endif

    <!-- MODAL PENERIMAAN KAS PELUNASAN PIUTANG -->
    <div x-show="receiptModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="receiptModalOpen = false"></div>
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl relative z-10 border border-slate-200">
                <form method="POST" action="{{ route('sales.receipts.store') }}">
                    @csrf
                    <input type="hidden" name="sales_invoice_id" value="{{ $invoice->id }}">

                    <div class="flex items-center space-x-3 mb-4">
                        <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center font-bold">
                            <i class="fa-solid fa-money-bill-wave"></i>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-slate-900 text-sm sm:text-base">Penerimaan Kas / Pelunasan Piutang</h3>
                            <p class="text-[11px] text-slate-400">Faktur: {{ $invoice->invoice_number }} &bull; Sisa: Rp {{ number_format($invoice->remaining_amount, 0) }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Terima Uang <span class="text-rose-500">*</span></label>
                            <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Akun Kas / Bank Tujuan <span class="text-rose-500">*</span></label>
                            <select name="account_id" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <option value="">-- Pilih Akun Kas / Bank Masuk --</option>
                                @foreach($cashAccounts as $acc)
                                    <option value="{{ $acc->id }}">{{ $acc->code }} - {{ $acc->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                            <select name="payment_method_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <option value="">Transfer Bank / Manual Cash</option>
                                @foreach($paymentMethods as $pm)
                                    <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Diterima (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" step="any" min="0.01" max="{{ $invoice->remaining_amount }}" name="amount_received" x-model="amountReceived" required
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-emerald-700 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Diskon / Potongan Pelunasan (Rp)</label>
                                <input type="number" step="any" min="0" name="discount_given" x-model="discountGiven"
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-semibold focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Penerimaan</label>
                            <textarea name="notes" rows="2" placeholder="Nomor bukti transfer, keterangan bank, dll..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="flex items-center justify-end space-x-2.5 mt-6 pt-4 border-t border-slate-100">
                        <button type="button" @click="receiptModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 transition">
                            Batal
                        </button>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-check"></i>
                            <span>Konfirmasi & Simpan Pembayaran</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
