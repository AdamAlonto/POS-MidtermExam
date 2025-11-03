<?php
require_once '../config.php';

$sql_check = "SELECT id FROM users WHERE role = 'superadmin' LIMIT 1";
$result = mysqli_query($link, $sql_check);
if (mysqli_num_rows($result) > 0) {
    echo json_encode(["success" => false, "message" => "A Super Admin account already exists. Registration is disabled."]);
    mysqli_close($link);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = 'superadmin';

    if(empty(trim($password)) || strlen(trim($password)) < 6){
        echo json_encode(["success" => false, "message" => "Password must have at least 6 characters."]);
        exit;
    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";

    if ($stmt = mysqli_prepare($link, $sql)) {
        mysqli_stmt_bind_param($stmt, "sss", $username, $hashed_password, $role);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["success" => true, "message" => "Super Admin account created successfully! You can now log in."]);
        } else {
            if(mysqli_errno($link) == 1062){ 
                 echo json_encode(["success" => false, "message" => "This username is already taken."]);
            } else {
                 echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($link)]);
            }
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["success" => false, "message" => "Database prepare statement error."]);
    }

    mysqli_close($link);
}
?>