<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include 'includes/database.php';
include 'includes/header.php';

$user_id = $_SESSION['user_id'];

$orders_stmt = $pdo->prepare("SELECT * FROM orders ORDER BY order_date DESC");
$orders_stmt->execute();
$orders = $orders_stmt->fetchAll(PDO::FETCH_ASSOC);

// Function to get badge color based on status
function get_status_badge_class($status) {
    switch (strtolower($status)) {
        case 'pending':
            return 'bg-warning text-dark';
        case 'waiting confirmation':
            return 'bg-info text-dark';
        case 'dikemas':
            return 'bg-primary';
        case 'dikirim':
            return 'bg-success';
        case 'selesai':
            return 'bg-secondary';
        case 'dibatalkan':
            return 'bg-danger';
        default:
            return 'bg-light text-dark';
    }
}

?>

<div class="container my-5">
    <h2 class="mb-4">Riwayat Pesanan Saya</h2>

    <?php if (empty($orders)): ?>
        <div class="card text-center p-5 shadow-sm">
            <div class="card-body">
                <i class="fas fa-receipt fa-4x text-muted mb-3"></i>
                <h5 class="card-title">Anda Belum Memiliki Pesanan</h5>
                <p class="card-text">Semua pesanan yang Anda buat akan muncul di sini.</p>
                <a href="index.php" class="btn btn-primary mt-2">Mulai Belanja Sekarang</a>
            </div>
        </div>
    <?php else: ?>
        <div class="accordion" id="orderHistoryAccordion">
            <?php foreach ($orders as $order): ?>
                <div class="card mb-3 shadow-sm">
                    <div class="card-header p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Pesanan #<?php echo $order['id']; ?></h6>
                                <small class="text-muted">Tanggal: <?php echo date('d M Y', strtotime($order['order_date'])); ?></small>
                            </div>
                            <div>
                                <span class="badge <?php echo get_status_badge_class($order['status']); ?> fs-6"> 
                                    <?php echo htmlspecialchars(ucwords($order['status'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <p class="mb-1"><strong>Total Pembayaran:</strong> Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></p>
                                <p class="mb-0"><strong>Dikirim ke:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="detail_pesanan.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-primary btn-sm mb-2 w-100">Lihat Detail Pesanan</a>
                                <?php if (strtolower($order['status']) == 'pending'): ?>
                                    <a href="konfirmasi_pembayaran.php?order_id=<?php echo $order['id']; ?>" class="btn btn-success btn-sm w-100">Konfirmasi Pembayaran</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>