<?php
require_once '../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;

date_default_timezone_set("Asia/Kolkata");

$name = $_POST['name'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$nationality = $_POST['nationaity'];
$interest = $_POST['interest'];
$message = $_POST['message'];

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@gmail.com'; // Your Gmail
    $mail->Password = 'your-app-password';    // Gmail App Password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('info@mannagamfoundation.org', 'Mannagam Foundation');
    $mail->addAddress('mannagamfoundation@gmail.com');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'New Volunteer Application - Mannagam Foundation';
    $mail->Body = "
    <h3>New Volunteer Application</h3>
    <p><strong>Name:</strong> $name</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Contact:</strong> $contact</p>
    <p><strong>Nationality:</strong> $nationality</p>
    <p><strong>Area of Interest:</strong> $interest</p>
    <p><strong>Message:</strong> $message</p>
    <p><strong>Date:</strong> " . date('d-M-Y h:i:s') . "</p>
    ";

    $mail->send();
    echo "<script>alert('Thank you for your interest! We will contact you shortly.');</script>";
    echo "<script type='text/javascript'>window.location.href='../volunteer.php'</script>";
    
} catch (Exception $e) {
    echo "<script>alert('Sorry! Please try again. Contact Administrator info@mannagamfoundation.org');</script>";
    echo "<script type='text/javascript'>window.location.href='../volunteer.php'</script>";
}
?>