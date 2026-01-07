<?php
$filepath = realpath(dirname(__FILE__));
include_once($filepath . '/../Lib/database.php');
include_once($filepath . '/../Helpers/format.php');

?>
<?php
class User
{
	private $db;
	private $fm;

	public function  __construct()
	{
		$this->db = Database::getInstance();
		$this->fm = new Format();
	}
	public function UserInsert($nom, $login, $password, $profil)
	{
		$nom = $this->fm->validation($nom);

		$login = $this->fm->validation($login);
		$password =  $this->fm->validation(password_hash($password, PASSWORD_DEFAULT));
		//$password = $this->fm->validation($password);
		$profil = $this->fm->validation($profil);
		if (empty($nom) || empty($login) || empty($password) || empty($profil) || ($profil) == "Choisir un Profil") {
			$msg = "<h5> <span class='error'>Ces Champs  ne peuvent pas etre vides </span> </h5>";
			return $msg;
		} else {

			$query = $this->db->prepare("INSERT into  utilisateur (username,email,password,role,created_at,updated_at)
	values
	(:username,:email,:password,:role,:created_at,:updated_at)");
			$query->bindValue('username', $nom, PDO::PARAM_STR);
			$query->bindValue('email', $login, PDO::PARAM_STR);
			$query->bindValue('password', $password, PDO::PARAM_STR);
			$query->bindValue('role', $profil, PDO::PARAM_STR);
			$query->bindValue('created_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
			$query->bindValue('updated_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
			$usInsert = $query->execute() or die("User deja créé");


			if ($usInsert) {
				$msg = '<div class="alert alert-primary" role="alert">
  Utilisateur Inserer avec succes!
    </div>';
				return $msg;
			} else {
				$msg = '<div class="alert alert-danger" role="alert">
  Utilisateur non Inserer!
    </div>';
				return $msg;
			}
		}
	}
	public function getAlluser()
	{

		$query = $this->db->prepare("SELECT u.*, p.libelle from utilisateur u , profil p  where u.role=p.Id order by u.id desc");
		$query->execute();
		$result = $query->fetchAll();
		return $result;
	}

	public function getUserById($id)
	{
		$query = $this->db->prepare("SELECT u.*, p.libelle from utilisateur u, profil p where  u.role =p.id and u.id=:id");
		$query->bindValue('id', $id, PDO::PARAM_INT);
		$query->execute(array(':id' => $id));
		if ($query)
			$result = $query->fetchAll();
		return $result;
	}
	public function userUpdate($nom, $login, $profil, $id)
	{
		$nom = $this->fm->validation($nom);
		$login = $this->fm->validation($login);
		$profil = $this->fm->validation($profil);

		if (empty($nom) || empty($login) ||  empty($profil)) {

			$msg = '<div class="alert alert-primary" role="alert">
	 Remplir tous les champs!
    </div>';
			return $msg;
		} else {
			$query = $this->db->prepare("UPDATE utilisateur  set username = :username,
 	 email =:email,
 	role =:role,
	updated_at =:updated_at
 	 where id=:id");
			$query->bindValue('username', $nom, PDO::PARAM_STR);
			$query->bindValue('email', $login, PDO::PARAM_STR);
			$query->bindValue('role', $profil, PDO::PARAM_INT);
			$query->bindValue('id', $id, PDO::PARAM_INT);
			
			$query->bindValue('updated_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
			$updtate_row = $query->execute();
			if ($updtate_row) {
				$msg = '<div class="alert alert-primary" role="alert">
		  Utilisateur Modifié avec succes!
		 </div>';

				return $msg;
			} else {
				$msg = '<div class="alert alert-primary" role="alert">
	Utilisateur non Modifié!
   </div>';
				return $msg;
			}
		}
	}
	public function userUpdateProfil($nom, $login, $pass, $id)
	{
		$nom = $this->fm->validation($nom);
		$login = $this->fm->validation($login);
$pass =  $this->fm->validation(password_hash($pass, PASSWORD_DEFAULT));
		if (empty($nom) || empty($login) ||  empty($pass)) {

			$msg = '<div class="alert alert-primary" role="alert">
	 Remplir tous les champs!
    </div>';
			return $msg;
		} else {
			$query = $this->db->prepare("UPDATE utilisateur  set username = :username,
 	 email =:email,
	 password =:password,
	updated_at =:updated_at
 	 where id=:id");
			$query->bindValue('username', $nom, PDO::PARAM_STR);
			$query->bindValue('email', $login, PDO::PARAM_STR);
			$query->bindValue('password', $pass, PDO::PARAM_STR);
			$query->bindValue('id', $id, PDO::PARAM_INT);
			
			$query->bindValue('updated_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
			$updtate_row = $query->execute();
			if ($updtate_row) {
				$msg = '<div class="alert alert-primary" role="alert">
		  Utilisateur Modifié avec succes!
		 </div>';

				return $msg;
			} else {
				$msg = '<div class="alert alert-primary" role="alert">
	Utilisateur non Modifié!
   </div>';
				return $msg;
			}
		}
	}
	public function userUpdateProfilold($nom, $email, $pass, $data_id)
	{
		$nom = $this->fm->validation($nom);
		$email = $this->fm->validation($email);
		
		//$login = $this->fm->validation($login);
		$pass =  $this->fm->validation(password_hash($pass, PASSWORD_DEFAULT));
		$pass = $this->fm->validation($pass);


		if (empty($nom) || empty($prenom) || empty($tel)  ||  empty($pass)) {
			$msg = '<div class="alert alert-primary alert-dismissible fade show" role="alert">  Remplir tous les champs!
			<button type="button" class="close" data-dismiss="alert" aria-label="Close">	<span aria-hidden="true">&times;</span>
			</button> </div>';
			return $msg;
		} else {
			$query = $this->db->prepare("UPDATE utilisateur  set username = :username,
 	email =:email,
  password =:password

 	 where id=:id");
			$query->bindValue('username', $nom, PDO::PARAM_STR);
			$query->bindValue('email', $prenom, PDO::PARAM_STR);
			$query->bindValue('password', $pass, PDO::PARAM_STR);
			$query->bindValue('id', $data_id, PDO::PARAM_INT);

			$updtate_row = $query->execute();


			if ($updtate_row) {
				$msg = '<div class="alert alert-primary alert-dismissible fade show" role="alert"> Utilisateur Modifié avec succes!
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">	<span aria-hidden="true">&times;</span>
				</button> </div>';
				return $msg;
			} else {
				$msg = '<div class="alert alert-primary alert-dismissible fade show" role="alert"> Utilisateur non Modifié avec succes! </div>';
				return $msg;
			}
		}
	}
	public function deluserById($id)
	{
		$query = $this->db->prepare("DELETE from utilisateur  where id=:id");
		$query->bindValue('id', $id, PDO::PARAM_INT);
		$query->execute(array(':id' => $id));

		if ($query) {
			$msg = '<div class="alert alert-primary" role="alert">
		  Utilisateur Supprimé avec succes!
   </div>';
			return $msg;
		} else {
			$msg = '<div class="alert alert-danger" role="alert">
	Utilisateur non Supprimé!
</div>';

			return $msg;
		}
	}
	
	public function countAllUsers()
	{
		$query = $this->db->prepare("SELECT COUNT(*) as total FROM utilisateur");
		$query->execute();
		$result = $query->fetch(PDO::FETCH_ASSOC);
		return $result['total'] ?? 0;
	}
	
	public function countUsersByRole($role)
	{
		$query = $this->db->prepare("SELECT COUNT(*) as total FROM utilisateur WHERE role = :role");
		$query->bindValue(':role', $role, PDO::PARAM_STR);
		$query->execute();
		$result = $query->fetch(PDO::FETCH_ASSOC);
		return $result['total'] ?? 0;
	}
	
	public function getLatestSubscribers($limit = 10)
	{
		$query = $this->db->prepare("SELECT id, username, email, created_at FROM utilisateur WHERE role = '2' ORDER BY created_at DESC LIMIT :limit");
		$query->bindValue(':limit', $limit, PDO::PARAM_INT);
		$query->execute();
		$result = $query->fetchAll(PDO::FETCH_ASSOC);
		return $result ?? array();
	}
}
?>
