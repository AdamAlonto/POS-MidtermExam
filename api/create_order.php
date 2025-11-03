<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if ($data) {
    $total_amount = $data['total_amount'];
    $payment_amount = $data['payment_amount'];
    $change_amount = $data['change_amount'];
    $items = $data['items'];
    mysqli_begin_transaction($link);

    try {
        $sql_order = "INSERT INTO orders (total_amount, payment_amount, change_amount) VALUES (?, ?, ?)";
        $stmt_order = mysqli_prepare($link, $sql_order);
        mysqli_stmt_bind_param($stmt_order, "ddd", $total_amount, $payment_amount, $change_amount);
        mysqli_stmt_execute($stmt_order);
        $order_id = mysqli_insert_id($link);
        $sql_items = "INSERT INTO order_items (order_id, product_id, quantity, price_per_item) VALUES (?, ?, ?, ?)";
        $stmt_items = mysqli_prepare($link, $sql_items);

        foreach ($items as $item) {
            $product_id = $item['id'];
            $quantity = $item['quantity'];
            $price_per_item = $item['price'];
            mysqli_stmt_bind_param($stmt_items, "iiid", $order_id, $product_id, $quantity, $price_per_item);
            mysqli_stmt_execute($stmt_items);
        }
        mysqli_commit($link);
        echo json_encode(["success" => true, "order_id" => $order_id]);

    } catch (mysqli_sql_exception $exception) {
        mysqli_rollback($link);
        echo json_encode(["success" => false, "message" => "Transaction failed: " . $exception->getMessage()]);
    }

    mysqli_close($link);
} else {
    echo json_encode(["success" => false, "message" => "No data received."]);
}
?>