<?php
session_start();
require('includes/dbcon.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendResetLink($email, $reset_token) {
    require 'PHPMailer/PHPMailer.php';
    require 'PHPMailer/SMTP.php';
    require 'PHPMailer/Exception.php';

    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'librarymanagementsystem916@gmail.com';
        $mail->Password   = 'aazu zfzy pcpt mrvs';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('librarymanagementsystem916@gmail.com', 'Library Management System');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Request';
        $mail->Body    = "Click to reset: <a href='http://localhost/LMS/updatePassword.php?email=$email&reset_token=$reset_token'>Reset Password</a>";

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Mail Error: " . $e->getMessage());
        return false;
    }
}

if (isset($_POST['forgot_btn'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);

    // Generate shorter token to fit varchar(20)
    $reset_token = substr(bin2hex(random_bytes(16)), 0, 20); // 20 characters max
    
    // Store expiry as UNIX timestamp in varchar(50)
    $token_expiry = time() + 86400; // 24 hours
    
    $query = "UPDATE users SET 
             reset_token = '$reset_token',
             token_expiry = '$token_expiry'
             WHERE email = '$email'";

    if(mysqli_query($con, $query) && sendResetLink($email, $reset_token)) {
        $_SESSION['message'] = "Reset link sent! Check your email.";
    } else {
        $_SESSION['message'] = "Error sending reset link";
    }
    header("Location: login.php");
    exit();
}
?>