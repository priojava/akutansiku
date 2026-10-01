@extends('layouts.app')

@section('title', 'Point of Sale (Kasir Ritel Modern)')

@section('content')
<div class="h-[calc(100vh-5.5rem)] flex flex-col -m-4 sm:-m-6 bg-slate-900 text-slate-100 overflow-hidden" x-data="{
    // Data State
    items: {{ json_encode($items) }},
    categories: {{ json_encode($categories) }},
    activeCategory: 'all',
    searchQuery: '',
    barcodeInput: '',
    
    // Cart State
    cart: [],
    customerId: '',
    warehouseId: '{{ $warehouse->id }}',
    paymentMethod: 'cash',
    accountId: '{{ $cashAccounts->first()?->id ?? '' }}',
    discountAmount: 0,
    selectedTaxId: '',
    taxes: {{ json_encode($taxes) }},
    paidAmountInput: 0,

    // Modals
    openShiftModal: {{ !$activeShift ? 'true' : 'false' }},
    closeShiftModal: false,
    successModal: false,
    lastReceiptUrl: '',
    lastTrxNumber: '',
    lastTotal: 0,
    lastPaid: 0,
    lastChange: 0,
    isSubmitting: false,

    // Methods
    filteredItems() {
        return this.items.filter(item => {
            const matchesCat = this.activeCategory === 'all' || item.category_id == this.activeCategory;
            const query = this.searchQuery.toLowerCase();
            const matchesSearch = !query || 
                item.name.toLowerCase().includes(query) || 
                (item.code && item.code.toLowerCase().includes(query)) ||
                (item.barcode && item.barcode.toLowerCase().includes(query));
            return matchesCat && matchesSearch;
        });
    },

    addToCart(item) {
        const existing = this.cart.find(c => c.id === item.id);
        if (existing) {
            existing.quantity += 1;
        } else {
            this.cart.push({
                id: item.id,
                name: item.name,
                code: item.code,
                unit: item.unit,
                unit_price: parseFloat(item.selling_price) || 0,
                cost_price: parseFloat(item.cost_price) || 0,
                quantity: 1,
                discount_percent: 0,
                type: item.type,
                maxStock: item.stock
            });
        }
        this.updatePaidAmount();
    },

    updateQty(index, delta) {
        this.cart[index].quantity += delta;
        if (this.cart[index].quantity <= 0) {
            this.cart.splice(index, 1);
        }
        this.updatePaidAmount();
    },

    removeFromCart(index) {
        this.cart.splice(index, 1);
        this.updatePaidAmount();
    },

    clearCart() {
        this.cart = [];
        this.paidAmountInput = 0;
        this.discountAmount = 0;
    },

    handleBarcode() {
        if (!this.barcodeInput.trim()) return;
        const code = this.barcodeInput.trim().toLowerCase();
        const found = this.items.find(i => 
            (i.barcode && i.barcode.toLowerCase() === code) || 
            (i.code && i.code.toLowerCase() === code)
        );

        if (found) {
            this.addToCart(found);
            this.barcodeInput = '';
        } else {
            alert('Barang dengan barcode / SKU ' + this.barcodeInput + ' tidak ditemukan.');
            this.barcodeInput = '';
        }
    },

    getSubtotal() {
        return this.cart.reduce((sum, item) => {
            const price = parseFloat(item.unit_price) || 0;
            const qty = parseFloat(item.quantity) || 0;
            const disc = parseFloat(item.discount_percent) || 0;
            return sum + (price * qty * (1 - (disc / 100)));
        }, 0);
    },

    getTaxAmount() {
        if (!this.selectedTaxId) return 0;
        const tax = this.taxes.find(t => t.id == this.selectedTaxId);
        if (!tax) return 0;
        const base = Math.max(0, this.getSubtotal() - (parseFloat(this.discountAmount) || 0));
        return base * ((parseFloat(tax.rate) || 0) / 100);
    },

    getTotal() {
        const base = Math.max(0, this.getSubtotal() - (parseFloat(this.discountAmount) || 0));
        return base + this.getTaxAmount();
    },

    getChange() {
        return Math.max(0, (parseFloat(this.paidAmountInput) || 0) - this.getTotal());
    },

    setExactPay() {
        this.paidAmountInput = this.getTotal();
    },

    addNominal(amount) {
        this.paidAmountInput = (parseFloat(this.paidAmountInput) || 0) + amount;
    },

    updatePaidAmount() {
        if (this.paymentMethod !== 'cash') {
            this.paidAmountInput = this.getTotal();
        }
    },

    async processCheckout() {
        if (this.cart.length === 0) {
            alert('Keranjang belanja masih kosong.');
            return;
        }

        const total = this.getTotal();
        const paid = parseFloat(this.paidAmountInput) || 0;

        if (paid < total - 0.01) {
            alert('Uang yang dibayarkan kurang dari total belanja.');
            return;
        }

        this.isSubmitting = true;

        const payload = {
            warehouse_id: this.warehouseId,
            customer_id: this.customerId || null,
            payment_method: this.paymentMethod,
            account_id: this.accountId || null,
            paid_amount: paid,
            discount_amount: parseFloat(this.discountAmount) || 0,
            tax_id: this.selectedTaxId || null,
            notes: 'Penjualan Kasir POS',
            items: this.cart.map(c => ({
                item_id: c.id,
                quantity: c.quantity,
                unit_price: c.unit_price,
                discount_percent: c.discount_percent || 0
            }))
        };

        try {
            const res = await fetch('{{ route('pos.checkout') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();

            if (data.success) {
                this.lastReceiptUrl = data.receipt_url;
                this.lastTrxNumber = data.transaction_number;
                this.lastTotal = data.total_amount;
                this.lastPaid = data.paid_amount;
                this.lastChange = data.change_amount;
                this.successModal = true;
                this.clearCart();
            } else {
                alert('Gagal: ' + (data.message || 'Terjadi kesalahan sistem.'));
            }
        } catch (err) {
            alert('Error jaringan atau server: ' + err.message);
        } finally {
            this.isSubmitting = false;
        }
    }
}">

    <!-- TOP BAR: Store Header, Shift Status & Fast Actions -->
    <header class="bg-slate-800/90 backdrop-blur-md border-b border-slate-700/80 px-4 py-2.5 flex items-center justify-between z-20 shrink-0">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-emerald-500 to-teal-400 flex items-center justify-center text-slate-900 font-black shadow-md shadow-emerald-500/20">
                <i class="fa-solid fa-cash-register text-sm"></i>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <span class="font-extrabold text-sm text-white tracking-wide">{{ $company->name }}</span>
                    <span class="text-[10px] px-1.5 py-0.2 rounded bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 font-bold uppercase">POS V2</span>
                </div>
                <div class="text-[11px] text-slate-400 flex items-center space-x-2">
                    <span><i class="fa-solid fa-shop text-[9px] mr-1"></i> {{ $warehouse->name }}</span>
                    <span>&bull;</span>
                    <span><i class="fa-solid fa-user-tie text-[9px] mr-1"></i> {{ auth()->user()->name }}</span>
                </div>
            </div>
        </div>

        <!-- Shift & Navigation Controls -->
        <div class="flex items-center space-x-2">
            @if($activeShift)
                <div class="hidden sm:flex items-center space-x-2 bg-emerald-950/60 border border-emerald-500/30 px-3 py-1.5 rounded-xl text-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-emerald-300 font-bold">Shift Aktif</span>
                    <span class="text-slate-400 text-[10px]">Modal: Rp {{ number_format($activeShift->opening_cash, 0) }}</span>
                </div>
                <button type="button" @click="closeShiftModal = true" class="bg-rose-500/20 hover:bg-rose-500/30 text-rose-300 border border-rose-500/30 text-xs font-bold px-3 py-1.5 rounded-xl transition flex items-center space-x-1.5 cursor-pointer">
                    <i class="fa-solid fa-power-off"></i>
                    <span>Tutup Shift</span>
                </button>
            @else
                <button type="button" @click="openShiftModal = true" class="bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-md shadow-emerald-500/20 transition flex items-center space-x-1.5 cursor-pointer">
                    <i class="fa-solid fa-key"></i>
                    <span>Buka Shift Kasir</span>
                </button>
            @endif

            <a href="{{ route('pos.history') }}" class="bg-slate-700/60 hover:bg-slate-700 border border-slate-600 text-slate-200 text-xs font-semibold px-3 py-1.5 rounded-xl transition flex items-center space-x-1 open-in-tab" data-tab-title="Riwayat Kasir">
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span class="hidden md:inline">Riwayat Transaksi</span>
            </a>

            <a href="{{ route('pos.shifts') }}" class="bg-slate-700/60 hover:bg-slate-700 border border-slate-600 text-slate-200 text-xs font-semibold px-3 py-1.5 rounded-xl transition flex items-center space-x-1 open-in-tab" data-tab-title="Audit Shift">
                <i class="fa-solid fa-clipboard-list"></i>
                <span class="hidden md:inline">Audit Shift</span>
            </a>
        </div>
    </header>

    <!-- MAIN INTERFACE: Split Left (Product Catalog) & Right (Fast Cart Panel) -->
    <div class="flex-1 flex flex-col lg:flex-row overflow-hidden">

        <!-- LEFT PANEL: Barcode Scan, Categories & Product Grid -->
        <div class="flex-1 flex flex-col min-w-0 border-r border-slate-800 bg-slate-900/60">
            <!-- Search & Barcode Header -->
            <div class="p-3 bg-slate-800/40 border-b border-slate-800 flex flex-wrap items-center gap-2">
                <!-- Barcode Scanner Input -->
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-barcode absolute left-3 top-2.5 text-slate-400 text-sm"></i>
                    <input type="text" x-model="barcodeInput" @keydown.enter.prevent="handleBarcode()" placeholder="Scan Barcode / Tekan Enter..." autofocus
                           class="w-full bg-slate-800 border border-slate-700 rounded-xl pl-9 pr-3 py-2 text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500 font-mono">
                </div>

                <!-- Text Search -->
                <div class="relative flex-1 min-w-[200px]">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                    <input type="text" x-model="searchQuery" placeholder="Cari nama barang atau SKU..."
                           class="w-full bg-slate-800 border border-slate-700 rounded-xl pl-8 pr-3 py-2 text-xs text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/50 focus:border-emerald-500">
                </div>
            </div>

            <!-- Categories Horizontal Pills -->
            <div class="px-3 py-2 bg-slate-800/20 border-b border-slate-800 flex items-center space-x-2 overflow-x-auto no-scrollbar shrink-0">
                <button type="button" @click="activeCategory = 'all'"
                        :class="activeCategory === 'all' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-800 text-slate-300 hover:bg-slate-700'"
                        class="px-3 py-1.5 rounded-xl text-xs whitespace-nowrap transition cursor-pointer">
                    Semua Produk
                </button>
                <template x-for="cat in categories" :key="cat.id">
                    <button type="button" @click="activeCategory = cat.id"
                            :class="activeCategory == cat.id ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-800 text-slate-300 hover:bg-slate-700'"
                            class="px-3 py-1.5 rounded-xl text-xs whitespace-nowrap transition cursor-pointer"
                            x-text="cat.name">
                    </button>
                </template>
            </div>

            <!-- Product Grid -->
            <div class="flex-1 p-3 overflow-y-auto">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 gap-2.5">
                    <template x-for="item in filteredItems()" :key="item.id">
                        <div @click="addToCart(item)"
                             class="bg-slate-800/80 hover:bg-slate-750 border border-slate-700/80 hover:border-emerald-500/50 rounded-2xl p-2.5 flex flex-col justify-between cursor-pointer transition transform active:scale-95 group shadow-xs">
                            <div>
                                <div class="flex items-center justify-between text-[10px] text-slate-400 font-mono mb-1">
                                    <span x-text="item.code"></span>
                                    <span :class="item.stock > 0 ? 'text-emerald-400 bg-emerald-950/60 border border-emerald-800/50' : 'text-rose-400 bg-rose-950/60 border border-rose-800/50'"
                                          class="px-1.5 py-0.2 rounded font-bold"
                                          x-text="item.type === 'inventory' ? 'Stok: ' + item.stock : 'Jasa'"></span>
                                </div>
                                <h4 class="font-bold text-xs text-white line-clamp-2 group-hover:text-emerald-300 transition" x-text="item.name"></h4>
                            </div>
                            <div class="mt-2 pt-2 border-t border-slate-700/60 flex items-center justify-between">
                                <span class="font-black text-sm text-emerald-400">
                                    Rp <span x-text="Number(item.selling_price).toLocaleString('id-ID')"></span>
                                </span>
                                <div class="w-6 h-6 rounded-lg bg-emerald-600/20 group-hover:bg-emerald-600 text-emerald-400 group-hover:text-white flex items-center justify-center text-xs transition">
                                    <i class="fa-solid fa-plus"></i>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="filteredItems().length === 0" class="h-64 flex flex-col items-center justify-center text-slate-500 text-xs">
                    <i class="fa-solid fa-box-open text-4xl mb-2 text-slate-600"></i>
                    <span>Tidak ada barang yang cocok dengan pencarian.</span>
                </div>
            </div>
        </div>

        <!-- RIGHT PANEL: CART & CHECKOUT TERMINAL -->
        <div class="w-full lg:w-[420px] xl:w-[460px] flex flex-col bg-slate-850 border-t lg:border-t-0 border-slate-800 shrink-0">
            <!-- Cart Header & Customer Selector -->
            <div class="p-3 border-b border-slate-800 bg-slate-800/60 space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-1.5 text-xs font-bold text-white">
                        <i class="fa-solid fa-bag-shopping text-emerald-400"></i>
                        <span>Keranjang Belanja</span>
                        <span class="bg-emerald-500/20 text-emerald-400 px-2 py-0.2 rounded-full text-[10px]" x-text="cart.length + ' item'"></span>
                    </div>
                    <button type="button" @click="clearCart()" x-show="cart.length > 0" class="text-[11px] text-rose-400 hover:text-rose-300 transition">
                        Kosongkan
                    </button>
                </div>

                <!-- Customer Dropdown -->
                <div class="flex items-center space-x-2">
                    <select x-model="customerId" class="flex-1 bg-slate-800 border border-slate-700 text-slate-200 text-xs rounded-xl px-2.5 py-1.5 focus:outline-none focus:border-emerald-500">
                        <option value="">-- Pelanggan Umum / Guest --</option>
                        @foreach($customers as $cust)
                            <option value="{{ $cust->id }}">{{ $cust->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Cart Items Scroll List -->
            <div class="flex-1 p-3 overflow-y-auto space-y-2">
                <template x-for="(cItem, index) in cart" :key="index">
                    <div class="bg-slate-800/70 border border-slate-700/60 rounded-2xl p-2.5 flex items-center justify-between">
                        <div class="flex-1 min-w-0 pr-2">
                            <div class="font-bold text-xs text-white truncate" x-text="cItem.name"></div>
                            <div class="text-[11px] text-slate-400">
                                Rp <span x-text="Number(cItem.unit_price).toLocaleString('id-ID')"></span> / <span x-text="cItem.unit"></span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 shrink-0">
                            <!-- Qty Adjuster -->
                            <div class="flex items-center bg-slate-900 border border-slate-700 rounded-xl overflow-hidden">
                                <button type="button" @click="updateQty(index, -1)" class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                    <i class="fa-solid fa-minus text-[9px]"></i>
                                </button>
                                <span class="w-8 text-center text-xs font-bold text-white" x-text="cItem.quantity"></span>
                                <button type="button" @click="updateQty(index, 1)" class="w-6 h-6 flex items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800 transition">
                                    <i class="fa-solid fa-plus text-[9px]"></i>
                                </button>
                            </div>

                            <!-- Line Total -->
                            <div class="w-20 text-right font-black text-xs text-emerald-400">
                                Rp <span x-text="(cItem.quantity * cItem.unit_price).toLocaleString('id-ID')"></span>
                            </div>

                            <!-- Remove Button -->
                            <button type="button" @click="removeFromCart(index)" class="text-slate-500 hover:text-rose-400 p-1 transition">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                    </div>
                </template>

                <div x-show="cart.length === 0" class="h-full flex flex-col items-center justify-center text-slate-500 text-xs py-10">
                    <i class="fa-solid fa-cart-shopping text-3xl mb-2 text-slate-700"></i>
                    <span>Pilih produk dari katalog di sebelah kiri untuk memulai belanja.</span>
                </div>
            </div>

            <!-- Cart Calculation & Payment Bar -->
            <div class="p-3 border-t border-slate-800 bg-slate-800/80 space-y-2.5 shrink-0">
                <!-- Summary Lines -->
                <div class="space-y-1 text-xs">
                    <div class="flex justify-between text-slate-400">
                        <span>Subtotal</span>
                        <span class="font-bold text-slate-200">Rp <span x-text="getSubtotal().toLocaleString('id-ID')"></span></span>
                    </div>

                    <div class="flex justify-between items-center text-slate-400">
                        <span>Diskon Belanja</span>
                        <input type="number" step="any" min="0" x-model="discountAmount" @input="updatePaidAmount()" placeholder="0"
                               class="w-24 bg-slate-900 border border-slate-700 text-right px-2 py-0.5 text-xs text-white rounded-lg focus:outline-none">
                    </div>

                    <div class="flex justify-between items-center text-slate-400">
                        <span>Pajak (PPN)</span>
                        <select x-model="selectedTaxId" @change="updatePaidAmount()" class="bg-slate-900 border border-slate-700 text-slate-200 text-xs rounded-lg px-2 py-0.5 focus:outline-none">
                            <option value="">Non-PPN (0%)</option>
                            <template x-for="tax in taxes" :key="tax.id">
                                <option :value="tax.id" x-text="tax.name + ' (' + tax.rate + '%)'"></option>
                            </template>
                        </select>
                    </div>

                    <div class="pt-2 border-t border-slate-700 flex justify-between items-center">
                        <span class="font-black text-sm text-white">TOTAL BELANJA</span>
                        <span class="font-black text-xl text-emerald-400">Rp <span x-text="getTotal().toLocaleString('id-ID')"></span></span>
                    </div>
                </div>

                <!-- Payment Method Toggle -->
                <div>
                    <div class="grid grid-cols-4 gap-1.5 text-xs">
                        <button type="button" @click="paymentMethod = 'cash'"
                                :class="paymentMethod === 'cash' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-800 text-slate-400 hover:bg-slate-700'"
                                class="py-2 rounded-xl border border-slate-700 flex flex-col items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-money-bill-wave mb-1"></i>
                            <span class="text-[10px]">Tunai</span>
                        </button>
                        <button type="button" @click="paymentMethod = 'qris'; updatePaidAmount();"
                                :class="paymentMethod === 'qris' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-800 text-slate-400 hover:bg-slate-700'"
                                class="py-2 rounded-xl border border-slate-700 flex flex-col items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-qrcode mb-1"></i>
                            <span class="text-[10px]">QRIS</span>
                        </button>
                        <button type="button" @click="paymentMethod = 'transfer'; updatePaidAmount();"
                                :class="paymentMethod === 'transfer' ? 'bg-blue-600 text-white font-bold' : 'bg-slate-800 text-slate-400 hover:bg-slate-700'"
                                class="py-2 rounded-xl border border-slate-700 flex flex-col items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-building-columns mb-1"></i>
                            <span class="text-[10px]">Transfer</span>
                        </button>
                        <button type="button" @click="paymentMethod = 'card'; updatePaidAmount();"
                                :class="paymentMethod === 'card' ? 'bg-purple-600 text-white font-bold' : 'bg-slate-800 text-slate-400 hover:bg-slate-700'"
                                class="py-2 rounded-xl border border-slate-700 flex flex-col items-center justify-center transition cursor-pointer">
                            <i class="fa-solid fa-credit-card mb-1"></i>
                            <span class="text-[10px]">Kartu/EDC</span>
                        </button>
                    </div>
                </div>

                <!-- Cash Payment Panel (Only shown if paymentMethod is cash) -->
                <div x-show="paymentMethod === 'cash'" class="space-y-1.5 pt-1">
                    <!-- Quick Nominal Pills -->
                    <div class="grid grid-cols-4 gap-1">
                        <button type="button" @click="setExactPay()" class="py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold rounded-lg border border-slate-700 transition">
                            Uang Pas
                        </button>
                        <button type="button" @click="addNominal(20000)" class="py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold rounded-lg border border-slate-700 transition">
                            +20k
                        </button>
                        <button type="button" @click="addNominal(50000)" class="py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold rounded-lg border border-slate-700 transition">
                            +50k
                        </button>
                        <button type="button" @click="addNominal(100000)" class="py-1 bg-slate-800 hover:bg-slate-700 text-slate-300 text-[10px] font-bold rounded-lg border border-slate-700 transition">
                            +100k
                        </button>
                    </div>

                    <!-- Paid Input & Change Calculator -->
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-[10px] text-slate-400 mb-0.5">Uang Diterima (Rp)</label>
                            <input type="number" step="any" min="0" x-model="paidAmountInput"
                                   class="w-full bg-slate-900 border border-slate-700 text-white font-bold text-sm px-2.5 py-1.5 rounded-xl focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[10px] text-slate-400 mb-0.5">Kembalian</label>
                            <div class="bg-slate-900 border border-slate-700 text-emerald-400 font-black text-sm px-2.5 py-1.5 rounded-xl text-right">
                                Rp <span x-text="getChange().toLocaleString('id-ID')"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- BIG CHECKOUT BUTTON -->
                <button type="button" @click="processCheckout()" :disabled="isSubmitting || cart.length === 0"
                        class="w-full py-3 rounded-2xl bg-gradient-to-r from-emerald-600 via-teal-600 to-emerald-500 hover:from-emerald-500 hover:to-teal-500 text-white font-black text-sm tracking-wide shadow-lg shadow-emerald-500/20 flex items-center justify-center space-x-2 transition disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer active:scale-98">
                    <template x-if="!isSubmitting">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-circle-check text-base"></i>
                            <span>BAYAR SEKARANG</span>
                        </div>
                    </template>
                    <template x-if="isSubmitting">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                            <span>Memproses Transaksi...</span>
                        </div>
                    </template>
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL 1: BUKA SHIFT KASIR -->
    <div x-show="openShiftModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
        <div class="bg-slate-900 rounded-3xl border border-slate-700 max-w-md w-full p-6 shadow-2xl relative z-10 text-white">
            <form method="POST" action="{{ route('pos.open_shift') }}">
                @csrf
                <input type="hidden" name="warehouse_id" value="{{ $warehouse->id }}">

                <div class="text-center mb-5">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600/20 text-emerald-400 border border-emerald-500/30 flex items-center justify-center mx-auto mb-2 text-xl font-bold">
                        <i class="fa-solid fa-cash-register"></i>
                    </div>
                    <h3 class="text-lg font-black">Buka Shift Kasir Baru</h3>
                    <p class="text-xs text-slate-400 mt-1">Masukkan modal awal uang kembalian pada laci kasir (Cash Drawer)</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Modal Awal Kasir (Rp) <span class="text-rose-400">*</span></label>
                        <input type="number" step="any" min="0" name="opening_cash" value="100000" required autofocus
                               class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-base font-black text-emerald-400 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <p class="text-[11px] text-slate-500 mt-1">Contoh: Rp 100.000 atau Rp 200.000</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Catatan Tambahan</label>
                        <textarea name="notes" rows="2" placeholder="Catatan pergantian kasir pagi/sore..." class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center space-x-2">
                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs py-3 rounded-xl shadow-lg shadow-emerald-500/20 transition">
                        Buka Sesi Kasir & Mulai Penjualan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: TUTUP SHIFT KASIR -->
    <div x-show="closeShiftModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" @click="closeShiftModal = false"></div>
        <div class="bg-slate-900 rounded-3xl border border-slate-700 max-w-md w-full p-6 shadow-2xl relative z-10 text-white">
            <form method="POST" action="{{ route('pos.close_shift') }}">
                @csrf
                <div class="text-center mb-5">
                    <div class="w-12 h-12 rounded-2xl bg-rose-600/20 text-rose-400 border border-rose-500/30 flex items-center justify-center mx-auto mb-2 text-xl font-bold">
                        <i class="fa-solid fa-power-off"></i>
                    </div>
                    <h3 class="text-lg font-black">Tutup Shift Kasir & Rekapitulasi</h3>
                    <p class="text-xs text-slate-400 mt-1">Hitung uang fisik di laci kasir dan masukkan untuk audit selisih</p>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Total Uang Fisik di Laci Kas (Rp) <span class="text-rose-400">*</span></label>
                        <input type="number" step="any" min="0" name="actual_cash" required autofocus placeholder="0"
                               class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-base font-black text-rose-400 focus:outline-none focus:ring-2 focus:ring-rose-500">
                        <p class="text-[11px] text-slate-500 mt-1">Modal awal + seluruh uang tunai yang terkumpul</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Catatan Tutup Shift</label>
                        <textarea name="notes" rows="2" placeholder="Keterangan fisik uang, kendala kasir, dll..." class="w-full bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2 text-xs text-slate-200 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                    </div>
                </div>

                <div class="mt-6 flex items-center space-x-2">
                    <button type="button" @click="closeShiftModal = false" class="px-4 py-3 rounded-xl border border-slate-700 text-slate-300 text-xs font-bold hover:bg-slate-800 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 bg-rose-600 hover:bg-rose-500 text-white font-bold text-xs py-3 rounded-xl shadow-lg shadow-rose-500/20 transition">
                        Konfirmasi Tutup Shift Kasir
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: TRANSAKSI BERHASIL & CETAK STRUK -->
    <div x-show="successModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div class="fixed inset-0 bg-slate-950/80 backdrop-blur-sm" @click="successModal = false"></div>
        <div class="bg-slate-900 rounded-3xl border border-emerald-500/40 max-w-sm w-full p-6 shadow-2xl relative z-10 text-white text-center">
            <div class="w-14 h-14 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-emerald-400 flex items-center justify-center mx-auto mb-3 text-2xl animate-bounce">
                <i class="fa-solid fa-check"></i>
            </div>
            <h3 class="text-xl font-black text-white">Transaksi Berhasil!</h3>
            <div class="font-mono text-xs text-slate-400 mt-1" x-text="lastTrxNumber"></div>

            <div class="my-4 p-3.5 bg-slate-800/80 rounded-2xl border border-slate-700/80 text-xs space-y-1.5 text-left">
                <div class="flex justify-between text-slate-400">
                    <span>Total Belanja:</span>
                    <span class="font-bold text-white">Rp <span x-text="Number(lastTotal).toLocaleString('id-ID')"></span></span>
                </div>
                <div class="flex justify-between text-slate-400">
                    <span>Uang Diterima:</span>
                    <span class="font-bold text-white">Rp <span x-text="Number(lastPaid).toLocaleString('id-ID')"></span></span>
                </div>
                <div class="flex justify-between text-emerald-400 font-black text-sm pt-1 border-t border-slate-700">
                    <span>Kembalian:</span>
                    <span>Rp <span x-text="Number(lastChange).toLocaleString('id-ID')"></span></span>
                </div>
            </div>

            <div class="space-y-2">
                <a :href="lastReceiptUrl" target="_blank" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-black text-xs py-3 rounded-xl shadow-lg shadow-emerald-500/20 transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Struk Thermal (58mm/80mm)</span>
                </a>
                <button type="button" @click="successModal = false" class="w-full bg-slate-800 hover:bg-slate-700 border border-slate-700 text-slate-200 font-bold text-xs py-2.5 rounded-xl transition">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
