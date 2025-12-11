<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>PetCare — Secure Login</title>

    <!-- Correct CSS Path -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>

<div class="login-card">
    <h2>PetCare — Secure Login</h2>

    <p>Enter your email to receive a one-time password (OTP).</p>

    <form action="send_otp.php" method="POST">
        <label>Email</label>
        <input type="email" name="email" required placeholder="you@yopmail.com">

        <button type="submit" class="btn">Send OTP</button>
    </form>

    <p>New here? <a href="register.php">Create an account</a></p>

    <p>PetCare — Luxury Purple Theme</p>
</div>

</body>
</html>
