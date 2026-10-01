@extends('layouts.app')

@section('title', 'Penerimaan Barang Baru (RI)')

@section('content')
<div class="space-y-6" x-data="{
    rows: [],
    availableItems: {{ json_encode($items) }},
    vendorId: '{{ $selectedPo->vendor_id ?? '' }}',
    warehouseId: '{{ $selectedPo->warehouse_id ?? '' }}',
    init() {
        @if($selectedPo)
            @foreach($selectedPo->items as $pi)
                @php
                    $remain = max(0, (float)$pi->quantity - (float)$pi->received_qty);
                @endphp
                @if($remain > 0)
                    this.rows.push({
                        item_id: {{ $pi->item_id }},
                        purchase_order_item_id: {{ $pi->id }},
                        code: '{{ $pi->item->code ?? '' }}',
                        name: '{{ addslashes($pi->item->name ?? '') }}',
                        unit: '{{ $pi->item->unit->symbol ?? 'Pcs' }}',
                        quantity: {{ $remain }},
                        cost_price: {{ $pi->unit_price }},
                        notes: ''
                    });
                @endif
            @endforeach
        @endif
    },
    addItem(item) {
        this.rows.push({
            item_id: item.id,
            purchase_order_item_id: null,
            code: item.code,
            name: item.name,
            unit: item.unit ? item.unit.symbol : 'Pcs',
            quantity: 1,
            cost_price: parseFloat(item.cost_price) || 0,
            notes: ''
        });
    },
    removeRow(index) {
        this.rows.splice(index, 1);
    },
    getTotalAmount() {
        return this.rows.reduce((sum, r) => sum + ((parseFloat(r.quantity) || 0) * (parseFloat(r.cost_price) || 0)), 0);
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
                <a href="{{ route('purchase.receive_items') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Penerimaan Barang">&larr; Kembali ke Daftar RI</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Form Penerimaan Barang (RI Baru)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Catat fisik barang yang masuk ke gudang dari pesanan PO atau penerimaan langsung</p>
        </div>
    </div>

    <!-- Opsi Tarik dari PO -->
    <div class="bg-blue-50/70 border border-blue-200/80 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-blue-600 text-white flex items-center justify-center text-xs">
                <i class="fa-solid fa-link"></i>
            </div>
            <div>
                <div class="text-xs font-bold text-blue-900">Tarik dari Pesanan Pembelian (PO)?</div>
                <div class="text-[11px] text-blue-700">Pilih PO terbuka agar data vendor, gudang, dan rincian barang otomatis terisi</div>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <select onchange="if(this.value) window.location.href='{{ route('purchase.receive_items.create') }}?po_id=' + this.value"
                    class="bg-white border border-blue-300 text-slate-800 text-xs rounded-xl px-3 py-2 font-medium focus:outline-none">
                <option value="">-- Pilih Nomor PO --</option>
                @foreach($openOrders as $o)
                    <option value="{{ $o->id }}" {{ ($selectedPo->id ?? '') == $o->id ? 'selected' : '' }}>
                        {{ $o->po_number }} &bull; {{ $o->vendor->name ?? '-' }} (Rp {{ number_format($o->total_amount, 0) }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <form method="POST" action="{{ route('purchase.receive_items.store') }}">
        @csrf
        @if($selectedPo)
            <input type="hidden" name="purchase_order_id" value="{{ $selectedPo->id }}">
        @endif

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-6">
            <!-- Header Dokumen RI -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Dokumen RI <span class="text-rose-500">*</span></label>
                    <input type="text" name="ri_number" value="{{ $riNumber }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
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

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Terima <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Surat Jalan dari Vendor</label>
                    <input type="text" name="delivery_order_number" placeholder="Contoh: DO/SUPPLIER/88219"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Penerima</label>
                    <input type="text" name="notes" placeholder="Kondisi barang, sopir, atau catatan fisik..."
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <!-- Toolbar Tambah Barang -->
            <div class="p-4 bg-slate-50/80 border border-slate-200 rounded-2xl flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold text-slate-700">Tambah Barang Lain:</span>
                    <select @change="if($event.target.value) { addItem(JSON.parse($event.target.value)); $event.target.value=''; }"
                            class="px-3 py-1.5 bg-white border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">+ Klik & Tambahkan Barang</option>
                        @foreach($items as $itm)
                            <option value="{{ json_encode($itm) }}">{{ $itm->code }} - {{ $itm->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Tabel Baris Barang RI -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                        <tr>
                            <th class="px-4 py-3.5">Nama Barang / SKU</th>
                            <th class="px-4 py-3.5 text-center">Satuan</th>
                            <th class="px-4 py-3.5 text-right w-36">Kuantitas Diterima <span class="text-rose-500">*</span></th>
                            <th class="px-4 py-3.5 text-right w-40">Harga Beli Satuan (Rp)</th>
                            <th class="px-4 py-3.5 text-right">Subtotal Nilai</th>
                            <th class="px-4 py-3.5 text-center w-12">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(row, index) in rows" :key="index">
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-4 py-3">
                                    <input type="hidden" :name="'items[' + index + '][item_id]'" :value="row.item_id">
                                    <input type="hidden" :name="'items[' + index + '][purchase_order_item_id]'" :value="row.purchase_order_item_id">
                                    <div class="font-bold text-slate-800" x-text="row.name"></div>
                                    <div class="font-mono text-[10px] text-slate-400" x-text="row.code"></div>
                                </td>
                                <td class="px-4 py-3 text-center text-slate-500 font-semibold" x-text="row.unit"></td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" step="0.01" min="0.01" :name="'items[' + index + '][quantity]'" x-model="row.quantity" required
                                           class="w-full text-right px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold text-emerald-600 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" step="0.01" min="0" :name="'items[' + index + '][cost_price]'" x-model="row.cost_price" required
                                           class="w-full text-right px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-slate-900"
                                    x-text="'Rp ' + ((parseFloat(row.quantity) || 0) * (parseFloat(row.cost_price) || 0)).toLocaleString('id-ID')">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" @click="removeRow(index)" class="text-slate-400 hover:text-rose-600 p-1">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="rows.length === 0">
                            <td colspan="6" class="px-4 py-10 text-center text-slate-400">
                                Belum ada barang dipilih. Silakan pilih PO di atas atau klik tombol "+ Tambah Barang Lain".
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Footer & Jurnal Impact -->
            <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 flex flex-wrap items-center justify-between gap-4">
                <div class="text-xs text-slate-500">
                    <i class="fa-solid fa-circle-check text-emerald-500 mr-1"></i>
                    <span>Stok fisik otomatis bertambah & dijurnal ke <b>Hutang Belum Ditagih</b> saat disimpan.</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <span class="text-xs text-slate-500 block">Total Nilai Barang Masuk:</span>
                        <span class="text-lg font-black text-emerald-600" x-text="'Rp ' + getTotalAmount().toLocaleString('id-ID')"></span>
                    </div>
                    <button type="submit" :disabled="rows.length === 0"
                            class="bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 transition cursor-pointer">
                        Simpan Penerimaan Barang
                    </button>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
