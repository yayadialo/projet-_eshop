<?php include 'inc/header.php'; ?>
<?php 
include_once('../Classes/User.php');
include_once('../Classes/Categorie.php');
include_once('../Classes/Produit.php');

$user = new User();
$categorie = new Categorie();
$produit = new Produit();

$totalUsers = $user->countAllUsers();
$adminUsers = $user->countUsersByRole('1'); // Administrateurs
$subscriberUsers = $user->countUsersByRole('2'); // Abonnés
$totalCategories = $categorie->countAllCategories();
$totalProducts = $produit->countAllProducts();
$latestSubscribers = $user->getLatestSubscribers(10);
?>
<?php include 'inc/sidebar.php'; ?>
<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <div class="page-title">
                            <h3 style='color:white;'>ESHOP Monitoring  System</h3>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item">Dashboard</li>
                            </ol>

                        </div>

                    </div>
                </div>
            </div>
            <!-- end page title -->

            <!-- Start page content-wrapper -->
            <div class="page-content-wrapper">
                <br>
                <div class="row">
                    <!-- Carte Administrateurs -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card bg-primary mini-stat position-relative shadow">
                            <div class="card-body">
                                <div class="mini-stat-desc">
                                    <div class="text-white text-center">
                                        <i class="mdi mdi-shield-account font-size-32"></i>
                                        <h4 class="text-uppercase font-size-16 text-white-50 mt-3">Administrateurs</h4>
                                        <h1 class="mb-3 text-white text-center"><?php echo $adminUsers; ?></h1>
                                        <a href="Userlist.php" class="btn btn-sm btn-light">Voir Plus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Col -->

                    <!-- Carte Abonnés -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card bg-primary mini-stat position-relative shadow">
                            <div class="card-body">
                                <div class="mini-stat-desc">
                                    <div class="text-white text-center">
                                        <i class="mdi mdi-account-multiple font-size-32"></i>
                                        <h4 class="text-uppercase font-size-16 text-white-50 mt-3">Abonnés</h4>
                                        <h1 class="mb-3 text-white text-center"><?php echo $subscriberUsers; ?></h1>
                                        <a href="Userlist.php" class="btn btn-sm btn-light">Voir Plus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Col -->

                    <!-- Carte Catégories -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card bg-primary mini-stat position-relative shadow">
                            <div class="card-body">
                                <div class="mini-stat-desc">
                                    <div class="text-white text-center">
                                        <i class="mdi mdi-folder-multiple font-size-32"></i>
                                        <h4 class="text-uppercase font-size-16 text-white-50 mt-3">Catégories</h4>
                                        <h1 class="mb-3 text-white text-center"><?php echo $totalCategories; ?></h1>
                                        <a href="categorielist.php" class="btn btn-sm btn-light">Voir Plus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Col -->

                    <!-- Carte Produits -->
                    <div class="col-xl-3 col-md-6 mb-4">
                        <div class="card bg-primary mini-stat position-relative shadow">
                            <div class="card-body">
                                <div class="mini-stat-desc">
                                    <div class="text-white text-center">
                                        <i class="mdi mdi-shopping-outline font-size-32"></i>
                                        <h4 class="text-uppercase font-size-16 text-white-50 mt-3">Produits</h4>
                                        <h1 class="mb-3 text-white text-center"><?php echo $totalProducts; ?></h1>
                                        <a href="produitlist.php" class="btn btn-sm btn-light">Voir Plus</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- End Col -->

                </div>

                <!-- Derniers Abonnés Section -->
                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card shadow">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="mdi mdi-account-plus"></i> Derniers Utilisateurs Abonnés
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-striped align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>ID</th>
                                                <th>Nom d'utilisateur</th>
                                                <th>Email</th>
                                                <th>Date d'inscription</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            if (!empty($latestSubscribers)) {
                                                foreach ($latestSubscribers as $subscriber) {
                                            ?>
                                            <tr>
                                                <td><span class="badge bg-primary"><?php echo $subscriber['id']; ?></span></td>
                                                <td><?php echo htmlspecialchars($subscriber['username']); ?></td>
                                                <td><?php echo htmlspecialchars($subscriber['email']); ?></td>
                                                <td><?php echo date('d/m/Y H:i', strtotime($subscriber['created_at'])); ?></td>
                                                <td>
                                                    <a href="UserDetail.php?usid=<?php echo $subscriber['id']; ?>" class="btn btn-sm btn-info">
                                                        <i class="mdi mdi-eye"></i> Voir
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php 
                                                }
                                            } else {
                                            ?>
                                            <tr>
                                                <td colspan="5" class="text-center text-muted">Aucun abonné pour le moment</td>
                                            </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fin Derniers Abonnés -->
                        
            </div>
            <br>

   </div>
        <!-- end page-content-wrapper-->

    </div>
    <!-- Container-fluid -->
</div>
<!-- End Page-content -->


<footer class="footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 text-center">
                <script>
                    document.write(new Date().getFullYear())
                </script> © <span class="d-none d-sm-inline-block">- By
                    Yaya Team.</span>
            </div>

        </div>
    </div>
</footer>
</div>
<!-- end main content-->

</div>
<!-- END layout-wrapper -->


<!-- Right bar overlay-->
<div class="rightbar-overlay"></div>

<!-- JAVASCRIPT -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery/jquery.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/metismenu/metisMenu.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/simplebar/simplebar.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/node-waves/waves.min.js"></script>
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>

<!-- Chart JS -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/chart.js/Chart.bundle.min.js"></script>
<!-- Peity JS -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/peity/jquery.peity.min.js"></script>

<!-- <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/morris.js/morris.min.js"></script>

<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/raphael/raphael.min.js"></script> -->

<!-- Dashboard init JS -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/dashboard.init.js"></script>

<!-- App js -->
<script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/app.js"></script>
<!-- // ./assets/Agroxa_v2.0.0/Admin/Green/dist/ -->

</body>

</html>