<?php
header("Content-Type: application/json");
require_once "../db.php";

$db = (new Database())->connect();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Get user ID from JSON input
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? 0;

if (!$id) {
    echo json_encode(["success" => false, "message" => "User ID is required"]);
    exit;
}

// Prepare and execute DELETE
$stmt = $db->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$result = $stmt->execute();

$response = $result
    ? ["success" => true, "message" => "User deleted successfully"]
    : ["success" => false, "message" => "Database error: ".$stmt->error];

$stmt->close();
$db->close();

echo json_encode($response);
