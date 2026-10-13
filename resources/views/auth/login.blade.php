<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk &mdash; Akuntansiku</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top right, #eff6ff 0%, #f8fafc 100%);
            letter-spacing: -0.01em;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="max-w-md w-full space-y-6">

        <!-- Header Brand -->
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center mb-1">
                <x-app-logo class="w-16 h-16 hover:scale-105 transition-transform duration-200" />
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Akuntansiku</h1>
            <p class="text-xs text-slate-500 font-medium">Sistem Pembukuan & Akuntansi Multi-User (RBAC)</p>
        </div>

        @if(session('success'))
            <div
                class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs font-semibold flex items-center space-x-2">
                <i class="fa-solid fa-circle-check text-blue-600 text-sm"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div
                class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Form Login Card -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xl shadow-slate-200/50 space-y-5">

            <!-- Google Login SSO Button -->
            <a href="{{ route('auth.google') }}" id="btn-google-login"
                class="w-full py-2.5 px-4 bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs font-bold rounded-xl shadow-sm flex items-center justify-center space-x-2 transition hover:shadow-md hover:border-slate-400">
                <svg class="w-4 h-4 flex-shrink-0" viewBox="0 0 24 24">
                    <path fill="#4285F4"
                        d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                    <path fill="#34A853"
                        d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                    <path fill="#FBBC05"
                        d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                    <path fill="#EA4335"
                        d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                </svg>
                <span>Masuk dengan Akun Google</span>
            </a>

            <!-- Divider -->
            <div class="relative flex py-1 items-center">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="flex-shrink mx-3 text-[10px] font-bold text-slate-400 uppercase tracking-wider">atau dengan
                    email</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Email Akun</label>

                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-regular fa-envelope text-xs"></i>
                        </span>
                        <input type="email" name="email" id="input-email"
                            value="{{ old('email', 'admin@dapurgemoy.com') }}" required
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold text-slate-700">Password</label>
                        <a href="{{ route('password.request') }}" id="link-forgot-password"
                            class="text-[11px] text-blue-600 hover:underline font-semibold">Lupa Password?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-solid fa-lock text-xs"></i>
                        </span>
                        <input type="password" name="password" id="input-password" value="password123" required
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center space-x-2 cursor-pointer">
                        <input type="checkbox" name="remember"
                            class="w-4 h-4 rounded text-blue-600 focus:ring-blue-500 border-slate-300">
                        <span class="text-slate-600 font-medium">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-blue-500/25 transition">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- 1-Click Quick Demo Login -->
            <div class="pt-4 border-t border-slate-100">
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider text-center mb-3">
                    🚀 1-Klik Masuk Sebagai (Test Role)
                </p>

                <div class="grid grid-cols-5 gap-1.5">
                    <!-- 1. Owner -->
                    <a href="{{ route('login.quick', 'admin') }}"
                        class="p-2 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-xl text-center group transition"
                        title="Owner (Administrator)">
                        <div class="text-xs mb-0.5">👑</div>
                        <div class="font-bold text-[10px] text-purple-900 truncate">Owner</div>
                    </a>

                    <!-- 2. Akuntan -->
                    <a href="{{ route('login.quick', 'accountant') }}"
                        class="p-2 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-xl text-center group transition"
                        title="Akuntan (Finance)">
                        <div class="text-xs mb-0.5">💼</div>
                        <div class="font-bold text-[10px] text-blue-900 truncate">Akuntan</div>
                    </a>

                    <!-- 3. Auditor -->
                    <a href="{{ route('login.quick', 'auditor') }}"
                        class="p-2 bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-xl text-center group transition"
                        title="Auditor (Read-Only)">
                        <div class="text-xs mb-0.5">🔍</div>
                        <div class="font-bold text-[10px] text-amber-900 truncate">Auditor</div>
                    </a>

                    <!-- 4. Staff -->
                    <a href="{{ route('login.quick', 'staff') }}"
                        class="p-2 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 rounded-xl text-center group transition"
                        title="Staff Operasional">
                        <div class="text-xs mb-0.5">📝</div>
                        <div class="font-bold text-[10px] text-emerald-900 truncate">Staff</div>
                    </a>

                    <!-- 5. Super Admin -->
                    <a href="{{ route('login.quick', 'superadmin') }}"
                        class="p-2 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded-xl text-center group transition"
                        title="Super Administrator Master SaaS">
                        <div class="text-xs mb-0.5">⚡</div>
                        <div class="font-bold text-[10px] text-slate-900 truncate">Super</div>
                    </a>
                </div>

                <!-- Link to Register -->
                <div class="mt-4 pt-3 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500">
                        Belum punya akun bisnis?
                        <a href="{{ route('register') }}"
                            class="font-bold text-blue-600 hover:text-blue-800 hover:underline">
                            Daftar & Coba Gratis 14 Hari &rarr;
                        </a>
                    </p>
                </div>

                <!-- Download Android APK Banner -->
                <div class="mt-3 pt-3 border-t border-slate-100">
                    <div
                        class="p-3 bg-gradient-to-r from-emerald-50 via-teal-50 to-emerald-50 border border-emerald-200/80 rounded-2xl flex items-center justify-between shadow-sm">
                        <div class="flex items-center space-x-2.5">
                            <div
                                class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-base font-bold shadow-sm">
                                <i class="fa-brands fa-android"></i>
                            </div>
                            <div class="text-left">
                                <div class="text-xs font-bold text-slate-800 leading-tight">Aplikasi Android (.APK)
                                </div>
                                <div class="text-[10px] text-slate-500">Pasang di HP &bull; Sinkronisasi Cloud</div>
                            </div>
                        </div>
                        <a href="{{ asset('downloads/akutansiku.apk') }}" download="akutansiku.apk"
                            class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 active:scale-95 text-white font-bold text-xs rounded-xl shadow-md shadow-emerald-600/20 transition flex items-center space-x-1.5">
                            <i class="fa-solid fa-download text-[10px]"></i>
                            <span>Unduh APK</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="text-center text-xs text-slate-400">
            &copy; 2026 Akuntansiku &bull; Enterprise SaaS Platform
        </div>

    </div>

</body>

</html>