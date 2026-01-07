<?php
$filepath = realpath(dirname(__FILE__));
include_once($filepath . '/../Lib/database.php');
include_once($filepath . '/../Helpers/format.php');

?>
<?php
class Produit
{
  private $db;
  private $fm;

  public function  __construct()
  {
    $this->db = Database::getInstance();
    $this->fm = new Format();
  }
  public function uploadPhoto()
  {
    $photoLink = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
      $photo = $_FILES['photo'];
      $allowed = ['jpg', 'jpeg', 'png', 'gif'];
      $filename = $photo['name'];
      $filetype = pathinfo($filename, PATHINFO_EXTENSION);

      error_log("uploadPhoto: Fichier reçu - Nom: {$filename}, Type: {$filetype}, Size: {$photo['size']}, Error: {$photo['error']}");

      if (in_array(strtolower($filetype), $allowed)) {
        $upload_dir = realpath(dirname(__FILE__)) . '/../upload/';
        error_log("uploadPhoto: Upload dir = {$upload_dir}");
        
        if (!is_dir($upload_dir)) {
          mkdir($upload_dir, 0755, true);
          error_log("uploadPhoto: Répertoire créé");
        }
        
        $new_filename = uniqid() . '.' . $filetype;
        $full_path = $upload_dir . $new_filename;
        error_log("uploadPhoto: Tentative de déplacement vers: {$full_path}");
        
        if (move_uploaded_file($photo['tmp_name'], $full_path)) {
          $photoLink = $new_filename;
          error_log("uploadPhoto: Succès - Nouveau nom: {$photoLink}");
        } else {
          error_log("uploadPhoto: Échec du déplacement du fichier");
        }
      } else {
        error_log("uploadPhoto: Type de fichier non autorisé: {$filetype}");
      }
    } else {
      error_log("uploadPhoto: Pas de fichier photo reçu ou erreur: " . var_export($_FILES['photo'] ?? 'NOT SET', true));
    }
    return $photoLink;
  }

  public function produitInsert($name, $description, $prix, $quantite, $photoLink, $categorie_id)
  {
    $name = $this->fm->validation($name);
    $description = $this->fm->validation($description);
    $prix = $this->fm->validation($prix);
    $quantite = $this->fm->validation($quantite);
    $categorie_id = $this->fm->validation($categorie_id);

    if (empty($description) || empty($name) || empty($prix) || empty($quantite) || empty($categorie_id)) {
      $msg = "<h5> <span class='error'>Les champs  ne peuvent pas etre vides </span> </h5>";
      return $msg;
    } else {
      $query = $this->db->prepare("INSERT into  produits (name, description, prix, quantite, categorie_id, created_at, photo_link) VALUES (:name, :description, :prix, :quantite, :categorie_id, :created_at, :photo_link)");

      $query->bindValue(':name', $name, PDO::PARAM_STR);
      $query->bindValue(':description', $description, PDO::PARAM_STR);
      $query->bindValue(':prix', $prix, PDO::PARAM_STR);
      $query->bindValue(':quantite', $quantite, PDO::PARAM_STR);
      $query->bindValue(':categorie_id', $categorie_id, PDO::PARAM_STR);
      $query->bindValue(':created_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
      $query->bindValue(':photo_link', !empty($photoLink) ? $photoLink : '', PDO::PARAM_STR);

      $produitInsert = $query->execute();

      if ($produitInsert) {
        $msg = '<div class="alert alert-primary" role="alert">Produit Inséré </div>';
        return $msg;
      } else {
        $msg = '<div class="alert alert-primary" role="alert">Produit non Inséré </div>';
        return $msg;
      }
    }
  }
  public function getAllproduit()
  {

    $query = $this->db->prepare("SELECT p.*, c.name as categorie_name from produits p, categories c WHERE p.categorie_id = c.id ORDER BY p.id DESC");
    $query->execute();
    $result = $query->fetchAll();
    return $result;
  }
  public function getProduitById($id)
  {
    $query = $this->db->prepare("SELECT p.*, c.name as categorie_name from produits p, categories c WHERE p.categorie_id = c.id  and  p.id=:id");
    $query->bindValue('id', $id, PDO::PARAM_INT);
    $query->execute(array(':id' => $id));
    if ($query)
      $result = $query->fetchAll();
    return $result;
  }
  public function prodUpdate($name, $description, $prix, $quantite, $photoLink, $categorie_id, $id)
  {
    $name = $this->fm->validation($name);
    $prix = $this->fm->validation($prix);
    $quantite = $this->fm->validation($quantite);
    $categorie_id = $this->fm->validation($categorie_id);
    $data_id = $this->fm->validation($id);
    
    if (empty($name)  || empty($prix) || empty($quantite) || empty($categorie_id)) {
      $msg = '<div class="alert alert-primary" role="alert">Les champs  ne peuvent pas etre vides</div>';
      return $msg;
    } else {
      // Si une nouvelle photo est uploadée, utiliser le nouveau nom, sinon garder l'ancien
      if (!empty($photoLink)) {
        $query = $this->db->prepare("UPDATE produits SET name=:name, description=:description, prix=:prix, quantite=:quantite, photo_link=:photo_link, categorie_id=:categorie_id, updated_at=:updated_at WHERE id=:id");
        $query->bindValue(':photo_link', $photoLink, PDO::PARAM_STR);
      } else {
        $query = $this->db->prepare("UPDATE produits SET name=:name, description=:description, prix=:prix, quantite=:quantite, categorie_id=:categorie_id, updated_at=:updated_at WHERE id=:id");
      }
      
      $query->bindValue(':name', $name, PDO::PARAM_STR);
      $query->bindValue(':description', $description, PDO::PARAM_STR);
      $query->bindValue(':prix', $prix, PDO::PARAM_STR);
      $query->bindValue(':quantite', $quantite, PDO::PARAM_STR);
      $query->bindValue(':categorie_id', $categorie_id, PDO::PARAM_STR);
      $query->bindValue(':updated_at', date("Y-m-d H:i:s"), PDO::PARAM_STR);
      $query->bindValue(':id', $data_id, PDO::PARAM_STR);
      
      $updtate_row = $query->execute();
      
      if ($updtate_row) {
        $msg = '<div class="alert alert-primary" role="alert">Produit Modifié avec succes</div>';
        return $msg;
      } else {
        $msg = '<div class="alert alert-primary" role="alert">Produit non Modifié</div>';
        return $msg;
      }
    }
  }
  public function delproduitById($id)
  {
    $query = $this->db->prepare("DELETE from produits where id=:id");
    $deldata = $query->execute(array('id' => $id));

    if ($deldata) {
      $msg = '<div class="alert alert-primary" role="alert">Produit Supprimé </div>';
      return $msg;
    } else {
      $msg = '<div class="alert alert-primary" role="alert">Produit non Supprimé </div>';
      return $msg;
    }
  }
  
  public function countAllProducts()
  {
    $query = $this->db->prepare("SELECT COUNT(*) as total FROM produits");
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    return $result['total'] ?? 0;
  }
}
?>
