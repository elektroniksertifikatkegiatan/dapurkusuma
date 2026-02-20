<?php
// File: order_process.php
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama']);
    $wa = $conn->real_escape_string($_POST['whatsapp']);
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $total_bayar = (int)$_POST['total_harga'];
    
    $qty_array = $_POST['qty']; 
    
    // Variabel untuk menyimpan detail belanjaan (Dynamic)
    $order_details = [];

    // Variabel Legacy (Untuk menjaga kompatibilitas grafik dashboard lama)
    $qty_cumi = 0;
    $qty_bawang = 0;
    $total_profit = 0;

    // Loop semua input qty
    foreach ($qty_array as $code => $jumlah) {
        $jumlah = (int)$jumlah;
        if ($jumlah > 0) {
            // Ambil data produk terbaru dari DB
            $prod = $conn->query("SELECT name, price, cost_price, code FROM products WHERE code='$code'")->fetch_assoc();
            
            if ($prod) {
                $profit_per_item = $prod['price'] - $prod['cost_price'];
                $total_profit += ($profit_per_item * $jumlah);

                // 1. Simpan ke array detail (Solusi Produk Baru)
                $order_details[] = [
                    'code' => $prod['code'],
                    'name' => $prod['name'],
                    'price' => $prod['price'],
                    'qty' => $jumlah,
                    'subtotal' => $prod['price'] * $jumlah
                ];

                // 2. Mapping Legacy (Untuk Grafik Dashboard Cumi vs Bawang)
                if (stripos($code, 'CUMI') !== false) {
                    $qty_cumi += $jumlah;
                } elseif (stripos($code, 'BAWANG') !== false) {
                    $qty_bawang += $jumlah;
                }
            }
        }
    }

    if ($total_bayar <= 0) {
        echo "<script>alert('Anda belum memilih produk!'); window.history.back();</script>";
        exit;
    }

    // Encode array menjadi JSON string
    $json_details = $conn->real_escape_string(json_encode($order_details));

    // Simpan ke Database (Kolom order_details terisi)
    $sql = "INSERT INTO orders (customer_name, customer_phone, customer_address, qty_cumi, qty_bawang, order_details, total_price, profit, status) 
            VALUES ('$nama', '$wa', '$alamat', '$qty_cumi', '$qty_bawang', '$json_details', '$total_bayar', '$total_profit', 'Pending')";

    if ($conn->query($sql) === TRUE) {
        $last_id = $conn->insert_id;
        header("Location: payment.php?id=$last_id");
        exit;
    } else {
        echo "Error Database: " . $conn->error;
    }
}
?>