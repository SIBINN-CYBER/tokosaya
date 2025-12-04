<?php
session_start();
include 'includes/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: konfirmasi_pembayaran.php');
    exit();
}

$order_id = trim($_POST['order_id']);
$notes = trim($_POST['notes']);
$user_id = $_SESSION['user_id'];

// --- Validation ---
if (empty($order_id)) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'ID Pesanan tidak boleh kosong.'];
    header('Location: konfirmasi_pembayaran.php');
    exit();
}

// Check if the order exists and belongs to the user and is pending
$stmt = $pdo->prepare("SELECT id FROM orders WHERE id = ? AND status = 'Pending'");
$stmt->execute([$order_id]);
if ($stmt->rowCount() == 0) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'ID Pesanan tidak ditemukan, sudah dibayar, atau bukan milik Anda.'];
    header('Location: konfirmasi_pembayaran.php?order_id=' . htmlspecialchars($order_id));
    exit();
}

// Check if proof was uploaded
if (!isset($_FILES['payment_proof']) || $_FILES['payment_proof']['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Anda harus mengunggah bukti transfer.'];
    header('Location: konfirmasi_pembayaran.php?order_id=' . htmlspecialchars($order_id));
    exit();
}

// --- File Handling ---
$file = $_FILES['payment_proof'];
$target_dir = "assets/img/proofs/";
$max_size = 2 * 1024 * 1024; // 2MB
$allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];

// Create directory if it doesn't exist
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0755, true);
}

// Validate file size
if ($file['size'] > $max_size) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Ukuran file terlalu besar. Maksimal 2MB.'];
    header('Location: konfirmasi_pembayaran.php?order_id=' . htmlspecialchars($order_id));
    exit();
}

// Validate file type
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime_type = $finfo->file($file['tmp_name']);
if (!in_array($mime_type, $allowed_types)) {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Format file tidak valid. Hanya JPG, JPEG, PNG yang diizinkan.'];
    header('Location: konfirmasi_pembayaran.php?order_id=' . htmlspecialchars($order_id));
    exit();
}

// Generate unique filename
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$new_filename = 'proof_' . $order_id . '_' . time() . '.' . $extension;
$target_file = $target_dir . $new_filename;

// Move uploaded file
if (move_uploaded_file($file['tmp_name'], $target_file)) {
    // --- Database Insertion ---
    try {
        $pdo->beginTransaction();

        // Insert into payment_confirmations
        $stmt_confirm = $pdo->prepare("INSERT INTO payment_confirmations (order_id, proof_image, notes) VALUES (?, ?, ?)");
        $stmt_confirm->execute([$order_id, $new_filename, $notes]);

        // Update order status to 'Waiting Confirmation'
        $stmt_order = $pdo->prepare("UPDATE orders SET status = 'Waiting Confirmation' WHERE id = ?");
        $stmt_order->execute([$order_id]);

        $pdo->commit();

        $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Terima kasih! Konfirmasi pembayaran Anda untuk pesanan #' . $order_id . ' telah berhasil dikirim.'];
        header('Location: riwayat_pesanan.php');
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        // Optionally delete the uploaded file if DB operation fails
        if (file_exists($target_file)) {
            unlink($target_file);
        }
        $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Terjadi kesalahan database: ' . $e->getMessage()];
        error_log($e->getMessage()); // Log the error message
        header('Location: konfirmasi_pembayaran.php?order_id=' . htmlspecialchars($order_id));
        exit();
    }
} else {
    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Gagal mengunggah file. Silakan coba lagi.'];
    header('Location: konfirmasi_pembayaran.php?order_id=' . htmlspecialchars($order_id));
    exit();
}
?>
