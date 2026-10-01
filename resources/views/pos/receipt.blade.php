<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk POS - {{ $transaction->transaction_number }}</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            background: #fff;
            padding: 8px;
            max-width: 58mm;
            margin: 0 auto;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .divider {
            border-bottom: 1px dashed #000;
            margin: 6px 0;
        }
        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        .flex-between {
            display: flex;
            justify-content: space-between;
        }
        @media print {
            body {
                padding: 0;
                max-width: 100%;
            }
            @page {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            display: block;
            width: 100%;
            padding: 8px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print no-print">🖨️ Cetak Ulang Struk</button>

    <!-- Header Toko -->
    <div class="text-center">
        <div class="font-bold" style="font-size: 13px;">{{ $company->name }}</div>
        <div style="font-size: 9px;">{{ $transaction->warehouse->name ?? 'Toko Pusat' }}</div>
        <div style="font-size: 9px;">{{ $company->phone ?? '' }}</div>
    </div>

    <div class="divider"></div>

    <!-- Metadata Transaksi -->
    <div style="font-size: 10px; line-height: 1.3;">
        <div>No: {{ $transaction->transaction_number }}</div>
        <div>Tgl: {{ date('d/m/Y', strtotime($transaction->date)) }} {{ date('H:i', strtotime($transaction->time)) }}</div>
        <div>Kasir: {{ $transaction->creator->name ?? 'Kasir' }}</div>
        <div>Plg: {{ $transaction->customer->name ?? 'Umum' }}</div>
    </div>

    <div class="divider"></div>

    <!-- Rincian Item Barang -->
    <div>
        @foreach($transaction->items as $row)
            <div style="margin-bottom: 4px;">
                <div class="font-bold">{{ $row->item->name ?? '-' }}</div>
                <div class="flex-between" style="font-size: 10px;">
                    <span>{{ number_format($row->quantity, 0) }} x {{ number_format($row->unit_price, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach
    </div>

    <div class="divider"></div>

    <!-- Kalkulasi Total -->
    <div style="line-height: 1.4;">
        <div class="flex-between">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
        </div>
        @if($transaction->discount_amount > 0)
            <div class="flex-between">
                <span>Diskon:</span>
                <span>-Rp {{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
            </div>
        @endif
        @if($transaction->tax_amount > 0)
            <div class="flex-between">
                <span>PPN:</span>
                <span>Rp {{ number_format($transaction->tax_amount, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="flex-between font-bold" style="font-size: 12px; margin-top: 3px;">
            <span>TOTAL:</span>
            <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex-between" style="margin-top: 2px;">
            <span>Bayar ({{ strtoupper($transaction->payment_method) }}):</span>
            <span>Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
        </div>
        <div class="flex-between font-bold">
            <span>Kembalian:</span>
            <span>Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <!-- Footer Struk -->
    <div class="text-center" style="font-size: 9px; line-height: 1.3;">
        <div>Terima kasih atas kunjungan Anda!</div>
        <div>Barang yang dibeli tidak dapat ditukar</div>
        <div>kecuali dengan perjanjian.</div>
        <div style="margin-top: 4px; font-size: 8px;">Power by Accurate ERP V2</div>
    </div>

    <script>
        window.addEventListener('load', function() {
            window.print();
        });
    </script>
</body>
</html>
