<?php
session_start();
require 'db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Get email
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if (empty($email)) {
    die("Email is required.");
}

// generate OTP
$otp = rand(100000, 999999);
$now = date('Y-m-d H:i:s');

// store in session
$_SESSION['otp'] = $otp;
$_SESSION['otp_email'] = $email;
$_SESSION['otp_time'] = $now;

// store OTP in DB (upsert)
$email_safe = mysqli_real_escape_string($conn, $email);
$otp_safe = mysqli_real_escape_string($conn, $otp);

$sql = "INSERT INTO users (email, otp, otp_created_at) VALUES ('$email_safe', '$otp_safe', '$now')
        ON DUPLICATE KEY UPDATE otp='$otp_safe', otp_created_at='$now'";

if (!mysqli_query($conn, $sql)) {
    // DB error but we can still try to send email
    // you may log this error
}

// send email via PHPMailer
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'anu790364@gmail.com';
    $mail->Password = 'mhexfsbnpdxtmyzq';

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom($mail->Username, 'PetCare OTP');
    $mail->addAddress($email);

    $mail->isHTML(true);
    $mail->Subject = "Your PetCare OTP Code";
    $mail->Body    = "<div style='font-family:Arial,sans-serif;font-size:16px;color:#111'>Your OTP code is: <b style='font-size:20px'>$otp</b><br><small>This code will expire in 10 minutes.</small></div>";

    $mail->send();

    // redirect to verify page
    $_SESSION['message'] = "OTP sent to $email";
    header("Location: verify_otp.php");
    exit;

} catch (Exception $e) {
    // show friendly error
    echo "Mail could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
