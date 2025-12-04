<?php
// dev_check_db.php
// PLEASE DELETE THIS FILE IMMEDIATELY AFTER USE.

include 'includes/database.php';

echo "<h1>Database Check</h1>";
echo "<p>Connecting to database: <strong>" . htmlspecialchars($db) . "</strong></p>";

try {
    // List all tables
    echo "<h2>Tables in '" . htmlspecialchars($db) . "':</h2>";
    $stmt_tables = $pdo->query("SHOW TABLES");
    $tables = $stmt_tables->fetchAll(PDO::FETCH_COLUMN);
    if (empty($tables)) {
        echo "<p>No tables found.</p>";
    } else {
        echo "<ul>";
        foreach ($tables as $table) {
            echo "<li>" . htmlspecialchars($table) . "</li>";
        }
        echo "</ul>";
    }

    // Check for payment_confirmations table specifically
    echo "<h2>Checking for 'payment_confirmations' table:</h2>";
    $stmt_check = $pdo->query("SELECT 1 FROM payment_confirmations LIMIT 1");
    echo "<p>Table 'payment_confirmations' exists and is accessible.</p>";

} catch (PDOException $e) {
    echo "<p style='color:red;'><strong>Error accessing 'payment_confirmations' table:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
} catch (Exception $e) {
    echo "<p style='color:red;'><strong>General Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<hr>";
echo "<p style='color:red;'><strong>PERINGATAN PENTING:</strong> Segera hapus file <strong>dev_check_db.php</strong> dari direktori proyek Anda sekarang juga demi keamanan!</p>";

?>
