<?php
session_start();

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: admin_login.php");
    exit();
}

require_once 'config/db.php';

// Delete produk
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php?msg=deleted");
    exit();
}

// Ambil semua produk
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();

$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

// Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - FurniOglee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-gray-900 text-white">
        <div class="p-6">
            <h2 class="text-xl font-bold">FurniOglee</h2>
            <p class="text-xs text-gray-400 mt-1">Admin Panel</p>
        </div>
        <nav>
            <a href="admin.php" class="block py-3 px-6 bg-amber-600">📊 Dashboard</a>
            <a href="#" onclick="openProductModal()" class="block py-3 px-6 hover:bg-gray-800">➕ Tambah Produk</a>
            <a href="index.php" class="block py-3 px-6 hover:bg-gray-800">🛒 Lihat Toko</a>
            <a href="?logout=1" class="block py-3 px-6 hover:bg-red-600 mt-10">🚪 Logout</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold">Manajemen Produk</h1>
                <p class="text-sm text-gray-500">Welcome, <?= $_SESSION['admin_username'] ?></p>
            </div>
            <button onclick="openProductModal()" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700">+ Tambah Produk</button>
        </div>

        <?php if ($msg == 'added'): ?>
            <script>Swal.fire('Berhasil!', 'Produk ditambahkan', 'success');</script>
        <?php elseif ($msg == 'updated'): ?>
            <script>Swal.fire('Berhasil!', 'Produk diupdate', 'success');</script>
        <?php elseif ($msg == 'deleted'): ?>
            <script>Swal.fire('Berhasil!', 'Produk dihapus', 'success');</script>
        <?php endif; ?>

        <div class="bg-white rounded-xl shadow overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">ID</th>
                        <th class="px-4 py-3 text-left">Gambar</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Kategori</th>
                        <th class="px-4 py-3 text-left">Harga</th>
                        <th class="px-4 py-3 text-left">Stok</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach($products as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3"><?= $p['id'] ?></td>
                        <td class="px-4 py-3"><img src="<?= $p['image_url'] ?>" class="w-10 h-10 object-cover rounded"></td>
                        <td class="px-4 py-3"><?= htmlspecialchars($p['name']) ?></td>
                        <td class="px-4 py-3"><?= $p['category'] == 'furniture' ? 'Furniture' : 'Alat Kantor' ?></td>
                        <td class="px-4 py-3">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                        <td class="px-4 py-3"><?= $p['stock'] ?></td>
                        <td class="px-4 py-3">
                            <button onclick="editProduct(<?= $p['id'] ?>)" class="text-blue-600 mr-2">✏️ Edit</button>
                            <button onclick="confirmDelete(<?= $p['id'] ?>)" class="text-red-600">🗑️ Hapus</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl w-full max-w-md">
        <div class="p-6">
            <h3 id="modalTitle" class="text-xl font-bold mb-4">Tambah Produk</h3>
            <form id="productForm" method="POST" action="crud.php">
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="productId">
                
                <input type="text" name="name" id="productName" placeholder="Nama Produk" class="w-full p-2 border rounded mb-3" required>
                <select name="category" id="productCategory" class="w-full p-2 border rounded mb-3">
                    <option value="furniture">Furniture</option>
                    <option value="office">Alat Kantor</option>
                </select>
                <input type="number" name="price" id="productPrice" placeholder="Harga" class="w-full p-2 border rounded mb-3" required>
                <input type="number" name="stock" id="productStock" placeholder="Stok" class="w-full p-2 border rounded mb-3" required>
                <input type="text" name="image_url" id="productImage" placeholder="URL Gambar" class="w-full p-2 border rounded mb-3">
                <textarea name="description" id="productDesc" rows="3" placeholder="Deskripsi" class="w-full p-2 border rounded mb-3" required></textarea>
                
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-amber-600 text-white py-2 rounded">Simpan</button>
                    <button type="button" onclick="closeModal()" class="flex-1 bg-gray-300 py-2 rounded">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openProductModal() {
    document.getElementById('modalTitle').innerText = 'Tambah Produk';
    document.getElementById('formAction').value = 'create';
    document.getElementById('productId').value = '';
    document.getElementById('productName').value = '';
    document.getElementById('productCategory').value = 'furniture';
    document.getElementById('productPrice').value = '';
    document.getElementById('productStock').value = '';
    document.getElementById('productImage').value = '';
    document.getElementById('productDesc').value = '';
    document.getElementById('productModal').classList.remove('hidden');
    document.getElementById('productModal').classList.add('flex');
}

function editProduct(id) {
    fetch(`crud.php?action=get&id=${id}`)
        .then(res => res.json())
        .then(data => {
            document.getElementById('modalTitle').innerText = 'Edit Produk';
            document.getElementById('formAction').value = 'update';
            document.getElementById('productId').value = data.id;
            document.getElementById('productName').value = data.name;
            document.getElementById('productCategory').value = data.category;
            document.getElementById('productPrice').value = data.price;
            document.getElementById('productStock').value = data.stock;
            document.getElementById('productImage').value = data.image_url;
            document.getElementById('productDesc').value = data.description;
            document.getElementById('productModal').classList.remove('hidden');
            document.getElementById('productModal').classList.add('flex');
        });
}

function closeModal() {
    document.getElementById('productModal').classList.add('hidden');
    document.getElementById('productModal').classList.remove('flex');
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = `admin.php?delete=${id}`;
        }
    });
}
</script>
</body>
</html>