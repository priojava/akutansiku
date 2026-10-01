@extends('layouts.app')

@section('title', 'Multi-Gudang')

@section('content')
<div class="space-y-6" x-data="{
    createModalOpen: false,
    editModalOpen: false,
    selectedWarehouse: {},
    openEdit(wh) {
        this.selectedWarehouse = wh;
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
                <a href="{{ route('inventory.items') }}" class="text-xs font-semibold text-blue-600 hover:underline open-in-tab" data-tab-title="Master Barang">&larr; Kembali ke Master Barang</a>
            </div>
            <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-1">Multi-Gudang (Warehouses)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Kelola banyak lokasi fisik gudang, toko ritel, dan transit stok perusahaan</p>
        </div>
        <div>
            <button type="button" @click="createModalOpen = true" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-blue-500/20 transition flex items-center space-x-1.5 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span>+ Tambah Gudang Baru</span>
            </button>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700">
                <thead class="bg-slate-50 border-b border-slate-200/80 text-slate-500 uppercase text-[10px] tracking-wider font-bold">
                    <tr>
                        <th class="px-6 py-4">Kode Gudang</th>
                        <th class="px-6 py-4">Nama Gudang</th>
                        <th class="px-6 py-4">Alamat / Lokasi</th>
                        <th class="px-6 py-4 text-center">Status Default</th>
                        <th class="px-6 py-4 text-center">Jenis Item Tersimpan</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($warehouses as $wh)
                        <tr class="hover:bg-slate-50/80 transition {{ !$wh->is_active ? 'opacity-50' : '' }}">
                            <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                {{ $wh->code }}
                            </td>
                            <td class="px-6 py-4 font-bold text-slate-800">
                                {{ $wh->name }}
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $wh->address ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($wh->is_default)
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        <i class="fa-solid fa-star text-[9px] mr-1 text-blue-600"></i> Gudang Utama
                                    </span>
                                @else
                                    <span class="text-slate-400 text-xs">&mdash;</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $wh->items_count }} SKU
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($wh->is_active)
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Aktif</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <button type="button" @click="openEdit({{ json_encode($wh) }})" 
                                            class="p-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg transition" title="Edit Gudang">
                                        <i class="fa-solid fa-pen-to-square text-xs"></i>
                                    </button>
                                    @if(!$wh->is_default)
                                        <form method="POST" action="{{ route('inventory.warehouses.destroy', $wh->id) }}" 
                                              onsubmit="return confirm('Hapus gudang ini?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition" title="Hapus Gudang">
                                                <i class="fa-regular fa-trash-can text-xs"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                Belum ada lokasi gudang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL TAMBAH GUDANG -->
    <div x-show="createModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="createModalOpen = false"></div>
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative z-10 border border-slate-200">
                <form method="POST" action="{{ route('inventory.warehouses.store') }}">
                    @csrf
                    <h3 class="font-black text-slate-900 text-base mb-1">Tambah Gudang Baru</h3>
                    <p class="text-xs text-slate-500 mb-4">Input kode dan nama lokasi gudang</p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Gudang <span class="text-rose-500">*</span></label>
                            <input type="text" name="code" required placeholder="Contoh: G-TOKO01"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono uppercase font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Gudang <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required placeholder="Contoh: Toko Cabang Harapan Indah"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat / Lokasi</label>
                            <textarea name="address" rows="2" placeholder="Alamat lengkap lokasi gudang..."
                                      class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                        </div>
                        <div class="pt-2">
                            <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_default" value="1" class="rounded text-blue-600 focus:ring-blue-500">
                                <span>Jadikan sebagai Gudang Utama Default</span>
                            </label>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end space-x-2">
                        <button type="button" @click="createModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-sm">Simpan Gudang</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT GUDANG -->
    <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs" @click="editModalOpen = false"></div>
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl relative z-10 border border-slate-200">
                <form :action="'{{ url('/inventory/warehouses') }}/' + selectedWarehouse.id" method="POST">
                    @csrf
                    @method('PUT')
                    <h3 class="font-black text-slate-900 text-base mb-1">Edit Gudang</h3>
                    <p class="text-xs text-slate-500 mb-4" x-text="selectedWarehouse.name"></p>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kode Gudang <span class="text-rose-500">*</span></label>
                            <input type="text" name="code" required :value="selectedWarehouse.code"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-mono uppercase font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Gudang <span class="text-rose-500">*</span></label>
                            <input type="text" name="name" required :value="selectedWarehouse.name"
                                   class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-bold focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat / Lokasi</label>
                            <textarea name="address" rows="2" :value="selectedWarehouse.address"
                                      class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                        </div>
                        <div class="pt-2 space-y-2">
                            <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_default" value="1" :checked="selectedWarehouse.is_default" class="rounded text-blue-600 focus:ring-blue-500">
                                <span>Jadikan sebagai Gudang Utama Default</span>
                            </label>
                            <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" :checked="selectedWarehouse.is_active" class="rounded text-emerald-600 focus:ring-emerald-500">
                                <span>Status Gudang Aktif</span>
                            </label>
                        </div>
                    </div>
                    <div class="mt-5 flex items-center justify-end space-x-2">
                        <button type="button" @click="editModalOpen = false" class="px-4 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-600 hover:bg-slate-100">Batal</button>
                        <button type="submit" class="px-5 py-2 rounded-xl bg-blue-600 text-white text-xs font-bold hover:bg-blue-700 shadow-sm">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
