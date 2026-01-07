<?php
include_once 'inc/header.php';
include_once 'inc/sidebar.php'; ?>

<?php
include_once('../Classes/Categorie.php');
$cat = new Categorie();

// Récupérer l'ID de la catégorie
$id = isset($_GET['catid']) ? preg_replace('/[^0-9]/', '', $_GET['catid']) : 0;

// Charger les données de la catégorie
$categorie = $cat->getcategorieById($id);
if (!$categorie) {
    echo '<script language="Javascript">document.location.replace("categorielist.php");</script>';
    exit;
}
$cat_data = $categorie[0];

// Traiter la mise à jour
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['area'];
    $updateCat = $cat->categorieUpdate($name, $description, $id);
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
                            <h4 class="mb-0 font-size-18">categorie</h4>
                            <ol class="breadcrumb">
                                <!-- <li class="breadcrumb-item"><a href="javascript: void(0);">
                                            SENELEC
                                        </a></li> -->
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Page</a></li>
                                <li class="breadcrumb-item">Modification</li>
                            </ol>
                        </div>


                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="page-content-wrapper">
                <?php
                if (isset($updateCat)) {
                    echo $updateCat;
                }
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Demo purpose only -->
                                <div style="min-height: 300px;">

                                   
                                    <form class="form-horizontal" method="post" action="categorieedit.php?catid=<?php echo $id; ?>">
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Libelle categorie</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" name="name" placeholder="Entrer categorie..." value="<?php echo isset($cat_data['name']) ? htmlspecialchars($cat_data['name']) : ''; ?>" id="example-text-input" required>
                                            </div>

                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Description</label>

                                            <div class="col-md-10">
                                                <textarea id="elm1" name="area"><?php echo isset($cat_data['description']) ? htmlspecialchars($cat_data['description']) : ''; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="col-6 text-end">
                                            <button class="btn btn-primary w-md waves-effect waves-light" type="submit" name="submit" value="Modifier">Modifier</button>
                                        </div>

                                    </form>

                                    <!-- End Row -->
                                    <!-- <p>Your content here</p> -->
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

<!-- </div> -->
<!-- Container-fluid -->
<!-- </div> -->
<!-- End Page-content -->

<?php include 'inc/footer.php'; ?>
<!--tinymce js-->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/tinymce/tinymce.min.js"></script>
<!-- init js -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/form-editor.init.js"></script>
