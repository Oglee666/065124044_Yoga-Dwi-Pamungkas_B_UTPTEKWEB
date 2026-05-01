<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - FurniOglee</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css" rel="stylesheet"/>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white rounded-xl shadow-lg p-8 text-center max-w-md">
    <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
        <i class="ri-checkbox-circle-line text-4xl text-green-600"></i>
    </div>
    <h1 class="text-2xl font-bold mb-2">Pesanan Berhasil! 🎉</h1>
    <p class="text-gray-600 mb-6">Terima kasih telah berbelanja di FurniOglee</p>
    <div class="bg-gray-50 rounded-lg p-4 mb-6 text-left text-sm">
        <p>📋 Pesanan Anda sedang diproses</p>
        <p>📦 Estimasi pengiriman: 3-5 hari kerja</p>
    </div>
    <a href="index.php" class="inline-block bg-amber-600 text-white px-6 py-2 rounded-lg">Kembali Belanja</a>
</div>

</body>
</html>