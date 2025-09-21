<?php
require_once 'config.php';

echo "<h2>Test Koneksi Database</h2>";

// Test MySQLi Connection
if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ MySQLi: Koneksi gagal - " . $conn->connect_error . "</p>";
} else {
    echo "<p style='color: green;'>✅ MySQLi: Koneksi berhasil</p>";
    echo "<p>Server Info: " . $conn->server_info . "</p>";
}

// Test PDO Connection
try {
    $db = new Database();
    $pdo = $db->getConnection();
    echo "<p style='color: green;'>✅ PDO: Koneksi berhasil</p>";
    
    // Test query
    $stmt = $pdo->query("SELECT VERSION() as version");
    $version = $stmt->fetch();
    echo "<p>MySQL Version: " . $version['version'] . "</p>";
    
} catch(Exception $e) {
    echo "<p style='color: red;'>❌ PDO: " . $e->getMessage() . "</p>";
}
?>