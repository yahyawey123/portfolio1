<?php
// includes/koneksi.php
session_start();

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'portfolio_db';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Function to sanitize input
function sanitize($data) {
    global $conn;
    return htmlspecialchars(strip_tags(trim($data)));
}

// ===== PROSES FORM CONTACT =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_message'])) {
    
    // Ambil dan bersihkan data
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $message = sanitize($_POST['message'] ?? '');
    
    // Validasi
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Name is required";
    } elseif (strlen($name) < 2) {
        $errors[] = "Name must be at least 2 characters";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($message)) {
        $errors[] = "Message is required";
    } elseif (strlen($message) < 10) {
        $errors[] = "Message must be at least 10 characters";
    }
    
    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        // Prepared statement untuk keamanan
        $stmt = $conn->prepare("INSERT INTO messages (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $name, $email, $message);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Message sent successfully! I'll get back to you soon.";
        } else {
            $_SESSION['error_message'] = "Failed to send message. Please try again.";
        }
        $stmt->close();
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
    
    // Redirect kembali ke halaman contact
    header("Location: ../index.php#contact");
    exit();
}

// ===== AMBIL DATA PROJECTS =====
function getProjects($conn) {
    $projects = [];
    $query = "SELECT * FROM projects ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $projects[] = $row;
        }
    }
    return $projects;
}

// ===== AMBIL DATA MESSAGES (untuk admin) =====
function getMessages($conn) {
    $messages = [];
    $query = "SELECT * FROM messages ORDER BY created_at DESC";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }
    return $messages;
}
?>