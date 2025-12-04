<?php
session_start();
include 'includes/database.php';

header('Content-Type: application/json');

$response = [
    'success' => false,
    'cart_count' => 0
];

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'Anda harus login untuk menambahkan produk ke keranjang.';
    $response['redirect_url'] = 'login.php'; // Provide a URL for client-side redirect
    echo json_encode($response);
    exit();
}

if (isset($_POST['product_id'])) {
    $id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1; // Get quantity, default to 1

    if ($quantity < 1) { // Ensure quantity is at least 1
        $quantity = 1;
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $quantity; // Add the specified quantity
    } else {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        
        if ($product = $stmt->fetch()) {
            $_SESSION['cart'][$id] = [
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'quantity' => $quantity // Use the specified quantity
            ];
        }
    }
    
    $response['success'] = true;
    $response['cart_count'] = count($_SESSION['cart']);
}

echo json_encode($response);
exit();
?>
