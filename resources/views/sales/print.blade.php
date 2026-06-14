<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #111827; }
        .head { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <div class="head">
        <h2>Nota Penjualan</h2>
        <p>No: {{ $sale->invoice_number }}</p>
        <p>Tanggal: {{ $sale->sale_date?->format('d/m/Y') }}</p>
        <p>Customer: {{ $sale->customer_name ?? '-' }}</p>
    </div>
    <table>
        <thead><tr><th>Item</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($sale->details as $detail)
                <tr>
                    <td>{{ $detail->item?->name }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td>{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <h3 style="text-align:right; margin-top:16px;">Total: Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</h3>
</body>
</html>
