<?php
require_once '../vendor/autoload.php';
use Aws\Ses\SesClient;

date_default_timezone_set("Asia/Kolkata");

$name = $_POST['name'];
$email = $_POST['email'];
$contact = $_POST['contact'];
$nationality = $_POST['nationaity'];
$interest = $_POST['interest'];
$message = $_POST['message'];

// AWS SES Configuration
$sesClient = new SesClient([
    'version' => 'latest',
    'region' => 'us-east-1', // Change to your preferred region
    'credentials' => [
        'key' => 'YOUR_AWS_ACCESS_KEY',
        'secret' => 'YOUR_AWS_SECRET_KEY',
    ],
]);

$subject = "New Volunteer Application - Mannagam Foundation";
$body_html = "
<h3>New Volunteer Application</h3>
<p><strong>Name:</strong> $name</p>
<p><strong>Email:</strong> $email</p>
<p><strong>Contact:</strong> $contact</p>
<p><strong>Nationality:</strong> $nationality</p>
<p><strong>Area of Interest:</strong> $interest</p>
<p><strong>Message:</strong> $message</p>
<p><strong>Date:</strong> " . date('d-M-Y h:i:s') . "</p>
";

$body_text = "
New Volunteer Application

Name: $name
Email: $email
Contact: $contact
Nationality: $nationality
Area of Interest: $interest
Message: $message
Date: " . date('d-M-Y h:i:s');

try {
    $result = $sesClient->sendEmail([
        'Destination' => [
            'ToAddresses' => ['mannagamfoundation@gmail.com'],
        ],
        'Message' => [
            'Body' => [
                'Html' => [
                    'Charset' => 'UTF-8',
                    'Data' => $body_html,
                ],
                'Text' => [
                    'Charset' => 'UTF-8',
                    'Data' => $body_text,
                ],
            ],
            'Subject' => [
                'Charset' => 'UTF-8',
                'Data' => $subject,
            ],
        ],
        'Source' => 'info@mannagamfoundation.org',
    ]);
    
    echo "<script>alert('Thank you for your interest! We will contact you shortly.');</script>";
    echo "<script type='text/javascript'>window.location.href='../volunteer.php'</script>";
    
} catch (Exception $e) {
    echo "<script>alert('Sorry! Please try again. Contact Administrator info@mannagamfoundation.org');</script>";
    echo "<script type='text/javascript'>window.location.href='../volunteer.php'</script>";
}
?>