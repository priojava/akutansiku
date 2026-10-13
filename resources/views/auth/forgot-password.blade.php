<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi &mdash; Akuntansiku</title>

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
            <p class="text-xs text-slate-500 font-medium">Pemulihan Akun & Kata Sandi</p>
        </div>

        @if(session('success'))
            <div
                class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-start space-x-2.5">
                <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5"></i>
                <div class="flex-1">
                    <p>{{ session('success') }}</p>
                    <div class="mt-2.5 pt-2 border-t border-emerald-200/60 flex items-center justify-between">
                        <span class="text-[11px] text-emerald-700">Sudah memiliki kode token?</span>
                        <a href="{{ route('password.reset', ['email' => session('email')]) }}"
                            class="text-[11px] font-bold text-emerald-900 underline hover:text-emerald-950">
                            Masukkan Kode di Sini &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div
                class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center space-x-2">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm flex-shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold space-y-1">
                @foreach($errors->all() as $error)
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 text-xs"></i>
                        <span>{{ $error }}</span>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Card Form Lupa Password -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-xl shadow-slate-200/50 space-y-5">
            <div class="space-y-1">
                <h2 class="text-base font-bold text-slate-800 flex items-center space-x-2">
                    <i class="fa-solid fa-envelope-open-text text-blue-600"></i>
                    <span>Kirim Kode Pemulihan ke Email</span>
                </h2>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Masukkan alamat email yang terdaftar pada akun Anda. Sistem akan mengirimkan kode 6-digit dan tautan
                    reset kata sandi langsung ke email Anda.
                </p>
            </div>

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email Terdaftar</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <i class="fa-regular fa-envelope text-xs"></i>
                        </span>
                        <input type="email" name="email" id="input-email"
                            value="{{ old('email', session('email', '')) }}" required autofocus
                            placeholder="nama@perusahaan.com"
                            class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-xs font-medium focus:bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none transition">
                    </div>
                </div>

                <button type="submit" id="btn-submit-forgot"
                    class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-lg shadow-blue-500/25 transition flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Kirim Kode & Tautan Reset</span>
                </button>
            </form>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('login') }}"
                    class="text-slate-600 hover:text-blue-600 font-semibold flex items-center space-x-1.5 transition">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Halaman Masuk</span>
                </a>

                <a href="{{ route('password.reset') }}" class="text-blue-600 hover:underline font-semibold text-[11px]">
                    Sudah Punya Kode? &rarr;
                </a>
            </div>
        </div>

        <!-- Info Tambahan -->
        <div class="text-center text-[11px] text-slate-400 space-y-1">
            <p>💡 Kode verifikasi berlaku selama 60 menit. Periksa juga folder Spam/Promosi jika tidak muncul di Kotak
                Masuk.</p>
        </div>

    </div>

</body>

</html>