<?php
header("Content-Type: application/json");
require_once "../db.php";

$db = (new Database())->connect();

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? 0;
$username = $input['username'] ?? '';
$email = $input['email'] ?? '';
$solde = $input['solde'] ?? 0;

if (!$id || !$username || !$email) {
    echo json_encode(["success" => false, "message" => "ID, username and email are required"]);
    exit;
}

// Prepare and execute UPDATE
$stmt = $db->prepare("UPDATE users SET username = ?, email = ?, solde = ? WHERE id = ?");
$stmt->bind_param("ssii", $username, $email, $solde, $id);
$result = $stmt->execute();

$response = $result
    ? ["success" => true, "message" => "User updated successfully"]
    : ["success" => false, "message" => "Database error: ".$stmt->error];

$stmt->close();
$db->close();

echo json_encode($response);
?>