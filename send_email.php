<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// $mailHtml = "Please confirm your account registration by clicking the button or link below: <a href='http://127.0.0.1/php/email_verification/check.php?id=$verification_id'>http://127.0.0.1/php/email_verification/check.php?id=$verification_id</a>";

// Initialize PHPMailer
require 'vendor/autoload.php';
$mail = new PHPMailer(true);
try {
$mail->isSMTP();
$mail->SMTPDebug = 2;
$mail->SMTPAuth = true;

$mail->Host = 'smtp.gmail.com';
$mail->SMTPSecure = 'ssl';
$mail->Port = 465;
$mail->IsHTML(true);

$mail->CharSet = 'UTF-8';
$mail->Username = "ecoconnect2000@gmail.com"; 
$mail->Password = "tjec jakv kizx ifim"; 
$mail->SetFrom("ecoconnect2000@gmail.com"); 
$mail->Subject = 'Account Verification';
$mail->Body = 'Hello message';
$mail->AddAddress('barshabasnet848@gmail.com','barsha');


    $mail->send();
    // $msg = "We've just sent a verification link to <strong>$email</strong>. Please check your inbox and click on the link to get started. If you can't find this email (which could be due to spam filters), just request a new one here.";
    echo "Email send successfull.";
} catch (Exception $e) {
    $msg = "Mailer Error: ".$e->getMessage();
}
?>