@extends('layouts.app')

@section('title', 'Surat Jalan Pengiriman Baru (DO)')

@section('content')
<div class="space-y-6" x-data="{
    rows: [],
    availableItems: {{ json_encode($items) }},
    customerId: '{{ $selectedSo->customer_id ?? '' }}',
    warehouseId: '{{ $selectedSo->warehouse_id ?? '' }}',
    shippingAddress: '{{ addslashes($selectedSo->customer->address ?? '') }}',
    init() {
        @if($selectedSo)
            @foreach($selectedSo->items as $si)
                @php
                    $remain = max(0, (float)$si->quantity - (float)$si->delivered_qty);
                @endphp
                @if($remain > 0)
                    this.rows.push({
                        item_id: {{ $si->item_id }},
                        sales_order_item_id: {{ $si->id }},
                        code: '{{ $si->item->code ?? '' }}',
                        name: '{{ addslashes($si->item->name ?? '') }}',
                        unit: '{{ $si->item->unit->symbol ?? 'Pcs' }}',
                        quantity: {{ $remain }},
                        cost_price: {{ $si->item->cost_price ?? 0 }},
                        notes: ''
                    });
                @endif
            @endforeach
        @endif
    },
    addItem(item) {
        this.rows.push({
            item_id: item.id,
            sales_order_item_id: null,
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
    getTotalCogs() {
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
                <a href="{{ route('sales.delivery_orders') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Surat Jalan">&larr; Kembali ke Daftar DO</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Form Pengiriman Barang (Surat Jalan Baru)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Catat fisik barang yang keluar dari gudang dan dikirim ke pelanggan. Otomatis menjurnal Beban Pokok Penjualan (HPP).</p>
        </div>
    </div>

    <!-- Opsi Tarik dari SO -->
    <div class="bg-indigo-50/70 border border-indigo-200/80 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center space-x-2.5">
            <div class="w-8 h-8 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-xs">
                <i class="fa-solid fa-link"></i>
            </div>
            <div>
                <div class="text-xs font-bold text-indigo-900">Tarik dari Pesanan Penjualan (SO)?</div>
                <div class="text-[11px] text-indigo-700">Pilih SO terbuka agar data pelanggan, gudang asal, dan sisa kuantitas barang otomatis terisi</div>
            </div>
        </div>
        <div class="flex items-center space-x-2">
            <select onchange="if(this.value) window.location.href='{{ route('sales.delivery_orders.create') }}?so_id=' + this.value"
                    class="bg-white border border-indigo-300 text-slate-800 text-xs rounded-xl px-3 py-2 font-medium focus:outline-none">
                <option value="">-- Pilih Nomor SO --</option>
                @foreach($openOrders as $o)
                    <option value="{{ $o->id }}" {{ ($selectedSo->id ?? '') == $o->id ? 'selected' : '' }}>
                        {{ $o->so_number }} &bull; {{ $o->customer->name ?? '-' }} (Rp {{ number_format($o->total_amount, 0) }})
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <form method="POST" action="{{ route('sales.delivery_orders.store') }}">
        @csrf
        @if($selectedSo)
            <input type="hidden" name="sales_order_id" value="{{ $selectedSo->id }}">
        @endif

        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-6">
            <!-- Header Dokumen DO -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Surat Jalan (DO) <span class="text-rose-500">*</span></label>
                    <input type="text" name="do_number" value="{{ $doNumber }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pelanggan / Customer <span class="text-rose-500">*</span></label>
                    <select name="customer_id" x-model="customerId" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Gudang Asal <span class="text-rose-500">*</span></label>
                    <select name="warehouse_id" x-model="warehouseId" required class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Gudang --</option>
                        @foreach($warehouses as $w)
                            <option value="{{ $w->id }}">{{ $w->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pengiriman <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none">
                </div>
            </div>

            <!-- Alamat Kirim & Catatan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Pengiriman Tujuan</label>
                    <textarea name="shipping_address" x-model="shippingAddress" rows="2" placeholder="Alamat lengkap penerima barang..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Tambahan</label>
                    <textarea name="notes" rows="2" placeholder="Instruksi sopir, plat nomor armada, no resi, dll..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-indigo-500 focus:outline-none"></textarea>
                </div>
            </div>

            <!-- Tabel Barang Kirim -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Daftar Barang yang Dikirimkan</h3>
                    <span class="text-[11px] text-slate-500">Stok gudang akan berkurang seketika dokumen ini disimpan</span>
                </div>

                <div class="border border-slate-200 rounded-2xl overflow-hidden">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                            <tr>
                                <th class="px-4 py-3">Barang / SKU</th>
                                <th class="px-4 py-3 text-center">Satuan</th>
                                <th class="px-4 py-3 text-right">Kuantitas Kirim</th>
                                <th class="px-4 py-3 text-right">HPP Satuan</th>
                                <th class="px-4 py-3 text-right">Estimasi HPP Total</th>
                                <th class="px-4 py-3">Catatan Item</th>
                                <th class="px-4 py-3 text-center w-12">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <template x-for="(row, index) in rows" :key="index">
                                <tr class="hover:bg-slate-50/50">
                                    <td class="px-4 py-2.5">
                                        <input type="hidden" :name="'items[' + index + '][item_id]'" :value="row.item_id">
                                        <input type="hidden" :name="'items[' + index + '][sales_order_item_id]'" :value="row.sales_order_item_id">
                                        <div class="font-bold text-slate-900" x-text="row.name"></div>
                                        <div class="text-[10px] text-slate-400 font-mono" x-text="row.code"></div>
                                    </td>
                                    <td class="px-4 py-2.5 text-center text-slate-600" x-text="row.unit"></td>
                                    <td class="px-4 py-2.5 text-right">
                                        <input type="number" step="any" min="0.01" required
                                               :name="'items[' + index + '][quantity]'"
                                               x-model="row.quantity"
                                               class="w-24 text-right px-2 py-1 bg-white border border-slate-300 rounded-lg text-xs font-bold text-indigo-600 focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-medium text-slate-600">
                                        Rp <span x-text="Number(row.cost_price).toLocaleString('id-ID')"></span>
                                    </td>
                                    <td class="px-4 py-2.5 text-right font-bold text-slate-900">
                                        Rp <span x-text="(Number(row.quantity || 0) * Number(row.cost_price || 0)).toLocaleString('id-ID')"></span>
                                    </td>
                                    <td class="px-4 py-2.5">
                                        <input type="text" :name="'items[' + index + '][notes]'" x-model="row.notes" placeholder="Batch / SN / Memo" class="w-full px-2 py-1 bg-white border border-slate-200 rounded-lg text-xs">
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
                                    Belum ada barang yang dimasukkan. Pilih dari katalog barang di bawah atau tarik dari Pesanan SO.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Live Quick Add Barang Manual jika tanpa SO -->
                <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">+ Tambah Barang Lain ke Surat Jalan:</label>
                    <div class="flex flex-wrap items-center gap-2">
                        <select id="quickItemSelect" class="flex-1 min-w-[200px] text-xs px-3 py-2 bg-white border border-slate-300 rounded-xl focus:outline-none">
                            <option value="">-- Pilih Barang dari Master --</option>
                            <template x-for="item in availableItems" :key="item.id">
                                <option :value="item.id" x-text="item.name + ' (' + item.code + ') - Biaya: Rp ' + Number(item.cost_price).toLocaleString('id-ID')"></option>
                            </template>
                        </select>
                        <button type="button" @click="
                            const sel = document.getElementById('quickItemSelect');
                            const found = availableItems.find(i => i.id == sel.value);
                            if(found) { addItem(found); sel.value = ''; }
                        " class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-xl transition">
                            Tambah Barang
                        </button>
                    </div>
                </div>
            </div>

            <!-- Footer Estimasi Jurnal Otomatis -->
            <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs text-indigo-900">
                    <div class="font-bold flex items-center space-x-1.5">
                        <i class="fa-solid fa-calculator text-indigo-600"></i>
                        <span>Jurnal Otomatis Accurate V2 (Double Entry HPP)</span>
                    </div>
                    <div class="text-[11px] text-indigo-700 mt-0.5">
                        [D] Beban Pokok Penjualan (HPP) / [K] Persediaan Barang Senilai Total HPP
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-[10px] uppercase font-bold text-slate-400">Total HPP Barang Keluar</div>
                    <div class="text-base font-black text-indigo-700">Rp <span x-text="getTotalCogs().toLocaleString('id-ID')"></span></div>
                </div>
            </div>

            <!-- Tombol Submit -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('sales.delivery_orders') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-6 py-2.5 rounded-xl shadow-md shadow-indigo-500/20 transition flex items-center space-x-2">
                    <i class="fa-solid fa-truck-fast"></i>
                    <span>Simpan & Terbitkan Surat Jalan</span>
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
