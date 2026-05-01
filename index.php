<?php
require_once 'config/db.php';
session_start();

// Hitung jumlah item di keranjang
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    $cart_count = array_sum($_SESSION['cart']);
}

// Get filter category
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category !== 'all') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

if (!empty($search)) {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>FurniOglee - Toko Furniture & Alat Kantor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
    <style>
        .hover-scale {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-scale:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Baris 1: Logo + Cart + Admin -->
            <div class="flex justify-between items-center py-3">
                <div class="flex items-center space-x-2">
                    <i class="ri-government-line text-2xl text-amber-600"></i>
                    <span class="text-xl font-bold bg-gradient-to-r from-amber-700 to-gray-800 bg-clip-text text-transparent">FurniOglee</span>
                </div>
                <div class="flex items-center gap-3">
                    <!-- Icon Keranjang -->
                    <a href="cart.php" class="relative">
                        <i class="ri-shopping-cart-line text-2xl text-gray-700 hover:text-amber-600 transition"></i>
                        <?php if ($cart_count > 0): ?>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            <?= $cart_count ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <!-- Tombol Admin -->
                    <a href="admin_login.php" class="bg-amber-600 text-white px-4 py-2 rounded-lg hover:bg-amber-700 transition flex items-center gap-2 text-sm">
                        <i class="ri-admin-line"></i>
                        Admin
                    </a>
                </div>
            </div>
            
            <!-- Baris 2: Search Bar -->
            <div class="pb-3">
                <form method="GET" class="relative">
                    <input type="text" name="search" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>" 
                           class="w-full pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 text-sm">
                    <i class="ri-search-line absolute left-3 top-2.5 text-gray-400"></i>
                </form>
            </div>
            
            <!-- Baris 3: Kategori Filter -->
            <div class="pb-3 overflow-x-auto">
                <div class="flex space-x-4 min-w-max">
                    <a href="?category=all" class="text-sm text-gray-700 hover:text-amber-600 transition px-2 py-1 <?= $category == 'all' ? 'text-amber-600 border-b-2 border-amber-600' : '' ?>">Semua</a>
                    <a href="?category=furniture" class="text-sm text-gray-700 hover:text-amber-600 transition px-2 py-1 <?= $category == 'furniture' ? 'text-amber-600 border-b-2 border-amber-600' : '' ?>">🏠 Furniture</a>
                    <a href="?category=office" class="text-sm text-gray-700 hover:text-amber-600 transition px-2 py-1 <?= $category == 'office' ? 'text-amber-600 border-b-2 border-amber-600' : '' ?>">💼 Alat Kantor</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-amber-800 to-gray-900 text-white">
        <div class="absolute inset-0 bg-black/40"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-12 md:py-20">
            <div class="text-center">
                <h1 class="text-3xl md:text-5xl font-bold mb-3">Furniture & Alat Kantor</h1>
                <p class="text-base md:text-xl mb-6 text-gray-200">Kualitas Premium untuk Ruang Kerja dan Hunian Anda</p>
                <a href="#products" class="inline-block bg-amber-600 text-white px-6 md:px-8 py-2 md:py-3 rounded-full hover:bg-amber-700 transition transform hover:scale-105 text-sm md:text-base">
                    Belanja Sekarang
                </a>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="max-w-7xl mx-auto px-4 py-8 md:py-12">
        <div class="text-center mb-8">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Koleksi Unggulan</h2>
            <div class="w-24 h-1 bg-amber-500 mx-auto mt-3 rounded-full"></div>
        </div>

        <?php if (empty($products)): ?>
            <div class="text-center py-12">
                <i class="ri-box-3-line text-5xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Tidak ada produk ditemukan</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                <?php foreach($products as $product): ?>
                <div class="bg-white rounded-xl overflow-hidden shadow-lg hover-scale">
                    <div class="relative h-48 overflow-hidden">
                        <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="w-full h-full object-cover transition duration-500 hover:scale-110">
                        <div class="absolute top-3 right-3 bg-amber-500 text-white px-2 py-1 rounded-full text-xs font-semibold">
                            <?= $product['category'] == 'furniture' ? '🏠 Furniture' : '💼 Kantor' ?>
                        </div>
                    </div>
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-gray-800 mb-1"><?= htmlspecialchars($product['name']) ?></h3>
                        <p class="text-gray-600 text-xs mb-3 line-clamp-2"><?= htmlspecialchars(substr($product['description'], 0, 80)) ?>...</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-xl font-bold text-amber-600">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                                <p class="text-xs text-gray-500">Stok: <?= $product['stock'] ?></p>
                            </div>
                            <!-- Tombol Beli -->
                            <form method="POST" action="add_to_cart.php">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <button type="submit" class="bg-gray-800 text-white px-3 py-1.5 rounded-lg hover:bg-amber-600 transition flex items-center gap-1 text-sm">
                                    <i class="ri-shopping-cart-line"></i>
                                    Beli
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <h3 class="text-lg font-bold mb-3">FurniOglee</h3>
                    <p class="text-gray-400 text-sm">Menyediakan furniture dan alat kantor berkualitas.</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-3">Kontak</h3>
                    <p class="text-gray-400 text-sm"><i class="ri-phone-line mr-2"></i> +62 812 3456 7890</p>
                    <p class="text-gray-400 text-sm"><i class="ri-mail-line mr-2"></i> info@furnioglee.com</p>
                </div>
                <div>
                    <h3 class="text-lg font-bold mb-3">Jam Operasional</h3>
                    <p class="text-gray-400 text-sm">Senin - Sabtu: 09:00 - 18:00</p>
                    <p class="text-gray-400 text-sm">Minggu: Tutup</p>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-6 pt-6 text-center text-gray-400 text-sm">
                <p>&copy; 2024 FurniOglee.</p>
            </div>
        </div>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });
    </script>
</body>
</html>