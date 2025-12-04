<?php
session_start();
include '../includes/database.php';

// Cek jika admin belum login, redirect ke halaman login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Kelola Produk";
include '../includes/header_admin.php';

// Logika untuk hapus produk
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    if ($stmt->execute([$id_to_delete])) {
        echo '<div class="alert alert-success">Produk berhasil dihapus.</div>';
    } else {
        echo '<div class="alert alert-danger">Gagal menghapus produk.</div>';
    }
}

?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Produk</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Produk</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i>
            Daftar Produk
            <a href="product_form.php" class="btn btn-primary btn-sm float-end">Tambah Produk</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<tr>';
                            echo '<td>' . $row['id'] . '</td>';
                            echo '<td><img src="../assets/img/' . $row['image'] . '" width="80"></td>';
                            echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['category']) . '</td>';
                            echo '<td>Rp ' . number_format($row['price'], 0, ',', '.') . '</td>';
                            echo '<td>' . ($row['stock'] ?? 'N/A') . '</td>';
                            echo '<td>';
                            echo '<a href="product_form.php?edit=' . $row['id'] . '" class="btn btn-secondary btn-sm">Edit</a> ';
                            echo '<a href="products.php?delete=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus produk ini?\')">Hapus</a>';
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">Belum ada produk.</td></tr>';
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
