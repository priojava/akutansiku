<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Google Berhasil &mdash; Akuntansiku Mobile</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at top, #EFF6FF 0%, #F8FAFC 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 antialiased">
    <div class="max-w-md w-full bg-white rounded-3xl shadow-xl shadow-slate-200 border border-slate-100 p-6 sm:p-8 text-center space-y-5">
        <!-- Google Success Icon -->
        <div class="mx-auto w-16 h-16 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-center text-emerald-600 shadow-sm">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <div>
            <span class="inline-block px-3 py-1 bg-blue-50 text-blue-700 text-[11px] font-bold rounded-full mb-2">
                Google Single Sign-On
            </span>
            <h1 class="text-xl font-extrabold text-slate-900">Autentikasi Google Berhasil!</h1>
            <p class="text-xs text-slate-500 mt-1">Akun Google Anda telah diverifikasi oleh sistem.</p>
        </div>

        <!-- User Information Box -->
        <div class="p-4 bg-slate-50 rounded-2xl border border-slate-200/80 text-left space-y-1">
            <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Akun Terdaftar:</div>
            <div class="font-extrabold text-slate-800 text-sm">{{ $user->name }}</div>
            <div class="text-xs text-slate-500 font-mono">{{ $user->email }}</div>
        </div>

        <!-- Instructions -->
        <div class="space-y-3 pt-2">
            <a id="btn-open-app" href="{{ $returnUrl ? $returnUrl . (str_contains($returnUrl, '?') ? '&' : '?') . 'token=' . $token : 'exp://' }}"
               class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-md shadow-blue-500/25 flex items-center justify-center space-x-2 text-xs transition">
                <span>Buka Kembali Aplikasi Mobile</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>

            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200/70 text-left">
                <p class="text-[11px] text-amber-800 leading-relaxed">
                    💡 <strong>Tips:</strong> Silakan buka kembali aplikasi <strong>Expo Go</strong> di HP Anda. Akun Anda telah aktif dan siap digunakan.
                </p>
            </div>
        </div>

        <input type="hidden" id="auth-token" value="{{ $token }}">
    </div>

    <script>
        // Auto trigger open app if deep link is provided
        window.addEventListener('load', () => {
            const returnUrl = "{{ $returnUrl }}";
            const token = "{{ $token }}";
            if (returnUrl) {
                const fullUrl = returnUrl + (returnUrl.includes('?') ? '&' : '?') + 'token=' + encodeURIComponent(token);
                setTimeout(() => {
                    window.location.href = fullUrl;
                }, 500);
            }
        });
    </script>
</body>
</html>
