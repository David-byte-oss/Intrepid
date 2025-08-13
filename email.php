<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
$mail = new PHPMailer(true);

//Load Composer's autoloader
// require 'vendor/autoload.php';
$name       = addslashes(strip_tags($_POST['name'])); 
$email     	= addslashes(strip_tags($_POST['email'])); 
$message    = addslashes(strip_tags($_POST['message'])); 
$ini = "Hello, my name is  "; //variable de inicio
$inter= "mi correo de contacto es "; // correo
$todo = $ini.$name.$inter.$email.$message;
 
//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
     // Server settings
     $mail->SMTPDebug = 2;                      // Enable verbose debug output
     $mail->isSMTP();                                            // Send using SMTP
     $mail->Host       = 'smtp.misterintrepid.com';                    // Set the SMTP server to send through
     $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
     $mail->Username   = 'ventasl@misterintrepid.com';                     // SMTP username
     $mail->Password   = 'rqdRxu!=zjW=';                               // SMTP password
     $mail->SMTPSecure = 'tls';         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
     $mail->Port       = 587;                                    // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above
     // Recipients
     $mail->setFrom('ventas@misterintrepid.com', 'Mailer');
     $mail->addAddress('ruben@misterintrepid.com', 'Ruben Quintana');     // Add a recipient// Name is optional
     // Content
     $mail->isHTML(true);                                  // Set email format to HTML
     $mail->Subject = 'Here is the subject';
     $mail->Body    = '<b> Sales contact</b>';
     $mail->AltBody =  $todo ;
     $mail->send();
     echo 'Message has been sent';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }

  ?>