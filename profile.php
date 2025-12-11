<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit;
}

$email = $_SESSION['user_email'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <div class="card">
        <div class="card-header">
            <div class="logo">PC</div>
            <h1>My Profile</h1>
        </div>

        <div class="card-body">
            <p><b>Name:</b> <?= $user['name'] ?></p>
            <p><b>Email:</b> <?= $user['email'] ?></p>

            <a class="btn" href="update_profile.php">Edit Profile</a>
            <a class="btn" href="logout.php" style="background:red;">Logout</a>
        </div>
    </div>
</div>

</body>
</html>


