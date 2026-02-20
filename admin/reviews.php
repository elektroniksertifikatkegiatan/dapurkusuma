<?php
// File: admin/reviews.php
include 'auth.php';
include '../config/database.php';

// --- LOGIKA HAPUS ULASAN ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id='$id'");
    echo "<script>alert('Ulasan dihapus!'); window.location='reviews.php';</script>";
}

$reviews = $conn->query("SELECT * FROM reviews ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Ulasan - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <?php include 'layout_sidebar.php'; ?>
    <main class="md:ml-64 p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Kontrol Ulasan & Rating</h2>
        
        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-yellow-400 text-yellow-900">
                    <tr>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4">Pengulas</th>
                        <th class="p-4">Produk</th>
                        <th class="p-4">Rating</th>
                        <th class="p-4">Isi Ulasan</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if($reviews->num_rows == 0): ?>
                        <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada ulasan masuk.</td></tr>
                    <?php else: ?>
                        <?php while($row = $reviews->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4 text-sm"><?= formatTanggal($row['created_at']) ?></td>
                            <td class="p-4 font-bold"><?= $row['customer_name'] ?></td>
                            <td class="p-4 text-sm bg-gray-50"><?= $row['product_name'] ?></td>
                            <td class="p-4 text-yellow-500 text-lg"><?= str_repeat('★', $row['rating']) ?></td>
                            <td class="p-4 italic text-gray-600">"<?= $row['comment'] ?>"</td>
                            <td class="p-4 text-center">
                                <a href="reviews.php?delete=<?= $row['id'] ?>" onclick="return confirm('Hapus ulasan ini secara permanen?')" class="bg-red-100 text-red-600 px-3 py-1 rounded hover:bg-red-200 text-sm font-bold">
                                    🗑️ Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>