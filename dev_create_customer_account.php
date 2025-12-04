<?php
// This is a temporary development script.
// PLEASE DELETE THIS FILE IMMEDIATELY AFTER USE.

include 'includes/database.php';

$name = 'ahmad subarjo';
$email = 'barjosuahmad1@gmail.com';
$password = 'barjo123'; // User provided password

echo "<h1>Create Customer Account</h1>";
echo "<p>Attempting to create account for: <strong>" . htmlspecialchars($name) . "</strong> (" . htmlspecialchars($email) . ")</p>";

try {
    // --- Check if user already exists ---
    $stmt_check = $pdo->prepare("SELECT id FROM customers WHERE email = ?");
    $stmt_check->execute([$email]);
    if ($stmt_check->fetch()) {
        echo "<p style='color:orange;'><strong>Warning:</strong> Akun dengan email <strong>" . htmlspecialchars($email) . "</strong> sudah ada.</p>";
        echo "<p>Anda bisa langsung mencoba login.</p>";
    } else {
        // --- Create new user ---
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt_insert = $pdo->prepare("INSERT INTO customers (name, email, password) VALUES (?, ?, ?)");

        if ($stmt_insert->execute([$name, $email, $hashed_password])) {
            echo "<p style='color:green;'><strong>Sukses!</strong> Akun pelanggan berhasil dibuat.</p>";
            echo "<ul>";
            echo "<li><strong>Email:</strong> " . htmlspecialchars($email) . "</li>";
            echo "<li><strong>Password:</strong> " . htmlspecialchars($password) . "</li>";
            echo "</ul>";
        } else {
            echo "<p style='color:red;'><strong>Error:</strong> Gagal membuat akun. Terjadi kesalahan pada database.</p>";
        }
    }
} catch (PDOException $e) {
    echo "<p style='color:red;'><strong>Database Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'><strong>General Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<p><a href='login.php'>Klik di sini untuk login sekarang</a></p>";
echo "<hr>";
echo "<p style='color:red;'><strong>PERINGATAN PENTING:</strong> Segera hapus file <strong>dev_create_customer_account.php</strong> dari direktori proyek Anda sekarang juga demi keamanan!</p>";

?>
