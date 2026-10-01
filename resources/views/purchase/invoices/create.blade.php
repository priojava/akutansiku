@extends('layouts.app')

@section('title', 'Buat Faktur Pembelian (Bill)')

@section('content')
<div class="space-y-6" x-data="{
    rows: [],
    availableItems: {{ json_encode($items) }},
    availableTaxes: {{ json_encode($taxes) }},
    selectedTaxId: '',
    discountAmount: 0,
    vendorId: '{{ $selectedRi->vendor_id ?? '' }}',
    warehouseId: '{{ $selectedRi->warehouse_id ?? '' }}',
    init() {
        @if($selectedRi)
            @foreach($selectedRi->items as $riItem)
                this.rows.push({
                    item_id: {{ $riItem->item_id }},
                    code: '{{ $riItem->item->code ?? '' }}',
                    name: '{{ addslashes($riItem->item->name ?? '') }}',
                    unit: '{{ $riItem->item->unit->symbol ?? 'Pcs' }}',
                    quantity: {{ $riItem->quantity }},
                    unit_price: {{ $riItem->cost_price }},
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
            unit_price: parseFloat(item.cost_price) || 0,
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
                <a href="{{ route('purchase.invoices') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Faktur Pembelian">&larr; Kembali ke Daftar Faktur</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Buat Faktur Pembelian (Tagihan Vendor)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Catat tagihan invoice resmi dari pemasok untuk mengakui hutang usaha dan klaim PPN Masukan</p>
        </div>
    </div>

    <!-- Opsi Tarik dari Penerimaan Barang (RI) -->
    <div class="bg-indigo-50/70 border border-indigo-200/80 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-xs">
                <i class="fa-solid fa-file-lines"></i>
            </div>
            <div>
                <div class="text-xs font-bold text-indigo-900">Tarik dari Penerimaan Barang (RI)?</div>
                <div class="text-[11px] text-indigo-700">Pilih dokumen penerimaan barang gudang untuk menutup akun Hutang Belum Ditagih</div>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <select onchange="if(this.value) window.location.href='{{ route('purchase.invoices.create') }}?ri_id=' + this.value"
                    class="bg-white border border-indigo-300 text-slate-800 text-xs rounded-xl px-3 py-2 font-medium focus:outline-none">
                <option value="">-- Pilih Dokumen Penerimaan (RI) --</option>
                @foreach($uninvoicedRis as $ri)
                    <option value="{{ $ri->id }}" {{ ($selectedRi->id ?? '') == $ri->id ? 'selected' : '' }}>
                        {{ $ri->ri_number }} &bull; {{ $ri->vendor->name ?? '-' }} ({{ date('d/m/Y', strtotime($ri->date)) }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <form method="POST" action="{{ route('purchase.invoices.store') }}">
        @csrf
        @if($selectedRi)
            <input type="hidden" name="receive_item_id" value="{{ $selectedRi->id }}">
            <input type="hidden" name="purchase_order_id" value="{{ $selectedRi->purchase_order_id }}">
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
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Faktur Asli Supplier</label>
                    <input type="text" name="vendor_invoice_number" placeholder="Contoh: INV-2026/0998"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pemasok / Vendor <span class="text-rose-500">*</span></label>
                    <select name="vendor_id" x-model="vendorId" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih Vendor --</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}">{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gudang Penyimpanan <span class="text-rose-500">*</span></label>
                    <select name="warehouse_id" x-model="warehouseId" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }} {{ $wh->is_default ? '(Default)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Faktur <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Syarat Pembayaran (Termin)</label>
                    <select name="payment_term" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Net 30">Net 30 Hari</option>
                        <option value="Net 15">Net 15 Hari</option>
                        <option value="Net 60">Net 60 Hari</option>
                        <option value="COD">COD (Bayar Tunai)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Jatuh Tempo</label>
                    <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <!-- Toolbar Tambah Barang -->
            <div class="p-4 bg-slate-50/80 border border-slate-200 rounded-2xl flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold text-slate-700">Barang Faktur:</span>
                    <select @change="if($event.target.value) { addItem(JSON.parse($event.target.value)); $event.target.value=''; }"
                            class="px-3 py-1.5 bg-white border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">+ Tambahkan Barang ke Faktur</option>
                        @foreach($items as $itm)
                            <option value="{{ json_encode($itm) }}">{{ $itm->code }} - {{ $itm->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tabel Baris Barang Faktur -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                        <tr>
                            <th class="px-4 py-3.5">Nama Barang / SKU</th>
                            <th class="px-4 py-3.5 text-center">Satuan</th>
                            <th class="px-4 py-3.5 text-right w-28">Kuantitas</th>
                            <th class="px-4 py-3.5 text-right w-36">Harga Satuan (Rp)</th>
                            <th class="px-4 py-3.5 text-right w-24">Diskon (%)</th>
                            <th class="px-4 py-3.5 text-right">Subtotal</th>
                            <th class="px-4 py-3.5 text-center w-12">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(row, index) in rows" :key="index">
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-4 py-3">
                                    <input type="hidden" :name="'items[' + index + '][item_id]'" :value="row.item_id">
                                    <div class="font-bold text-slate-800" x-text="row.name"></div>
                                    <div class="font-mono text-[10px] text-slate-400" x-text="row.code"></div>
                                </td>
                                <td class="px-4 py-3 text-center text-slate-500 font-semibold" x-text="row.unit"></td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][quantity]'" x-model="row.quantity" required
                                           class="w-full text-right px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" step="0.01" min="0" :name="'items[' + index + '][unit_price]'" x-model="row.unit_price" required
                                           class="w-full text-right px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" step="0.1" min="0" max="100" :name="'items[' + index + '][discount_percent]'" x-model="row.discount_percent"
                                           class="w-full text-right px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-slate-900"
                                    x-text="'Rp ' + getRowSubtotal(row).toLocaleString('id-ID')">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" @click="removeRow(index)" class="text-slate-400 hover:text-rose-600 p-1">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="rows.length === 0">
                            <td colspan="7" class="px-4 py-10 text-center text-slate-400">
                                Belum ada barang dipilih. Silakan pilih RI di atas atau tambahkan barang.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan Finansial, Diskon & PPN -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tagihan / Keterangan Pembayaran</label>
                    <textarea name="notes" rows="3" placeholder="Informasi no rekening vendor atau keterangan faktur..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                </div>

                <div class="bg-slate-50 rounded-2xl p-5 border border-slate-200/80 space-y-3">
                    <div class="flex items-center justify-between text-xs text-slate-600">
                        <span>Subtotal Tagihan:</span>
                        <span class="font-bold text-slate-800" x-text="'Rp ' + getSubtotal().toLocaleString('id-ID')"></span>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-600">
                        <span>Potongan Diskon (Rp):</span>
                        <div class="w-36">
                            <input type="number" step="0.01" name="discount_amount" x-model="discountAmount"
                                   class="w-full text-right px-2.5 py-1 bg-white border border-slate-300 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs text-slate-600">
                        <span>Pajak Masukan (PPN):</span>
                        <div class="flex items-center space-x-2">
                            <select name="tax_id" x-model="selectedTaxId" class="px-2 py-1 bg-white border border-slate-300 rounded-lg text-xs font-medium focus:outline-none">
                                <option value="">Tanpa PPN (0%)</option>
                                @foreach($taxes as $t)
                                    <option value="{{ $t->id }}">{{ $t->name }} ({{ $t->rate }}%)</option>
                                @endforeach
                            </select>
                            <span class="font-bold text-slate-800 text-xs min-w-[70px] text-right" x-text="'Rp ' + getTaxAmount().toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-sm font-extrabold text-slate-900">Total Hutang Diakui:</span>
                        <span class="text-lg font-black text-rose-600" x-text="'Rp ' + getTotalAmount().toLocaleString('id-ID')"></span>
                    </div>

                    <div class="pt-3 flex items-center justify-end space-x-2">
                        <a href="{{ route('purchase.invoices') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-100">Batal</a>
                        <button type="submit" :disabled="rows.length === 0"
                                class="bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition cursor-pointer">
                            Simpan Faktur (Akui Hutang)
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
