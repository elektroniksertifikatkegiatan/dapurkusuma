<?php
// File: admin/report_pdf.php
include 'auth.php';
include '../config/database.php';

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan PDF</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { background: #525659; font-family: sans-serif; padding: 20px; }
        #reportArea { background: white; padding: 30px; max-width: 297mm; margin: 0 auto; min-height: 210mm; }
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th, td { border: 1px solid #000; padding: 5px; }
        th { background-color: #ddd; text-align: center; font-weight: bold; }
        .no-print { display: flex; justify-content: center; margin-bottom: 20px; gap: 10px; }
    </style>
</head>
<body>

    <div class="no-print">
        <a href="orders.php" class="bg-gray-600 text-white px-4 py-2 rounded font-bold">Kembali</a>
        <button onclick="downloadPDF()" class="bg-red-600 text-white px-4 py-2 rounded font-bold shadow">Download PDF</button>
    </div>

    <div id="reportArea">
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold uppercase">Laporan Penjualan Dapur Kusuma</h2>
            <p class="text-sm text-gray-500">Tanggal Cetak: <?= date('d F Y H:i') ?></p>
        </div>

        <table>
            <thead>
                <tr>
                    <th width="3%">No</th>
                    <th width="10%">Tanggal</th>
                    <th width="12%">Pelanggan</th>
                    <th width="25%">Detail Pesanan</th>
                    <th width="10%">Status</th>
                    <th width="13%">Total Modal</th>
                    <th width="13%">Total Untung</th>
                    <th width="14%">Total Omset</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1;
                $grand_modal = 0;
                $grand_profit = 0;
                $grand_total = 0;

                while($row = $orders->fetch_assoc()): 
                    $modal = $row['total_price'] - $row['profit'];
                    
                    // Hitung Grand Total
                    $grand_modal += $modal;
                    $grand_profit += $row['profit'];
                    $grand_total += $row['total_price'];
                ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= date('d/m/y', strtotime($row['created_at'])) ?></td>
                    <td>
                        <b><?= $row['customer_name'] ?></b><br>
                        <span class="text-xs text-gray-500"><?= $row['customer_phone'] ?></span>
                    </td>
                    <td>
                        <?php 
                        if (!empty($row['order_details'])) {
                            $items = json_decode($row['order_details'], true);
                            if(is_array($items)){
                                foreach($items as $item) echo "• {$item['name']} ({$item['qty']})<br>";
                            }
                        } else {
                            if($row['qty_cumi'] > 0) echo "• Cumi ({$row['qty_cumi']})<br>"; 
                            if($row['qty_bawang'] > 0) echo "• Bawang ({$row['qty_bawang']})<br>";
                        }
                        ?>
                    </td>
                    <td class="text-center"><?= $row['status'] ?></td>
                    <td class="text-right"><?= formatRupiah($modal) ?></td>
                    <td class="text-right"><?= formatRupiah($row['profit']) ?></td>
                    <td class="text-right font-bold"><?= formatRupiah($row['total_price']) ?></td>
                </tr>
                <?php endwhile; ?>
                
                <tr class="bg-gray-100 font-bold">
                    <td colspan="5" class="text-right p-2">TOTAL KESELURUHAN</td>
                    <td class="text-right"><?= formatRupiah($grand_modal) ?></td>
                    <td class="text-right"><?= formatRupiah($grand_profit) ?></td>
                    <td class="text-right"><?= formatRupiah($grand_total) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        function downloadPDF() {
            const element = document.getElementById('reportArea');
            const opt = {
                margin: 5,
                filename: 'Laporan_Penjualan_DapurKusuma.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>