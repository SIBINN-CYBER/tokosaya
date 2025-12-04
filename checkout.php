<?php
session_start();
include 'includes/database.php';
include 'includes/config.php'; // Include the new config file

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$checkout_items = []; // This will hold the items for the current checkout process

// This logic now correctly handles the population of checkout_items
// either from a new POST request from the cart, a buy_now GET request, or from the session on a page refresh.

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['selected_products'])) {
    // Case 1: Coming from keranjang.php with selected products
    $_SESSION['checkout_cart'] = [];
    foreach ($_POST['selected_products'] as $product_id) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['checkout_cart'][$product_id] = $_SESSION['cart'][$product_id];
        }
    }
} elseif (isset($_GET['buy_now_product_id']) && isset($_GET['buy_now_quantity'])) {
    // Case 2: Coming from a "Buy Now" button
    $buy_now_product_id = (int)$_GET['buy_now_product_id'];
    $buy_now_quantity = (int)$_GET['buy_now_quantity'];
    $buy_now_quantity = $buy_now_quantity < 1 ? 1 : $buy_now_quantity;

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$buy_now_product_id]);
    
    if ($product = $stmt->fetch()) {
        $_SESSION['checkout_cart'] = []; // Clear session cart for buy now
        $_SESSION['checkout_cart'][$buy_now_product_id] = [
            'name' => $product['name'],
            'price' => $product['price'],
            'image' => $product['image'],
            'quantity' => $buy_now_quantity
        ];
    } else {
        header("Location: index.php?error=productnotfound");
        exit();
    }
} 
// Case 3: Refreshing the checkout page or form validation failure, use existing session data
$checkout_items = isset($_SESSION['checkout_cart']) ? $_SESSION['checkout_cart'] : [];


// If checkout items are empty after all checks, THEN redirect.
if (empty($checkout_items)) {
    header("Location: keranjang.php?error=noselection");
    exit();
}

// Calculate total based on the current checkout items
$total = 0;
foreach ($checkout_items as $id => $item) {
    $total += $item['price'] * $item['quantity'];
}


// STEP 4: Process the order form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['customer_name'])) {
    $name = $_POST['customer_name'];
    $address = $_POST['customer_address'];
    $phone = $_POST['customer_phone'];
    $payment_method = $_POST['payment_method'];

    try {
        $pdo->beginTransaction();

        // 1. Check stock availability first
        $stock_sufficient = true;
        foreach ($checkout_items as $product_id => $item) {
            $stmt_stock = $pdo->prepare("SELECT stock FROM products WHERE id = ? FOR UPDATE");
            $stmt_stock->execute([$product_id]);
            $product_stock = $stmt_stock->fetchColumn();

            if ($product_stock === false || $product_stock < $item['quantity']) {
                $stock_sufficient = false;
                $error_message = "Maaf, stok untuk produk '" . htmlspecialchars($item['name']) . "' tidak mencukupi.";
                break; // Exit the loop immediately
            }
        }

        if ($stock_sufficient) {
            // 2. Insert into orders table
            $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_address, customer_phone, total_amount, payment_method) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$name, $address, $phone, $total, $payment_method]);
            $order_id = $pdo->lastInsertId();

            // 3. Insert each item and update stock
            $stmt_items = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_update_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            foreach ($checkout_items as $product_id => $item) {
                $stmt_items->execute([$order_id, $product_id, $item['quantity'], $item['price']]);
                $stmt_update_stock->execute([$item['quantity'], $product_id]);
            }

            // 4. Clear cart if necessary
            if (!isset($_GET['buy_now_product_id'])) {
                foreach ($checkout_items as $product_id => $item) {
                    unset($_SESSION['cart'][$product_id]);
                }
                unset($_SESSION['checkout_cart']);
            }

            // 5. Commit transaction and redirect
            $pdo->commit();
            header("Location: order_success.php?order_id=" . $order_id);
            exit();
        } else {
            // If stock is not sufficient, rollback and show error (already set)
            $pdo->rollBack();
        }

    } catch (Exception $e) {
        $pdo->rollBack();
        $error_message = "Terjadi kesalahan teknis saat memproses pesanan Anda. Silakan coba lagi.";
        error_log($e->getMessage()); // Optional: log error for debugging
    }
}

// Pre-fill form if user is logged in
$user_data = [
    'username' => '',
    'address' => '',
    'phone' => ''
];
if (isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $stmt_user = $pdo->prepare("SELECT name, address, phone FROM customers WHERE id = ?");
    $stmt_user->execute([$user_id]);
    if ($data = $stmt_user->fetch(PDO::FETCH_ASSOC)) {
        $user_data['username'] = $data['name']; // Map customer name to username for form pre-fill
        $user_data['address'] = $data['address'];
        $user_data['phone'] = $data['phone'];
    }
}

include 'includes/header_checkout.php';
?>

<div class="container">
    <div class="row g-5">
        <div class="col-md-7">
            <h4 class="mb-3">Alamat Pengiriman</h4>
            <div class="card">
                <div class="card-body">
                    <?php if (isset($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    <form action="checkout.php" method="post" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="customer_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?php echo htmlspecialchars($user_data['username']); ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="customer_address" class="form-label">Alamat Lengkap</label>
                                <textarea class="form-control" id="customer_address" name="customer_address" rows="3" required><?php echo htmlspecialchars($user_data['address']); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label for="customer_phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="customer_phone" name="customer_phone" value="<?php echo htmlspecialchars($user_data['phone']); ?>" required>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h4 class="mb-3">Metode Pembayaran</h4>
                        <div class="my-3">
                            <?php
                            $first_method = true;
                            foreach ($payment_methods as $key => $method):
                            ?>
                                                                                                <div class="form-check d-flex align-items-center mb-2">
                                                                                                    <input id="<?php echo strtolower($key); ?>" name="payment_method" type="radio" class="form-check-input" value="<?php echo htmlspecialchars($key); ?>" <?php echo $first_method ? 'checked' : ''; ?> required>
                                                                                                    <label class="form-check-label ms-2" for="<?php echo strtolower($key); ?>">
                                                                                                        <?php echo htmlspecialchars($method['name']); ?>
                                                                                                        <?php if (!empty($method['image'])):
                                                                                                        ?>
                                                                                                            <img src="<?php echo htmlspecialchars($method['image']); ?>" alt="<?php echo htmlspecialchars($method['name']); ?>" class="ms-2" style="height: 24px; vertical-align: middle;">
                                                                                                        <?php endif; ?>
                                                                                                    </label>
                                                                                                </div>                            <?php
                                $first_method = false;
                            endforeach;
                            ?>
                        </div>

                        <hr class="my-4">

                        <button class="w-100 btn btn-primary btn-lg" type="submit">Konfirmasi dan Buat Pesanan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-5">
            <h4 class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-primary">Ringkasan Pesanan</span>
                <span class="badge bg-primary rounded-pill"><?php echo count($checkout_items); ?></span>
            </h4>
            <div class="card">
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <?php foreach ($checkout_items as $id => $item): ?>
                            <li class="list-group-item d-flex justify-content-between lh-sm">
                                <div>
                                    <h6 class="my-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <small class="text-muted">Jumlah: <?php echo $item['quantity']; ?></small>
                                </div>
                                <span class="text-muted">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Total (IDR)</span>
                            <strong>Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
