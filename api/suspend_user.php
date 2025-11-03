<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["role"] != 'superadmin') {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id'];
    $sql_select = "SELECT status FROM users WHERE id = ? AND role != 'superadmin'";
    if ($stmt_select = mysqli_prepare($link, $sql_select)) {
        mysqli_stmt_bind_param($stmt_select, "i", $user_id);
        mysqli_stmt_execute($stmt_select);
        mysqli_stmt_bind_result($stmt_select, $current_status);
        mysqli_stmt_fetch($stmt_select);
        mysqli_stmt_close($stmt_select);

        if ($current_status) {
            $new_status = ($current_status == 'active') ? 'suspended' : 'active';
            
            $sql_update = "UPDATE users SET status = ? WHERE id = ?";
            if ($stmt_update = mysqli_prepare($link, $sql_update)) {
                mysqli_stmt_bind_param($stmt_update, "si", $new_status, $user_id);
                if (mysqli_stmt_execute($stmt_update)) {
                    echo json_encode(["success" => true, "new_status" => $new_status]);
                } else {
                    echo json_encode(["success" => false, "message" => "Database update error."]);
                }
                mysqli_stmt_close($stmt_update);
            } else {
                 echo json_encode(["success" => false, "message" => "Database prepare statement error."]);
            }
        } else {
            echo json_encode(["success" => false, "message" => "User not found or cannot be modified."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Database select error."]);
    }

    mysqli_close($link);
}
?>