<?php
session_start();
include "db.php";

$email = $_SESSION['email'];
$entered_otp = $_POST['otp'];

$result = mysqli_query($conn, "SELECT otp FROM users WHERE email='$email'");
$row = mysqli_fetch_assoc($result);

if ($row['otp'] == $entered_otp) {
    header("Location: dashboard.php");
    exit;
}

// Wrong OTP → reload silently
header("Location: otp.php");
exit;
?>
