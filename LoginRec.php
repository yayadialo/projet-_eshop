<?php include_once('../Classes/RecuperationMail.php'); ?>
<?php include_once('../Classes/UserLogin.php'); ?>

<?php
$ul = new UserLogin();
$ur = new RecuperationMail();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

	$email = $_POST['useremail'];
	$recupChk = $ur->userRecup($email);
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

	<meta charset="utf-8" />
	<title>MLS/SENELEC</title>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="U Formation App" />
    <meta name="keywords" content="HTML, CSS,Php, JavaScript" />
    <meta name="author" content="Sengraal Consulting" />
	<!-- App favicon -->
	<link rel="shortcut icon" href="../admin/inc/logoApp-dark.png">


	<!-- Plugin Css -->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />

	<!-- Bootstrap Css -->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
	<!-- Icons Css -->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
	<!-- App Css-->
	<link href="assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app.css" id="app-style" rel="stylesheet" type="text/css" />

</head>
<!-- Background -->
<div class="account-pages"></div>

<!-- Begin page -->
<div class="wrapper-page">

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

			<?php if (isset($recupChk)) {
				echo $recupChk;
			}
			?>


			<form class="form-horizontal" action="LoginRec.php" method="POST">

				<div class="mb-3">
					<label class="form-label" for="useremail">Email</label>
					<input type="email" class="form-control" id="useremail" name="useremail" placeholder="Enter email">
				</div>

				<div class="mb-3 row">
					<div class="col-12 text-end">
						<button class="btn btn-primary w-md waves-effect waves-light" type="submit" value="Recuperation" name="submit">Reset</button>
					</div>
				</div>

			</form>
		</div>

	</div>
</div>

<div class="text-center">
	<p class="text-muted">Remember It ? <a href="Tuserlogin.php" class="text-white"> Sign In Here </a> </p>
	<p class="text-muted">©
		<script>
			document.write(new Date().getFullYear())
		</script> SengraalConsulting Team.
	</p>
</div>

</div>



<!-- App js -->
<script src="assets/js/app.js"></script>

</body>

</html>