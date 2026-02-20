<?php
// File: submit_review.php
include 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $product_code = $conn->real_escape_string($_POST['product_code']); // Kita pakai Code untuk identifikasi
    $rating = (int)$_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);

    // Ambil Nama Produk berdasarkan Kode (untuk disimpan di tabel reviews sesuai struktur lama)
    $prod = $conn->query("SELECT name FROM products WHERE code='$product_code'")->fetch_assoc();
    $product_name = $prod['name'] ?? 'Produk Umum';

    // Simpan Ulasan (Order ID kita set 0 atau NULL karena ini ulasan publik via landing page)
    $sql = "INSERT INTO reviews (order_id, customer_name, product_name, rating, comment) 
            VALUES ('0', '$name', '$product_name', '$rating', '$comment')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Terima kasih! Ulasan Anda telah berhasil dikirim.'); window.location='index.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>