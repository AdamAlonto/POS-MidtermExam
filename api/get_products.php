<?php
require_once '../config.php';

$sql = "SELECT * FROM products ORDER BY date_added DESC";
$products = [];

if ($result = mysqli_query($link, $sql)) {
    while ($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($products);

mysqli_close($link);
?>