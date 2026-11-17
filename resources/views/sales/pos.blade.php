@extends('layouts.app')

@section('title', 'Kasir / Point of Sale (POS)')

@section('content')
<div class="h-full flex flex-col space-y-4" x-data="posApp()">

    <!-- Header POS Bar -->
    <div class="flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200/80 shadow-xs">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-sm shadow-emerald-600/20">
                <i class="fa-solid fa-cash-register"></i>
            </div>
            <div>
                <h1 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span>Kasir Cepat & Penjualan (POS)</span>
                    <span class="text-[10px] px-2 py-0.5 rounded-full font-bold bg-emerald-100 text-emerald-800">Live POS</span>
                </h1>
                <p class="text-[11px] text-slate-500">Pilih produk, terima pembayaran, dan cetak struk nota belanja otomatis</p>
            </div>
        </div>

        <div class="flex items-center space-x-2">
            <a href="{{ route('sales.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-clock-rotate-left text-slate-500"></i>
                <span>Riwayat Penjualan</span>
            </a>
            <a href="{{ route('products.index') }}" class="px-3.5 py-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                <i class="fa-solid fa-boxes-stacked text-blue-600"></i>
                <span>Katalog Produk</span>
            </a>
        </div>
    </div>

    <!-- Layout Grid: 2 Kolom (Katalog Produk & Keranjang Kasir) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- KOLOM KIRI: KATALOG PRODUK (7 atau 8 Kolom) -->
        <div class="lg:col-span-7 xl:col-span-8 space-y-3">
            
            <!-- Filter Kategori & Search Bar -->
            <div class="bg-white p-3 rounded-2xl border border-slate-200/80 shadow-xs flex flex-wrap items-center justify-between gap-3">
                <div class="relative flex-1 min-w-[200px]">
                    <input type="text" x-model="searchQuery" placeholder="Cari nama produk, SKU, barcode..."
                           class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                </div>

                <!-- Category Tabs -->
                <div class="flex items-center space-x-1 overflow-x-auto pb-1 max-w-full">
                    <button type="button" @click="selectedCategory = 'all'"
                            :class="selectedCategory === 'all' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="px-3 py-1.5 rounded-xl text-[11px] transition whitespace-nowrap cursor-pointer">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                    <button type="button" @click="selectedCategory = '{{ $cat }}'"
                            :class="selectedCategory === '{{ $cat }}' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                            class="px-3 py-1.5 rounded-xl text-[11px] transition whitespace-nowrap cursor-pointer">
                        {{ $cat }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Grid Kartu Produk -->
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                <template x-for="p in filteredProducts" :key="p.id">
                    <div @click="addToCart(p)"
                         class="bg-white rounded-2xl border border-slate-200/80 p-3.5 shadow-xs hover:border-emerald-500 hover:shadow-md cursor-pointer transition flex flex-col justify-between group relative overflow-hidden">
                        
                        <!-- Header Kartu -->
                        <div>
                            <div class="flex items-center justify-between text-[10px] text-slate-400 mb-1.5">
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-medium" x-text="p.category || 'Umum'"></span>
                                <template x-if="!p.is_service">
                                    <span :class="p.stock <= p.min_stock ? 'text-rose-600 font-bold' : 'text-slate-400'" x-text="'Stok: ' + p.stock"></span>
                                </template>
                                <template x-if="p.is_service">
                                    <span class="text-purple-600 font-semibold">Jasa</span>
                                </template>
                            </div>

                            <h3 class="font-bold text-slate-800 text-xs sm:text-sm line-clamp-2 group-hover:text-emerald-700 transition" x-text="p.name"></h3>
                            <p class="text-[10px] font-mono text-slate-400 mt-0.5" x-text="p.sku || ''"></p>
                        </div>

                        <!-- Harga & Tombol Tambah -->
                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between">
                            <span class="font-extrabold text-sm sm:text-base text-slate-900 font-mono" x-text="formatRupiah(p.sale_price)"></span>
                            <div class="w-7 h-7 rounded-lg bg-emerald-50 group-hover:bg-emerald-600 text-emerald-600 group-hover:text-white flex items-center justify-center text-xs transition">
                                <i class="fa-solid fa-plus"></i>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Pesan jika tidak ada produk cocok -->
            <div x-show="filteredProducts.length === 0" class="bg-white rounded-2xl border border-slate-200/80 p-12 text-center text-slate-400">
                <i class="fa-solid fa-box-open text-4xl mb-3 text-slate-300 block"></i>
                <p class="font-bold text-slate-700 text-sm">Tidak ada produk yang sesuai</p>
                <p class="text-xs text-slate-400 mt-1">Coba kata kunci lain atau tambahkan produk baru di katalog.</p>
            </div>
        </div>

        <!-- KOLOM KANAN: KERANJANG KASIR / CHECKOUT (5 atau 4 Kolom) -->
        <div class="lg:col-span-5 xl:col-span-4 space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md p-4 flex flex-col justify-between">
                
                <!-- Header Keranjang & Pelanggan -->
                <div>
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-cart-shopping text-emerald-600 text-sm"></i>
                            <h2 class="font-bold text-slate-900 text-sm">Keranjang Transaksi</h2>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 font-mono" x-text="cart.length + ' item'"></span>
                        </div>
                        <button type="button" @click="clearCart()" x-show="cart.length > 0" class="text-xs text-rose-500 hover:text-rose-700 font-semibold cursor-pointer">
                            Kosongkan
                        </button>
                    </div>

                    <!-- Pilih Pelanggan -->
                    <div class="mt-3 bg-slate-50 p-2.5 rounded-xl border border-slate-200/80 space-y-2">
                        <div class="flex items-center justify-between">
                            <label class="text-[11px] font-bold text-slate-700">Pelanggan</label>
                            <button type="button" @click="isNewCustomer = !isNewCustomer" class="text-[10px] text-blue-600 hover:underline font-semibold cursor-pointer">
                                <span x-text="isNewCustomer ? 'Pilih Kontak Terdaftar' : '+ Pelanggan Baru / Walk-in'"></span>
                            </button>
                        </div>

                        <!-- Pilih dari kontak jika bukan baru -->
                        <div x-show="!isNewCustomer">
                            <select x-model="selectedContactId" class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <option value="">Pelanggan Umum (Walk-in / Cash)</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone ?: 'No Telp -' }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Input teks pelanggan baru -->
                        <div x-show="isNewCustomer" class="space-y-1.5">
                            <input type="text" x-model="newCustomerName" placeholder="Nama Pelanggan Baru..." class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            <input type="text" x-model="newCustomerPhone" placeholder="No. WhatsApp / HP (Opsional)..." class="w-full px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        </div>
                    </div>

                    <!-- Daftar Item dalam Keranjang -->
                    <div class="mt-3 divide-y divide-slate-100 max-h-60 overflow-y-auto pr-1">
                        <template x-for="(item, index) in cart" :key="index">
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-bold text-slate-800 text-xs truncate" x-text="item.name"></h4>
                                    <span class="text-[11px] font-mono text-slate-500" x-text="formatRupiah(item.price) + ' / ' + item.unit"></span>
                                </div>

                                <!-- Stepper Qty -->
                                <div class="flex items-center space-x-1.5">
                                    <button type="button" @click="decreaseQty(index)" class="w-6 h-6 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs cursor-pointer font-bold">
                                        -
                                    </button>
                                    <input type="number" min="1" x-model.number="item.qty" class="w-10 text-center font-bold text-xs py-0.5 bg-slate-50 border border-slate-200 rounded-md focus:bg-white focus:outline-none">
                                    <button type="button" @click="increaseQty(index)" class="w-6 h-6 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center text-xs cursor-pointer font-bold">
                                        +
                                    </button>
                                </div>

                                <!-- Subtotal & Hapus -->
                                <div class="text-right pl-2">
                                    <p class="font-bold text-xs text-slate-900 font-mono" x-text="formatRupiah(item.price * item.qty)"></p>
                                    <button type="button" @click="removeItem(index)" class="text-[10px] text-rose-500 hover:text-rose-700 cursor-pointer">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </template>

                        <div x-show="cart.length === 0" class="py-10 text-center text-slate-400">
                            <i class="fa-solid fa-basket-shopping text-3xl mb-2 text-slate-200 block"></i>
                            <p class="text-xs font-semibold">Keranjang masih kosong</p>
                            <p class="text-[11px] text-slate-400">Pilih produk di katalog sebelah kiri</p>
                        </div>
                    </div>
                </div>

                <!-- Bagian Bawah: Perhitungan & Pembayaran -->
                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2.5">
                    
                    <!-- Subtotal, Diskon, Pajak -->
                    <div class="space-y-1 text-xs">
                        <div class="flex justify-between text-slate-500">
                            <span>Subtotal</span>
                            <span class="font-mono font-semibold text-slate-700" x-text="formatRupiah(subtotal)"></span>
                        </div>
                        <div class="flex justify-between items-center text-slate-500">
                            <span>Diskon (Rp)</span>
                            <input type="number" x-model.number="discountAmount" placeholder="0" class="w-24 px-2 py-0.5 text-right bg-slate-50 border border-slate-200 rounded-md text-xs font-mono focus:bg-white">
                        </div>
                        <div class="flex justify-between items-center text-slate-500">
                            <span>Pajak PPN (Rp)</span>
                            <input type="number" x-model.number="taxAmount" placeholder="0" class="w-24 px-2 py-0.5 text-right bg-slate-50 border border-slate-200 rounded-md text-xs font-mono focus:bg-white">
                        </div>
                        <div class="flex justify-between items-baseline pt-2 border-t border-slate-200 text-slate-900">
                            <span class="font-bold text-sm">TOTAL BAYAR</span>
                            <span class="font-black text-xl text-emerald-600 font-mono" x-text="formatRupiah(totalAmount)"></span>
                        </div>
                    </div>

                    <!-- Pilihan Metode Pembayaran -->
                    <div class="pt-2">
                        <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Metode Pembayaran</label>
                        <div class="grid grid-cols-4 gap-1.5 text-center text-[10px]">
                            <label class="p-2 rounded-xl border cursor-pointer transition" :class="paymentType === 'cash' ? 'border-emerald-600 bg-emerald-50 text-emerald-800 font-bold' : 'border-slate-200 text-slate-600'">
                                <input type="radio" name="payment_type" value="cash" x-model="paymentType" class="sr-only">
                                <i class="fa-solid fa-money-bill-wave block text-sm mb-0.5"></i>
                                <span>Tunai</span>
                            </label>
                            <label class="p-2 rounded-xl border cursor-pointer transition" :class="paymentType === 'qris' ? 'border-emerald-600 bg-emerald-50 text-emerald-800 font-bold' : 'border-slate-200 text-slate-600'">
                                <input type="radio" name="payment_type" value="qris" x-model="paymentType" class="sr-only">
                                <i class="fa-solid fa-qrcode block text-sm mb-0.5"></i>
                                <span>QRIS</span>
                            </label>
                            <label class="p-2 rounded-xl border cursor-pointer transition" :class="paymentType === 'transfer' ? 'border-emerald-600 bg-emerald-50 text-emerald-800 font-bold' : 'border-slate-200 text-slate-600'">
                                <input type="radio" name="payment_type" value="transfer" x-model="paymentType" class="sr-only">
                                <i class="fa-solid fa-building-columns block text-sm mb-0.5"></i>
                                <span>Transfer</span>
                            </label>
                            <label class="p-2 rounded-xl border cursor-pointer transition" :class="paymentType === 'credit' ? 'border-amber-600 bg-amber-50 text-amber-800 font-bold' : 'border-slate-200 text-slate-600'">
                                <input type="radio" name="payment_type" value="credit" x-model="paymentType" class="sr-only">
                                <i class="fa-solid fa-clock block text-sm mb-0.5"></i>
                                <span>Tempo</span>
                            </label>
                        </div>
                    </div>

                    <!-- Panel Input Uang Tunai & Kembalian (Khusus Tunai) -->
                    <div x-show="paymentType === 'cash'" class="bg-emerald-50/60 p-3 rounded-xl border border-emerald-100 space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-700">Uang Diterima:</span>
                            <input type="number" x-model.number="paidAmount" placeholder="0" class="w-32 px-3 py-1 text-right bg-white border border-emerald-300 rounded-lg font-bold text-emerald-900 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        </div>

                        <!-- Shortcut Tombol Uang Cepat -->
                        <div class="flex flex-wrap gap-1 pt-1">
                            <button type="button" @click="paidAmount = totalAmount" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-200 rounded-md text-[10px] font-bold text-emerald-800 cursor-pointer">
                                Uang Pas
                            </button>
                            <button type="button" @click="paidAmount = 50000" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-200 rounded-md text-[10px] font-bold text-emerald-800 cursor-pointer">
                                50.000
                            </button>
                            <button type="button" @click="paidAmount = 100000" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-200 rounded-md text-[10px] font-bold text-emerald-800 cursor-pointer">
                                100.000
                            </button>
                            <button type="button" @click="paidAmount = 200000" class="px-2 py-1 bg-white hover:bg-emerald-100 border border-emerald-200 rounded-md text-[10px] font-bold text-emerald-800 cursor-pointer">
                                200.000
                            </button>
                        </div>

                        <!-- Kembalian -->
                        <div class="flex justify-between items-center text-xs pt-1 border-t border-emerald-200/60">
                            <span class="font-semibold text-slate-600">Kembalian:</span>
                            <span class="font-extrabold text-sm font-mono" :class="changeAmount >= 0 ? 'text-emerald-700' : 'text-rose-600'" x-text="formatRupiah(Math.max(0, changeAmount))"></span>
                        </div>
                    </div>

                    <!-- Panel Jatuh Tempo (Khusus Tempo / Piutang) -->
                    <div x-show="paymentType === 'credit'" class="bg-amber-50 p-3 rounded-xl border border-amber-200 space-y-1.5 text-xs">
                        <label class="block font-bold text-amber-800">Tanggal Jatuh Tempo Piutang:</label>
                        <input type="date" x-model="dueDate" class="w-full px-3 py-1.5 bg-white border border-amber-300 rounded-lg text-xs font-semibold text-slate-800">
                        <p class="text-[10px] text-amber-700">Transaksi dicatat sebagai Piutang Usaha yang belum tertagih.</p>
                    </div>

                    <!-- Tombol Eksekusi Bayar -->
                    <button type="button" @click="processPayment()" :disabled="cart.length === 0 || isSubmitting"
                            :class="cart.length === 0 || isSubmitting ? 'opacity-50 cursor-not-allowed bg-slate-300' : 'bg-emerald-600 hover:bg-emerald-700 shadow-md shadow-emerald-600/30 cursor-pointer'"
                            class="w-full py-3.5 text-white font-extrabold text-sm rounded-xl transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-check-circle" x-show="!isSubmitting"></i>
                        <span x-text="isSubmitting ? 'Memproses Transaksi...' : 'SELESAIKAN & CETAK NOTA'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL SUKSES TRANSAKSI -->
    <div x-show="successModalOpen" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <div x-show="successModalOpen" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

            <div x-show="successModalOpen" class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full border border-slate-200 p-6 text-center">
                
                <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center text-3xl mb-4 animate-bounce">
                    <i class="fa-solid fa-check"></i>
                </div>

                <h3 class="text-lg font-black text-slate-900">Pembayaran Berhasil!</h3>
                <p class="text-xs text-slate-500 mt-1" x-text="'No. Invoice: ' + lastInvoiceNumber"></p>

                <div class="my-5 p-4 bg-slate-50 rounded-2xl border border-slate-100 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Total Transaksi</span>
                        <span class="font-bold text-slate-900 font-mono" x-text="formatRupiah(lastTotal)"></span>
                    </div>
                    <div class="flex justify-between text-slate-600" x-show="lastPaymentType === 'cash'">
                        <span>Uang Diterima</span>
                        <span class="font-mono text-slate-700" x-text="formatRupiah(lastPaid)"></span>
                    </div>
                    <div class="flex justify-between text-slate-900 font-bold pt-1 border-t border-slate-200" x-show="lastPaymentType === 'cash'">
                        <span class="text-emerald-700">Uang Kembalian</span>
                        <span class="text-emerald-700 font-mono text-sm" x-text="formatRupiah(lastChange)"></span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-2">
                    <a :href="lastThermalUrl" target="_blank" class="w-full py-2.5 bg-slate-900 hover:bg-black text-white font-bold rounded-xl text-xs transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Struk Kasir (Thermal 58/80mm)</span>
                    </a>
                    <a :href="lastInvoiceUrl" target="_blank" class="w-full py-2.5 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold rounded-xl text-xs transition flex items-center justify-center space-x-2">
                        <i class="fa-solid fa-file-invoice"></i>
                        <span>Lihat Faktur Invoice A4</span>
                    </a>
                    <button type="button" @click="resetForNewTransaction()" class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition">
                        + Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Script Alpine Data untuk Kasir POS -->
<script>
function posApp() {
    return {
        products: @json($products),
        searchQuery: '',
        selectedCategory: 'all',
        cart: [],
        selectedContactId: '',
        isNewCustomer: false,
        newCustomerName: '',
        newCustomerPhone: '',
        paymentType: 'cash',
        paidAmount: 0,
        discountAmount: 0,
        taxAmount: 0,
        dueDate: '{{ date('Y-m-d', strtotime('+30 days')) }}',
        isSubmitting: false,

        // Sukses state
        successModalOpen: false,
        lastInvoiceNumber: '',
        lastTotal: 0,
        lastPaid: 0,
        lastChange: 0,
        lastPaymentType: 'cash',
        lastInvoiceUrl: '#',
        lastThermalUrl: '#',

        get filteredProducts() {
            return this.products.filter(p => {
                const matchesCategory = this.selectedCategory === 'all' || p.category === this.selectedCategory;
                const query = this.searchQuery.toLowerCase().trim();
                const matchesSearch = !query || 
                    (p.name && p.name.toLowerCase().includes(query)) ||
                    (p.sku && p.sku.toLowerCase().includes(query)) ||
                    (p.barcode && p.barcode.toLowerCase().includes(query));
                return matchesCategory && matchesSearch;
            });
        },

        get subtotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        get totalAmount() {
            return Math.max(0, this.subtotal - (this.discountAmount || 0) + (this.taxAmount || 0));
        },

        get changeAmount() {
            if (this.paymentType !== 'cash') return 0;
            return (this.paidAmount || 0) - this.totalAmount;
        },

        addToCart(product) {
            const existing = this.cart.find(i => i.id === product.id);
            if (existing) {
                existing.qty += 1;
            } else {
                this.cart.push({
                    id: product.id,
                    name: product.name,
                    price: parseFloat(product.sale_price),
                    unit: product.unit || 'pcs',
                    qty: 1
                });
            }
            if (this.paymentType === 'cash' && this.paidAmount < this.totalAmount) {
                this.paidAmount = this.totalAmount;
            }
        },

        increaseQty(index) {
            this.cart[index].qty += 1;
        },

        decreaseQty(index) {
            if (this.cart[index].qty > 1) {
                this.cart[index].qty -= 1;
            } else {
                this.removeItem(index);
            }
        },

        removeItem(index) {
            this.cart.splice(index, 1);
        },

        clearCart() {
            this.cart = [];
            this.paidAmount = 0;
        },

        formatRupiah(number) {
            return 'Rp ' + Number(number || 0).toLocaleString('id-ID');
        },

        async processPayment() {
            if (this.cart.length === 0) return;

            if (this.paymentType === 'cash' && this.paidAmount < this.totalAmount) {
                alert('Jumlah uang yang dibayarkan kurang dari total tagihan.');
                return;
            }

            this.isSubmitting = true;

            const payload = {
                items: this.cart.map(i => ({
                    product_id: i.id,
                    product_name: i.name,
                    quantity: i.qty,
                    unit_price: i.price,
                    unit: i.unit
                })),
                contact_id: this.selectedContactId || null,
                customer_name: this.isNewCustomer ? this.newCustomerName : null,
                customer_phone: this.isNewCustomer ? this.newCustomerPhone : null,
                payment_type: this.paymentType,
                paid_amount: this.paymentType === 'cash' ? this.paidAmount : this.totalAmount,
                discount_amount: this.discountAmount || 0,
                tax_amount: this.taxAmount || 0,
                due_date: this.paymentType === 'credit' ? this.dueDate : null,
            };

            try {
                const response = await fetch('{{ route('sales.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                this.isSubmitting = false;

                if (data.success) {
                    this.lastInvoiceNumber = data.invoice_number;
                    this.lastTotal = data.total_amount;
                    this.lastPaid = this.paidAmount;
                    this.lastChange = data.change_amount;
                    this.lastPaymentType = this.paymentType;
                    this.lastInvoiceUrl = data.show_url;
                    this.lastThermalUrl = data.thermal_url;
                    this.successModalOpen = true;
                } else {
                    alert(data.message || 'Gagal menyimpan transaksi.');
                }
            } catch (e) {
                this.isSubmitting = false;
                alert('Terjadi kesalahan komunikasi dengan server.');
            }
        },

        resetForNewTransaction() {
            this.cart = [];
            this.selectedContactId = '';
            this.isNewCustomer = false;
            this.newCustomerName = '';
            this.newCustomerPhone = '';
            this.paidAmount = 0;
            this.discountAmount = 0;
            this.taxAmount = 0;
            this.successModalOpen = false;
        }
    }
}
</script>
@endsection

