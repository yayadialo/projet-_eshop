<?php include 'inc/header.php';
include 'inc/sidebar.php';
include_once('../Helpers/format.php');
include_once('../Classes/Produit.php');
include_once('../Classes/Categorie.php');
$prod = new Produit();
$cat = new Categorie();

if (!isset($_GET['prodid']) || $_GET['prodid'] == NULL) {
    echo "<script> window.location = 'produitlist.php';</script>";
    exit;
} else {
    $id = preg_replace('/[^0-9]/', '', $_GET['prodid']);
}

if (isset($_POST['submit_edit'])) {
    // $data_id = $_POST['data_id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $prix = $_POST['prix'] ?? 0;
    $quantite = $_POST['quantite'] ?? 0;
    $categorie_id = $_POST['categorie_id'] ?? 0;
    $photoLink = $_POST['photo'] ?? '';

    // Gestion de l'upload de photo si fourni
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0 && $_FILES['photo']['size'] > 0) {
        $photoLink = $prod->uploadPhoto();
    }

    // Appeler la fonction de mise à jour
    $updateProd = $prod->prodUpdate($name, $description, $prix, $quantite, $photoLink, $categorie_id, $id);
}

?>
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">
            <!--breadcrumb-->
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <div class="page-title">
                            <h4 class="mb-0 font-size-18">Détails Produit</h4>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                <li class="breadcrumb-item">Produit</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <!--end breadcrumb-->
            <div class="page-content-wrapper">
                <div class="user-profile-page">
                    <?php
                    if (isset($updateProd)) {
                        echo $updateProd;
                    }
                    $getProd = $prod->getProduitById($id);

                    if ($getProd) {
                        foreach ($getProd as $a) {
                    ?>
                            <div class="card radius-15">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 col-lg-7 border-right">
                                            <div class="clearfix">
                                                <div class="directory-img float-start me-4">
                                                    <?php if (!empty($a['photo_link'])) { ?>
                                                        <img class="rounded shadow" src="../upload/<?php echo htmlspecialchars($a['photo_link']); ?>" width="250" height="250" alt="Product Photo" />
                                                    <?php } else { ?>
                                                        <img class="rounded shadow" src="https://via.placeholder.com/250x250?text=No+Photo" alt="No Photo" width="250" height="250">
                                                    <?php } ?>
                                                </div>

                                                <div class="ml-md-4 flex-grow-1">
                                                    <br>
                                                    <br>
                                                    <div class="d-flex align-items-center mb-1">
                                                        <h4 class="mb-0"><?php echo htmlspecialchars($a['name']); ?></h4>
                                                    </div>

                                                    <h5 class="text-primary"><i class='bx bx-box'></i>Produits</h5>
                                                    <a href="produitlist.php">
                                                        <button type="button" class="btn btn-primary">Liste</button>
                                                    </a>
                                                    photo
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 col-lg-5">
                                            <div class="card">
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover align-middle mb-0">
                                                            <tbody>
                                                                <tr>
                                                                    <td>
                                                                        <h5 class="font-size-16">Prix</h5>
                                                                    </td>
                                                                    <td>
                                                                        <h4>
                                                                            <span class="badge bg-light"><?php echo number_format($a['prix']); ?> FCFA</span>
                                                                        </h4>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <h5 class="font-size-16">Quantité</h5>
                                                                    </td>
                                                                    <td>
                                                                        <h4>
                                                                            <span class="badge bg-light"><?php echo $a['quantite']; ?></span>
                                                                        </h4>
                                                                    </td>
                                                                </tr>
                                                                <tr>
                                                                    <td>
                                                                        <h5 class="font-size-16">Catégorie</h5>
                                                                    </td>
                                                                    <td>
                                                                        <h4>
                                                                            <span class="badge bg-light"><?php echo htmlspecialchars($a['categorie_name'] ?? 'N/A'); ?></span>
                                                                        </h4>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="card shadow-none border mb-0 radius-15 mt-4">
                                        <div class="card-body">
                                            <div class="form-body">
                                                <form method="post" action="" enctype="multipart/form-data">
                                                    <div class="row">
                                                        <div class="col-12 col-lg-6 border-right">
                                                            <div class="mb-3 row">
                                                                <label for="name" class="col-md-3 col-form-label">Nom du produit*</label>
                                                                <div class="col-md-9">
                                                                    <input class="form-control" type="text" id="name" name="name" value="<?php echo htmlspecialchars($a['name']); ?>" required>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3 row">
                                                                <label for="description" class="col-md-3 col-form-label">Description</label>
                                                                <div class="col-md-9">
                                                                    <textarea class="form-control" id="description" name="description" required rows="4"><?php echo htmlspecialchars($a['description']); ?></textarea>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3 row">
                                                                <label for="prix" class="col-md-3 col-form-label">Prix (FCFA)*</label>
                                                                <div class="col-md-9">
                                                                    <input class="form-control" type="number" id="prix" name="prix" value="<?php echo $a['prix']; ?>" step="1" required>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3 row">
                                                                <label for="quantite" class="col-md-3 col-form-label">Quantité*</label>
                                                                <div class="col-md-9">
                                                                    <input class="form-control" type="number" id="quantite" name="quantite" value="<?php echo $a['quantite']; ?>" required>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 col-lg-6">
                                                            <div class="mb-3 row">
                                                                <label for="categorie_id" class="col-md-3 col-form-label">Catégorie*</label>
                                                                <div class="col-md-9">
                                                                    <select class="form-control select2" id="categorie_id" name="categorie_id" required>
                                                                        <option value="">Choisir une catégorie</option>
                                                                        <?php
                                                                        $getCategories = $cat->getAllcategorie();
                                                                        if (isset($getCategories)) {
                                                                            foreach ($getCategories as $cat_item) {
                                                                                $selected = ($cat_item['id'] == $a['categorie_id']) ? 'selected' : '';
                                                                        ?>
                                                                                <option value="<?php echo $cat_item['id']; ?>" <?php echo $selected; ?>><?php echo htmlspecialchars($cat_item['name']); ?></option>
                                                                        <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                </div>
                                                            </div>

                                                            <div class="mb-3 row">
                                                                <label for="photo" class="col-md-3 col-form-label">Photo du produit</label>
                                                                <div class="col-md-9">
                                                                    <input class="form-control" type="file" id="photo" name="photo" accept="image/*">
                                                                    <small class="form-text text-muted">Formats acceptés : jpg, jpeg, png, gif</small>
                                                                    <?php if (!empty($a['photo_link'])) { ?>
                                                                        <div class="mt-2">
                                                                            <small class="text-muted">Photo actuelle : <?php echo htmlspecialchars($a['photo_link']); ?></small>
                                                                        </div>
                                                                    <?php } ?>
                                                                </div>
                                                            </div>

                                                            <input type="hidden" id="photoLink" name="photoLink" value="<?php echo htmlspecialchars($a['photo_link'] ?? ''); ?>">
                                                            <input type="hidden" name="data_id" value="<?php echo $a['id']; ?>">

                                                            <div class="mt-4">
                                                                <button type="submit" name="submit_edit" class="btn btn-outline-secondary">Modifier</button>
                                                                <a href="produitlist.php">
                                                                    <button type="button" class="btn btn-primary">Annuler</button>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <!--end page-content-wrapper-->
</div>
<!--end page-wrapper-->
<?php include 'inc/footer.php'; ?>