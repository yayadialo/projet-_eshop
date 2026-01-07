<?php
$filepath = realpath(dirname(__FILE__));
include_once($filepath . '/../Lib/database.php');
include_once($filepath . '/../Helpers/format.php');

?>
<?php
class Categorie
{
	private $db;
	private $fm;

	public function  __construct()
	{
		$this->db = Database::getInstance();
		$this->fm = new Format();
	}
	public function categorieInsert($name, $description)
	{
		$nom = $this->fm->validation($name);

		//$description = $this->fm->validation($description);
		//$password =  $this->fm->validation(password_hash($password, PASSWORD_DEFAULT));
		
		if (empty($name) || empty($description)  == "Choisir une categorie") {
			$msg = "<h5> <span class='error'>Ces Champs  ne peuvent pas etre vides </span> </h5>";
			return $msg;
		} else {

			$query = $this->db->prepare("INSERT into  categories (name,description,created_at,updated_at)
	values
	(:name,:description,:created_at,:updated_at)");
			$query->bindValue('name', $nom, PDO::PARAM_STR);
			$query->bindValue('description', $description, PDO::PARAM_STR);
			$query->bindValue('created_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
			$query->bindValue('updated_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
			$categorieInsert = $query->execute() or die("User deja créé");
			

			if ($categorieInsert) {
				$msg = '<div class="alert alert-primary" role="alert">
  categorie Inserer avec succes!
    </div>';
				return $msg;
			} else {
				$msg = '<div class="alert alert-danger" role="alert">
  categorie non Inserer!
    </div>';
				return $msg;
			}
		}
	}
	public function getAllcategorie()
	{

		$query = $this->db->prepare("SELECT * from categories order by id desc");
		$query->execute();
		$result = $query->fetchAll();
		return $result;
	}

	public function getcategorieById($id)
	{
		$query = $this->db->prepare("SELECT * from categories where id=:id");
		$query->bindValue('id', $id, PDO::PARAM_INT);
		$query->execute(array(':id' => $id));
		if ($query)
			$result = $query->fetchAll();
		return $result;
	}
	public function categorieUpdate($nom, $description, $id)
	{
		$nom = $this->fm->validation($nom);
		$description = $this->fm->validation($description);
		
		if (empty($nom) || empty($description)) {

			$msg = '<div class="alert alert-primary" role="alert">
	 Remplir tous les champs!
    </div>';
			return $msg;
		} else {
			$query = $this->db->prepare("UPDATE categories  set name = :name,
 	 description =:description,
 	
	updated_at =:updated_at
 	 where id=:id");
			$query->bindValue('name', $nom, PDO::PARAM_STR);
			$query->bindValue('description', $description, PDO::PARAM_STR);
			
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
	
	public function delcategorieById($id)
	{
		$query = $this->db->prepare("DELETE from categories  where Id=:Id");
		$query->bindValue('Id', $id, PDO::PARAM_INT);
		$query->execute(array(':Id' => $id));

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
	
	public function countAllCategories()
	{
		$query = $this->db->prepare("SELECT COUNT(*) as total FROM categories");
		$query->execute();
		$result = $query->fetch(PDO::FETCH_ASSOC);
		return $result['total'] ?? 0;
	}
}
?>
