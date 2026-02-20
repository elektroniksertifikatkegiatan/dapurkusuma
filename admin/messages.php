<?php
// File: admin/messages.php
include 'auth.php';
include '../config/database.php';
$msgs = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Pesan Masuk - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <?php include 'layout_sidebar.php'; ?>
    <main class="md:ml-64 p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Kotak Masuk (Inbox)</h2>
        <div class="grid gap-4">
            <?php while($row = $msgs->fetch_assoc()): ?>
            <div class="bg-white p-4 rounded shadow border-l-4 border-red-500">
                <div class="flex justify-between">
                    <h4 class="font-bold text-lg"><?= $row['name'] ?> <span class="text-sm font-normal text-gray-500">(<?= $row['phone'] ?>)</span></h4>
                    <span class="text-xs text-gray-400"><?= formatTanggal($row['created_at']) ?></span>
                </div>
                <p class="mt-2 text-gray-700"><?= $row['message'] ?></p>
            </div>
            <?php endwhile; ?>
            <?php if($msgs->num_rows == 0) echo "<p class='text-center text-gray-500'>Tidak ada pesan baru.</p>"; ?>
        </div>
    </main>
</body>
</html>