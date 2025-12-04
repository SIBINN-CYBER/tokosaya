<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'includes/database.php';

// If customer is not logged in, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$customer_id = $_SESSION['user_id'];

// Fetch customer data
$stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
$stmt->execute([$customer_id]);
$customer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$customer) {
    // Customer not found, destroy session and redirect to login
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

$update_message = '';
$update_error = '';

// Handle profile update form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $new_name = trim($_POST['name']);
    $new_email = trim($_POST['email']);
    $new_address = trim($_POST['address']);
    $new_phone = trim($_POST['phone']);

    // Basic validation
    if (empty($new_name) || empty($new_email) || empty($new_address) || empty($new_phone)) {
        $update_error = "Semua kolom harus diisi.";
    } elseif (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
        $update_error = "Format email tidak valid.";
    } else {
        // Check if email already exists for another user
        $stmt_check_email = $pdo->prepare("SELECT id FROM customers WHERE email = ? AND id != ?");
        $stmt_check_email->execute([$new_email, $customer_id]);
        if ($stmt_check_email->fetch()) {
            $update_error = "Email ini sudah digunakan oleh pengguna lain.";
        } else {
            $stmt_update = $pdo->prepare("UPDATE customers SET name = ?, email = ?, address = ?, phone = ? WHERE id = ?");
            if ($stmt_update->execute([$new_name, $new_email, $new_address, $new_phone, $customer_id])) {
                $update_message = "Profil berhasil diperbarui.";
                // Re-fetch customer data to display updated info immediately
                $stmt = $pdo->prepare("SELECT * FROM customers WHERE id = ?");
                $stmt->execute([$customer_id]);
                $customer = $stmt->fetch(PDO::FETCH_ASSOC);
                // Update session username if name changed
                $_SESSION['username'] = $customer['name'];
            } else {
                $update_error = "Gagal memperbarui profil. Silakan coba lagi.";
            }
        }
    }
}

// Fetch order history
$stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$stmt_orders->execute([$customer_id]);
$orders = $stmt_orders->fetchAll(PDO::FETCH_ASSOC);


include 'includes/header.php';
?>

<div class="container my-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-user-circle fa-5x mb-3"></i>
                    <h5 class="card-title"><?php echo htmlspecialchars($customer['name']); ?></h5>
                    <p class="card-text text-muted"><?php echo htmlspecialchars($customer['email']); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <ul class="nav nav-tabs mb-3" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab" aria-controls="orders" aria-selected="true">Riwayat Pesanan</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="settings-tab" data-bs-toggle="tab" data-bs-target="#settings" type="button" role="tab" aria-controls="settings" aria-selected="false">Pengaturan Profil</button>
                </li>
            </ul>
            <div class="tab-content" id="profileTabsContent">
                <div class="tab-pane fade show active" id="orders" role="tabpanel" aria-labelledby="orders-tab">
                    <h3>Riwayat Pesanan</h3>
                    <div class="card">
                        <div class="card-body">
                            <?php if (count($orders) > 0): ?>
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID Pesanan</th>
                                            <th>Tanggal</th>
                                            <th>Total</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($orders as $order): ?>
                                            <tr>
                                                <td>#<?php echo $order['id']; ?></td>
                                                <td><?php echo date('d M Y', strtotime($order['order_date'])); ?></td>
                                                <td>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></td>
                                                <td><span class="badge bg-primary"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>Anda belum memiliki riwayat pesanan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div> <!-- Closes the orders tab-pane -->

                <div class="tab-pane fade" id="settings" role="tabpanel" aria-labelledby="settings-tab">
                    <h3>Pengaturan Profil</h3>
                    <div class="card">
                        <div class="card-body">
                            <?php if ($update_message): ?>
                                <div class="alert alert-success"><?php echo $update_message; ?></div>
                            <?php endif; ?>
                            <?php if ($update_error): ?>
                                <div class="alert alert-danger"><?php echo $update_error; ?></div>
                            <?php endif; ?>
                            <form action="profile.php" method="POST">
                                <input type="hidden" name="update_profile" value="1">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($customer['name']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="address" class="form-label">Alamat Lengkap</label>
                                    <textarea class="form-control" id="address" name="address" rows="3" required><?php echo htmlspecialchars($customer['address']); ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Nomor Telepon</label>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($customer['phone']); ?>" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </form>
                        </div>
                    </div>
                </div> <!-- Closes the settings tab-pane -->
            </div> <!-- Closes the tab-content -->
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>
