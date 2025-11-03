<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"])) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$start_date = $_GET['start_date'] ?? null;
$end_date = $_GET['end_date'] ?? null;

$sql = "SELECT o.id, o.total_amount, o.payment_amount, o.change_amount, o.date_created, GROUP_CONCAT(CONCAT(p.name, ' (', oi.quantity, 'x)') SEPARATOR ', ') as items
        FROM orders o
        JOIN order_items oi ON o.id = oi.order_id
        JOIN products p ON oi.product_id = p.id";

$params = [];
$types = '';

if ($start_date && $end_date) {
    $sql .= " WHERE o.date_created BETWEEN ? AND ?";
    $types .= 'ss';
    $params[] = $start_date . ' 00:00:00';
    $params[] = $end_date . ' 23:59:59';
} elseif ($start_date) {
    $sql .= " WHERE o.date_created >= ?";
    $types .= 's';
    $params[] = $start_date . ' 00:00:00';
} elseif ($end_date) {
    $sql .= " WHERE o.date_created <= ?";
    $types .= 's';
    $params[] = $end_date . ' 23:59:59';
}

$sql .= " GROUP BY o.id ORDER BY o.date_created DESC";

$orders = [];
if ($stmt = mysqli_prepare($link, $sql)) {
    if ($start_date || $end_date) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }

    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        while ($row = mysqli_fetch_assoc($result)) {
            $orders[] = $row;
        }
    }
    mysqli_stmt_close($stmt);
}

header('Content-Type: application/json');
echo json_encode(["success" => true, "orders" => $orders]);

mysqli_close($link);
?>