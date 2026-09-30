<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ketentuan Layanan (Terms of Service) &mdash; Akuntansiku</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col justify-between">

    <!-- Header -->
    <header class="bg-white border-b border-slate-200 py-4 px-6 sticky top-0 z-10">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
                <img src="{{ asset('images/logo.svg') }}" alt="Logo" class="w-9 h-9" />
                <span class="font-extrabold text-slate-900 text-lg tracking-tight">Akuntansiku</span>
            </a>
            <a href="{{ route('login') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 px-3.5 py-2 rounded-xl transition">
                Kembali ke Aplikasi
            </a>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-4xl mx-auto w-full px-6 py-10 flex-1">
        <div class="bg-white rounded-2xl border border-slate-200 p-8 sm:p-12 shadow-xs space-y-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200">Legal &amp; Kepatuhan</span>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">Ketentuan Layanan (Terms of Service)</h1>
                <p class="text-xs text-slate-500 mt-1">Terakhir diperbarui: {{ date('d F Y') }} &bull; Berlaku untuk domain <strong>akutansi.dayanatura.com</strong></p>
            </div>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-6">
                <h2 class="text-base font-bold text-slate-900">1. Ketentuan Umum</h2>
                <p>
                    Dengan mendaftar, mengakses, atau menggunakan platform <strong>Akuntansiku</strong>, Anda menyetujui untuk terikat oleh Syarat dan Ketentuan ini. Layanan ini dirancang untuk memfasilitasi pencatatan keuangan, pembukuan akuntansi, dan manajemen transaksi usaha.
                </p>
            </section>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900">2. Keamanan Akun &amp; Kredensial</h2>
                <p>
                    Anda bertanggung jawab menjaga kerahasiaan kata sandi dan akses akun Google yang ditautkan ke sistem ini. Segala aktivitas yang terjadi di bawah akun Anda adalah tanggung jawab penuh pemegang akun.
                </p>
            </section>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900">3. Hubungan Kontak</h2>
                <p>
                    Untuk pertanyaan seputar layanan dan lisensi, hubungi kami di: <a href="mailto:priojava1@gmail.com" class="text-blue-600 hover:underline">priojava1@gmail.com</a>.
                </p>
            </section>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-6 px-6 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} Akuntansiku &bull; PT Daya Natura &bull; Seluruh Hak Cipta Dilindungi.
    </footer>

</body>
</html>
