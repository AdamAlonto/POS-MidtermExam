<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] != 'superadmin') {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$sql = "SELECT id, username, role, status, date_created FROM users WHERE role != 'superadmin' ORDER BY date_created DESC";
$users = [];

if ($result = mysqli_query($link, $sql)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode(["success" => true, "users" => $users]);

mysqli_close($link);
?>