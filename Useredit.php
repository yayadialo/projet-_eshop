 <?php include 'inc/header.php';
    include 'inc/sidebar.php';;
    include_once('../Classes/User.php');
    include_once('../Classes/Profil.php');
    if (!isset($_GET['usid']) || $_GET['usid'] == NULL) {
        echo "<script> windows.location = 'Profillist.php';</script>";
    } else {

        $id = preg_replace('/[^-a-zA-Z0-9_]/', '', $_GET['usid']);
    }
    $us = new User();
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
        $nom = $_POST['nom'];
        $login = $_POST['login'];
        //  $password = $_POST['pass'];
        $profil = $_POST['proid'];
        $updateUs = $us->userUpdate($nom, $login, $profil, $id);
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
                             <h4 class="mb-0 font-size-18">User</h4>
                             <ol class="breadcrumb">
                                 <!-- <li class="breadcrumb-item"><a href="javascript: void(0);">
                                         SENELEC
                                     </a></li> -->
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                 <li class="breadcrumb-item">Modification</li>
                             </ol>
                         </div>

                     </div>
                 </div>
             </div>
             <!-- end page title -->

             <div class="page-content-wrapper">
                 <?php
                    if (isset($updateUs)) {
                        echo $updateUs;
                    }
                    $getUs = $us->getuserById($id);
                    if ($getUs) {
                        foreach ($getUs as $a) { ?>

                         <div class="row">
                             <div class="col-12">
                                 <div class="card">
                                     <div class="card-body">
                                         <!-- Demo purpose only -->
                                         <div style="min-height: 300px;">
                                             <form class="form-horizontal" method="post" action="">
                                                 <div class="mb-3 row">
                                                     <label for="example-text-input" class="col-md-2 col-form-label">Nom*</label>
                                                     <div class="col-md-10">
                                                         <input class="form-control" type="text" name="nom" value="<?php echo $a['username']; ?>" id="example-text-input" required="">
                                                     </div>

                                                 </div>


                                                 <div class="mb-3 row">
                                                     <label for="example-text-input" class="col-md-2 col-form-label">E-Mail*</label>
                                                     <div class="col-md-10">

                                                         <input type="email" class="form-control" required parsley-type="email" value="<?php echo $a['email']; ?>" name="login" />
                                                     </div>
                                                 </div>

                                                 <!-- <div class="mb-3 row">

                                                     <label for="example-text-input" class="col-md-2 col-form-label">Mot de passe</label>
                                                     <div class=" col-md-10">
                                                         <input type="password" id="pass2" class="form-control" required readonly="true" value="<php echo $a['Password']; ?>" name="pass" />
                                                     </div> -->
                                                 <!-- <div class="mt-2">
                                            <input type="password" class="form-control" required data-parsley-equalto="#pass2" placeholder="Re-Type Password" />
                                        </div> -->
                                                 <!-- </div> -->
                                                 <div class="mb-3 row">

                                                     <label class="col-md-2 col-form-label">Profil</label>
                                                     <div class="col-md-10">
                                                         <select class="form-control select2" name="proid">
                                                             <option value="">Choisir un profil</option>
                                                             <?php $pro = new Profil();
                                                                $getProfil = $pro->getAllprofil();
                                                                if (isset($getProfil)) {

                                                                    foreach ($getProfil as $getPro) { ?>

                                                                     <option <?php if ($getPro['id'] == $a['role']) { ?> selected="selected" <?php } ?> value="<?php echo $getPro['id']; ?>">
                                                                         <?php echo $getPro['libelle']; ?> </option>

                                                             <?php

                                                                    }
                                                                } ?>


                                                         </select>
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
                 <?php }
                    } ?>
             </div>
             <!-- end page content-->

         </div> <!-- container-fluid -->

     </div> <!-- content -->

 </div>

 <?php include 'inc/footer.php'; ?>
 <!-- init js -->
 <!-- form advanced init -->
 <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/form-advanced.init.js"></script>
 <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/form-editor.init.js"></script>
 <!-- <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/select2/js/select2.min.js"></script> -->
 <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.js"></script>