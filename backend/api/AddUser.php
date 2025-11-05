<?php
header("Content-Type: application/json");
require_once "../db.php";

$db = (new Database())->connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Get JSON input
$input = json_decode(file_get_contents(filename: 'php://input'), true);
$username = $input['username'] ?? '';
$email = $input['email'] ?? '';
$solde = $input['solde'] ?? 0;

if (!$username || !$email) {
    echo json_encode(["success" => false, "message" => "Username and email are required"]);
    exit;
}

// Insert user
$stmt = $db->prepare("INSERT INTO users (username, email, solde) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $username, $email, $solde);

$response = $stmt->execute()
    ? ["success" => true, "message" => "User added successfully"]
    : ["success" => false, "message" => "Database error: ".$stmt->error];

$stmt->close();
$db->close();

echo json_encode($response);
