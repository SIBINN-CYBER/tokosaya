<?php
session_start();
include '../includes/database.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Kelola Admin";
include '../includes/header_admin.php';

$current_admin_id = $_SESSION['admin_id'];

// Logika untuk hapus admin
if (isset($_GET['delete'])) {
    $id_to_delete = $_GET['delete'];
    if ($id_to_delete == $current_admin_id) {
        echo '<div class="alert alert-danger">Anda tidak dapat menghapus akun Anda sendiri.</div>';
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        if ($stmt->execute([$id_to_delete])) {
            echo '<div class="alert alert-success">Admin berhasil dihapus.</div>';
        } else {
            echo '<div class="alert alert-danger">Gagal menghapus admin.</div>';
        }
    }
}

?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Kelola Admin</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
        <li class="breadcrumb-item active">Admin</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-users me-1"></i>
            Daftar Admin
            <a href="user_form.php" class="btn btn-primary btn-sm float-end">Tambah Admin</a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT id, username FROM users ORDER BY id ASC");
                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo '<tr>';
                            echo '<td>' . $row['id'] . '</td>';
                            echo '<td>' . htmlspecialchars($row['username']) . '</td>';
                            echo '<td>';
                            if ($row['id'] == $current_admin_id) {
                                echo '<button class="btn btn-danger btn-sm" disabled>Hapus</button>';
                            } else {
                                echo '<a href="users.php?delete=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus admin ini?\')">Hapus</a>';
                            }
                            echo '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="3" class="text-center">Belum ada admin.</td></tr>';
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
