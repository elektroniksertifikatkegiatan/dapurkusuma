<?php
// File: admin/products.php
include 'auth.php';
include '../config/database.php';

// --- 1. LOGIKA TAMBAH PRODUK (INSERT) ---
if (isset($_POST['add_product'])) {
    $code = $_POST['code'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $cost = $_POST['cost_price'];
    $desc = $_POST['description'];
    
    // Upload Gambar
    $img_name = 'default.jpg';
    if (!empty($_FILES['image']['name'])) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        $target = "../assets/img/" . $img_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
    }

    $sql = "INSERT INTO products (code, name, price, cost_price, description, image) 
            VALUES ('$code', '$name', '$price', '$cost', '$desc', '$img_name')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Produk berhasil ditambahkan!'); window.location='products.php';</script>";
    } else {
        echo "<script>alert('Gagal: " . $conn->error . "');</script>";
    }
}

// --- 2. LOGIKA EDIT PRODUK (UPDATE) ---
if (isset($_POST['update_product'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $cost = $_POST['cost_price'];
    $desc = $_POST['description'];
    
    $img_sql = "";
    if (!empty($_FILES['image']['name'])) {
        $img_name = time() . '_' . basename($_FILES['image']['name']);
        $target = "../assets/img/" . $img_name;
        move_uploaded_file($_FILES['image']['tmp_name'], $target);
        $img_sql = ", image='$img_name'";
    }

    $sql = "UPDATE products SET name='$name', price='$price', cost_price='$cost', description='$desc' $img_sql WHERE id='$id'";
    $conn->query($sql);
    echo "<script>alert('Produk berhasil diupdate!'); window.location='products.php';</script>";
}

// --- 3. LOGIKA HAPUS PRODUK ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM products WHERE id='$id'");
    echo "<script>alert('Produk dihapus!'); window.location='products.php';</script>";
}

// AMBIL DATA PRODUK
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Produk - Dapur Kusuma</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .modal { transition: opacity 0.25s ease; }
        body.modal-active { overflow-x: hidden; overflow-y: visible !important; }
    </style>
</head>
<body class="bg-gray-100 font-sans">
    <?php include 'layout_sidebar.php'; ?>
    
    <main class="md:ml-64 p-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Kelola Produk</h2>
            <button onclick="toggleModal('modalAdd')" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded shadow-lg flex items-center gap-2">
                <span>+</span> Tambah Produk Baru
            </button>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Gambar</th>
                        <th class="p-4">Info Produk</th>
                        <th class="p-4">Rincian Harga</th>
                        <th class="p-4">Deskripsi</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <?php if($products->num_rows > 0): ?>
                        <?php $no=1; while($row = $products->fetch_assoc()): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="p-4"><?= $no++ ?></td>
                            <td class="p-4">
                                <img src="../assets/img/<?= $row['image'] ?>" class="w-16 h-16 object-cover rounded border bg-gray-100" alt="Foto">
                            </td>
                            <td class="p-4">
                                <div class="font-bold text-gray-800"><?= $row['name'] ?></div>
                                <div class="text-xs text-gray-500">Kode: <?= $row['code'] ?></div>
                            </td>
                            <td class="p-4">
                                <div class="text-sm">
                                    <p class="text-green-600 font-bold">Jual: <?= formatRupiah($row['price']) ?></p>
                                    <p class="text-gray-500 text-xs">Modal: <?= formatRupiah($row['cost_price']) ?></p>
                                    <p class="text-blue-600 font-bold text-xs">Untung: <?= formatRupiah($row['price'] - $row['cost_price']) ?></p>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-gray-500 max-w-xs truncate"><?= $row['description'] ?></td>
                            <td class="p-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <button onclick='openEditModal(<?= json_encode($row) ?>)' class="bg-yellow-400 text-yellow-900 px-3 py-1 rounded text-xs font-bold hover:bg-yellow-500 transition shadow">
                                        Edit
                                    </button>
                                    <a href="products.php?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus produk ini?')" class="bg-red-500 text-white px-3 py-1 rounded text-xs font-bold hover:bg-red-600 shadow">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" class="p-8 text-center text-gray-500">Belum ada produk. Silakan tambah produk baru.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <div id="modalAdd" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50" onclick="toggleModal('modalAdd')"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded shadow-lg z-50 overflow-y-auto">
            <div class="modal-content py-4 text-left px-6">
                <div class="flex justify-between items-center pb-3">
                    <p class="text-2xl font-bold text-gray-800">Tambah Produk</p>
                    <div class="cursor-pointer z-50 font-bold text-xl" onclick="toggleModal('modalAdd')">&times;</div>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Produk</label>
                        <input type="text" name="name" required class="w-full border rounded px-3 py-2 focus:ring-red-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kode Produk (Unik)</label>
                        <input type="text" name="code" placeholder="Contoh: CUMI01" required class="w-full border rounded px-3 py-2 uppercase">
                    </div>

                    <div class="flex gap-4 mb-4">
                        <div class="w-1/2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga Jual (Rp)</label>
                            <input type="number" name="price" required class="w-full border rounded px-3 py-2">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga Modal (Rp)</label>
                            <input type="number" name="cost_price" required class="w-full border rounded px-3 py-2">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                        <textarea name="description" rows="3" class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Foto Produk</label>
                        <input type="file" name="image" required class="w-full text-sm text-gray-500">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" name="add_product" class="w-full bg-red-600 text-white py-2 rounded-lg hover:bg-red-700 font-bold">Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="modalEdit" class="modal opacity-0 pointer-events-none fixed w-full h-full top-0 left-0 flex items-center justify-center z-50">
        <div class="modal-overlay absolute w-full h-full bg-gray-900 opacity-50" onclick="toggleModal('modalEdit')"></div>
        <div class="modal-container bg-white w-11/12 md:max-w-md mx-auto rounded shadow-lg z-50 overflow-y-auto">
            <div class="modal-content py-4 text-left px-6">
                <div class="flex justify-between items-center pb-3">
                    <p class="text-2xl font-bold text-gray-800">Edit Produk</p>
                    <div class="cursor-pointer z-50 font-bold text-xl" onclick="toggleModal('modalEdit')">&times;</div>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="edit_id">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Produk</label>
                        <input type="text" name="name" id="edit_name" required class="w-full border rounded px-3 py-2">
                    </div>

                    <div class="flex gap-4 mb-4">
                        <div class="w-1/2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga Jual</label>
                            <input type="number" name="price" id="edit_price" required class="w-full border rounded px-3 py-2">
                        </div>
                        <div class="w-1/2">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Harga Modal</label>
                            <input type="number" name="cost_price" id="edit_cost" required class="w-full border rounded px-3 py-2">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                        <textarea name="description" id="edit_desc" rows="3" class="w-full border rounded px-3 py-2"></textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ganti Foto (Opsional)</label>
                        <input type="file" name="image" class="w-full text-sm text-gray-500">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" name="update_product" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 font-bold">Update Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalID){
            const modal = document.getElementById(modalID);
            modal.classList.toggle('opacity-0');
            modal.classList.toggle('pointer-events-none');
            document.body.classList.toggle('modal-active');
        }

        function openEditModal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_price').value = data.price;
            document.getElementById('edit_cost').value = data.cost_price;
            document.getElementById('edit_desc').value = data.description;
            // Buka Modal
            toggleModal('modalEdit');
        }
    </script>
</body>
</html>