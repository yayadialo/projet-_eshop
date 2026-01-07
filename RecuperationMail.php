<?php
$filepath = realpath(dirname(__FILE__));
include_once($filepath . '/../Lib/database.php');
include_once($filepath . '/../Helpers/format.php');

class RecuperationMail
{

  private $db;
  private $fm;
  private $mails;

  public function  __construct()
  {
    $this->db = Database::getInstance();
    $this->fm = new Format();
    $this->mailmailer = new mailer();
  }

  public function userRecup($email)
  {
    $email = $this->fm->validation($email);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $loginmsg = '<div class="alert alert-primary" role="alert">Ce Champs  ne peut pas etre vide et doit être de type email </div>';
      return $loginmsg;
    } else {
      $query = $this->db->prepare("SELECT * from utilisateur where Login =:Login");
      $query->execute(array(':Login' => $email));
      $result = $query->fetchAll();
      if ($result != false) {
        // existing user, proceed with reset password

        // generate a random code
        $code = $this->fm->generateRandomString();

        // Formulate the link
        $link = 'https://SENELEC.sengraalab.com/admin/resetpassword.php?email=' . $email . '&code=' . $code ;

        $link2 = '<span style="width:100%;"><a style="padding:10px 100px;border-radius:30px;background:#a8edbc;" ' . $link . ' > Link </a></span>';

        //echo $code, $link; 

        $query_exist = $this->db->prepare("SELECT * FROM reset where email = ?");
        $query_exist->execute([$email]);
        $from_reset = $query_exist->fetch();

        if (empty($from_reset)) {
          // Save code and INSERT email in a database
          $query_insert = $this->db->prepare("INSERT INTO reset(email, code) VALUES (?, ?)");
          $query_insert->execute([$email, $code]);
        } else {
          // Already exist reseting attempt, switch to UPDATE the reset table instead
          $query_insert = $this->db->prepare("UPDATE reset SET code = ? WHERE email = ?");
          $query_insert->execute([$code, $email]);
        }

 foreach ($result as $value) {
           $nom = $value['NomU'];
           $prenom = $value['PrenomU'];
         $email = $value['Login'];
      
      //     $to = $email;
      //     $subject = 'Récuperation mot de passe';
      //     $message = "Bonjour  " . $nom . " " . $prenom . ", <br> Votre mot de passe sur la plateforme U formation est  " . $pass . ".";
      //     $name = $nom . " " . $prenom;

      //     $sendmail = $this->mailmailer->sendmail($to, $subject, $message, $name);
      //     //  $send= $this->sendmail($to,$subject,$message,$name);
      //     $loginmsg = '<div class="alert alert-primary" role="alert"> email envoye</div>';
      //     return $loginmsg;
      //   }
      // }

        // Send email with the link
        $fromaddy = 'admin@SENELEC.com';
        $to = $email;
        $subject = 'Reset password from MLS SENELEC';
        $message = 'Bonjour '.$nom . '  ' . $prenom . ' , 
avec le login ' . $email .',
              
Veuillez cliquer sur ce lien pour réinitialiser votre mot de passe:
'. $link . '
  
Bonne reception,
Cordialement SENELEC
          ';

        // Set content-type when sending HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
       // $headers .= 'From: ' . $from . "\r\n";
        $fromaddy = "admin@SENELEC.com"; 
  mail("<$to>","$subject","$message","From:<$fromaddy>","-f$fromaddy"); 
   }
      
      // mail($to, $subject, $message, $headers);

        // Notification
        //  $msg = '<h4 class="text-success">Please check your email (including spam) to see the password reset link.</h4>';
        return $loginmsg = '<div class="alert alert-primary" role="alert"> email envoye</div>';
      }
      //   foreach ($result as $value) {
      //     $nom = $value['NomU'];
      //     $prenom = $value['PrenomU'];
      //     $email = $value['Login'];
      //     $pass = $value['Password'];


      //     $to = $email;
      //     $subject = 'Récuperation mot de passe';
      //     $message = "Bonjour  " . $nom . " " . $prenom . ", <br> Votre mot de passe sur la plateforme U formation est  " . $pass . ".";
      //     $name = $nom . " " . $prenom;

      //     $sendmail = $this->mailmailer->sendmail($to, $subject, $message, $name);
      //     //  $send= $this->sendmail($to,$subject,$message,$name);
      //     $loginmsg = '<div class="alert alert-primary" role="alert"> email envoye</div>';
      //     return $loginmsg;
      //   }
      // }
      else {


        $loginmsg = '<div class="alert alert-danger" role="alert">Email incorrect ! veuillez resaissir svp</div>';
        return $loginmsg;
      }
    }
  }
}
