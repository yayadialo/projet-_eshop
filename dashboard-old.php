<?php include 'inc/header.php'; ?>
<?php include 'inc/sidebar.php'; ?>
<?php
include_once('../Lib/session.php');
include_once('../Helpers/format.php');
include_once('../Classes/Formateur.php');
include_once('../Classes/Module.php');
include_once('../Classes/Formation.php');
include_once('../Classes/Evaluation.php');
include_once('../Classes/DetailFormation.php');
include_once('../Classes/Beneficiere.php');
include_once('../Classes/Employe.php');
$form = new Formation();
$for = new Formateur();
$module = new Module();
$hel = new Format();
$ev = new Evaluation();
$df = new DetailFormation();
$ben = new Beneficiere();
$emp = new Employe();
?>

<div class="main-content">

    <div class="page-content">
        <div class="container-fluid">

            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <div class="page-title">
                            <h3 style='color:white;'>Monitoring Learning System</h3>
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

                <div class="text-white">

                    <marquee class="text-white">

                        <h4 style="color:white">Bienvenue <?php echo Session::get('PrenomU') . " " . Session::get('NomU') ?>
                            <img src="inc/logoApp-dark.png" height="75px" width="" alt="Generic placeholder image">
                        </h4>
                    </marquee>
                  
                </div>
                <br>

                <!-- End Row -->


                <div>
                    <!-- <div class="card">
                        <div class="card-body"> -->


                    <table width="900" style="margin-left: auto; margin-right: auto; height:280px">
                        <!-- <thead>
                                <tr>
                                    <td class="text-center"><strong style="font-size: xx-large;color:#B494B4

">MENU++</strong></td>

                                </tr>

                            </thead> -->
                        <tr>
                            <td> <a href="Userlist.php"> <img src="inc/icones/user_mls.png" alt="users" height="190" width="200"></a></td>
                            <td> <a href="Modulelist.php"> <img src="inc/icones/modules_mls.png" alt="module" height="190" width="200"></a></td>
                            <td> <a href="Formationlist.php"> <img src="inc/icones/formations_mls.png" alt="formations" height="190" width="200"></a></td>
                            <td> <a href="DetailFormationlist.php"> <img src="inc/icones/catalogues_mls.png" alt="catalogues" height="190" width="200"></a></td>

                        </tr>

                        <tr>
                            <td> <a href="Employelist.php"> <img src="inc/icones/employers_mls.png" alt="employers" height="190" width="200"></a></td>
                            <td> <a href="BenefFormlist.php"> <img src="inc/icones/beneficiaires_mls.png" alt="beneficiaires" height="190" width="200"></a></td>
                            <td> <a href="Formateurlist.php"> <img src="inc/icones/formateurs_mls.png" alt="formateurs" height="190" width="200"></a></td>
                            <td> <a href="Evaluationlist.php"> <img src="inc/icones/evaluations_mls.png" alt="evaluations" height="190" width="200"></a></td>
                        </tr>

                    </table>

                    <!-- </div>
                    </div> -->
                </div>
                <br>
                <!-- </div> -->
                <!-- </div> -->
                <div class="row">


                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title mb-4">Employés</h4>

                                <div id="piecharemp" height="800"></div>

                            </div>
                            <!-- End Cardbody-->
                        </div>
                        <!-- End Card-->
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">

                                <h4 class="card-title mb-4">Bénéficiaires</h4>

                                <div id="piecharben" height="300"></div>

                            </div>
                        </div>
                        <!-- End Card-->
                    </div>
                    <!-- End Col -->
                    <!-- end Col -->
                </div>

            </div>
            <!-- End Row -->
            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">Modules déroulés</h4>


                            <canvas id="myChart" class="morris-chart-height morris-charts"></canvas>

                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End Card -->
                </div>
                <!-- End Col -->

                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">Modules / Genre</h4>


                            <canvas id="myChart2" class="morris-chart-height morris-charts"></canvas>

                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End Card -->
                </div>
                <!-- End Col -->
            </div>
            <!-- End Row -->
            <!-- End Row -->
            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">Moyenne Cabinet en %</h4>


                            <!-- End Row -->

                            <canvas id="myChart4" class="morris-chart-height morris-charts"></canvas>

                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End Card -->
                </div>
                <!-- End Col -->

                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">Formations Mensuels</h4>


                            <!-- End Row -->
                            <canvas id="myChart3" class="morris-chart-height morris-charts"></canvas>

                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End Card -->
                </div>
                <!-- End Col -->

            </div>
            <div class="row">
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <h4 class="card-title">Employés par Direction</h4>


                            <canvas id="myChartDir" class="morris-chart-height morris-charts"></canvas>

                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End Card -->
                </div>
                <!-- End Col -->
                <div class="col-xl-6">
                    <div class="card">
                        <div class="card-body">

                            <!-- <h4 class="card-title">Nombre d'employés formées par Direction</h4>-->

                            <h4 class="card-title">Nombre de session par direction</h4>
                            <canvas id="myChartForDir" class="morris-chart-height morris-charts"></canvas>

                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End Card -->
                </div>


                <!-- End Card -->
            </div>
            <br>
            <div class="row">
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary mini-stat position-relative">
                        <div class="card-body">
                            <div class="mini-stat-desc">

                                <div class="text-white text-center">

                                    <h4 class="text-uppercase font-size-20 text-white-50">Heures Formations</h4>
                                    <?php $getfor = $form->getAllForm();
                                    if ($getfor) {

                                        foreach ($getfor as $i) { ?>
                                    <?php $nbreHeureFor += round($dureesejour = ((((strtotime($i['DateFin']) - strtotime($i['DateDebut'])) / 86400)) + 1) * 6);
                                        }
                                    } ?>
                                    <h1 class="mb-3 text-white text-center"><?php echo $nbreHeureFor; ?> </h1>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Col -->

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary mini-stat position-relative">
                        <div class="card-body">
                            <div class="mini-stat-desc">

                                <div class="text-white text-center">
                                    <h4 class="text-uppercase font-size-20 text-white-50">Jours Formations
                                    </h4>
                                    <?php $getfor = $form->getAllForm();
                                    if ($getfor) {

                                        foreach ($getfor as $i) { ?>
                                    <?php $nbreJourFor += round($dureesejour = ((strtotime($i['DateFin']) - strtotime($i['DateDebut'])) / 86400)) + 1;
                                        }
                                    } ?>

                                    <h1 class="mb-3 text-white text-center"><?php echo $nbreJourFor; ?> </h1>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Col -->
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary mini-stat position-relative">
                        <div class="card-body">
                            <div class="mini-stat-desc">

                                <div class="text-white text-center">
                                    <h4 class="text-uppercase font-size-20 text-white-50">Total Participants</h4>
                                    <?php $getfor = $form->getAllForm();
                                    if ($getfor) {

                                        foreach ($getfor as $i) { ?>
                                    <?php $nbrePart += $i['Participant'];
                                        }
                                    } ?>
                                    <h1 class="mb-3 text-white text-center"><?php echo $nbrePart; ?> </h1>

                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <!-- End Col -->

                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary mini-stat position-relative">
                        <div class="card-body">
                            <div class="mini-stat-desc">

                                <div class="text-white text-center">
                                    <h4 class="text-uppercase font-size-20 text-white-50">Coût total Partcipant
                                    </h4>
                                    <?php $getBen = $ben->getAllBenef();
                                    if ($getBen) {

                                        foreach ($getBen as $i) { ?>
                                    <?php $nbreBen += round($i['BudgetF'] / $i['Participant']);
                                        }
                                    } ?>
                                    <h1 class="mb-3 text-white text-center"><?php echo $nbreBen; ?> </h1>

                                </div>
                                <!--<div class="mini-stat-icon">
                                    <i class="mdi mdi-account-multiple-check display-2"></i>
                                </div>-->
                            </div>
                        </div>
                    </div>
                </div>


            </div>
            <br>

            <!-- End Row -->
            <div class="row">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title mb-4">Dernières Formations</h2>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Module</th>
                                            <th scope="col" colspan="2">Formateur</th>
                                            <th scope="col">Cabinet</th>
                                            <th scope="col">Telephone</th>
                                            <th scope="col">Date Début</th>
                                            <th scope="col">Date Fin</th>
                                            <th scope="col">Durée Jours</th>
                                            <th scope="col">Participants</th>
                                            <th scope="col">Lieu</th>
                                            <th scope="col">Status</th>

                                        </tr>
                                    </thead>
                                    <tbody>

                                        <?php $getfor = $form->getAllFormDash();
                                        if ($getfor) {

                                            foreach ($getfor as $i) { ?>
                                                <tr>
                                                    <td> <?php echo $i['LibelleMod']; ?></td>
                                                    <td>
                                                        <div>
                                                            <img src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/images/users/avatar-2.jpg" alt="" class="avatar-md rounded-circle me-2">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <?php echo $i['PrenomF'] . " " . $i['NomF']; ?>
                                                    </td>
                                                    <td><?php echo $i['Cabinet']; ?></td>
                                                    <td><?php echo $i['TelephoneF']; ?></td>
                                                    <td><?php echo $i['DateDebut']; ?></td>
                                                    <td><?php echo $i['DateFin']; ?></td>
                                                    <td><span class="badge bg-success"><?php echo round($dureesejour = ((strtotime($i['DateFin']) - strtotime($i['DateDebut'])) / 86400)) + 1; ?> J</span></td>
                                                    <td><?php echo $i['Participant']; ?></td>
                                                    <td><?php echo $i['Lieu']; ?></td>

                                                    <?php $now = date("Y-m-d H:i:s");
                                                    if ($now >= $i['DateFin']) { ?>
                                                        <td><span class="badge bg-success">Terminée</span></td>

                                                    <?php } elseif ($now <= $i['DateFin'] and $now >= $i['DateDebut']) { ?>

                                                        <td><span class="badge bg-warning">En cours</span></td>

                                                    <?php } else { ?>
                                                        <td><span class="badge bg-success">Programmé</span></td>
                                                    <?php } ?>


                                                </tr>

                                        <?php }
                                        } ?>
                                    </tbody>

                                    </tbody>
                                </table>



                            </div>
                        </div>
                        <!-- End Cardbody -->
                    </div>
                    <!-- End card -->
                </div>
                <!-- End Col -->

                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-body">
                            <h2 class="card-title mb-4">Dernières évaluations</h2>
                            <div class="table-responsive order-table">
                                <table class="table table-hover align-middle mb-0">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th scope="col" width="100px">Date</th>
                                                <th scope="col" colspan="2">Formateur</th>
                                                <th scope="col">Module</th>
                                                <th scope="col">Telephone</th>
                                                <!-- <th scope="col">Durée Jours</th> -->
                                                <th scope="col">Satisfaction</th>
                                                <th scope="col">Observation</th>
                                                <th scope="col">Appreciation</th>

                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php $getEv = $ev->getAllEvDash();
                                            if ($getEv) {

                                                foreach ($getEv as $i) { ?>
                                                    <tr>
                                                        <td> <?php echo $i['DateE']; ?></td>
                                                        <td>
                                                            <div>
                                                                <img src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/images/users/avatar-2.jpg" alt="" class="avatar-md rounded-circle me-2">
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php echo $i['PrenomF'] . " " . $i['NomF']; ?>
                                                        </td>
                                                        <td><?php echo $i['LibelleMod']; ?></td>
                                                        <td><?php echo $i['TelephoneF']; ?></td>
                                                        <!-- <td><php echo round($dureesejour = ((strtotime($i['DateFin']) - strtotime($i['DateDebut'])) / 86400)) + 1; ?> J</td> -->
                                                        <!--<td><span class="badge bg-success"><php echo $i['Note']; ?>%</span></td>-->
                                                        <?php if ($i['Note'] >= 90) { ?>
                                                            <td><span class="badge bg-success"><?php echo $i['Note']; ?>%</span></td>

                                                        <?php } elseif ($i['Note'] >= 80 and $i['Note'] <= 89) { ?>
                                                            <td><span class="badge bg-success"><?php echo $i['Note']; ?>%</span></td>
                                                        <?php } elseif ($i['Note'] >= 60 and $i['Note'] <= 79) { ?>
                                                            <td><span class="badge bg-warning"><?php echo $i['Note']; ?>%</span></td>
                                                        <?php } elseif ($i['Note'] >= 50 and $i['Note'] <= 59) { ?>
                                                            <td><span class="badge bg-warning"><?php echo $i['Note']; ?>%</span></td>
                                                        <?php } else { ?>
                                                            <td><span class="badge bg-danger"><?php echo $i['Note']; ?>%</span></td>
                                                        <?php } ?>
                                                        <td><?php echo $i['Observation']; ?></td>

                                                        <?php if ($i['Note'] >= 90) { ?>
                                                            <td><span class="badge bg-success">Excellent</span></td>

                                                        <?php } elseif ($i['Note'] >= 80 and $i['Note'] <= 89) { ?>
                                                            <td><span class="badge bg-success">très Bien</span></td>
                                                        <?php } elseif ($i['Note'] >= 60 and $i['Note'] <= 79) { ?>
                                                            <td><span class="badge bg-warning">Bien</span></td>
                                                        <?php } elseif ($i['Note'] >= 50 and $i['Note'] <= 59) { ?>
                                                            <td><span class="badge bg-warning">A Bien</span></td>
                                                        <?php } else { ?>
                                                            <td><span class="badge bg-danger">Attention</span></td>
                                                        <?php } ?>
                                                        <!-- <td>
                                                        <div>
                                                            <a href="#" class="btn btn-primary btn-sm">Edit</a>
                                                        </div>
                                                    </td> -->

                                                    </tr>

                                            <?php }
                                            } ?>
                                        </tbody>



                                        </tbody>
                                    </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
                </script> © <span class="d-none d-sm-inline-block">- Crafted by
                    Sengraal Team.</span>
            </div>

        </div>
    </div>
</footer>
</div>
<!-- end main content-->

</div>
<!-- END layout-wrapper -->

<!-- Right Sidebar -->
<div class="right-bar">
    <div data-simplebar class="h-100">
        <div class="rightbar-title px-3 py-4">
            <a href="javascript:void(0);" class="right-bar-toggle float-end">
                <i class="mdi mdi-close noti-icon"></i>
            </a>
            <h5 class="m-0">Settings</h5>
        </div>

        <!-- Settings -->
        <hr class="" />
        <h6 class="text-center mb-0">Choose Layouts</h6>

        <div class="p-4">
            <div class="mb-2">
                <img src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/images/layouts/layout-1.png" class="img-fluid img-thumbnail" alt="">
            </div>

            <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input theme-choice" id="light-mode-switch" checked />
                <label class="form-check-label" for="light-mode-switch">Light Mode</label>
            </div>

            <div class="mb-2">
                <img src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/images/layouts/layout-2.png" class="img-fluid img-thumbnail" alt="">
            </div>

            <div class="form-check form-switch mb-3">
                <input type="checkbox" class="form-check-input theme-choice" id="dark-mode-switch" data-bsStyle="assets/css/bootstrap-dark.min.css" data-appStyle="assets/css/app-dark.min.css" />
                <label class="form-check-label" for="dark-mode-switch">Dark Mode</label>
            </div>

            <div class="mb-2">
                <img src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/images/layouts/layout-3.png" class="img-fluid img-thumbnail" alt="">
            </div>
            <div class="form-check form-switch mb-5">
                <input type="checkbox" class="form-check-input theme-choice" id="rtl-mode-switch" data-appStyle="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app-rtl.min.css" />
                <label class="form-check-label" for="rtl-mode-switch">RTL Mode</label>
            </div>

        </div>

    </div>
    <!-- end slimscroll-menu-->
</div>
<!-- /Right-bar -->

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

<!-- Chart Init JS -->
<script type="text/javascript">
    google.charts.load('current', {
        'packages': ['corechart']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var datapie = google.visualization.arrayToDataTable([

            ['LibelleG', 'number'],
            <?php
            $GetEmp = $emp->getAllEmpByGender();
            if ($GetEmp) {
                foreach ($GetEmp as $rows) { {
                        echo "['" . $rows['LibelleG'] . "', " . $rows['number'] . "],";


                    }
                }
            }

            ?>
        ]);

        var options = {
            title: 'Employés par genre',
            fontSize: 18,
            // colors: ['#1e5326', '#e6693e', '#ec8f6e', '#f3b49f', '#590a18'],
            colors: ['#b63e71', '#e88b53'],
            // is3D: true,
            //  pieHole: 0.4,
            height: 300,

        };

        var chartpie = new google.visualization.PieChart(document.getElementById('piecharemp'));

        chartpie.draw(datapie, options);
    }
</script>
<script type="text/javascript">
    google.charts.load('current', {
        'packages': ['corechart']
    });
    google.charts.setOnLoadCallback(drawChart);

    function drawChart() {

        var datapieben = google.visualization.arrayToDataTable([

            ['LibelleG', 'number'],
            <?php
            $GetEmpBen = $ben->getAllbenbyGenre();
            if ($GetEmpBen) {
                foreach ($GetEmpBen as $rows) { {
                        echo "['" . $rows['LibelleG'] . "', " . $rows['number'] . "],";
                    }
                }
            }

            ?>
        ]);

        var options = {
            title: 'Employés bénéficiaires / genre',
            fontSize: 18,
            // is3D: true,
            //  pieHole: 0.4,
            colors: ['#b63e71', '#e88b53'],
            height: 300,

        };

        var chartpieben = new google.visualization.PieChart(document.getElementById('piecharben'));

        chartpieben.draw(datapieben, options);
    }
</script>

<!-- Chart Init JS -->
<!-- <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/chartjs.init.js"></script>  -->
<script>
    !(function(d) {
        "use strict";

        function r() {}
        (r.prototype.respChart = function(r, o, e, a) {
            var t = r.get(0).getContext("2d"),
                n = d(r).parent();

            function i() {
                r.attr("width", d(n).width());
                switch (o) {
                    case "Line":
                        new Chart(t, {
                            type: "line",
                            data: e,
                            options: a
                        });
                        break;
                    case "Doughnut":
                        new Chart(t, {
                            type: "doughnut",
                            data: e,
                            options: a
                        });
                        break;
                    case "Pie":
                        new Chart(t, {
                            type: "pie",
                            data: e,
                            options: a
                        });
                        break;
                    case "Bar":
                        new Chart(t, {
                            type: "bar",
                            data: e,
                            options: a
                        });
                        break;
                    case "Radar":
                        new Chart(t, {
                            type: "radar",
                            data: e,
                            options: a
                        });
                        break;
                    case "PolarArea":
                        new Chart(t, {
                            data: e,
                            type: "polarArea",
                            options: a
                        });
                }
            }
            d(window).resize(i), i();
        }),
        (r.prototype.init = function() {
            <?php
            $getBenM = $ben->getAllbenbyModuleGenreM();
            if ($getBenM) {
                foreach ($getBenM as $data) { {
                        $genreBenM[] = $data['Masculin'];
                        $libelleModuBenM[] = $data['LibelleMod'];
                        $totalbenM[] = $data['TotalM'];
                    }
                }
            }
            ?>
            <?php
            $getBenF = $ben->getAllbenbyModuleGenreF();
            if ($getBenF) {
                foreach ($getBenF as $data) { {
                        $genreBenF[] = $data['Feminin'];
                        $libelleModuBenF[] = $data['LibelleMod'];
                        $totalbenF[] = $data['TotalF'];
                    }
                }
            }
            ?>
            <?php
            $getBenF = $ben->getAllbenbyModuleGenre();
            if ($getBenF) {
                foreach ($getBenF as $data) { {

                        $libelleModuBen[] = $data['LibelleMod'];
                        $totalbenF[] = $data['TotalF'];
                    }
                }
            }
            ?>

            const labelsbensM = <?php echo json_encode($libelleModuBenM) ?>;
            const labelsgenreM = <?php echo json_encode($genreBenM) ?>;
            const labelstotalbensM = <?php echo json_encode($totalbenM) ?>;

            const labelsbensF = <?php echo json_encode($libelleModuBenF) ?>;
            const labelsgenreF = <?php echo json_encode($genreBenF) ?>;
            const labelstotalbensF = <?php echo json_encode($totalbenF) ?>;
            const libelleModuBen = <?php echo json_encode($libelleModuBen) ?>;
            this.respChart(
                d("#lineChart1"),
                "Line", {
                    labels: libelleModuBen,

                    datasets: [{
                            label: "Homme",
                            fill: !0,
                            lineTension: 0.5,
                            backgroundColor: "rgba(241, 108, 105, 0.2)",
                            borderColor: "#35a989",
                            borderCapStyle: "butt",
                            borderDash: [],
                            borderDashOffset: 0,
                            borderJoinStyle: "miter",
                            pointBorderColor: "#35a989",
                            pointBackgroundColor: "#fff",
                            pointBorderWidth: 1,
                            pointHoverRadius: 5,
                            pointHoverBackgroundColor: "#7a6fbe",
                            pointHoverBorderColor: "#fff",
                            pointHoverBorderWidth: 2,
                            pointRadius: 1,
                            pointHitRadius: 10,
                            data: labelstotalbensM,

                            //[65, 9, 90, 81, 56, 5, 40],

                        },
                        {
                            label: "Femme",
                            fill: !0,
                            lineTension: 0.5,
                            backgroundColor: "rgba(235, 239, 242, 0.2)",
                            borderColor: "#ebeff2",
                            borderCapStyle: "butt",
                            borderDash: [],
                            borderDashOffset: 0,
                            borderJoinStyle: "miter",
                            pointBorderColor: "#ebeff2",
                            pointBackgroundColor: "#fff",
                            pointBorderWidth: 1,
                            pointHoverRadius: 5,
                            pointHoverBackgroundColor: "#ebeff2",
                            pointHoverBorderColor: "#eef0f2",
                            pointHoverBorderWidth: 2,
                            pointRadius: 1,
                            pointHitRadius: 10,
                            data: labelstotalbensF,
                            //[65, 59, 90, 81, 56, 55, 40],
                            //totalbensF,
                        },
                    ],
                }, {
                    scales: {
                        yAxes: [{
                            ticks: {
                                max: 50,
                                min: 0,
                                stepSize: 5
                            }
                        }]
                    }
                }
            );



            <?php
            $getmodul = $form->getAllformbyModule();
            if ($getmodul) {
                foreach ($getmodul as $data) { {

                        $LibelleMod[] = $data['LibelleMod'];
                        $total1[] = $data['Total'];
                    }
                }
            }
            ?>
            const labelsbars = <?php echo json_encode($LibelleMod) ?>;
            this.respChart(d("#bar1"), "Bar", {

                labels: labelsbars,

                datasets: [{
                    label: "Nombres Formations",
                    backgroundColor: "#f5b225",
                    borderColor: "#f5b225",
                    borderWidth: 1,
                    hoverBackgroundColor: "#f5b225",
                    hoverBorderColor: "#f5b225",
                    data: <?php echo json_encode($total1); ?>,

                }, ],
            });




        }),
        (d.ChartJs = new r()),
        (d.ChartJs.Constructor = r);
    })(window.jQuery),
    (function() {
        "use strict";
        window.jQuery.ChartJs.init();
    })();
</script>

<!--Google Chart-->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    labelsbarsline = <?php echo json_encode($LibelleMod) ?>;
    const labelstotals = <?php echo json_encode($total1) ?>;
    const data = {
        labels: labelsbarsline,
        datasets: [{
            label: 'Formation',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: labelstotals,
        }]
    };

    const config = {
        type: 'bar',
        data: data,
        options: {}
    };
</script>
<script>
    const myChart = new Chart(
        document.getElementById('myChart'),
        config
    );
</script>

<script>
    const labelstotalbensMGC = <?php echo json_encode($totalbenM) ?>;
    const labelstotalbensFGC = <?php echo json_encode($totalbenF) ?>;
    const libelleModuBenGC = <?php echo json_encode($libelleModuBen) ?>;
    data1 = {
        labels: libelleModuBenGC,
        datasets: [{
            type: 'bar',
            label: 'Homme',
            data: labelstotalbensMGC,
            borderColor: 'rgb(255, 99, 132)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)'
        }, {
            type: 'bar',
            label: 'Femme',
            data: labelstotalbensFGC,
            fill: false,
            borderColor: 'rgba(135,206,235)',
            backgroundColor: 'rgba(135,206,235)'
        }]
    };
    const config1 = {
        type: 'scatter',
        data: data1,
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    };
</script>
<script>
    const myChart2 = new Chart(
        document.getElementById('myChart2'),
        config1
    );
</script>
<?php
$getForm = $form->getAllformbyMonth();
if ($getForm) {
    foreach ($getForm as $data) { {

            $month[] = $data['month'];
            $monthname[] = $hel->getNameDateToFr($data['monthname']);
            $participantsdata[] = $data['participants'];
        }
    }
}
?>
<script>
    const month = <?php echo json_encode($month) ?>;
    const monthname = <?php echo json_encode($monthname) ?>;
    const participantsdata = <?php echo json_encode($participantsdata) ?>;

    const data3 = {

        labels: monthname,

        datasets: [{
                label: 'Formation',
                data: month,
                borderColor: 'rgba(135,206,235)',
                backgroundColor: 'rgba(135,206,235)',
                stack: 'combined',
                type: 'bar'
            },
            {
                label: 'Participants',
                data: participantsdata,
                borderColor: 'rgba(255, 99, 132, 0.2)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                stack: 'combined'
            }
        ]
    };
    const config3 = {
        type: 'line',
        data: data3,
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Total Formations mensuels suivant le nombre total de paricipants'
                }
            },
            scales: {
                y: {
                    stacked: true
                }
            }
        },
    };
</script>
<script>
    const myChart3 = new Chart(
        document.getElementById('myChart3'),
        config3
    );
</script>
<?php
$getEv = $ev->getAvgEvaluation();
if ($getEv) {
    foreach ($getEv as $data) { {
            $cabinet[] = $data['Cabinet'];
            // $libelle[] = $data['LibelleG'] . "," . $data['Total'];
            $notemoy[] = $data['notemoy'];
            $nbreF[] = $data['nbreF'];
        }
    }
}
?>
<script>
    const cabinet = <?php echo json_encode($cabinet) ?>;
    const notemoy = <?php echo json_encode($notemoy) ?>;
    const nbreF = <?php echo json_encode($nbreF) ?>;
    const data4 = {

        labels: cabinet,

        datasets: [{
                label: 'Note',
                data: notemoy,
                borderColor: 'rgba(135,206,235)',
                backgroundColor: '#e88b53',
                stack: 'combined',
                type: 'bar'
            },
            {
                label: 'Formation',
                data: nbreF,
                borderColor: 'rgba(255, 99, 132, 0.2)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                stack: 'combined'
            }
        ]
    };
    const config4 = {
        type: 'line',
        data: data4,
        options: {
            plugins: {
                title: {
                    display: true,
                    text: 'Moyenne formateurs  suivant le nombre formations'
                }
            },
            scales: {
                y: {
                    stacked: true
                }
            },
            min: 0,
            max: 100,

        },
    };
</script>
<script>
    const myChart4 = new Chart(
        document.getElementById('myChart4'),
        config4
    );
</script>
<?php
$getEmpDir = $emp->getAllEmpByDir();
if ($getEmpDir) {
    foreach ($getEmpDir as $data) { {
            $LibelleDirEmp[] = $data['LibelleDir'];
            $totalDir[] = $data['number'];
            //$nbreF[] = $data['nbreF'];
        }
    }
}
?>
<script>
    labelsbarsDir = <?php echo json_encode($LibelleDirEmp) ?>;
    const labelstotalsDir = <?php echo json_encode($totalDir) ?>;
    console.log(labelsbarsDir)
    console.log(labelstotalsDir)
    const data5 = {
        labels: labelsbarsDir,
        datasets: [{
            label: 'Employés',
            backgroundColor: 'rgb(255, 99, 132)',
            borderColor: 'rgb(255, 99, 132)',
            data: labelstotalsDir,
        }]
    };

    const configDir = {
        type: 'bar',
        data: data5,
        options: {}
    };
</script>
<script>
    const myChartDir = new Chart(
        document.getElementById('myChartDir'),
        configDir
    );
</script>
<?php
$getEmpForDir = $emp->getAllEmpFormByDir();
if ($getEmpForDir) {
    foreach ($getEmpForDir as $data) { {
            $LibelleDirForEmp[] = $data['direction'];
            $totalforDir[] = $data['numberformation'];
            //$nbreF[] = $data['nbreF'];
        }
    }
}
?>
<script>
    labelsbarsForDir = <?php echo json_encode($LibelleDirForEmp) ?>;
    const labelstotalsForDir = <?php echo json_encode($totalforDir) ?>;
    console.log(labelsbarsForDir)
    console.log(labelstotalsForDir)
    const data6 = {
        labels: labelsbarsForDir,
        datasets: [{
            label: 'Employés',
            backgroundColor: "#29bbe3",
            borderColor: 'rgb(255, 99, 132)',
            data: labelstotalsForDir,
        }]
    };

    const configFormDir = {
        type: 'bar',
        data: data6,
        options: {}
    };
</script>
<script>
    const myChartForDir = new Chart(
        document.getElementById('myChartForDir'),
        configFormDir
    );
</script>


<!--Morris Chart-->
<!--C3 Chart-->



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