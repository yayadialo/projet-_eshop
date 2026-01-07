<?php include 'inc/header.php'; ?>
<?php include 'inc/sidebar.php'; ?>
<?php
include_once '../Classes/Categorie.php';
$cate = new Categorie();

// Traitement suppression si demandé via GET
if (isset($_GET['delid'])) {
    $delid = preg_replace('/[^0-9]/', '', $_GET['delid']);
    $delcat = $cate->delcategorieById($delid);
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
                            <h4 class="mb-0 font-size-18">Categories</h4>
                            <ol class="breadcrumb">
                                <!-- <li class="breadcrumb-item"><a href="javascript: void(0);">
										SENELEC
									</a></li> -->
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                <li class="breadcrumb-item ">Liste</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end page title -->
            <div class="page-content-wrapper">
                <?php if (isset($delcat)) {
                    echo $delcat;
                } ?>

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">


                                <table id="datatable-buttons" class="table table-striped table-bordered dt-responsive nowrap" style="border-collapse: collapse; border-spacing: 0; width: 100%;">

                                    <thead>
                                        <tr>
                                            <th>No Série </th>
                                            <th>Libelle </th>

                                            <?php if (Session::get('profil') == 1 || Session::get('profil') == 3) {
                                            ?>
                                                <th>Action </th>
                                            <?php } ?>

                                        </tr>
                                    </thead>

                                    <tbody>

                                        <?php
                                        $getcat = $cate->getAllcategorie();
                                        if ($getcat) {
                                            $ii = 1;
                                            foreach ($getcat as $i) { ?>

                                                <tr>
                                                    <td> <?php echo $ii++; ?> </td>
                                                    <td> <?php echo $i['name']; ?> </td>
                                                    <?php if (Session::get('profil') == 1 ||  Session::get('profil') == 3) { ?>
                                                        <td>
                                                            <a href="Profiledit.php?proid=<?php echo $i['id'] ?>">
                                                                <button type="button" class="btn waves-effect waves-light">
                                                                    Editer
                                                                </button>
                                                            </a>

                                                            <!-- Bouton Supprimer : demande confirmation via JS -->
                                                            <button type="button" class="btn btn-danger waves-effect waves-light btn-delete" data-id="<?php echo $i['id']; ?>">
                                                                Supprimer
                                                            </button>
                                                           
                                                        </td>
                                                    <?php } ?>
                                                </tr>

                                        <?php }
                                        }
                                        ?>
                                    </tbody>

                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- end col -->
                </div>
            </div>
            <!-- end page content-->

        </div> <!-- container-fluid -->

    </div> <!-- content -->

</div><?php include 'inc/footer.php'; ?>
<script>
    // Suppression : ouverture du modal de confirmation stylé
    $("body").delegate(".btn-delete", "click", function(event) {
        event.preventDefault();
        var id = $(this).data('id');
        var libelle = $(this).closest('tr').find('td').eq(1).text().trim();
        $("#deleteModalText").text('Voulez-vous vraiment supprimer la catégorie « ' + libelle + ' » ?');
        $("#confirmDeleteBtn").data('id', id);
        $("#deleteModal").modal('show');
    });

    // Bouton de confirmation dans le modal
    $("body").delegate("#confirmDeleteBtn", "click", function(event) {
        var id = $(this).data('id');
        // redirection vers la même logique GET existante
        window.location.href = "categorielist.php?delid=" + id;
    });

    // Bouton Annuler : fermer le modal
    $("body").delegate("#cancelDeleteBtn", "click", function(event) {
        event.preventDefault();
        $("#deleteModal").modal('hide');
    });
</script>

<style>
    .modal-confirm {
        color: #636363;
    }

    .modal-confirm .modal-content {
        padding: 20px;
        border-radius: 5px;
        border: none;
    }

    .modal-confirm .modal-header {
        border-bottom: none;
        position: relative;
        justify-content: center;
    }

    .modal-confirm .icon-box {
        width: 80px;
        height: 80px;
        margin: 0 auto;
        border-radius: 50%;
        z-index: 9;
        background: #ef513a;
        padding: 15px;
        text-align: center;
        color: #fff;
        box-shadow: 0px 2px 2px rgba(0, 0, 0, 0.1);
    }

    .modal-confirm .icon-box i {
        font-size: 36px;
        line-height: 50px;
    }

    .modal-confirm .modal-title {
        text-align: center;
        font-size: 20px;
        margin: 10px 0 0;
    }

    .modal-confirm .modal-footer {
        border: none;
        text-align: center;
        margin-top: 15px;
    }

    .modal-confirm .btn {
        min-width: 120px;
        border-radius: 4px;
    }

    .modal-confirm .btn-secondary {
        background: #f5f5f5;
        color: #666;
        border: none;
    }

    .modal-confirm .btn-danger {
        background: #ef513a;
        color: #fff;
        border: none;
    }
</style>
<div id="deleteModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content modal-confirm">
            <div class="modal-header justify-content-center">
                <div class="icon-box"><i class="fa fa-trash"></i></div>
            </div>
            <div class="modal-body text-center">
                <h4 class="modal-title">Confirmer la suppression</h4>
                <p id="deleteModalText">Voulez-vous vraiment supprimer cet élément ?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" id="cancelDeleteBtn" data-dismiss="modal" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Supprimer</button>
            </div>
        </div>
    </div>
</div>

<!-- Required datatable js -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

<!-- Responsive examples -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<!-- Buttons examples -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jszip/jszip.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<!-- Datatable init js -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/datatables.init.js"></script>




<!-- Responsive examples -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>