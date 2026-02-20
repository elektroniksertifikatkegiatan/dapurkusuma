<?php
// File: payment.php
include 'config/database.php';

// Ambil ID pesanan dari URL
$id = isset($_GET['id']) ? $_GET['id'] : 0;

// Ambil data pesanan dari database
$query = $conn->query("SELECT * FROM orders WHERE id='$id'");
$order = $query->fetch_assoc();

if (!$order) {
    echo "<script>alert('Pesanan tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// --- LOGIKA PESAN WHATSAPP DINAMIS ---

// 1. Siapkan Header Pesan
$invoice_no = "INV-" . str_pad($order['id'], 4, '0', STR_PAD_LEFT);
$nama_pemesan = $order['customer_name'];
$total_bayar = "Rp " . number_format($order['total_price'], 0, ',', '.');
$alamat = $order['customer_address']; 

// 2. Susun Daftar Produk
$list_produk = "";

if (!empty($order['order_details'])) {
    $items = json_decode($order['order_details'], true);
    if (is_array($items)) {
        foreach ($items as $item) {
            $list_produk .= "- " . $item['name'] . ": " . $item['qty'] . " pcs\n";
        }
    }
} else {
    // Fallback data lama
    if ($order['qty_cumi'] > 0) $list_produk .= "- Sambal Cumi Premium: " . $order['qty_cumi'] . " pcs\n";
    if ($order['qty_bawang'] > 0) $list_produk .= "- Sambal Bawang Spesial: " . $order['qty_bawang'] . " pcs\n";
}

// 3. Gabungkan Pesan
$pesan  = "Halo Admin Dapur Kusuma, saya ingin konfirmasi pembayaran.\n\n";
$pesan .= "*No Invoice:* $invoice_no\n";
$pesan .= "*Nama:* $nama_pemesan\n";
$pesan .= "*Alamat:* $alamat\n";
$pesan .= "*Total Transfer:* $total_bayar\n\n";
$pesan .= "*Detail Pesanan:*\n";
$pesan .= $list_produk;
$pesan .= "\nMohon segera diproses ya. Berikut bukti transfer saya (kirim foto). Terima kasih! 🙏";

// 4. Encode URL
$pesan_encoded = urlencode($pesan);
$link_wa = "https://wa.me/6285739253598?text=$pesan_encoded";

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="bg-red-600 p-6 text-center text-white">
            <h2 class="text-2xl font-bold mb-1">Menunggu Pembayaran</h2>
            <p class="text-sm opacity-90">Selesaikan langkah ini agar pesanan Anda diproses</p>
        </div>

        <div class="p-6 space-y-6">
            
            <div class="text-center">
                <p class="text-gray-500 text-sm mb-1">Total Tagihan Anda</p>
                <h1 class="text-4xl font-bold text-gray-800"><?= $total_bayar ?></h1>
                <div class="inline-block bg-gray-100 rounded-full px-4 py-1 mt-3 mb-4">
                    <span class="text-xs font-mono text-gray-500">ID Pesanan: #<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></span>
                </div>
                
                <p class="text-gray-700 font-medium text-sm">
                    Silakan lakukan pembayaran transfer ke rekening resmi kami berikut ini:
                </p>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-xl p-5 relative shadow-sm">
                <div class="flex items-center gap-3 mb-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Bank_Mandiri_logo_2016.svg/1200px-Bank_Mandiri_logo_2016.svg.png" alt="Mandiri" class="h-8">
                    <div>
                        <p class="text-xs text-blue-800 font-bold">BANK MANDIRI</p>
                        <p class="text-xs text-blue-600">A.N NI WAYAN GIANA KUSUMAWATHI</p>
                    </div>
                </div>
                
                <div class="flex justify-between items-center bg-white rounded-lg p-3 border border-blue-200">
                    <span id="rekNum" class="font-mono font-bold text-gray-700 tracking-wider text-lg">1750000517101</span>
                    <button onclick="copyToClipboard()" class="text-blue-600 hover:text-blue-800 text-sm font-bold flex items-center gap-1 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        Salin
                    </button>
                </div>
                <p id="copyAlert" class="text-xs text-green-600 mt-2 hidden text-center font-bold">Nomor rekening berhasil disalin!</p>
            </div>

            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
                <h4 class="text-yellow-800 font-bold text-sm mb-1">⚠️ Langkah Terakhir:</h4>
                <p class="text-xs text-yellow-700 leading-relaxed">
                    Setelah transfer berhasil, <strong>wajib kirim foto bukti pembayaran</strong> (screenshot) ke WhatsApp Admin agar pesanan dapat diverifikasi & dikirim.
                </p>
            </div>

            <div class="space-y-3 pt-2">
                <a href="<?= $link_wa ?>" target="_blank" class="block w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 rounded-xl text-center shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.506-.669-.516-.173-.009-.371-.009-.57-.009-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                    Konfirmasi Pembayaran
                </a>
                
                <a href="index.php" class="block w-full bg-white border-2 border-gray-200 text-gray-600 font-bold py-3 rounded-xl text-center hover:bg-gray-50 transition">
                    Kembali ke Beranda
                </a>
            </div>

        </div>
    </div>

    <script>
        function copyToClipboard() {
            var num = document.getElementById("rekNum").innerText;
            navigator.clipboard.writeText(num).then(function() {
                var alert = document.getElementById("copyAlert");
                alert.classList.remove("hidden");
                setTimeout(function() {
                    alert.classList.add("hidden");
                }, 3000);
            });
        }
    </script>
</body>
</html>