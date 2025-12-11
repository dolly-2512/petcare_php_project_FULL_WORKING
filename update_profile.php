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
    <title>Update Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="page">
    <div class="card">
        <div class="card-header">
            <div class="logo">PC</div>
            <h1>Update Profile</h1>
        </div>

        <div class="card-body">
            <form action="update_profile_action.php" method="POST">
                <label>Name</label>
                <input type="text" name="name" value="<?= $user['name'] ?>" required>

                <button class="btn" type="submit">Update</button>
            </form>

            <a class="create" href="profile.php">Back to Profile</a>
        </div>
    </div>
</div>

</body>
</html>
