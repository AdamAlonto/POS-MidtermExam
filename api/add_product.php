<?php
session_start();
require_once '../config.php';

if (!isset($_SESSION["loggedin"]) || ($_SESSION["role"] != 'admin' && $_SESSION["role"] != 'superadmin')) {
    echo json_encode(["success" => false, "message" => "Unauthorized"]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $added_by = $_SESSION['id'];
    $target_dir = "../images/";
    $image_name = basename($_FILES["image"]["name"]);
    $target_file = $target_dir . $image_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if($check === false) {
        echo json_encode(["success" => false, "message" => "File is not an image."]);
        exit;
    }
    if (file_exists($target_file)) {
        echo json_encode(["success" => false, "message" => "Sorry, file already exists."]);
        exit;
    }
    if ($_FILES["image"]["size"] > 5000000) {
        echo json_encode(["success" => false, "message" => "Sorry, your file is too large."]);
        exit;
    }
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) {
        echo json_encode(["success" => false, "message" => "Sorry, only JPG, JPEG, PNG & GIF files are allowed."]);
        exit;
    }

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO products (name, price, image, added_by) VALUES (?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            mysqli_stmt_bind_param($stmt, "sdsi", $name, $price, $image_name, $added_by);
            
            if (mysqli_stmt_execute($stmt)) {
                echo json_encode(["success" => true]);
            } else {
                echo json_encode(["success" => false, "message" => "Database error: " . mysqli_error($link)]);
            }
            mysqli_stmt_close($stmt);
        } else {
            echo json_encode(["success" => false, "message" => "Database prepare statement error."]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Sorry, there was an error uploading your file."]);
    }

    mysqli_close($link);
}
?>