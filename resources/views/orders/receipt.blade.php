<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan - A2N SHOES</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: #111;
        }
        .receipt {
            max-width: 320px;
            width: 100%;
            margin: 0 auto;
            padding: 12px;
            background: #ffffff;
            color: #111;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .text-left {
            text-align: left;
        }
        .mb-2 { margin-bottom: 0.25rem; }
        .mb-4 { margin-bottom: 0.5rem; }
        .mb-6 { margin-bottom: 0.75rem; }
        .pt-4 { padding-top: 0.5rem; }
        .pb-4 { padding-bottom: 0.5rem; }
        .px-4 { padding-left: 0.5rem; padding-right: 0.5rem; }
        .py-4 { padding-top: 0.5rem; padding-bottom: 0.5rem; }
        .border-t { border-top: 1px dashed #ccc; }
        .border-b { border-bottom: 1px dashed #ccc; }
        .border { border: 1px solid #eee; }
        .font-bold { font-weight: 700; }
        .font-semibold { font-weight: 600; }
        .text-sm { font-size: 0.75rem; }
        .text-xs { font-size: 0.65rem; }
        .text-lg { font-size: 0.95rem; }
        .uppercase { text-transform: uppercase; letter-spacing: 0.05em; }
        .w-full { width: 100%; }
        .grid { display: grid; gap: 0.5rem; }
        .grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .gap-4 { gap: 0.75rem; }
        .gap-6 { gap: 1rem; }
        .border-slate-300 { border-color: #d1d5db; }
        .border-slate-200 { border-color: #e5e7eb; }
        .text-slate-600 { color: #555; }
        .text-slate-900 { color: #111; }
        .bg-white { background: #ffffff; }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            padding: 0.35rem 0.25rem;
            vertical-align: top;
        }
        th {
            font-weight: 600;
            border-bottom: 1px dashed #ccc;
        }
        tr > td {
            border-bottom: 1px dashed #eee;
        }
        .item-name { font-size: 0.75rem; }
        .item-meta { font-size: 0.65rem; color: #555; }
        .total-line { font-size: 0.9rem; }
        .subtitle { font-size: 0.75rem; font-weight: 700; }
        .note { font-size: 0.65rem; }
        @media print {
            body {
                background: white;
                margin: 0;
                color: #111;
            }
            .receipt {
                box-shadow: none;
                margin: 0;
                padding: 0.5rem;
                max-width: 320px;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="text-center mb-4">
            <h1 class="font-bold text-lg mb-1">A2N SHOES</h1>
            <p class="text-sm text-slate-600 mb-1">Jl. Contoh No. 123</p>
            <p class="text-sm text-slate-600 mb-1">Telp: (021) 12345678</p>
            <p class="text-sm text-slate-600">info@a2nshoes.com</p>
        </div>

        <div class="border-t border-b py-3 mb-4">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="item-name"><strong>No. Pesanan:</strong> #{{ $order->id }}</p>
                    <p class="item-meta">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <p class="item-name"><strong>Pembeli:</strong> {{ $order->user->name }}</p>
                    <p class="item-meta">{{ ucfirst($order->status) }}</p>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <h2 class="subtitle mb-2">Detail Pesanan</h2>
            <table>
                <thead>
                    <tr>
                        <th class="text-left">Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <p class="item-name">{{ $item->shoe->name }}</p>
                                <p class="item-meta">{{ $item->shoe->brand }} • {{ $item->shoe->type }}</p>
                                @if($item->variant_name)
                                    <p class="item-meta">Varian: {{ $item->variant_name }}</p>
                                @endif
                                @if($item->variant_size)
                                    <p class="item-meta">Ukuran: {{ $item->variant_size }}</p>
                                @endif
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-right">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="border-t pt-3 mb-4">
            <div class="text-right total-line">
                Total: Rp {{ number_format($order->total, 0, ',', '.') }}
            </div>
        </div>

        <div class="mb-4 text-sm">
            <p class="subtitle mb-1">Informasi Pengiriman</p>
            <p class="item-meta">{{ $order->shipping_address }}</p>
            <p class="item-meta">Telp: {{ $order->customer_phone }}</p>
            <p class="item-meta">Metode Pembayaran: {{ $order->payment_method_label }}</p>
        </div>

        <div class="text-center note border-t pt-3">
            <p>Terima kasih atas pembelian Anda!</p>
            <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
            <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>