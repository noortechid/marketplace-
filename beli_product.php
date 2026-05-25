<?php
require "config/database.php";
require "helpers/auth.php";

checkLogin();

$product_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($product_id <= 0) {
    die("Produk tidak valid");
}

// ambil product
$product = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT p.*, s.store_name 
    FROM products p
    JOIN stores s ON p.store_id = s.id
    WHERE p.id = $product_id
"));

if (!$product) {
    die("Produk tidak ditemukan");
}

// gambar product
$images = mysqli_query($conn, "
    SELECT * FROM product_images WHERE product_id = $product_id
");

// rekomendasi (produk lain)
$recommend = mysqli_query($conn, "
    SELECT * FROM products 
    WHERE id != $product_id 
    ORDER BY RAND() 
    LIMIT 4
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= $product['name'] ?></title>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="bg-slate-100">

<div class="max-w-6xl mx-auto p-4 grid grid-cols-1 md:grid-cols-2 gap-8">

    <!-- IMAGE -->
    <div class="bg-white rounded-2xl p-4">
        <?php $img = mysqli_fetch_assoc($images); ?>
        <img src="uploads/products/<?= $img['image_url'] ?? 'default.jpg' ?>"
             class="w-full h-96 object-cover rounded-xl">

        <!-- thumbnail -->
        <div class="flex gap-2 mt-3">
            <?php while ($i = mysqli_fetch_assoc($images)): ?>
                <img src="uploads/products/<?= $i['image_url'] ?>"
                     class="w-16 h-16 object-cover rounded-lg border">
            <?php endwhile; ?>
        </div>
    </div>

    <!-- INFO -->
    <div class="bg-white rounded-2xl p-6">

        <h1 class="text-2xl font-bold"><?= $product['name'] ?></h1>

        <p class="text-sm text-slate-500 mt-1">
            Toko: <?= $product['store_name'] ?>
        </p>

        <!-- rating -->
        <div class="flex items-center gap-2 mt-3 text-yellow-400">
            <i class="fa-solid fa-star"></i>
            <span class="text-slate-600 text-sm">4.8 (128 review)</span>
        </div>

        <h2 class="text-3xl font-extrabold text-blue-600 mt-4">
            Rp <?= number_format($product['price'], 0, ',', '.') ?>
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Stok: <?= $product['stock'] ?>
        </p>

        <!-- DESCRIPTION -->
        <p class="mt-6 text-slate-600 leading-relaxed">
            <?= nl2br($product['description'] ?? 'Tidak ada deskripsi') ?>
        </p>

        <!-- BUTTON -->
       <!-- BUTTON -->
<div class="mt-8 flex gap-3">

    <button 
        onclick="openCheckout()"
        class="flex-1 bg-blue-600 text-white py-3 rounded-xl text-center font-bold hover:bg-blue-700"
    >
        Buy Now
    </button>

    <button class="px-5 py-3 border rounded-xl">
        <i class="fa-solid fa-cart-plus"></i>
    </button>

</div>
    </div>
</div>

<!-- REVIEW SECTION -->
<div class="max-w-6xl mx-auto p-4 mt-10 bg-white rounded-2xl">
    <h2 class="text-xl font-bold mb-4">Review</h2>

    <p class="text-sm text-slate-500">
        Belum ada review (nanti kita sambung ke tabel review)
    </p>
</div>

<!-- RECOMMENDATION -->
<div class="max-w-6xl mx-auto p-4 mt-10">

    <h2 class="text-xl font-bold mb-4">Produk Rekomendasi</h2>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <?php while ($r = mysqli_fetch_assoc($recommend)): ?>

            <a href="product.php?id=<?= $r['id'] ?>"
               class="bg-white p-3 rounded-xl hover:shadow">

                <img src="uploads/products/default.jpg"
                     class="w-full h-32 object-cover rounded-lg">

                <p class="text-sm font-bold mt-2">
                    <?= $r['name'] ?>
                </p>

                <p class="text-blue-600 font-bold text-sm">
                    Rp <?= number_format($r['price'], 0, ',', '.') ?>
                </p>

            </a>

        <?php endwhile; ?>

    </div>
</div>
<!-- BACKDROP -->
<div id="backdrop" class="hidden fixed inset-0 bg-black/50 z-40"></div>

<!-- BOTTOM SHEET -->
<div id="checkoutSheet"
     class="fixed bottom-0 left-0 right-0 z-50 translate-y-full transition-transform duration-300 bg-white rounded-t-3xl shadow-2xl p-6">

    <!-- HANDLE -->
    <div class="w-12 h-1.5 bg-slate-300 rounded-full mx-auto mb-4"></div>

    <!-- TITLE -->
    <h2 class="text-lg font-bold mb-1">Konfirmasi Produk</h2>
    <p class="text-sm text-slate-500 mb-4">
        Cek ulang sebelum lanjut checkout
    </p>

    <!-- PRODUCT INFO -->
    <div class="flex gap-4 items-center bg-slate-50 p-4 rounded-xl">
        <img src="uploads/products/default.jpg"
             class="w-16 h-16 rounded-lg object-cover">

        <div class="flex-1">
            <p class="font-bold text-sm"><?= $product['name'] ?></p>
            <p class="text-blue-600 font-bold text-sm">
                Rp <?= number_format($product['price'], 0, ',', '.') ?>
            </p>
        </div>
    </div>

    <!-- QTY -->
    <div class="mt-5">
        <label class="text-sm font-semibold">Jumlah</label>

        <div class="flex items-center gap-3 mt-2">
            <button onclick="changeQty(-1)"
                class="w-10 h-10 rounded-lg bg-slate-100 font-bold">-</button>

            <input id="qty" type="number" value="1"
                class="w-20 text-center border rounded-lg py-2">

            <button onclick="changeQty(1)"
                class="w-10 h-10 rounded-lg bg-slate-100 font-bold">+</button>
        </div>
    </div>

    <!-- TOTAL -->
    <div class="mt-5 flex justify-between font-bold">
        <span>Total</span>
        <span id="totalPrice" class="text-blue-600">
            Rp <?= number_format($product['price'], 0, ',', '.') ?>
        </span>
    </div>

    <!-- ACTION -->
    <div class="mt-6 flex gap-3">
        <button onclick="closeCheckout()"
            class="flex-1 py-3 border rounded-xl font-bold">
            Batal
        </button>

        <button onclick="goCheckout()"
            class="flex-1 py-3 bg-blue-600 text-white rounded-xl font-bold">
            Lanjut
        </button>
    </div>

</div>
<script>
const price = <?= $product['price'] ?>;

function openCheckout() {
    document.getElementById('checkoutSheet').classList.remove('translate-y-full');
    document.getElementById('backdrop').classList.remove('hidden');
}

function closeCheckout() {
    document.getElementById('checkoutSheet').classList.add('translate-y-full');
    document.getElementById('backdrop').classList.add('hidden');
}

document.getElementById('backdrop').onclick = closeCheckout;

function changeQty(val) {
    let qty = document.getElementById('qty');
    let newVal = parseInt(qty.value) + val;

    if (newVal < 1) newVal = 1;

    qty.value = newVal;
    updateTotal();
}

function updateTotal() {
    let qty = document.getElementById('qty').value;
    let total = qty * price;

    document.getElementById('totalPrice').innerText =
        "Rp " + total.toLocaleString('id-ID');
}

function goCheckout() {
    let qty = document.getElementById('qty').value;
    window.location.href = "checkout.php?id=<?= $product['id'] ?>&qty=" + qty;
}
</script>
</body>
</html>