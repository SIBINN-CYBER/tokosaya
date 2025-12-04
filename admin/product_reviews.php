<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Ulasan Produk";
include '../includes/header_admin.php';
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Ulasan Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Ulasan Produk</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Daftar Ulasan Produk
        </div>
        <div class="card-body">
            <p>Halaman ini akan menampilkan daftar ulasan produk yang masuk.</p>
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID Ulasan</th>
                        <th>Produk</th>
                        <th>Pelanggan</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT pr.*, p.name as product_name, c.name as customer_name FROM product_reviews pr JOIN products p ON pr.product_id = p.id JOIN customers c ON pr.customer_id = c.id ORDER BY pr.created_at DESC");
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<tr>';
                            echo '<td>' . $row['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['product_name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['customer_name']) . '</td>';
                            echo '<td>' . $row['rating'] . ' <i class="fas fa-star text-warning"></i></td>';
                            echo '<td>' . nl2br(htmlspecialchars($row['review_text'])) . '</td>';
                            echo '<td>' . date('d M Y, H:i', strtotime($row['created_at'])) . '</td>';
                            echo '<td><a href="#" class="btn btn-danger btn-sm">Hapus</a></td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center">Belum ada ulasan produk.</td></tr>';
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