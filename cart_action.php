<?php
session_start();
include 'includes/database.php';

// Cek jika tidak ada aksi, redirect ke home
if (!isset($_GET['action'])) {
    header("Location: index.php");
    exit();
}

$action = $_GET['action'];

switch ($action) {
    case 'add':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            if (isset($_SESSION['cart'][$id])) {
                // Jika produk sudah ada di keranjang, tambah jumlahnya
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                // Jika belum ada, ambil dari DB dan tambahkan ke keranjang
                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
                $stmt->execute([$id]);
                if ($product = $stmt->fetch()) {
                    $_SESSION['cart'][$id] = [
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => 1
                    ];
                }
            }
        }
        header("Location: keranjang.php");
        break;

    case 'update':
        if (isset($_POST['update_cart'])) {
            foreach ($_POST['quantities'] as $id => $quantity) {
                if ($quantity <= 0) {
                    unset($_SESSION['cart'][$id]);
                } else {
                    $_SESSION['cart'][$id]['quantity'] = $quantity;
                }
            }
        }
        header("Location: keranjang.php");
        break;

    case 'remove':
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            unset($_SESSION['cart'][$id]);
        }
        header("Location: keranjang.php");
        break;

    case 'clear':
        unset($_SESSION['cart']);
        header("Location: keranjang.php");
        break;

    default:
        header("Location: index.php");
}

exit();
?>