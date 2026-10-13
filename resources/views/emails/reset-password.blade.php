<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Kata Sandi Akun</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            color: #334155;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 580px;
            margin: 30px auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }

        .header {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            padding: 32px 30px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .header p {
            margin: 6px 0 0;
            color: #94a3b8;
            font-size: 13px;
        }

        .body {
            padding: 32px 30px;
            line-height: 1.6;
        }

        .greeting {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 12px;
        }

        .text {
            font-size: 14px;
            color: #475569;
            margin-bottom: 24px;
        }

        .token-card {
            background: #f8fafc;
            border: 2px dashed #cbd5e1;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin: 24px 0;
        }

        .token-title {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .token-code {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 6px;
            color: #2563eb;
            font-family: 'Courier New', Courier, monospace;
            padding: 6px 12px;
            display: inline-block;
        }

        .token-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 6px;
        }

        .btn-container {
            text-align: center;
            margin: 28px 0;
        }

        .btn {
            display: inline-block;
            background: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 32px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.25);
        }

        .divider {
            height: 1px;
            background: #e2e8f0;
            margin: 28px 0;
        }

        .note-box {
            background: #fffbeb;
            border-left: 4px solid #f59e0b;
            padding: 12px 16px;
            border-radius: 0 8px 8px 0;
            font-size: 12px;
            color: #b45309;
            margin-bottom: 20px;
        }

        .url-text {
            font-size: 11px;
            color: #64748b;
            word-break: break-all;
        }

        .footer {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px 30px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }
    </style>
</head>

<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Akuntansiku</h1>
            <p>Sistem Pembukuan & Keuangan Terintegrasi</p>
        </div>

        <!-- Content -->
        <div class="body">
            <div class="greeting">Halo, {{ $user->name }}!</div>
            <p class="text">
                Kami menerima permintaan untuk mereset kata sandi akun Anda yang terdaftar dengan email
                <strong>{{ $user->email }}</strong>.
            </p>

            <!-- Box Kode OTP / Verifikasi untuk Mobile / Android -->
            <div class="token-card">
                <div class="token-title">Kode Verifikasi Aplikasi Android / Mobile</div>
                <div class="token-code">{{ $token }}</div>
                <div class="token-hint">Masukkan kode 6 digit di atas pada layar Lupa Password di aplikasi.</div>
            </div>

            <!-- Tombol Reset Langsung di Web Browser -->
            <div class="btn-container">
                <a href="{{ $resetUrl }}" class="btn">
                    Reset Kata Sandi via Web &rarr;
                </a>
            </div>

            <div class="note-box">
                ⏰ <strong>Perhatian:</strong> Kode verifikasi dan tautan di atas hanya berlaku selama
                <strong>{{ $expireMinutes }} menit</strong> sejak email ini dikirim.
            </div>

            <p class="text" style="font-size: 12px; margin-bottom: 8px;">
                Jika tombol di atas tidak dapat diklik, salin dan buka tautan berikut di browser Anda:
            </p>
            <p class="url-text">{{ $resetUrl }}</p>

            <div class="divider"></div>

            <p class="text" style="font-size: 12px; color: #64748b; margin-bottom: 0;">
                🔒 <strong>Bukan Anda yang meminta?</strong> Jangan khawatir, kata sandi Anda belum diubah. Anda dapat
                mengabaikan email ini dan akun Anda tetap aman terlindungi.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name', 'Akuntansiku') }}. Hak Cipta Dilindungi.
        </div>
    </div>
</body>

</html>