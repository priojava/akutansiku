<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Akuntansi Enterprise') &mdash; {{ $company->name ?? 'Dapur Gemoy' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    },
                    boxShadow: {
                        'glow': '0 0 25px -5px rgba(37, 99, 235, 0.25)',
                        'glow-lg': '0 0 35px -5px rgba(37, 99, 235, 0.35)',
                        'card': '0 2px 12px -2px rgba(15, 23, 42, 0.06), 0 1px 3px 0 rgba(15, 23, 42, 0.04)',
                        'card-hover': '0 12px 28px -4px rgba(15, 23, 42, 0.09), 0 4px 10px -2px rgba(15, 23, 42, 0.04)',
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 Pro-level Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Alpine.js Collapse Plugin -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Early Tab Mode Detector (Accurate MDI) -->
    <script>
        const isChildTab = (window.self !== window.top);
        if (isChildTab) {
            document.documentElement.classList.add('in-tab-mode');
        }
    </script>

    <style>
        body {
            background-color: #f8fafc;
            color: #0f172a;
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.01em;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 9999px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }

        /* Accurate MDI Multi-Tab Display Management */
        html.in-tab-mode #top-app-header,
        html.in-tab-mode #app-sidebar,
        html.in-tab-mode #app-rail-sidebar,
        html.in-tab-mode #sidebar-new-popover,
        html.in-tab-mode #master-tab-workspace {
            display: none !important;
        }

        html.in-tab-mode body {
            overflow-y: auto !important;
            height: auto !important;
            min-height: 100vh !important;
            background-color: #f8fafc !important;
        }

        html.in-tab-mode #in-tab-content-area {
            display: block !important;
            min-height: 100vh !important;
        }

        /* Master Workspace (Parent Window) */
        html:not(.in-tab-mode) #in-tab-content-area {
            display: none !important;
        }

        html:not(.in-tab-mode) #master-tab-workspace {
            display: flex !important;
        }

        /* Accurate Tab Item Styling */
        .accurate-tab-item {
            transition: all 0.12s ease-in-out;
            border-top: 3px solid transparent;
        }

        .accurate-tab-item.active {
            background-color: #ffffff !important;
            color: #0f172a !important;
            border-top: 3px solid #e11d48 !important;
            border-bottom: 1px solid #ffffff !important;
            box-shadow: 0 -2px 6px -1px rgba(0, 0, 0, 0.04) !important;
            font-weight: 700 !important;
        }

        .accurate-tab-item:not(.active) {
            background-color: #e2e8f0;
            color: #475569;
            border-bottom: 1px solid #cbd5e1;
        }

        .accurate-tab-item:not(.active):hover {
            background-color: #cbd5e1;
            color: #0f172a;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #e2e8f0;
            border-radius: 9999px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: #cbd5e1;
        }

        /* Custom Modern Sidebar Navigation */
        .sidebar-section-title {
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #94a3b8;
            padding: 0.75rem 0.75rem 0.25rem 0.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-item-parent {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.785rem;
            letter-spacing: -0.01em;
        }

        .nav-item-parent:hover {
            background-color: #f8fafc;
            transform: translateX(2px);
        }

        .nav-item-parent-active {
            background: linear-gradient(135deg, rgba(239, 246, 255, 0.9) 0%, rgba(241, 245, 249, 0.6) 100%);
            border: 1px solid rgba(191, 219, 254, 0.6);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.02);
        }

        /* Submenu Tree Styles */
        .nav-tree-container {
            position: relative;
            margin-left: 1.25rem;
            padding-left: 0.875rem;
            border-left: 2px solid #e2e8f0;
            margin-top: 0.25rem;
            margin-bottom: 0.375rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .nav-sub-link {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.45rem 0.65rem;
            border-radius: 0.625rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #475569;
            transition: all 0.15s ease-in-out;
        }

        .nav-sub-link::before {
            content: '';
            position: absolute;
            left: -1rem;
            top: 50%;
            width: 0.625rem;
            height: 2px;
            background-color: #e2e8f0;
            transition: background-color 0.15s;
        }

        .nav-sub-link:hover {
            color: #2563eb;
            background-color: #eff6ff;
            transform: translateX(2px);
        }

        .nav-sub-link:hover::before {
            background-color: #3b82f6;
        }

        .nav-sub-link-active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 4px 10px -2px rgba(37, 99, 235, 0.35);
        }

        .nav-sub-link-active::before {
            background-color: #2563eb !important;
            height: 2px;
        }

        .nav-sub-link-active .sub-badge {
            background-color: rgba(255, 255, 255, 0.25) !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.3) !important;
        }

        /* Glassmorphism utility */
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }
    </style>
</head>

<body class="h-screen overflow-hidden flex flex-col antialiased bg-slate-50 text-slate-800"
    x-data="{
        sidebarMode: (localStorage.getItem('sidebar_mode') || 'classic'),
        sidebarOpen: true,
        mobileMenuOpen: false,
        activeRail: 'reports',
        popoverOpen: false,
        popoverPinned: (localStorage.getItem('sidebar_pinned') === 'true'),
        menuFilter: '',
        openRailMenu(cat) {
            if (this.activeRail === cat && this.popoverOpen) {
                if (!this.popoverPinned) {
                    this.popoverOpen = false;
                }
            } else {
                this.activeRail = cat;
                this.popoverOpen = true;
                this.menuFilter = '';
            }
        },
        togglePin() {
            this.popoverPinned = !this.popoverPinned;
            localStorage.setItem('sidebar_pinned', this.popoverPinned ? 'true' : 'false');
        },
        closePopover(force = false) {
            if (force || !this.popoverPinned) {
                this.popoverOpen = false;
            }
        }
    }"
    @keydown.escape.window="closePopover(true)">

    @php
        $currentUser = auth()->user() ?? \App\Models\User::first();
        $currentRole = $currentUser ? $currentUser->getRoleInCompany($company->id ?? 1) : 'admin';
        $activeCompanyCoaCount = isset($company) && $company->id
            ? \App\Models\Account::where('company_id', $company->id)->count()
            : 120;

        $roleLabel = match ($currentRole) {
            'accountant' => 'Akuntan (Finance)',
            'auditor' => 'Auditor (Pemeriksa)',
            'staff', 'cashier' => 'Staff Operasional',
            default => 'Owner (Administrator)'
        };

        $roleBadgeColor = match ($currentRole) {
            'accountant' => 'bg-blue-100 text-blue-800 border-blue-200',
            'auditor' => 'bg-amber-100 text-amber-800 border-amber-200',
            'staff', 'cashier' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            default => 'bg-purple-100 text-purple-800 border-purple-200'
        };
    @endphp

    <!-- TOP HEADER (Fixed at Top) -->
    <header id="top-app-header"
        class="glass-panel border-b border-slate-200/80 sticky top-0 z-30 h-16 shrink-0 flex items-center justify-between px-4 lg:px-6 shadow-xs">
        <div class="flex items-center space-x-4">
            <!-- Mobile Toggle -->
            <button @click="mobileMenuOpen = !mobileMenuOpen"
                class="lg:hidden p-2 rounded-xl text-slate-500 hover:text-blue-600 hover:bg-blue-50 focus:outline-none transition">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>

            <!-- Company / Tenant Profile -->
            <a href="{{ route('company.switch') }}" class="flex items-center space-x-3 group open-in-tab"
                data-tab-title="Kelola Usaha" data-tab-icon="fa-solid fa-shapes">
                <div
                    class="w-10 h-10 rounded-xl bg-white p-1 border border-slate-200 shadow-xs ring-2 ring-blue-50 flex items-center justify-center group-hover:scale-105 group-hover:border-blue-300 transition-all duration-200">
                    <x-app-logo class="w-8 h-8" />
                </div>
                <div>
                    <div class="flex items-center space-x-1.5">
                        <span
                            class="font-bold text-slate-900 group-hover:text-blue-600 transition text-sm sm:text-base tracking-tight">{{ $company->name ?? 'Dapur Gemoy' }}</span>
                        @if(($company->subscription_plan ?? $company->plan_type) === 'premium')
                            <span
                                class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-700 border border-amber-200 shadow-2xs">
                                <i class="fa-solid fa-crown text-amber-500 mr-1 text-[9px]"></i> PRO
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200 shadow-2xs">
                                STANDARD
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center space-x-2 text-[11px] text-slate-400 font-medium -mt-0.5">
                        <span>{{ ($company->subscription_plan ?? $company->plan_type) === 'premium' ? 'Multi-Cabang' : '1 Cabang' }}</span>
                        <span>&bull;</span>
                        <span class="text-emerald-600 font-semibold flex items-center">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1 animate-pulse"></span> Cloud Sync
                            Active
                        </span>
                    </div>
                </div>
            </a>

            <!-- SIDEBAR MODE SWITCHER: NEW VS KLASIK (Sesuai Desain v2) -->
            <div class="flex items-center space-x-1 bg-slate-100/90 p-0.5 sm:p-1 rounded-2xl border border-slate-200/90 shadow-2xs">
                <!-- Tombol Sidebar New -->
                <button type="button"
                    @click="sidebarMode = 'new'; localStorage.setItem('sidebar_mode', 'new');"
                    :class="sidebarMode === 'new' 
                        ? 'bg-rose-50 border-rose-200 text-rose-600 shadow-xs font-bold' 
                        : 'text-slate-500 hover:text-slate-800 border-transparent hover:bg-white/60 font-semibold'"
                    class="flex items-center space-x-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl border text-xs transition-all duration-200 cursor-pointer"
                    title="Beralih ke Sidebar Modern (Pop-up Card Grid)">
                    <i class="fa-solid fa-shapes text-rose-500 text-xs"></i>
                    <span>Sidebar New</span>
                </button>

                <!-- Tombol Sidebar Klasik -->
                <button type="button"
                    @click="sidebarMode = 'classic'; localStorage.setItem('sidebar_mode', 'classic'); closePopover(true);"
                    :class="sidebarMode === 'classic' 
                        ? 'bg-blue-50 border-blue-200 text-blue-700 shadow-xs font-bold' 
                        : 'text-slate-500 hover:text-slate-800 border-transparent hover:bg-white/60 font-semibold'"
                    class="flex items-center space-x-1.5 px-2.5 sm:px-3 py-1.5 rounded-xl border text-xs transition-all duration-200 cursor-pointer"
                    title="Beralih ke Sidebar Klasik (Pohon Menu)">
                    <i class="fa-solid fa-forward-step text-xs" :class="sidebarMode === 'classic' ? 'text-blue-600' : 'text-slate-400'"></i>
                    <span>Sidebar Klasik</span>
                </button>
            </div>
        </div>

        <!-- Right Quick Actions, AI Shortcut & User Profile -->
        <div class="flex items-center space-x-2.5 sm:space-x-3">

            <!-- Quick New Transaction Button -->
            @if(isset($company) && $company->isReadOnly())
                <a href="{{ route('subscription.index') }}"
                    class="hidden sm:inline-flex items-center space-x-1.5 text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 px-3.5 py-2 rounded-xl shadow-2xs transition open-in-tab"
                    data-tab-title="Langganan" data-tab-icon="fa-solid fa-lock"
                    title="Akun Terkunci (Read-Only) - Klik untuk perpanjang langganan">
                    <i class="fa-solid fa-lock text-rose-600 text-xs"></i>
                    <span>Terkunci (Read-Only)</span>
                </a>
            @else
                <a href="{{ route('sales.pos') }}"
                    class="hidden md:inline-flex items-center space-x-1.5 text-xs font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 px-3.5 py-2 rounded-xl shadow-2xs transition group"
                    title="Buka Kasir / Point of Sale">
                    <i class="fa-solid fa-cash-register text-emerald-600 text-xs"></i>
                    <span>Kasir POS</span>
                </a>

                <a href="{{ route('transactions.create') }}"
                    class="open-in-tab hidden sm:inline-flex items-center space-x-1.5 text-xs font-bold text-white bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 px-3.5 py-2 rounded-xl shadow-md shadow-blue-600/20 hover:shadow-lg hover:shadow-blue-600/30 transition-all duration-200 group"
                    data-tab-title="Catat Transaksi" data-tab-icon="fa-solid fa-circle-plus">
                    <i class="fa-solid fa-plus text-xs group-hover:rotate-90 transition-transform duration-200"></i>
                    <span>Catat Transaksi</span>
                </a>
            @endif

            <!-- REST API Link Badge -->
            <a href="{{ url('/api/v1/dashboard/summary?company_id=' . ($company->id ?? session('active_company_id', 1))) }}"
                target="_blank"
                class="hidden md:inline-flex items-center space-x-1.5 text-xs bg-slate-50 hover:bg-blue-50/80 text-slate-700 hover:text-blue-700 border border-slate-200 hover:border-blue-200 px-3 py-2 rounded-xl font-semibold transition"
                title="Buka REST API Documentation JSON">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>REST API</span>
            </a>

            <!-- User Profile & Quick Switch Dropdown -->
            <div class="relative" x-data="{ userMenuOpen: false }">
                <button @click="userMenuOpen = !userMenuOpen"
                    class="flex items-center space-x-2.5 text-slate-700 hover:text-blue-600 hover:border-blue-300 text-xs font-semibold bg-white hover:bg-slate-50 p-1.5 px-3 rounded-xl border border-slate-200 shadow-2xs transition focus:outline-none cursor-pointer">
                    <div
                        class="w-7 h-7 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-xs font-extrabold shadow-sm">
                        {{ strtoupper(substr($currentUser->name ?? 'P', 0, 1)) }}
                    </div>
                    <div class="text-left hidden md:block">
                        <span
                            class="block font-bold text-slate-800 text-xs leading-none">{{ $currentUser->name ?? 'Priojaval' }}</span>
                        <span class="text-[10px] text-slate-400 font-medium">{{ strtoupper($currentRole) }}</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 ml-0.5"></i>
                </button>

                <!-- Dropdown Menu -->
                <div x-show="userMenuOpen" x-cloak @click.away="userMenuOpen = false"
                    class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-2xl border border-slate-100 py-2 z-50 animate-in fade-in zoom-in duration-150">
                    <div class="px-4 py-3 border-b border-slate-100">
                        <div class="font-bold text-xs text-slate-900">{{ $currentUser->name }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ $currentUser->email }}</div>
                        <div class="mt-2">
                            <span class="text-[10px] px-2.5 py-0.5 rounded-full font-bold border {{ $roleBadgeColor }}">
                                {{ $roleLabel }}
                            </span>
                        </div>
                    </div>

                    <!-- Quick Role Switcher for Demo -->
                    <div class="px-3 py-2 border-b border-slate-100 bg-slate-50/75">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-2 mb-1.5">Ganti Akun
                            Role (Testing):</p>
                        <div class="space-y-1">
                            <a href="{{ route('login.quick', 'admin') }}"
                                class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg hover:bg-purple-50 text-purple-900 font-semibold transition">
                                <span class="flex items-center"><i
                                        class="fa-solid fa-crown text-purple-600 w-4 mr-1.5"></i> Owner (Admin)</span>
                                @if($currentRole === 'admin') <i
                                class="fa-solid fa-circle-check text-purple-600 text-xs"></i> @endif
                            </a>
                            <a href="{{ route('login.quick', 'accountant') }}"
                                class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg hover:bg-blue-50 text-blue-900 font-semibold transition">
                                <span class="flex items-center"><i
                                        class="fa-solid fa-briefcase text-blue-600 w-4 mr-1.5"></i> Akuntan</span>
                                @if($currentRole === 'accountant') <i
                                class="fa-solid fa-circle-check text-blue-600 text-xs"></i> @endif
                            </a>
                            <a href="{{ route('login.quick', 'auditor') }}"
                                class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg hover:bg-amber-50 text-amber-900 font-semibold transition">
                                <span class="flex items-center"><i
                                        class="fa-solid fa-magnifying-glass text-amber-600 w-4 mr-1.5"></i> Auditor
                                    (Audit)</span>
                                @if($currentRole === 'auditor') <i
                                class="fa-solid fa-circle-check text-amber-600 text-xs"></i> @endif
                            </a>
                            <a href="{{ route('login.quick', 'staff') }}"
                                class="flex items-center justify-between text-xs px-2.5 py-1.5 rounded-lg hover:bg-emerald-50 text-emerald-900 font-semibold transition">
                                <span class="flex items-center"><i
                                        class="fa-solid fa-file-pen text-emerald-600 w-4 mr-1.5"></i> Staff
                                    Operasional</span>
                                @if(in_array($currentRole, ['staff', 'cashier'])) <i
                                class="fa-solid fa-circle-check text-emerald-600 text-xs"></i> @endif
                            </a>
                        </div>
                    </div>

                    <div class="p-1.5 space-y-0.5">
                        <!-- <a href="{{ route('subscription.index') }}"
                            class="flex items-center space-x-2 px-3 py-2 text-xs text-blue-700 hover:bg-blue-50 rounded-xl font-bold transition">
                            <i class="fa-solid fa-credit-card text-blue-600 w-4"></i>
                            <span>Status Langganan & Tagihan</span>
                        </a> -->
                        <a href="{{ route('settings.profile') }}"
                            class="flex items-center space-x-2 px-3 py-2 text-xs text-slate-700 hover:bg-slate-50 rounded-xl font-medium transition">
                            <i class="fa-regular fa-user text-slate-400 w-4"></i>
                            <span>Profil Pengguna</span>
                        </a>
                        <!-- <a href="{{ route('panduan') }}"
                            class="flex items-center space-x-2 px-3 py-2 text-xs text-emerald-700 hover:bg-emerald-50 rounded-xl font-bold transition">
                            <i class="fa-solid fa-book-open text-emerald-600 w-4"></i>
                            <span>Buku Panduan Akuntansi</span>
                        </a> -->

                        <!-- Form Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full flex items-center space-x-2 px-3 py-2 text-xs text-rose-600 hover:bg-rose-50 rounded-xl font-bold transition text-left cursor-pointer">
                                <i class="fa-solid fa-right-from-bracket text-rose-500 w-4"></i>
                                <span>Keluar (Logout)</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </header>

    <!-- MAIN BODY CONTAINER -->
    <div class="flex flex-1 overflow-hidden relative">
        <!-- Backdrop for mobile menu -->
        <div x-show="mobileMenuOpen" @click="mobileMenuOpen = false" x-cloak
            class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-10 lg:hidden transition-opacity"></div>

        <!-- LEFT SIDEBAR (Classic Vertical Tree) -->
        <aside id="app-sidebar"
            class="w-64 bg-white/95 backdrop-blur-md border-r border-slate-200/80 flex-shrink-0 flex flex-col fixed lg:static inset-y-0 left-0 top-16 z-20 transition-transform duration-200 ease-in-out h-[calc(100vh-4rem)]"
            :class="{
                'translate-x-0': mobileMenuOpen,
                '-translate-x-full lg:translate-x-0': !mobileMenuOpen && sidebarMode === 'classic',
                'hidden lg:hidden': sidebarMode === 'new' && !mobileMenuOpen
            }"
            x-show="sidebarMode === 'classic' || mobileMenuOpen"
            x-cloak>

            <div class="flex-1 overflow-y-auto sidebar-scroll p-3 space-y-3">

                <!-- ============================================== -->
                <!-- DASHBOARD                                      -->
                <!-- ============================================== -->
                <div class="mb-2">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('dashboard') ? 'nav-item-parent-active text-blue-700 font-bold' : 'text-slate-600' }}">
                        <div class="flex items-center space-x-2.5 min-w-0">
                            <div
                                class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('dashboard') ? 'bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-blue-500/20' : 'bg-blue-50 text-blue-600 border border-blue-100/60' }}">
                                <i class="fa-solid fa-chart-pie text-xs"></i>
                            </div>
                            <span class="truncate">Dashboard</span>
                        </div>
                        @if(request()->routeIs('dashboard'))
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-600 shrink-0"></span>
                        @endif
                    </a>
                </div>

                <!-- ============================================== -->
                <!-- SECTION 1: 🛒 OPERASIONAL HARIAN               -->
                <!-- ============================================== -->
                <div>
                    <div class="sidebar-section-title">
                        <span>Operasional Harian</span>
                        <i class="fa-solid fa-cart-shopping text-[9px] text-emerald-500"></i>
                    </div>

                    <div class="space-y-1">
                        <!-- 1.1 Kasir POS -->
                        <a href="{{ route('sales.pos') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('sales.pos') ? 'nav-item-parent-active text-emerald-700 font-bold' : 'text-slate-600' }}"
                            title="Kasir / Point of Sale">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('sales.pos') ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-emerald-500/20' : 'bg-emerald-50 text-emerald-600 border border-emerald-100/60' }}">
                                    <i class="fa-solid fa-cash-register text-xs"></i>
                                </div>
                                <span class="truncate">Kasir POS</span>
                            </div>
                        </a>

                        <!-- 1.2 Produk & Stok -->
                        <a href="{{ route('products.index') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('products.*') ? 'nav-item-parent-active text-blue-700 font-bold' : 'text-slate-600' }}"
                            title="Katalog Produk & Stok Barang">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('products.*') ? 'bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-blue-500/20' : 'bg-blue-50 text-blue-600 border border-blue-100/60' }}">
                                    <i class="fa-solid fa-boxes-stacked text-xs"></i>
                                </div>
                                <span class="truncate">Produk & Stok</span>
                            </div>
                        </a>

                        <!-- 1.3 Penjualan -->
                        <a href="{{ route('sales.index') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('sales.index*') || request()->routeIs('sales.show') ? 'nav-item-parent-active text-teal-700 font-bold' : 'text-slate-600' }}"
                            title="Daftar Faktur & Riwayat Penjualan">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('sales.index*') || request()->routeIs('sales.show') ? 'bg-gradient-to-tr from-teal-600 to-emerald-600 text-white shadow-teal-500/20' : 'bg-teal-50 text-teal-600 border border-teal-100/60' }}">
                                    <i class="fa-solid fa-file-invoice text-xs"></i>
                                </div>
                                <span class="truncate">Penjualan</span>
                            </div>
                        </a>

                        <!-- 1.4 Pembelian -->
                        <a href="{{ route('purchases.index') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('purchases.*') ? 'nav-item-parent-active text-amber-700 font-bold' : 'text-slate-600' }}"
                            title="Daftar Pembelian & Hutang Vendor">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('purchases.*') ? 'bg-gradient-to-tr from-amber-600 to-orange-600 text-white shadow-amber-500/20' : 'bg-amber-50 text-amber-600 border border-amber-100/60' }}">
                                    <i class="fa-solid fa-truck-ramp-box text-xs"></i>
                                </div>
                                <span class="truncate">Pembelian</span>
                            </div>
                        </a>

                        <!-- 1.5 Kas & Biaya -->
                        <div x-data="{ open: {{ request()->is('transactions*') ? 'true' : 'false' }} }">
                            <button @click="open = !open"
                                class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent cursor-pointer {{ request()->is('transactions*') ? 'nav-item-parent-active text-indigo-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->is('transactions*') ? 'bg-gradient-to-tr from-indigo-600 to-blue-600 text-white shadow-indigo-500/20' : 'bg-indigo-50 text-indigo-600 border border-indigo-100/60' }}">
                                        <i class="fa-solid fa-money-bill-transfer text-xs"></i>
                                    </div>
                                    <span class="truncate">Kas & Biaya</span>
                                </div>
                                <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 shrink-0"
                                    :class="open ? 'rotate-180 text-indigo-600' : 'text-slate-400'"></i>
                            </button>
                            <div x-show="open" x-collapse class="nav-tree-container">
                                <a href="{{ route('transactions.create') }}"
                                    class="nav-sub-link {{ request()->routeIs('transactions.create') ? 'nav-sub-link-active' : '' }}">
                                    <span class="flex items-center space-x-1.5 truncate">
                                        <i class="fa-solid fa-circle-plus text-[10px] {{ request()->routeIs('transactions.create') ? 'text-white' : 'text-emerald-500' }}"></i>
                                        <span>Catat Kas & Biaya</span>
                                    </span>
                                </a>
                                <a href="{{ route('transactions.history') }}"
                                    class="nav-sub-link {{ request()->routeIs('transactions.history') ? 'nav-sub-link-active' : '' }}">
                                    <span class="flex items-center space-x-1.5 truncate">
                                        <i class="fa-solid fa-clock-rotate-left text-[10px] {{ request()->routeIs('transactions.history') ? 'text-white' : 'text-slate-400' }}"></i>
                                        <span>Riwayat Kas & Biaya</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================== -->
                <!-- SECTION 2: 📚 PEMBUKUAN & AKUNTANSI             -->
                <!-- ============================================== -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                    <div>
                        <div class="sidebar-section-title">
                            <span>Pembukuan & Back-Office</span>
                            <i class="fa-solid fa-book-bookmark text-[9px] text-indigo-500"></i>
                        </div>

                        <div class="space-y-1">
                            <!-- 2.1 Jurnal Umum -->
                            <a href="{{ route('reports.journal') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('reports.journal') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('reports.journal') ? 'bg-gradient-to-tr from-purple-600 to-indigo-600 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-600 border border-purple-100/60' }}">
                                        <i class="fa-solid fa-receipt text-xs"></i>
                                    </div>
                                    <span class="truncate">Jurnal Umum</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold text-purple-700 bg-purple-50 border border-purple-200 px-1.5 py-0.5 rounded">Audit</span>
                            </a>

                            <!-- 2.2 Bagan Akun (COA) -->
                            <a href="{{ route('master.accounts') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('master.accounts') ? 'nav-item-parent-active text-sky-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('master.accounts') ? 'bg-gradient-to-tr from-sky-600 to-blue-600 text-white shadow-sky-500/20' : 'bg-sky-50 text-sky-600 border border-sky-100/60' }}">
                                        <i class="fa-solid fa-database text-xs"></i>
                                    </div>
                                    <span class="truncate">Bagan Akun (COA)</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold px-1.5 py-0.5 rounded bg-sky-50 text-sky-600 border border-sky-200 font-mono">{{ $activeCompanyCoaCount ?? 'COA' }}</span>
                            </a>

                            <!-- 2.3 Aset Tetap -->
                            <div x-data="{ open: {{ request()->is('assets*') ? 'true' : 'false' }} }">
                                <button @click="open = !open"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent cursor-pointer {{ request()->is('assets*') ? 'nav-item-parent-active text-emerald-700 font-bold' : 'text-slate-600' }}">
                                    <div class="flex items-center space-x-2.5 min-w-0">
                                        <div
                                            class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->is('assets*') ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-emerald-500/20' : 'bg-emerald-50 text-emerald-600 border border-emerald-100/60' }}">
                                            <i class="fa-solid fa-boxes-stacked text-xs"></i>
                                        </div>
                                        <span class="truncate">Aset Tetap</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 shrink-0"
                                        :class="open ? 'rotate-180 text-emerald-600' : 'text-slate-400'"></i>
                                </button>
                                <div x-show="open" x-collapse class="nav-tree-container">
                                    <a href="{{ route('assets.index') }}"
                                        class="nav-sub-link {{ request()->routeIs('assets.index') ? 'nav-sub-link-active' : '' }}">
                                        <span>Daftar Aset & Susut</span>
                                    </a>
                                    <a href="{{ route('assets.create') }}"
                                        class="nav-sub-link {{ request()->routeIs('assets.create') ? 'nav-sub-link-active' : '' }}">
                                        <span>+ Tambah Aset</span>
                                    </a>
                                    <a href="{{ route('master.asset_types') }}"
                                        class="nav-sub-link {{ request()->routeIs('master.asset_types') ? 'nav-sub-link-active' : '' }}">
                                        <span>Tipe Aset Tetap</span>
                                    </a>
                                </div>
                            </div>

                            <!-- 2.4 Tutup Buku -->
                            <a href="{{ route('closing.index') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->is('closing*') ? 'nav-item-parent-active text-rose-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->is('closing*') ? 'bg-gradient-to-tr from-rose-600 to-pink-600 text-white shadow-rose-500/20' : 'bg-rose-50 text-rose-600 border border-rose-100/60' }}">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </div>
                                    <span class="truncate">Tutup Buku</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold px-1.5 py-0.5 rounded bg-rose-50 text-rose-600 border border-rose-200">Auto</span>
                            </a>

                            <!-- 2.5 Proyek & Pajak (Dimensi & Master) -->
                            <div x-data="{ open: {{ request()->is('master/projects*') || request()->is('master/departments*') || request()->is('master/taxes*') || request()->is('master/tags*') ? 'true' : 'false' }} }">
                                <button @click="open = !open"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent cursor-pointer {{ request()->is('master/projects*') || request()->is('master/departments*') || request()->is('master/taxes*') || request()->is('master/tags*') ? 'nav-item-parent-active text-indigo-700 font-bold' : 'text-slate-600' }}">
                                    <div class="flex items-center space-x-2.5 min-w-0">
                                        <div
                                            class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->is('master/projects*') || request()->is('master/departments*') || request()->is('master/taxes*') || request()->is('master/tags*') ? 'bg-gradient-to-tr from-indigo-600 to-blue-600 text-white shadow-indigo-500/20' : 'bg-indigo-50 text-indigo-600 border border-indigo-100/60' }}">
                                            <i class="fa-solid fa-diagram-project text-xs"></i>
                                        </div>
                                        <span class="truncate">Proyek & Pajak</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 shrink-0"
                                        :class="open ? 'rotate-180 text-indigo-600' : 'text-slate-400'"></i>
                                </button>
                                <div x-show="open" x-collapse class="nav-tree-container">
                                    <a href="{{ route('master.projects') }}"
                                        class="nav-sub-link {{ request()->routeIs('master.projects*') ? 'nav-sub-link-active' : '' }}">
                                        <span>Proyek & Sub-Proyek</span>
                                    </a>
                                    <a href="{{ route('master.departments') }}"
                                        class="nav-sub-link {{ request()->routeIs('master.departments*') ? 'nav-sub-link-active' : '' }}">
                                        <span>Departemen</span>
                                    </a>
                                    <a href="{{ route('master.taxes') }}"
                                        class="nav-sub-link {{ request()->routeIs('master.taxes') || request()->routeIs('taxes.index') ? 'nav-sub-link-active' : '' }}">
                                        <span>Pajak</span>
                                    </a>
                                    <a href="{{ route('master.tags') }}"
                                        class="nav-sub-link {{ request()->routeIs('master.tags') ? 'nav-sub-link-active' : '' }}">
                                        <span>Tag / Label</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- ============================================== -->
                <!-- SECTION 3: 📈 LAPORAN                           -->
                <!-- ============================================== -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                    <div>
                        <div class="sidebar-section-title">
                            <span>Laporan</span>
                            <i class="fa-solid fa-chart-column text-[9px] text-purple-500"></i>
                        </div>

                        <div class="space-y-1">
                            <!-- 3.1 Laba Rugi -->
                            <a href="{{ route('reports.profit_loss') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('reports.profit_loss') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('reports.profit_loss') ? 'bg-gradient-to-tr from-purple-600 to-indigo-600 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-600 border border-purple-100/60' }}">
                                        <i class="fa-solid fa-chart-line text-xs"></i>
                                    </div>
                                    <span class="truncate">Laba Rugi</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold text-purple-600 bg-purple-50 border border-purple-200 px-1.5 py-0.5 rounded">P&L</span>
                            </a>

                            <!-- 3.2 Neraca -->
                            <a href="{{ route('reports.balance_sheet') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('reports.balance_sheet') ? 'nav-item-parent-active text-emerald-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('reports.balance_sheet') ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-emerald-500/20' : 'bg-emerald-50 text-emerald-600 border border-emerald-100/60' }}">
                                        <i class="fa-solid fa-scale-balanced text-xs"></i>
                                    </div>
                                    <span class="truncate">Neraca</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-200 px-1.5 py-0.5 rounded">Posisi</span>
                            </a>

                            <!-- 3.3 Arus Kas -->
                            <a href="{{ route('reports.cash_flow') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('reports.cash_flow') ? 'nav-item-parent-active text-fuchsia-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('reports.cash_flow') ? 'bg-gradient-to-tr from-fuchsia-600 to-purple-600 text-white shadow-fuchsia-500/20' : 'bg-fuchsia-50 text-fuchsia-600 border border-fuchsia-100/60' }}">
                                        <i class="fa-solid fa-money-bill-trend-up text-xs"></i>
                                    </div>
                                    <span class="truncate">Arus Kas</span>
                                </div>
                            </a>

                            <!-- 3.4 Laporan Penjualan -->
                            <a href="{{ route('reports.sales') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('reports.sales') ? 'nav-item-parent-active text-teal-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('reports.sales') ? 'bg-gradient-to-tr from-teal-600 to-emerald-600 text-white shadow-teal-500/20' : 'bg-teal-50 text-teal-600 border border-teal-100/60' }}">
                                        <i class="fa-solid fa-chart-column text-xs"></i>
                                    </div>
                                    <span class="truncate">Laporan Penjualan</span>
                                </div>
                                <span class="shrink-0 text-[9px] font-bold text-teal-700 bg-teal-50 border border-teal-200 px-1.5 py-0.5 rounded">Omset</span>
                            </a>

                            <!-- 3.5 Buku Besar & Neraca Saldo -->
                            <div x-data="{ openLedger: {{ request()->routeIs('reports.general_ledger') || request()->routeIs('reports.trial_balance') || request()->routeIs('reports.operating_expenses') ? 'true' : 'false' }} }">
                                <button @click="openLedger = !openLedger"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent cursor-pointer {{ request()->routeIs('reports.general_ledger') || request()->routeIs('reports.trial_balance') || request()->routeIs('reports.operating_expenses') ? 'nav-item-parent-active text-indigo-700 font-bold' : 'text-slate-600' }}">
                                    <div class="flex items-center space-x-2.5 min-w-0">
                                        <div
                                            class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('reports.general_ledger') || request()->routeIs('reports.trial_balance') || request()->routeIs('reports.operating_expenses') ? 'bg-gradient-to-tr from-indigo-600 to-purple-600 text-white shadow-indigo-500/20' : 'bg-indigo-50 text-indigo-600 border border-indigo-100/60' }}">
                                            <i class="fa-solid fa-book-journal-whills text-xs"></i>
                                        </div>
                                        <span class="truncate">Buku Besar & Saldo</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 shrink-0"
                                        :class="openLedger ? 'rotate-180 text-indigo-600' : 'text-slate-400'"></i>
                                </button>
                                <div x-show="openLedger" x-collapse class="nav-tree-container">
                                    <a href="{{ route('reports.general_ledger') }}"
                                        class="nav-sub-link {{ request()->routeIs('reports.general_ledger') ? 'nav-sub-link-active' : '' }}">
                                        <span>Buku Besar</span>
                                    </a>
                                    <a href="{{ route('reports.trial_balance') }}"
                                        class="nav-sub-link {{ request()->routeIs('reports.trial_balance') ? 'nav-sub-link-active' : '' }}">
                                        <span>Neraca Saldo</span>
                                    </a>
                                    <a href="{{ route('reports.operating_expenses') }}"
                                        class="nav-sub-link {{ request()->routeIs('reports.operating_expenses') ? 'nav-sub-link-active' : '' }}">
                                        <span>Beban Operasional</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- ============================================== -->
                <!-- SECTION 4: ⚙️ PENGATURAN                        -->
                <!-- ============================================== -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                <div>
                    <div class="sidebar-section-title">
                        <span>Pengaturan</span>
                        <i class="fa-solid fa-gear text-[9px] text-slate-400"></i>
                    </div>

                    <div class="space-y-1">
                        <!-- 4.1 Kontak Mitra -->
                        <a href="{{ route('master.contacts') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('master.contacts') ? 'nav-item-parent-active text-emerald-700 font-bold' : 'text-slate-600' }}"
                            title="Pelanggan & Vendor">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('master.contacts') ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-emerald-500/20' : 'bg-emerald-50 text-emerald-600 border border-emerald-100/60' }}">
                                    <i class="fa-solid fa-address-book text-xs"></i>
                                </div>
                                <span class="truncate">Kontak Mitra</span>
                            </div>
                        </a>

                        <!-- 4.2 Metode Pembayaran -->
                        <a href="{{ route('master.payment_methods') }}"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('master.payment_methods') ? 'nav-item-parent-active text-amber-700 font-bold' : 'text-slate-600' }}">
                            <div class="flex items-center space-x-2.5 min-w-0">
                                <div
                                    class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('master.payment_methods') ? 'bg-gradient-to-tr from-amber-600 to-orange-600 text-white shadow-amber-500/20' : 'bg-amber-50 text-amber-600 border border-amber-100/60' }}">
                                    <i class="fa-solid fa-credit-card text-xs"></i>
                                </div>
                                <span class="truncate">Metode Bayar</span>
                            </div>
                            <span class="shrink-0 text-[9px] font-bold text-amber-700 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded">Kas/Bank</span>
                        </a>

                        @if($currentRole === 'admin')
                            <!-- 4.3 Paket Langganan -->
                            <a href="{{ route('subscription.index') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('subscription.*') ? 'nav-item-parent-active text-blue-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('subscription.*') ? 'bg-gradient-to-tr from-blue-600 to-indigo-600 text-white shadow-blue-500/20' : 'bg-blue-50 text-blue-600 border border-blue-100/60' }}">
                                        <i class="fa-solid fa-crown text-xs"></i>
                                    </div>
                                    <span class="truncate">Paket Langganan</span>
                                </div>
                                <span
                                    class="shrink-0 text-[9px] font-bold uppercase {{ ($company->subscription_plan ?? $company->plan_type) === 'premium' ? 'text-amber-700 bg-amber-50 border border-amber-200' : 'text-blue-700 bg-blue-50 border border-blue-200' }} px-1.5 py-0.5 rounded">
                                    {{ ($company->subscription_plan ?? $company->plan_type) === 'premium' ? 'PRO' : 'SaaS' }}
                                </span>
                            </a>

                            <!-- 4.4 Pengaturan Sistem (Dropdown) -->
                            <div x-data="{ open: {{ request()->is('settings*') ? 'true' : 'false' }} }">
                                <button @click="open = !open"
                                    class="w-full flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent cursor-pointer {{ request()->is('settings*') ? 'nav-item-parent-active text-slate-900 font-bold' : 'text-slate-600' }}">
                                    <div class="flex items-center space-x-2.5 min-w-0">
                                        <div
                                            class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->is('settings*') ? 'bg-gradient-to-tr from-slate-700 to-slate-900 text-white shadow-slate-500/20' : 'bg-slate-100 text-slate-700 border border-slate-200/60' }}">
                                            <i class="fa-solid fa-sliders text-xs"></i>
                                        </div>
                                        <span class="truncate">Pengaturan Sistem</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-down text-[9px] transition-transform duration-200 shrink-0"
                                        :class="open ? 'rotate-180 text-slate-700' : 'text-slate-400'"></i>
                                </button>
                                <div x-show="open" x-collapse class="nav-tree-container">
                                    <a href="{{ route('settings.main') }}"
                                        class="nav-sub-link {{ request()->routeIs('settings.main') ? 'nav-sub-link-active' : '' }}">
                                        <span>Pengaturan Utama</span>
                                    </a>
                                    <a href="{{ route('settings.account_mappings') }}"
                                        class="nav-sub-link {{ request()->routeIs('settings.account_mappings') ? 'nav-sub-link-active' : '' }}">
                                        <span>Akun Default</span>
                                    </a>
                                    <a href="{{ route('settings.employees') }}"
                                        class="nav-sub-link {{ request()->routeIs('settings.employees') ? 'nav-sub-link-active' : '' }}">
                                        <span>Karyawan & Akses</span>
                                    </a>
                                    <a href="{{ route('settings.profile') }}"
                                        class="nav-sub-link {{ request()->routeIs('settings.profile') ? 'nav-sub-link-active' : '' }}">
                                        <span>Profil & Keamanan</span>
                                    </a>
                                </div>
                            </div>

                            <!-- 4.5 Ganti Usaha -->
                            <a href="{{ route('company.switch') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('company.switch') ? 'nav-item-parent-active text-amber-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('company.switch') ? 'bg-gradient-to-tr from-amber-600 to-orange-600 text-white shadow-amber-500/20' : 'bg-amber-50 text-amber-600 border border-amber-100/60' }}">
                                        <i class="fa-solid fa-building text-xs"></i>
                                    </div>
                                    <span class="truncate">Ganti Usaha</span>
                                </div>
                                <span
                                    class="shrink-0 text-[9px] font-bold text-amber-600 bg-amber-50 border border-amber-200 px-1.5 py-0.5 rounded">Multi</span>
                            </a>

                            <!-- 4.6 Panduan & REST API -->
                            <a href="{{ route('panduan') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('panduan*') ? 'nav-item-parent-active text-emerald-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('panduan*') ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-emerald-500/20' : 'bg-emerald-50 text-emerald-600 border border-emerald-100/60' }}">
                                        <i class="fa-solid fa-book-open text-xs"></i>
                                    </div>
                                    <span class="truncate">Panduan</span>
                                </div>
                            </a>

                            <a href="{{ route('docs.api') }}" target="_blank"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('docs.api*') ? 'nav-item-parent-active text-brand-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('docs.api*') ? 'bg-gradient-to-tr from-brand-600 to-indigo-600 text-white shadow-brand-500/20' : 'bg-brand-50 text-brand-600 border border-brand-100/60' }}">
                                        <i class="fa-solid fa-code text-xs"></i>
                                    </div>
                                    <span class="truncate">API Docs</span>
                                </div>
                                <span
                                    class="shrink-0 text-[9px] font-bold text-brand-700 bg-brand-50 border border-brand-200 px-1.5 py-0.5 rounded">REST</span>
                            </a>
                        @endif
                    </div>
                </div>
                @endif

                <!-- SECTION 5: SUPER ADMIN SAAS (MASTER CONTROL) -->
                @if($currentUser && ($currentUser->is_superadmin || $currentUser->email === 'superadmin@dapurgemoy.com' || request()->is('superadmin*')))
                    <div>
                        <div class="sidebar-section-title">
                            <span>Master SaaS Portal</span>
                            <i class="fa-solid fa-crown text-[9px] text-amber-500"></i>
                        </div>

                        <div class="space-y-1">
                            <a href="{{ route('superadmin.dashboard') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('superadmin.dashboard') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('superadmin.dashboard') ? 'bg-gradient-to-tr from-purple-700 to-indigo-800 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                        <i class="fa-solid fa-chart-line text-xs"></i>
                                    </div>
                                    <span class="truncate">SaaS Overview</span>
                                </div>
                            </a>

                            <a href="{{ route('superadmin.tenants') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('superadmin.tenants') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('superadmin.tenants') ? 'bg-gradient-to-tr from-purple-700 to-indigo-800 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                        <i class="fa-solid fa-building-user text-xs"></i>
                                    </div>
                                    <span class="truncate">Semua Tenant</span>
                                </div>
                            </a>

                            <a href="{{ route('superadmin.invoices') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('superadmin.invoices') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('superadmin.invoices') ? 'bg-gradient-to-tr from-purple-700 to-indigo-800 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                        <i class="fa-solid fa-receipt text-xs"></i>
                                    </div>
                                    <span class="truncate">Semua Tagihan</span>
                                </div>
                            </a>

                            <a href="{{ route('superadmin.payment_settings') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('superadmin.payment_settings*') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('superadmin.payment_settings*') ? 'bg-gradient-to-tr from-purple-700 to-indigo-800 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                        <i class="fa-solid fa-credit-card text-xs"></i>
                                    </div>
                                    <span class="truncate">Payment Gateway</span>
                                </div>
                            </a>

                            <a href="{{ route('superadmin.plans') }}"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold nav-item-parent {{ request()->routeIs('superadmin.plans*') ? 'nav-item-parent-active text-purple-700 font-bold' : 'text-slate-600' }}">
                                <div class="flex items-center space-x-2.5 min-w-0">
                                    <div
                                        class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0 shadow-2xs {{ request()->routeIs('superadmin.plans*') ? 'bg-gradient-to-tr from-purple-700 to-indigo-800 text-white shadow-purple-500/20' : 'bg-purple-50 text-purple-700 border border-purple-200' }}">
                                        <i class="fa-solid fa-tags text-xs"></i>
                                    </div>
                                    <span class="truncate">Kelola Paket SaaS</span>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif

            </div>

            <!-- Sidebar Footer -->
            <div
                class="p-3 border-t border-slate-200/80 text-[11px] text-slate-400 flex items-center justify-between bg-slate-50/70">
                <span class="font-medium text-slate-400">v1.2.0 &bull; Enterprise</span>
                <span
                    class="flex items-center text-blue-700 font-bold bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-100 shadow-2xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5 animate-pulse"></span>
                    {{ strtoupper($currentRole) }}
                </span>
            </div>
        </aside>

        <!-- MODERN SLIM RAIL SIDEBAR (Sidebar New) -->
        <aside id="app-rail-sidebar"
            x-show="sidebarMode === 'new'"
            x-cloak
            class="w-[72px] bg-[#0c1322] border-r border-slate-800 flex-shrink-0 flex flex-col justify-between items-center py-3 z-30 select-none shadow-xl transition-all duration-200 h-[calc(100vh-4rem)]">

            <!-- Top Nav Icon Stack -->
            <div class="w-full flex flex-col items-center space-y-2 overflow-y-auto no-scrollbar py-1">
                <!-- 1. Home / Dashboard -->
                <button type="button"
                    @click="TabManager.openTab('{{ route('dashboard') }}', 'Dashboard', 'fa-solid fa-chart-pie'); closePopover();"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group hover:bg-slate-800/60"
                    title="Dashboard Utama">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-blue-400 group-hover:bg-blue-500/10 transition-all">
                        <i class="fa-solid fa-gauge-high text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold text-slate-400 group-hover:text-slate-200 leading-none">Home</span>
                </button>

                <!-- 2. Operasional Harian -->
                <button type="button"
                    @click="openRailMenu('transaksi')"
                    :class="activeRail === 'transaksi' && popoverOpen ? 'bg-indigo-600/20 text-indigo-400 ring-1 ring-indigo-500/40' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200'"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group"
                    title="Operasional Harian (POS, Produk, Penjualan, Pembelian, Kas)">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                        :class="activeRail === 'transaksi' && popoverOpen ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-lg shadow-emerald-600/30' : 'text-slate-400 group-hover:text-white'">
                        <i class="fa-solid fa-cart-shopping text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold leading-none"
                        :class="activeRail === 'transaksi' && popoverOpen ? 'text-emerald-300 font-bold' : 'text-slate-400 group-hover:text-slate-200'">Operasional</span>
                </button>

                <!-- 3. Master Data -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                <button type="button"
                    @click="openRailMenu('master')"
                    :class="activeRail === 'master' && popoverOpen ? 'bg-sky-600/20 text-sky-400 ring-1 ring-sky-500/40' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200'"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group"
                    title="Master Data & Bagan Akun">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                        :class="activeRail === 'master' && popoverOpen ? 'bg-gradient-to-tr from-sky-600 to-blue-600 text-white shadow-lg shadow-sky-600/30' : 'text-slate-400 group-hover:text-white'">
                        <i class="fa-solid fa-database text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold leading-none"
                        :class="activeRail === 'master' && popoverOpen ? 'text-sky-300 font-bold' : 'text-slate-400 group-hover:text-slate-200'">Master</span>
                </button>

                <!-- 4. Aset Tetap -->
                <button type="button"
                    @click="openRailMenu('asset')"
                    :class="activeRail === 'asset' && popoverOpen ? 'bg-emerald-600/20 text-emerald-400 ring-1 ring-emerald-500/40' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200'"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group"
                    title="Aset Tetap & Depresiasi">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                        :class="activeRail === 'asset' && popoverOpen ? 'bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-lg shadow-emerald-600/30' : 'text-slate-400 group-hover:text-white'">
                        <i class="fa-solid fa-boxes-stacked text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold leading-none"
                        :class="activeRail === 'asset' && popoverOpen ? 'text-emerald-300 font-bold' : 'text-slate-400 group-hover:text-slate-200'">Aset Tetap</span>
                </button>

                <!-- 5. Laporan (Active purple style matches screenshot!) -->
                <button type="button"
                    @click="openRailMenu('reports')"
                    :class="activeRail === 'reports' && popoverOpen ? 'bg-purple-600/25 text-purple-400 ring-1 ring-purple-500/50' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200'"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group"
                    title="Laporan Keuangan & Audit">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                        :class="activeRail === 'reports' && popoverOpen ? 'bg-gradient-to-tr from-purple-600 to-indigo-600 text-white shadow-lg shadow-purple-600/40' : 'text-slate-400 group-hover:text-white'">
                        <i class="fa-solid fa-chart-column text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold leading-none"
                        :class="activeRail === 'reports' && popoverOpen ? 'text-purple-300 font-bold' : 'text-slate-400 group-hover:text-slate-200'">Laporan</span>
                </button>
                @endif

                <!-- 6. Sistem & Pengaturan -->
                @if($currentRole === 'admin')
                <button type="button"
                    @click="openRailMenu('settings')"
                    :class="activeRail === 'settings' && popoverOpen ? 'bg-slate-700/40 text-slate-200 ring-1 ring-slate-600/40' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200'"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group"
                    title="Pengaturan Sistem & Hak Akses">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                        :class="activeRail === 'settings' && popoverOpen ? 'bg-gradient-to-tr from-slate-700 to-slate-900 text-white shadow-lg shadow-slate-700/40' : 'text-slate-400 group-hover:text-white'">
                        <i class="fa-solid fa-gear text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold leading-none"
                        :class="activeRail === 'settings' && popoverOpen ? 'text-slate-200 font-bold' : 'text-slate-400 group-hover:text-slate-200'">Sistem</span>
                </button>
                @endif

                <!-- 7. SaaS Master Admin (if superadmin) -->
                @if($currentUser && ($currentUser->is_superadmin || $currentUser->email === 'superadmin@dapurgemoy.com' || request()->is('superadmin*')))
                <button type="button"
                    @click="openRailMenu('saas')"
                    :class="activeRail === 'saas' && popoverOpen ? 'bg-amber-600/20 text-amber-400 ring-1 ring-amber-500/40' : 'text-slate-400 hover:bg-slate-800/60 hover:text-slate-200'"
                    class="w-[58px] py-2 px-1 rounded-xl flex flex-col items-center justify-center space-y-1 transition-all duration-200 text-center cursor-pointer group"
                    title="Super Admin SaaS Control">
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center transition-all"
                        :class="activeRail === 'saas' && popoverOpen ? 'bg-gradient-to-tr from-amber-500 to-orange-600 text-white shadow-lg shadow-amber-500/30' : 'text-amber-400/80 group-hover:text-amber-300'">
                        <i class="fa-solid fa-crown text-base"></i>
                    </div>
                    <span class="text-[10px] font-semibold leading-none"
                        :class="activeRail === 'saas' && popoverOpen ? 'text-amber-300 font-bold' : 'text-slate-400 group-hover:text-slate-200'">SaaS</span>
                </button>
                @endif
            </div>

            <!-- Bottom Profile Initial Indicator -->
            <div class="w-full flex flex-col items-center pt-2 border-t border-slate-800/80">
                <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 text-white flex items-center justify-center text-xs font-black shadow-md cursor-pointer"
                    title="{{ $currentUser->name }} ({{ strtoupper($currentRole) }})">
                    {{ strtoupper(substr($currentUser->name ?? 'P', 0, 1)) }}
                </div>
            </div>
        </aside>

        <!-- POPOVER BACKDROP (Only active when NOT pinned for smooth click-away close) -->
        <div x-show="sidebarMode === 'new' && popoverOpen && !popoverPinned"
            @click="closePopover()"
            x-cloak
            class="fixed inset-0 z-30 bg-slate-900/20 backdrop-blur-[1px] transition-opacity"></div>

        <!-- FLOATING POPOVER MODAL (SIDEBAR NEW CARDS GRID) -->
        <div id="sidebar-new-popover"
            x-show="sidebarMode === 'new' && popoverOpen"
            x-cloak
            @click.outside="closePopover()"
            class="fixed left-20 top-[4.5rem] z-40 w-[94vw] sm:w-[640px] md:w-[740px] lg:w-[800px] max-w-[840px] bg-white rounded-3xl shadow-2xl border border-slate-200/90 p-5 sm:p-6 transition-all duration-200 animate-in fade-in zoom-in-95 select-none">

            <!-- POPOVER HEADER -->
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 gap-3">
                <!-- Category Icon & Title with Colored Underline -->
                <div class="flex items-center space-x-3">
                    <!-- Icon per Category -->
                    <template x-if="activeRail === 'reports'">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-600 to-indigo-600 text-white flex items-center justify-center shadow-md shadow-purple-600/30">
                            <i class="fa-solid fa-chart-column text-base"></i>
                        </div>
                    </template>
                    <template x-if="activeRail === 'transaksi'">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-indigo-600 to-blue-600 text-white flex items-center justify-center shadow-md shadow-indigo-600/30">
                            <i class="fa-solid fa-money-bill-transfer text-base"></i>
                        </div>
                    </template>
                    <template x-if="activeRail === 'master'">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-sky-600 to-blue-600 text-white flex items-center justify-center shadow-md shadow-sky-600/30">
                            <i class="fa-solid fa-database text-base"></i>
                        </div>
                    </template>
                    <template x-if="activeRail === 'asset'">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white flex items-center justify-center shadow-md shadow-emerald-600/30">
                            <i class="fa-solid fa-boxes-stacked text-base"></i>
                        </div>
                    </template>
                    <template x-if="activeRail === 'settings'">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-slate-700 to-slate-900 text-white flex items-center justify-center shadow-md shadow-slate-700/30">
                            <i class="fa-solid fa-gear text-base"></i>
                        </div>
                    </template>
                    <template x-if="activeRail === 'saas'">
                        <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-600 text-white flex items-center justify-center shadow-md shadow-amber-500/30">
                            <i class="fa-solid fa-crown text-base"></i>
                        </div>
                    </template>

                    <!-- Title with underline -->
                    <div>
                        <h3 class="text-lg sm:text-xl font-extrabold text-slate-900 leading-tight">
                            <span x-show="activeRail === 'reports'" class="border-b-2 border-purple-600 pb-0.5">Laporan Keuangan</span>
                            <span x-show="activeRail === 'transaksi'" class="border-b-2 border-emerald-600 pb-0.5">Operasional Harian</span>
                            <span x-show="activeRail === 'master'" class="border-b-2 border-sky-600 pb-0.5">Pembukuan & Back-Office</span>
                            <span x-show="activeRail === 'asset'" class="border-b-2 border-emerald-600 pb-0.5">Aset Tetap</span>
                            <span x-show="activeRail === 'settings'" class="border-b-2 border-slate-700 pb-0.5">Pengaturan Sistem</span>
                            <span x-show="activeRail === 'saas'" class="border-b-2 border-amber-600 pb-0.5">Master SaaS Portal</span>
                        </h3>
                    </div>
                </div>

                <!-- Center Search Input & Action Controls -->
                <div class="flex items-center space-x-2">
                    <!-- Search / Filter Menu Input -->
                    <div class="relative w-36 sm:w-56 md:w-64">
                        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                        <input type="text"
                            x-model="menuFilter"
                            placeholder="Filter menu..."
                            class="w-full pl-8 pr-3 py-1.5 text-xs bg-slate-50 border border-slate-200 rounded-full focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition placeholder:text-slate-400">
                        <button x-show="menuFilter" @click="menuFilter = ''" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 text-[10px]">
                            <i class="fa-solid fa-circle-xmark"></i>
                        </button>
                    </div>

                    <!-- Pin Button (📌) -->
                    <button type="button"
                        @click="togglePin()"
                        :class="popoverPinned ? 'bg-blue-50 text-blue-600 border-blue-300 ring-2 ring-blue-100 font-bold' : 'bg-slate-50 text-slate-400 hover:text-slate-600 border-slate-200'"
                        class="w-8 h-8 rounded-xl border flex items-center justify-center transition-all cursor-pointer shadow-2xs"
                        :title="popoverPinned ? 'Pin Aktif: Menu tetap terbuka saat klik di luar' : 'Klik untuk Pin menu agar tetap terbuka'">
                        <i class="fa-solid fa-thumbtack text-xs" :class="{ '-rotate-45': !popoverPinned }"></i>
                    </button>

                    <!-- Close Button (✕) -->
                    <button type="button"
                        @click="closePopover(true)"
                        class="w-8 h-8 rounded-xl border border-slate-200 bg-slate-50 hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 text-slate-400 flex items-center justify-center transition-all cursor-pointer shadow-2xs"
                        title="Tutup Menu (ESC)">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- POPOVER BODY: 4-COLUMN RESPONSIVE CARD GRID -->
            <div class="py-3.5 max-h-[62vh] overflow-y-auto sidebar-scroll">

                <!-- 1. CATEGORY: LAPORAN (Matches user screenshot 1 exactly!) -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                <div x-show="activeRail === 'reports'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    <!-- 1.1 Jurnal Umum -->
                    <a href="{{ route('reports.journal') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'jurnal umum audit'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-sky-200/80 bg-sky-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Jurnal Umum" data-tab-icon="fa-solid fa-receipt">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-receipt text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Jurnal Umum</span>
                    </a>

                    <!-- 1.2 Laba Rugi (P&L) -->
                    <a href="{{ route('reports.profit_loss') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'laba rugi profit loss p&l'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-sky-200/80 bg-sky-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Laba Rugi (P&L)" data-tab-icon="fa-solid fa-chart-line">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-chart-line text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Laba Rugi (P&L)</span>
                    </a>

                    <!-- 1.3 Neraca Keuangan -->
                    <a href="{{ route('reports.balance_sheet') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'neraca keuangan balance sheet aktiva pasiva'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-sky-200/80 bg-sky-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Neraca Keuangan" data-tab-icon="fa-solid fa-scale-balanced">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-scale-balanced text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Neraca Keuangan</span>
                    </a>

                    <!-- 1.4 Neraca Saldo -->
                    <a href="{{ route('reports.trial_balance') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'neraca saldo trial balance'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-sky-200/80 bg-sky-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Neraca Saldo" data-tab-icon="fa-solid fa-scale-unbalanced">
                        <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 border border-cyan-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-scale-unbalanced text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Neraca Saldo</span>
                    </a>

                    <!-- 1.5 Buku Besar (Ledger) -->
                    <a href="{{ route('reports.general_ledger') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'buku besar general ledger buku transaksi'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-sky-200/80 bg-sky-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Buku Besar (Ledger)" data-tab-icon="fa-solid fa-book-journal-whills">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-book-journal-whills text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Buku Besar (Ledger)</span>
                    </a>

                    <!-- 1.6 Arus Kas -->
                    <a href="{{ route('reports.cash_flow') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'arus kas cash flow kas masuk kas keluar'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-purple-200/80 bg-purple-50/20 hover:bg-white hover:border-purple-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Arus Kas" data-tab-icon="fa-solid fa-money-bill-trend-up">
                        <div class="w-12 h-12 rounded-xl bg-fuchsia-50 text-fuchsia-600 border border-fuchsia-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-money-bill-trend-up text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-purple-600 leading-snug">Arus Kas</span>
                    </a>

                    <!-- 1.7 Beban Operasional -->
                    <a href="{{ route('reports.operating_expenses') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'beban operasional expense pengeluaran biaya'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-purple-200/80 bg-purple-50/20 hover:bg-white hover:border-rose-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Beban Operasional" data-tab-icon="fa-solid fa-file-invoice-dollar">
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 border border-rose-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-file-invoice-dollar text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-rose-600 leading-snug">Beban Operasional</span>
                    </a>

                    <!-- 1.8 Laporan Penjualan -->
                    <a href="{{ route('reports.sales') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'laporan penjualan sales omset omzet produk terlaris best seller'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/20 hover:bg-white hover:border-emerald-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Laporan Penjualan" data-tab-icon="fa-solid fa-chart-column">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 border border-teal-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-chart-column text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-teal-600 leading-snug">Laporan Penjualan</span>
                    </a>
                </div>
                @endif

                <!-- 2. CATEGORY: TRANSAKSI & PENJUALAN -->
                <div x-show="activeRail === 'transaksi'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    <!-- 2.0 Kasir Cepat (POS) -->
                    <a href="{{ route('sales.pos') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'kasir pos point of sale struk nota penjualan barang'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-300 bg-emerald-50/50 hover:bg-white hover:border-emerald-500 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-emerald-600 text-white flex items-center justify-center mb-2.5 shadow-md shadow-emerald-600/30 group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-cash-register text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-700 leading-snug">Kasir Cepat (POS)</span>
                    </a>

                    <!-- 2.0.1 Faktur & Piutang Penjualan -->
                    <a href="{{ route('sales.index') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'penjualan invoice faktur piutang tagihan customer'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-teal-200/80 bg-teal-50/20 hover:bg-white hover:border-teal-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 border border-teal-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-file-invoice-dollar text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-teal-600 leading-snug">Faktur & Piutang</span>
                    </a>

                    <!-- 2.0.2 Produk & Layanan -->
                    <a href="{{ route('products.index') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'produk barang layanan stok katalog inventaris sku'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-blue-200/80 bg-blue-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-boxes-stacked text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Produk & Layanan</span>
                    </a>

                    <!-- 2.0.3 Pembelian & Hutang Supplier -->
                    <a href="{{ route('purchases.index') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'pembelian kulakan supplier hutang stok order masuk'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-amber-200/80 bg-amber-50/20 hover:bg-white hover:border-amber-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-truck-ramp-box text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-600 leading-snug">Pembelian & Hutang</span>
                    </a>

                    <!-- 2.1 Catat Transaksi -->
                    <a href="{{ route('transactions.create') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'catat transaksi baru tambah jurnal'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/20 hover:bg-white hover:border-emerald-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Catat Transaksi" data-tab-icon="fa-solid fa-circle-plus">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-circle-plus text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-600 leading-snug">Catat Transaksi</span>
                    </a>

                    <!-- 2.2 Riwayat Transaksi -->
                    <a href="{{ route('transactions.history') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'riwayat transaksi history daftar mutasi'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-blue-200/80 bg-blue-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Riwayat Transaksi" data-tab-icon="fa-solid fa-clock-rotate-left">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-clock-rotate-left text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Riwayat Transaksi</span>
                    </a>

                    <!-- 2.3 Asisten AI Gemini -->
                    <a href="{{ route('transactions.create') }}?ai=1"
                        @click="closePopover()"
                        x-show="!menuFilter || 'ai gemini asisten artificial intelligence otomatis'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-purple-200/80 bg-purple-50/20 hover:bg-white hover:border-purple-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Asisten AI Gemini" data-tab-icon="fa-solid fa-wand-magic-sparkles">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-purple-600 leading-snug">Asisten AI Gemini</span>
                    </a>

                    <!-- 2.4 Jurnal Penyesuaian -->
                    <a href="{{ route('transactions.create') }}?type=adjustment"
                        @click="closePopover()"
                        x-show="!menuFilter || 'jurnal penyesuaian adjusting entry'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-amber-200/80 bg-amber-50/20 hover:bg-white hover:border-amber-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Jurnal Penyesuaian" data-tab-icon="fa-solid fa-sliders">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-sliders text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-600 leading-snug">Jurnal Penyesuaian</span>
                    </a>
                </div>

                <!-- 3. CATEGORY: MASTER DATA -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                <div x-show="activeRail === 'master'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    <!-- 3.1 Bagan Akun (COA) -->
                    <a href="{{ route('master.accounts') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'akun coa bagan chart of accounts'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-sky-200/80 bg-sky-50/20 hover:bg-white hover:border-sky-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Bagan Akun (COA)" data-tab-icon="fa-solid fa-database">
                        <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-600 border border-sky-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-database text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-sky-600 leading-snug">Akun (COA)</span>
                    </a>

                    <!-- 3.2 Departemen -->
                    <a href="{{ route('master.departments') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'departemen divisi unit kerja cost center'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-blue-200/80 bg-blue-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Departemen" data-tab-icon="fa-solid fa-sitemap">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-sitemap text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Departemen</span>
                    </a>

                    <!-- 3.3 Proyek (Project) -->
                    <a href="{{ route('master.projects') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'proyek project profit center cost'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-indigo-200/80 bg-indigo-50/20 hover:bg-white hover:border-indigo-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Proyek (Project)" data-tab-icon="fa-solid fa-diagram-project">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-diagram-project text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-indigo-600 leading-snug">Proyek (Project)</span>
                    </a>

                    <!-- 3.4 Tutup Buku -->
                    <a href="{{ route('closing.index') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'tutup buku closing akhir bulan periode tahun'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-rose-200/80 bg-rose-50/20 hover:bg-white hover:border-rose-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Tutup Buku" data-tab-icon="fa-solid fa-calculator">
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 border border-rose-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-calculator text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-rose-600 leading-snug">Tutup Buku</span>
                    </a>

                    <!-- 3.5 Pelanggan & Vendor -->
                    <a href="{{ route('master.contacts') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'pelanggan vendor kontak supplier customer rekanan'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/20 hover:bg-white hover:border-emerald-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Pelanggan & Vendor" data-tab-icon="fa-solid fa-address-book">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-address-book text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-600 leading-snug">Pelanggan & Vendor</span>
                    </a>

                    <!-- 3.6 Metode Bayar -->
                    <a href="{{ route('master.payment_methods') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'metode bayar bank kas transfer qris rekening'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-amber-200/80 bg-amber-50/20 hover:bg-white hover:border-amber-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Metode Bayar" data-tab-icon="fa-solid fa-credit-card">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-credit-card text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-600 leading-snug">Metode Bayar</span>
                    </a>

                    <!-- 3.7 Master Pajak -->
                    <a href="{{ route('master.taxes') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'master pajak ppn pph djp tarif'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-orange-200/80 bg-orange-50/20 hover:bg-white hover:border-orange-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Master Pajak" data-tab-icon="fa-solid fa-receipt">
                        <div class="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 border border-orange-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-receipt text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-orange-600 leading-snug">Master Pajak</span>
                    </a>

                    <!-- 3.8 Tag / Label -->
                    <a href="{{ route('master.tags') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'tag label kategori bebas transaksi'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-teal-200/80 bg-teal-50/20 hover:bg-white hover:border-teal-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Tag / Label" data-tab-icon="fa-solid fa-tags">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 border border-teal-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-tags text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-teal-600 leading-snug">Tag / Label</span>
                    </a>
                </div>
                @endif

                <!-- 4. CATEGORY: ASET TETAP -->
                @if(!in_array($currentRole, ['staff', 'cashier']))
                <div x-show="activeRail === 'asset'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    <!-- 4.1 Daftar Aset & Susut -->
                    <a href="{{ route('assets.index') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'daftar aset tetap susut depresiasi aktiva'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-teal-200/80 bg-teal-50/20 hover:bg-white hover:border-teal-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Daftar Aset" data-tab-icon="fa-solid fa-boxes-stacked">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 border border-teal-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-boxes-stacked text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-teal-600 leading-snug">Daftar Aset & Susut</span>
                    </a>

                    <!-- 4.2 Tambah Aset Baru -->
                    <a href="{{ route('assets.create') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'tambah aset baru perolehan pembelian'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/20 hover:bg-white hover:border-emerald-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Tambah Aset" data-tab-icon="fa-solid fa-circle-plus">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-circle-plus text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-600 leading-snug">+ Tambah Aset</span>
                    </a>

                    <!-- 4.3 Tipe Aset Tetap -->
                    <a href="{{ route('master.asset_types') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'tipe aset kategori golongan tarif susut'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-indigo-200/80 bg-indigo-50/20 hover:bg-white hover:border-indigo-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Master Tipe Aset" data-tab-icon="fa-solid fa-tags">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-tags text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-indigo-600 leading-snug">Tipe Aset Tetap</span>
                    </a>
                </div>
                @endif

                <!-- 5. CATEGORY: SISTEM & PENGATURAN -->
                @if($currentRole === 'admin')
                <div x-show="activeRail === 'settings'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    <!-- 5.1 Pengaturan Utama -->
                    <a href="{{ route('settings.main') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'pengaturan utama config sistem profile perusahaan'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-slate-200/80 bg-slate-50/20 hover:bg-white hover:border-slate-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Pengaturan Utama" data-tab-icon="fa-solid fa-gear">
                        <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-700 border border-slate-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-gear text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-slate-900 leading-snug">Pengaturan Utama</span>
                    </a>

                    <!-- 5.2 Akun Perkiraan Default -->
                    <a href="{{ route('settings.account_mappings') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'akun perkiraan default mapping pemetaan laba ditahan'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-indigo-200/80 bg-indigo-50/20 hover:bg-white hover:border-indigo-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Akun Perkiraan" data-tab-icon="fa-solid fa-link">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-link text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-indigo-600 leading-snug">Akun Perkiraan</span>
                    </a>

                    <!-- 5.3 Karyawan & Akses -->
                    <a href="{{ route('settings.employees') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'karyawan user staff hak akses auditor peran'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-blue-200/80 bg-blue-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Karyawan & Akses" data-tab-icon="fa-solid fa-users-gear">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-users-gear text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Karyawan & Akses</span>
                    </a>

                    <!-- 5.4 Profil & Keamanan -->
                    <a href="{{ route('settings.profile') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'profil password ganti sandi keamanan akun'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-amber-200/80 bg-amber-50/20 hover:bg-white hover:border-amber-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Profil & Keamanan" data-tab-icon="fa-solid fa-user-shield">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-user-shield text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-600 leading-snug">Profil Pengguna</span>
                    </a>

                    <!-- 5.5 Kelola Usaha / Perusahaan -->
                    <a href="{{ route('company.switch') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'perusahaan cabang switch tenant usaha'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/20 hover:bg-white hover:border-emerald-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Kelola Usaha" data-tab-icon="fa-solid fa-building">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-building text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-600 leading-snug">Kelola Usaha</span>
                    </a>

                    <!-- 5.6 Status Langganan -->
                    <a href="{{ route('subscription.index') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'langganan billing invoice perpanjang pro'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-amber-200/80 bg-amber-50/20 hover:bg-white hover:border-amber-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Langganan & Billing" data-tab-icon="fa-solid fa-crown">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-crown text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-600 leading-snug">Langganan & Billing</span>
                    </a>

                    <!-- 5.7 Panduan Sistem -->
                    <a href="{{ route('panduan') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'panduan sistem manual book modul bantuan'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-teal-200/80 bg-teal-50/20 hover:bg-white hover:border-teal-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Panduan Sistem" data-tab-icon="fa-solid fa-book-open">
                        <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 border border-teal-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-book-open text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-teal-600 leading-snug">Panduan Sistem</span>
                    </a>

                    <!-- 5.8 REST API Docs -->
                    <a href="{{ route('docs.api') }}"
                        target="_blank"
                        x-show="!menuFilter || 'api docs developer rest json integration'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-cyan-200/80 bg-cyan-50/20 hover:bg-white hover:border-cyan-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        title="Buka Dokumentasi REST API">
                        <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 border border-cyan-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-code text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-cyan-600 leading-snug">REST API Docs</span>
                    </a>
                </div>
                @endif

                <!-- 6. CATEGORY: SUPER ADMIN SAAS -->
                @if($currentUser && ($currentUser->is_superadmin || $currentUser->email === 'superadmin@dapurgemoy.com' || request()->is('superadmin*')))
                <div x-show="activeRail === 'saas'" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3.5">
                    <!-- 6.1 SaaS Overview -->
                    <a href="{{ route('superadmin.dashboard') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'saas overview dashboard metrics mrr arr'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-purple-200/80 bg-purple-50/20 hover:bg-white hover:border-purple-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="SaaS Overview" data-tab-icon="fa-solid fa-chart-line">
                        <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 border border-purple-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-chart-line text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-purple-600 leading-snug">SaaS Overview</span>
                    </a>

                    <!-- 6.2 Semua Tenant -->
                    <a href="{{ route('superadmin.tenants') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'semua tenant perusahan klien multi-tenant'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-indigo-200/80 bg-indigo-50/20 hover:bg-white hover:border-indigo-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Semua Tenant" data-tab-icon="fa-solid fa-building-user">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 border border-indigo-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-building-user text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-indigo-600 leading-snug">Semua Tenant</span>
                    </a>

                    <!-- 6.3 Semua Tagihan -->
                    <a href="{{ route('superadmin.invoices') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'semua tagihan invoice pembayaran billing'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-blue-200/80 bg-blue-50/20 hover:bg-white hover:border-blue-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Semua Tagihan" data-tab-icon="fa-solid fa-receipt">
                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 border border-blue-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-receipt text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-blue-600 leading-snug">Semua Tagihan</span>
                    </a>

                    <!-- 6.4 Payment Gateway -->
                    <a href="{{ route('superadmin.payment_settings') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'payment gateway midtrans xendit tripay duitku'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-emerald-200/80 bg-emerald-50/20 hover:bg-white hover:border-emerald-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Payment Gateway" data-tab-icon="fa-solid fa-credit-card">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-credit-card text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-emerald-600 leading-snug">Payment Gateway</span>
                    </a>

                    <!-- 6.5 Kelola Paket SaaS -->
                    <a href="{{ route('superadmin.plans') }}"
                        @click="closePopover()"
                        x-show="!menuFilter || 'kelola paket saas langganan pricing tier'.toLowerCase().includes(menuFilter.toLowerCase())"
                        class="open-in-tab group relative flex flex-col items-center justify-center p-3.5 sm:p-4 rounded-2xl border border-amber-200/80 bg-amber-50/20 hover:bg-white hover:border-amber-400 hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200 text-center cursor-pointer"
                        data-tab-title="Kelola Paket SaaS" data-tab-icon="fa-solid fa-tags">
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 border border-amber-200/60 flex items-center justify-center mb-2.5 shadow-2xs group-hover:scale-110 transition-transform">
                            <i class="fa-solid fa-tags text-lg"></i>
                        </div>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-amber-600 leading-snug">Kelola Paket SaaS</span>
                    </a>
                </div>
                @endif

            </div>

            <!-- POPOVER FOOTER -->
            <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-[11px] text-slate-400 select-none">
                <div class="flex items-center space-x-1.5 text-slate-500 font-medium">
                    <i class="fa-solid fa-cube text-slate-400 text-xs"></i>
                    <span>Klik kartu untuk membuka tab kerja</span>
                </div>
                <div class="flex items-center space-x-1 text-slate-500">
                    <span>Tekan</span>
                    <kbd class="px-1.5 py-0.5 bg-slate-100 border border-slate-200 rounded font-mono text-[10px] text-slate-700 font-bold shadow-2xs">ESC</kbd>
                    <span>untuk tutup</span>
                </div>
            </div>
        </div>

        <!-- MASTER ACCURATE MDI WORKSPACE (Hanya aktif & tampil di top-level window) -->
        <div id="master-tab-workspace"
            class="flex-1 min-w-0 flex flex-col h-[calc(100vh-4rem)] overflow-hidden bg-slate-200/80">

            <!-- ACCURATE TAB BAR STRIP -->
            <div id="workspace-tab-bar"
                class="bg-slate-200 border-b border-slate-300 px-2 pt-1.5 flex items-center justify-between shrink-0 select-none shadow-xs z-10">

                <!-- Left Scroll Arrow -->
                <button type="button" onclick="TabManager.scrollTabs(-180)"
                    class="w-6 h-7 text-slate-500 hover:text-slate-900 hover:bg-slate-300/80 rounded flex items-center justify-center transition shrink-0 mr-1 cursor-pointer"
                    title="Geser Tab ke Kiri">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>

                <!-- TAB HEADERS CONTAINER -->
                <div class="flex items-end space-x-1.5 overflow-x-auto no-scrollbar flex-1 py-0.5"
                    id="tab-headers-container">
                    <!-- Dynamic Tabs bergaya Accurate Accounting dirender di sini oleh TabManager -->
                </div>

                <!-- QUICK ADD TAB BUTTON (+) -->
                <div class="relative ml-1 shrink-0" x-data="{ quickMenuOpen: false }">
                    <button type="button" @click="quickMenuOpen = !quickMenuOpen"
                        class="w-7 h-7 rounded-lg bg-white/70 hover:bg-white text-blue-600 hover:text-blue-800 border border-slate-300 flex items-center justify-center text-xs shadow-2xs transition cursor-pointer"
                        title="Buka Menu Cepat ke Tab Baru (+)">
                        <i class="fa-solid fa-plus text-[11px]"></i>
                    </button>

                    <!-- Quick Menu Launcher Dropdown -->
                    <div x-show="quickMenuOpen" x-cloak @click.away="quickMenuOpen = false"
                        class="absolute left-0 top-full mt-1.5 w-64 bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-200 p-2 z-50 text-xs animate-in fade-in zoom-in duration-150">
                        <div
                            class="px-2.5 py-1.5 font-bold text-slate-400 uppercase tracking-wider text-[10px] border-b border-slate-100 flex items-center justify-between">
                            <span>Buka Tab Baru</span>
                            <i class="fa-solid fa-bolt text-amber-500"></i>
                        </div>
                        <div class="py-1 max-h-72 overflow-y-auto sidebar-scroll space-y-0.5">
                            <button type="button"
                                @click="TabManager.openTab('{{ route('transactions.create') }}', 'Catat Transaksi', 'fa-solid fa-circle-plus'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-circle-plus text-emerald-500 w-4"></i>
                                <span>Catat Transaksi Baru</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('reports.profit_loss') }}', 'Laba Rugi (P&L)', 'fa-solid fa-chart-line'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-chart-line text-blue-600 w-4"></i>
                                <span>Laporan Laba Rugi</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('reports.balance_sheet') }}', 'Neraca Keuangan', 'fa-solid fa-scale-balanced'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-scale-balanced text-indigo-600 w-4"></i>
                                <span>Neraca (Balance Sheet)</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('reports.general_ledger') }}', 'Buku Besar', 'fa-solid fa-book-journal-whills'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-book-journal-whills text-sky-600 w-4"></i>
                                <span>Buku Besar (General Ledger)</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('reports.journal') }}', 'Jurnal Umum', 'fa-solid fa-receipt'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-receipt text-amber-600 w-4"></i>
                                <span>Jurnal Umum</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('master.accounts') }}', 'Master Akun (COA)', 'fa-solid fa-database'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-database text-purple-600 w-4"></i>
                                <span>Master Akun (COA)</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('assets.index') }}', 'Aset Tetap', 'fa-solid fa-boxes-stacked'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-boxes-stacked text-teal-600 w-4"></i>
                                <span>Aset & Depresiasi</span>
                            </button>
                            <button type="button"
                                @click="TabManager.openTab('{{ route('closing.index') }}', 'Tutup Buku', 'fa-solid fa-calculator'); quickMenuOpen = false;"
                                class="w-full text-left px-2.5 py-1.5 rounded-xl hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition">
                                <i class="fa-solid fa-calculator text-rose-600 w-4"></i>
                                <span>Tutup Buku Akhir Bulan</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Scroll Arrow -->
                <button type="button" onclick="TabManager.scrollTabs(180)"
                    class="w-6 h-7 text-slate-500 hover:text-slate-900 hover:bg-slate-300/80 rounded flex items-center justify-center transition shrink-0 ml-1 mr-2 cursor-pointer"
                    title="Geser Tab ke Kanan">
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>

                <!-- RIGHT ACTION BUTTONS (Accurate Tools) -->
                <div class="flex items-center space-x-1 shrink-0 pb-0.5 border-l border-slate-300 pl-2">
                    <!-- Refresh Current Tab -->
                    <button type="button" onclick="TabManager.refreshActiveTab()"
                        class="w-7 h-7 rounded-lg bg-white/80 hover:bg-white text-slate-600 hover:text-blue-600 border border-slate-300 flex items-center justify-center text-xs shadow-2xs transition cursor-pointer"
                        title="Muat Ulang (Refresh) Tab Aktif">
                        <i class="fa-solid fa-rotate-right text-[11px]"></i>
                    </button>

                    <!-- Close Other Tabs -->
                    <button type="button" onclick="TabManager.closeOtherTabs()"
                        class="w-7 h-7 rounded-lg bg-white/80 hover:bg-white text-slate-600 hover:text-amber-600 border border-slate-300 flex items-center justify-center text-xs shadow-2xs transition cursor-pointer"
                        title="Tutup Tab Lainnya">
                        <i class="fa-solid fa-xmark text-[11px]"></i>
                    </button>

                    <!-- Close All Tabs -->
                    <button type="button" onclick="TabManager.closeAllTabs()"
                        class="w-7 h-7 rounded-lg bg-white/80 hover:bg-white text-slate-600 hover:text-rose-600 border border-slate-300 flex items-center justify-center text-xs shadow-2xs transition cursor-pointer"
                        title="Tutup Semua Tab (Kembali ke Dashboard)">
                        <i class="fa-solid fa-rectangle-xmark text-[11px]"></i>
                    </button>

                    <!-- Maximize Workspace (Toggle Sidebar Collapse) -->
                    <button type="button" onclick="TabManager.toggleMaximize()" id="btn-maximize-tab"
                        class="w-7 h-7 rounded-lg bg-white/80 hover:bg-white text-slate-600 hover:text-indigo-600 border border-slate-300 flex items-center justify-center text-xs shadow-2xs transition cursor-pointer"
                        title="Perluas Layar Kerja (Maximize)">
                        <i class="fa-solid fa-expand text-[11px]"></i>
                    </button>
                </div>
            </div>

            <!-- TAB IFRAME VIEWPORTS CONTAINER -->
            <div id="tab-viewports-container" class="flex-1 w-full h-full relative overflow-hidden bg-slate-50">
                <!-- Iframes untuk setiap tab dimuat di sini secara terisolasi tanpa reload shell -->
            </div>
        </div>

        <!-- CONTEXT MENU UNTUK TAB (Klik Kanan Tab) -->
        <div id="tab-context-menu"
            class="hidden fixed bg-white/95 backdrop-blur-md border border-slate-200 rounded-2xl shadow-2xl py-1.5 z-50 text-xs w-48 animate-in fade-in zoom-in duration-100">
            <button type="button" id="ctx-refresh"
                class="w-full text-left px-3 py-1.5 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition cursor-pointer">
                <i class="fa-solid fa-rotate-right text-blue-600 w-4 text-[11px]"></i>
                <span>Muat Ulang Tab</span>
            </button>
            <button type="button" id="ctx-close"
                class="w-full text-left px-3 py-1.5 hover:bg-rose-50 text-slate-700 hover:text-rose-700 font-semibold flex items-center space-x-2 transition cursor-pointer">
                <i class="fa-solid fa-xmark text-rose-600 w-4 text-[11px]"></i>
                <span>Tutup Tab Ini</span>
            </button>
            <button type="button" id="ctx-close-others"
                class="w-full text-left px-3 py-1.5 hover:bg-amber-50 text-slate-700 hover:text-amber-700 font-semibold flex items-center space-x-2 transition cursor-pointer">
                <i class="fa-solid fa-ban text-amber-600 w-4 text-[11px]"></i>
                <span>Tutup Tab Lainnya</span>
            </button>
            <button type="button" id="ctx-close-right"
                class="w-full text-left px-3 py-1.5 hover:bg-slate-100 text-slate-700 font-semibold flex items-center space-x-2 transition cursor-pointer">
                <i class="fa-solid fa-arrow-right-from-bracket text-slate-500 w-4 text-[11px]"></i>
                <span>Tutup Tab di Kanan</span>
            </button>
            <div class="my-1 border-t border-slate-100"></div>
            <button type="button" id="ctx-open-new-window"
                class="w-full text-left px-3 py-1.5 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-semibold flex items-center space-x-2 transition cursor-pointer">
                <i class="fa-solid fa-arrow-up-right-from-square text-indigo-600 w-4 text-[11px]"></i>
                <span>Buka di Tab Browser</span>
            </button>
        </div>

        <!-- CHILD VIEWPORT CONTENT (Hanya tampil saat halaman dirender di dalam iframe tab) -->
        <main id="in-tab-content-area" class="flex-1 min-w-0 p-4 lg:p-6 overflow-y-auto hidden">
            @if(session('success'))
                <div
                    class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-center space-x-3 shadow-xs animate-in fade-in duration-200">
                    <div
                        class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-circle-check text-base"></i>
                    </div>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div
                    class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 text-sm flex items-center space-x-3 shadow-xs animate-in fade-in duration-200">
                    <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-circle-exclamation text-base"></i>
                    </div>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            @endif

            @if(session('warning'))
                <div
                    class="mb-5 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm flex items-center space-x-3 shadow-xs animate-in fade-in duration-200">
                    <div class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-triangle-exclamation text-base"></i>
                    </div>
                    <span class="font-semibold">{{ session('warning') }}</span>
                </div>
            @endif

            <!-- 1. GRACE PERIOD BANNER (KELONGGARAN 7 HARI) -->
            @if(isset($company) && $company->isInGracePeriod())
                <div
                    class="mb-6 p-4.5 rounded-2xl bg-gradient-to-r from-amber-500/10 via-orange-500/10 to-amber-500/5 border border-amber-300 text-amber-950 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm animate-in fade-in duration-200">
                    <div class="flex items-start sm:items-center space-x-3.5">
                        <div
                            class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-amber-500/20">
                            <i class="fa-solid fa-clock-rotate-left text-base"></i>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-extrabold text-sm text-slate-900">Masa Trial / Langganan Berakhir</h4>
                                <span
                                    class="bg-amber-100 text-amber-900 text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full border border-amber-300">Masa
                                    Kelonggaran: Sisa {{ $company->grace_days_remaining }} Hari</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">
                                Anda sedang dalam masa toleransi kelonggaran 7 hari (transaksi masih aktif). Segera lakukan
                                perpanjangan sebelum sistem otomatis dikunci ke mode <strong>Read-Only</strong>.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('subscription.index') }}"
                        class="shrink-0 px-4 py-2.5 bg-gradient-to-r from-amber-600 to-orange-600 hover:from-amber-700 hover:to-orange-700 text-white text-xs font-bold rounded-xl shadow-md shadow-amber-600/20 hover:shadow-lg transition-all duration-200 flex items-center justify-center space-x-1.5 cursor-pointer">
                        <i class="fa-solid fa-credit-card text-xs"></i>
                        <span>Perpanjang Sekarang</span>
                    </a>
                </div>
            @endif

            <!-- 2. READ-ONLY / EXPIRED LOCKOUT BANNER (LEWAT 7 HARI KELONGGARAN) -->
            @if(isset($company) && $company->isReadOnly())
                <div
                    class="mb-6 p-4.5 rounded-2xl bg-gradient-to-r from-rose-600 via-rose-700 to-red-700 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-lg shadow-rose-600/20 animate-in fade-in duration-200">
                    <div class="flex items-start sm:items-center space-x-3.5">
                        <div
                            class="w-10 h-10 rounded-2xl bg-white/20 backdrop-blur-md text-white flex items-center justify-center shrink-0 border border-white/20 shadow-inner">
                            <i class="fa-solid fa-lock text-base text-rose-100"></i>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-extrabold text-sm text-white">Akun Terkunci (Mode Read-Only Aktif)</h4>
                                <span
                                    class="bg-white/20 text-white text-[10px] font-black uppercase px-2.5 py-0.5 rounded-full border border-white/30 backdrop-blur-xs">Transaksi
                                    Baru Dikunci</span>
                            </div>
                            <p class="text-xs text-rose-100 mt-0.5 leading-relaxed">
                                Masa toleransi 7 hari telah berakhir. Anda tetap dapat membuka & mengekspor laporan
                                keuangan, namun pencatatan transaksi baru dikunci hingga paket langganan diperpanjang.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('subscription.index') }}"
                        class="shrink-0 px-4 py-2.5 bg-white text-rose-700 hover:bg-rose-50 text-xs font-bold rounded-xl shadow-md transition-all duration-200 flex items-center justify-center space-x-1.5 cursor-pointer">
                        <i class="fa-solid fa-arrows-rotate text-xs"></i>
                        <span>Buka Kunci / Bayar Paket</span>
                    </a>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @yield('scripts')

    <!-- ACCURATE MULTI-TAB WORKSPACE CONTROLLER (TabManager) -->
    <script>
        (function () {
            // HELPER: Resolver URL yang menjamin origin selalu sama dengan browser aktif
            function resolveAppUrl(rawUrl) {
                try {
                    if (!rawUrl) return window.location.href;
                    const currentLoc = window.location;

                    // Buat objek URL dengan basis window.location
                    const parsed = new URL(rawUrl, currentLoc.href);

                    // Deteksi sub-path bila aplikasi berjalan di subfolder (seperti /akutansi/public)
                    let basePrefix = '';
                    const pathParts = currentLoc.pathname.split('/');
                    // Cari apakah ada subfolder project
                    const subfolderIndex = currentLoc.pathname.indexOf('/public');
                    if (subfolderIndex !== -1) {
                        basePrefix = currentLoc.pathname.substring(0, subfolderIndex + 7);
                    }

                    let targetPath = parsed.pathname;
                    if (basePrefix && !targetPath.startsWith(basePrefix)) {
                        // Hilangkan slash depan ganda
                        targetPath = basePrefix + (targetPath.startsWith('/') ? targetPath : '/' + targetPath);
                    }

                    // Kembalikan URL utuh dengan protocol, host & port yang persis sama dengan browser window
                    return currentLoc.origin + targetPath + parsed.search + parsed.hash;
                } catch (e) {
                    return rawUrl;
                }
            }

            // ==========================================
            // 1. JIKA DI DALAM IFRAME TAB (CHILD WINDOW)
            // ==========================================
            if (window.self !== window.top) {
                window.openParentTab = function (url, title, icon) {
                    const targetUrl = resolveAppUrl(url);

                    // 1. Coba postMessage ke window.top / parent (aman dari cross-origin / frame context)
                    try {
                        if (window.top && window.top !== window) {
                            window.top.postMessage({
                                type: 'AKUTANSI_OPEN_TAB',
                                url: targetUrl,
                                title: title,
                                icon: icon
                            }, '*');
                            return;
                        }
                    } catch (e) { }

                    try {
                        if (window.parent && window.parent !== window) {
                            window.parent.postMessage({
                                type: 'AKUTANSI_OPEN_TAB',
                                url: targetUrl,
                                title: title,
                                icon: icon
                            }, '*');
                            return;
                        }
                    } catch (e) { }

                    // 2. Fallback direct call jika postMessage gagal
                    try {
                        if (window.parent && window.parent.TabManager && typeof window.parent.TabManager.openTab === 'function') {
                            window.parent.TabManager.openTab(targetUrl, title, icon);
                            return;
                        }
                    } catch (e) { }

                    // 3. Fallback navigasi lokal jika tidak di dalam MDI
                    window.location.href = targetUrl;
                };

                // Tangkap klik di dalam iframe: otomatis teruskan ke parent tab manager bila link internal
                document.addEventListener('click', function (e) {
                    const link = e.target.closest('a');
                    if (!link) return;

                    const href = link.getAttribute('href');
                    const isExplicitTab = link.classList.contains('open-in-tab') || link.getAttribute('data-open-tab') === 'true';

                    if (!href || href.startsWith('#') || href.startsWith('javascript:') || (!isExplicitTab && link.target === '_blank') || link.hasAttribute('download')) {
                        return;
                    }

                    // Link otentikasi eksternal (Google OAuth) atau target=_top WAJIB membuka window utama (bukan di dalam iframe)
                    if (href.includes('/auth/google') || href.includes('/auth/') || link.target === '_top') {
                        e.preventDefault();
                        e.stopPropagation();
                        window.top.location.href = link.href || href;
                        return;
                    }

                    // Abaikan tombol logout, export download file, atau REST API
                    if (href.includes('/logout') || href.includes('/api/') || href.includes('.pdf') || href.includes('.xlsx')) {
                        return;
                    }

                    const isNavigational = href.includes('/transactions') || href.includes('/reports') || href.includes('/master') || href.includes('/assets') || href.includes('/closing') || href.includes('/company') || href.includes('/settings') || href.includes('/subscription') || href.includes('/panduan');

                    // Jika link memiliki open-in-tab, atau link utama navigasi
                    const resolvedTarget = resolveAppUrl(href);
                    const currentResolved = resolveAppUrl(window.location.href);

                    if (isExplicitTab || (isNavigational && resolvedTarget.split('?')[0] !== currentResolved.split('?')[0])) {
                        e.preventDefault();
                        e.stopPropagation();

                        let title = link.getAttribute('data-tab-title') || link.innerText.trim();
                        let icon = link.getAttribute('data-tab-icon') || 'fa-solid fa-file-lines';
                        const iconEl = link.querySelector('i');
                        if (iconEl && !link.getAttribute('data-tab-icon')) {
                            icon = iconEl.className;
                        }

                        window.openParentTab(resolvedTarget, title, icon);
                    }
                }, true);
                return; // Selesai untuk konteks iframe anak
            }

            // ==========================================
            // 2. TOP-LEVEL WINDOW: TAB MANAGER ACCURATE
            // ==========================================
            const TabManager = {
                tabs: [],
                activeTabId: null,
                tabCounter: 0,
                contextTabId: null,

                init: function (initialUrl, initialTitle, initialIcon) {
                    // Setup Message Listener dari Iframe (AKUTANSI_OPEN_TAB)
                    window.addEventListener('message', (e) => {
                        if (e.data && e.data.type === 'AKUTANSI_OPEN_TAB') {
                            const { url, title, icon } = e.data;
                            this.openTab(url, title, icon);
                        }
                    });

                    // Setup Context Menu Listener
                    this.setupContextMenu();

                    // Setup Horizontal Mouse Wheel on Tab Bar
                    this.setupMouseWheelScroll();

                    // Coba restore tabs dari sessionStorage
                    const restored = this.restoreState();
                    if (!restored) {
                        const resolvedInitial = resolveAppUrl(initialUrl);
                        this.openTab(resolvedInitial, initialTitle || 'Dashboard', initialIcon || 'fa-solid fa-chart-pie', true);
                    }

                    // Intersepsi otomatis semua link di sidebar parent (Klasik maupun Modern Rail / Popover)
                    document.addEventListener('click', function (e) {
                        const link = e.target.closest('#app-sidebar a, #app-rail-sidebar a, #sidebar-new-popover a, a.open-in-tab, a[data-open-tab="true"]');
                        if (!link) return;

                        const href = link.getAttribute('href');
                        if (!href || href === '#' || href.startsWith('javascript:') || link.target === '_blank' || link.hasAttribute('download')) {
                            return;
                        }

                        if (href.includes('/logout') || href.includes('/api/')) {
                            return;
                        }

                        e.preventDefault();

                        // Bersihkan teks judul dari badge
                        let title = link.getAttribute('data-tab-title');
                        if (!title) {
                            const clone = link.cloneNode(true);
                            const badges = clone.querySelectorAll('.sub-badge, span[class*="rounded"]');
                            badges.forEach(b => b.remove());
                            title = clone.innerText.replace(/\s+/g, ' ').trim();
                        }

                        // Ambil icon FontAwesome
                        let icon = link.getAttribute('data-tab-icon');
                        if (!icon) {
                            const iconEl = link.querySelector('i');
                            if (iconEl) {
                                icon = iconEl.className;
                            }
                        }

                        const resolvedUrl = resolveAppUrl(href);
                        TabManager.openTab(resolvedUrl, title || 'Dokumen', icon || 'fa-solid fa-file-lines');
                    });
                },

                generateTabId: function (url) {
                    try {
                        const parsed = new URL(url, window.location.href);
                        let path = parsed.pathname.replace(/^\/+|\/+$/g, '').replace(/\//g, '-');
                        // Buang prefix subfolder umum
                        path = path.replace(/^akutansi-public-?/, '');
                        if (!path) return 'tab-dashboard';
                        return 'tab-' + path;
                    } catch (e) {
                        return 'tab-' + (++this.tabCounter);
                    }
                },

                openTab: function (url, title, icon, isInitial = false) {
                    const fullUrl = resolveAppUrl(url);
                    const tabId = this.generateTabId(fullUrl);

                    // Cek apakah tab sudah ada
                    const existingTab = this.tabs.find(t => t.id === tabId);
                    if (existingTab) {
                        // Jika URL berbeda (misal query param baru), reload iframe dengan URL baru
                        if (existingTab.url !== fullUrl) {
                            existingTab.url = fullUrl;
                            const iframe = document.getElementById('iframe-' + tabId);
                            if (iframe) iframe.src = fullUrl;
                        }
                        this.activateTab(tabId);
                        this.saveState();
                        return;
                    }

                    // Buat data tab baru
                    const newTab = {
                        id: tabId,
                        url: fullUrl,
                        title: title || 'Dokumen',
                        icon: icon || 'fa-solid fa-file-lines',
                        isHome: isInitial || tabId === 'tab-dashboard'
                    };
                    this.tabs.push(newTab);

                    // Render Header Tab
                    this.renderTabHeader(newTab);

                    // Render Viewport Iframe dengan Loading Overlay
                    this.renderTabIframe(newTab);

                    // Aktifkan tab
                    this.activateTab(tabId);

                    // Simpan state
                    this.saveState();
                },

                renderTabHeader: function (tab) {
                    const container = document.getElementById('tab-headers-container');
                    if (!container) return;

                    const tabEl = document.createElement('div');
                    tabEl.id = 'header-' + tab.id;
                    tabEl.className = 'accurate-tab-item flex items-center space-x-2 px-3 py-1.5 text-xs font-semibold rounded-t-lg border border-b-0 border-slate-300 cursor-pointer select-none group max-w-[210px] shrink-0 transition-all';
                    tabEl.title = tab.title;

                    // Klik kiri untuk aktifkan tab
                    tabEl.onclick = () => this.activateTab(tab.id);

                    // Klik tengah mouse (Auxclick) untuk tutup tab
                    tabEl.onauxclick = (e) => {
                        if (e.button === 1 && !tab.isHome) {
                            e.preventDefault();
                            this.closeTab(tab.id);
                        }
                    };

                    // Klik kanan untuk Context Menu
                    tabEl.oncontextmenu = (e) => {
                        e.preventDefault();
                        this.showContextMenu(e.clientX, e.clientY, tab.id);
                    };

                    // Tombol tutup [x]
                    const closeBtnHtml = tab.isHome
                        ? ''
                        : `<button type="button" class="w-4 h-4 rounded-full flex items-center justify-center text-slate-400 hover:text-rose-600 hover:bg-rose-100 transition text-[10px] ml-1 shrink-0 cursor-pointer" onclick="event.stopPropagation(); TabManager.closeTab('${tab.id}');" title="Tutup Tab (Klik Tengah juga bisa)">
                        <i class="fa-solid fa-xmark"></i>
                       </button>`;

                    tabEl.innerHTML = `
                    <i class="${tab.icon} text-xs shrink-0 text-blue-600"></i>
                    <span class="truncate text-[11px] leading-tight font-medium">${tab.title}</span>
                    ${closeBtnHtml}
                `;

                    container.appendChild(tabEl);
                    tabEl.scrollIntoView({ behavior: 'smooth', inline: 'nearest' });
                },

                renderTabIframe: function (tab) {
                    const container = document.getElementById('tab-viewports-container');
                    if (!container) return;

                    // Wrapper per tab
                    const wrapper = document.createElement('div');
                    wrapper.id = 'viewport-' + tab.id;
                    wrapper.className = 'w-full h-full absolute inset-0 bg-slate-50';
                    wrapper.style.display = 'none';

                    // Loading Spinner Overlay
                    const loader = document.createElement('div');
                    loader.id = 'loader-' + tab.id;
                    loader.className = 'absolute inset-0 bg-slate-50/90 backdrop-blur-xs flex flex-col items-center justify-center z-20 transition-opacity duration-300';
                    loader.innerHTML = `
                    <div class="flex flex-col items-center space-y-3">
                        <div class="w-9 h-9 border-3 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
                        <span class="text-xs font-bold text-slate-600 tracking-wide animate-pulse">Memuat data...</span>
                    </div>
                `;

                    // Iframe
                    const iframe = document.createElement('iframe');
                    iframe.id = 'iframe-' + tab.id;
                    iframe.src = tab.url;
                    iframe.className = 'w-full h-full border-0 absolute inset-0 bg-slate-50';

                    // Event onload: sembunyikan spinner
                    iframe.onload = () => {
                        loader.classList.add('opacity-0', 'pointer-events-none');
                        setTimeout(() => {
                            if (loader.parentNode) loader.style.display = 'none';
                        }, 300);
                    };

                    // Fallback error handler
                    iframe.onerror = () => {
                        loader.innerHTML = `
                        <div class="p-6 bg-white rounded-2xl border border-rose-200 shadow-xl max-w-sm text-center">
                            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-3 text-lg">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </div>
                            <h4 class="font-bold text-slate-800 text-sm mb-1">Gagal Menghubungkan</h4>
                            <p class="text-xs text-slate-500 mb-4">Halaman tidak dapat dimuat. Pastikan server web aktif.</p>
                            <button onclick="TabManager.refreshTab('${tab.id}')" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition shadow-md shadow-blue-500/20 cursor-pointer">
                                <i class="fa-solid fa-rotate-right mr-1.5"></i> Coba Muat Ulang
                            </button>
                        </div>
                    `;
                    };

                    wrapper.appendChild(iframe);
                    wrapper.appendChild(loader);
                    container.appendChild(wrapper);
                },

                activateTab: function (tabId) {
                    const tab = this.tabs.find(t => t.id === tabId);
                    if (!tab) return;

                    this.activeTabId = tabId;

                    // Update visual header & viewport
                    this.tabs.forEach(t => {
                        const header = document.getElementById('header-' + t.id);
                        const viewport = document.getElementById('viewport-' + t.id);
                        if (t.id === tabId) {
                            if (header) {
                                header.classList.add('active');
                                header.scrollIntoView({ behavior: 'smooth', inline: 'nearest' });
                            }
                            if (viewport) {
                                viewport.style.display = 'block';
                            }
                        } else {
                            if (header) header.classList.remove('active');
                            if (viewport) viewport.style.display = 'none';
                        }
                    });

                    // Update title dokumen browser
                    document.title = tab.title + ' — {{ $company->name ?? "Sistem Akuntansi Enterprise" }}';

                    // Sinkronisasi highlight sidebar
                    this.syncSidebarActive(tab.url);

                    this.saveState();
                },

                closeTab: function (tabId) {
                    const tabIndex = this.tabs.findIndex(t => t.id === tabId);
                    if (tabIndex === -1) return;

                    const tab = this.tabs[tabIndex];
                    if (tab.isHome && this.tabs.length === 1) {
                        return; // Jangan tutup tab utama jika tersisa satu-satunya
                    }

                    // Hapus DOM
                    const header = document.getElementById('header-' + tabId);
                    if (header) header.remove();

                    const viewport = document.getElementById('viewport-' + tabId);
                    if (viewport) viewport.remove();

                    // Hapus dari state
                    this.tabs.splice(tabIndex, 1);

                    // Ganti tab aktif bila ditutup
                    if (this.activeTabId === tabId) {
                        if (this.tabs.length > 0) {
                            const nextIndex = Math.min(tabIndex, this.tabs.length - 1);
                            this.activateTab(this.tabs[nextIndex].id);
                        } else {
                            this.openTab('{{ route('dashboard') }}', 'Dashboard', 'fa-solid fa-chart-pie', true);
                        }
                    }

                    this.saveState();
                },

                refreshTab: function (tabId) {
                    const id = tabId || this.activeTabId;
                    if (!id) return;

                    const loader = document.getElementById('loader-' + id);
                    if (loader) {
                        loader.style.display = 'flex';
                        loader.classList.remove('opacity-0', 'pointer-events-none');
                    }

                    const iframe = document.getElementById('iframe-' + id);
                    if (iframe && iframe.contentWindow) {
                        iframe.contentWindow.location.reload();
                    }
                },

                refreshActiveTab: function () {
                    this.refreshTab(this.activeTabId);
                },

                closeOtherTabs: function (keepTabId) {
                    const targetId = keepTabId || this.activeTabId;
                    if (!targetId) return;
                    const toClose = this.tabs.filter(t => t.id !== targetId && !t.isHome);
                    toClose.forEach(t => this.closeTab(t.id));
                },

                closeTabsToRight: function (tabId) {
                    const index = this.tabs.findIndex(t => t.id === tabId);
                    if (index === -1) return;
                    const toClose = this.tabs.slice(index + 1).filter(t => !t.isHome);
                    toClose.forEach(t => this.closeTab(t.id));
                },

                closeAllTabs: function () {
                    const toClose = this.tabs.filter(t => !t.isHome);
                    toClose.forEach(t => this.closeTab(t.id));
                    const homeTab = this.tabs.find(t => t.isHome);
                    if (homeTab) {
                        this.activateTab(homeTab.id);
                    } else {
                        this.openTab('{{ route('dashboard') }}', 'Dashboard', 'fa-solid fa-chart-pie', true);
                    }
                },

                scrollTabs: function (offset) {
                    const container = document.getElementById('tab-headers-container');
                    if (container) {
                        container.scrollBy({ left: offset, behavior: 'smooth' });
                    }
                },

                setupMouseWheelScroll: function () {
                    const container = document.getElementById('tab-headers-container');
                    if (container) {
                        container.addEventListener('wheel', (e) => {
                            if (e.deltaY !== 0) {
                                e.preventDefault();
                                container.scrollLeft += e.deltaY;
                            }
                        }, { passive: false });
                    }
                },

                toggleMaximize: function () {
                    const sidebar = document.getElementById('app-sidebar');
                    const btn = document.getElementById('btn-maximize-tab');
                    if (!sidebar) return;

                    if (sidebar.classList.contains('lg:hidden')) {
                        sidebar.classList.remove('lg:hidden');
                        if (btn) btn.innerHTML = '<i class="fa-solid fa-expand text-[11px]"></i>';
                        if (btn) btn.title = 'Perluas Layar Kerja (Maximize)';
                    } else {
                        sidebar.classList.add('lg:hidden');
                        if (btn) btn.innerHTML = '<i class="fa-solid fa-compress text-[11px]"></i>';
                        if (btn) btn.title = 'Kembalikan Sidebar (Restore)';
                    }
                },

                setupContextMenu: function () {
                    const menu = document.getElementById('tab-context-menu');
                    if (!menu) return;

                    document.addEventListener('click', () => {
                        menu.classList.add('hidden');
                    });

                    document.getElementById('ctx-refresh').onclick = () => {
                        if (this.contextTabId) this.refreshTab(this.contextTabId);
                    };
                    document.getElementById('ctx-close').onclick = () => {
                        if (this.contextTabId) this.closeTab(this.contextTabId);
                    };
                    document.getElementById('ctx-close-others').onclick = () => {
                        if (this.contextTabId) this.closeOtherTabs(this.contextTabId);
                    };
                    document.getElementById('ctx-close-right').onclick = () => {
                        if (this.contextTabId) this.closeTabsToRight(this.contextTabId);
                    };
                    document.getElementById('ctx-open-new-window').onclick = () => {
                        if (this.contextTabId) {
                            const tab = this.tabs.find(t => t.id === this.contextTabId);
                            if (tab) window.open(tab.url, '_blank');
                        }
                    };
                },

                showContextMenu: function (x, y, tabId) {
                    const menu = document.getElementById('tab-context-menu');
                    if (!menu) return;
                    this.contextTabId = tabId;

                    const tab = this.tabs.find(t => t.id === tabId);
                    const closeBtn = document.getElementById('ctx-close');
                    if (closeBtn) {
                        closeBtn.style.display = (tab && tab.isHome) ? 'none' : 'flex';
                    }

                    menu.style.left = Math.min(x, window.innerWidth - 200) + 'px';
                    menu.style.top = y + 'px';
                    menu.classList.remove('hidden');
                },

                syncSidebarActive: function (url) {
                    try {
                        const targetPath = new URL(url, window.location.origin).pathname;
                        const sidebarLinks = document.querySelectorAll('#app-sidebar a');
                        sidebarLinks.forEach(link => {
                            const linkHref = link.getAttribute('href');
                            if (linkHref) {
                                const linkPath = new URL(linkHref, window.location.origin).pathname;
                                if (linkPath === targetPath) {
                                    if (link.classList.contains('nav-sub-link')) {
                                        link.classList.add('nav-sub-link-active');
                                    } else if (link.classList.contains('nav-item-parent')) {
                                        link.classList.add('nav-item-parent-active');
                                    }
                                } else {
                                    if (link.classList.contains('nav-sub-link')) {
                                        link.classList.remove('nav-sub-link-active');
                                    } else if (link.classList.contains('nav-item-parent')) {
                                        link.classList.remove('nav-item-parent-active');
                                    }
                                }
                            }
                        });
                    } catch (e) {
                        // Ignore
                    }
                },

                saveState: function () {
                    try {
                        const data = {
                            tabs: this.tabs.map(t => ({ id: t.id, url: t.url, title: t.title, icon: t.icon, isHome: t.isHome })),
                            activeTabId: this.activeTabId
                        };
                        sessionStorage.setItem('akutansi_mdi_tabs', JSON.stringify(data));
                    } catch (e) { }
                },

                restoreState: function () {
                    try {
                        const raw = sessionStorage.getItem('akutansi_mdi_tabs');
                        if (!raw) return false;
                        const data = JSON.parse(raw);
                        if (!data || !Array.isArray(data.tabs) || data.tabs.length === 0) return false;

                        data.tabs.forEach(t => {
                            this.openTab(t.url, t.title, t.icon, t.isHome);
                        });

                        if (data.activeTabId) {
                            this.activateTab(data.activeTabId);
                        }
                        return true;
                    } catch (e) {
                        return false;
                    }
                }
            };

            window.TabManager = TabManager;

            // Inisialisasi TabManager saat DOM siap
            document.addEventListener('DOMContentLoaded', function () {
                @php
                    $initialUrl = request()->fullUrl();
                    $initialTitle = 'Dashboard';
                    $initialIcon = 'fa-solid fa-chart-pie';
                    if (request()->routeIs('transactions.create')) {
                        $initialTitle = 'Catat Transaksi';
                        $initialIcon = 'fa-solid fa-circle-plus';
                    } elseif (request()->routeIs('transactions.history')) {
                        $initialTitle = 'Riwayat Transaksi';
                        $initialIcon = 'fa-solid fa-clock-rotate-left';
                    } elseif (request()->routeIs('master.accounts')) {
                        $initialTitle = 'Master Akun (COA)';
                        $initialIcon = 'fa-solid fa-database';
                    } elseif (request()->routeIs('master.departments*')) {
                        $initialTitle = 'Master Departemen';
                        $initialIcon = 'fa-solid fa-building-user';
                    } elseif (request()->routeIs('master.projects*')) {
                        $initialTitle = 'Master Proyek';
                        $initialIcon = 'fa-solid fa-diagram-project';
                    } elseif (request()->routeIs('master.asset_types*')) {
                        $initialTitle = 'Master Tipe Aset';
                        $initialIcon = 'fa-solid fa-tags';
                    } elseif (request()->is('master*')) {
                        $initialTitle = 'Master Data';
                        $initialIcon = 'fa-solid fa-layer-group';
                    } elseif (request()->is('reports*')) {
                        $initialTitle = 'Laporan Keuangan';
                        $initialIcon = 'fa-solid fa-file-invoice-dollar';
                    } elseif (request()->is('assets*')) {
                        $initialTitle = 'Aset Tetap';
                        $initialIcon = 'fa-solid fa-boxes-stacked';
                    } elseif (request()->is('closing*')) {
                        $initialTitle = 'Tutup Buku';
                        $initialIcon = 'fa-solid fa-calculator';
                    } elseif (request()->routeIs('company.switch')) {
                        $initialTitle = 'Kelola Usaha';
                        $initialIcon = 'fa-solid fa-building';
                    } elseif (request()->is('settings*')) {
                        $initialTitle = 'Pengaturan';
                        $initialIcon = 'fa-solid fa-gear';
                    } elseif (request()->is('subscription*')) {
                        $initialTitle = 'Langganan';
                        $initialIcon = 'fa-solid fa-credit-card';
                        // } elseif (request()->routeIs('panduan')) {
                        //     $initialTitle = 'Panduan';
                        //     $initialIcon = 'fa-solid fa-book-open';
                    }
                @endphp
            TabManager.init("{{ $initialUrl }}", "{{ $initialTitle }}", "{{ $initialIcon }}");
                    });
    })();
    </script>





</body></html>
