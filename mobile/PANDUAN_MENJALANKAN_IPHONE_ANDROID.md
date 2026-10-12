# 📱 Panduan Menjalankan Aplikasi Akuntansi di iPhone & Android (2 Device)

Aplikasi mobile ini dibuat menggunakan **React Native (Expo)** dan terhubung langsung ke sistem REST API Laravel v1 yang ada di folder utama.

Dengan arsitektur ini:
- **1 Kode Program** untuk **iPhone (iOS)** dan **Android**.
- **1 Database Bersama (MySQL):** Data yang dicatat dari iPhone langsung muncul di Android, dan sebaliknya.

---

## 🚀 Langkah 1: Jalankan Server Backend Laravel

Agar kedua HP (iPhone & Android) bisa mengakses server di komputer/laptop Anda:

1. Buka PowerShell / Terminal di folder root (`e:\Xampp8.2\htdocs\akutansi`).
2. Jalankan perintah agar server Laravel bisa diakses dari perangkat luar dalam 1 WiFi:
   ```powershell
   php artisan serve --host=0.0.0.0 --port=8000
   ```
   *(PENTING: Gunakan `--host=0.0.0.0`, jangan hanya `127.0.0.1` agar HP bisa terhubung).*

3. **Pastikan Laptop dan Kedua HP Terhubung ke WiFi yang Sama.**
   - Alamat IP Laptop Anda saat ini: **`10.10.10.178`**
   - Base URL API: `http://10.10.10.178:8000/api/v1`

---

## 📲 Langkah 2: Jalankan Aplikasi React Native (Expo)

1. Buka terminal kedua (khusus untuk folder mobile):
   ```powershell
   cd e:\Xampp8.2\htdocs\akutansi\mobile
   npx expo start
   ```
2. Terminal akan menampilkan **QR Code** besar di layar laptop Anda.

---

## 📱 Langkah 3: Buka di iPhone (iOS)

1. Download aplikasi **Expo Go** dari **Apple App Store** di iPhone Anda.
2. Buka aplikasi **Kamera bawaan iPhone**.
3. Arahkan kamera ke **QR Code** yang muncul di layar laptop.
4. Klik notifikasi kuning **"Open in Expo Go"**.
5. Aplikasi Akuntansi Enterprise akan langsung terbuka di iPhone!

---

## 🤖 Langkah 4: Buka di Android

1. Download aplikasi **Expo Go** dari **Google Play Store** di HP Android Anda.
2. Buka aplikasi **Expo Go**.
3. Pilih menu **"Scan QR code"**.
4. Arahkan ke **QR Code** yang ada di layar laptop.
5. Aplikasi Akuntansi Enterprise akan langsung terbuka di Android!

---

## 🧪 Langkah 5: Uji Coba Sinkronisasi Antar-Perangkat (Live Test)

1. **Masuk ke Akun:**
   - Di iPhone: Masuk dengan akun **Admin / Owner** (`admin@dapurgemoy.com` / `password123`).
   - Di Android: Masuk dengan akun **Kasir** (`kasir@dapurgemoy.com` / `password123`) atau akun yang sama.
   *(Tersedia tombol demo 1-klik di layar Login).*

2. **Uji Transaksi dari iPhone:**
   - Buka tab **Catat (+)** di iPhone.
   - Pilih **Kas Masuk**, masukkan nominal (misal: Rp 250.000).
   - Simpan transaksi.

3. **Periksa di Android:**
   - Di Android, buka tab **Dashboard** atau **Transaksi**.
   - **Tarik layar ke bawah (Pull-to-Refresh)** untuk memperbarui data.
   - Transaksi Rp 250.000 yang baru saja dicatat di iPhone langsung tampil di Android secara *real-time*!

---

## ⚙️ Fitur Tambahan & Konfigurasi Server

- Jika IP laptop berubah (misal berpindah jaringan WiFi):
  1. Klik tombol **Setelan Server (ikon chip / gir)** di sudut kanan atas atau di layar login.
  2. Masukkan alamat IP baru (misal `http://192.168.1.50:8000/api/v1`).
  3. Tekan **"Tes Sambungan"** untuk memastikan koneksi aktif, lalu tekan **"Simpan"**.
- Jika backend nantinya di-upload ke online hosting/VPS (misal `https://api.akuntansi-anda.com/api/v1`), cukup ubah URL tersebut di aplikasi agar HP bisa digunakan dari luar rumah menggunakan paket data/internet seluler.
