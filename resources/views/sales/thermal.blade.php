<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk #{{ $sale->invoice_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Courier New', Courier, monospace;
        }
        body {
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            padding: 20px 10px;
        }
        .receipt {
            background: #fff;
            width: 100%;
            max-width: 320px; /* Cocok untuk thermal 58mm & 80mm */
            padding: 15px 12px;
            font-size: 11px;
            line-height: 1.4;
            color: #000;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .flex {
            display: flex;
            justify-content: space-between;
        }
        .item-row {
            margin-bottom: 5px;
        }
        .btn-print {
            display: block;
            width: 100%;
            padding: 8px;
            background: #0f172a;
            color: #fff;
            text-align: center;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
            border-radius: 6px;
            margin-bottom: 12px;
            cursor: pointer;
            border: none;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .receipt {
                max-width: 100%;
                box-shadow: none;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>

    <div class="receipt">
        <div class="no-print">
            <button onclick="window.print()" class="btn-print">🖨️ Cetak Struk (Print)</button>
        </div>

        <!-- Header Toko -->
        <div class="text-center">
            <h2 style="font-size: 14px; font-weight: 900; text-transform: uppercase;">{{ $company->name }}</h2>
            @if($company->address)
                <p style="font-size: 10px;">{{ $company->address }}</p>
            @endif
            @if($company->phone)
                <p style="font-size: 10px;">Telp: {{ $company->phone }}</p>
            @endif
        </div>

        <div class="divider"></div>

        <!-- Info Transaksi -->
        <div>
            <div class="flex">
                <span>No. Inv:</span>
                <span class="font-bold">{{ $sale->invoice_number }}</span>
            </div>
            <div class="flex">
                <span>Tanggal:</span>
                <span>{{ $sale->date->format('d/m/Y') }} {{ substr($sale->time, 0, 5) }}</span>
            </div>
            <div class="flex">
                <span>Pelanggan:</span>
                <span>{{ $sale->contact ? $sale->contact->name : 'Umum' }}</span>
            </div>
            @if($sale->creator)
            <div class="flex">
                <span>Kasir:</span>
                <span>{{ $sale->creator->name }}</span>
            </div>
            @endif
        </div>

        <div class="divider"></div>

        <!-- Daftar Item -->
        <div>
            @foreach($sale->items as $item)
            <div class="item-row">
                <div class="font-bold">{{ $item->product_name }}</div>
                <div class="flex">
                    <span>{{ number_format($item->quantity, 0, ',', '.') }} x {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    <span class="font-bold">{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="divider"></div>

        <!-- Rincian Total -->
        <div style="font-size: 11px;">
            <div class="flex">
                <span>Subtotal:</span>
                <span>Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</span>
            </div>
            @if($sale->discount_amount > 0)
            <div class="flex">
                <span>Diskon:</span>
                <span>-Rp {{ number_format($sale->discount_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($sale->tax_amount > 0)
            <div class="flex">
                <span>Pajak (PPN):</span>
                <span>+Rp {{ number_format($sale->tax_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="flex font-bold" style="font-size: 13px; margin: 4px 0;">
                <span>TOTAL:</span>
                <span>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex">
                <span>Bayar ({{ strtoupper($sale->payment_type) }}):</span>
                <span>Rp {{ number_format($sale->paid_amount, 0, ',', '.') }}</span>
            </div>
            @if($sale->change_amount > 0)
            <div class="flex font-bold">
                <span>Kembalian:</span>
                <span>Rp {{ number_format($sale->change_amount, 0, ',', '.') }}</span>
            </div>
            @endif
            @if($sale->payment_status !== 'paid')
            <div class="flex font-bold" style="color: red;">
                <span>Sisa Piutang:</span>
                <span>Rp {{ number_format($sale->remaining_amount, 0, ',', '.') }}</span>
            </div>
            @endif
        </div>

        <div class="divider"></div>

        <!-- Footer -->
        <div class="text-center" style="font-size: 10px; margin-top: 8px;">
            <p class="font-bold">TERIMA KASIH</p>
            <p>Atas Kunjungan & Pembelian Anda</p>
            <p style="margin-top: 5px; color: #666;">-- Struk Resmi Pembayaran --</p>
        </div>
    </div>

    <script>
        // Otomatis muncul popup print saat halaman dimuat
        window.addEventListener('load', () => {
            window.print();
        });
    </script>
</body>
</html>

