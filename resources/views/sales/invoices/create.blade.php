@extends('layouts.app')

@section('title', 'Buat Faktur Penjualan (Sales Invoice)')

@section('content')
<div class="space-y-6" x-data="{
    rows: [],
    availableItems: {{ json_encode($items) }},
    availableTaxes: {{ json_encode($taxes) }},
    selectedTaxId: '',
    discountAmount: 0,
    customerId: '{{ $selectedDo->customer_id ?? '' }}',
    warehouseId: '{{ $selectedDo->warehouse_id ?? '' }}',
    init() {
        @if($selectedDo)
            @foreach($selectedDo->items as $doItem)
                this.rows.push({
                    item_id: {{ $doItem->item_id }},
                    code: '{{ $doItem->item->code ?? '' }}',
                    name: '{{ addslashes($doItem->item->name ?? '') }}',
                    unit: '{{ $doItem->item->unit->symbol ?? 'Pcs' }}',
                    quantity: {{ $doItem->quantity }},
                    unit_price: {{ $doItem->item->selling_price ?? 0 }},
                    discount_percent: 0,
                    notes: ''
                });
            @endforeach
        @endif
    },
    addItem(item) {
        this.rows.push({
            item_id: item.id,
            code: item.code,
            name: item.name,
            unit: item.unit ? item.unit.symbol : 'Pcs',
            quantity: 1,
            unit_price: parseFloat(item.selling_price) || 0,
            discount_percent: 0,
            notes: ''
        });
    },
    removeRow(index) {
        this.rows.splice(index, 1);
    },
    getRowSubtotal(row) {
        const qty = parseFloat(row.quantity) || 0;
        const price = parseFloat(row.unit_price) || 0;
        const disc = parseFloat(row.discount_percent) || 0;
        return (qty * price) * (1 - (disc / 100));
    },
    getSubtotal() {
        return this.rows.reduce((sum, r) => sum + this.getRowSubtotal(r), 0);
    },
    getTaxRate() {
        if (!this.selectedTaxId) return 0;
        const tax = this.availableTaxes.find(t => t.id == this.selectedTaxId);
        return tax ? parseFloat(tax.rate) : 0;
    },
    getTaxAmount() {
        const base = Math.max(0, this.getSubtotal() - (parseFloat(this.discountAmount) || 0));
        return base * (this.getTaxRate() / 100);
    },
    getTotalAmount() {
        const base = Math.max(0, this.getSubtotal() - (parseFloat(this.discountAmount) || 0));
        return base + this.getTaxAmount();
    }
}">

    <!-- Flash Alert -->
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
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Buat Faktur Penjualan (Tagihan Pelanggan)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Terbitkan invoice resmi pelanggan untuk mengakui omset pendapatan, hutang PPN, dan saldo piutang buku besar.</p>
        </div>
    </div>

    <!-- Opsi Tarik dari Surat Jalan (DO) -->
    <div class="bg-blue-50/70 border border-blue-200/80 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center text-xs">
                <i class="fa-solid fa-truck-ramp-box"></i>
            </div>
            <div>
                <div class="text-xs font-bold text-blue-900">Tarik dari Surat Jalan Pengiriman (DO)?</div>
                <div class="text-[11px] text-blue-700">Pilih dokumen surat jalan yang sudah terkirim agar item barang dan kuantitas terisi otomatis</div>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <select onchange="if(this.value) window.location.href='{{ route('sales.invoices.create') }}?do_id=' + this.value"
                    class="bg-white border border-blue-300 text-slate-800 text-xs rounded-xl px-3 py-2 font-medium focus:outline-none">
                <option value="">-- Pilih Dokumen Surat Jalan (DO) --</option>
                @foreach($uninvoicedDos as $do)
                    <option value="{{ $do->id }}" {{ ($selectedDo->id ?? '') == $do->id ? 'selected' : '' }}>
                        {{ $do->do_number }} &bull; {{ $do->customer->name ?? '-' }} ({{ date('d/m/Y', strtotime($do->date)) }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <form method="POST" action="{{ route('sales.invoices.store') }}">
        @csrf
        @if($selectedDo)
            <input type="hidden" name="delivery_order_id" value="{{ $selectedDo->id }}">
            <input type="hidden" name="sales_order_id" value="{{ $selectedDo->sales_order_id }}">
        @endif

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-6">
            <!-- Header Dokumen Faktur -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Faktur Sistem <span class="text-rose-500">*</span></label>
                    <input type="text" name="invoice_number" value="{{ $invoiceNumber }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pelanggan / Customer <span class="text-rose-500">*</span></label>
                    <select name="customer_id" x-model="customerId" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gudang / Lokasi <span class="text-rose-500">*</span></label>
                    <select name="warehouse_id" x-model="warehouseId" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih Gudang --</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Syarat Pembayaran (Termin)</label>
                    <select name="payment_term" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="COD">COD (Tunai saat serah terima)</option>
                        <option value="Net 7">Net 7 Hari</option>
                        <option value="Net 14">Net 14 Hari</option>
                        <option value="Net 30" selected>Net 30 Hari</option>
                        <option value="Net 60">Net 60 Hari</option>
                    </select>
                </div>
            </div>

            <!-- Tanggal Faktur & Jatuh Tempo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Faktur <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Jatuh Tempo Pembayaran</label>
                    <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <!-- Tabel Barang Faktur -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Rincian Item yang Ditagihkan</h3>
                    <span class="text-[11px] text-slate-500">Harga satuan & diskon item dapat disesuaikan</span>
                </div>

                <div class="border border-slate-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                            <tr>
                                <th class="px-4 py-3">Barang / Jasa</th>
                                <th class="px-4 py-3 text-center">Satuan</th>
                                <th class="px-4 py-3 text-right">Kuantitas</th>
                                <th class="px-4 py-3 text-right">Harga Jual Satuan</th>
                                <th class="px-4 py-3 text-right">Diskon %</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                                <th class="px-4 py-3 text-center w-12">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(row, index) in rows" :key="index">
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-2.5">
                                        <input type="hidden" :name="'items[' + index + '][item_id]'" :value="row.item_id">
                                        <div class="font-bold text-slate-900" x-text="row.name"></div>
                                        <div class="text-[10px] text-slate-400 font-mono" x-text="row.code"></div>
                                    </td>
                                    <td class="px-4 py-2.5 text-center text-slate-600" x-text="row.unit"></td>
                                    <td class="px-4 py-2.5 text-right">
                                        <input type="number" step="any" min="0.01" required
                                               :name="'items[' + index + '][quantity]'"
                                               x-model="row.quantity"
                                               class="w-20 text-right px-2 py-1 bg-white border border-slate-300 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    </td>
                                    <td class="px-4 py-2.5 text-right">
                                        <input type="number" step="any" min="0" required
                                               :name="'items[' + index + '][unit_price]'"
                                               x-model="row.unit_price"
                                               class="w-28 text-right px-2 py-1 bg-white border border-slate-300 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    </td>
                                    <td class="px-4 py-2.5 text-right">
                                        <input type="number" step="any" min="0" max="100"
                                               :name="'items[' + index + '][discount_percent]'"
                                               x-model="row.discount_percent"
                                               placeholder="0"
                                               class="w-16 text-right px-2 py-1 bg-white border border-slate-300 rounded-lg text-xs focus:outline-none focus:ring-1 focus:ring-blue-500">
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-bold text-slate-900">
                                        Rp <span x-text="getRowSubtotal(row).toLocaleString('id-ID')"></span>
                                    </td>
                                    <td class="px-4 py-2.5 text-center">
                                        <button type="button" @click="removeRow(index)" class="text-rose-500 hover:text-rose-700 p-1">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="rows.length === 0">
                                <td colspan="7" class="px-4 py-8 text-center text-slate-400">
                                    Belum ada item tagihan. Pilih dari katalog barang atau tarik dari Surat Jalan (DO).
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Live Quick Add Barang Manual jika tanpa DO -->
                <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">+ Tambah Barang / Jasa ke Tagihan:</label>
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="invoiceQuickItemSelect" class="flex-1 min-w-[200px] text-xs px-3 py-2 bg-white border border-slate-300 rounded-xl focus:outline-none">
                            <option value="">-- Pilih Barang dari Master --</option>
                            <template x-for="item in availableItems" :key="item.id">
                                <option :value="item.id" x-text="item.name + ' (' + item.code + ') - Rp ' + Number(item.unit_price).toLocaleString('id-ID')"></option>
                            </template>
                        </select>
                        <button type="button" @click="
                            const sel = document.getElementById('invoiceQuickItemSelect');
                            const found = availableItems.find(i => i.id == sel.value);
                            if(found) { addItem(found); sel.value = ''; }
                        " class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                            Tambah Item
                        </button>
                    </div>
                </div>
            </div>

            <!-- Perhitungan Pajak PPN & Diskon Keseluruhan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100">
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Faktur / Syarat Ketentuan</label>
                        <textarea name="notes" rows="3" placeholder="Informasi rekening pembayaran, garansi, dll..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                    </div>
                </div>

                <div class="bg-slate-50/80 p-5 rounded-3xl border border-slate-200/80 space-y-3 text-xs">
                    <div class="flex justify-between items-center text-slate-600">
                        <span>Subtotal Item:</span>
                        <span class="font-bold text-slate-900">Rp <span x-text="getSubtotal().toLocaleString('id-ID')"></span></span>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Diskon Tambahan (Rp):</span>
                        <input type="number" step="any" min="0" name="discount_amount" x-model="discountAmount"
                               class="w-36 text-right px-2 py-1 bg-white border border-slate-300 rounded-lg text-xs font-semibold focus:outline-none focus:ring-1 focus:ring-blue-500">
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-slate-600">Pajak Pertambahan Nilai (PPN):</span>
                        <select name="tax_id" x-model="selectedTaxId" class="w-40 text-xs px-2 py-1 bg-white border border-slate-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500">
                            <option value="">Tanpa Pajak (0%)</option>
                            <template x-for="tax in availableTaxes" :key="tax.id">
                                <option :value="tax.id" x-text="tax.name + ' (' + tax.rate + '%)'"></option>
                            </template>
                        </select>
                    </div>

                    <div class="flex justify-between items-center text-slate-600" x-show="selectedTaxId">
                        <span>Nilai PPN:</span>
                        <span class="font-semibold text-slate-900">Rp <span x-text="getTaxAmount().toLocaleString('id-ID')"></span></span>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-between items-center text-base font-black text-slate-900">
                        <span>Total Tagihan (Piutang AR):</span>
                        <span class="text-blue-700">Rp <span x-text="getTotalAmount().toLocaleString('id-ID')"></span></span>
                    </div>
                </div>
            </div>

            <!-- Footer Estimasi Jurnal Otomatis -->
            <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-blue-900">
                    <div class="font-bold flex items-center space-x-1.5">
                        <i class="fa-solid fa-calculator text-blue-600"></i>
                        <span>Jurnal Otomatis Double Entry Accurate V2</span>
                    </div>
                    <div class="text-[11px] text-blue-700 mt-0.5">
                        [D] Piutang Usaha (AR) = Total Tagihan &bull; [K] Pendapatan Penjualan = Subtotal Net &bull; [K] PPN Keluaran
                    </div>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('sales.invoices') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-6 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-2">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Terbitkan Faktur Penjualan</span>
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
