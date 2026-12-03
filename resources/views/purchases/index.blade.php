@extends('layouts.app')

@section('title', 'Pembelian Stok & Hutang Usaha')

@section('content')
<div class="space-y-6" x-data="purchaseApp()">

    <!-- Header Section -->
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-truck-ramp-box text-indigo-600"></i>
                <span>Pembelian Stok & Hutang Usaha</span>
            </h1>
            <p class="text-xs text-slate-500 mt-1">Catat kulakan stok barang dagangan dari supplier, pengeluaran kas, dan jatuh tempo hutang</p>
        </div>
        <div class="flex items-center space-x-2">
            <a href="{{ route('products.index') }}" class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-boxes-stacked text-slate-500"></i>
                <span>Katalog Produk</span>
            </a>
            <button type="button" @click="modalCreateOpen = true" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition flex items-center space-x-1.5 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>+ Catat Pembelian Stok</span>
            </button>
        </div>
    </div>

    <!-- Ringkasan Statistik KPI Pembelian -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Pembelian Stok</p>
                <p class="text-2xl font-black text-slate-900 mt-1">Rp {{ number_format($totalPurchases, 0, ',', '.') }}</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Penambahan aset persediaan</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-cart-flatbed"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Hutang ke Supplier</p>
                <p class="text-2xl font-black {{ $totalDebt > 0 ? 'text-rose-600' : 'text-slate-800' }} mt-1">
                    Rp {{ number_format($totalDebt, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-500 mt-0.5">Kewajiban tempo yang belum dibayar</p>
            </div>
            <div class="w-12 h-12 rounded-2xl {{ $totalDebt > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-50 text-slate-400' }} flex items-center justify-center text-lg">
                <i class="fa-solid fa-file-invoice"></i>
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Otomatis Tambah Stok</p>
                <p class="text-base font-extrabold text-emerald-600 mt-1">Stok & Jurnal Otomatis</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Stok produk bertambah otomatis</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                <i class="fa-solid fa-box-archive"></i>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat Pembelian -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/75 border-b border-slate-200 text-slate-500 uppercase tracking-wider font-bold text-[10px]">
                        <th class="py-3.5 px-4">No. Pembelian</th>
                        <th class="py-3.5 px-4">Tanggal</th>
                        <th class="py-3.5 px-4">Supplier / Pemasok</th>
                        <th class="py-3.5 px-4">Metode Bayar</th>
                        <th class="py-3.5 px-4 text-right">Total Pembelian</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($purchases as $p)
                    <tr class="hover:bg-slate-50/60 transition">
                        <td class="py-3.5 px-4 font-mono font-bold text-indigo-600">
                            {{ $p->purchase_number }}
                        </td>
                        <td class="py-3.5 px-4 text-slate-600 font-medium">
                            {{ $p->date->format('d M Y') }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="font-bold text-slate-900">{{ $p->contact ? $p->contact->name : 'Supplier Umum' }}</span>
                            @if($p->contact && $p->contact->phone)
                                <span class="block text-[10px] text-slate-400">{{ $p->contact->phone }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold uppercase tracking-wider
                                {{ $p->payment_type === 'cash' ? 'bg-emerald-50 text-emerald-700' : '' }}
                                {{ $p->payment_type === 'transfer' ? 'bg-blue-50 text-blue-700' : '' }}
                                {{ $p->payment_type === 'credit' ? 'bg-rose-50 text-rose-700' : '' }}">
                                {{ $p->payment_type === 'credit' ? 'Tempo (Hutang)' : $p->payment_type }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-right font-mono">
                            <span class="font-bold text-slate-900 text-sm block">Rp {{ number_format($p->total_amount, 0, ',', '.') }}</span>
                            @if($p->payment_status !== 'paid')
                                <span class="text-[10px] text-rose-600 font-bold block">Sisa Hutang: Rp {{ number_format($p->remaining_debt, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($p->payment_status === 'paid')
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                    ✓ LUNAS
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-800">
                                    HUTANG
                                </span>
                                @if($p->due_date)
                                    <span class="block text-[9px] text-slate-400 mt-0.5">Jatuh Tempo: {{ $p->due_date->format('d/m/Y') }}</span>
                                @endif
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            @if($p->payment_status !== 'paid')
                            <button type="button" @click="openPay({{ $p->id }}, '{{ $p->purchase_number }}', {{ (float) $p->remaining_debt }})" class="px-3 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-lg text-xs font-bold transition flex items-center space-x-1 mx-auto cursor-pointer">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                                <span>Bayar Hutang</span>
                            </button>
                            @else
                            <span class="text-slate-400 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-slate-400">
                            <i class="fa-solid fa-truck-ramp-box text-4xl mb-3 text-slate-300 block"></i>
                            <p class="font-bold text-slate-700 text-sm">Belum ada riwayat pembelian stok</p>
                            <p class="text-xs text-slate-400 mt-1 max-w-sm mx-auto">Klik tombol "+ Catat Pembelian Stok" di atas untuk mencatat kulakan barang.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($purchases->hasPages())
        <div class="p-4 border-t border-slate-100 bg-slate-50/50">
            {{ $purchases->links() }}
        </div>
        @endif
    </div>

    <!-- MODAL 1: FORM CATAT PEMBELIAN STOK -->
    <div x-show="modalCreateOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="modalCreateOpen" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="modalCreateOpen = false"></div>

            <div x-show="modalCreateOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-200">
                <form action="{{ route('purchases.store') }}" method="POST">
                    @csrf
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-lg bg-indigo-600 text-white flex items-center justify-center text-sm font-bold">
                                <i class="fa-solid fa-cart-plus"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Catat Pembelian Stok (Kulakan)</h3>
                                <p class="text-[11px] text-slate-500">Stok barang akan otomatis bertambah ke katalog</p>
                            </div>
                        </div>
                        <button type="button" @click="modalCreateOpen = false" class="text-slate-400 hover:text-slate-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="p-5 space-y-4 text-xs">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Pilih Supplier / Pemasok</label>
                                <select name="contact_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="">-- Pemasok Umum / Baru --</option>
                                    @foreach($suppliers as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Atau Nama Pemasok Baru</label>
                                <input type="text" name="supplier_name" placeholder="Nama Toko / Distributor..." class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tanggal Transaksi</label>
                                <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                                <select name="payment_type" x-model="paymentType" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <option value="cash">Tunai (Kas)</option>
                                    <option value="transfer">Transfer Bank</option>
                                    <option value="credit">Tempo / Hutang (Bayar Nanti)</option>
                                </select>
                            </div>
                        </div>

                        <div x-show="paymentType === 'credit'" class="p-3 bg-rose-50 rounded-xl border border-rose-200 space-y-1">
                            <label class="block font-bold text-rose-800">Tanggal Jatuh Tempo Hutang:</label>
                            <input type="date" name="due_date" value="{{ date('Y-m-d', strtotime('+30 days')) }}" class="w-full px-3 py-1.5 bg-white border border-rose-300 rounded-lg text-xs font-bold text-slate-800">
                            <span class="text-[10px] text-rose-600">Dicatat sebagai kewajiban Hutang Usaha di Neraca.</span>
                        </div>

                        <!-- DAFTAR ITEM KULAKAN -->
                        <div class="space-y-2 pt-2 border-t border-slate-100">
                            <div class="flex justify-between items-center">
                                <label class="font-bold text-slate-800">Daftar Barang yang Dibeli</label>
                                <button type="button" @click="addItem()" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 cursor-pointer">
                                    + Tambah Baris
                                </button>
                            </div>

                            <template x-for="(item, idx) in purchaseItems" :key="idx">
                                <div class="grid grid-cols-12 gap-2 items-center bg-slate-50 p-2.5 rounded-xl border border-slate-200">
                                    <div class="col-span-5">
                                        <select :name="'items['+idx+'][product_id]'" @change="onProductSelect(idx, $event)" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs">
                                            <option value="">-- Pilih Barang di Katalog --</option>
                                            @foreach($products as $prod)
                                                <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                                            @endforeach
                                        </select>
                                        <input type="text" :name="'items['+idx+'][product_name]'" x-model="item.product_name" placeholder="Atau ketik nama barang..." class="w-full mt-1 px-2.5 py-1 bg-white border border-slate-200 rounded-lg text-[11px]">
                                    </div>
                                    <div class="col-span-2">
                                        <input type="number" min="0.01" step="any" :name="'items['+idx+'][quantity]'" x-model.number="item.quantity" placeholder="Qty" class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-center">
                                        <span class="text-[10px] text-slate-400 text-center block mt-0.5" x-text="item.unit"></span>
                                    </div>
                                    <div class="col-span-4">
                                        <input type="number" step="any" :name="'items['+idx+'][unit_cost]'" x-model.number="item.unit_cost" placeholder="Harga Beli" class="w-full px-2 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-mono text-right">
                                        <span class="text-[10px] text-slate-600 font-mono text-right block mt-0.5" x-text="'Sub: Rp ' + Number(item.quantity * item.unit_cost).toLocaleString('id-ID')"></span>
                                    </div>
                                    <div class="col-span-1 text-center">
                                        <button type="button" @click="removeItem(idx)" class="text-rose-500 hover:text-rose-700 cursor-pointer">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Grand Total -->
                        <div class="p-3 bg-slate-900 text-white rounded-xl flex justify-between items-center">
                            <span class="font-bold text-xs">TOTAL PEMBELIAN:</span>
                            <span class="font-black text-base font-mono text-emerald-400" x-text="'Rp ' + Number(grandTotal).toLocaleString('id-ID')"></span>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="modalCreateOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                            Simpan Pembelian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL 2: CATAT PELUNASAN HUTANG KE SUPPLIER -->
    <div x-show="modalPayOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="modalPayOpen" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" @click="modalPayOpen = false"></div>

            <div x-show="modalPayOpen" class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200">
                <form :action="'{{ url('/purchases') }}/' + payPurchase.id + '/pay-debt'" method="POST">
                    @csrf
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-lg bg-rose-600 text-white flex items-center justify-center text-sm font-bold">
                                <i class="fa-solid fa-money-bill-transfer"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">Catat Pelunasan Hutang</h3>
                                <p class="text-[11px] text-slate-500" x-text="'Pembelian #' + payPurchase.purchase_number"></p>
                            </div>
                        </div>
                        <button type="button" @click="modalPayOpen = false" class="text-slate-400 hover:text-slate-600">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="p-5 space-y-3 text-xs">
                        <div class="p-3 bg-rose-50 rounded-xl border border-rose-200 flex justify-between items-center">
                            <span class="text-rose-800 font-semibold">Sisa Hutang:</span>
                            <span class="font-bold text-rose-900 font-mono text-sm" x-text="'Rp ' + Number(payPurchase.remaining).toLocaleString('id-ID')"></span>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Jumlah Bayar ke Supplier (Rp)</label>
                            <input type="number" step="any" name="paid_amount" x-model.number="payPurchase.amount" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold font-mono focus:bg-white focus:outline-none focus:ring-2 focus:ring-rose-500">
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end space-x-2">
                        <button type="button" @click="modalPayOpen = false" class="px-4 py-2 bg-white border border-slate-200 text-slate-600 rounded-xl text-xs font-semibold hover:bg-slate-100 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-semibold shadow-xs transition">
                            Simpan Pembayaran Hutang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<!-- Alpine Store Script -->
<script>
function purchaseApp() {
    return {
        products: @json($products),
        modalCreateOpen: false,
        modalPayOpen: false,
        payPurchase: { id: null, purchase_number: '', remaining: 0, amount: 0 },
        purchaseItems: [
            { product_id: '', product_name: '', quantity: 1, unit_cost: 0, unit: 'pcs' }
        ],
        paymentType: 'cash',
        addItem() {
            this.purchaseItems.push({ product_id: '', product_name: '', quantity: 1, unit_cost: 0, unit: 'pcs' });
        },
        removeItem(idx) {
            if (this.purchaseItems.length > 1) {
                this.purchaseItems.splice(idx, 1);
            }
        },
        onProductSelect(idx, event) {
            const prodId = event.target.value;
            const p = this.products.find(item => item.id == prodId);
            if (p) {
                this.purchaseItems[idx].product_id = p.id;
                this.purchaseItems[idx].product_name = p.name;
                this.purchaseItems[idx].unit_cost = parseFloat(p.purchase_price) || 0;
                this.purchaseItems[idx].unit = p.unit || 'pcs';
            }
        },
        get grandTotal() {
            return this.purchaseItems.reduce((sum, item) => sum + (parseFloat(item.quantity || 0) * parseFloat(item.unit_cost || 0)), 0);
        },
        openPay(id, purchaseNumber, remaining) {
            this.payPurchase = {
                id: id,
                purchase_number: purchaseNumber,
                remaining: remaining,
                amount: remaining
            };
            this.modalPayOpen = true;
        }
    }
}
</script>
@endsection
