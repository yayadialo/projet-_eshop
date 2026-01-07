
<?php
include_once('../Lib/session.php');
include_once('../Lib/database.php');
include_once('../Helpers/format.php');
include_once('mailer.php');
Session::checkLogin();
?>
<?php
class Userlogin
{
  private $db;
  private $fm;
  private $mail;

  public  static function sendmail($to, $subject, $message, $name)
  {
   
    
    
  }
  public function  __construct()
  {
    $this->db = Database::getInstance();
    $this->fm = new Format();
    $this->mail = new mailer();
  }
   public function userLogin($login, $Pass)
  {
    $login = $this->fm->validation($login);
    $Pass = $this->fm->validation($Pass);

    if (empty($login) || empty($Pass)) {
      $loginmsg = '<div class="alert alert-primary" role="alert">
      Ces Champs  ne peuvent pas etre vides
     </div>';
      return $loginmsg;
    } else {
      $query = $this->db->prepare("SELECT u.*, p.libelle from utilisateur u, profil p
      where u.email =:email and  u.role=p.id");
      $query->execute(array('email' => $login));
      $result = $query->fetchAll();
      if ($result != false) {
        foreach ($result as $value) {
          if (password_verify($Pass, $value["password"])) {
            Session::set("Userlogin", true);
            Session::set("id", $value['id']);
            Session::set("username", $value['username']);
            Session::set("email", $value['email']);
            Session::set("password", $value['password']);
            Session::set("profil", $value['role']);
            Session::set("role", $value['role']);
            Session::set("libelle", $value['libelle']);
            
            // Redirection selon le rôle
            if ($value['role'] == 1) {
                // Administrateur
                header("Location:../admin/dashboard.php");
            } else {
                // Abonné
                header("Location:../public/profile.php");
            }
         }
        }
      } 
        $loginmsg = '<div class="alert alert-primary" role="alert">Indentifiants incorrects</div>';
        return $loginmsg;
      
    }
  }
 
  public function userRecup($email)
  {
    $email = $this->fm->validation($email);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $loginmsg = "<h5> <span class='error'>Ces Champs  ne peuvent pas etre vides ou ne sont de types email </span> </h5>";
      return $loginmsg;
    } else {
      $query = $this->db->prepare("SELECT * from utilisateur where Login =:Login ");
      $query->execute(array('Login' => $email));
      $result = $query->fetchAll();
      if ($result != false) {
        foreach ($result as $value) {
          $nom = $value['username'];
          $profil = $value['role'];
          $email = $value['email'];
          $pass = $value['password'];
        }
        $to = $email;
        $subject = 'Recuperation mot de passe';
        $message = "Votre mot de passe est  " . $pass . ".";
        $name = $nom;

        $sendmail = $this->mail->sendmail($to, $subject, $message, $name);
        //  $send= $this->sendmail($to,$subject,$message,$name);
        if ($sendmail)
          $loginmsg = '<div class="alert alert-primary" role="alert"> email envoye</div>';

        return $loginmsg;
      } else {


        $loginmsg = '<div class="alert alert-primary" role="alert">login ou user incorrect resaisir</div>';
        return $loginmsg;
      }
    }
  }
}
?>