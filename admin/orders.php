<?php
// File: admin/orders.php
include 'auth.php';
include '../config/database.php';

// --- LOGIKA UPDATE STATUS & KIRIM INVOICE WA ---
if (isset($_POST['update_status'])) {
    $id = $_POST['order_id'];
    $status = $_POST['status'];
    
    // 1. Update status
    $conn->query("UPDATE orders SET status='$status' WHERE id='$id'");
    
    // 2. Cek Jika Status "Selesai", Siapkan Link WA
    if ($status == 'Selesai') {
        $orderData = $conn->query("SELECT * FROM orders WHERE id='$id'")->fetch_assoc();
        $phone = $orderData['customer_phone'];
        $name = $orderData['customer_name'];
        $invoiceUrl = "https://dapurkusuma.my.id/admin/invoice.php?id=$id";
        
        $msg  = "Halo Kak *$name*, pesanan Anda di Dapur Kusuma telah *SELESAI* diproses. ✅\n\n";
        $msg .= "Terima kasih! Berikut Invoice digital Anda:\n$invoiceUrl\n\n";
        $msg .= "Ditunggu pesanan selanjutnya! 🙏🌶️";
        
        $waUrl = "https://wa.me/$phone?text=" . urlencode($msg);
        
        echo "<script>window.open('$waUrl', '_blank'); alert('Status Selesai! Mengarahkan ke WhatsApp...'); window.location='orders.php';</script>";
    } else {
        echo "<script>alert('Status diperbarui!'); window.location='orders.php';</script>";
    }
}

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM orders WHERE id='{$_GET['delete']}'");
    header("Location: orders.php");
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Pesanan - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <?php include 'layout_sidebar.php'; ?>
    <main class="md:ml-64 p-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="text-3xl font-bold text-gray-800">Manajemen Pesanan</h2>
            
            <div class="flex gap-2">
                <a href="export_excel.php" target="_blank" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded shadow flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Unduh Excel
                </a>
                <a href="report_pdf.php" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded shadow flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    Unduh PDF
                </a>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left whitespace-nowrap">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="p-4">Tanggal</th>
                            <th class="p-4">Pelanggan</th>
                            <th class="p-4">Detail Produk</th>
                            <th class="p-4">Modal</th>
                            <th class="p-4">Untung</th>
                            <th class="p-4">Total Omset</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php while($row = $orders->fetch_assoc()): 
                            // HITUNG MODAL DAN PROFIT DI SINI
                            $modal = $row['total_price'] - $row['profit'];
                            $profit = $row['profit'];
                        ?>
                        <tr class="hover:bg-gray-50 transition">
                            <td class="p-4 text-sm text-gray-600">
                                <?= formatTanggal($row['created_at']) ?>
                                <div class="text-xs text-gray-400 mt-1">#INV-<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></div>
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-gray-800"><?= $row['customer_name'] ?></div>
                                <div class="text-xs text-green-600 bg-green-100 px-2 py-1 rounded inline-block mt-1"><?= $row['customer_phone'] ?></div>
                            </td>
                            <td class="p-4 text-sm">
                                <?php 
                                if (!empty($row['order_details'])) {
                                    $items = json_decode($row['order_details'], true);
                                    if(is_array($items)){
                                        foreach($items as $item) {
                                            echo "<div class='text-gray-700'>• {$item['name']}: <b>{$item['qty']}</b></div>";
                                        }
                                    }
                                } else {
                                    if($row['qty_cumi'] > 0) echo "<div class='text-gray-700'>• Cumi: <b>{$row['qty_cumi']}</b></div>"; 
                                    if($row['qty_bawang'] > 0) echo "<div class='text-gray-700'>• Bawang: <b>{$row['qty_bawang']}</b></div>";
                                }
                                ?>
                            </td>
                            
                            <td class="p-4 text-gray-500 font-mono text-xs">
                                <?= formatRupiah($modal) ?>
                            </td>
                            <td class="p-4 text-green-600 font-bold font-mono text-sm">
                                +<?= formatRupiah($profit) ?>
                            </td>
                            <td class="p-4 font-bold text-gray-800 text-lg">
                                <?= formatRupiah($row['total_price']) ?>
                            </td>

                            <td class="p-4">
                                <form method="POST">
                                    <input type="hidden" name="update_status" value="1">
                                    <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                    <select name="status" onchange="this.form.submit()" class="text-sm border rounded px-2 py-1 font-bold cursor-pointer <?= $row['status'] == 'Selesai' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' ?>">
                                        <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>⏳ Pending</option>
                                        <option value="Diproses" <?= $row['status'] == 'Diproses' ? 'selected' : '' ?>>⚙️ Diproses</option>
                                        <option value="Dikirim" <?= $row['status'] == 'Dikirim' ? 'selected' : '' ?>>🚚 Dikirim</option>
                                        <option value="Selesai" <?= $row['status'] == 'Selesai' ? 'selected' : '' ?>>✅ Selesai</option>
                                    </select>
                                </form>
                            </td>
                            <td class="p-4 text-center flex justify-center gap-2">
                                <a href="invoice.php?id=<?= $row['id'] ?>" target="_blank" class="bg-gray-700 text-white p-2 rounded hover:bg-gray-900" title="Cetak Invoice">🖨️</a>
                                <a href="orders.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus pesanan ini permanen?')" class="bg-red-500 text-white p-2 rounded hover:bg-red-600" title="Hapus">🗑️</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>