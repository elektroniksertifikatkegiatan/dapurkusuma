<?php
// File: config/database.php

// Konfigurasi Database sesuai data cPanel Anda
$host = 'localhost';
$user = 'aioaomjk_elinktech';
$pass = 'VBY.lN.nntH~qHoT'; 
$db   = 'aioaomjk_db_dapurkusuma';

// Membuat Koneksi
$conn = new mysqli($host, $user, $pass, $db);

// Cek Koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Set Charset agar support emoji dan karakter khusus
$conn->set_charset("utf8mb4");

// SET TIMEZONE KE WITA (Asia/Makassar)
date_default_timezone_set('Asia/Makassar'); 

// Helper Function: Format Rupiah
function formatRupiah($angka){
    return "Rp " . number_format($angka,0,',','.');
}

// Helper Function: Format Tanggal Indo
function formatTanggal($tanggal){
    return date('d M Y H:i', strtotime($tanggal)) . ' WITA';
}
?>