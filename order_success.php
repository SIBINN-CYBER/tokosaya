<?php
session_start();
include 'includes/database.php';
include 'includes/config.php'; // Include the new config file

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['order_id'])) {
    header('Location: index.php'); // Redirect if no order ID is provided
    exit();
}

$order_id = $_GET['order_id'];
$user_id = $_SESSION['user_id'];

// Fetch order details
$order_stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->execute([$order_id]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header('Location: index.php'); // Redirect if order not found or doesn't belong to user
    exit();
}

// Fetch order items
$items_stmt = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image as product_image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items_stmt->execute([$order_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Pesanan Berhasil";
include 'includes/header.php';
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card text-center shadow-lg">
                <div class="card-header bg-success text-white">
                    <h3 class="mb-0"><i class="fas fa-check-circle"></i> Pesanan Berhasil Dibuat!</h3>
                </div>
                <div class="card-body">
                    <p class="lead">Terima kasih telah berbelanja di BinnMart.</p>
                    <p>Pesanan Anda dengan ID <strong>#<?php echo htmlspecialchars($order['id']); ?></strong> telah berhasil diproses.</p>
                    <p>Total yang harus dibayar: <strong class="h5">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong></p>
                    
                    <div class="alert alert-info mt-3">
                        <h5 class="alert-heading">Instruksi Pembayaran</h5>
                        <p>Silakan lakukan pembayaran ke salah satu akun berikut:</p>
                        <?php
                        $payment_method_key = $order['payment_method'];
                        if (isset($payment_methods[$payment_method_key])) {
                            $method_details = $payment_methods[$payment_method_key];
                            echo '<p class="mb-0"><strong>' . htmlspecialchars($method_details['name']) . ':</strong><br>' . $method_details['details'] . '</p>';
                        } else {
                            echo '<p>Metode pembayaran tidak valid. Silakan hubungi admin.</p>';
                        }
                        ?>
                        <hr>
                        <p class="mb-0 text-danger">PENTING: Mohon lakukan pembayaran dalam 1x24 jam dan konfirmasikan pembayaran Anda agar pesanan dapat segera kami proses.</p>
                    </div>

                    <hr>

                    <h5 class="mb-3">Ringkasan Pesanan Anda:</h5>
                    <ul class="list-group mb-3">
                        <?php $grand_total = 0; ?>
                        <?php foreach ($items as $item): ?>
                            <?php $subtotal = $item['quantity'] * $item['price']; $grand_total += $subtotal; ?>
                            <li class="list-group-item d-flex align-items-center">
                                <img src="assets/img/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="img-thumbnail me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                <div class="flex-grow-1 text-start">
                                    <h6 class="my-0"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                    <small class="text-muted">Jumlah: <?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></small>
                                </div>
                                <span class="text-muted">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                            </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                            <strong>Total Pembayaran:</strong>
                            <strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong>
                        </li>
                    </ul>

                    <div class="text-center mt-4">
                        <a href="riwayat_pesanan.php" class="btn btn-outline-secondary"><i class="fas fa-history"></i> Lihat Riwayat Pesanan</a>
                        <a href="index.php" class="btn btn-primary ms-2"><i class="fas fa-home"></i> Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>