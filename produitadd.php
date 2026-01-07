<?php include 'inc/header.php'; ?>
<?php include 'inc/sidebar.php'; ?>
<?php include_once('../Lib/database.php');
include_once('../Lib/session.php');
include_once('../Helpers/format.php');
include_once('../Classes/Produit.php');
include_once('../Classes/Categorie.php');
$prod = new Produit();
$cat = new Categorie();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $name = $_POST['name'];
    $designation = $_POST['designation'];
    $prix = $_POST['prix'];
    $quantite = $_POST['quantite'];
    $categorie_id = $_POST['categorie_id'];
    
    // Traitement de l'upload de photo via la méthode de la classe
    $photoLink = $prod->uploadPhoto();

    $insertProd = $prod->produitInsert($name, $designation, $prix, $quantite, $photoLink, $categorie_id);
}
?>
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <div class="page-title">
                            <h4 class="mb-0 font-size-18">Produits</h4>
                            <ol class="breadcrumb">
                                <!-- <li class="breadcrumb-item"><a href="javascript: void(0);">
                                        SENELEC
                                    </a></li> -->
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                <li class="breadcrumb-item ">Ajout</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="page-content-wrapper">
                <?php
                if (isset($insertProd)) {
                    echo $insertProd;
                }
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Demo purpose only -->
                                <div style="min-height: 300px;">
                                    <form class="form-horizontal" method="post" action="produitadd.php" enctype="multipart/form-data">
                                        <div class="mb-3 row">
                                            <label class="col-md-2 col-form-label">Catégorie*</label>
                                            <div class="col-md-10">
                                                <select class="form-control select2" name="categorie_id" required="">
                                                    <option value="">Choisir une catégorie</option>
                                                    <?php $getCategories = $cat->getAllcategorie();
                                                    if (isset($getCategories)) {
                                                        foreach ($getCategories as $a) { ?>
                                                            <option value="<?php echo $a['id']; ?>"><?php echo $a['name']; ?></option>
                                                    <?php }
                                                    } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Nom du produit*</label>
                                            <div class="col-md-10">
                                                <input type="text" class="form-control" required="" placeholder="Entrer le nom du produit" name="name" />
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Description*</label>
                                            <div class="col-md-10">
                                                <textarea class="form-control" required="" placeholder="Entrer la description" name="designation" rows="4"></textarea>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="example-tel-input" class="col-md-2 col-form-label">Prix (FCFA)*</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="number" placeholder="Entrer le prix" required="" step="0.01" id="example-tel-input" name="prix">
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="example-tel-input" class="col-md-2 col-form-label">Quantité*</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="number" placeholder="Entrer la quantité" required="" id="example-tel-input" name="quantite">
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <label for="example-file-input" class="col-md-2 col-form-label">Photo du produit</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="file" id="example-file-input" name="photo" accept="image/*">
                                                <small class="form-text text-muted">Formats acceptés : jpg, jpeg, png, gif</small>
                                            </div>
                                        </div>

                                        <div class="col-6 text-end">
                                            <button class="btn btn-primary w-md waves-effect waves-light" type="submit" name="submit" value="Enregistre">Enregistrer</button>
                                        </div>
                                    </form>
                                    <!-- End Row -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page content-->

        </div> <!-- container-fluid -->

    </div> <!-- content -->

</div>

<?php include 'inc/footer.php'; ?>
<!--tinymce js-->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/tinymce/tinymce.min.js"></script>

<!-- init js -->
<!-- form advanced init -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/form-advanced.init.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/form-editor.init.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>

<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>
