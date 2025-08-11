<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Check if favorite ID is provided
if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing favorite ID']);
    exit;
}

$user_id = $_SESSION['user_id'];
$favorite_id = $_POST['id'];

// Delete from database
$sql = "DELETE FROM favorites WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $favorite_id, $user_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => $conn->error]);
}
?>