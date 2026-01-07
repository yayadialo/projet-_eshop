<?php 
include_once('../Classes/User.php');
define('SITE_ROOT', realpath(dirname(__FILE__)));
session_start();

$user = new User();
$registerMessage = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

        // Validation des champs
    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $registerMessage = "Veuillez remplir tous les champs";
        $messageType = 'error';
    } elseif (strlen($password) < 6) {
        $registerMessage = "Le mot de passe doit contenir au minimum 6 caractères";
        $messageType = 'error';
    } elseif ($password !== $password_confirm) {
        $registerMessage = "Les mots de passe ne correspondent pas";
        $messageType = 'error';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $registerMessage = "Veuillez entrer une adresse email valide";
        $messageType = 'error';
    } else {
        // Tentative d'insertion
        $result = $user->UserInsert($username, $email, $password, '2'); // '2' = abonné
        
        if (strpos($result, 'succes') !== false) {
            $registerMessage = "Inscription réussie ! Redirection vers la connexion...";
            $messageType = 'success';
            // Redirection après 2 secondes
            header("refresh:2;url=login.php");
        } else {
            $registerMessage = "Erreur lors de l'inscription. Cet utilisateur existe peut-être déjà.";
            $messageType = 'error';
        }
    }
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <title>Inscription - ESHOP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Créez votre compte ESHOP" />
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
            padding: 20px 0;
        }

        .register-wrapper {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }

        .register-card {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            border: none;
        }

        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 15px 15px 0 0;
            padding: 30px 20px;
            text-align: center;
        }

        .register-header h2 {
            color: white;
            margin: 0;
            font-weight: 600;
            font-size: 28px;
        }

        .register-header p {
            color: rgba(255, 255, 255, 0.9);
            margin: 5px 0 0 0;
            font-size: 14px;
        }

        .register-body {
            padding: 40px;
        }

        .logo-center {
            text-align: center;
            margin-bottom: 25px;
        }

        .logo-center img {
            height: 50px;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 18px;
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

        .row-2-cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .btn-register {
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
            margin-top: 20px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
            text-decoration: none;
        }

        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message.error {
            background-color: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }

        .message.success {
            background-color: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }

        .password-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .login-link {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #eee;
            margin-top: 20px;
        }

        .login-link p {
            color: #666;
            margin: 0 0 10px 0;
        }

        .btn-login-link {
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

        .btn-login-link:hover {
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

        .terms {
            font-size: 12px;
            color: #999;
            text-align: center;
            margin-top: 15px;
        }

        .terms a {
            color: #667eea;
            text-decoration: none;
        }

        .terms a:hover {
            text-decoration: underline;
        }
    </style>

</head>

<body data-topbar="colored">

    <div class="register-wrapper">
        <div class="register-card card">
            <!-- Header -->
            <div class="register-header">
                <h2>ESHOP</h2>
                <p>Rejoignez notre plateforme</p>
            </div>

            <!-- Body -->
            <div class="register-body">
                <div class="logo-center">
                    <img src="../admin/inc/logoApp-dark.png" alt="Logo ESHOP">
                </div>

                <h5 class="text-center text-muted mb-4">Créez votre compte</h5>

                <!-- Message de succès/erreur -->
                <?php if (!empty($registerMessage)) { ?>
                    <div class="message <?php echo $messageType; ?>">
                        <i class="mdi <?php echo ($messageType == 'success') ? 'mdi-check-circle' : 'mdi-alert-circle'; ?>"></i>
                        <span><?php echo htmlspecialchars($registerMessage); ?></span>
                    </div>
                <?php } ?>

                <!-- Formulaire d'inscription -->
                <form class="form-horizontal" method="post" action="register.php">

                    <div class="form-group">
                        <label class="form-label" for="username">
                            <i class="mdi mdi-account"></i> Nom d'utilisateur
                        </label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Choisissez un nom d'utilisateur" required="">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">
                            <i class="mdi mdi-email"></i> Adresse Email
                        </label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Entrez votre email" required="">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="mdi mdi-lock"></i> Mot de passe
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Minimum 6 caractères" required="">
                        <div class="password-hint">
                            <i class="mdi mdi-information"></i> Le mot de passe doit contenir au minimum 6 caractères
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirm">
                            <i class="mdi mdi-lock-check"></i> Confirmer le mot de passe
                        </label>
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Confirmez votre mot de passe" required="">
                    </div>

                    <div class="terms">
                        En vous inscrivant, vous acceptez nos <a href="#">conditions d'utilisation</a> et notre <a href="#">politique de confidentialité</a>
                    </div>

                    <button class="btn btn-register" type="submit">
                        <i class="mdi mdi-account-plus"></i> S'inscrire
                    </button>

                </form>

                <!-- Lien connexion -->
                <div class="login-link">
                    <p>Vous avez déjà un compte ?</p>
                    <a href="login.php" class="btn-login-link">
                        <i class="mdi mdi-login"></i> Se Connecter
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

    <script>
        // Validation du mot de passe en temps réel
        document.getElementById('password_confirm').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmPassword = this.value;
            
            if (confirmPassword && password !== confirmPassword) {
                this.classList.add('is-invalid');
                this.style.borderColor = '#dc3545';
            } else if (confirmPassword) {
                this.classList.remove('is-invalid');
                this.style.borderColor = '#28a745';
            } else {
                this.classList.remove('is-invalid');
                this.style.borderColor = '#ddd';
            }
        });

        // Validation de la longueur du mot de passe
        document.getElementById('password').addEventListener('input', function() {
            const hint = this.parentElement.querySelector('.password-hint');
            if (this.value.length < 6) {
                hint.style.color = '#dc3545';
            } else {
                hint.style.color = '#28a745';
            }
        });
    </script>

</body>

</html>
