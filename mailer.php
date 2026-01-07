<?php
//include_once('../
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
Class mailer {

public  static function sendmail($to,$subject,$message,$name)
{


  require 'PHPMailer/src/Exception.php';
  require 'PHPMailer/src/PHPMailer.php';
  require 'PHPMailer/src/SMTP.php';

  $mail = new PHPMailer;

  $mail->SMTPDebug = 3;                               // Enable verbose debug output

/*  $mail->isSMTP();                                      // Set mailer to use SMTP
  $mail->Host = 'smtp.office365.com';  // Specify main and backup SMTP servers
  $mail->SMTPAuth = true;                               // Enable SMTP authentication
  $mail->Username = 'daly@synapsecenter.org';                 // SMTP username
  $mail->Password = 'Synapsep@sser123@*#';                           // SMTP password
  $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
  $mail->Port = 587;
  $mail->setFrom('daly@synapsecenter.org', 'Synapsecenter U App Formation');
  //$mail->addAddress($to,$name);     // Add a recipient
  $mail->addAddress('amadalyd@gmail.com');               // Name is optional
  $mail->addReplyTo('daly@synapsecenter.org', 'Informations');
 // $mail->addCC('amadalyd@gmail.com');*/
 
  $mail->isSMTP();                                      // Set mailer to use SMTP
  $mail->Host = 'smtp.gmail.com';  // Specify main and backup SMTP servers
  $mail->SMTPAuth = true;                               // Enable SMTP authentication
  $mail->Username = 'dalylodia@gmail.com';                 // SMTP username
  $mail->Password = 'lintello123';                           // SMTP password
  $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, `ssl` also accepted
  $mail->Port = 465;
  $mail->setFrom('dalylodia@gmail.com', 'MLS SENELEC');
 //$mail->addAddress($to,$name);     // Add a recipient
 $mail->addAddress('amadalyd@gmail.com');               // Name is optional
  //$mail->addReplyTo('NoReply@gmail.com', 'MLS SENELEC');
 // $mail->addCC('amadalyd@gmail.com');
  //$mail->addBCC('bcc@example.com');

 //$mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
  //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    // Optional name
  $mail->isHTML(true);                                  // Set email format to HTML

  $mail->Subject = $subject;
  $mail->Body    = $message;
 // $mail->Subject = 'Here is the subject';
//$mail->Body = 'This is the HTML message body <b>in bold!</b>';
//$mail->AltBody = 'This is the body in plain text for non-HTML mail clients';
 // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

  if(!$mail->send()) {
  echo 'Message n\'as pas ete envoyé a cause d\'une erreur technique lié a la connexion.';
    


}
else {
      echo 'Email envoye';
    }
}
}
