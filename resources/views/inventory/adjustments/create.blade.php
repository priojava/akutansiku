@extends('layouts.app')

@section('title', 'Form Stock Opname Baru')

@section('content')
<div class="space-y-6" x-data="{
    rows: [],
    availableItems: {{ json_encode($items) }},
    warehouseId: '{{ $selectedWarehouseId }}',
    addItem(item) {
        // Cek jika item sudah ada di tabel
        const exists = this.rows.find(r => r.item_id === item.id);
        if (exists) return;

        // Ambil stok sistem saat ini
        let currentStock = 0;
        if (item.stocks && item.stocks.length > 0) {
            currentStock = parseFloat(item.stocks[0].quantity) || 0;
        }

        this.rows.push({
            item_id: item.id,
            code: item.code,
            name: item.name,
            unit: item.unit ? item.unit.symbol : 'Pcs',
            cost_price: parseFloat(item.cost_price) || 0,
            system_qty: currentStock,
            physical_qty: currentStock,
            notes: ''
        });
    },
    addAllItems() {
        this.availableItems.forEach(item => {
            this.addItem(item);
        });
    },
    removeRow(index) {
        this.rows.splice(index, 1);
    },
    getDifferenceQty(row) {
        return (parseFloat(row.physical_qty) || 0) - (parseFloat(row.system_qty) || 0);
    },
    getDifferenceAmount(row) {
        return this.getDifferenceQty(row) * (parseFloat(row.cost_price) || 0);
    },
    getTotalDifferenceAmount() {
        return this.rows.reduce((sum, r) => sum + this.getDifferenceAmount(r), 0);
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
                <a href="{{ route('inventory.adjustments') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Riwayat Opname">&larr; Kembali ke Riwayat Opname</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Form Penyesuaian Persediaan (Stock Opname)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Koreksi fisik barang dan buat jurnal penyesuaian selisih secara otomatis</p>
        </div>
    </div>

    <form method="POST" action="{{ route('inventory.adjustments.store') }}">
        @csrf

        <!-- Card Dokumen Opname -->
        <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Dokumen Opname <span class="text-rose-500">*</span></label>
                    <input type="text" name="adjustment_number" value="{{ $adjustmentNumber }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Gudang <span class="text-rose-500">*</span></label>
                    <select name="warehouse_id" x-model="warehouseId" onchange="window.location.href='{{ route('inventory.adjustments.create') }}?warehouse_id=' + this.value"
                            class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}" {{ $selectedWarehouseId == $wh->id ? 'selected' : '' }}>
                                {{ $wh->name }} {{ $wh->is_default ? '(Default)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Opname <span class="text-rose-500">*</span></label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Penyesuaian</label>
                    <select name="reason" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="Stock Opname Rutin">Stock Opname Rutin</option>
                        <option value="Kerusakan / Kadaluarsa Fisik">Kerusakan / Kadaluarsa Fisik</option>
                        <option value="Selisih Hitung / Salah Catat">Selisih Hitung / Salah Catat</option>
                        <option value="Hilang / Penyusutan">Hilang / Penyusutan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>

            <!-- Toolbar Pilih Barang -->
            <div class="p-4 bg-slate-50/80 border border-slate-200 rounded-2xl flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center space-x-2">
                    <span class="text-xs font-bold text-slate-700">Pilih Barang untuk Disesuaikan:</span>
                    <select @change="if($event.target.value) { addItem(JSON.parse($event.target.value)); $event.target.value=''; }"
                            class="px-3 py-1.5 bg-white border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">+ Klik & Tambahkan Barang</option>
                        @foreach($items as $itm)
                            <option value="{{ json_encode($itm) }}">{{ $itm->code }} - {{ $itm->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <button type="button" @click="addAllItems()" class="text-xs font-bold text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 border border-blue-200 px-3 py-1.5 rounded-xl transition">
                        <i class="fa-solid fa-layer-group mr-1"></i> Masukkan Semua Barang Gudang Ini
                    </button>
                </div>
            </div>

            <!-- Tabel Baris Barang -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                        <tr>
                            <th class="px-4 py-3.5">Barang</th>
                            <th class="px-4 py-3.5 text-center">Satuan</th>
                            <th class="px-4 py-3.5 text-right">Stok Sistem</th>
                            <th class="px-4 py-3.5 text-right w-36">Stok Fisik Real <span class="text-rose-500">*</span></th>
                            <th class="px-4 py-3.5 text-center">Selisih Kuantitas</th>
                            <th class="px-4 py-3.5 text-right">Selisih Rupiah</th>
                            <th class="px-4 py-3.5">Catatan Item</th>
                            <th class="px-4 py-3.5 text-center w-12">Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="(row, index) in rows" :key="row.item_id">
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-4 py-3">
                                    <input type="hidden" :name="'items[' + index + '][item_id]'" :value="row.item_id">
                                    <div class="font-bold text-slate-800" x-text="row.name"></div>
                                    <div class="font-mono text-[10px] text-slate-400" x-text="row.code"></div>
                                </td>
                                <td class="px-4 py-3 text-center text-slate-500 font-semibold" x-text="row.unit"></td>
                                <td class="px-4 py-3 text-right font-mono font-bold text-slate-700" x-text="row.system_qty"></td>
                                <td class="px-4 py-3 text-right">
                                    <input type="number" step="0.01" :name="'items[' + index + '][physical_qty]'" x-model="row.physical_qty" required
                                           class="w-full text-right px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-center font-bold">
                                    <span :class="getDifferenceQty(row) > 0 ? 'text-emerald-600 bg-emerald-50 border-emerald-200' : (getDifferenceQty(row) < 0 ? 'text-rose-600 bg-rose-50 border-rose-200' : 'text-slate-500 bg-slate-50 border-slate-200')"
                                          class="px-2 py-0.5 rounded border text-[11px]"
                                          x-text="(getDifferenceQty(row) > 0 ? '+' : '') + getDifferenceQty(row)">
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right font-mono font-bold"
                                    :class="getDifferenceAmount(row) > 0 ? 'text-emerald-600' : (getDifferenceAmount(row) < 0 ? 'text-rose-600' : 'text-slate-500')"
                                    x-text="'Rp ' + Math.abs(getDifferenceAmount(row)).toLocaleString('id-ID') + (getDifferenceAmount(row) < 0 ? ' (-)' : '')">
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text" :name="'items[' + index + '][notes]'" x-model="row.notes" placeholder="Contoh: pecah / kadaluarsa"
                                           class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-[11px] focus:bg-white focus:outline-none">
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <button type="button" @click="removeRow(index)" class="text-slate-400 hover:text-rose-600 p-1">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="rows.length === 0">
                            <td colspan="8" class="px-4 py-10 text-center text-slate-400">
                                Belum ada barang dipilih. Gunakan tombol dropdown di atas untuk memasukkan barang.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Ringkasan Finansial & Catatan -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 pt-2">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Catatan Umum / Instruksi Tim Audit</label>
                    <textarea name="notes" rows="3" placeholder="Catatan hasil opname atau berita acara..."
                              class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                </div>
                <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80 flex flex-col justify-between">
                    <div>
                        <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dampak Finansial ke Jurnal Akuntansi</div>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-xs text-slate-600">Total Nilai Selisih Persediaan:</span>
                            <span class="text-base font-black" :class="getTotalDifferenceAmount() >= 0 ? 'text-emerald-600' : 'text-rose-600'"
                                  x-text="'Rp ' + Math.abs(getTotalDifferenceAmount()).toLocaleString('id-ID') + (getTotalDifferenceAmount() < 0 ? ' (Beban Selisih / Kerusakan)' : ' (Surplus Persediaan)')">
                            </span>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500">
                        <span><i class="fa-solid fa-circle-info text-blue-500 mr-1"></i> Jurnal Double-Entry dibuat otomatis saat simpan.</span>
                        <button type="submit" :disabled="rows.length === 0"
                                class="bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold px-6 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition cursor-pointer">
                            Simpan & Update Stok
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>

</div>
@endsection
