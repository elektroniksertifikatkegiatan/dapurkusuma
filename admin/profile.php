<?php
// File: admin/profile.php
include 'auth.php';
include '../config/database.php';

$msg = "";
$msg_type = "";

// Ambil data admin saat ini (Asumsi ID = 1 untuk single admin, atau ambil dari session jika ada ID)
$admin_id = 1; 
$admin = $conn->query("SELECT * FROM admin WHERE id='$admin_id'")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $new_password = $_POST['new_password'];
    
    // Query dasar update username
    $sql = "UPDATE admin SET username='$username'";

    // Jika password diisi, update password juga (MD5)
    if (!empty($new_password)) {
        $pass_hash = md5($new_password);
        $sql .= ", password='$pass_hash'";
    }

    $sql .= " WHERE id='$admin_id'";

    if ($conn->query($sql) === TRUE) {
        $msg = "Profil berhasil diperbarui!";
        $msg_type = "green";
        // Refresh data
        $admin = $conn->query("SELECT * FROM admin WHERE id='$admin_id'")->fetch_assoc();
    } else {
        $msg = "Gagal mengupdate: " . $conn->error;
        $msg_type = "red";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Edit Profil - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <?php include 'layout_sidebar.php'; ?>
    <main class="md:ml-64 p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Edit Profil Admin</h2>

        <div class="bg-white p-8 rounded-xl shadow max-w-lg">
            <?php if($msg): ?>
                <div class="bg-<?= $msg_type ?>-100 text-<?= $msg_type ?>-700 p-3 rounded mb-4 border border-<?= $msg_type ?>-400">
                    <?= $msg ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="block text-gray-700 font-bold mb-2">Username</label>
                    <input type="text" name="username" value="<?= $admin['username'] ?>" required class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                </div>
                
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Password Baru</label>
                    <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin mengganti" class="w-full border rounded px-3 py-2 focus:ring-2 focus:ring-blue-500">
                    <p class="text-xs text-gray-400 mt-1">*Minimal 6 karakter disarankan</p>
                </div>

                <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded hover:bg-blue-700 transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </main>
</body>
</html>