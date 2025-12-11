<?php
session_start();
include "db.php";

// Get inputs
$name = $_POST['name'];
$email = $_POST['email'];
$address = $_POST['address'];

$photoName = "";

if (!empty($_FILES['photo']['name'])) {
    $photoName = time() . "_" . $_FILES['photo']['name'];
    $tmp = $_FILES['photo']['tmp_name'];
    move_uploaded_file($tmp, "uploads/" . $photoName);
}

// Check if email already exists
$check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('Email already registered'); window.location='register.php';</script>";
    exit;
}

// Insert new user
mysqli_query($conn, "INSERT INTO users (name, email, address, photo) 
VALUES ('$name', '$email', '$address', '$photoName')");

// Generate OTP
$otp = rand(100000, 999999);
mysqli_query($conn, "UPDATE users SET otp='$otp' WHERE email='$email'");

// Send OTP Email (use your PHPMailer code)
# sendMail($email, $otp);

$_SESSION['email'] = $email;

// Go to OTP page
header("Location: otp.php");
exit;
?>
