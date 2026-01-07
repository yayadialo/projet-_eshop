<?php
include_once('../Classes/User.php');
include_once('../Lib/session.php');
define('SITE_ROOT', realpath(dirname(__FILE__)));

// Vérifier si l'utilisateur est connecté
Session::init();
if (Session::get('Userlogin') == false) {
    header('Location: login.php');
    exit;
}

$user = new User();
$userId = Session::get('id');
$userEmail = Session::get('email');
$userName = Session::get('username');

$message = '';
$messageType = '';

// Récupérer les infos complètes de l'utilisateur
$userData = $user->getUserById($userId);
if (!$userData) {
    header('Location: login.php');
    exit;
}

$userInfo = $userData[0] ?? null;

// Traiter la mise à jour du profil
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] == 'update_profile') {
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';

        if (empty($username) || empty($email)) {
            $message = "Veuillez remplir tous les champs";
            $messageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = "Veuillez entrer une adresse email valide";
            $messageType = 'error';
        } else {
            // Mise à jour du profil
            $updateResult = $user->UserUpdate($username, $email, $userId, Session::get('role'));
            if (strpos($updateResult, 'succes') !== false) {
                $message = "Profil mis à jour avec succès";
                $messageType = 'success';
                // Mettre à jour la session
                Session::set('username', $username);
                Session::set('email', $email);
                // Rafraîchir les données
                $userData = $user->getUserById($userId);
                $userInfo = $userData[0] ?? null;
            } else {
                $message = "Erreur lors de la mise à jour du profil";
                $messageType = 'error';
            }
        }
    } elseif ($_POST['action'] == 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            $message = "Veuillez remplir tous les champs";
            $messageType = 'error';
        } elseif (strlen($newPassword) < 6) {
            $message = "Le nouveau mot de passe doit contenir au minimum 6 caractères";
            $messageType = 'error';
        } elseif ($newPassword !== $confirmPassword) {
            $message = "Les nouveaux mots de passe ne correspondent pas";
            $messageType = 'error';
        } elseif ($currentPassword !== $userInfo['password']) {
            $message = "Le mot de passe actuel est incorrect";
            $messageType = 'error';
        } else {
            // Mettre à jour le mot de passe
            $updateResult = $user->UserUpdate($userInfo['username'], $userInfo['email'], $userId, $userInfo['role'], $newPassword);
            if (strpos($updateResult, 'succes') !== false) {
                $message = "Mot de passe changé avec succès";
                $messageType = 'success';
                // Rafraîchir les données
                $userData = $user->getUserById($userId);
                $userInfo = $userData[0] ?? null;
            } else {
                $message = "Erreur lors du changement du mot de passe";
                $messageType = 'error';
            }
        }
    }
}

// Récupérer les infos complètes de l'utilisateur
if ($userInfo) {
    $username = $userInfo['username'];
    $email = $userInfo['email'];
    $joinDate = $userInfo['created_at'];
    $lastUpdate = $userInfo['updated_at'];
}
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <title>Mon Profil - ESHOP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gestion du profil client ESHOP" />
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
            padding: 40px 20px;
        }

        .profile-container {
            max-width: 900px;
            margin: 0 auto;
        }

        .profile-header {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .profile-user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
        }

        .profile-basic-info h2 {
            margin: 0;
            color: #333;
            font-weight: 600;
        }

        .profile-basic-info p {
            margin: 5px 0 0 0;
            color: #999;
            font-size: 14px;
        }

        .btn-logout {
            background: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: #c82333;
            color: white;
            text-decoration: none;
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            overflow: hidden;
        }

        .profile-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            font-size: 18px;
            font-weight: 600;
        }

        .profile-card-body {
            padding: 30px;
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
            width: 100%;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .message {
            padding: 15px 20px;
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

        .profile-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .profile-info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }

        .profile-info-row:last-child {
            border-bottom: none;
        }

        .profile-info-label {
            font-weight: 600;
            color: #667eea;
        }

        .profile-info-value {
            color: #666;
        }

        .tabs {
            display: flex;
            gap: 10px;
            border-bottom: 2px solid #eee;
            margin-bottom: 20px;
        }

        .tab-btn {
            background: none;
            border: none;
            padding: 15px 20px;
            font-size: 16px;
            font-weight: 500;
            color: #999;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .tab-btn.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }
    </style>

</head>

<body data-topbar="colored">

    <div class="profile-container">
        <!-- Header du Profil -->
        <div class="profile-header">
            <div class="profile-user-info">
                <div class="profile-avatar">
                    <i class="mdi mdi-account"></i>
                </div>
                <div class="profile-basic-info">
                    <h2><?php echo htmlspecialchars($username); ?></h2>
                    <p><?php echo htmlspecialchars($email); ?></p>
                    <p style="font-size: 12px; margin-top: 8px;"><i class="mdi mdi-calendar"></i> Inscrit depuis le <?php echo date('d/m/Y', strtotime($joinDate)); ?></p>
                </div>
            </div>
            <div>
                <a href="logout.php?action=logout" class="btn-logout">
                    <i class="mdi mdi-logout"></i> Déconnexion
                </a>
            </div>
        </div>

        <!-- Message de succès/erreur -->
        <?php if (!empty($message)) { ?>
            <div class="message <?php echo $messageType; ?>">
                <i class="mdi <?php echo ($messageType == 'success') ? 'mdi-check-circle' : 'mdi-alert-circle'; ?>"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
        <?php } ?>

        <!-- Cartes de Profil -->
        <div class="profile-card">
            <div class="profile-card-header">
                <i class="mdi mdi-information-outline"></i> Informations de Compte
            </div>
            <div class="profile-card-body">
                <!-- Onglets -->
                <div class="tabs">
                    <button class="tab-btn active" onclick="switchTab(0)">
                        <i class="mdi mdi-account-edit"></i> Modifier le Profil
                    </button>
                    <button class="tab-btn" onclick="switchTab(1)">
                        <i class="mdi mdi-lock-reset"></i> Changer le Mot de Passe
                    </button>
                </div>

                <!-- Onglet 1: Modification du Profil -->
                <div class="tab-content active" id="tab-0">
                    <form method="post" action="profile.php">
                        <input type="hidden" name="action" value="update_profile">

                        <div class="form-group">
                            <label class="form-label" for="username">
                                <i class="mdi mdi-account"></i> Nom d'utilisateur
                            </label>
                            <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>" required="">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">
                                <i class="mdi mdi-email"></i> Adresse Email
                            </label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required="">
                        </div>

                        <div class="profile-info">
                            <div class="profile-info-row">
                                <span class="profile-info-label">Rôle :</span>
                                <span class="profile-info-value">Abonné</span>
                            </div>
                            <div class="profile-info-row">
                                <span class="profile-info-label">Date d'inscription :</span>
                                <span class="profile-info-value"><?php echo date('d/m/Y à H:i', strtotime($joinDate)); ?></span>
                            </div>
                            <div class="profile-info-row">
                                <span class="profile-info-label">Dernière modification :</span>
                                <span class="profile-info-value"><?php echo date('d/m/Y à H:i', strtotime($lastUpdate)); ?></span>
                            </div>
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="mdi mdi-content-save"></i> Enregistrer les modifications
                        </button>
                    </form>
                </div>

                <!-- Onglet 2: Changement de Mot de Passe -->
                <div class="tab-content" id="tab-1">
                    <form method="post" action="profile.php">
                        <input type="hidden" name="action" value="change_password">

                        <div class="form-group">
                            <label class="form-label" for="current_password">
                                <i class="mdi mdi-lock"></i> Mot de passe actuel
                            </label>
                            <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Entrez votre mot de passe actuel" required="">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="new_password">
                                <i class="mdi mdi-lock-plus"></i> Nouveau mot de passe
                            </label>
                            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Minimum 6 caractères" required="">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="confirm_password">
                                <i class="mdi mdi-lock-check"></i> Confirmer le nouveau mot de passe
                            </label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirmez votre nouveau mot de passe" required="">
                        </div>

                        <button type="submit" class="btn-save">
                            <i class="mdi mdi-content-save"></i> Changer le mot de passe
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Bouton de navigation -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="produitlist.php" class="btn-save" style="text-decoration: none; display: inline-block;">
                <i class="mdi mdi-home"></i> Retour à l'accueil
            </a>
        </div>

    </div>

    <!-- JAVASCRIPT -->
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/jquery/jquery.min.js"></script>
    <script src="../admin/assets/Agroxa_v2.0.0/Admin/Green/dist/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script>
        function switchTab(index) {
            // Masquer tous les onglets
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));

            // Désactiver tous les boutons d'onglets
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));

            // Afficher l'onglet sélectionné
            document.getElementById('tab-' + index).classList.add('active');
            buttons[index].classList.add('active');
        }

        // Validation du mot de passe en temps réel
        const confirmPassword = document.getElementById('confirm_password');
        if (confirmPassword) {
            confirmPassword.addEventListener('input', function() {
                const newPassword = document.getElementById('new_password').value;

                if (this.value && newPassword !== this.value) {
                    this.style.borderColor = '#dc3545';
                } else if (this.value) {
                    this.style.borderColor = '#28a745';
                } else {
                    this.style.borderColor = '#ddd';
                }
            });
        }
    </script>

</body>

</html>