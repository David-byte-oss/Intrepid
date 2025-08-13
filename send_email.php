<?php
// Import PHPMailer library
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

// Define email settings
$mail->isSMTP();
$mail->Host = 'localhost'; // Your SMTP server mail.misterintrepid.com
$mail->SMTPAuth = false;
$mail->Username = 'ventas@misterintrepid.com';
$mail->Password = 'rqdRxu!=zjW=';
$mail->SMTPSecure = false;
$mail->SMTPAutoTLS = false; 
$mail->Port = 25;

// Define email recipients
$to = 'ruben@misterintrepid.com';

// Define email subject and body
$subject = 'Contact Form Submission';
$message = 'You have received a new message from the user ' . $_POST['name'] . '. Here is the message: ' . $_POST['message'];

// Set email headers
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// Send email
$mail->setFrom('your_email@example.com');
$mail->addAddress($to);
$mail->Subject = $subject;
$mail->msgHTML($message);
$mail->AltBody = 'This is the plain text version of the email';
if (!$mail->send()) {
    echo 'Error: ' . $mail->ErrorInfo;
} else {
    echo 'Email sent successfully!';
}
?>