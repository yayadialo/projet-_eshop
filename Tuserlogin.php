
<?php include_once('../Classes/UserLogin.php');
define('SITE_ROOT', realpath(dirname(__FILE__)));
session_start();
$ul = new Userlogin();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
 /*if (empty($_SESSION['captcha_code']) || strcasecmp($_SESSION['captcha_code'], $_POST['captcha_code']) != 0) {
        $msg = "<span style='color:red'>Le texte de validation captcha ne correspond pas ! Veuillez recommencer svp !</span>";	
        $cpt = 1;
    }
    else { */
            $login = $_POST['login'];
    $Pass = $_POST['Pass'];
    $loginChk = $ul->userLogin($login, $Pass);
//}
}
?>
<!doctype html>
<html lang="en">

<head>

    <meta charset="utf-8" />
    <title>Admin Login </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-shop App" />
    <meta name="keywords" content="HTML, CSS,Php, JavaScript" />
    <meta name="author" content="Sengraal Consulting" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="../admin/inc/logoApp-dark.png">
    <!-- Bootstrap Css -->

    <link href="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons Css -->
    <link href="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App Css-->
    <link href="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app.css" id="app-style" rel="stylesheet" type="text/css" />

</head>

<body data-topbar="colored">

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

    <!-- Background -->
    <div class="account-pages">
    <!-- Begin page -->
    <div class="wrapper-page">

        <div class="card">
            <div class="card-body">

                <div class="auth-logo">
                    <h3 class="text-center">
                        <a href="index.php" class="logo d-block my-4">
                            <img src="./inc/logoApp-dark.png" class="logo-dark mx-auto" height="60" alt="logo-dark">
                            <img src="./inc/logoApp-dark.png" class="logo-light mx-auto" height="60" alt="logo-light">
                        </a>
                    </h3>
                </div>

                <div class="p-3">
                    <h4 class="text-muted font-size-18 text-center">Welcome Back !</h4>
                    <p class="text-muted text-center">ESHOP.</p>
                    <span style="color:red; font-size:18px" ;>
                        <?php if (isset($loginChk)) {
                            echo $loginChk;
                        }
                          if (isset($msg)) {
                            echo $msg;
                        }
                        ?>
                        </span>
                        <form class="form-horizontal" method="post" action="Tuserlogin.php">

                            <div class="mb-3">
                                <label class="form-label" for="username">Login</label>
                                <input type="text" class="form-control" name="login" placeholder="Enter username" required="">
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="userpassword">Password</label>
                                <input type="password" class="form-control" name="Pass" placeholder="Enter password" required="">
                            </div>
                           
 <div class="mb-3">
                           
                            <!-- <img src="../documents/captcha.php?rand=<?php echo rand(); ?>" id='captchaimg'>
                        </div>
                        <div class="mb-3">
                            <label for="example-text-input" class="form-label">Entrez le texte du Captcha</label>
                        
                            <input class="form-control" id="captcha_code" name="captcha_code" type="text">
                             Impossible de lire l'image ? Cliquez sur <a style="color:#00A3E7;text-decoration:underline;" href='javascript: refreshCaptcha();'>ICI</a> pour rafraîchir.
                        </div> -->
                            <div class="mb-3 row">
                                <div class="col-6">
                                    <!-- <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="customControlInline">
                                        <label class="form-check-label" for="customControlInline">Remember
                                            me</label>
                                    </div> -->
                                </div>
                                
                                <div class="col-6 text-end">
                                    <button class="btn  w-md waves-effect waves-light" type="submit" value="Log in">Log In</button>
                                </div>
                            </div>

                            <div class="mb-3 row">
                                <div class="col-12">
                                    <a href="LoginRec.php" class="text-muted"><i class="mdi mdi-lock"></i> Forgot your
                                        password?</a>
                                    <!-- <a href="LoginRec.php">Mot de passe oublié</a> -->
                                </div>
                            </div>
                        </form>
                </div>

            </div>
        </div>

        <div class="text-center">
           
            <p class="text-muted">
                ©
                <script>
                    document.write(new Date().getFullYear())
                </script> - Yaya consulting

            </p>
        </div>

    </div>


   
    </div>
    <!-- /Right-bar -->
</div>
    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <!-- JAVASCRIPT -->
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery/jquery.min.js"></script>
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/node-waves/waves.min.js"></script>
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery-sparkline/jquery.sparkline.min.js"></script>

    <!-- App js -->
    <script src="./assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/app.js"></script>
   <script type='text/javascript'>
        function refreshCaptcha() {
            var img = document.images['captchaimg'];
            img.src = img.src.substring(0, img.src.lastIndexOf("?")) + "?rand=" + Math.random() * 1000;
        }
    </script>
   

</body>

</html>