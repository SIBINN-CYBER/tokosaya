<?php
session_start();
include 'includes/database.php';
include 'includes/header.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error_message = "Alamat email tidak boleh kosong.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format email tidak valid.";
    } else {
        $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');

        $stmt = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
        $stmt->execute([$email]);
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($customer) {
            $token = bin2hex(random_bytes(32)); // Generate a random token
            $expires = date("Y-m-d H:i:s", strtotime('+1 hour')); // Token valid for 1 hour

            $update_stmt = $pdo->prepare("UPDATE customers SET reset_token = ?, reset_expires_at = ? WHERE id = ?");
            $update_stmt->execute([$token, $expires, $customer['id']]);

            // --- EMAIL SENDING LOGIC (PLACEHOLDER) ---
            // In a real application, you would send an email here.
            // For now, we'll just display the link.
            $reset_link = "http://localhost/toko_saya/reset_password.php?token=" . $token;
            $success_message = "Tautan reset password telah dikirim ke email Anda. (Simulasi: <a href=\"" . $reset_link . "\">" . $reset_link . "</a>)";
            // ------------------------------------------

        } else {
            $error_message = "Email tidak terdaftar.";
        }
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card my-5">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Lupa Password</h3>

                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?php echo $error_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success"><?php echo $success_message; ?></div>
                    <?php endif; ?>

                    <form action="forgot_password.php" method="post">
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Kirim Tautan Reset</button>
                        </div>
                    </form>
                    <div class="text-center mt-3">
                        <p>Ingat password Anda? <a href="login.php">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
