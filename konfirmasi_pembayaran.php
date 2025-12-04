<?php
session_start();
include 'includes/database.php';
include 'includes/header.php';

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=konfirmasi_pembayaran.php');
    exit();
}

$order_id_prefill = isset($_GET['order_id']) ? htmlspecialchars($_GET['order_id']) : '';

?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Konfirmasi Pembayaran</h4>
                </div>
                <div class="card-body">
                    <p class="card-text">Silakan isi form di bawah ini untuk mengonfirmasi pembayaran Anda. Pastikan ID Pesanan sudah benar.</p>
                    
                    <?php if (isset($_SESSION['flash_message'])): ?>
                        <div class="alert alert-<?php echo $_SESSION['flash_message']['type']; ?> alert-dismissible fade show" role="alert">
                            <?php echo $_SESSION['flash_message']['message']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        <?php unset($_SESSION['flash_message']); ?>
                    <?php endif; ?>

                    <form action="proses_konfirmasi.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="order_id" class="form-label">ID Pesanan</label>
                            <input type="text" class="form-control" id="order_id" name="order_id" value="<?php echo $order_id_prefill; ?>" required>
                            <div class="form-text">Contoh: 123</div>
                        </div>
                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">Upload Bukti Transfer</label>
                            <input class="form-control" type="file" id="payment_proof" name="payment_proof" accept="image/jpeg, image/png, image/jpg" required>
                            <div class="form-text">Format file: JPG, JPEG, PNG. Ukuran maks: 2MB.</div>
                        </div>
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Kirim Konfirmasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
