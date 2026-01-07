<?php
$filepath = realpath(dirname(__FILE__));
include_once($filepath . '/../Lib/database.php');
include_once($filepath . '/../Helpers/format.php');
?>
<?php
class ResetPass
{
	private $db;
	private $fm;

	public function  __construct()
	{
		$this->db = Database::getInstance();
		$this->fm = new Format();
	}
	 

  	 
 public function userMail($emailr,$coder,$pass1,$pass2)
  {
$email = $this->fm->validation($emailr);
   $code = $this->fm->validation($coder);
    if (empty($code) || empty($email)) {
     return $msg = '<div class="alert alert-primary" role="alert">
      Ces Champs  ne peuvent pas etre vides</div>';
    } 
    else {
     
      $query = $this->db->prepare("SELECT * FROM reset WHERE email =:email");
      $query->execute(array('email' => $email));
      $result = $query->fetchAll();
     
      if ($result != false) {
        foreach ($result as $value) {
          if ($code != $value["code"]) {
            
        return $msg= '<div class="alert alert-primary" role="alert">Désolé, votre lien n\'est pas valide ou a expiré !</div>';
    
          }
  
        }
    return $this->UpdatePass($email,$pass1,$pass2);
    }
  }
  }
   public function UpdatePass($email, $pass1, $pass2)
  {
    $email = $this->fm->validation($email);
   $pass1 = $this->fm->validation($pass1);
   $pass2 = $this->fm->validation($pass2);
   
    if (empty($email)) {
     return $msg = '<div class="alert alert-primary" role="alert">
      Ce Champs  ne peut pas etre vides</div>';
    } 
    else {
        if($pass1 != $pass2)

      return  $msg = '<div class="alert alert-primary" role="alert">
      Les mots de passe doivent êtres identiques
     </div>';
   
    else{
     
  // $pass1 = password_hash($pass1, PASSWORD_DEFAULT);
     $pass1 =  $this->fm->validation(password_hash($pass1, PASSWORD_DEFAULT));
  		$query2 = $this->db->prepare("UPDATE utilisateur  set 
  Password =:Password
   where Login =:Login");
		//	$query2->bindValue('Login', $email, PDO::PARAM_STR);
		//	$query2->bindValue('Password', $pass, PDO::PARAM_STR);
		 $updtate_row = $query2->execute(array('Login' => $email, 'Password' => $pass1));
		//	$updtate_row = $query2->execute();
			  
			if($updtate_row)
			    return $msg= '<div class="alert alert-primary" role="alert">Mot de passe Utilisateur Modifié avec succes!</div>';
			 // return  var_dump($update_row);
			     else
			     $msg = '<div class="alert alert-primary" role="alert">Mot de passe Utilisateur non Modifié avec succes! </div>';
        }
       }
      
    
  }
  	public function resetPassword($email,$pass)
	{
	
	
		$pass =  $this->fm->validation(password_hash($pass, PASSWORD_DEFAULT));
		$email = $this->fm->validation($email);
	
	//	if (empty($pass) || empty($email)) {
		//	$msg = '<div class="alert alert-primary alert-dismissible fade show" role="alert">  Remplir tous les champs!
		//	 </div>';
		//	return $msg;
	//	} else {
			$query = $this->db->prepare("UPDATE utilisateur  set 
  Password =:Password
   where Login =:Login");
			$query->bindValue('Login', $email, PDO::PARAM_STR);
			$query->bindValue('Password', $pass, PDO::PARAM_STR);
		//	 $updtate_row = $query->execute(array('Login' => $email, 'Password' => $pass));
			$updtate_row = $query->execute();


		/*	if ($updtate_row) {
				$msg = '<div class="alert alert-primary" role="alert">Mot de passe Utilisateur Modifié avec succes!
				 </div>';
				return $msg;
			} else {
				$msg = '<div class="alert alert-primary" role="alert">Mot de passe Utilisateur non Modifié avec succes! </div>';
				return $msg;
			}*/
	//	}
	}



}
?>
