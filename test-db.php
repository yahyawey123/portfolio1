<?php
// test-db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Database Connection Test</h1>";

// Parameter koneksi
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'portfolio_db';

// Test koneksi
$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("<p style='color:red'>❌ Koneksi gagal: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color:green'>✅ Koneksi berhasil!</p>";
}

// Test database
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "<h2>Tabel di database:</h2>";
    echo "<ul>";
    while ($row = $result->fetch_array()) {
        echo "<li>" . $row[0] . "</li>";
    }
    echo "</ul>";
}

$conn->close();
?>