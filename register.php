<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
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
.box {
    width: 350px;
    background: rgba(255,255,255,0.20);
    padding: 25px;
    border-radius: 20px;
    text-align: center;
    color: white;
}
input, textarea {
    width: 90%;
    padding: 10px;
    border-radius: 10px;
    border: none;
    margin-top: 10px;
}
button {
    margin-top: 15px;
    padding: 10px 20px;
    background: white;
    color: #6a0dad;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}
button:hover {
    background: #e5d4ff;
}
</style>
</head>

<body>

<div class="box">
    <h2>Create Account</h2>

    <form action="register_action.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Enter Name" required>
        <input type="email" name="email" placeholder="Enter Email" required>
        <textarea name="address" placeholder="Enter Address" required></textarea>
        <input type="file" name="photo" accept="image/*">

        <button type="submit" name="register">Register</button>
    </form>
</div>

</body>
</html>
