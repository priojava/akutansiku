<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kebijakan Privasi &mdash; Akuntansiku</title>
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
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600 bg-blue-50 px-3 py-1 rounded-full border border-blue-200">Legal &amp; Kepatuhan</span>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3">Kebijakan Privasi (Privacy Policy)</h1>
                <p class="text-xs text-slate-500 mt-1">Terakhir diperbarui: {{ date('d F Y') }} &bull; Berlaku untuk domain <strong>akutansi.dayanatura.com</strong></p>
            </div>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-6">
                <h2 class="text-base font-bold text-slate-900">1. Pendahuluan</h2>
                <p>
                    Selamat datang di <strong>Akuntansiku</strong>. Kami sangat menghargai privasi dan perlindungan data pribadi serta bisnis Anda. Dokumen Kebijakan Privasi ini menjelaskan bagaimana kami mengumpulkan, menggunakan, menyimpan, dan melindungi informasi saat Anda mengakses platform aplikasi pembukuan dan akuntansi kami.
                </p>
            </section>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900">2. Data Pengguna Google OAuth (Google User Data)</h2>
                <p>
                    Saat Anda menggunakan fitur <strong>"Masuk dengan Google"</strong> atau <strong>"Tautkan Akun Google"</strong>, kami hanya mengakses informasi profil publik dasar yang Anda izinkan secara eksplisit, yaitu:
                </p>
                <ul class="list-disc list-inside space-y-1 pl-2 text-slate-700">
                    <li><strong>Alamat Email:</strong> Digunakan untuk identifikasi unik akun dan autentikasi login Anda ke dalam sistem.</li>
                    <li><strong>Nama Lengkap:</strong> Digunakan untuk menampilkan identitas pengguna di aplikasi dan laporan transaksi.</li>
                    <li><strong>Foto Profil (Avatar):</strong> Digunakan untuk foto profil pengguna di sistem.</li>
                </ul>
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 leading-relaxed">
                    <strong>Pernyataan Kepatuhan Google API:</strong> Akuntansiku <strong>TIDAK PERNAH</strong> membaca pesan email (Gmail), Google Drive, kontak pribadi, maupun data sensitif lainnya di luar otentikasi Single Sign-On (SSO). Kami mematuhi sepenuhnya <em>Google API Services User Data Policy</em> termasuk persyaratan <em>Limited Use</em>.
                </div>
            </section>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900">3. Penggunaan &amp; Kerahasiaan Data</h2>
                <p>Kami menjamin bahwa data Anda:</p>
                <ul class="list-disc list-inside space-y-1 pl-2 text-slate-700">
                    <li><strong>Tidak akan pernah dijual</strong>, disewakan, atau dibagikan kepada pihak ketiga untuk kepentingan iklan atau pemasaran komersial.</li>
                    <li>Hanya digunakan secara internal untuk keperluan operasional akun, verifikasi keamanan, dan integrasi fitur akuntansi yang Anda gunakan.</li>
                </ul>
            </section>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed">
                <h2 class="text-base font-bold text-slate-900">4. Keamanan &amp; Penghapusan Data</h2>
                <p>
                    Semua transmisi data dilindungi dengan enkripsi SSL/HTTPS berstandar industri. Kata sandi dienkripsi menggunakan hashing aman (Bcrypt). Anda dapat memutuskan tautan akun Google atau meminta penghapusan akun beserta seluruh data finansial Anda kapan saja melalui menu Pengaturan Profil atau dengan menghubungi tim dukungan kami.
                </p>
            </section>

            <section class="space-y-3 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-6">
                <h2 class="text-base font-bold text-slate-900">5. Kontak Pengembang &amp; Bantuan</h2>
                <p>
                    Jika Anda memiliki pertanyaan mengenai Kebijakan Privasi ini, silakan hubungi tim kami melalui:
                </p>
                <p class="font-medium text-slate-800">
                    Email Kontak: <a href="mailto:priojava1@gmail.com" class="text-blue-600 hover:underline">priojava1@gmail.com</a><br>
                    Website: <a href="https://akutansi.dayanatura.com" class="text-blue-600 hover:underline">https://akutansi.dayanatura.com</a>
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
