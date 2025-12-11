<?php
session_start();
require "db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "PHPMailer/src/Exception.php";
require "PHPMailer/src/PHPMailer.php";
require "PHPMailer/src/SMTP.php";

// if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $otp = rand(100000, 999999);
    $now = date('Y-m-d H:i:s');

    // Save OTP in session
    $_SESSION['otp'] = $otp;
    $_SESSION['otp_email'] = $email;
    $_SESSION['otp_time'] = $now;

    // Save in DB (optional)
    $email_safe = mysqli_real_escape_string($conn, $email);
    $otp_safe = mysqli_real_escape_string($conn, $otp);

    $sql = "INSERT INTO users (email, otp, otp_created_at)
            VALUES ('$email_safe', '$otp_safe', '$now')
            ON DUPLICATE KEY UPDATE otp='$otp_safe', otp_created_at='$now'";

    mysqli_query($conn, $sql);

    // send mail
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // YOUR GMAIL + APP PASSWORD
        $mail-$mail->Username = 'anu790364@gmail.com';
        $mail->Password = 'mhexfsbnpdxtmyzq';

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        $mail->setFrom($mail->Username, "PetCare OTP Test");
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = "Your OTP (Test)";
        $mail->Body = "<h2>Your test OTP is: <b>$otp</b></h2>";

        $mail->send();

        echo "<p style='color:green; font-size:18px;'>OTP sent successfully to $email</p>";

    } catch (Exception $e) {
        echo "<p style='color:red;'>Error sending OTP: {$mail->ErrorInfo}</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>OTP Test</title>
</head>
<body>

<h2>OTP Test Page</h2>

<form method="POST">
    <label>Enter Email</label><br>
    <input type="email" name="email" required>
    <br><br>

    <button type="submit">Send OTP</button>
</form>

</body>
</html>
