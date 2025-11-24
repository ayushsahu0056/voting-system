<?php

include("connect.php");

if ($connect->connect_error) {
    die("Connection failed: " . $connect->connect_error);
}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $adhar = trim($_POST['adhar']);
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];
    $address = trim($_POST['address']);
    $role = $_POST['role'];

    
    if ($password !== $cpassword) {
        die("Passwords do not match.");
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photo_tmp = $_FILES['photo']['tmp_name'];
        $photo_name = basename($_FILES['photo']['name']);
        $upload_dir = "../uploads/";

        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $unique_name = uniqid() . "_" . $photo_name;
        $photo_path = $upload_dir . $unique_name;

        if (!move_uploaded_file($photo_tmp, $photo_path)) {
            die("Image upload failed.");
        }
    } else {
        die("please upload image.");
    }


    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $status = 0;
    $votes = 0;

    $stmt = $connect->prepare("INSERT INTO user (name, adhar, password, address, photo, role, status, votes) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssii", $name, $adhar, $hashed_password, $address, $photo_path, $role, $status, $votes);

    if ($stmt->execute()) {
        echo   '
            <script>
                alert("Registration Successful");
                window.location="register.php";
            </script>
        ' ;
        
        
    }
     else {
        echo "sorry unable to registration " . $stmt->error;
    }

    $stmt->close();
}

$connect->close();
?>