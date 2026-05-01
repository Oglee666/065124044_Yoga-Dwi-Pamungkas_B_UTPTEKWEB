<?php
session_start();
require_once 'config/db.php';

// Inisialisasi keranjang
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Hapus item
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}

// Update jumlah
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $qty;
        }
    }
    header("Location: cart.php");
    exit();
}

// Ambil data produk di keranjang
$cart_items = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    
    foreach ($products as $product) {
        $id = $product['id'];
        $qty = $_SESSION['cart'][$id];
        $subtotal = $product['price'] * $qty;
        $total += $subtotal;
        $cart_items[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - FurniOglee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md p-4">
    <div class="max-w-7xl mx-auto flex justify-between">
        <a href="index.php" class="text-xl font-bold text-amber-700">FurniOglee</a>
        <a href="index.php" class="text-gray-600 hover:text-amber-600">← Kembali Belanja</a>
    </div>
</nav>

<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">🛒 Keranjang Belanja</h1>
    
    <?php if (empty($cart_items)): ?>
        <div class="bg-white rounded-xl shadow p-8 text-center">
            <i class="ri-shopping-cart-line text-6xl text-gray-400 mb-4"></i>
            <p class="text-gray-500">Keranjang masih kosong</p>
            <a href="index.php" class="inline-block mt-4 bg-amber-600 text-white px-6 py-2 rounded-lg">Mulai Belanja</a>
        </div>
    <?php else: ?>
        <form method="POST">
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr><th class="px-4 py-3">Produk</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th><th></th></tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php foreach($cart_items as $item): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?= $item['product']['image_url'] ?>" class="w-12 h-12 object-cover rounded">
                                    <?= htmlspecialchars($item['product']['name']) ?>
                                </div>
                            </td>
                            <td class="px-4 py-3">Rp <?= number_format($item['product']['price'], 0, ',', '.') ?></td>
                            <td class="px-4 py-3">
                                <input type="number" name="qty[<?= $item['product']['id'] ?>]" value="<?= $item['qty'] ?>" min="1" max="<?= $item['product']['stock'] ?>" class="w-20 px-2 py-1 border rounded text-center">
                            </td>
                            <td class="px-4 py-3 font-bold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                            <td class="px-4 py-3"><a href="?remove=<?= $item['product']['id'] ?>" class="text-red-500">Hapus</a></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="bg-gray-50 font-bold">
                            <td colspan="3" class="px-4 py-3 text-right">Total:</td>
                            <td class="px-4 py-3 text-amber-600">Rp <?= number_format($total, 0, ',', '.') ?></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
                <div class="p-4 flex justify-between">
                    <button type="submit" name="update" class="bg-gray-600 text-white px-4 py-2 rounded">Update Keranjang</button>
                    <a href="checkout.php" class="bg-amber-600 text-white px-6 py-2 rounded font-semibold">Checkout →</a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>