
<?php
header("Content-Type: application/json");
require_once "../db.php";

$db = (new Database())->connect();
$sql = "SELECT * FROM users ORDER BY id ASC";
$result = $db->query($sql);

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}

echo json_encode($users);
?>
