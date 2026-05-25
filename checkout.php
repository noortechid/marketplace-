<?php
require "config/database.php";
require "helpers/auth.php";
checkLogin();

$user_id = $_SESSION['user_id'];

$product_id = (int) $_GET['id'];
$qty = (int) ($_GET['qty'] ?? 1);

if ($product_id <= 0 || $qty <= 0) {
    die("Data tidak valid");
}

// ambil product
$product = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT * FROM products WHERE id = $product_id
"));

if (!$product) {
    die("Produk tidak ditemukan");
}

$total = $product['price'] * $qty;
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Checkout</title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-100">

<div class="max-w-4xl mx-auto p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- LEFT: FORM -->
    <form action="process_checkout.php" method="POST"
          class="md:col-span-2 bg-white p-6 rounded-2xl space-y-5">

        <h2 class="text-xl font-bold">Checkout</h2>

        <input type="hidden" name="product_id" value="<?= $product_id ?>">
        <input type="hidden" name="qty" value="<?= $qty ?>">

        <!-- ALAMAT -->
        <div>
            <label class="text-sm font-semibold">Alamat Pengiriman</label>
            <textarea name="address" required
                class="w-full border rounded-xl p-3 mt-2"
                placeholder="Masukkan alamat lengkap"></textarea>
        </div>

        <!-- PAYMENT -->
        <div>
            <label class="text-sm font-semibold">Metode Pembayaran</label>

            <select name="payment_method"
                class="w-full border rounded-xl p-3 mt-2" required>
                <option value="">Pilih metode</option>
                <option value="cod">COD (Bayar di tempat)</option>
                <option value="transfer">Transfer Bank</option>
                <option value="ewallet">E-Wallet</option>
            </select>
        </div>

        <!-- NOTE -->
        <div>
            <label class="text-sm font-semibold">Catatan (optional)</label>
            <input type="text" name="note"
                class="w-full border rounded-xl p-3 mt-2"
                placeholder="Contoh: warna hitam ukuran L">
        </div>

        <button class="w-full bg-blue-600 text-white py-3 rounded-xl font-bold">
            Buat Pesanan
        </button>

    </form>

    <!-- RIGHT: SUMMARY -->
    <div class="bg-white p-6 rounded-2xl h-fit">

        <h3 class="font-bold mb-4">Ringkasan Pesanan</h3>

        <div class="space-y-3 text-sm">

            <p class="flex justify-between">
                <span>Produk</span>
                <span class="font-semibold"><?= $product['name'] ?></span>
            </p>

            <p class="flex justify-between">
                <span>Harga</span>
                <span>Rp <?= number_format($product['price'],0,',','.') ?></span>
            </p>

            <p class="flex justify-between">
                <span>Qty</span>
                <span><?= $qty ?></span>
            </p>

            <hr>

            <p class="flex justify-between text-lg font-bold">
                <span>Total</span>
                <span class="text-blue-600">
                    Rp <?= number_format($total,0,',','.') ?>
                </span>
            </p>

        </div>
    </div>

</div>

</body>
</html>