<?php
// File: admin/invoice.php

// Akses Publik (Tanpa Login)
session_start(); 

include '../config/database.php';

// Pastikan Timezone set ke WITA (Asia/Makassar)
date_default_timezone_set('Asia/Makassar');

// Ambil ID dari URL
$id = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : 0;

// Ambil Data Pesanan
$order = $conn->query("SELECT * FROM orders WHERE id='$id'")->fetch_assoc();

if (!$order) {
    echo "<div style='text-align:center; padding:50px; font-family:sans-serif;'>
            <h3>Data Pesanan Tidak Ditemukan</h3>
            <a href='../index.php'>Kembali ke Beranda</a>
          </div>";
    exit;
}

// KONVERSI WAKTU KE WITA
$dateObj = new DateTime($order['created_at']);
$dateObj->setTimezone(new DateTimeZone('Asia/Makassar'));

// Format Tanggal & Jam
$tgl_indo = $dateObj->format('d F Y');
$jam_indo = $dateObj->format('H:i') . ' WITA';

// Format Barcode
$invoice_no = "INV-" . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
$barcode_value = $invoice_no . " " . $dateObj->format('dmY');

// URL DOMAIN
$base_url = "https://dapurkusuma.my.id"; 
$invoice_link = $base_url . "/admin/invoice.php?id=" . $order['id'];

// Cek Admin
$isAdmin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice <?= $invoice_no ?></title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body { background-color: #525659; font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; flex-direction: column; align-items: center; padding-top: 20px; padding-bottom: 20px; color: black; }
        .invoice-paper { background-color: white; width: 100%; max-width: 210mm; min-height: 297mm; padding: 15mm; box-shadow: 0 0 20px rgba(0,0,0,0.5); position: relative; box-sizing: border-box; }
        table, th, td { border-color: #000 !important; }
        .nowrap { white-space: nowrap; }
        @media (max-width: 768px) { body { padding: 0; background-color: white; } .invoice-paper { width: 100%; max-width: 100%; min-height: auto; box-shadow: none; padding: 20px; } .no-print { width: 100%; justify-content: center; gap: 10px; flex-wrap: wrap; padding: 10px; } }
        @media print { body { background-color: white; padding: 0; } .invoice-paper { width: 100%; max-width: 100%; box-shadow: none; margin: 0; padding: 0; } .no-print { display: none !important; } }
    </style>
</head>
<body>

    <div class="no-print flex gap-3 mb-6 w-full max-w-[210mm] justify-between items-center px-4 md:px-0">
        <?php if($isAdmin): ?>
            <a href="orders.php" class="bg-gray-700 text-white px-4 py-2 rounded shadow hover:bg-gray-600 text-sm font-bold flex items-center gap-2">
                &larr; Kembali ke Admin
            </a>
        <?php else: ?>
            <a href="../index.php" class="bg-gray-700 text-white px-4 py-2 rounded shadow hover:bg-gray-600 text-sm font-bold flex items-center gap-2">
                &larr; Ke Halaman Utama
            </a>
        <?php endif; ?>

        <button onclick="downloadPDF()" class="bg-red-600 text-white px-5 py-2 rounded shadow hover:bg-red-700 text-sm font-bold flex items-center gap-2">
            Simpan PDF
        </button>
    </div>

    <div class="invoice-paper" id="invoiceArea">
        
        <div class="flex justify-between items-start border-b-4 border-black pb-6 mb-8">
            <div>
                <img src="https://dapurkusuma.my.id/logodapurkusuma.png" alt="Logo" class="h-16 mb-2 object-contain">
                <p class="text-sm font-bold text-black uppercase">DAPUR KUSUMA BALI</p>
                <p class="text-xs text-black">Jl. Pralina Gg Semarandana No.7, Denpasar</p>
                <p class="text-xs text-black">WhatsApp: 0857-3925-3598</p>
            </div>
            <div class="text-right">
                <h1 class="text-5xl font-extrabold text-black tracking-tighter">INVOICE</h1>
                <p class="text-black font-mono text-xl font-bold mt-1">#<?= $invoice_no ?></p>
            </div>
        </div>

        <div class="flex justify-between mb-10">
            <div class="w-1/2 pr-4">
                <p class="text-xs font-bold text-black uppercase mb-1 border-b border-black inline-block pb-1">Kepada Yth:</p>
                <h3 class="text-lg font-bold text-black uppercase mt-2"><?= $order['customer_name'] ?></h3>
                <p class="text-sm text-black mt-1"><?= $order['customer_address'] ?></p>
                <p class="text-sm text-black font-mono mt-1 font-bold"><?= $order['customer_phone'] ?></p>
            </div>
            <div class="w-1/2 pl-4 text-right">
                <p class="text-xs font-bold text-black uppercase mb-1 border-b border-black inline-block pb-1">Tanggal Pesanan:</p>
                <p class="text-md font-bold text-black mt-2"><?= $tgl_indo ?></p>
                <p class="text-sm text-black"><?= $jam_indo ?></p>
            </div>
        </div>

        <table class="w-full mb-2 border-collapse border-t-2 border-b-2 border-black">
            <thead>
                <tr class="bg-gray-100 text-black text-xs uppercase tracking-wider">
                    <th class="py-3 px-4 text-left font-bold border-b border-black">Deskripsi Produk</th>
                    <th class="py-3 px-4 text-center font-bold border-b border-black">Jumlah</th>
                    <th class="py-3 px-4 text-right font-bold border-b border-black">Harga Satuan</th>
                    <th class="py-3 px-4 text-right font-bold border-b border-black">Total</th>
                </tr>
            </thead>
            <tbody class="text-black text-sm">
                <?php 
                // LOGIKA DETEKSI PRODUK BARU (JSON) vs LAMA
                if (!empty($order['order_details'])) {
                    // Jika pesanan baru
                    $items = json_decode($order['order_details'], true);
                    if(is_array($items)) {
                        foreach($items as $item): ?>
                        <tr>
                            <td class="py-4 px-4 border-b border-gray-300 font-medium"><?= $item['name'] ?></td>
                            <td class="py-4 px-4 text-center border-b border-gray-300"><?= $item['qty'] ?></td>
                            <td class="py-4 px-4 text-right border-b border-gray-300 nowrap"><?= formatRupiah($item['price']) ?></td>
                            <td class="py-4 px-4 text-right font-bold border-b border-gray-300 nowrap"><?= formatRupiah($item['subtotal']) ?></td>
                        </tr>
                        <?php endforeach;
                    }
                } else {
                    // FALLBACK UNTUK DATA LAMA
                    $price_per_item = 25000; 
                    if($order['qty_cumi'] > 0): 
                        $subtotal = $order['qty_cumi'] * $price_per_item;
                    ?>
                    <tr>
                        <td class="py-4 px-4 border-b border-gray-300 font-medium">Sambal Cumi Premium</td>
                        <td class="py-4 px-4 text-center border-b border-gray-300"><?= $order['qty_cumi'] ?></td>
                        <td class="py-4 px-4 text-right border-b border-gray-300 nowrap"><?= formatRupiah($price_per_item) ?></td>
                        <td class="py-4 px-4 text-right font-bold border-b border-gray-300 nowrap"><?= formatRupiah($subtotal) ?></td>
                    </tr>
                    <?php endif; 
                    if($order['qty_bawang'] > 0): 
                        $subtotal = $order['qty_bawang'] * $price_per_item;
                    ?>
                    <tr>
                        <td class="py-4 px-4 border-b border-gray-300 font-medium">Sambal Bawang Spesial</td>
                        <td class="py-4 px-4 text-center border-b border-gray-300"><?= $order['qty_bawang'] ?></td>
                        <td class="py-4 px-4 text-right border-b border-gray-300 nowrap"><?= formatRupiah($price_per_item) ?></td>
                        <td class="py-4 px-4 text-right font-bold border-b border-gray-300 nowrap"><?= formatRupiah($subtotal) ?></td>
                    </tr>
                    <?php endif;
                }
                ?>
            </tbody>
        </table>

        <table class="w-full mt-8">
            <tr>
                <td style="width: 50%; vertical-align: bottom; border:none !important;">
                    <svg id="barcode"></svg>
                </td>

                <td style="width: 50%; vertical-align: middle; border:none !important; text-align: right;">
                    <div class="inline-block bg-gray-100 border border-black px-4 py-2 rounded">
                        <table style="margin:0; padding:0; border:none !important; width:auto;">
                            <tr>
                                <td style="border:none !important; padding-right:15px;">
                                    <span class="text-sm font-bold text-black uppercase nowrap">TOTAL BAYAR:</span>
                                </td>
                                <td style="border:none !important;">
                                    <span class="text-lg font-extrabold text-black nowrap">
                                        <?= formatRupiah($order['total_price']) ?>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </table>

        <div class="mt-16 text-center border-t border-black pt-4">
            <p class="text-black text-sm italic font-medium">Terima kasih atas kepercayaan Anda berbelanja di Dapur Kusuma.</p>
        </div>

    </div>

    <script>
        // BARCODE GENERATOR
        JsBarcode("#barcode", "<?= $barcode_value ?>", {
            format: "CODE128",
            lineColor: "#000",
            width: 1.3,
            height: 35,
            displayValue: true,
            fontSize: 10,
            fontOptions: "bold",
            textAlign: "left",
            marginTop: 10
        });

        // DOWNLOAD PDF
        function downloadPDF() {
            const element = document.getElementById('invoiceArea');
            const opt = {
                margin:       0,
                filename:     'Invoice-<?= $invoice_no ?>.pdf',
                image:        { type: 'jpeg', quality: 1 },
                html2canvas:  { scale: 2, useCORS: true, scrollY: 0 },
                jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' }
            };
            
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>