
<?php
session_start();
include "db.php";

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['email'];
$user  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name, address FROM users WHERE email='$email'"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #4c0b7a, #7b2cbf, #9d4edd);
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .container {
        width: 90%;
        max-width: 420px;
        text-align: center;
    }

    .profile-box {
        background: rgba(255,255,255,0.25);
        padding: 20px;
        border-radius: 20px;
        backdrop-filter: blur(8px);
        margin-bottom: 20px;
    }

    .profile-box h2 {
        margin: 0;
        font-size: 24px;
    }

    .profile-box p {
        margin: 5px 0 0 0;
        opacity: 0.9;
        font-size: 14px;
    }

    .card {
        background: rgba(255,255,255,0.20);
        padding: 20px;
        border-radius: 20px;
        margin-top: 15px;
        cursor: pointer;
        transition: 0.3s;
        backdrop-filter: blur(5px);
    }

    .card:hover {
        background: rgba(255,255,255,0.35);
        transform: scale(1.03);
    }

    .icon {
        font-size: 45px;
        margin-bottom: 10px;
    }

    .card h3 {
        margin: 0;
        font-size: 20px;
    }
</style>
</head>

<body>

<div class="container">

    <!-- Profile Top Section -->
    <div class="profile-box">
        <h2><?php echo $user['name']; ?></h2>
        <p><?php echo $user['address']; ?></p>
    </div>

    <!-- Pet Owner Card -->
    <div class="card" onclick="window.location='pet_owner.php'">
        <div class="icon">🐶</div>
        <h3>Pet Owner</h3>
    </div>

    <!-- Veterinarian Card -->
    <div class="card" onclick="window.location='veterinarian.php'">
        <div class="icon">🐾</div>
        <h3>Veterinarian</h3>
    </div>

</div>

</body>
</html>
