<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];
$page_title = "Detail Pesanan #" . $order_id;

// Ambil data pesanan utama
$stmt_order = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt_order->execute([$order_id]);
$order = $stmt_order->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    header("Location: orders.php");
    exit();
}

// Ambil item-item pesanan
$stmt_items = $pdo->prepare("SELECT oi.*, p.name as product_name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

// Ambil data konfirmasi pembayaran jika ada
$stmt_confirmation = $pdo->prepare("SELECT * FROM payment_confirmations WHERE order_id = ? ORDER BY confirmed_at DESC LIMIT 1");
$stmt_confirmation->execute([$order_id]);
$confirmation = $stmt_confirmation->fetch(PDO::FETCH_ASSOC);

include '../includes/header_admin.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Pesanan #<?php echo $order_id; ?></h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="orders.php">Pesanan</a></li>
        <li class="breadcrumb-item active">Detail</li>
    </ol>

    <?php if ($confirmation): ?>
    <div class="card mb-4 bg-light">
        <div class="card-header bg-info text-white">
            <i class="fas fa-check-circle me-1"></i>
            Bukti Konfirmasi Pembayaran Diterima
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <h6 class="mb-3">Bukti Transfer:</h6>
                    <a href="../assets/img/proofs/<?php echo htmlspecialchars($confirmation['proof_image']); ?>" target="_blank">
                        <img src="../assets/img/proofs/<?php echo htmlspecialchars($confirmation['proof_image']); ?>" class="img-fluid rounded" alt="Bukti Transfer">
                    </a>
                </div>
                <div class="col-md-8">
                    <h6 class="mb-3">Detail:</h6>
                    <p><strong>Tanggal Konfirmasi:</strong> <?php echo date('d M Y, H:i', strtotime($confirmation['confirmed_at'])); ?></p>
                    <p><strong>Catatan Pelanggan:</strong></p>
                    <p class="p-2 bg-white rounded border"><?php echo !empty($confirmation['notes']) ? nl2br(htmlspecialchars($confirmation['notes'])) : '<em>Tidak ada catatan.</em>'; ?></p>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            Invoice
            <button class="btn btn-secondary btn-sm float-end" onclick="window.print()">Cetak</button>
        </div>
        <div class="card-body">
            <div class="row mb-4">
                <div class="col-sm-6">
                    <h6 class="mb-3">Kepada:</h6>
                    <div><strong><?php echo htmlspecialchars($order['customer_name']); ?></strong></div>
                    <div><?php echo nl2br(htmlspecialchars($order['customer_address'])); ?></div>
                    <div>Telepon: <?php echo htmlspecialchars($order['customer_phone']); ?></div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <h6 class="mb-3">Detail Pesanan:</h6>
                    <div><strong>ID Pesanan:</strong> #<?php echo $order['id']; ?></div>
                    <div><strong>Tanggal:</strong> <?php echo date('d M Y', strtotime($order['order_date'])); ?></div>
                    <div><strong>Status:</strong> <span class="badge bg-dark"><?php echo $order['status']; ?></span></div>
                    <div><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th class="text-center">Jumlah</th>
                            <th class="text-end">Harga Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                            <td class="text-center"><?php echo $item['quantity']; ?></td>
                            <td class="text-end">Rp <?php echo number_format($item['price'], 0, ',', '.'); ?></td>
                            <td class="text-end">Rp <?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end border-0"><strong>Total</strong></td>
                            <td class="text-end border-0"><strong>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
include '../includes/footer_admin.php';
?>