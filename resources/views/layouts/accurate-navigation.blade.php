@php
    $currentUser = $currentUser ?? auth()->user() ?? \App\Models\User::first();
    $currentRole = $currentRole ?? ($currentUser ? $currentUser->getRoleInCompany($company->id ?? 1) : 'admin');
    $activeCompanyCoaCount = $activeCompanyCoaCount ?? (isset($company) && $company->id ? \App\Models\Account::where('company_id', $company->id)->count() : 120);
    $isSuperAdmin = $currentUser && ($currentUser->is_superadmin || $currentUser->email === 'superadmin@dapurgemoy.com' || request()->is('superadmin*'));
@endphp

<!-- ACCURATE ONLINE DOCK & FLYOUT LAUNCHER -->
<!-- Disesuaikan 100% dengan Struktur Menu Asli Aplikasi Anda -->
<div x-data="{
    activeDrawer: null,
    searchQuery: '',
    isPinned: false,
    toggleDrawer(menuKey) {
        if (this.activeDrawer === menuKey) {
            this.activeDrawer = null;
        } else {
            this.activeDrawer = menuKey;
            this.searchQuery = '';
        }
    },
    closeDrawer() {
        if (!this.isPinned) {
            this.activeDrawer = null;
        }
    },
    openTabAndClose(url, title, icon) {
        try {
            if (window.TabManager && typeof window.TabManager.openTab === 'function') {
                window.TabManager.openTab(url, title, icon);
            } else if (window.top && window.top.TabManager && typeof window.top.TabManager.openTab === 'function') {
                window.top.TabManager.openTab(url, title, icon);
            } else if (typeof window.openParentTab === 'function') {
                window.openParentTab(url, title, icon);
            } else {
                window.location.href = url;
            }
        } catch (e) {
            console.error('Error opening tab:', e);
            window.location.href = url;
        }
        this.closeDrawer();
    },
    matchesSearch(title) {
        if (!this.searchQuery.trim()) return true;
        return title.toLowerCase().includes(this.searchQuery.toLowerCase());
    }
}" 
@keydown.escape.window="activeDrawer = null" 
class="relative flex shrink-0">

    <!-- 1. SLIM ICON DOCK (Sesuai Menu Asli Anda) -->
    <div x-show="navMode === 'dock'" 
         class="w-16 bg-[#0f172a] border-r border-slate-800 flex flex-col justify-between items-center py-2 z-30 select-none shadow-md shrink-0 h-[calc(100vh-4rem)]">
        
        <!-- DAFTAR IKON MODUL (Top Stack) -->
        <div class="w-full flex flex-col items-center space-y-1 overflow-y-auto no-scrollbar py-1">
            
            <!-- 1. DASHBOARD UTAMA -->
            <button type="button" 
                    @click="openTabAndClose('{{ route('dashboard') }}', 'Dashboard', 'fa-solid fa-chart-pie')"
                    class="w-12 h-11 rounded-xl flex flex-col items-center justify-center text-slate-400 hover:text-white hover:bg-slate-800/80 transition group cursor-pointer"
                    title="Dashboard Utama">
                <i class="fa-solid fa-gauge-high text-base text-blue-400 group-hover:scale-110 transition-transform"></i>
                <span class="text-[9px] font-semibold text-slate-400 group-hover:text-white mt-0.5">Home</span>
            </button>

            <div class="w-8 h-[1px] bg-slate-800 my-1"></div>

            <!-- 2. TRANSAKSI (Sesuai Menu Transaksi Anda) -->
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('transaksi')"
                        :class="activeDrawer === 'transaksi' ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-money-bill-transfer text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Transaksi</span>
                </button>
                <div x-show="activeDrawer !== 'transaksi'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-indigo-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Transaksi & Jurnal</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-indigo-600"></span>
                </div>
            </div>

            <!-- 3. MASTER DATA (COA, Dept, Proyek, Pajak, dll) -->
            @if(!in_array($currentRole, ['staff', 'cashier']))
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('master')"
                        :class="activeDrawer === 'master' ? 'bg-sky-600 text-white shadow-lg shadow-sky-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-database text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Master</span>
                </button>
                <div x-show="activeDrawer !== 'master'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-sky-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Master Data & COA</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-sky-600"></span>
                </div>
            </div>
            @endif

            <!-- 4. PERSEDIAAN / INVENTORY -->
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('persediaan')"
                        :class="activeDrawer === 'persediaan' ? 'bg-amber-600 text-white shadow-lg shadow-amber-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-boxes-stacked text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Persediaan</span>
                </button>
                <div x-show="activeDrawer !== 'persediaan'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-amber-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Persediaan & Stok</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-amber-600"></span>
                </div>
            </div>

            <!-- 5. PEMBELIAN (AP) -->
            @if(!in_array($currentRole, ['staff', 'cashier']))
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('pembelian')"
                        :class="activeDrawer === 'pembelian' ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-cart-shopping text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Pembelian</span>
                </button>
                <div x-show="activeDrawer !== 'pembelian'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-blue-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Pembelian & Hutang (AP)</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-blue-600"></span>
                </div>
            </div>
            @endif

            <!-- 6. PENJUALAN (AR) -->
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('penjualan')"
                        :class="activeDrawer === 'penjualan' ? 'bg-purple-600 text-white shadow-lg shadow-purple-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-file-invoice-dollar text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Penjualan</span>
                </button>
                <div x-show="activeDrawer !== 'penjualan'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-purple-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Penjualan & Piutang (AR)</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-purple-600"></span>
                </div>
            </div>

            <!-- 7. KASIR POS (RITEL) -->
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('pos')"
                        :class="activeDrawer === 'pos' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-cash-register text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Kasir POS</span>
                </button>
                <div x-show="activeDrawer !== 'pos'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-emerald-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Kasir POS (Ritel)</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-emerald-600"></span>
                </div>
            </div>

            <!-- 8. ASET TETAP -->
            @if(!in_array($currentRole, ['staff', 'cashier']))
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('aset')"
                        :class="activeDrawer === 'aset' ? 'bg-teal-600 text-white shadow-lg shadow-teal-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-cubes text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Aset Tetap</span>
                </button>
                <div x-show="activeDrawer !== 'aset'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-teal-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Aset Tetap & Depresiasi</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-teal-600"></span>
                </div>
            </div>
            @endif

            <!-- 9. LAPORAN KEUANGAN -->
            @if(!in_array($currentRole, ['staff', 'cashier']))
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('laporan')"
                        :class="activeDrawer === 'laporan' ? 'bg-purple-600 text-white shadow-lg shadow-purple-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-chart-column text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">Laporan</span>
                </button>
                <div x-show="activeDrawer !== 'laporan'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-purple-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Laporan Keuangan</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-purple-600"></span>
                </div>
            </div>
            @endif

            <!-- 10. SUPER ADMIN SAAS (Khusus Superadmin) -->
            @if($isSuperAdmin)
            <div class="relative group w-full flex justify-center">
                <button type="button" 
                        @click="toggleDrawer('superadmin')"
                        :class="activeDrawer === 'superadmin' ? 'bg-fuchsia-600 text-white shadow-lg shadow-fuchsia-600/30' : 'text-slate-300 hover:text-white hover:bg-slate-800/70'"
                        class="w-12 h-12 rounded-xl flex flex-col items-center justify-center transition-all cursor-pointer">
                    <i class="fa-solid fa-crown text-base group-hover:scale-110 transition-transform"></i>
                    <span class="text-[9px] font-semibold mt-0.5">SaaS Portal</span>
                </button>
                <div x-show="activeDrawer !== 'superadmin'" 
                     class="hidden group-hover:flex absolute left-full ml-2 px-2.5 py-1 bg-fuchsia-600 text-white text-[11px] font-bold rounded-md shadow-lg whitespace-nowrap z-50 items-center pointer-events-none">
                    <span>Master SaaS Portal</span>
                    <span class="absolute -left-1 top-1/2 -translate-y-1/2 border-4 border-transparent border-r-fuchsia-600"></span>
                </div>
            </div>
            @endif

        </div>

        <!-- DAFTAR IKON BAWAH (Sistem, Pengaturan & Switcher) -->
        <div class="w-full flex flex-col items-center space-y-1.5 pt-2 border-t border-slate-800">
            <!-- Pengaturan Sistem -->
            @if($currentRole === 'admin')
            <button type="button" 
                    @click="toggleDrawer('pengaturan')"
                    :class="activeDrawer === 'pengaturan' ? 'bg-slate-700 text-white' : 'text-slate-400 hover:text-white hover:bg-slate-800/70'"
                    class="w-11 h-11 rounded-xl flex items-center justify-center transition cursor-pointer"
                    title="Pengaturan Sistem & Profil">
                <i class="fa-solid fa-gear text-base"></i>
            </button>
            @endif

            <!-- Switcher ke Sidebar Klasik -->
            <button type="button" 
                    @click="setNavMode('classic')"
                    class="w-11 h-8 rounded-lg flex items-center justify-center text-slate-500 hover:text-blue-400 hover:bg-slate-800 transition text-xs cursor-pointer"
                    title="Beralih ke Sidebar Tree Klasik">
                <i class="fa-solid fa-bars-staggered"></i>
            </button>
        </div>
    </div>


    <!-- 2. ACCURATE FLYOUT POPUP LAUNCHER (Grid Kartu Sesuai Menu Asli Anda) -->
    <!-- Backdrop transparan untuk auto-close saat klik luar -->
    <div x-show="activeDrawer !== null" 
         @click="closeDrawer()" 
         x-cloak
         class="fixed inset-0 z-30 bg-slate-900/20 backdrop-blur-[2px] transition-opacity"></div>

    <!-- The Floating Launcher Box -->
    <div x-show="activeDrawer !== null" 
         x-cloak
         x-transition:enter="transition ease-out duration-150 transform"
         x-transition:enter-start="opacity-0 -translate-x-3 scale-98"
         x-transition:enter-end="opacity-100 translate-x-0 scale-100"
         x-transition:leave="transition ease-in duration-100 transform"
         x-transition:leave-start="opacity-100 translate-x-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-x-3 scale-98"
         class="fixed left-16 top-16 z-40 bg-white rounded-2xl shadow-2xl border border-slate-200/90 w-[540px] max-w-[calc(100vw-5rem)] max-h-[calc(100vh-5rem)] flex flex-col overflow-hidden animate-in fade-in select-none">
        
        <!-- DRAWER HEADER -->
        <div class="px-5 pt-4 pb-3 border-b border-slate-100 flex items-center justify-between shrink-0 bg-slate-50/70">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl flex items-center justify-center text-white text-sm shadow-xs"
                     :class="{
                         'bg-indigo-600': activeDrawer === 'transaksi',
                         'bg-sky-600': activeDrawer === 'master',
                         'bg-amber-600': activeDrawer === 'persediaan',
                         'bg-blue-600': activeDrawer === 'pembelian',
                         'bg-purple-600': activeDrawer === 'penjualan',
                         'bg-emerald-600': activeDrawer === 'pos',
                         'bg-teal-600': activeDrawer === 'aset',
                         'bg-purple-700': activeDrawer === 'laporan',
                         'bg-slate-700': activeDrawer === 'pengaturan',
                         'bg-fuchsia-600': activeDrawer === 'superadmin'
                     }">
                    <i class="fa-solid" :class="{
                        'fa-money-bill-transfer': activeDrawer === 'transaksi',
                        'fa-database': activeDrawer === 'master',
                        'fa-boxes-stacked': activeDrawer === 'persediaan',
                        'fa-cart-shopping': activeDrawer === 'pembelian',
                        'fa-file-invoice-dollar': activeDrawer === 'penjualan',
                        'fa-cash-register': activeDrawer === 'pos',
                        'fa-cubes': activeDrawer === 'aset',
                        'fa-chart-column': activeDrawer === 'laporan',
                        'fa-gear': activeDrawer === 'pengaturan',
                        'fa-crown': activeDrawer === 'superadmin'
                    }"></i>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-800 capitalize leading-tight"
                        x-text="activeDrawer ? activeDrawer.replace('_', ' ') : 'Menu'"></h3>
                    <div class="h-0.5 w-16 mt-0.5 rounded-full"
                         :class="{
                             'bg-indigo-600': activeDrawer === 'transaksi',
                             'bg-sky-600': activeDrawer === 'master',
                             'bg-amber-600': activeDrawer === 'persediaan',
                             'bg-blue-600': activeDrawer === 'pembelian',
                             'bg-purple-600': activeDrawer === 'penjualan',
                             'bg-emerald-600': activeDrawer === 'pos',
                             'bg-teal-600': activeDrawer === 'aset',
                             'bg-purple-700': activeDrawer === 'laporan',
                             'bg-slate-700': activeDrawer === 'pengaturan',
                             'bg-fuchsia-600': activeDrawer === 'superadmin'
                         }"></div>
                </div>
            </div>

            <!-- Fast Search & Action Controls -->
            <div class="flex items-center space-x-2">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2 text-xs"></i>
                    <input type="text" 
                           x-model="searchQuery" 
                           placeholder="Filter menu..."
                           class="w-36 sm:w-44 pl-7 pr-2.5 py-1 text-xs rounded-xl bg-white border border-slate-200 text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-1 focus:ring-blue-500 transition">
                </div>

                <!-- Pin Drawer Button -->
                <button type="button" 
                        @click="isPinned = !isPinned"
                        class="w-7 h-7 rounded-lg flex items-center justify-center transition cursor-pointer text-xs"
                        :class="isPinned ? 'bg-blue-100 text-blue-700 font-bold' : 'text-slate-400 hover:text-slate-600 hover:bg-slate-200/60'"
                        :title="isPinned ? 'Pin Aktif (Drawer tetap terbuka)' : 'Klik untuk Pin Drawer'">
                    <i class="fa-solid fa-thumbtack" :class="isPinned ? 'rotate-45' : ''"></i>
                </button>

                <!-- Close Button -->
                <button type="button" 
                        @click="activeDrawer = null" 
                        class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 flex items-center justify-center transition cursor-pointer text-xs">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        </div>

        <!-- DRAWER CONTENT (Sesuai 100% dengan Menu Anda) -->
        <div class="p-5 overflow-y-auto sidebar-scroll max-h-[calc(100vh-10rem)]">

            <!-- ========================================== -->
            <!-- 1. MODUL: TRANSAKSI                        -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'transaksi'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <a href="{{ route('transactions.create') }}" 
                       x-show="matchesSearch('Catat Transaksi Jurnal Baru')"
                       @click.prevent="openTabAndClose('{{ route('transactions.create') }}', 'Catat Transaksi', 'fa-solid fa-circle-plus')" 
                       class="open-in-tab accurate-grid-btn card-amber group cursor-pointer"
                       data-tab-title="Catat Transaksi" data-tab-icon="fa-solid fa-circle-plus">
                        <div class="icon-box"><i class="fa-solid fa-circle-plus text-amber-600"></i></div>
                        <span class="label">Catat Transaksi</span>
                    </a>

                    <a href="{{ route('transactions.history') }}" 
                       x-show="matchesSearch('Riwayat Transaksi Histori')"
                       @click.prevent="openTabAndClose('{{ route('transactions.history') }}', 'Riwayat Transaksi', 'fa-solid fa-clock-rotate-left')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Riwayat Transaksi" data-tab-icon="fa-solid fa-clock-rotate-left">
                        <div class="icon-box"><i class="fa-solid fa-clock-rotate-left text-sky-600"></i></div>
                        <span class="label">Riwayat Transaksi</span>
                    </a>

                    <a href="{{ route('reports.journal') }}" 
                       x-show="matchesSearch('Jurnal Umum Transaksi')"
                       @click.prevent="openTabAndClose('{{ route('reports.journal') }}', 'Jurnal Umum', 'fa-solid fa-book')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Jurnal Umum" data-tab-icon="fa-solid fa-book">
                        <div class="icon-box"><i class="fa-solid fa-book text-purple-600"></i></div>
                        <span class="label">Jurnal Umum</span>
                    </a>

                    <a href="{{ route('closing.index') }}" 
                       x-show="matchesSearch('Tutup Buku Akhir Bulan')"
                       @click.prevent="openTabAndClose('{{ route('closing.index') }}', 'Tutup Buku', 'fa-solid fa-calculator')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Tutup Buku" data-tab-icon="fa-solid fa-calculator">
                        <div class="icon-box"><i class="fa-solid fa-calculator text-emerald-600"></i></div>
                        <span class="label">Tutup Buku</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 2. MODUL: MASTER DATA (Sesuai Submenu Anda)-->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'master'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Akun (COA) -->
                    <a href="{{ route('master.accounts') }}" 
                       x-show="matchesSearch('Akun COA Chart of Accounts')"
                       @click.prevent="openTabAndClose('{{ route('master.accounts') }}', 'Master Akun (COA)', 'fa-solid fa-database')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Master Akun (COA)" data-tab-icon="fa-solid fa-database">
                        <div class="icon-box"><i class="fa-solid fa-database text-sky-600"></i></div>
                        <span class="label">Akun (COA)</span>
                    </a>

                    <!-- Departemen -->
                    <a href="{{ route('master.departments') }}" 
                       x-show="matchesSearch('Departemen Divisi')"
                       @click.prevent="openTabAndClose('{{ route('master.departments') }}', 'Departemen', 'fa-solid fa-sitemap')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Departemen" data-tab-icon="fa-solid fa-sitemap">
                        <div class="icon-box"><i class="fa-solid fa-sitemap text-sky-600"></i></div>
                        <span class="label">Departemen</span>
                    </a>

                    <!-- Proyek (Project) -->
                    <a href="{{ route('master.projects') }}" 
                       x-show="matchesSearch('Proyek Project Cost')"
                       @click.prevent="openTabAndClose('{{ route('master.projects') }}', 'Proyek (Project)', 'fa-solid fa-diagram-project')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Proyek" data-tab-icon="fa-solid fa-diagram-project">
                        <div class="icon-box"><i class="fa-solid fa-diagram-project text-sky-600"></i></div>
                        <span class="label">Proyek (Project)</span>
                    </a>

                    <!-- Tutup Buku -->
                    <a href="{{ route('closing.index') }}" 
                       x-show="matchesSearch('Tutup Buku Closing Auto')"
                       @click.prevent="openTabAndClose('{{ route('closing.index') }}', 'Tutup Buku', 'fa-solid fa-calculator')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Tutup Buku" data-tab-icon="fa-solid fa-calculator">
                        <div class="icon-box"><i class="fa-solid fa-calculator text-emerald-600"></i></div>
                        <span class="label">Tutup Buku</span>
                    </a>

                    <!-- Pelanggan & Vendor -->
                    <a href="{{ route('master.contacts') }}" 
                       x-show="matchesSearch('Pelanggan Vendor Kontak Supplier')"
                       @click.prevent="openTabAndClose('{{ route('master.contacts') }}', 'Pelanggan & Vendor', 'fa-solid fa-address-book')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Pelanggan & Vendor" data-tab-icon="fa-solid fa-address-book">
                        <div class="icon-box"><i class="fa-solid fa-address-book text-purple-600"></i></div>
                        <span class="label">Pelanggan & Vendor</span>
                    </a>

                    <!-- Metode Bayar -->
                    <a href="{{ route('master.payment_methods') }}" 
                       x-show="matchesSearch('Metode Bayar Rekening Kas')"
                       @click.prevent="openTabAndClose('{{ route('master.payment_methods') }}', 'Metode Bayar', 'fa-solid fa-money-check-dollar')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Metode Bayar" data-tab-icon="fa-solid fa-money-check-dollar">
                        <div class="icon-box"><i class="fa-solid fa-money-check-dollar text-sky-600"></i></div>
                        <span class="label">Metode Bayar</span>
                    </a>

                    <!-- Master Pajak -->
                    <a href="{{ route('master.taxes') }}" 
                       x-show="matchesSearch('Master Pajak PPN PPh DJP')"
                       @click.prevent="openTabAndClose('{{ route('master.taxes') }}', 'Master Pajak', 'fa-solid fa-receipt')" 
                       class="open-in-tab accurate-grid-btn card-amber group cursor-pointer"
                       data-tab-title="Master Pajak" data-tab-icon="fa-solid fa-receipt">
                        <div class="icon-box"><i class="fa-solid fa-receipt text-amber-600"></i></div>
                        <span class="label">Master Pajak</span>
                    </a>

                    <!-- Tag / Label -->
                    <a href="{{ route('master.tags') }}" 
                       x-show="matchesSearch('Tag Label Kategori Bebas')"
                       @click.prevent="openTabAndClose('{{ route('master.tags') }}', 'Tag & Label', 'fa-solid fa-tags')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Tag & Label" data-tab-icon="fa-solid fa-tags">
                        <div class="icon-box"><i class="fa-solid fa-tags text-purple-600"></i></div>
                        <span class="label">Tag / Label</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 3. MODUL: PERSEDIAAN (STOK)               -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'persediaan'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Barang & Jasa -->
                    <a href="{{ route('inventory.items') }}" 
                       x-show="matchesSearch('Barang Jasa Produk Katalog')"
                       @click.prevent="openTabAndClose('{{ route('inventory.items') }}', 'Barang & Jasa', 'fa-solid fa-box-archive')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Master Barang" data-tab-icon="fa-solid fa-box-archive">
                        <div class="icon-box"><i class="fa-solid fa-box-archive text-amber-600"></i></div>
                        <span class="label">Barang & Jasa</span>
                    </a>

                    <!-- Kartu Stok -->
                    <a href="{{ route('inventory.stock_card') }}" 
                       x-show="matchesSearch('Kartu Stok Mutasi Audit')"
                       @click.prevent="openTabAndClose('{{ route('inventory.stock_card') }}', 'Kartu Stok', 'fa-solid fa-clipboard-list')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Kartu Stok" data-tab-icon="fa-solid fa-clipboard-list">
                        <div class="icon-box"><i class="fa-solid fa-clipboard-list text-sky-600"></i></div>
                        <span class="label">Kartu Stok</span>
                    </a>

                    <!-- Stock Opname -->
                    <a href="{{ route('inventory.adjustments') }}" 
                       x-show="matchesSearch('Stock Opname Fisik Penyesuaian')"
                       @click.prevent="openTabAndClose('{{ route('inventory.adjustments') }}', 'Stock Opname', 'fa-solid fa-sliders')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Stock Opname" data-tab-icon="fa-solid fa-sliders">
                        <div class="icon-box"><i class="fa-solid fa-sliders text-emerald-600"></i></div>
                        <span class="label">Stock Opname</span>
                    </a>

                    <!-- Multi-Gudang -->
                    <a href="{{ route('inventory.warehouses') }}" 
                       x-show="matchesSearch('Multi-Gudang Warehouse')"
                       @click.prevent="openTabAndClose('{{ route('inventory.warehouses') }}', 'Multi-Gudang', 'fa-solid fa-warehouse')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Multi-Gudang" data-tab-icon="fa-solid fa-warehouse">
                        <div class="icon-box"><i class="fa-solid fa-warehouse text-sky-600"></i></div>
                        <span class="label">Multi-Gudang</span>
                    </a>

                    <!-- Kategori Barang -->
                    <a href="{{ route('inventory.categories') }}" 
                       x-show="matchesSearch('Kategori Barang Produk')"
                       @click.prevent="openTabAndClose('{{ route('inventory.categories') }}', 'Kategori Barang', 'fa-solid fa-folder-tree')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Kategori Barang" data-tab-icon="fa-solid fa-folder-tree">
                        <div class="icon-box"><i class="fa-solid fa-folder-tree text-purple-600"></i></div>
                        <span class="label">Kategori Barang</span>
                    </a>

                    <!-- Satuan (UOM) -->
                    <a href="{{ route('inventory.units') }}" 
                       x-show="matchesSearch('Satuan UOM Unit')"
                       @click.prevent="openTabAndClose('{{ route('inventory.units') }}', 'Satuan Barang', 'fa-solid fa-scale-balanced')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Satuan Barang" data-tab-icon="fa-solid fa-scale-balanced">
                        <div class="icon-box"><i class="fa-solid fa-scale-balanced text-purple-600"></i></div>
                        <span class="label">Satuan (UOM)</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 4. MODUL: PEMBELIAN (AP)                   -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'pembelian'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Pesanan (PO) -->
                    <a href="{{ route('purchase.orders') }}" 
                       x-show="matchesSearch('Pesanan PO Purchase Order')"
                       @click.prevent="openTabAndClose('{{ route('purchase.orders') }}', 'Pesanan PO', 'fa-solid fa-file-contract')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Pesanan PO" data-tab-icon="fa-solid fa-file-contract">
                        <div class="icon-box"><i class="fa-solid fa-file-contract text-blue-600"></i></div>
                        <span class="label">Pesanan (PO)</span>
                    </a>

                    <!-- Penerimaan (RI) -->
                    <a href="{{ route('purchase.receive_items') }}" 
                       x-show="matchesSearch('Penerimaan RI Receive Item Gudang')"
                       @click.prevent="openTabAndClose('{{ route('purchase.receive_items') }}', 'Penerimaan Barang', 'fa-solid fa-dolly')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Penerimaan Barang" data-tab-icon="fa-solid fa-dolly">
                        <div class="icon-box"><i class="fa-solid fa-dolly text-emerald-600"></i></div>
                        <span class="label">Penerimaan (RI)</span>
                    </a>

                    <!-- Faktur Tagihan -->
                    <a href="{{ route('purchase.invoices') }}" 
                       x-show="matchesSearch('Faktur Tagihan Pembelian Hutang Bills')"
                       @click.prevent="openTabAndClose('{{ route('purchase.invoices') }}', 'Faktur Pembelian', 'fa-solid fa-file-invoice')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Faktur Pembelian" data-tab-icon="fa-solid fa-file-invoice">
                        <div class="icon-box"><i class="fa-solid fa-file-invoice text-rose-600"></i></div>
                        <span class="label">Faktur Tagihan</span>
                    </a>

                    <!-- Pelunasan Hutang -->
                    <a href="{{ route('purchase.payments') }}" 
                       x-show="matchesSearch('Pelunasan Hutang Bayar Vendor')"
                       @click.prevent="openTabAndClose('{{ route('purchase.payments') }}', 'Pelunasan Hutang', 'fa-solid fa-money-bill-transfer')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Pelunasan Hutang" data-tab-icon="fa-solid fa-money-bill-transfer">
                        <div class="icon-box"><i class="fa-solid fa-money-bill-transfer text-emerald-600"></i></div>
                        <span class="label">Pelunasan Hutang</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 5. MODUL: PENJUALAN (AR)                   -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'penjualan'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Pesanan (SO) -->
                    <a href="{{ route('sales.orders') }}" 
                       x-show="matchesSearch('Pesanan SO Sales Order')"
                       @click.prevent="openTabAndClose('{{ route('sales.orders') }}', 'Pesanan SO', 'fa-solid fa-file-contract')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Pesanan SO" data-tab-icon="fa-solid fa-file-contract">
                        <div class="icon-box"><i class="fa-solid fa-file-contract text-indigo-600"></i></div>
                        <span class="label">Pesanan (SO)</span>
                    </a>

                    <!-- Pengiriman (DO) -->
                    <a href="{{ route('sales.delivery_orders') }}" 
                       x-show="matchesSearch('Pengiriman DO Surat Jalan Kirim')"
                       @click.prevent="openTabAndClose('{{ route('sales.delivery_orders') }}', 'Surat Jalan (DO)', 'fa-solid fa-truck-fast')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Surat Jalan" data-tab-icon="fa-solid fa-truck-fast">
                        <div class="icon-box"><i class="fa-solid fa-truck-fast text-sky-600"></i></div>
                        <span class="label">Pengiriman (DO)</span>
                    </a>

                    <!-- Faktur Tagihan -->
                    <a href="{{ route('sales.invoices') }}" 
                       x-show="matchesSearch('Faktur Tagihan Penjualan Piutang SI')"
                       @click.prevent="openTabAndClose('{{ route('sales.invoices') }}', 'Faktur Penjualan', 'fa-solid fa-file-invoice')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Faktur Penjualan" data-tab-icon="fa-solid fa-file-invoice">
                        <div class="icon-box"><i class="fa-solid fa-file-invoice text-rose-600"></i></div>
                        <span class="label">Faktur Tagihan</span>
                    </a>

                    <!-- Penerimaan Kas -->
                    <a href="{{ route('sales.receipts') }}" 
                       x-show="matchesSearch('Penerimaan Kas Pelunasan Piutang')"
                       @click.prevent="openTabAndClose('{{ route('sales.receipts') }}', 'Penerimaan Kas', 'fa-solid fa-coins')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Penerimaan Kas" data-tab-icon="fa-solid fa-coins">
                        <div class="icon-box"><i class="fa-solid fa-coins text-emerald-600"></i></div>
                        <span class="label">Penerimaan Kas</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 6. MODUL: KASIR POS (RITEL)                -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'pos'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Layar Kasir -->
                    <a href="{{ route('pos.index') }}" 
                       x-show="matchesSearch('Layar Kasir Checkout POS Ritel')"
                       @click.prevent="openTabAndClose('{{ route('pos.index') }}', 'Kasir POS', 'fa-solid fa-cash-register')" 
                       class="open-in-tab accurate-grid-btn card-amber group cursor-pointer"
                       data-tab-title="Kasir POS" data-tab-icon="fa-solid fa-cash-register">
                        <div class="icon-box"><i class="fa-solid fa-cash-register text-emerald-600"></i></div>
                        <span class="label">Layar Kasir</span>
                    </a>

                    <!-- Riwayat Struk -->
                    <a href="{{ route('pos.history') }}" 
                       x-show="matchesSearch('Riwayat Transaksi Struk POS')"
                       @click.prevent="openTabAndClose('{{ route('pos.history') }}', 'Riwayat Transaksi POS', 'fa-solid fa-clock-rotate-left')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Riwayat Transaksi POS" data-tab-icon="fa-solid fa-clock-rotate-left">
                        <div class="icon-box"><i class="fa-solid fa-clock-rotate-left text-sky-600"></i></div>
                        <span class="label">Riwayat Struk</span>
                    </a>

                    <!-- Audit Shift -->
                    <a href="{{ route('pos.shifts') }}" 
                       x-show="matchesSearch('Audit Shift Kasir Buka Tutup')"
                       @click.prevent="openTabAndClose('{{ route('pos.shifts') }}', 'Audit Shift', 'fa-solid fa-clipboard-list')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Audit Shift" data-tab-icon="fa-solid fa-clipboard-list">
                        <div class="icon-box"><i class="fa-solid fa-clipboard-list text-purple-600"></i></div>
                        <span class="label">Audit Shift</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 7. MODUL: ASET TETAP                       -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'aset'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Daftar Aset & Susut -->
                    <a href="{{ route('assets.index') }}" 
                       x-show="matchesSearch('Daftar Aset Susut Aktiva')"
                       @click.prevent="openTabAndClose('{{ route('assets.index') }}', 'Daftar Aset', 'fa-solid fa-boxes-stacked')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Daftar Aset" data-tab-icon="fa-solid fa-boxes-stacked">
                        <div class="icon-box"><i class="fa-solid fa-boxes-stacked text-teal-600"></i></div>
                        <span class="label">Daftar Aset & Susut</span>
                    </a>

                    <!-- + Tambah Aset -->
                    <a href="{{ route('assets.create') }}" 
                       x-show="matchesSearch('Tambah Aset Baru')"
                       @click.prevent="openTabAndClose('{{ route('assets.create') }}', 'Tambah Aset', 'fa-solid fa-plus')" 
                       class="open-in-tab accurate-grid-btn card-amber group cursor-pointer"
                       data-tab-title="Tambah Aset" data-tab-icon="fa-solid fa-plus">
                        <div class="icon-box"><i class="fa-solid fa-plus text-amber-600"></i></div>
                        <span class="label">+ Tambah Aset</span>
                    </a>

                    <!-- Tipe Aset Tetap -->
                    <a href="{{ route('master.asset_types') }}" 
                       x-show="matchesSearch('Tipe Aset Tetap Aktiva Kategori')"
                       @click.prevent="openTabAndClose('{{ route('master.asset_types') }}', 'Master Tipe Aset', 'fa-solid fa-tags')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Master Tipe Aset" data-tab-icon="fa-solid fa-tags">
                        <div class="icon-box"><i class="fa-solid fa-tags text-purple-600"></i></div>
                        <span class="label">Tipe Aset Tetap</span>
                    </a>

                    <!-- Ekspor Excel -->
                    <a href="{{ route('assets.export') }}" 
                       x-show="matchesSearch('Ekspor Excel Aset')"
                       class="accurate-grid-btn card-green group cursor-pointer">
                        <div class="icon-box"><i class="fa-solid fa-file-excel text-emerald-600"></i></div>
                        <span class="label">Ekspor Excel</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 8. MODUL: LAPORAN KEUANGAN                 -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'laporan'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Jurnal Umum -->
                    <a href="{{ route('reports.journal') }}" 
                       x-show="matchesSearch('Jurnal Umum Audit')"
                       @click.prevent="openTabAndClose('{{ route('reports.journal') }}', 'Jurnal Umum', 'fa-solid fa-book')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Jurnal Umum" data-tab-icon="fa-solid fa-book">
                        <div class="icon-box"><i class="fa-solid fa-book text-purple-600"></i></div>
                        <span class="label">Jurnal Umum</span>
                    </a>

                    <!-- Laba Rugi (P&L) -->
                    <a href="{{ route('reports.profit_loss') }}" 
                       x-show="matchesSearch('Laba Rugi PnL Profit Loss')"
                       @click.prevent="openTabAndClose('{{ route('reports.profit_loss') }}', 'Laba Rugi (P&L)', 'fa-solid fa-chart-line')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Laba Rugi (P&L)" data-tab-icon="fa-solid fa-chart-line">
                        <div class="icon-box"><i class="fa-solid fa-chart-line text-blue-600"></i></div>
                        <span class="label">Laba Rugi (P&L)</span>
                    </a>

                    <!-- Neraca Keuangan -->
                    <a href="{{ route('reports.balance_sheet') }}" 
                       x-show="matchesSearch('Neraca Keuangan Skontro')"
                       @click.prevent="openTabAndClose('{{ route('reports.balance_sheet') }}', 'Neraca Keuangan', 'fa-solid fa-scale-balanced')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Neraca Keuangan" data-tab-icon="fa-solid fa-scale-balanced">
                        <div class="icon-box"><i class="fa-solid fa-scale-balanced text-emerald-600"></i></div>
                        <span class="label">Neraca Keuangan</span>
                    </a>

                    <!-- Neraca Saldo -->
                    <a href="{{ route('reports.trial_balance') }}" 
                       x-show="matchesSearch('Neraca Saldo Trial Balance')"
                       @click.prevent="openTabAndClose('{{ route('reports.trial_balance') }}', 'Neraca Saldo', 'fa-solid fa-scale-unbalanced')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Neraca Saldo" data-tab-icon="fa-solid fa-scale-unbalanced">
                        <div class="icon-box"><i class="fa-solid fa-scale-unbalanced text-sky-600"></i></div>
                        <span class="label">Neraca Saldo</span>
                    </a>

                    <!-- Buku Besar (Ledger) -->
                    <a href="{{ route('reports.general_ledger') }}" 
                       x-show="matchesSearch('Buku Besar Ledger GL')"
                       @click.prevent="openTabAndClose('{{ route('reports.general_ledger') }}', 'Buku Besar (Ledger)', 'fa-solid fa-book-journal-whills')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Buku Besar" data-tab-icon="fa-solid fa-book-journal-whills">
                        <div class="icon-box"><i class="fa-solid fa-book-journal-whills text-indigo-600"></i></div>
                        <span class="label">Buku Besar (Ledger)</span>
                    </a>

                    <!-- Arus Kas (Cash Flow) -->
                    <a href="{{ route('reports.cash_flow') }}" 
                       x-show="matchesSearch('Arus Kas Cash Flow')"
                       @click.prevent="openTabAndClose('{{ route('reports.cash_flow') }}', 'Arus Kas (Cash Flow)', 'fa-solid fa-money-bill-trend-up')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Arus Kas" data-tab-icon="fa-solid fa-money-bill-trend-up">
                        <div class="icon-box"><i class="fa-solid fa-money-bill-trend-up text-purple-600"></i></div>
                        <span class="label">Arus Kas</span>
                    </a>

                    <!-- Beban Operasional -->
                    <a href="{{ route('reports.operating_expenses') }}" 
                       x-show="matchesSearch('Beban Operasional Biaya Expenses')"
                       @click.prevent="openTabAndClose('{{ route('reports.operating_expenses') }}', 'Beban Operasional', 'fa-solid fa-file-invoice')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Beban Operasional" data-tab-icon="fa-solid fa-file-invoice">
                        <div class="icon-box"><i class="fa-solid fa-file-invoice text-rose-600"></i></div>
                        <span class="label">Beban Operasional</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 9. MODUL: PENGATURAN & PERUSAHAAN          -->
            <!-- ========================================== -->
            <div x-show="activeDrawer === 'pengaturan'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- Pengaturan Utama -->
                    <a href="{{ route('settings.main') }}" 
                       x-show="matchesSearch('Pengaturan Utama Bisnis Sistem')"
                       @click.prevent="openTabAndClose('{{ route('settings.main') }}', 'Pengaturan Utama', 'fa-solid fa-sliders')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Pengaturan Utama" data-tab-icon="fa-solid fa-sliders">
                        <div class="icon-box"><i class="fa-solid fa-sliders text-slate-700"></i></div>
                        <span class="label">Pengaturan Utama</span>
                    </a>

                    <!-- Akun Perkiraan Default -->
                    <a href="{{ route('settings.account_mappings') }}" 
                       x-show="matchesSearch('Akun Perkiraan Default Pemetaan Jurnal')"
                       @click.prevent="openTabAndClose('{{ route('settings.account_mappings') }}', 'Pemetaan Akun', 'fa-solid fa-route')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Pemetaan Akun" data-tab-icon="fa-solid fa-route">
                        <div class="icon-box"><i class="fa-solid fa-route text-indigo-600"></i></div>
                        <span class="label">Pemetaan Akun</span>
                    </a>

                    <!-- Karyawan & Akses -->
                    <a href="{{ route('settings.employees') }}" 
                       x-show="matchesSearch('Karyawan Akses Staff User')"
                       @click.prevent="openTabAndClose('{{ route('settings.employees') }}', 'Karyawan & Akses', 'fa-solid fa-user-gear')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Karyawan & Akses" data-tab-icon="fa-solid fa-user-gear">
                        <div class="icon-box"><i class="fa-solid fa-user-gear text-sky-600"></i></div>
                        <span class="label">Karyawan & Akses</span>
                    </a>

                    <!-- Profil & Keamanan -->
                    <a href="{{ route('settings.profile') }}" 
                       x-show="matchesSearch('Profil Keamanan Password Profil')"
                       @click.prevent="openTabAndClose('{{ route('settings.profile') }}', 'Profil & Keamanan', 'fa-solid fa-user-shield')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Profil & Keamanan" data-tab-icon="fa-solid fa-user-shield">
                        <div class="icon-box"><i class="fa-solid fa-user-shield text-slate-700"></i></div>
                        <span class="label">Profil & Keamanan</span>
                    </a>

                    <!-- Perusahaan Multi-Cabang -->
                    <a href="{{ route('company.switch') }}" 
                       x-show="matchesSearch('Perusahaan Multi Cabang Switch')"
                       @click.prevent="openTabAndClose('{{ route('company.switch') }}', 'Perusahaan', 'fa-solid fa-building')" 
                       class="open-in-tab accurate-grid-btn card-amber group cursor-pointer"
                       data-tab-title="Perusahaan" data-tab-icon="fa-solid fa-building">
                        <div class="icon-box"><i class="fa-solid fa-building text-amber-600"></i></div>
                        <span class="label">Kelola Usaha</span>
                    </a>

                    <!-- Langganan -->
                    <a href="{{ route('subscription.index') }}" 
                       x-show="matchesSearch('Langganan Billing Paket SaaS')"
                       @click.prevent="openTabAndClose('{{ route('subscription.index') }}', 'Langganan & Billing', 'fa-solid fa-credit-card')" 
                       class="open-in-tab accurate-grid-btn card-blue group cursor-pointer"
                       data-tab-title="Langganan & Billing" data-tab-icon="fa-solid fa-credit-card">
                        <div class="icon-box"><i class="fa-solid fa-credit-card text-blue-600"></i></div>
                        <span class="label">Langganan & Billing</span>
                    </a>

                    <!-- Panduan Sistem -->
                    <a href="{{ route('panduan') }}" 
                       x-show="matchesSearch('Panduan Sistem Buku Akuntansi')"
                       @click.prevent="openTabAndClose('{{ route('panduan') }}', 'Panduan Sistem', 'fa-solid fa-book-open')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Panduan Sistem" data-tab-icon="fa-solid fa-book-open">
                        <div class="icon-box"><i class="fa-solid fa-book-open text-emerald-600"></i></div>
                        <span class="label">Panduan Sistem</span>
                    </a>

                    <!-- API Docs -->
                    <a href="{{ route('docs.api') }}" target="_blank"
                       x-show="matchesSearch('API Docs REST Portal Developer')"
                       class="accurate-grid-btn card-purple group cursor-pointer">
                        <div class="icon-box"><i class="fa-solid fa-code text-purple-600"></i></div>
                        <span class="label">API Docs (REST)</span>
                    </a>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- 10. MODUL: SUPER ADMIN SAAS (PORTAL MASTER)-->
            <!-- ========================================== -->
            @if($isSuperAdmin)
            <div x-show="activeDrawer === 'superadmin'" class="space-y-4">
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <!-- SaaS Overview -->
                    <a href="{{ route('superadmin.dashboard') }}" 
                       x-show="matchesSearch('SaaS Overview Dashboard')"
                       @click.prevent="openTabAndClose('{{ route('superadmin.dashboard') }}', 'SaaS Overview', 'fa-solid fa-chart-line')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="SaaS Overview" data-tab-icon="fa-solid fa-chart-line">
                        <div class="icon-box"><i class="fa-solid fa-chart-line text-fuchsia-600"></i></div>
                        <span class="label">SaaS Overview</span>
                    </a>

                    <!-- Semua Tenant -->
                    <a href="{{ route('superadmin.tenants') }}" 
                       x-show="matchesSearch('Semua Tenant Perusahaan Perusahaan Client')"
                       @click.prevent="openTabAndClose('{{ route('superadmin.tenants') }}', 'Semua Tenant', 'fa-solid fa-building-user')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Semua Tenant" data-tab-icon="fa-solid fa-building-user">
                        <div class="icon-box"><i class="fa-solid fa-building-user text-fuchsia-600"></i></div>
                        <span class="label">Semua Tenant</span>
                    </a>

                    <!-- Semua Tagihan -->
                    <a href="{{ route('superadmin.invoices') }}" 
                       x-show="matchesSearch('Semua Tagihan Invoice Pembayaran')"
                       @click.prevent="openTabAndClose('{{ route('superadmin.invoices') }}', 'Semua Tagihan', 'fa-solid fa-receipt')" 
                       class="open-in-tab accurate-grid-btn card-purple group cursor-pointer"
                       data-tab-title="Semua Tagihan" data-tab-icon="fa-solid fa-receipt">
                        <div class="icon-box"><i class="fa-solid fa-receipt text-fuchsia-600"></i></div>
                        <span class="label">Semua Tagihan</span>
                    </a>

                    <!-- Payment Gateway -->
                    <a href="{{ route('superadmin.payment_settings') }}" 
                       x-show="matchesSearch('Payment Gateway Midtrans')"
                       @click.prevent="openTabAndClose('{{ route('superadmin.payment_settings') }}', 'Payment Gateway', 'fa-solid fa-credit-card')" 
                       class="open-in-tab accurate-grid-btn card-green group cursor-pointer"
                       data-tab-title="Payment Gateway" data-tab-icon="fa-solid fa-credit-card">
                        <div class="icon-box"><i class="fa-solid fa-credit-card text-emerald-600"></i></div>
                        <span class="label">Payment Gateway</span>
                    </a>

                    <!-- Kelola Paket SaaS -->
                    <a href="{{ route('superadmin.plans') }}" 
                       x-show="matchesSearch('Kelola Paket SaaS Plans Pricing')"
                       @click.prevent="openTabAndClose('{{ route('superadmin.plans') }}', 'Kelola Paket SaaS', 'fa-solid fa-tags')" 
                       class="open-in-tab accurate-grid-btn card-amber group cursor-pointer"
                       data-tab-title="Kelola Paket SaaS" data-tab-icon="fa-solid fa-tags">
                        <div class="icon-box"><i class="fa-solid fa-tags text-amber-600"></i></div>
                        <span class="label">Kelola Paket SaaS</span>
                    </a>
                </div>
            </div>
            @endif

        </div>

        <!-- DRAWER FOOTER (Quick Helper) -->
        <div class="px-5 py-2.5 bg-slate-50 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
            <span class="flex items-center">
                <i class="fa-solid fa-computer-mouse text-slate-400 mr-1.5 text-[10px]"></i>
                Klik kartu untuk membuka tab kerja
            </span>
            <span class="font-medium text-slate-400">Tekan <kbd class="px-1.5 py-0.5 bg-white border border-slate-200 rounded text-[10px] text-slate-600 font-mono shadow-2xs">ESC</kbd> untuk tutup</span>
        </div>
    </div>

</div>

<!-- CSS Styling Khusus Accurate Grid Buttons -->
<style>
    /* Card Dasar Gaya Accurate Online */
    .accurate-grid-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 0.85rem 0.5rem;
        border-radius: 0.875rem;
        text-align: center;
        transition: all 0.15s ease-in-out;
        cursor: pointer;
        min-height: 86px;
        position: relative;
    }

    .accurate-grid-btn:hover {
        transform: translateY(-2px);
    }

    .accurate-grid-btn .icon-box {
        width: 2.25rem;
        height: 2.25rem;
        border-radius: 0.625rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        margin-bottom: 0.4rem;
        transition: transform 0.15s;
    }

    .accurate-grid-btn:hover .icon-box {
        transform: scale(1.12);
    }

    .accurate-grid-btn .label {
        font-size: 0.6875rem; /* 11px */
        font-weight: 700;
        line-height: 1.15;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }

    /* 1. BLUE CARD THEME (Biru Muda seperti di Screenshot Accurate) */
    .card-blue {
        border: 1.5px solid #bae6fd;
        background-color: #f0f9ff;
        color: #0369a1;
    }
    .card-blue:hover {
        background-color: #e0f2fe;
        border-color: #7dd3fc;
        box-shadow: 0 4px 12px -2px rgba(14, 165, 233, 0.2);
    }
    .card-blue .icon-box {
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    /* 2. GREEN CARD THEME (Hijau Muda untuk Tutup Buku & Opname) */
    .card-green {
        border: 1.5px solid #a7f3d0;
        background-color: #ecfdf5;
        color: #047857;
    }
    .card-green:hover {
        background-color: #d1fae5;
        border-color: #6ee7b7;
        box-shadow: 0 4px 12px -2px rgba(16, 185, 129, 0.2);
    }
    .card-green .icon-box {
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    /* 3. PURPLE CARD THEME (Ungu Muda untuk Kontak, Tag & Laporan) */
    .card-purple {
        border: 1.5px solid #e9d5ff;
        background-color: #faf5ff;
        color: #7e22ce;
    }
    .card-purple:hover {
        background-color: #f3e8ff;
        border-color: #d8b4fe;
        box-shadow: 0 4px 12px -2px rgba(168, 85, 247, 0.2);
    }
    .card-purple .icon-box {
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }

    /* 4. AMBER / ORANGE CARD THEME (Kuning untuk Transaksi Baru / POS) */
    .card-amber {
        border: 1.5px solid #fde68a;
        background-color: #fffbeb;
        color: #b45309;
    }
    .card-amber:hover {
        background-color: #fef3c7;
        border-color: #fcd34d;
        box-shadow: 0 4px 12px -2px rgba(245, 158, 11, 0.2);
    }
    .card-amber .icon-box {
        background-color: #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
</style>
