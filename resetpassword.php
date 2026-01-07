<?php 
include_once('../Lib/database.php');
include_once('../Classes/ResetPass.php'); 
//include_once('../Lib/session.php');

?>
<?php
session_start();
$res = new ResetPass();


    if (!isset($_GET['email']) && !isset($_GET['code'])) {
        $msg = "<span style='color:red'>Vous n'avez ni code , ni email! Veuiller recliquer sur le lien du mail</span>"; // 
       
    }

else{
      $code =  $_GET['code'];
      $email =$_GET['email'];
	
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit'])) {
 
	$pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
  $reset = $res->userMail($email,$code,$pass1,$pass2);
 // $reset = $res->UpdatePass($emailr, $pass1, $pass2);

}

}

// session_destroy();
?>


<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8" />
 <title>Reset Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="U Formation App" />
    <meta name="keywords" content="HTML, CSS,Php, JavaScript" />
    <meta name="author" content="Sengraal Consulting" />
	<!-- App favicon -->
	<link rel="shortcut icon" href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/images/favicon.ico">

	<!-- Plugin Css -->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

	<!-- Bootstrap Css -->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
	<!-- Icons Css -->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
	<!-- App Css-->
<!--	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
-->
 <!-- App Css-->
    <link href="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app.css" id="app-style" rel="stylesheet" type="text/css" />

</head>
<!-- Background -->
<div class="account-pages"></div>

<!-- Begin page -->
<div class="wrapper-page">
    <?php if (isset($reset)) {
				echo '<h5>'.$reset.'</h5>';
			}else
                            echo $msg;
                  
			?>      
			
<!--<php if(isset($expire) && isset($_GET['code'])){ ?>-->
 
	<div class="card">
		<div class="card-body">
	
			<div class="auth-logo">
				<h3 class="text-center">
					<a href="index.php" class="logo d-block my-4">
						<img src="inc/logo-dark.png" class="logo-dark mx-auto" height="30" alt="logo-dark">
						<img src="inc/logo-light.png" class="logo-light mx-auto" height="30" alt="logo-light">
					</a>
				</h3>
			</div>

			<div class="p-3">
			</div>
			<h4 class="text-muted font-size-18 mb-3 text-center">Reset Password</h4>

			<form class="form-horizontal" action="" method="POST">

				<div class="mb-3">
					<label class="form-label" for="useremail">Mot de passe</label>
					<input type="password" class="form-control" id="pass1" name="pass1" placeholder="Entre mot de passe" required>
				</div>
				<div class="mb-3">
					<label class="form-label" for="useremail">Confirmé Mot de passe</label>
					<input type="password" class="form-control" id="pass2" name="pass2" placeholder="Répeter le mot de passe" required>
				</div>

				<div class="mb-3 row">
					<div class="col-12 text-end">
						<button class="btn btn-primary w-md waves-effect waves-light" type="submit" value="Enregistré" name="submit">Enregistré</button>
					</div>
				</div>

			</form>
		</div>

	</div>
	
<!--	 <php } ?> -->
</div>
<!--
<div class="text-center">
	<p class="text-muted">Remember It ? <a href="Tuserlogin.php" class="text-white"> Sign In Here </a> </p>
	<p class="text-muted">©
		<script>
			document.write(new Date().getFullYear())
		</script> SengraalConsulting Team.
	</p>
</div>-->

</div>



<!-- App js -->
<script src="assets/js/app.js"></script>

</body>

</html>