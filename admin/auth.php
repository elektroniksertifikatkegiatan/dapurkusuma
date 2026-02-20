<?php
// File: admin/auth.php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Jika belum, tendang ke halaman login
    header("Location: index.php");
    exit;
}
?>