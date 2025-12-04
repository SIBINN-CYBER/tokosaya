<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BinnMart - Pesan Makanan Favoritmu</title>
    <link rel="icon" href="Logo.png" type="image/png">
    <link rel="apple-touch-icon" href="Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="assets/css/style.css?v=1.1" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">BinnMart</a>
        
        <?php
        $current_page = basename($_SERVER['PHP_SELF']);
        $hide_search_on_pages = ['akun.php', 'riwayat_pesanan.php', 'pesanan.php']; // Add other pages if needed
        if (!in_array($current_page, $hide_search_on_pages)):
        ?>
        <div class="mx-auto">
            <form action="index.php" method="GET" class="d-flex search-bar">
                <input class="form-control me-2" type="search" name="q" placeholder="Cari produk di BinnMart" aria-label="Search" value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i></button>
            </form>
        </div>
        <?php endif; ?>

        <div class="nav-icons d-flex align-items-center">

            <a href="keranjang.php" class="nav-icon-btn position-relative">
                <i class="fas fa-shopping-cart"></i>
                <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    <?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>
                </span>
            </a>

                        <?php if (isset($_SESSION['user_id'])): ?>
                <a href="akun.php" class="nav-icon-btn">
                    <i class="fas fa-user"></i>
                </a>
            <?php else: ?>
                <a href="register.php" class="nav-icon-btn">
                    <i class="fas fa-user"></i>
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main>