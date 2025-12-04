<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Kelola Pesanan";
include '../includes/header_admin.php';

// Logika untuk update status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $update_stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    if ($update_stmt->execute([$status, $order_id])) {
        echo '<div class="alert alert-success">Status pesanan berhasil diperbarui.</div>';
    } else {
        echo '<div class="alert alert-danger">Gagal memperbarui status.</div>';
    }
}

?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Pesanan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Pesanan</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Daftar Pesanan Masuk
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->prepare("SELECT * FROM orders ORDER BY order_date DESC");
                    $stmt->execute();
                    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    if (count($orders) > 0) {
                        foreach ($orders as $row) {
                            echo '<tr>';
                            echo '<td>#' . $row['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['customer_name']) . '<br><small>' . htmlspecialchars($row['customer_phone']) . '</small></td>';
                            echo '<td>Rp ' . number_format($row['total_amount'], 0, ',', '.') . '</td>';
                            echo '<td>' . date('d M Y, H:i', strtotime($row['order_date'])) . '</td>';
                            echo '<td>';
                            echo '<form action="orders.php" method="post" class="d-flex">';
                            echo '<input type="hidden" name="order_id" value="' . $row['id'] . '">';
                            echo '<select name="status" class="form-select form-select-sm">';
                            $statuses = ['Pending', 'Waiting Confirmation', 'Dikemas', 'Dikirim', 'Selesai', 'Dibatalkan'];
                            foreach ($statuses as $status) {
                                $selected = ($row['status'] == $status) ? 'selected' : '';
                                echo '<option value="' . $status . '" ' . $selected . '>' . $status . '</option>';
                            }
                            echo '</select>';
                            echo '<button type="submit" name="update_status" class="btn btn-dark btn-sm ms-2">Update</button>';
                            echo '</form>';
                            echo '</td>';
                            echo '<td><a href="order_detail.php?id=' . $row['id'] . '" class="btn btn-secondary btn-sm">Detail</a></td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>';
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