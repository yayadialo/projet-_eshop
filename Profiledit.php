<?php include 'inc/header.php';
include 'inc/sidebar.php';
include_once('../Classes/Profil.php');
 if(!isset($_GET['proid']) || $_GET['proid']== NULL ){
    echo "<script> windows.location = 'Profillist.php';</script>";
   }else{
     
    $id = preg_replace('/[^-a-zA-Z0-9_]/', '', $_GET['proid']);
      }
$pro= new Profil();
if($_SERVER['REQUEST_METHOD']=='POST'  && isset($_POST['submit'])){
    $designation= $_POST['designation'];
    $description= $_POST['area'];
    $updatpro = $pro->proUpdate($designation,$description,$id);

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
                                   <h4 class="mb-0 font-size-18">Profil</h4>
                                    <ol class="breadcrumb">
                                        
                                        <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                        <li class="breadcrumb-item"> Modification</li>
                                    </ol>
                                </div>


                            </div>
                        </div>
                    </div>
                    <!-- end page title -->
                    
                    <div class="page-content-wrapper">
                    <?php
                    if(isset( $updatpro)){
                        echo $updatpro;
                        echo "<script> windows.location = 'Profillist.php';</script>";
                      }   $getpro= $pro->getproById($id);
                         if($getpro){
                    foreach ($getpro as $a )  { ?>
                    
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <!-- Demo purpose only -->
                                        <div style="min-height: 300px;">
                                          
                                          
                                                <form class="form-horizontal" method="post" action="">
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Nom</label>
                                                        <div class="col-md-10">
                                                            <input class="form-control" type="text" name="designation" value="<?php echo $a['libelle'] ;?>" 
                                                   id="example-text-input">
                                                        </div>
                                                       
                                                    </div>
                                                    <div class="mb-3 row">
                                                        <label for="example-text-input" class="col-md-2 col-form-label">Description</label>
                                                        
                                                        <div class="col-md-10">
                                                        <textarea id="elm1" name="area"><?php echo $a['description'] ;?> </textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-6 text-end">
                                                        <button class="btn btn-primary w-md waves-effect waves-light" type="submit" name="submit" value="Enregistre">Enregistre</button>
                                                    </div>
                                                  
                                                </form>
                                                <?php } }?>
                                                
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
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/pages/form-editor.init.js"></script>
  


    