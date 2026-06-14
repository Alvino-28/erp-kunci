<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>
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
    <h3 style="text-align:center;">Laporan Penjualan</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Qty</th>
                <th>Total</th>
                <th>User</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $totalQty = 0;
            $totalAmount = 0;
            ?>

            <?php $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
            $qty = $sale->details->sum('quantity');
            $total = $sale->total_amount;

            $totalQty += $qty;
            $totalAmount += $total;
            ?>
            <tr>
                <td><?php echo e($index + 1); ?></td>
                <td><?php echo e($sale->invoice_number); ?></td>
                <td><?php echo e($sale->sale_date?->format('d/m/Y')); ?></td>
                <td><?php echo e($sale->customer_name); ?></td>
                <td><?php echo e($qty); ?></td>
                <td>Rp <?php echo e(number_format($total, 0, ',', '.')); ?></td>
                <td><?php echo e($sale->user?->name); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Total</td>
                <td><?php echo e($totalQty); ?></td>
                <td>Rp <?php echo e(number_format($totalAmount, 0, ',', '.')); ?></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="7">Total transaksi: <?php echo e($sales->count()); ?></td>
            </tr>
        </tfoot>
    </table>
</body>

</html><?php /**PATH C:\xampp\htdocs\keydup-erp-laravel\resources\views/reports/pdf-sales.blade.php ENDPATH**/ ?>