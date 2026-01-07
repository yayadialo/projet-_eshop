<?php 
include 'inc/header.php';
include 'inc/sidebar.php';
include_once('../Lib/database.php');
include_once('../Lib/session.php');
include_once('../Helpers/format.php');
include_once('../Classes/User.php');
include_once('../Classes/Profil.php');

$user = new User();
$message = '';
$messageType = '';

if (!isset($_GET['usid']) || $_GET['usid'] == NULL) {
    header('Location: Userlist.php');
    exit;
}

$id = preg_replace('/[^-a-zA-Z0-9_]/', '', $_GET['usid']);

// Récupérer les infos de l'utilisateur
$userData = $user->getUserById($id);
if (!$userData) {
    header('Location: Userlist.php');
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
            $updateResult = $user->UserUpdate($username, $email, $id, $userInfo['role']);
            if (strpos($updateResult, 'succes') !== false) {
                $message = "Profil utilisateur mis à jour avec succès";
                $messageType = 'success';
                $userData = $user->getUserById($id);
                $userInfo = $userData[0] ?? null;
            } else {
                $message = "Erreur lors de la mise à jour du profil";
                $messageType = 'error';
            }
        }
    } elseif ($_POST['action'] == 'change_password') {
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($newPassword) || empty($confirmPassword)) {
            $message = "Veuillez remplir tous les champs";
            $messageType = 'error';
        } elseif (strlen($newPassword) < 6) {
            $message = "Le nouveau mot de passe doit contenir au minimum 6 caractères";
            $messageType = 'error';
        } elseif ($newPassword !== $confirmPassword) {
            $message = "Les nouveaux mots de passe ne correspondent pas";
            $messageType = 'error';
        } else {
            $updateResult = $user->userUpdateProfil($userInfo['username'], $userInfo['email'], $newPassword, $id);
           // userUpdateProfil($nom, $login, $pass, $id)
            if (strpos($updateResult, 'succes') !== false) {
                $message = "Mot de passe changé avec succès";
                $messageType = 'success';
                $userData = $user->getUserById($id);
                $userInfo = $userData[0] ?? null;
            } else {
                $message = "Erreur lors du changement du mot de passe";
                $messageType = 'error';
            }
        }
    }
}
?>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-flex align-items-center justify-content-between">
                        <div class="page-title">
                            <h4 class="mb-0 font-size-18">Détails Utilisateur</h4>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="Userlist.php">Utilisateurs</a></li>
                                <li class="breadcrumb-item">Détail du profil</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="page-content-wrapper">
                <?php if ($userInfo) { ?>
                    <!-- Header Card -->
                    <div class="card radius-15" style="background: white; border-radius: 15px; padding: 30px; margin-bottom: 30px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1); display: flex; align-items: center; justify-content: space-between;">
                        <div style="display: flex; align-items: center; gap: 25px;">
                            <div style="width: 80px; height: 80px; border-radius: 50%; background: linear-gradient(135deg, #071348ff 0%, #071348ff 100%); display: flex; align-items: center; justify-content: center; color: white; font-size: 36px;">
                                <i class="bx bx-user"></i>
                            </div>
                            <div>
                                <h2 style="margin: 0; color: #333; font-weight: 600;"><?php echo htmlspecialchars($userInfo['username']); ?></h2>
                                <p style="margin: 5px 0 0 0; color: #999; font-size: 14px;"><?php echo htmlspecialchars($userInfo['email']); ?></p>
                                <p style="margin: 3px 0 0 0; color: #071348ff; font-size: 12px; font-weight: 600;">
                                    <?php echo $userInfo['role'] == 1 ? 'ADMINISTRATEUR' : 'ABONNÉ'; ?>
                                </p>
                            </div>
                        </div>
                        <div style="display: flex; gap: 10px;">
                            <a href="Userlist.php" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; text-decoration: none; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.background='#5a6268'" onmouseout="this.style.background='#6c757d'">
                                <i class="bx bx-arrow-back"></i> Retour
                            </a>
                        </div>
                    </div>

                    <!-- Messages -->
                    <?php if (!empty($message)) { ?>
                        <div class="card radius-15" style="background: white; border-radius: 15px; margin-bottom: 30px; overflow: hidden;">
                            <div style="padding: 15px 20px; border-radius: 8px; display: flex; align-items: center; gap: 10px; <?php echo $messageType === 'error' ? 'background-color: #fee; border: 1px solid #fcc; color: #c33;' : 'background-color: #efe; border: 1px solid #cfc; color: #3c3;'; ?>">
                                <i class="bx <?php echo $messageType === 'error' ? 'bx-x-circle' : 'bx-check-circle'; ?>" style="font-size: 20px;"></i>
                                <span><?php echo htmlspecialchars($message); ?></span>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Tabs Content -->
                    <div class="card radius-15" style="background: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);">
                        <div style="border-bottom: 2px solid #f0f0f0; padding: 0;">
                            <button onclick="showTab('edit')" id="tab-edit-btn" style="background: none; border: none; padding: 20px 30px; font-size: 16px; font-weight: 600; color: #667eea; cursor: pointer; border-bottom: 3px solid #667eea;">
                                <i class="bx bx-edit"></i> Modifier le profil
                            </button>
                            <button onclick="showTab('password')" id="tab-password-btn" style="background: none; border: none; padding: 20px 30px; font-size: 16px; font-weight: 600; color: #999; cursor: pointer; border-bottom: 3px solid transparent;">
                                <i class="bx bx-lock"></i> Changer le mot de passe
                            </button>
                        </div>

                        <!-- Tab: Edit Profile -->
                        <div id="tab-edit" style="display: block; padding: 30px;">
                            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                                    <div>
                                        <strong>Rôle :</strong>
                                        <p style="margin: 5px 0 0 0; color: #071348ff;"><?php echo $userInfo['role'] == 1 ? 'Administrateur' : 'Abonné'; ?></p>
                                    </div>
                                    <div>
                                        <strong>Inscrit le :</strong>
                                        <p style="margin: 5px 0 0 0;"><?php echo date('d/m/Y H:i', strtotime($userInfo['created_at'])); ?></p>
                                    </div>
                                </div>
                            </div>

                            <form method="POST" action="">
                                <input type="hidden" name="action" value="update_profile">
                                
                                <div style="margin-bottom: 20px;">
                                    <label style="font-weight: 500; color: #333; margin-bottom: 8px; display: block;">Nom d'utilisateur</label>
                                    <input type="text" name="username" value="<?php echo htmlspecialchars($userInfo['username']); ?>" style="border: 1px solid #ddd; border-radius: 8px; padding: 12px 15px; font-size: 14px; width: 100%; transition: all 0.3s ease;" required>
                                </div>

                                <div style="margin-bottom: 20px;">
                                    <label style="font-weight: 500; color: #333; margin-bottom: 8px; display: block;">Email</label>
                                    <input type="email" name="email" value="<?php echo htmlspecialchars($userInfo['email']); ?>" style="border: 1px solid #ddd; border-radius: 8px; padding: 12px 15px; font-size: 14px; width: 100%; transition: all 0.3s ease;" required>
                                </div>

                                <button type="submit" style="background: linear-gradient(135deg, #071348ff 0%, #071348ff 100%); color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;">
                                    <i class="bx bx-save"></i> Enregistrer les modifications
                                </button>
                            </form>
                        </div>

                        <!-- Tab: Change Password -->
                        <div id="tab-password" style="display: none; padding: 30px;">
                            <form method="POST" action="">
                                <input type="hidden" name="action" value="change_password">
                                
                                <div style="margin-bottom: 20px;">
                                    <label style="font-weight: 500; color: #333; margin-bottom: 8px; display: block;">Nouveau mot de passe (min. 6 caractères)</label>
                                    <input type="password" name="new_password" id="newPassword" placeholder="Entrez le nouveau mot de passe" style="border: 1px solid #ddd; border-radius: 8px; padding: 12px 15px; font-size: 14px; width: 100%; transition: all 0.3s ease;" required>
                                </div>

                                <div style="margin-bottom: 20px;">
                                    <label style="font-weight: 500; color: #333; margin-bottom: 8px; display: block;">Confirmer le mot de passe</label>
                                    <input type="password" name="confirm_password" id="confirmPassword" placeholder="Confirmez le mot de passe" style="border: 1px solid #ddd; border-radius: 8px; padding: 12px 15px; font-size: 14px; width: 100%; transition: all 0.3s ease;" required>
                                    <small id="passwordMatch" style="color: #999; margin-top: 5px; display: block;"></small>
                                </div>

                                <button type="submit" style="background: linear-gradient(135deg, #071348ff 0%, #071348ff 100%); color: white; border: none; padding: 12px 30px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s ease;">
                                    <i class="bx bx-lock"></i> Changer le mot de passe
                                </button>
                            </form>
                        </div>
                    </div>

                    <script>
                        function showTab(tabName) {
                            // Hide all tabs
                            document.getElementById('tab-edit').style.display = 'none';
                            document.getElementById('tab-password').style.display = 'none';
                            document.getElementById('tab-edit-btn').style.color = '#999';
                            document.getElementById('tab-edit-btn').style.borderBottom = '3px solid transparent';
                            document.getElementById('tab-password-btn').style.color = '#999';
                            document.getElementById('tab-password-btn').style.borderBottom = '3px solid transparent';

                            // Show selected tab
                            document.getElementById('tab-' + tabName).style.display = 'block';
                            document.getElementById('tab-' + tabName + '-btn').style.color = '#667eea';
                            document.getElementById('tab-' + tabName + '-btn').style.borderBottom = '3px solid #667eea';
                        }

                        // Real-time password confirmation check
                        document.getElementById('confirmPassword')?.addEventListener('input', function() {
                            const newPass = document.getElementById('newPassword').value;
                            const confirmPass = this.value;
                            const matchElement = document.getElementById('passwordMatch');

                            if (newPass === confirmPass && newPass !== '') {
                                matchElement.textContent = '✓ Les mots de passe correspondent';
                                matchElement.style.color = '#3c3';
                            } else if (newPass !== confirmPass && confirmPass !== '') {
                                matchElement.textContent = '✗ Les mots de passe ne correspondent pas';
                                matchElement.style.color = '#c33';
                            } else {
                                matchElement.textContent = '';
                            }
                        });
                    </script>

                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>