<?php
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create') {
        $stmt = $pdo->prepare("INSERT INTO products (name, category, price, description, stock, image_url) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['category'],
            $_POST['price'],
            $_POST['description'],
            $_POST['stock'],
            $_POST['image_url']
        ]);
        header("Location: admin.php?msg=added");
    }
    elseif ($action === 'update') {
        $stmt = $pdo->prepare("UPDATE products SET name=?, category=?, price=?, description=?, stock=?, image_url=? WHERE id=?");
        $stmt->execute([
            $_POST['name'],
            $_POST['category'],
            $_POST['price'],
            $_POST['description'],
            $_POST['stock'],
            $_POST['image_url'],
            $_POST['id']
        ]);
        header("Location: admin.php?msg=updated");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get') {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode($stmt->fetch());
    exit();
}
?>