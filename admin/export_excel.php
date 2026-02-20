<?php
// File: admin/export_excel.php
include 'auth.php';
include '../config/database.php';

// Nama File Output
$filename = "Laporan_Penjualan_DapurKusuma_" . date('Ymd') . ".xls";

// Header agar browser mengenali ini sebagai file Excel
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Ambil Data Pesanan
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<table border="1">
    <thead>
        <tr style="background-color: #f1f1f1; font-weight: bold;">
            <th>No</th>
            <th>Tanggal</th>
            <th>ID Pesanan</th>
            <th>Pelanggan</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Detail Item</th>
            <th>Status</th>
            <th>Total Modal (Rp)</th>
            <th>Total Keuntungan (Rp)</th>
            <th>Total Omset (Rp)</th>
        </tr>
    </thead>
    <tbody>
        <?php 
        $no = 1;
        while($row = $orders->fetch_assoc()): 
            $modal = $row['total_price'] - $row['profit'];
            
            // Format Item
            $items_text = "";
            if (!empty($row['order_details'])) {
                $items = json_decode($row['order_details'], true);
                if(is_array($items)){
                    foreach($items as $item) {
                        $items_text .= $item['name'] . " (" . $item['qty'] . "), ";
                    }
                }
            } else {
                if($row['qty_cumi'] > 0) $items_text .= "Cumi (" . $row['qty_cumi'] . "), "; 
                if($row['qty_bawang'] > 0) $items_text .= "Bawang (" . $row['qty_bawang'] . "), ";
            }
        ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['created_at'] ?></td>
            <td>'<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></td> <td><?= $row['customer_name'] ?></td>
            <td>'<?= $row['customer_phone'] ?></td>
            <td><?= $row['customer_address'] ?></td>
            <td><?= rtrim($items_text, ", ") ?></td>
            <td><?= $row['status'] ?></td>
            <td><?= $modal ?></td>
            <td><?= $row['profit'] ?></td>
            <td><?= $row['total_price'] ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>