<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan PDF</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 10px;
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
    <h3 style="text-align:center;">
        @if(isset($items)) Laporan Stok
        @elseif(isset($purchases)) Laporan Pembelian
        @elseif(isset($sales)) Laporan Penjualan
        @endif
    </h3>

    <table>
        <thead>
            @if(isset($items))
            <tr>
                <th>No</th>
                <th>ID Item</th>
                <th>Kategori</th>
                <th>Sub Kategori</th>
                <th>Jenis Barang</th>
                <th>Supplier</th>
                <th>Status</th>
                <th>Stok Awal</th>
                <th>Jumlah Diterima</th>
                <th>Jumlah Duplikat</th>
                <th>Stok Akhir</th>
                <th>Harga per Unit</th>
                <th>Total Harga Unit</th>
                <th>Hasil Perkalian Stok Awal</th>
                <th>Hasil Perkalian Stok Terpakai</th>
                <th>Hasil Perkalian Stok Akhir</th>
            </tr>
            @elseif(isset($purchases))
            <tr>
                <th>No</th>
                <th>No Pembelian</th>
                <th>Tanggal</th>
                <th>Supplier</th>
                <th>Qty</th>
                <th>Total</th>
                <th>User</th>
            </tr>
            @elseif(isset($sales))
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Qty</th>
                <th>Total</th>
                <th>User</th>
            </tr>
            @endif
        </thead>
        <tbody>
            @php
            $totalQty = 0;
            $totalAmount = 0;
            @endphp

            @if(isset($items))
            @php
            $totalOpening = $totalReceived = $totalDuplicate = $totalEnding = 0;
            $totalPriceUnit = $totalOpeningValue = $totalUsedValue = $totalEndingValue = 0;
            @endphp

            @foreach($items as $index => $item)
            @php
            $opening = (int) ($item->inventory?->opening_stock ?? $item->initial_stock);
            $received = (int) ($item->inventory?->received_qty ?? 0);
            $duplicate = (int) ($item->inventory?->duplicate_qty ?? 0);
            $ending = $opening + $received - $duplicate;
            $price = (float) ($item->purchase_price ?? 0);

            $totalUnit = $price * $received;
            $openingValue = ($opening + $received) * $price;
            $usedValue = $duplicate * $price;
            $endingValue = $ending * $price;

            $totalOpening += $opening;
            $totalReceived += $received;
            $totalDuplicate += $duplicate;
            $totalEnding += $ending;
            $totalPriceUnit += $totalUnit;
            $totalOpeningValue += $openingValue;
            $totalUsedValue += $usedValue;
            $totalEndingValue += $endingValue;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->item_code }}</td>
                <td class="text-left">{{ $item->category?->name }}</td>
                <td class="text-left">{{ $item->subCategory?->name }}</td>
                <td class="text-left">{{ $item->item_type }}</td>
                <td class="text-left">{{ $item->supplier?->name }}</td>
                <td>{{ $item->status }}</td>
                <td>{{ $opening }}</td>
                <td>{{ $received }}</td>
                <td>{{ $duplicate }}</td>
                <td>{{ $ending }}</td>
                <td>{{ number_format($price,0,',','.') }}</td>
                <td>{{ number_format($totalUnit,0,',','.') }}</td>
                <td>{{ number_format($openingValue,0,',','.') }}</td>
                <td>{{ number_format($usedValue,0,',','.') }}</td>
                <td>{{ number_format($endingValue,0,',','.') }}</td>
            </tr>
            @endforeach
            @elseif(isset($purchases))
            @foreach($purchases as $index => $purchase)
            @php
            $qty = $purchase->details->sum('quantity');
            $amount = $purchase->total_amount;
            $totalQty += $qty;
            $totalAmount += $amount;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $purchase->purchase_number }}</td>
                <td>{{ $purchase->purchase_date?->format('d/m/Y') }}</td>
                <td>{{ $purchase->supplier?->name }}</td>
                <td>{{ $qty }}</td>
                <td>Rp {{ number_format($amount,0,',','.') }}</td>
                <td>{{ $purchase->user?->name }}</td>
            </tr>
            @endforeach
            @elseif(isset($sales))
            @foreach($sales as $index => $sale)
            @php
            $qty = $sale->details->sum('quantity');
            $amount = $sale->total_amount;
            $totalQty += $qty;
            $totalAmount += $amount;
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $sale->invoice_number }}</td>
                <td>{{ $sale->sale_date?->format('d/m/Y') }}</td>
                <td>{{ $sale->customer_name }}</td>
                <td>{{ $qty }}</td>
                <td>Rp {{ number_format($amount,0,',','.') }}</td>
                <td>{{ $sale->user?->name }}</td>
            </tr>
            @endforeach
            @endif
        </tbody>
        <tfoot>
            @if(isset($items))
            <tr>
                <td colspan="7">TOTAL</td>
                <td>{{ $totalOpening }}</td>
                <td>{{ $totalReceived }}</td>
                <td>{{ $totalDuplicate }}</td>
                <td>{{ $totalEnding }}</td>
                <td></td>
                <td>{{ number_format($totalPriceUnit,0,',','.') }}</td>
                <td>{{ number_format($totalOpeningValue,0,',','.') }}</td>
                <td>{{ number_format($totalUsedValue,0,',','.') }}</td>
                <td>{{ number_format($totalEndingValue,0,',','.') }}</td>
            </tr>
            <tr>
                <td colspan="16">Total Item: {{ $items->count() }}</td>
            </tr>
            @elseif(isset($purchases) || isset($sales))
            <tr>
                <td colspan="4">Total</td>
                <td>{{ $totalQty }}</td>
                <td>Rp {{ number_format($totalAmount,0,',','.') }}</td>
                <td></td>
            </tr>
            @endif
        </tfoot>
    </table>
</body>

</html>