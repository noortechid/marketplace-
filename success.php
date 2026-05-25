<?php
require "config/database.php";
require "helpers/auth.php";

checkLogin();

$user_id = $_SESSION['user_id'];
$order_id = (int) ($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Order tidak valid");
}

// ambil order
$order = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE id = $order_id AND user_id = $user_id
"));

if (!$order) {
    die("Order tidak ditemukan");
}

// ambil item order
$items = mysqli_query($conn, "
    SELECT oi.*, p.name 
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Success</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-100 flex items-center justify-center min-h-screen p-6">

<div class="bg-white w-full max-w-lg p-8 rounded-3xl text-center shadow-xl">

    <!-- ICON -->
    <div class="w-20 h-20 mx-auto bg-green-100 text-green-600 rounded-full flex items-center justify-center">
        <i class="fa-solid fa-check text-3xl"></i>
    </div>

    <h1 class="text-2xl font-extrabold mt-6">Order Berhasil!</h1>

    <p class="text-slate-500 mt-2 text-sm">
        Pesanan kamu sudah kami terima dan sedang diproses.
    </p>

    <!-- ORDER INFO -->
    <div class="mt-6 bg-slate-50 p-4 rounded-xl text-left text-sm">
        <p><b>Order ID:</b> #<?= $order['id'] ?></p>
        <p><b>Total:</b> Rp <?= number_format($order['total_price'],0,',','.') ?></p>
        <p><b>Status:</b> <?= $order['status'] ?></p>
    </div>

    <!-- ITEMS -->
    <div class="mt-5 text-left">
        <h3 class="font-bold mb-2">Produk:</h3>

        <?php while ($i = mysqli_fetch_assoc($items)) : ?>
            <div class="flex justify-between text-sm py-1 border-b">
                <span><?= $i['name'] ?> (x<?= $i['quantity'] ?>)</span>
                <span>Rp <?= number_format($i['price'] * $i['quantity'],0,',','.') ?></span>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- BUTTON -->
    <div class="mt-6 flex gap-3">
        <a href="index.php"
           class="flex-1 bg-slate-200 py-3 rounded-xl font-bold">
            Belanja Lagi
        </a>

        <a href="orders.php"
           class="flex-1 bg-blue-600 text-white py-3 rounded-xl font-bold">
            Lihat Order
        </a>
    </div>

</div>

</body>
</html>