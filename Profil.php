<?php
$filepath = realpath(dirname(__FILE__));
include_once($filepath . '/../Lib/database.php');
include_once($filepath . '/../Helpers/format.php');

?>
<?php
class Profil
{
  private $db;
  private $fm;

  public function  __construct()
  {
    $this->db = Database::getInstance();
    $this->fm = new Format();
  }
  public function proInsert($designation, $description)
  {
    $designation = $this->fm->validation($designation);
    //$description = $this->fm->validation($description);
    if (empty($designation)) {
      $msg = '<div class="alert alert-warning" role="alert">Ce Champ  ne peut pas etre vide </div>';
      return $msg;
    } else {
      $query1 = $this->db->prepare("SELECT * from profil where libelle=:libelle");
      $query1->bindValue('libelle', $designation, PDO::PARAM_STR);
      $query1->execute(array(':libelle' => $designation));
      $result1 = $query1->fetchAll();
      if ($result1) {
        foreach ($result1 as $rs) {
          if ($rs['libelle'] == $designation) {

            $msg = '<div class="alert alert-warning" role="alert">
 Profil déja créée !
</div>';
            return $msg;
          }
        }
      }
      $query = $this->db->prepare("INSERT into  profil (libelle,description)values
  (:libelle,:description)");
      $query->bindValue('libelle', $designation, PDO::PARAM_STR);
      $query->bindValue('description', $description);
      $proInsert = $query->execute(array('libelle' => $designation, 'description' => $description));

      if ($proInsert) {
        $msg = '<div class="alert alert-primary" role="alert">
  Profil Inséré avec succes!
 </div>';
        return $msg;
      } else {
        $msg = '<div class="alert alert-danger" role="alert">
    Profil non Inséré!
   </div>';
        return $msg;
      }
    }
  }
  public function getAllprofil()
  {
    $query = $this->db->prepare("SELECT * from profil order by id desc");
    $query->execute();
    $result = $query->fetchAll();
    return $result;
  }

  public function getproById($id)
  {
    $query = $this->db->prepare("SELECT * from profil  where id=:id");
    $query->bindValue('id', $id, PDO::PARAM_INT);
    $query->execute(array(':id' => $id));
    if ($query)
      $result = $query->fetchAll();
    return $result;
  }
  public function proUpdate($designation, $description, $id)
  {
    $designation = $this->fm->validation($designation);

    if (empty($designation)) {
      $msg = '<div class="alert alert-primary" role="alert">
  Le Libelle ne peut pas etre vide
 </div>';
      return $msg;
    } else {
      $query = $this->db->prepare("UPDATE profil set 
   libelle =:libelle, 
   description=:description
   where id=:id");
      $updtate_row = $query->execute(array('libelle' => $designation, 'description' => $description, 'id' => $id));
      if ($updtate_row) {
        $msg = '<div class="alert alert-primary" role="alert">
    Profil modifié avec succes!
   </div>';
        return $msg;
      } else {
        $msg = "<span class='error'>Profil non Modifié</span>";
        return $msg;
      }
    }
  }
  public function delproById($id)
  {
    $query = "DELETE from profil where Id= '$id'";
    $deldata = $this->db->delete($query);
    if ($deldata) {
      $msg = '<div class="alert alert-primary" role="alert">
    Profil Supprimé avec succes!
    </div>';
      return $msg;
    } else {
      $msg = '<div class="alert alert-danger" role="alert">
    Profil non Supprimé!
    </div>';
      return $msg;
    }
  }
}
?>
