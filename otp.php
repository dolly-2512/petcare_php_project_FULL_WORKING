<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Enter OTP</title>
<style>
body {
    margin: 0;
    font-family: Arial;
    background: linear-gradient(135deg,#3b0a63,#6a0dad,#8f36d4);
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}
.box{
    width:300px;
    background:rgba(255,255,255,0.2);
    padding:25px;
    border-radius:20px;
    text-align:center;
    color:white;
}
input{
    width:90%;
    padding:10px;
    border-radius:10px;
    border:none;
    margin-top:10px;
}
button{
    margin-top:15px;
    padding:10px 20px;
    background:white;
    color:#6a0dad;
    border:none;
    border-radius:10px;
}
</style>
</head>

<body>
<div class="box">
    <h2>Enter OTP</h2>
    <p>Check your email for OTP.</p>

    <form method="POST" action="otp_action.php">
        <input type="text" name="otp" placeholder="Enter OTP" required>
        <button type="submit">Continue</button>
    </form>
</div>
</body>
</html>
