<?php
session_start();
include 'includes/database.php';

// Redirect user if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: akun.php');
    exit();
}

$action = $_POST['action'] ?? '';

// Action to update basic profile info
if ($action === 'update_profile') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (empty($name)) {
        $_SESSION['error_message'] = 'Nama tidak boleh kosong.';
    } else {
        $stmt = $pdo->prepare("UPDATE customers SET name = ?, phone = ?, address = ? WHERE id = ?");
        if ($stmt->execute([$name, $phone, $address, $user_id])) {
            $_SESSION['success_message'] = 'Profil berhasil diperbarui.';
            $_SESSION['user_name'] = $name; // Update session name
        } else {
            $_SESSION['error_message'] = 'Gagal memperbarui profil. Silakan coba lagi.';
        }
    }
}

// Action to update password
if ($action === 'update_password') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];

    if (empty($current_password) || empty($new_password) || empty($confirm_new_password)) {
        $_SESSION['error_message'] = 'Semua field password harus diisi.';
    } elseif ($new_password !== $confirm_new_password) {
        $_SESSION['error_message'] = 'Konfirmasi password baru tidak cocok.';
    } elseif (strlen($new_password) < 8) {
        $_SESSION['error_message'] = 'Password baru minimal harus 8 karakter.';
    } else {
        // Fetch current user to verify password
        $stmt = $pdo->prepare("SELECT password FROM customers WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();

        if ($user && password_verify($current_password, $user['password'])) {
            // Current password is correct, hash and update new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_stmt = $pdo->prepare("UPDATE customers SET password = ? WHERE id = ?");
            if ($update_stmt->execute([$hashed_password, $user_id])) {
                $_SESSION['success_message'] = 'Password berhasil diubah.';
            } else {
                $_SESSION['error_message'] = 'Gagal mengubah password. Silakan coba lagi.';
            }
        } else {
            $_SESSION['error_message'] = 'Password saat ini yang Anda masukkan salah.';
        }
    }
}

header('Location: akun.php');
exit();
?>
