<?php
include_once 'inc/header.php';
include_once 'inc/sidebar.php'; ?>

<?php
include_once('../Classes/Categorie.php');
$cat = new Categorie();
if ($_SERVER['REQUEST_METHOD'] == 'POST'  && isset($_POST['submit'])) {
    $name = $_POST['name'];
    $description = $_POST['area'];
    $insertCat = $cat->categorieInsert($name, $description);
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
                                <li class="breadcrumb-item">Ajout</li>
                            </ol>
                        </div>


                    </div>
                </div>
            </div>
            <!-- end page title -->

            <div class="page-content-wrapper">
                <?php
                if (isset($insertCat)) {
                    echo $insertCat;
                }
                ?>
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- Demo purpose only -->
                                <div style="min-height: 300px;">

                                    <!-- <h4 class="card-title">Textual inputs</h4>
                                                <p class="card-title-desc">Here are examples of <code>.form-control</code>
                                                    applied
                                                    to each textual HTML5 <code>&lt;input&gt;</code> <code>type</code>.</p> -->
                                    <form class="form-horizontal" method="post" action="categorieadd.php">
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Libelle categorie</label>
                                            <div class="col-md-10">
                                                <input class="form-control" type="text" name="name" placeholder="Entrer categorie..." id="example-text-input" required>
                                            </div>

                                        </div>
                                        <div class="mb-3 row">
                                            <label for="example-text-input" class="col-md-2 col-form-label">Description</label>

                                            <div class="col-md-10">
                                                <textarea id="elm1" name="area"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-6 text-end">
                                            <button class="btn btn-primary w-md waves-effect waves-light" type="submit" name="submit" value="Enregistre">Enregistre</button>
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