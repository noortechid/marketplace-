<?php
require "config/database.php";
require "helpers/auth.php";
checkLogin();

$user_id = $_SESSION['user_id'];

$product_id = (int) $_POST['product_id'];
$qty = (int) $_POST['qty'];
$address = mysqli_real_escape_string($conn, $_POST['address']);
$payment = mysqli_real_escape_string($conn, $_POST['payment_method']);
$note = mysqli_real_escape_string($conn, $_POST['note'] ?? '');

/* 1. VALIDASI INPUT */
if ($product_id <= 0 || $qty <= 0) {
    die("Input tidak valid");
}

/* 2. AMBIL PRODUCT */
$product = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM products WHERE id = $product_id
"));

if (!$product) {
    die("Produk tidak ditemukan");
}

/* 3. CEK STOK */
if ($product['stock'] < $qty) {
    die("Stok tidak cukup");
}

/* 4. HITUNG TOTAL */
$total = $product['price'] * $qty;

/* 5. TRANSACTION (WAJIB) */
mysqli_begin_transaction($conn);

try {

    /* INSERT ORDER */
    mysqli_query($conn, "
        INSERT INTO orders 
        (user_id, total_price, status, address, payment_method, note, created_at)
        VALUES 
        ($user_id, $total, 'pending', '$address', '$payment', '$note', NOW())
    ");

    $order_id = mysqli_insert_id($conn);

    /* INSERT ORDER ITEM */
    mysqli_query($conn, "
        INSERT INTO order_items
        (order_id, product_id, quantity, price)
        VALUES
        ($order_id, $product_id, $qty, {$product['price']})
    ");

    /* REDUCE STOCK */
    mysqli_query($conn, "
        UPDATE products 
        SET stock = stock - $qty 
        WHERE id = $product_id
    ");

    mysqli_commit($conn);

    header("Location: success.php?order_id=$order_id");
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);
    die("Checkout gagal: " . $e->getMessage());
}

