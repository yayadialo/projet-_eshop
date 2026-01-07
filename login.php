<?php 
include_once('../Classes/UserLogin.php');
define('SITE_ROOT', realpath(dirname(__FILE__)));
session_start();

$ul = new Userlogin();
$loginError = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'] ?? '';
    $pass = $_POST['Pass'] ?? '';
    
    if (empty($login) || empty($pass)) {
        $loginError = "<span style='color:red; font-size:16px'><i class='mdi mdi-alert'></i> Veuillez remplir tous les champs</span>";
    } else {
        $loginChk = $ul->userLogin($login, $pass);
        if ($loginChk === true) {
    
            exit();
        } else {
            $loginError = "<span style='color:red; font-size:16px'><i class='mdi mdi-alert-circle'></i> " . htmlspecialchars($loginChk) . "</span>";
        }
    }
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <title>Connexion - ESHOP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Connexion à votre compte ESHOP" />
    <meta name="keywords" content="HTML, CSS, PHP, JavaScript">
    <meta name="author" content="ESHOP Team" />
    <!-- App favicon -->
    <link rel="shortcut icon" href="../admin/inc/logoApp-dark.png">

    <!-- Bootstrap CSS -->
    <link href="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <!-- Icons CSS -->
    <link href="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <!-- App CSS -->
    <link href="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 450px;
            margin: 0 auto;
        }

        .login-card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px 15px 0 0;
            padding: 30px 20px;
            text-align: center;
        }

        .login-header h2 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.9);
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .login-body {
            padding: 40px;
        }

        .logo-center {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-center img {
            height: 50px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: #333;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s ease;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .error-message {
            background-color: #fee;
            border: 1px solid #fcc;
            color: #c33;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .login-footer {
            padding: 20px 40px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            display: block;
            margin: 10px 0;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: #764ba2;
        }

        .signup-link {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 20px;
        }

        .signup-link p {
            color: #666;
            margin: 0 0 10px 0;
        }

        .btn-signup {
            display: inline-block;
            background: #f8f9fa;
            border: 2px solid #667eea;
            color: #667eea;
            padding: 10px 30px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-signup:hover {
            background: #667eea;
            color: white;
        }

        .text-center {
            text-align: center;
        }

        .text-muted-footer {
            color: #999;
            font-size: 13px;
            margin-top: 30px;
        }
    </style>

</head>

<body data-topbar="colored">

    <div class="login-wrapper">
        <div class="login-card card">
            <!-- Header -->
            <div class="login-header">
                <h2>ESHOP</h2>
                <p>Plateforme de Vente en Ligne</p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <div class="logo-center">
                    <img src="../admin/inc/logoApp-dark.png" alt="Logo ESHOP">
                </div>

                <h5 class="text-center text-muted mb-4">Bienvenue sur votre espace client</h5>

                <!-- Message d'erreur -->
                <?php if (!empty($loginError)) { ?>
                    <div class="error-message">
                        <?php echo $loginError; ?>
                    </div>
                <?php } ?>

                <!-- Formulaire de connexion -->
                <form class="form-horizontal" method="post" action="login.php">

                    <div class="form-group">
                        <label class="form-label" for="login">
                            <i class="mdi mdi-email"></i> Email ou Nom d'utilisateur
                        </label>
                        <input type="text" class="form-control" id="login" name="login" placeholder="Entrez votre email ou nom d'utilisateur" required="">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="userpassword">
                            <i class="mdi mdi-lock"></i> Mot de passe
                        </label>
                        <input type="password" class="form-control" id="userpassword" name="Pass" placeholder="Entrez votre mot de passe" required="">
                    </div>

                    <button class="btn btn-login" type="submit">
                        <i class="mdi mdi-login"></i> Se Connecter
                    </button>

                </form>

                <!-- Lien mot de passe oublié -->
                <div class="login-footer">
                    <a href="forgot-password.php">
                        <i class="mdi mdi-lock-reset"></i> Mot de passe oublié ?
                    </a>
                </div>

            </div>

            <!-- Signup Section -->
            <div style="padding: 30px 40px;">
                <div class="signup-link">
                    <p>Pas encore de compte ?</p>
                    <a href="register.php" class="btn-signup">
                        <i class="mdi mdi-account-plus"></i> S'inscrire maintenant
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-muted-footer">
            <p class="text-muted">
                © <script>document.write(new Date().getFullYear())</script> ESHOP - Tous droits réservés
            </p>
        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery/jquery.min.js"></script>
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/metismenu/metisMenu.min.js"></script>
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/simplebar/simplebar.min.js"></script>
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/node-waves/waves.min.js"></script>

    <!-- App js -->
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/js/app.js"></script>

</body>

</html>
