<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

$mail=new PHPMailer(true);
$mail->isSMTP();
$mail->SMTPAuth=true;

$mail->Host='smtp.gmail.com';
$mail->SMTPSecure='ssl';
$mail->Port=465;
$mail->Username='alertbookclusterprotection@gmail.com';
$mail->Password='bvefilrjawiqrejw';

$mail->isHTML(true);

return $mail;
           
           

?>