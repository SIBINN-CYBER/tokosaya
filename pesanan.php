<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/database.php';
include 'includes/header.php';

if (!isset($_GET['id']) && !isset($_GET['status'])) {
    header('Location: akun.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if (isset($_GET['id'])) {
    $order_id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    $items_stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $items_stmt->execute([$order_id]);
    $items = $items_stmt->fetchAll();
} else if (isset($_GET['status'])) {
    $status = $_GET['status'];
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE status = ? AND user_id = ? ORDER BY order_date DESC");
    $stmt->execute([$status, $user_id]);
    $orders = $stmt->fetchAll();
}

?>

<div class="container">
    <?php if (isset($order)): ?>
        <h2>Detail Pesanan #<?php echo $order['id']; ?></h2>
        <div class="card mb-4">
            <div class="card-header">
                Pesanan Dibuat pada <?php echo date('d M Y H:i', strtotime($order['order_date'])); ?>
            </div>
            <div class="card-body">
                <h5 class="card-title">Informasi Pelanggan</h5>
                <p class="card-text"><strong>Nama:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                <p class="card-text"><strong>Alamat:</strong> <?php echo htmlspecialchars($order['customer_address']); ?></p>
                <p class="card-text"><strong>Telepon:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                <p class="card-text"><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                
                <hr>

                <h5 class="card-title">Ringkasan Pesanan</h5>
                <ul class="list-group mb-3">
                    <?php $grand_total = 0; ?>
                    <?php foreach ($items as $item): ?>
                        <?php $subtotal = $item['quantity'] * $item['price']; $grand_total += $subtotal; ?>
                        <li class="list-group-item d-flex align-items-center">
                            <img src="assets/img/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="flex-grow-1">
                                <h6 class="my-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                <small class="text-muted">Jumlah: <?php echo $item['quantity']; ?> x Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></small>
                            </div>
                            <span class="text-muted">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center bg-light">
                        <strong>Total Pesanan:</strong>
                        <strong>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></strong>
                    </li>
                </ul>
                <p><strong>Status Pesanan:</strong> <span class="badge bg-<?php echo ($order['status'] == 'Pending' ? 'warning' : ($order['status'] == 'Completed' ? 'success' : 'info')); ?>"><?php echo htmlspecialchars($order['status']); ?></span></p>
            </div>
        </div>
    <?php elseif (isset($orders)): ?>
        <h2>Pesanan dengan status "<?php echo htmlspecialchars($status); ?>"</h2>
        <div class="list-group">
            <?php foreach ($orders as $order): ?>
                <a href="pesanan.php?id=<?php echo $order['id']; ?>" class="list-group-item list-group-item-action flex-column align-items-start">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Order #<?php echo $order['id']; ?></h5>
                        <small><?php echo date('d M Y', strtotime($order['order_date'])); ?></small>
                    </div>
                    <p class="mb-1">Total: Rp <?php echo number_format($order['total_amount'], 2, ',', '.'); ?></p>
                    <small>Status: <?php echo htmlspecialchars($order['status']); ?></small>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Pesanan tidak ditemukan.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
