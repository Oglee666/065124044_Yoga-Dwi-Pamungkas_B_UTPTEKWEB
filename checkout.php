<?php
session_start();
require_once 'config/db.php';

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

// Ambil data keranjang
$cart_items = [];
$total = 0;
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
$stmt->execute($ids);
$products = $stmt->fetchAll();

foreach ($products as $product) {
    $qty = $_SESSION['cart'][$product['id']];
    $subtotal = $product['price'] * $qty;
    $total += $subtotal;
    $cart_items[] = ['product' => $product, 'qty' => $qty, 'subtotal' => $subtotal];
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $telp = trim($_POST['telp']);
    
    if (empty($nama) || empty($alamat) || empty($telp)) {
        $error = "Semua field harus diisi!";
    } else {
        // Kurangi stok
        foreach ($cart_items as $item) {
            $new_stock = $item['product']['stock'] - $item['qty'];
            $stmt = $pdo->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $stmt->execute([$new_stock, $item['product']['id']]);
        }
        
        // Kosongkan keranjang
        $_SESSION['cart'] = [];
        
        header("Location: success.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - FurniOglee</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<nav class="bg-white shadow-md p-4">
    <div class="max-w-4xl mx-auto flex justify-between">
        <a href="index.php" class="text-xl font-bold text-amber-700">FurniOglee</a>
        <a href="cart.php" class="text-gray-600 hover:text-amber-600">← Kembali ke Keranjang</a>
    </div>
</nav>

<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">📋 Checkout</h1>
    
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-bold text-lg mb-4">Informasi Pengiriman</h2>
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Lengkap" class="w-full p-2 border rounded mb-3" required>
                <textarea name="alamat" rows="3" placeholder="Alamat Lengkap" class="w-full p-2 border rounded mb-3" required></textarea>
                <input type="tel" name="telp" placeholder="No. Telepon" class="w-full p-2 border rounded mb-3" required>
                <button type="submit" class="w-full bg-amber-600 text-white py-2 rounded font-semibold">Konfirmasi Pesanan</button>
            </form>
        </div>
        
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-bold text-lg mb-4">Ringkasan Pesanan</h2>
            <?php foreach($cart_items as $item): ?>
            <div class="flex justify-between text-sm mb-2">
                <span><?= htmlspecialchars($item['product']['name']) ?> x<?= $item['qty'] ?></span>
                <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
            </div>
            <?php endforeach; ?>
            <div class="border-t pt-3 mt-3 flex justify-between font-bold">
                <span>Total</span>
                <span class="text-amber-600">Rp <?= number_format($total, 0, ',', '.') ?></span>
            </div>
        </div>
    </div>
</div>
</body>
</html>