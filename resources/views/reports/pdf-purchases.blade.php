<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        tfoot td {
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }
    </style>
</head>

<body>
    <h3 style="text-align:center;">Laporan Pembelian</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No Pembelian</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Qty</th>
                <th>Total</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            @php
            $totalQty = 0;
            $totalAmount = 0;
            @endphp

            @foreach($purchases as $index => $purchase)
            @php
            $qty = $purchase->details->sum('quantity');
            $total = $purchase->total_amount;

            $totalQty += $qty;
            $totalAmount += $total;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $purchase->purchase_number }}</td>
                <td>{{ $purchase->purchase_date?->format('d/m/Y') }}</td>
                <td>{{ $purchase->supplier?->name }}</td>
                <td>{{ $qty }}</td>
                <td>Rp {{ number_format($total, 0, ',', '.') }}</td>
                <td>{{ $purchase->user?->name }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total</td>
                <td>{{ $totalQty }}</td>
                <td>Rp {{ number_format($totalAmount, 0, ',', '.') }}</td>
                <td></td>
            </tr>
            <tr>
                <td colspan="7">Total transaksi: {{ $purchases->count() }}</td>
            </tr>
        </tfoot>
    </table>
</body>

</html>