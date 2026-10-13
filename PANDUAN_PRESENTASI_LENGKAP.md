# PANDUAN LENGKAP & MATERI PRESENTASI SISTEM INFORMASI AKUNTANSI CLOUD (AKUTANSIKU)
**Edisi Khusus:** Disusun runtut, praktis, dan ramah untuk pemula yang baru belajar akuntansi.

---

## DAFTAR ISI
1. **Konsep Dasar Akuntansi untuk Pemula (Cheat Sheet Teori)**
   - Persamaan Dasar Akuntansi
   - Logika Debit dan Kredit yang Mudah Dipahami
   - Siklus Akuntansi Modern (Otomatisasi Jurnal)
2. **Arsitektur & Keunggulan Utama Aplikasi**
   - Single Source of Truth & Realtime Double Entry
   - Multi-Tenancy (Multi-Perusahaan) & Multi-Role Akses
   - AI Natural Language Journaling (Integrasi Google Gemini)
3. **Bedah Detail Per Menu & Sub-Menu (Fungsi, Input, dan Output)**
   - **Menu 1: Dashboard Eksekutif**
   - **Menu 2: Modul Transaksi**
     - Submenu 2.1: Catat Transaksi Baru (Mode Standar, Mode Majemuk, AI Assistant)
     - Submenu 2.2: Riwayat Transaksi & Audit Log
   - **Menu 3: Modul Master Data & Aset Tetap**
     - Submenu 3.1: Bagan Akun (Chart of Accounts / COA)
     - Submenu 3.2: Pelanggan, Vendor & Kontak
     - Submenu 3.3: Metode Pembayaran (Kas & Bank)
     - Submenu 3.4: Master Pajak (PPN & PPh)
     - Submenu 3.5: Tag / Label Proyek & Cabang (Multidimensi)
     - Submenu 3.6: Tutup Buku Periode (Closing Period)
     - Submenu 3.7: Modul Aset Tetap & Depresiasi Otomatis
   - **Menu 4: Modul Laporan Keuangan Standar SAK**
     - Submenu 4.1: Laporan Jurnal Umum (General Journal & Voucher)
     - Submenu 4.2: Laporan Laba Rugi (Profit and Loss / P&L)
     - Submenu 4.3: Neraca Keuangan (Balance Sheet)
     - Submenu 4.4: Neraca Saldo (Trial Balance)
     - Submenu 4.5: Buku Besar (General Ledger)
     - Submenu 4.6: Laporan Arus Kas (Cash Flow)
     - Submenu 4.7: Laporan Beban Operasional
   - **Menu 5: Modul Pengaturan & Akses Karyawan**
     - Submenu 5.1: Pengaturan Utama & Integrasi AI
     - Submenu 5.2: Pemetaan Akun Default (Account Mappings)
     - Submenu 5.3: Manajemen Karyawan & Hak Akses (Role-Based Access)
     - Submenu 5.4: Profil Pengguna & Reset Data
   - **Menu 6: Modul Multi-Perusahaan (Tenant Switching)**
   - **Menu 7: Modul Billing & SaaS Super Admin**
4. **Skenario Simulasi Live Demo Presentasi (Langkah demi Langkah)**
5. **Daftar Pertanyaan Kritis yang Sering Ditanyakan Penguji/Dosen & Kunci Jawabannya**

---

## BAB 1: KONSEP DASAR AKUNTANSI UNTUK PEMULA

Jika Anda belum pernah belajar akuntansi, jangan khawatir! Konsep dasar akuntansi di aplikasi ini sebenarnya hanya bertumpu pada **3 aturan emas**:

### 1. Persamaan Dasar Akuntansi
Semua kekayaan perusahaan harus ada sumber asalnya:
$$\text{Aset (Harta)} = \text{Kewajiban (Hutang)} + \text{Ekuitas (Modal)}$$

* **Aset (Harta)**: Semua milik perusahaan yang bernilai uang (Kas, Rekening Bank, Piutang, Stok Barang, Laptop, Bangunan).
* **Kewajiban (Hutang)**: Uang orang lain yang dipinjam perusahaan dan wajib dikembalikan (Hutang Usaha, Hutang Bank, Hutang Pajak).
* **Ekuitas (Modal)**: Hak milik pemilik bisnis atas perusahaan (Modal Disetor, Saldo Laba Ditahan dari keuntungan usaha).

### 2. Aturan Debit dan Kredit (Double Entry)
Dalam akuntansi modern, setiap ada uang masuk atau keluar, **harus ada minimal 2 akun yang bergerak** agar nilainya seimbang (*balance*).
* **Debit** BUKAN berarti "uang bertambah", dan **Kredit** BUKAN berarti "uang berkurang".
* Aturan sederhananya:
  | Golongan Akun | Bertambah Di Sisi | Berkurang Di Sisi | Saldo Normal |
  | :--- | :---: | :---: | :---: |
  | **Aset (Harta / Kas / Bank)** | **DEBIT** | **KREDIT** | Debit |
  | **Beban / Biaya (Pengeluaran)** | **DEBIT** | **KREDIT** | Debit |
  | **Kewajiban (Hutang)** | **KREDIT** | **DEBIT** | Kredit |
  | **Modal (Ekuitas)** | **KREDIT** | **DEBIT** | Kredit |
  | **Pendapatan (Penjualan)** | **KREDIT** | **DEBIT** | Kredit |

* **Contoh Riil**:
  - *Membeli bensin Rp 50.000 tunai*:
    - Beban Bensin bertambah = **Debit Rp 50.000**
    - Kas Tunai berkurang = **Kredit Rp 50.000**
    *(Total Debit = Total Kredit, SEIMBANG!)*

### 3. Otomatisasi Jurnal di Aplikasi Kita
Keunggulan sistem ini: **Pengguna tidak perlu menghafal debit-kredit secara manual untuk transaksi harian**. Pengguna cukup memilih jenis transaksi (Pemasukan, Pengeluaran, Transfer), lalu sistem otomatis membuat jurnal berpasangan di belakang layar.

---

## BAB 2: ARSITEKTUR & KEUNGGULAN UTAMA APLIKASI

Saat presentasi, sampaikan pilar keunggulan sistem ini:
1. **Real-time Double Entry Engine**: Begitu tombol "Simpan Transaksi" diklik, sistem langsung membuat Header Jurnal (`journal_entries`) dan Rincian Jurnal (`journal_items`). Laporan Laba Rugi dan Neraca langsung berubah detik itu juga tanpa perlu proses *posting* manual.
2. **AI-Powered Natural Language Journaling**: Dilengkapi AI (Google Gemini API) yang mampu membaca kalimat bahasa Indonesia santai (misal: *"beli kopi dan snack rapat kantor 75rb tunai"*), membedah nominal, mendeteksi akun debit & kredit yang tepat, lalu mengisi form secara otomatis.
3. **Google OAuth 2.0 Single Sign-On (SSO)**: Masuk dan registrasi tenant baru dalam 1 klik tanpa formulir panjang menggunakan akun resmi Google (tersedia di Web & Mobile).
4. **Aplikasi Mobile Android Native (React Native & APK)**: Mobilitas tanpa batas untuk kasir dan pemilik usaha dengan sinkronisasi realtime dua arah dan direct download file APK.
5. **Multi-Tenancy & Multi-Company**: Mendukung banyak badan usaha dalam satu akun (misal PT Induk dan Cabang Restoran), data masing-masing perusahaan 100% terisolasi aman.
6. **Role-Based Access Control (RBAC)**: Tersedia 4 tingkatan peran:
   - **Administrator (Owner)**: Akses penuh semua fitur, pengaturan, karyawan, dan reset data.
   - **Akuntan (Finance)**: Mengelola transaksi, tutup buku, dan seluruh laporan keuangan.
   - **Kasir / Staf**: Mode terisolasi — hanya bisa mencatat transaksi kasir dan melihat transaksi buatannya sendiri.
   - **Super Admin (SaaS Provider)**: Mengelola paket sewa platform, memantau total omset tenant, dan verifikasi invoice langganan.

---

## BAB 3: BEDAH LENGKAP PER MENU DAN SUBMENU

### MENU 1: DASHBOARD EKSEKUTIF (`/dashboard`)
* **Tujuan**: Memberikan gambaran kilat kesehatan keuangan perusahaan kepada pemilik bisnis tanpa harus membaca tabel laporan yang rumit.
* **Komponen & Metrik yang Ditampilkan**:
  1. **Kartu KPI Utama**:
     - *Total Pendapatan Bulan Ini*: Jumlah seluruh omset penjualan.
     - *Total Beban Biaya Bulan Ini*: Jumlah seluruh pengeluaran operasional.
     - *Laba Bersih Bulan Ini*: Hasil bersih (Pendapatan dikurangi Beban).
     - *Saldo Kas & Bank*: Likuiditas kas riil yang siap dipakai.
  2. **Grafik Tren Pendapatan vs Beban**: Grafik visual komparasi performa keuangan dari bulan ke bulan.
  3. **Struktur Komposisi Beban (Donut Chart)**: Menunjukkan pos biaya mana yang paling banyak menyedot anggaran (misal: Gaji Karyawan, Sewa, atau Listrik).
  4. **Tabel Transaksi Terakhir**: Feed aktivitas kas masuk dan keluar secara langsung.
* **Poin Presentasi**: *"Dashboard ini dirancang untuk pemilik bisnis. Cukup 5 detik melihat dashboard, pemilik langsung tahu apakah perusahaannya bulan ini untung atau rugi, dan berapa sisa kas riil yang tersedia."*

---

### MENU 2: TRANSAKSI & ASISTEN AI GEMINI (`/transactions`)

#### Submenu 2.1: Catat Transaksi Baru (`/transactions/create`)
* **Tujuan**: Pintu masuk utama mencatat seluruh arus kas masuk, keluar, transfer, maupun jurnal penyesuaian dengan validasi matematis ganda.
* **Fitur Unggulan**:
  1. **Mode 1: Catat Cepat Standar (Single Entry Form)**:
     - Didesain untuk operasional cepat (kasir/admin umum).
     - Pengguna cukup memilih: Jenis (Pemasukan / Pengeluaran / Transfer), Akun Simpan ke, Akun Sumber, Jumlah, dan Catatan. Di belakang layar, sistem otomatis menyusun sepasang ayat jurnal Debit dan Kredit yang seimbang.
  2. **Mode 2: Transaksi Majemuk (Compound Multi-Baris)**:
     - Digunakan untuk transaksi multi-akun kompleks (misal: 1 akun Debit dengan beberapa akun Kredit, potongan biaya administrasi, atau split termin vendor).
     - Dilengkapi validasi ganda interaktif: Tombol simpan otomatis dinonaktifkan (disabled) jika total Debit &ne; Kredit.
  3. **Mode 3: Asisten AI Google Gemini (Natural Language Journaling)**:
     - Pengguna cukup mengetik instruksi bahasa Indonesia santai (misal: *"Beli 2 rim kertas HVS & isi tinta printer 180rb tunai dari kas kecil"*).
     - Melalui integrasi Google Gemini API (`gemini-1.5-flash`), sistem menyuntikkan daftar Bagan Akun (COA) aktif perusahaan sebagai konteks, mengenali nominal, intent, serta memetakan Akun Debit (*Beban Perlengkapan Kantor*) dan Akun Kredit (*Kas Kecil*) secara instan ke form transaksi.
  4. **Proteksi Database Transaction (ACID)**:
     - Seluruh proses penyimpanan dibungkus dalam blok Database Transaction. Jika salah satu baris gagal disimpan atau jaringan terputus, seluruh transaksi otomatis dibatalkan (*rollback*) tanpa merusak buku jurnal.
  5. **Kolom Tag Proyek / Cabang**: Memilih label proyek (contoh: `🏷️ lokatara`) agar transaksi memiliki dimensi analitik mandiri untuk saringan Laba Rugi per proyek.
  6. **Kolom Kontak (Pelanggan / Vendor)**: Mengaitkan mutasi kas dengan mitra bisnis untuk pembukuan buku pembantu piutang/hutang dan jejak audit.

#### Submenu 2.2: Riwayat Transaksi (`/transactions/history`)
* **Tujuan**: Log histori seluruh mutasi transaksi yang tersimpan di sistem.
* **Fitur Utama**:
  - Filter multi-kriteria: Berdasarkan Kata Kunci, Jenis Transaksi, **Tag Proyek**, dan Rentang Tanggal.
  - Tampilan Badge Tag Proyek berwarna untuk memudahkan pemindaian visual sekilas.
  - **Hapus Transaksi Sinkron**: Menghapus transaksi otomatis menghapus ayat jurnal (`journal_entries` dan `journal_items`) terkait demi menjaga integritas data agar neraca tidak timpang.
  - **Mode Kasir Terisolasi**: Kasir hanya melihat transaksi yang diinput oleh akunnya sendiri.

---

### MENU 3: MASTER DATA, TAG PROYEK & TUTUP BUKU

#### Submenu 3.1: Bagan Akun (Chart of Accounts / COA) (`/master/accounts`)
* **Tujuan**: Daftar seluruh rekening penampung transaksi keuangan perusahaan yang tersusun dengan nomor kode terstruktur 5 digit baku:
  1. `1-xxxxx`: **Harta (Aset)** -> Kas, Bank, Piutang, Persediaan, Aktiva Tetap.
  2. `2-xxxxx`: **Kewajiban (Liabilitas)** -> Hutang Usaha, Hutang Gaji, Hutang Pajak.
  3. `3-xxxxx`: **Modal (Ekuitas)** -> Modal Pemilik, Modal Disetor, Laba Ditahan.
  4. `4-xxxxx`: **Pendapatan (Revenue)** -> Pendapatan Penjualan, Jasa Konsultasi.
  5. `6-xxxxx` / `8-xxxxx`: **Beban (Expenses)** -> Biaya Gaji, Listrik, Sewa, Iklan, Perlengkapan.
* **Fitur**: Input saldo awal, aktivasi/nonaktif akun, penentuan posisi saldo normal (Debit/Kredit).

#### Submenu 3.2: Tag / Label Proyek & Cabang (`/master/tags`)
* **Tujuan**: Mengelompokkan transaksi secara multidimensi tanpa merusak atau membengkakkan struktur COA.
* **Analisis COA vs Tag Proyek**:
  - Bagan Akun (COA) adalah standar baku akuntansi yang harus ramping. Jika setiap ada proyek baru kita menambah akun baru di COA (misal: "Beban Bensin Proyek A", "Beban Bensin Proyek B"), COA akan membengkak ratusan baris dan menyulitkan audit.
  - **Dengan Tag Proyek**: COA tetap rapi dan bersih. Manajemen cukup menempelkan Tag (contoh: `🏷️ lokatara`), lalu Laporan Laba Rugi per proyek dapat disaring mandiri.

#### Submenu 3.3: Tutup Buku Periode (`/closing`)
* **Tujuan**: Menutup siklus akuntansi bulanan atau tahunan secara resmi demi integritas audit dan kepatuhan perpajakan.
* **Mekanisme Kerja Otomatis**:
  1. **Mengenolkan Akun Nominal**: Menghitung seluruh akun Pendapatan dan Beban pada periode berjalan, lalu meresetnya menjadi nol untuk menyambut periode baru.
  2. **Pindah ke Laba Ditahan**: Selisih laba/rugi bersih otomatis dipindahkan ke akun permanen **Laba Ditahan (Retained Earnings)** di kelompok Ekuitas Modal.
  3. **Audit Data Locking (Penguncian Data)**: Seluruh transaksi sebelum tanggal tutup buku dikunci total (*read-only*). Staf maupun kasir tidak dapat mengubah, menambah, atau menghapus transaksi historis lampau yang telah disahkan.

#### Submenu 3.4: Pelanggan & Vendor (Kontak) (`/master/contacts`)
* **Tujuan**: Direktori rekanan bisnis terpadu (Pelanggan, Pemasok, Karyawan) untuk jejak buku pembantu piutang dan hutang.

#### Submenu 3.5: Metode Pembayaran (`/master/payment-methods`)
* **Tujuan**: Menghubungkan media bayar riil operasional (Tunai Kasir, QRIS, Transfer BCA/Mandiri) ke nomor akun kas/bank yang tepat.

#### Submenu 3.6: Master Pajak (`/master/taxes`)
* **Tujuan**: Mengatur tarif perpajakan resmi (PPN 11%, PPh 21, PPh 23) yang terhubung otomatis dengan pos hutang/piutang pajak.

#### Submenu 3.7: Modul Aset Tetap & Depresiasi (`/assets`)
* **Tujuan**: Mengelola aktiva berwujud berumur lebih dari 1 tahun (Mesin, Kendaraan Operasional, Laptop, Gedung, Tanah).
* **Fitur**:
  - **Upload Foto & Preview Lightbox**: Menyimpan bukti fisik aset untuk keperluan audit fisik.
  - **Depresiasi Otomatis**: Menghitung penyusutan dengan metode *Garis Lurus (Straight Line)* dan *Saldo Menurun (Declining Balance)* berdasarkan masa manfaat dan nilai residu.
  - **Nilai Buku Bersih**: Biaya Perolehan dikurangi Akumulasi Penyusutan dihitung otomatis tanpa kalkulator manual.
  - **Jurnal Pembelian & Penyusutan Otomatis**: Sistem otomatis membentuk ayat jurnal terkait ke pos beban depresiasi dan akumulasi penyusutan.

---

### MENU 4: MODUL 7 LAPORAN KEUANGAN LENGKAP (STANDAR SAK EMKM / PSAK)

#### Submenu 4.1: Laporan Jurnal Umum (`/reports/journal`)
* **Fungsi**: Buku harian historis kronologis yang mencatat seluruh ayat jurnal debit-kredit secara mendalam.
* **Fitur**: Filter rentang tanggal, filter akun, **Filter Tag Proyek**, badge status seimbang (*balanced*), ekspor Excel (.xls), serta cetak **Bukti Voucher Jurnal / Kas Masuk-Keluar** untuk arsip bukti fisik tanda tangan.

#### Submenu 4.2: Laporan Laba Rugi (Profit & Loss / Income Statement) (`/reports/profit-loss`)
* **Fungsi**: Mengukur kinerja profitabilitas perusahaan selama periode tertentu.
* **Hierarki Standar Akuntansi**:
  $$\text{Laba Kotor} = \text{Pendapatan Usaha} - \text{HPP}$$
  $$\text{Laba Operasional} = \text{Laba Kotor} - \text{Beban Operasional}$$
  $$\text{Laba Bersih} = \text{Laba Operasional} \pm \text{Pendapatan/Beban Non-Operasional} - \text{Pajak}$$
* **Fitur Kunci**: Dilengkapi **Filter Tag / Proyek** untuk mengukur profitabilitas unit usaha atau proyek mandiri (misal: proyek *lokatara*), serta format cetak resmi bergaris ganda (*double-underline*).

#### Submenu 4.3: Neraca Keuangan (Balance Sheet) (`/reports/balance-sheet`)
* **Fungsi**: Potret posisi kekayaan perusahaan per tanggal tertentu (snapshot).
* **Format**: Format Skontro formal: Sisi Kiri **Aset (Aset Lancar + Aset Tetap - Akumulasi Penyusutan)** wajib seimbang persis dengan Sisi Kanan **Kewajiban + Ekuitas (Modal Saham + Laba Ditahan + Laba Berjalan)**.

#### Submenu 4.4: Neraca Saldo (Trial Balance) (`/reports/trial-balance`)
* **Fungsi**: Lembar kerja uji verifikasi untuk memastikan total debit seluruh akun buku besar sama persis dengan total kredit (selisih nol) sebelum penyusunan laporan akhir.

#### Submenu 4.5: Buku Besar (General Ledger) (`/reports/general-ledger`)
* **Fungsi**: Kartu histori mutasi untuk 1 akun spesifik (misal Kas, Piutang Usaha, atau Hutang Bank) lengkap dengan saldo awal (*opening balance*), riwayat transaksi, dan saldo berjalan (*running balance*) real-time.

#### Submenu 4.6: Laporan Arus Kas (Cash Flow Statement) (`/reports/cash-flow`)
* **Fungsi**: Menelusuri mutasi uang kas riil terbagi atas 3 aktivitas akuntansi:
  1. *Aktivitas Operasi*: Arus kas dari penjualan produk dan pembayaran beban rutin operasional.
  2. *Aktivitas Investasi*: Pengeluaran untuk pembelian aset tetap atau penerimaan dari penjualan aset.
  3. *Aktivitas Pendanaan*: Penyetoran modal pemilik, penerimaan pinjaman bank, atau penarikan prive/dividen.

#### Submenu 4.7: Laporan Beban Operasional & Perubahan Modal (`/reports/operating-expenses`)
* **Fungsi**: Audit terperinci seluruh pos beban pengeluaran harian lengkap dengan persentase dan filter Tag Proyek untuk efisiensi biaya, serta laporan pergerakan modal pemilik.

---

### MENU 5: PENGATURAN & AKSES KARYAWAN

#### Submenu 5.1: Pengaturan Utama (`/settings/main`)
* Identitas perusahaan (Nama, Logo, Alamat, No. Telepon, Mata Uang, Zona Waktu).
* **Konfigurasi AI Google Gemini**: Memasukkan API Key Gemini untuk mengaktifkan asisten pencatatan jurnal pintar.

#### Submenu 5.2: Pemetaan Akun Default (Account Mappings) (`/settings/account_mappings`)
* Menentukan akun penampung standar: Kas Utama, Piutang Usaha, Hutang Usaha, Pendapatan Penjualan, Beban HPP, dan Akun Laba Ditahan. Ini memastikan sistem otomatisasi jurnal tidak pernah salah kamar akun.

#### Submenu 5.3: Karyawan & Hak Akses (`/settings/employees`)
* Menambah staf baru dan menetapkan wewenang (Role: Administrator, Akuntan, Kasir, Auditor).

#### Submenu 5.4: Profil & Reset Data (`/settings/profile` & `/settings/reset-data`)
* Pengaturan kata sandi akun dan fitur **Reset Data Transaksi** (berguna bagi perusahaan yang ingin menghapus seluruh data simulasi/testing sebelum mulai dipakai secara riil).

---

### MENU 6: MULTI-PERUSAHAAN (TENANT SWITCHER) (`/company/switch`)
* **Fungsi**: Memungkinkan 1 akun pengguna mengelola banyak cabang/badan usaha sekaligus (misal: "PT Berkah Abadi" dan "CV Maju Lancar"). Berpindah perusahaan hanya dengan 1 klik tanpa perlu logout.

---

### MENU 7: LANGGANAN & SUPER ADMIN SAAS

#### Submenu 7.1: Langganan Tenant (`/subscription`)
* Halaman tagihan untuk tenant/klien: Menampilkan sisa masa aktif langganan, paket yang sedang aktif (Basic, Pro, Enterprise), serta histori invoice langganan.

#### Submenu 7.2: Super Admin Platform Master (`/superadmin/dashboard`)
* Portal khusus pemilik platform SaaS:
  - Melihat grafik total tenant pengguna aktif.
  - Memverifikasi pembayaran langganan.
  - Mengatur paket dan menghentikan (*suspend*) tenant yang menunggak tagihan.

---

### MENU 8: APLIKASI MOBILE ANDROID & LOGIN GOOGLE OAUTH

#### Submenu 8.1: Otentikasi Cepat Google OAuth 2.0 (SSO)
* **Tujuan**: Masuk dan mendaftarkan tenant dalam hitungan detik tanpa mengisi form pendaftaran atau kata sandi manual.
* **Fitur**:
  - Tombol *"Masuk dengan Google"* resmi di Web dan Aplikasi Mobile Android terhubung ke OAuth 2.0 (`accounts.google.com`).
  - **Auto-Provisioning**: Pengguna baru otomatis dibuatkan profil dan akun tenant/perusahaan siap pakai.
  - **Deep Linking Mobile**: Aplikasi Android membuka browser otentikasi Google dan kembali otomatis via Deep Link membawa token REST API Sanctum.

#### Submenu 8.2: Aplikasi Mobile Android Native (React Native & Direct APK Download)
* **Tujuan**: Menghadirkan kemudahan pembukuan dan monitoring kasir di genggaman tangan.
* **Fitur**:
  - **Direct APK Download**: Tombol *"Unduh APK Android"* tersedia langsung di halaman login dan register web (`/downloads/akuntansi.apk`).
  - **Sinkronisasi Real-Time**: Transaksi yang dicatat kasir di smartphone langsung terkirim ke server dan tampil di Web Dashboard kantor tanpa jeda.
  - **Fitur Mobile**: Ringkasan KPI (Omset, Beban, Laba, Kas), catat cepat kasir (Pemasukan, Pengeluaran, Transfer), dan laporan keuangan ringkas.

---

## BAB 4: SKENARIO SIMULASI LIVE DEMO SAAT PRESENTASI

Agar presentasi Anda memukau dosen/penguji, ikuti urutan demo selama 7-10 menit berikut:

1. **Pembukaan & Tunjukkan Dashboard Web (1 Menit)**:
   - Login sebagai Administrator.
   - Buka halaman Dashboard, jelaskan 4 kartu KPI (Omset, Beban, Laba Bersih, Kas), dan grafik pendapatan.
2. **Demo Pencatatan Transaksi Cepat dengan AI (2 Menit)**:
   - Buka menu **Transaksi > Catat Transaksi**.
   - Tunjukkan fitur Asisten AI: ketik kalimat bahasa alami (misal: *"Beli ATK dan kertas printer 150rb tunai"*). Klik tombol proses AI -> form otomatis terisi Akun Beban ATK (Debit) dan Kas (Kredit).
   - Simulasikan pemilihan **Tag Proyek** (misal: pilih `🏷️ lokatara`). Klik **Simpan Transaksi**.
3. **Demo Audit Jurnal Realtime (1.5 Menit)**:
   - Masuk ke **Laporan > Jurnal Umum**.
   - Tunjukkan transaksi tadi langsung tercatat berpasangan (Double Entry) dan statusnya *Seimbang*.
   - Buka modal **Lihat Bukti Voucher Jurnal**.
4. **Demo Laporan Keuangan per Proyek (2 Menit)**:
   - Masuk ke **Laporan > Laba Rugi**.
   - Tunjukkan Laba Rugi Konsolidasi (seluruh perusahaan).
   - Ubah dropdown filter menjadi **`🏷️ lokatara`**, klik **Tampilkan** -> Tunjukkan bahwa Laba Rugi berubah menampilkan pendapatan dan pengeluaran khusus proyek lokatara tersebut.
   - Tunjukkan menu **Neraca** untuk membuktikan bahwa Aset = Kewajiban + Modal selalu seimbang.
5. **Demo Modul Aset Tetap & Tutup Buku (1 Menit)**:
   - Buka menu **Aset Tetap > Daftar Aset**.
   - Tunjukkan daftar aset, klik foto aset hingga muncul modal preview lightbox besar.
   - Jelaskan bahwa nilai buku dan akumulasi penyusutan dihitung otomatis serta jelaskan proteksi penguncian data pada fitur Tutup Buku.
6. **Demo Mobile Android & Unduh APK (1.5 Menit)**:
   - Tunjukkan tombol unduh file APK langsung di halaman login/register web.
   - Perlihatkan kemudahan Login via Google OAuth.
   - Buka aplikasi Android di smartphone, input transaksi kilat, dan perlihatkan datanya langsung tersinkronisasi realtime ke Web Dashboard kantor.
7. **Penutup (1 Menit)**:
   - Jelaskan fitur multi-cabang (Perusahaan Switcher) dan kontrol hak akses kasir terisolasi.

---
*Dokumen ini disusun untuk bahan acuan resmi presentasi dan panduan penguasaan fitur Akutansiku.*


