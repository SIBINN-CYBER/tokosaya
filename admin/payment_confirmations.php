<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Konfirmasi Pembayaran";
include '../includes/header_admin.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Konfirmasi Pembayaran</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Konfirmasi Pembayaran</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Daftar Konfirmasi Pembayaran
        </div>
        <div class="card-body">
            <p>Halaman ini akan menampilkan daftar konfirmasi pembayaran yang masuk.</p>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Konfirmasi</th>
                        <th>ID Pesanan</th>
                        <th>Bukti Gambar</th>
                        <th>Catatan</th>
                        <th>Tanggal Konfirmasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT pc.*, o.customer_name FROM payment_confirmations pc JOIN orders o ON pc.order_id = o.id ORDER BY pc.confirmed_at DESC");
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<tr>';
                            echo '<td>' . $row['id'] . '</td>';
                            echo '<td><a href="order_detail.php?id=' . $row['order_id'] . '">#' . $row['order_id'] . '</a></td>';
                            echo '<td><a href="../assets/img/proofs/' . $row['proof_image'] . '" target="_blank"><img src="../assets/img/proofs/' . $row['proof_image'] . '" width="100"></a></td>';
                            echo '<td>' . htmlspecialchars($row['notes']) . '</td>';
                            echo '<td>' . date('d M Y, H:i', strtotime($row['confirmed_at'])) . '</td>';
                            echo '<td><a href="#" class="btn btn-info btn-sm">Verifikasi</a></td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada konfirmasi pembayaran.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include '../includes/footer_admin.php';
?>