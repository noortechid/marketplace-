<?php
require "config/database.php";
require "helpers/auth.php";
checkLogin();

// Ambil produk + gambar
$search = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($search != '') {
    $search_safe = mysqli_real_escape_string($conn, $search);

    $products = mysqli_query($conn, "
        SELECT 
            products.*,
            product_images.image_url
        FROM products
        LEFT JOIN product_images 
            ON products.id = product_images.product_id
        WHERE products.name LIKE '%$search_safe%'
        ORDER BY products.created_at DESC
    ");
} else {
    $products = mysqli_query($conn, "
        SELECT 
            products.*,
            product_images.image_url
        FROM products
        LEFT JOIN product_images 
            ON products.id = product_images.product_id
        ORDER BY products.created_at DESC
    ");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link 
        rel="stylesheet" 
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >

    <link 
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" 
        rel="stylesheet"
    >

    <style>
        body{
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-700">

    <!-- Navbar -->
    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-center justify-between h-16">

                <!-- Search -->
                <div class="hidden md:flex flex-1 max-w-xl mx-10">
                    <div class="relative w-full">
                      <form method="GET" action="">
    <div class="relative w-full">
        <input 
            type="text"
            name="q"
            value="<?= htmlspecialchars($search) ?>"
            placeholder="Cari produk..."
            class="w-full pl-12 pr-4 py-3 rounded-2xl bg-slate-100 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition"
        >

        <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
    </div>
</form>

                        <i class="fa-solid fa-magnifying-glass absolute left-5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    </div>
                </div>

                <!-- Menu -->
                <div class="flex items-center gap-3">

                    <button class="relative w-11 h-11 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition">
                        <i class="fa-solid fa-cart-shopping text-slate-600"></i>

                        <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-rose-500 text-white text-[10px] flex items-center justify-center font-bold">
                            
                        </span>
                    </button>

                    <button class="w-11 h-11 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition shadow-lg shadow-blue-500/20">
                        <i class="fa-solid fa-user"></i>
                    </button>

                </div>
            </div>

        </div>
    </nav>

    <!-- Hero -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-600 via-indigo-600 to-violet-600 p-8 md:p-12">

            <div class="absolute top-0 right-0 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

            <div class="relative z-10 max-w-2xl">

                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 text-white text-sm font-medium backdrop-blur">
                    <i class="fa-solid fa-bolt"></i>
                    Marketplace Premium
                </span>

                <h1 class="mt-6 text-4xl md:text-5xl font-extrabold text-white leading-tight">
                    Belanja Produk
                    <span class="text-yellow-300">
                        Lebih Mudah
                    </span>
                    & Modern
                </h1>

                <p class="mt-4 text-blue-100 text-lg leading-relaxed">
                    Temukan berbagai produk terbaik dengan harga terjangkau dan kualitas terpercaya.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">

                    <button class="px-6 py-3 rounded-2xl bg-white text-blue-700 font-semibold hover:scale-105 transition">
                        Belanja Sekarang
                    </button>

                    <button class="px-6 py-3 rounded-2xl border border-white/30 text-white hover:bg-white/10 transition">
                        Jelajahi Produk
                    </button>

                </div>

            </div>
        </div>

    </section>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 mb-8">

            <div>
                <h2 class="text-3xl font-extrabold text-slate-800">
                    Produk Terbaru
                </h2>

                <p class="text-slate-500 mt-1">
                    Temukan produk pilihan terbaik hari ini
                </p>
            </div>

            <div class="flex items-center gap-3">

                <button class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-600 hover:border-blue-500 hover:text-blue-600 transition">
                    Terbaru
                </button>

                <button class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-600 hover:border-blue-500 hover:text-blue-600 transition">
                    Populer
                </button>

            </div>

        </div>
        <?php if ($search != ''): ?>
    <div class="mb-6 text-slate-600">
        Hasil pencarian untuk: 
        <span class="font-bold text-blue-600">
            <?= htmlspecialchars($search) ?>
        </span>
    </div>
<?php endif; ?>

        <!-- Product Grid -->
        <?php if (mysqli_num_rows($products) > 0): ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-7">

                <?php while ($p = mysqli_fetch_assoc($products)) : ?>

                    <div class="group bg-white rounded-3xl overflow-hidden border border-slate-200 hover:border-blue-300 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:shadow-blue-100">

                        <!-- Image -->
                        <div class="relative overflow-hidden">

                            <img 
                                src="uploads/products/<?= $p['image_url'] ?: 'default.jpg' ?>" 
                                alt="<?= $p['name'] ?>"
                                class="w-full h-64 object-cover group-hover:scale-110 transition duration-500"
                            >

                            <!-- Overlay -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>

                            <!-- Badge -->
                            <div class="absolute top-4 left-4">

                                <?php if($p['stock'] > 0): ?>

                                    <span class="px-3 py-1 rounded-full bg-emerald-500 text-white text-xs font-bold shadow-lg">
                                        Tersedia
                                    </span>

                                <?php else: ?>

                                    <span class="px-3 py-1 rounded-full bg-rose-500 text-white text-xs font-bold shadow-lg">
                                        Habis
                                    </span>

                                <?php endif; ?>

                            </div>

                            <!-- Favorite -->
                            <button class="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-slate-600 hover:text-rose-500 transition shadow-lg">
                                <i class="fa-regular fa-heart"></i>
                            </button>

                        </div>

                        <!-- Content -->
                        <div class="p-5">

                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-xs bg-blue-50 text-blue-600 px-3 py-1 rounded-full font-semibold">
                                    Product
                                </span>

                                <div class="flex items-center text-yellow-400 text-sm">
                                    <i class="fa-solid fa-star"></i>
                                    <span class="ml-1 text-slate-600 font-medium">
                                        4.9
                                    </span>
                                </div>
                            </div>

                            <h3 class="text-lg font-bold text-slate-800 line-clamp-2 min-h-[56px]">
                                <?= $p['name'] ?>
                            </h3>

                            <div class="mt-4 flex items-end justify-between">

                                <div>
                                    <p class="text-sm text-slate-400">
                                        Harga
                                    </p>

                                    <h4 class="text-2xl font-extrabold text-blue-600">
                                        Rp <?= number_format($p['price'], 0, ',', '.') ?>
                                    </h4>
                                </div>

                                <div class="text-right">
                                    <p class="text-sm text-slate-400">
                                        Stok
                                    </p>

                                    <p class="font-semibold text-slate-700">
                                        <?= $p['stock'] ?> unit
                                    </p>
                                </div>

                            </div>

                            <!-- Button -->
                            <div class="grid grid-cols-2 gap-3 mt-6">

                                <a 
                                    href="beli_product.php?id=<?= $p['id'] ?>"
                                    class="flex items-center justify-center gap-2 py-3 rounded-2xl bg-blue-600 text-white font-semibold hover:bg-blue-700 transition"
                                >
                                    <i class="fa-solid fa-bag-shopping"></i>
                                    Beli
                                </a>

                                <a 
                                    href="keranjang_product.php?id=<?= $p['id'] ?>"
                                    class="flex items-center justify-center gap-2 py-3 rounded-2xl border border-slate-200 text-slate-600 hover:border-rose-300 hover:text-rose-500 hover:bg-rose-50 transition"
                                >
                                    <i class="fa-solid fa-cart-plus"></i>
                                    Keranjang
                                </a>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <!-- Empty -->
            <div class="bg-white rounded-3xl border border-slate-200 py-20 text-center">

                <img 
                    src="https://illustrations.popsy.co/slate/shopping-bags.svg" 
                    alt="Kosong"
                    class="w-64 mx-auto mb-8"
                >

                <h3 class="text-3xl font-extrabold text-slate-800">
                    Produk Tidak Tersedia
                </h3>

                <p class="text-slate-500 mt-3">
                    Belum ada produk yang ditambahkan saat ini
                </p>

            </div>

        <?php endif; ?>

    </main>

</body>
</html>