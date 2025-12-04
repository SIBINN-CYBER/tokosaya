<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Anda harus login untuk memberikan ulasan.';
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); // Redirect if not a POST request
    exit();
}

$product_id = $_POST['product_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$review_text = trim($_POST['review_text'] ?? '');
$customer_id = $_SESSION['user_id'];

// Basic validation
if (empty($product_id) || empty($rating) || !is_numeric($product_id) || !is_numeric($rating) || $rating < 1 || $rating > 5) {
    $_SESSION['error_message'] = 'Rating dan ID produk tidak valid.';
    header('Location: product_detail.php?id=' . htmlspecialchars($product_id));
    exit();
}

// Check if product exists
$stmt_product = $pdo->prepare("SELECT id FROM products WHERE id = ?");
$stmt_product->execute([$product_id]);
if (!$stmt_product->fetch()) {
    $_SESSION['error_message'] = 'Produk tidak ditemukan.';
    header('Location: index.php');
    exit();
}

// Check if user has already reviewed this product
$stmt_check_review = $pdo->prepare("SELECT id FROM product_reviews WHERE product_id = ? AND customer_id = ?");
$stmt_check_review->execute([$product_id, $customer_id]);
if ($stmt_check_review->fetch()) {
    $_SESSION['error_message'] = 'Anda sudah memberikan ulasan untuk produk ini.';
    header('Location: product_detail.php?id=' . htmlspecialchars($product_id));
    exit();
}

// Insert review into database
try {
    $stmt_insert = $pdo->prepare("INSERT INTO product_reviews (product_id, customer_id, rating, review_text) VALUES (?, ?, ?, ?)");
    if ($stmt_insert->execute([$product_id, $customer_id, $rating, $review_text])) {
        $_SESSION['success_message'] = 'Ulasan Anda berhasil dikirim!';
    } else {
        $_SESSION['error_message'] = 'Gagal mengirim ulasan. Silakan coba lagi.';
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Terjadi kesalahan database: ' . $e->getMessage();
    // Optionally log $e->getMessage() for debugging
}

header('Location: product_detail.php?id=' . htmlspecialchars($product_id));
exit();
?>
