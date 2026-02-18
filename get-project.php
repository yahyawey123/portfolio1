<?php
require_once 'includes/koneksi.php';

header('Content-Type: application/json');

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo json_encode(['error' => 'Invalid project ID']);
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT id, title, description, image_url, link FROM projects WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($project = $result->fetch_assoc()) {
    echo json_encode($project);
} else {
    echo json_encode(['error' => 'Project not found']);
}

$stmt->close();
$conn->close();
?>