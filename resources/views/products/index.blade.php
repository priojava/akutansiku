@extends('layouts.app')

@section('title', 'Katalog Produk & Layanan')

@section('content')
<div class="space-y-6" x-data="{
    modalCreateOpen: false,
    modalEditOpen: false,
    editProduct: {
        id: null,
        name: '',
        sku: '',
        barcode: '',
        category: 'Umum',
        unit: 'pcs',
        purchase_price: 0,
        sale_price: 0,
        stock: 0,
        min_stock: 5,
        is_service: false,
        is_active: true,
        description: ''
    },
    openEdit(id, name, sku, barcode, category, unit, purchasePrice, salePrice, stock, minStock, isService, isActive, description) {
        this.editProduct = {
            id: id,
            name: name,
            sku: sku || '',
            barcode: barcode || '',
            category: category || 'Umum',
            unit: unit || 'pcs',
            purchase_price: purchasePrice,
            sale_price: salePrice,
            stock: stock,
            min_stock: minStock,
            is_service: isService,
            is_active: isActive,
            description: description || ''
        };
        this.modalEditOpen = true;
    }
}">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                <span>Produk & Layanan</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Kelola katalog barang dagangan, harga beli (HPP), harga jual, dan stok</p>
        </div>
        <div class="flex items-center space-x-2">
            @if($totalProducts === 0)
            <form action="{{ route('products.seed_samples') }}" method="POST">
                @csrf
                <button type="submit" class="bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-semibold px-3.5 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-wand-magic-sparkles text-amber-600"></i>
                    <span>+ Isi 6 Produk Contoh</span>
                </button>
            </form>
            @endif

            <a href="{{ route('sales.pos') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-cash-register"></i>
                <span>Buka Kasir (POS) &rarr;</span>
            </a>

            <button type="button" @click="modalCreateOpen = true" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>+ Tambah Produk</span>
            </button>
        </div>
    </div>

    <!-- KPI / Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Produk Terdaftar</p>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalProducts, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Barang fisik & jasa aktif</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-box"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Stok Menipis / Habis</p>
                <p class="text-2xl font-extrabold {{ $totalLowStock > 0 ? 'text-rose-600' : 'text-slate-900' }} mt-1">
                    {{ number_format($totalLowStock, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">Perlu kulakan / restok</p>
            </div>
            <div class="w-12 h-12 rounded-2xl {{ $totalLowStock > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center text-lg">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Nilai Persediaan (HPP)</p>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">Rp {{ number_format($inventoryValue, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Aset barang siap jual</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-wallet"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Toolbar -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <!-- Filter Kategori & Status -->
            <form method="GET" action="{{ route('products.index') }}" class="flex flex-wrap items-center gap-2">
                <select name="category" onchange="this.form.submit()" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hanya Aktif</option>
                    <option value="low_stock" {{ request('status') === 'low_stock' ? 'selected' : '' }}>Stok Menipis (&le; Min)</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                </select>

                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, SKU, barcode..."
                           class="w-56 sm:w-72 pl-8 pr-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2 text-slate-400 text-xs"></i>
                </div>

                <button type="submit" class="px-3 py-1.5 bg-slate-800 text-white rounded-xl text-xs font-semibold hover:bg-slate-900 transition">
                    Cari
                </button>

                @if(request()->hasAny(['search', 'category', 'status']))
                <a href="{{ route('products.index') }}" class="px-3 py-1.5 text-slate-500 hover:text-slate-800 text-xs font-medium">
                    Reset Filter
                </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Tabel Daftar Produk -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold text-[10px]">
                        <th class="py-3.5 px-4">Kode / SKU</th>
                        <th class="py-3.5 px-4">Nama Produk & Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga Modal (HPP)</th>
                        <th class="py-3.5 px-4 text-right">Harga Jual</th>
                        <th class="py-3.5 px-4 text-center">Margin</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $p)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4 font-mono font-medium text-slate-600">
                            {{ $p->sku ?: '-' }}
                            @if($p->barcode)
                                <span class="block text-[10px] text-slate-400"><i class="fa-solid fa-barcode text-[9px] mr-1"></i>{{ $p->barcode }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-900 text-sm block">{{ $p->name }}</span>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-blue-50 text-blue-700">
                                    {{ $p->category ?: 'Umum' }}
                                </span>
                                @if($p->is_service)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-semibold bg-purple-50 text-purple-700">
                                        <i class="fa-solid fa-briefcase text-[9px] mr-0.5"></i> Jasa
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-right text-slate-500 font-mono">
                            Rp {{ number_format($p->purchase_price, 0, ',', '.') }}
                        </td>
                        <td class="py-3.5 px-4 text-right font-bold text-slate-900 font-mono">
                            Rp {{ number_format($p->sale_price, 0, ',', '.') }}
                            <span class="block text-[10px] font-normal text-slate-400">/ {{ $p->unit }}</span>
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if(!$p->is_service && $p->sale_price > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->margin_percentage >= 30 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    +{{ $p->margin_percentage }}%
                                </span>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($p->is_service)
                                <span class="text-slate-400 text-[11px]">&infin; (Jasa)</span>
                            @else
                                <div class="inline-flex items-center gap-1.5">
                                    <span class="font-bold font-mono {{ $p->stock <= $p->min_stock ? 'text-rose-600' : 'text-slate-800' }}">
                                        {{ number_format($p->stock, 0, ',', '.') }} {{ $p->unit }}
                                    </span>
                                    @if($p->stock <= $p->min_stock)
                                        <span class="w-2 h-2 rounded-full bg-rose-500" title="Stok Menipis!"></span>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($p->is_active)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Aktif</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <button type="button" @click="openEdit({{ $p->id }}, '{{ addslashes($p->name) }}', '{{ $p->sku }}', '{{ $p->barcode }}', '{{ addslashes($p->category ?? '') }}', '{{ $p->unit }}', {{ (float) $p->purchase_price }}, {{ (float) $p->sale_price }}, {{ (float) $p->stock }}, {{ (float) $p->min_stock }}, {{ $p->is_service ? 'true' : 'false' }}, {{ $p->is_active ? 'true' : 'false' }}, '{{ addslashes(str_replace(["\r", "\n"], ' ', $p->description ?? '')) }}')" class="p-1.5 text-slate-400 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Produk">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form method="POST" action="{{ route('products.destroy', $p->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk {{ $p->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Produk">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-box-open text-4xl mb-3 text-slate-300 block"></i>
                            <p class="font-bold text-slate-700 text-sm">Belum ada produk atau barang di katalog</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Tambahkan produk pertama Anda atau gunakan tombol "Isi 6 Produk Contoh" di atas untuk demonstrasi cepat.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $products->links() }}
        </div>
        @endif
    </div>

    <!-- MODAL 1: TAMBAH PRODUK BARU -->
    <div x-show="modalCreateOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="modalCreateOpen" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="modalCreateOpen = false"></div>

            <div x-show="modalCreateOpen" x-transition:enter="ease-out duration-200" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-slate-200">
                <form method="POST" action="{{ route('products.store') }}">
                    @csrf
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-sm shadow-blue-500/20">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Tambah Produk / Layanan Baru</h3>
                                <p class="text-[11px] text-slate-500">Katalog barang yang siap dijual di kasir atau invoice</p>
                            </div>
                        </div>
                        <button type="button" @click="modalCreateOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Produk / Barang / Jasa <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required placeholder="Contoh: Kopi Susu Gula Aren, Kemeja Flanel L" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kode / SKU (Opsional)</label>
                                <input type="text" name="sku" placeholder="Auto / Contoh: BEV-001" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Barcode (Opsional)</label>
                                <input type="text" name="barcode" placeholder="Scan barcode barang..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kategori</label>
                                <input type="text" name="category" placeholder="Contoh: Minuman, Makanan, Pakaian" list="cat-list" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <datalist id="cat-list">
                                    <option value="Makanan">
                                    <option value="Minuman">
                                    <option value="Pakaian & Ritel">
                                    <option value="Elektronik">
                                    <option value="Jasa & Konsultasi">
                                </datalist>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Satuan</label>
                                <input type="text" name="unit" value="pcs" placeholder="pcs, cup, box, kg, unit" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-blue-50/50 p-3.5 rounded-xl border border-blue-100">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Harga Beli / Modal (HPP)</label>
                                <input type="number" step="any" name="purchase_price" value="0" placeholder="0" class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <span class="text-[10px] text-slate-500 mt-0.5 block">Modal kulakan per satuan</span>
                            </div>
                            <div>
                                <label class="block font-bold text-blue-700 mb-1">Harga Jual ke Pelanggan <span class="text-rose-500">*</span></label>
                                <input type="number" step="any" name="sale_price" required placeholder="0" class="w-full px-3.5 py-2 bg-white border border-blue-300 rounded-xl text-xs font-bold text-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <span class="text-[10px] text-blue-600 mt-0.5 block">Harga di kasir/struk</span>
                            </div>
                        </div>

                        <!-- Checkbox Jasa -->
                        <div class="flex items-center space-x-2 pt-1" x-data="{ isService: false }">
                            <input type="checkbox" name="is_service" id="is_service_chk" value="1" x-model="isService" class="rounded text-blue-600 focus:ring-blue-500 h-4 w-4">
                            <label for="is_service_chk" class="text-xs font-semibold text-slate-700 cursor-pointer">
                                Ini adalah Produk Jasa / Layanan (Tidak memiliki stok fisik)
                            </label>

                            <div x-show="!isService" class="w-full grid grid-cols-2 gap-3 mt-3 pt-3 border-t border-slate-100">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Stok Awal Fisik</label>
                                    <input type="number" step="any" name="stock" value="0" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Peringatan Stok Minimum</label>
                                    <input type="number" step="any" name="min_stock" value="5" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat (Opsional)</label>
                            <textarea name="description" rows="2" placeholder="Catatan bahan, varian, atau spesifikasi..." class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="modalCreateOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: EDIT PRODUK -->
    <div x-show="modalEditOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="modalEditOpen" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="modalEditOpen = false"></div>

            <div x-show="modalEditOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-xl sm:w-full border border-slate-200">
                <form :action="'{{ url('/products') }}/' + editProduct.id" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-xl bg-amber-500 text-white flex items-center justify-center font-bold text-sm shadow-sm shadow-amber-500/20">
                                <i class="fa-solid fa-pen"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Edit Data Produk</h3>
                                <p class="text-[11px] text-slate-500" x-text="editProduct.name"></p>
                            </div>
                        </div>
                        <button type="button" @click="modalEditOpen = false" class="text-slate-400 hover:text-slate-600 p-1 rounded-lg">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <div class="p-6 space-y-4 text-xs">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Nama Produk / Barang <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" x-model="editProduct.name" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kode / SKU</label>
                                <input type="text" name="sku" x-model="editProduct.sku" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Barcode</label>
                                <input type="text" name="barcode" x-model="editProduct.barcode" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kategori</label>
                                <input type="text" name="category" x-model="editProduct.category" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Satuan</label>
                                <input type="text" name="unit" x-model="editProduct.unit" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-blue-50/50 p-3.5 rounded-xl border border-blue-100">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Harga Beli / Modal (HPP)</label>
                                <input type="number" step="any" name="purchase_price" x-model="editProduct.purchase_price" class="w-full px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-bold text-blue-700 mb-1">Harga Jual ke Pelanggan <span class="text-rose-500">*</span></label>
                                <input type="number" step="any" name="sale_price" x-model="editProduct.sale_price" required class="w-full px-3.5 py-2 bg-white border border-blue-300 rounded-xl text-xs font-bold text-blue-900 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3" x-show="!editProduct.is_service">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Stok Fisik</label>
                                <input type="number" step="any" name="stock" x-model="editProduct.stock" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Min. Stok Alert</label>
                                <input type="number" step="any" name="min_stock" x-model="editProduct.min_stock" class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="flex items-center space-x-4 pt-1">
                            <label class="inline-flex items-center space-x-2 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" x-model="editProduct.is_active" class="rounded text-blue-600 focus:ring-blue-500 h-4 w-4">
                                <span class="text-xs font-semibold text-slate-700">Produk Aktif</span>
                            </label>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="modalEditOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

