<?php
session_start();
include 'includes/database.php';
include 'includes/header.php';

$error_message = '';
$success_message = '';
$token_valid = false;
$customer_id = null;

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $stmt = $pdo->prepare("SELECT id, reset_expires_at FROM customers WHERE reset_token = ?");
    $stmt->execute([$token]);
    $customer = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($customer) {
        $expires_at = strtotime($customer['reset_expires_at']);
        if ($expires_at > time()) {
            $token_valid = true;
            $customer_id = $customer['id'];
        } else {
            $error_message = "Tautan reset password telah kedaluwarsa.";
        }
    } else {
        $error_message = "Tautan reset password tidak valid.";
    }
} else {
    $error_message = "Token reset password tidak ditemukan.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $token_valid) {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($password)) {
        $error_message = "Password tidak boleh kosong.";
    } elseif (strlen($password) < 8) {
        $error_message = "Password minimal 8 karakter.";
    } elseif ($password !== $confirm_password) {
        $error_message = "Konfirmasi password tidak cocok.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $update_stmt = $pdo->prepare("UPDATE customers SET password = ?, reset_token = NULL, reset_expires_at = NULL WHERE id = ?");
        if ($update_stmt->execute([$hashed_password, $customer_id])) {
            $success_message = "Password Anda berhasil direset. Silakan <a href=\"login.php\">login</a>.";
            $token_valid = false; // Invalidate form after successful reset
        } else {
            $error_message = "Gagal mereset password. Silakan coba lagi.";
        }
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card my-5">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Reset Password</h3>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>

                    <?php if ($token_valid): ?>
                        <form action="reset_password.php?token=<?php echo htmlspecialchars($token); ?>" method="post">
                            <div class="mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </form>
                    <?php elseif (empty($error_message) && empty($success_message)): ?>
                        <p class="text-center">Silakan gunakan tautan reset password yang valid dari email Anda.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>