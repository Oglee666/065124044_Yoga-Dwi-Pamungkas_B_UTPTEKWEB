<?php
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if ($username === 'admin' && $password === '123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = 'Username atau Password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - FurniOglee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body class="bg-gradient-to-br from-amber-800 to-gray-900 min-h-screen flex items-center justify-center p-4">

<div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8">
    <div class="text-center mb-8">
        <h1 class="text-2xl font-bold text-gray-800">FurniOglee</h1>
        <p class="text-gray-500 text-sm mt-1">Login Admin Panel</p>
    </div>
    
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4 text-center"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="mb-4">
            <input type="text" name="username" placeholder="Username" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-amber-500">
        </div>
        <div class="mb-4">
            <input type="password" name="password" placeholder="Password" required 
                   class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:border-amber-500">
        </div>
        <button type="submit" class="w-full bg-amber-600 text-white py-2 rounded-lg hover:bg-amber-700 transition font-semibold">
            Login
        </button>
    </form>
    
    <div class="text-center mt-6 pt-4 border-t">
        <p class="text-xs text-gray-500">Username: admin | Password: 123</p>
        <a href="index.php" class="text-sm text-amber-600 hover:text-amber-700 mt-2 inline-block">← Kembali ke Toko</a>
    </div>
</div>

</body>
</html>