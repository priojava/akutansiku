@extends('layouts.app')

@section('title', 'Buku Panduan & Edukasi Akuntansi Lengkap')

@section('content')
<div class="space-y-6 pb-12 animate-in fade-in duration-200">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 rounded-2xl p-6 text-white shadow-md relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-blue-500/20 rounded-full blur-2xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-4">
            <div class="space-y-1.5">
                <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/15 backdrop-blur-md border border-white/20 text-blue-100">
                    <i class="fa-solid fa-graduation-cap text-amber-300"></i>
                    <span>Edukasi Akuntansi & Materi Presentasi</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-black tracking-tight">Buku Panduan Akuntansi & Fitur Aplikasi</h1>
                <p class="text-xs sm:text-sm text-blue-100 max-w-2xl leading-relaxed">
                    Panduan terstruktur untuk pemula yang ingin memahami konsep akuntansi, alur kerja setiap menu, hingga bahan simulasi presentasi.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('panduan.cetak') }}" target="_blank" class="px-4 py-2.5 bg-white hover:bg-slate-50 text-blue-800 text-xs font-bold rounded-xl shadow-sm transition flex items-center space-x-2">
                    <i class="fa-solid fa-file-pdf text-rose-600"></i>
                    <span>Buka Versi Cetak / PDF</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Navigation Pills -->
    <div class="bg-white p-3.5 rounded-xl border border-slate-200 shadow-2xs flex items-center gap-2 overflow-x-auto text-xs font-semibold whitespace-nowrap">
        <span class="text-slate-400 mr-1 text-[11px] font-bold uppercase"><i class="fa-solid fa-compass mr-1"></i>Pintasan:</span>
        <a href="#konsep-dasar" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">1. Konsep Awam</a>
        <a href="#menu-dashboard" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">2. Dashboard</a>
        <a href="#menu-transaksi" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">3. Transaksi & AI</a>
        <a href="#menu-master" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">4. Master & Aset</a>
        <a href="#menu-laporan" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">5. 7 Laporan Keuangan</a>
        <a href="#menu-mobile" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">6. Mobile APK & Google</a>
        <a href="#live-demo" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 transition">7. Alur Demo</a>
    </div>

    <!-- Section 1: Konsep Dasar Akuntansi untuk Orang Awam -->
    <div id="konsep-dasar" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-sm">
                1
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Konsep Dasar Akuntansi untuk Pemula</h2>
                <p class="text-xs text-slate-500">Tiga aturan emas yang mendasari cara kerja seluruh sistem ini</p>
            </div>
        </div>

        <!-- Formula Box -->
        <div class="bg-slate-900 text-white rounded-xl p-4 text-center font-mono font-bold text-sm tracking-wide border border-slate-800">
            ASET (HARTA) = KEWAJIBAN (HUTANG) + EKUITAS (MODAL)
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="p-4 bg-blue-50/60 rounded-xl border border-blue-100 space-y-1">
                <span class="font-bold text-blue-900 block text-sm">Aset (Harta)</span>
                <p class="text-slate-600">Seluruh kekayaan milik perusahaan: Kas tunai, Saldo Bank, Piutang ke pembeli, Laptop, Kendaraan, dan Gedung.</p>
            </div>
            <div class="p-4 bg-amber-50/60 rounded-xl border border-amber-100 space-y-1">
                <span class="font-bold text-amber-900 block text-sm">Kewajiban (Hutang)</span>
                <p class="text-slate-600">Uang pihak ketiga yang dipinjam perusahaan dan wajib dilunasi: Hutang Usaha ke Vendor, Hutang Bank, atau Pajak.</p>
            </div>
            <div class="p-4 bg-emerald-50/60 rounded-xl border border-emerald-100 space-y-1">
                <span class="font-bold text-emerald-900 block text-sm">Ekuitas (Modal)</span>
                <p class="text-slate-600">Hak pemilik atas perusahaan: Modal disetor awal ditambah akumulasi sisa keuntungan usaha (Laba Ditahan).</p>
            </div>
        </div>

        <!-- Aturan Debit Kredit Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border border-slate-200 rounded-xl overflow-hidden">
                <thead class="bg-slate-100 text-slate-700 font-bold uppercase text-[10px]">
                    <tr>
                        <th class="p-3">Golongan Akun</th>
                        <th class="p-3">Jika Bertambah</th>
                        <th class="p-3">Jika Berkurang</th>
                        <th class="p-3">Saldo Normal Baku</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="p-3 font-semibold text-slate-800">1. Aset (Harta / Kas / Bank)</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">DEBIT</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">KREDIT</span></td>
                        <td class="p-3 font-medium text-slate-600">Debit</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-semibold text-slate-800">2. Beban / Biaya Pengeluaran</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">DEBIT</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">KREDIT</span></td>
                        <td class="p-3 font-medium text-slate-600">Debit</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-semibold text-slate-800">3. Kewajiban (Hutang)</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">KREDIT</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">DEBIT</span></td>
                        <td class="p-3 font-medium text-slate-600">Kredit</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-semibold text-slate-800">4. Ekuitas (Modal)</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">KREDIT</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">DEBIT</span></td>
                        <td class="p-3 font-medium text-slate-600">Kredit</td>
                    </tr>
                    <tr>
                        <td class="p-3 font-semibold text-slate-800">5. Pendapatan (Penjualan)</td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">KREDIT</span></td>
                        <td class="p-3"><span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">DEBIT</span></td>
                        <td class="p-3 font-medium text-slate-600">Kredit</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Section 2: Dashboard -->
    <div id="menu-dashboard" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-sm">
                2
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Menu Dashboard Eksekutif</h2>
                <p class="text-xs text-slate-500">Pusat kendali dan ringkasan kilat kesehatan keuangan bisnis</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <div class="p-3.5 bg-blue-50 rounded-xl border border-blue-100">
                <span class="font-bold text-blue-900 block">Total Pendapatan</span>
                <p class="text-slate-600 mt-1">Akumulasi seluruh penjualan dan penerimaan operasional bulan berjalan.</p>
            </div>
            <div class="p-3.5 bg-rose-50 rounded-xl border border-rose-100">
                <span class="font-bold text-rose-900 block">Total Beban</span>
                <p class="text-slate-600 mt-1">Seluruh pengeluaran biaya operasional yang dikeluarkan perusahaan.</p>
            </div>
            <div class="p-3.5 bg-emerald-50 rounded-xl border border-emerald-100">
                <span class="font-bold text-emerald-900 block">Laba Bersih</span>
                <p class="text-slate-600 mt-1">Keuntungan murni (Pendapatan - Beban) yang didapatkan bulan ini.</p>
            </div>
            <div class="p-3.5 bg-purple-50 rounded-xl border border-purple-100">
                <span class="font-bold text-purple-900 block">Kas & Bank</span>
                <p class="text-slate-600 mt-1">Total uang tunai riil yang siap digunakan kapan saja.</p>
            </div>
        </div>
    </div>

    <!-- Section 3: Transaksi & AI -->
    <div id="menu-transaksi" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-sm">
                3
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Modul Transaksi & Asisten AI Gemini</h2>
                <p class="text-xs text-slate-500">Mencatat mutasi kas harian dengan proteksi matematis dan otomasi kecerdasan buatan</p>
            </div>
        </div>

        <!-- Featured AI Banner -->
        <div class="p-4 bg-gradient-to-r from-purple-50 via-indigo-50 to-blue-50 rounded-xl border border-purple-200 space-y-3">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-purple-600 text-white shadow-xs">
                    <i class="fa-solid fa-wand-magic-sparkles"></i>
                    <span>Fitur Unggulan: Google Gemini AI Journaling</span>
                </span>
                <span class="text-[11px] font-semibold text-purple-700 bg-purple-100/60 px-2.5 py-0.5 rounded-md">Natural Language Processing (NLP)</span>
            </div>
            <p class="text-xs text-slate-700 leading-relaxed">
                Asisten AI memungkinkan staf atau kasir yang belum menguasai akuntansi untuk mencatat pembukuan secara sempurna hanya dengan mengetik kalimat bahasa Indonesia santai.
            </p>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5 text-xs">
                <div class="bg-white p-3 rounded-lg border border-purple-100 shadow-2xs space-y-1">
                    <span class="font-bold text-purple-900 flex items-center"><i class="fa-regular fa-comment-dots mr-1.5 text-purple-600"></i> 1. Input Bahasa Bebas</span>
                    <p class="text-[11px] text-slate-500 italic">"Beli 2 rim kertas HVS & isi tinta printer 180rb tunai dari kas kecil"</p>
                </div>
                <div class="bg-white p-3 rounded-lg border border-purple-100 shadow-2xs space-y-1">
                    <span class="font-bold text-indigo-900 flex items-center"><i class="fa-solid fa-microchip mr-1.5 text-indigo-600"></i> 2. Pemetaan Otomatis AI</span>
                    <p class="text-[11px] text-slate-500">AI mengenali nominal <strong>Rp 180.000</strong>, memilih Debit: <strong>Beban Perlengkapan Kantor</strong>, Kredit: <strong>Kas Kecil</strong>.</p>
                </div>
                <div class="bg-white p-3 rounded-lg border border-purple-100 shadow-2xs space-y-1">
                    <span class="font-bold text-emerald-900 flex items-center"><i class="fa-solid fa-check-double mr-1.5 text-emerald-600"></i> 3. Isi Form Instan</span>
                    <p class="text-[11px] text-slate-500">Formulir transaksi otomatis terisi secara rapi dalam format JSON terstruktur untuk dieksekusi sekali klik.</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div class="border border-slate-200 rounded-xl p-4 space-y-2">
                <span class="font-bold text-slate-800 text-sm flex items-center"><i class="fa-solid fa-bolt text-amber-500 mr-1.5"></i> Mode Catat Cepat</span>
                <p class="text-slate-600 leading-relaxed">Format antarmuka sederhana (Single Entry) yang ramah pemula. Cukup pilih Jenis, Rekening, dan Jumlah. Di belakang layar, sistem otomatis menyusun 2 sisi ayat jurnal (Debit-Kredit) seimbang.</p>
            </div>
            <div class="border border-slate-200 rounded-xl p-4 space-y-2">
                <span class="font-bold text-slate-800 text-sm flex items-center"><i class="fa-solid fa-layer-group text-blue-600 mr-1.5"></i> Mode Majemuk (Compound)</span>
                <p class="text-slate-600 leading-relaxed">Pencatatan multi-baris untuk transaksi kompleks (misal: 1 akun Debit dengan beberapa akun Kredit, potongan biaya admin bank, atau split pembayaran vendor).</p>
            </div>
            <div class="border border-slate-200 rounded-xl p-4 space-y-2">
                <span class="font-bold text-slate-800 text-sm flex items-center"><i class="fa-solid fa-shield-halved text-emerald-600 mr-1.5"></i> Validasi Ganda & Database ACID</span>
                <p class="text-slate-600 leading-relaxed">Tombol simpan dinonaktifkan jika <code>Debit &ne; Kredit</code>. Di backend, seluruh proses dibungkus <em>Database Transaction</em> sehingga jika 1 baris gagal, seluruhnya otomatis dibatalkan (rollback) tanpa merusak jurnal.</p>
            </div>
        </div>
    </div>

    <!-- Section 4: Master Data & Aset -->
    <div id="menu-master" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-sm">
                4
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Master Data, Tag Proyek & Tutup Buku</h2>
                <p class="text-xs text-slate-500">Pondasi struktur akun, dimensi analitik fleksibel, dan integritas siklus penutupan periode</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <!-- COA vs Tag Proyek Comparison Card -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 rounded-md bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs"><i class="fa-solid fa-tags"></i></div>
                    <span class="font-bold text-slate-900 text-sm">Bagan Akun (COA) vs Tag Proyek</span>
                </div>
                <p class="text-slate-600 leading-relaxed">
                    <strong>Bagan Akun (COA)</strong> adalah struktur baku standar akuntansi (Aset 1-, Hutang 2-, Modal 3-, Pendapatan 4-, Beban 6-). Jika kita membuat akun baru setiap ada proyek baru, COA akan membengkak ratusan baris.
                </p>
                <div class="p-3 bg-white rounded-lg border border-slate-200 space-y-1.5">
                    <span class="font-bold text-blue-900 block">Solusi: Dimensi Tag Proyek</span>
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Dengan menempelkan Tag Proyek (contoh: <code>🏷️ lokatara</code>), struktur akun COA tetap bersih dan ramping. Saat ingin melihat performa, cukup filter Tag tersebut untuk menghasilkan Laporan Laba Rugi per proyek secara mandiri.
                    </p>
                </div>
            </div>

            <!-- Tutup Buku Card -->
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <div class="flex items-center space-x-2">
                    <div class="w-6 h-6 rounded-md bg-rose-100 text-rose-700 flex items-center justify-center font-bold text-xs"><i class="fa-solid fa-lock"></i></div>
                    <span class="font-bold text-slate-900 text-sm">Tutup Buku Periode (Period Closing & Locking)</span>
                </div>
                <p class="text-slate-600 leading-relaxed">
                    Tutup buku adalah proses akuntansi resmi di akhir bulan/tahun untuk mengakhiri siklus pembukuan berjalan dan memindahkan keuntungan:
                </p>
                <ul class="list-disc list-inside space-y-1 text-slate-600">
                    <li><strong>Mengenolkan Akun Nominal</strong>: Saldo Pendapatan & Beban direset menjadi nol untuk menyambut periode baru.</li>
                    <li><strong>Pindah ke Laba Ditahan</strong>: Laba/Rugi bersih otomatis dipindahkan ke akun permanen <em>Laba Ditahan (Retained Earnings)</em> di Ekuitas.</li>
                    <li><strong>Audit Data Locking</strong>: Seluruh transaksi sebelum tanggal tutup buku dikunci permanen agar tidak bisa dimanipulasi atau diubah sepihak oleh staf.</li>
                </ul>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <span class="font-bold text-slate-900 flex items-center"><i class="fa-solid fa-building-columns text-sky-600 mr-1.5"></i> Aset Tetap & Depresiasi</span>
                <p class="text-slate-600 mt-1">Pencatatan inventaris aktiva berwujud dengan upload foto bukti fisik, perhitungan akumulasi penyusutan metode Garis Lurus (Straight Line), dan nilai buku otomatis.</p>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <span class="font-bold text-slate-900 flex items-center"><i class="fa-solid fa-wallet text-emerald-600 mr-1.5"></i> Metode Pembayaran</span>
                <p class="text-slate-600 mt-1">Menghubungkan cara bayar riil operasional (Tunai Kasir, Transfer Bank BCA/Mandiri, QRIS) ke nomor akun kas/bank yang tepat.</p>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200">
                <span class="font-bold text-slate-900 flex items-center"><i class="fa-solid fa-percent text-amber-600 mr-1.5"></i> Master Tarif Pajak</span>
                <p class="text-slate-600 mt-1">Pengaturan tarif PPN (11%) dan PPh badan/pasal 23 yang otomatis memotong atau menambahkan jurnal hutang/piutang pajak pada transaksi.</p>
            </div>
        </div>
    </div>

    <!-- Section 5: Laporan Keuangan Lengkap -->
    <div id="menu-laporan" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-sm">
                5
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Modul 7 Laporan Keuangan Standar SAK EMKM / PSAK</h2>
                <p class="text-xs text-slate-500">Laporan otomatis real-time berstandar akuntansi yang siap diaudit, diunduh Excel, dan dicetak PDF</p>
            </div>
        </div>

        <div class="space-y-3.5 text-xs">
            <div class="p-4 bg-blue-50/50 rounded-xl border border-blue-100 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-blue-600 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">1</span>
                <div class="space-y-1">
                    <strong class="text-blue-950 text-sm">Laporan Jurnal Umum (General Journal)</strong>
                    <p class="text-slate-600 leading-relaxed">Buku harian kronologis seluruh ayat jurnal berpasangan (Double Entry). Dilengkapi filter tanggal, <strong>filter Tag Proyek</strong>, ekspor Excel native (.xls), serta tombol cetak <strong>Voucher Jurnal / Bukti Kas</strong> resmi untuk arsip fisik kantor.</p>
                </div>
            </div>

            <div class="p-4 bg-emerald-50/50 rounded-xl border border-emerald-100 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-emerald-600 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">2</span>
                <div class="space-y-1">
                    <strong class="text-emerald-950 text-sm">Laporan Laba Rugi (Profit & Loss / Income Statement)</strong>
                    <p class="text-slate-600 leading-relaxed">Menyajikan kinerja profitabilitas dalam hierarki standar akuntansi: <code>Pendapatan Usaha - HPP = Laba Kotor</code>, dikurangi <code>Beban Operasional = Laba Operasional</code>, hingga <code>Laba Bersih Setelah Pajak</code>. Dilengkapi <strong>Filter Tag Proyek</strong> untuk mengukur laba/rugi khusus suatu proyek (misal: proyek <em>lokatara</em>).</p>
                </div>
            </div>

            <div class="p-4 bg-amber-50/50 rounded-xl border border-amber-100 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-amber-600 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">3</span>
                <div class="space-y-1">
                    <strong class="text-amber-950 text-sm">Neraca Keuangan (Balance Sheet)</strong>
                    <p class="text-slate-600 leading-relaxed">Potret posisi kekayaan perusahaan per tanggal tertentu dengan format skontro formal: Sisi Kiri <strong>Aset (Lancar + Tetap - Akumulasi Penyusutan)</strong> wajib bernilai sama persis dengan Sisi Kanan <strong>Kewajiban + Ekuitas (Modal Saham + Laba Ditahan + Laba Berjalan)</strong>.</p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-slate-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">4</span>
                <div class="space-y-1">
                    <strong class="text-slate-900 text-sm">Neraca Saldo (Trial Balance)</strong>
                    <p class="text-slate-600 leading-relaxed">Lembar verifikasi matematis yang merangkum seluruh akun buku besar beserta posisi saldo akhirnya. Berfungsi sebagai bukti otentik bahwa seluruh mutasi Debit dan Kredit selama periode berjalan 100% seimbang.</p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-slate-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">5</span>
                <div class="space-y-1">
                    <strong class="text-slate-900 text-sm">Buku Besar (General Ledger)</strong>
                    <p class="text-slate-600 leading-relaxed">Kartu histori mutasi mendalam per satu akun spesifik (misal: Kas, Piutang Usaha, atau Hutang Bank). Menampilkan saldo awal (opening balance), riwayat debit/kredit, dan saldo berjalan (running balance) real-time.</p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-slate-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">6</span>
                <div class="space-y-1">
                    <strong class="text-slate-900 text-sm">Laporan Arus Kas (Cash Flow Statement)</strong>
                    <p class="text-slate-600 leading-relaxed">Melacak keluar-masuk uang tunai riil ke dalam 3 aktivitas utama: <strong>Aktivitas Operasi</strong> (penerimaan kas & beban rutin), <strong>Aktivitas Investasi</strong> (pembelian/penjualan aset tetap), dan <strong>Aktivitas Pendanaan</strong> (setoran modal, pinjaman, dividen/prive).</p>
                </div>
            </div>

            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 flex items-start space-x-3.5">
                <span class="w-7 h-7 rounded-lg bg-slate-700 text-white font-bold flex items-center justify-center text-xs shrink-0 shadow-2xs">7</span>
                <div class="space-y-1">
                    <strong class="text-slate-900 text-sm">Laporan Beban Operasional & Perubahan Modal</strong>
                    <p class="text-slate-600 leading-relaxed">Audit rincian seluruh pos beban operasional untuk pengendalian efisiensi biaya serta laporan perkembangan ekuitas dari modal awal hingga penambahan laba bersih periode berjalan.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section 6: Mobile Android & Google Login -->
    <div id="menu-mobile" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center font-bold text-sm">
                6
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Aplikasi Mobile Android & Login Google OAuth</h2>
                <p class="text-xs text-slate-500">Akses fleksibel lintas perangkat via Web & Smartphone dengan otentikasi cepat Google</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <!-- Google OAuth Card -->
            <div class="p-4 bg-gradient-to-br from-red-50/50 via-slate-50 to-amber-50/50 rounded-xl border border-red-100 space-y-3">
                <div class="flex items-center space-x-2">
                    <div class="w-7 h-7 rounded-lg bg-white shadow-2xs flex items-center justify-center text-red-500 font-bold border border-slate-100">
                        <i class="fa-brands fa-google text-sm"></i>
                    </div>
                    <span class="font-bold text-slate-900 text-sm">Masuk & Daftar Cepat dengan Google (OAuth 2.0)</span>
                </div>
                <p class="text-slate-600 leading-relaxed">
                    Pengguna tidak perlu lagi menghafal kata sandi atau mengisi formulir panjang. Cukup satu klik <strong>"Masuk dengan Google"</strong> di halaman Web maupun Aplikasi Mobile Android:
                </p>
                <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                    <li><strong>Single Sign-On (SSO) Resmi</strong>: Terhubung langsung ke layanan otentikasi Google (<code>accounts.google.com</code>) dengan enkripsi OAuth 2.0 standar industri.</li>
                    <li><strong>Registrasi Tenant Otomatis</strong>: Jika email Google belum terdaftar, sistem secara instan membuat profil pengguna baru dan mengalokasikan entitas bisnis/tenant baru siap pakai.</li>
                    <li><strong>Sinkronisasi Token Mobile (Sanctum)</strong>: Pada aplikasi smartphone, alur Google OAuth membuka browser aman dan kembali via Deep Link dengan token REST API Sanctum otomatis.</li>
                </ul>
            </div>

            <!-- Mobile APK Card -->
            <div class="p-4 bg-gradient-to-br from-emerald-50/50 via-slate-50 to-teal-50/50 rounded-xl border border-emerald-100 space-y-3">
                <div class="flex items-center space-x-2">
                    <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white shadow-2xs flex items-center justify-center font-bold">
                        <i class="fa-brands fa-android text-sm"></i>
                    </div>
                    <span class="font-bold text-slate-900 text-sm">Aplikasi Mobile Android (React Native & APK Langsung)</span>
                </div>
                <p class="text-slate-600 leading-relaxed">
                    Aplikasi Akutansiku hadir dalam versi mobile native untuk memudahkan kasir, manajer toko, atau pemilik bisnis yang sering bepergian:
                </p>
                <ul class="list-disc list-inside space-y-1.5 text-slate-600">
                    <li><strong>Unduh APK Langsung di Halaman Login</strong>: Tersedia tombol <strong>"Unduh APK Android"</strong> di halaman login dan registrasi web (<code>/downloads/akuntansi.apk</code>) sehingga pengguna dapat langsung mengunduh dan memasang aplikasi di ponsel.</li>
                    <li><strong>Sinkronisasi Realtime Dua Arah</strong>: Transaksi yang dicatat di smartphone langsung muncul seketika di Web Dashboard dan Laporan Keuangan kantor, begitu pula sebaliknya.</li>
                    <li><strong>Fitur Lengkap di Genggaman</strong>: Dashboard KPI (Omset, Beban, Laba, Kas), input kilat kasir (Pemasukan, Pengeluaran, Transfer), hingga laporan ringkas.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Section 7: Skenario Live Demo -->
    <div id="live-demo" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center space-x-2.5 pb-3 border-b border-slate-100">
            <div class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-sm">
                7
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-900">Urutan Skenario Live Demo Presentasi (7-10 Menit)</h2>
                <p class="text-xs text-slate-500">Gunakan langkah ini saat Anda mendemonstrasikan aplikasi di depan penguji</p>
            </div>
        </div>
        <div class="space-y-3 text-xs">
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-blue-600 w-16">Menit 01</span>
                <span class="text-slate-700"><strong>Dashboard Web</strong>: Buka Dashboard, tunjukkan 4 kartu KPI (Omset, Beban, Laba Bersih, Kas), dan jelaskan bahwa pemilik bisnis langsung paham status finansialnya dalam 5 detik.</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-blue-600 w-16">Menit 03</span>
                <span class="text-slate-700"><strong>Input AI & Tag Proyek</strong>: Buka Catat Transaksi, ketik instruksi bahasa bebas di Asisten AI, pilih Tag Proyek <code>🏷️ lokatara</code>, lalu simpan transaksi.</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-blue-600 w-16">Menit 05</span>
                <span class="text-slate-700"><strong>Buku Jurnal</strong>: Buka Jurnal Umum, tunjukkan jurnal otomatis Debit-Kredit yang seimbang, dan buka modal Bukti Voucher Jurnal.</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-blue-600 w-16">Menit 07</span>
                <span class="text-slate-700"><strong>Laba Rugi Proyek</strong>: Buka Laba Rugi, ubah filter Tag Proyek menjadi <code>lokatara</code> &rarr; Tunjukkan bahwa laporan langsung menyaring laba khusus proyek tersebut. Buka Neraca untuk membuktikan Harta = Hutang + Modal seimbang.</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-blue-600 w-16">Menit 08</span>
                <span class="text-slate-700"><strong>Modul Aset Tetap & Tutup Buku</strong>: Buka Daftar Aset, perlihatkan foto fisik aset dengan modal preview lightbox, serta jelaskan nilai buku dan akumulasi penyusutan otomatis.</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-emerald-600 w-16">Menit 09</span>
                <span class="text-slate-700"><strong>Demo Mobile APK & Google Login</strong>: Tunjukkan tombol unduh APK di halaman login, perlihatkan login via Google, dan demokan input transaksi lewat aplikasi HP Android yang langsung tersinkronisasi ke web.</span>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 flex items-center space-x-3">
                <span class="font-bold text-blue-600 w-16">Menit 10</span>
                <span class="text-slate-700"><strong>Penutup</strong>: Tunjukkan fitur Multi-Perusahaan (Tenant Switcher) dan hak akses kasir terisolasi.</span>
            </div>
        </div>
    </div>

</div>
@endsection
