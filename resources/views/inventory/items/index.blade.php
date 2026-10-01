@extends('layouts.app')

@section('title', 'Master Barang & Jasa')

@section('content')
<div class="space-y-6" x-data="{
    createModalOpen: false,
    editModalOpen: false,
    selectedItem: {},
    openEdit(item) {
        this.selectedItem = item;
        this.editModalOpen = true;
    }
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
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">Accurate ERP V2</span>
                <span class="text-xs text-slate-400">&bull;</span>
                <span class="text-xs font-semibold text-slate-500">Pergudangan & Persediaan</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Master Barang & Jasa</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola katalog barang persediaan, non-persediaan, jasa, multi-satuan, dan pemetaan akun HPP</p>
        </div>
        <div class="flex items-center space-x-2.5">
            <a href="{{ route('inventory.stock_card') }}" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Kartu Stok" data-tab-icon="fa-solid fa-clipboard-list">
                <i class="fa-solid fa-clipboard-list text-blue-600"></i>
                <span>Kartu Stok</span>
            </a>
            <a href="{{ route('inventory.adjustments.create') }}" class="bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 text-indigo-700 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 open-in-tab" data-tab-title="Stock Opname" data-tab-icon="fa-solid fa-sliders">
                <i class="fa-solid fa-sliders text-indigo-600"></i>
                <span>Stock Opname</span>
            </a>
            <button type="button" @click="createModalOpen = true" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>+ Tambah Barang</span>
            </button>
        </div>
    </div>

    <!-- 4 KPI Metrics Card -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Total Katalog</span>
                <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-slate-900">{{ number_format($totalItems) }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">{{ $totalInventoryItems }} barang persediaan fisik</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Total Nilai Persediaan</span>
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-emerald-600">Rp {{ number_format($totalStockValue, 0, ',', '.') }}</div>
            <div class="text-[11px] text-slate-400 mt-0.5">Berdasarkan harga pokok / HPP</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Stok Menipis</span>
                <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black {{ $lowStockCount > 0 ? 'text-amber-600' : 'text-slate-900' }}">{{ $lowStockCount }} Item</div>
            <div class="text-[11px] text-slate-400 mt-0.5">&le; batas minimum stok</div>
        </div>

        <div class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-500">Gudang Aktif</span>
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                    <i class="fa-solid fa-warehouse"></i>
                </div>
            </div>
            <div class="mt-2 text-xl font-black text-purple-700">{{ $warehouses->count() }} Lokasi</div>
            <div class="text-[11px] text-slate-400 mt-0.5"><a href="{{ route('inventory.warehouses') }}" class="text-blue-600 hover:underline open-in-tab" data-tab-title="Kelola Gudang">Kelola Multi-Gudang &rarr;</a></div>
        </div>
    </div>

    <!-- Filter & Search Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs">
        <form method="GET" action="{{ route('inventory.items') }}" class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <!-- Filter Tipe -->
                <select name="type" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Tipe</option>
                    <option value="inventory" {{ request('type') == 'inventory' ? 'selected' : '' }}>Persediaan (Barang Fisik)</option>
                    <option value="non_inventory" {{ request('type') == 'non_inventory' ? 'selected' : '' }}>Non-Persediaan (Bahan Operasional)</option>
                    <option value="service" {{ request('type') == 'service' ? 'selected' : '' }}>Jasa / Layanan</option>
                </select>

                <!-- Filter Kategori -->
                <select name="category_id" onchange="this.form.submit()" class="bg-slate-50 border border-slate-300 text-slate-700 text-xs rounded-xl px-3 py-2 font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>

                @if(request()->hasAny(['type', 'category_id', 'search']))
                    <a href="{{ route('inventory.items') }}" class="text-xs text-rose-600 hover:text-rose-800 font-semibold px-2 py-1">
                        <i class="fa-solid fa-rotate-left"></i> Reset Filter
                    </a>
                @endif
            </div>

            <!-- Search Field -->
            <div class="relative w-full sm:w-72">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, SKU, barcode..."
                       class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
            </div>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-5 py-3.5">Kode SKU & Barcode</th>
                        <th class="px-5 py-3.5">Nama Barang / Jasa</th>
                        <th class="px-5 py-3.5">Tipe & Kategori</th>
                        <th class="px-5 py-3.5 text-right">Harga Pokok (HPP)</th>
                        <th class="px-5 py-3.5 text-right">Harga Jual</th>
                        <th class="px-5 py-3.5 text-center">Stok Total</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($items as $item)
                        @php
                            $totalStock = $item->type === 'inventory' ? $item->stocks->sum('quantity') : null;
                            $isLowStock = $item->type === 'inventory' && $item->min_stock > 0 && $totalStock <= $item->min_stock;
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition {{ !$item->is_active ? 'opacity-50 bg-slate-50/40' : '' }}">
                            <td class="px-5 py-4 font-mono font-bold text-slate-900">
                                <div>{{ $item->code }}</div>
                                @if($item->barcode)
                                    <div class="text-[10px] text-slate-400 font-normal flex items-center space-x-1 mt-0.5">
                                        <i class="fa-solid fa-barcode text-[9px]"></i>
                                        <span>{{ $item->barcode }}</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-bold text-slate-800 text-xs">{{ $item->name }}</div>
                                @if($item->description)
                                    <div class="text-[11px] text-slate-400 truncate max-w-xs">{{ $item->description }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center space-x-1.5">
                                    @if($item->type === 'inventory')
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">Persediaan</span>
                                    @elseif($item->type === 'non_inventory')
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Non-Stok</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">Jasa</span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-slate-500 mt-1">
                                    {{ $item->category->name ?? 'Umum' }} &bull; {{ $item->unit->symbol ?? 'Pcs' }}
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right font-semibold text-slate-700">
                                Rp {{ number_format($item->cost_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right font-bold text-emerald-600">
                                Rp {{ number_format($item->selling_price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($item->type === 'inventory')
                                    <div class="font-bold text-xs {{ $isLowStock ? 'text-amber-600' : 'text-slate-800' }}">
                                        {{ number_format($totalStock, 0) }} {{ $item->unit->symbol ?? 'Pcs' }}
                                    </div>
                                    @if($isLowStock)
                                        <span class="inline-block mt-0.5 px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            Menipis (Min {{ number_format($item->min_stock, 0) }})
                                        </span>
                                    @endif
                                @else
                                    <span class="text-slate-400 text-[11px]">&mdash; (Tanpa Stok)</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-center">
                                @if($item->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end space-x-1.5">
                                    @if($item->type === 'inventory')
                                        <a href="{{ route('inventory.stock_card', ['item_id' => $item->id]) }}" 
                                           class="p-1.5 bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 rounded-lg transition open-in-tab" 
                                           title="Kartu Stok" data-tab-title="Kartu: {{ $item->code }}" data-tab-icon="fa-solid fa-clipboard-list">
                                            <i class="fa-solid fa-clipboard-list text-xs"></i>
                                        </a>
                                    @endif
                                    <button type="button" @click="openEdit({{ json_encode($item) }})" 
                                            class="p-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg transition" title="Edit Barang">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>
                                    <form method="POST" action="{{ route('inventory.items.toggle_active', $item->id) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="p-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg transition" title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fa-solid {{ $item->is_active ? 'fa-eye-slash' : 'fa-eye' }} text-xs"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('inventory.items.destroy', $item->id) }}" 
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang ini?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition" title="Hapus Barang">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-400">
                                <i class="fa-solid fa-box-open text-4xl mb-3 text-slate-300"></i>
                                <div class="font-bold text-slate-600 text-sm">Belum ada data barang atau jasa</div>
                                <div class="text-xs text-slate-400 mt-1">Klik tombol "+ Tambah Barang" untuk memasukkan produk pertama Anda.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($items->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $items->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: TAMBAH BARANG BARU -->
    <div x-show="createModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="createModalOpen" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="createModalOpen = false"></div>

            <div x-show="createModalOpen" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 class="inline-block w-full max-w-2xl my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-3xl shadow-2xl border border-slate-200">
                
                <form method="POST" action="{{ route('inventory.items.store') }}">
                    @csrf
                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-2xl bg-blue-600 text-white flex items-center justify-center font-bold shadow-md shadow-blue-500/20">
                                <i class="fa-solid fa-box-archive text-sm"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm sm:text-base">Tambah Barang / Jasa Baru</h3>
                                <p class="text-[11px] text-slate-400">Model Accurate: Item Persediaan, Non-Stok & Jasa</p>
                            </div>
                        </div>
                        <button type="button" @click="createModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl"><i class="fa-solid fa-xmark text-lg"></i></button>
                    </div>

                    <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                        <!-- Tipe Barang -->
                        <div x-data="{ itemType: 'inventory' }">
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe Produk <span class="text-rose-500">*</span></label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <label class="border rounded-2xl p-3 flex flex-col items-center justify-center cursor-pointer transition text-center"
                                       :class="itemType === 'inventory' ? 'border-blue-600 bg-blue-50/60 text-blue-900 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                                    <input type="radio" name="type" value="inventory" x-model="itemType" class="hidden">
                                    <i class="fa-solid fa-boxes-stacked text-base mb-1" :class="itemType === 'inventory' ? 'text-blue-600' : 'text-slate-400'"></i>
                                    <span class="text-xs">Persediaan</span>
                                    <span class="text-[10px] text-slate-400 font-normal">Ada stok & HPP</span>
                                </label>
                                <label class="border rounded-2xl p-3 flex flex-col items-center justify-center cursor-pointer transition text-center"
                                       :class="itemType === 'non_inventory' ? 'border-amber-600 bg-amber-50/60 text-amber-900 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                                    <input type="radio" name="type" value="non_inventory" x-model="itemType" class="hidden">
                                    <i class="fa-solid fa-layer-group text-base mb-1" :class="itemType === 'non_inventory' ? 'text-amber-600' : 'text-slate-400'"></i>
                                    <span class="text-xs">Non-Stok</span>
                                    <span class="text-[10px] text-slate-400 font-normal">Bahan langsung pakai</span>
                                </label>
                                <label class="border rounded-2xl p-3 flex flex-col items-center justify-center cursor-pointer transition text-center"
                                       :class="itemType === 'service' ? 'border-purple-600 bg-purple-50/60 text-purple-900 font-bold' : 'border-slate-200 hover:bg-slate-50 text-slate-600'">
                                    <input type="radio" name="type" value="service" x-model="itemType" class="hidden">
                                    <i class="fa-solid fa-hand-holding-dollar text-base mb-1" :class="itemType === 'service' ? 'text-purple-600' : 'text-slate-400'"></i>
                                    <span class="text-xs">Jasa / Layanan</span>
                                    <span class="text-[10px] text-slate-400 font-normal">Tanpa fisik & stok</span>
                                </label>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Kode SKU <span class="text-rose-500">*</span></label>
                                    <input type="text" name="code" required placeholder="Contoh: BRG-001"
                                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono uppercase font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Barcode (EAN / QR)</label>
                                    <input type="text" name="barcode" placeholder="Scan atau input barcode..."
                                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Barang / Jasa <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" required placeholder="Contoh: Minyak Goreng 2L Bimoli"
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                                    <select name="category_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach($categories as $c)
                                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Satuan Dasar (UOM)</label>
                                    <select name="unit_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                        <option value="">-- Pilih Satuan --</option>
                                        @foreach($units as $u)
                                            <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Harga Pokok & Harga Jual -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-3">
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Harga Pokok Standar (Beli / HPP)</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-2.5 text-xs text-slate-400 font-bold">Rp</span>
                                        <input type="number" step="0.01" name="cost_price" value="0"
                                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual Standar (Retail)</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-2.5 text-xs text-slate-400 font-bold">Rp</span>
                                        <input type="number" step="0.01" name="selling_price" value="0"
                                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-emerald-600 focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            <!-- Saldo Awal & Batas Minimum (Hanya jika inventory) -->
                            <div x-show="itemType === 'inventory'" class="p-3.5 bg-slate-50 border border-slate-200 rounded-2xl mt-4 space-y-3">
                                <div class="text-[11px] font-bold text-slate-800 flex items-center space-x-1.5">
                                    <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                                    <span>Saldo Awal & Pengingat Stok Minimum</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Stok Awal</label>
                                        <input type="number" step="1" name="initial_stock" value="0"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Gudang Penyimpanan</label>
                                        <select name="warehouse_id" class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs font-medium focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                            @foreach($warehouses as $wh)
                                                <option value="{{ $wh->id }}">{{ $wh->name }} {{ $wh->is_default ? '(Default)' : '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Peringatan Min. Stok</label>
                                        <input type="number" step="1" name="min_stock" value="5"
                                               class="w-full px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    </div>
                                </div>
                            </div>

                            <div class="mt-3">
                                <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Catatan Tambahan</label>
                                <textarea name="description" rows="2" placeholder="Catatan spesifikasi atau keterangan produk..."
                                          class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end space-x-2.5">
                        <button type="button" @click="createModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-100 transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-md shadow-blue-500/20 transition">Simpan Barang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT BARANG -->
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="editModalOpen" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="editModalOpen = false"></div>

            <div x-show="editModalOpen" class="inline-block w-full max-w-2xl my-8 overflow-hidden text-left align-middle transition-all transform bg-white rounded-3xl shadow-2xl border border-slate-200">
                <form :action="'{{ url('/inventory/items') }}/' + selectedItem.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="px-6 py-5 border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-bold shadow-md shadow-indigo-500/20">
                                <i class="fa-solid fa-pen-to-square text-sm"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-slate-900 text-sm sm:text-base">Edit Barang / Jasa</h3>
                                <p class="text-[11px] text-slate-400" x-text="selectedItem.code + ' - ' + selectedItem.name"></p>
                            </div>
                        </div>
                        <button type="button" @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-xl"><i class="fa-solid fa-xmark text-lg"></i></button>
                    </div>

                    <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kode SKU <span class="text-rose-500">*</span></label>
                                <input type="text" name="code" required :value="selectedItem.code"
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono uppercase font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Barcode</label>
                                <input type="text" name="barcode" :value="selectedItem.barcode"
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Barang / Jasa <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required :value="selectedItem.name"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Produk</label>
                                <select name="type" x-model="selectedItem.type" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <option value="inventory">Persediaan</option>
                                    <option value="non_inventory">Non-Persediaan</option>
                                    <option value="service">Jasa</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                                <select name="category_id" x-model="selectedItem.category_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Satuan</label>
                                <select name="unit_id" x-model="selectedItem.unit_id" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                    <option value="">-- Pilih Satuan --</option>
                                    @foreach($units as $u)
                                        <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Beli / HPP</label>
                                <input type="number" step="0.01" name="cost_price" :value="selectedItem.cost_price"
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Harga Jual</label>
                                <input type="number" step="0.01" name="selling_price" :value="selectedItem.selling_price"
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold text-emerald-600 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Min. Stok</label>
                                <input type="number" step="1" name="min_stock" :value="selectedItem.min_stock"
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                            <textarea name="description" rows="2" :value="selectedItem.description"
                                      class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                        </div>
                    </div>

                    <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/80 flex items-center justify-end space-x-2.5">
                        <button type="button" @click="editModalOpen = false" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-xs font-semibold hover:bg-slate-100 transition">Batal</button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold shadow-md shadow-indigo-500/20 transition">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
