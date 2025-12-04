<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: riwayat_pesanan.php');
    exit();
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch order details, ensuring it belongs to the logged-in user
$order_stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$order_stmt->execute([$order_id]);
$order = $order_stmt->fetch(PDO::FETCH_ASSOC);

// If order doesn't exist or belong to the user, redirect
if (!$order) {
    header('Location: riwayat_pesanan.php');
    exit();
}

// Fetch order items
$items_stmt = $pdo->prepare("SELECT oi.*, p.name as product_name, p.image as product_image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$items_stmt->execute([$order_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);

$page_title = "Detail Pesanan #" . $order_id;
include 'includes/header.php';

function get_status_badge_class($status) {
    switch (strtolower($status)) {
        case 'pending': return 'bg-warning text-dark';
        case 'waiting confirmation': return 'bg-info text-dark';
        case 'dikemas': return 'bg-primary';
        case 'dikirim': return 'bg-success';
        case 'selesai': return 'bg-secondary';
        case 'dibatalkan': return 'bg-danger';
        default: return 'bg-light text-dark';
    }
}
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Detail Pesanan <span class="text-primary">#<?php echo $order['id']; ?></span></h2>
        <a href="riwayat_pesanan.php" class="btn btn-outline-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header py-3">
            <div class="row">
                <div class="col-md-4">
                    <strong>Tanggal Pesanan:</strong>
                    <p class="mb-0"><?php echo date('d F Y, H:i', strtotime($order['order_date'])); ?></p>
                </div>
                <div class="col-md-4">
                    <strong>Total Pembayaran:</strong>
                    <p class="mb-0 fw-bold">Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                </div>
                <div class="col-md-4">
                    <strong>Status:</strong>
                    <p class="mb-0"><span class="badge <?php echo get_status_badge_class($order['status']); ?>"><?php echo htmlspecialchars(ucwords($order['status'])); ?></span></p>
                </div>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="row">
                <!-- Shipping Details -->
                <div class="col-md-6 mb-4">
                    <h5>Alamat Pengiriman</h5>
                    <p class="mb-1"><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></p>
                    <p class="mb-1"><?php echo htmlspecialchars($order['customer_phone']); ?></p>
                    <p class="mb-0 text-muted"><?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></p>
                </div>
                <!-- Payment Method -->
                <div class="col-md-6 mb-4">
                    <h5>Metode Pembayaran</h5>
                    <p class="mb-0"><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $order['payment_method']))); ?></p>
                </div>
            </div>

            <hr>

            <!-- Order Items -->
            <h5 class="mb-3">Barang Pesanan</h5>
            <ul class="list-group list-group-flush">
                <?php foreach ($items as $item): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div class="d-flex align-items-center">
                            <img src="assets/img/<?php echo htmlspecialchars($item['product_image']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="img-thumbnail me-3" style="width: 75px; height: 75px; object-fit: cover;">
                            <div>
                                <h6 class="my-0"><?php echo htmlspecialchars($item['product_name']); ?></h6>
                                <small class="text-muted"><?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></small>
                            </div>
                        </div>
                        <span class="fw-bold">Rp <?php echo number_format($item['quantity'] * $item['price'], 0, ',', '.'); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card-footer bg-light d-flex justify-content-end">
            <strong class="fs-5">Total: Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong>
        </div>
    </div>

    <?php if (strtolower($order['status']) == 'pending'): ?>
        <div class="card mt-4 text-center bg-light-warning">
            <div class="card-body">
                <h5 class="card-title">Menunggu Pembayaran</h5>
                <p class="card-text">Pesanan Anda belum dibayar. Segera lakukan pembayaran dan konfirmasi untuk kami proses.</p>
                <a href="konfirmasi_pembayaran.php?order_id=<?php echo $order['id']; ?>" class="btn btn-success">Konfirmasi Pembayaran Sekarang</a>
            </div>
        </div>
    <?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>
