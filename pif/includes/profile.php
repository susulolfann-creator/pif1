<?php
// Profile page - edit user profile
require_once 'functions/user.php';

$username = $_SESSION['loggedin'] ?? '';
$userData = getUserData($username);
$error = '';
$success = '';

// Handle profile update
if (isset($_POST['BUTTON_update'])) {
    $DATA_firstname = $_POST['firstname'] ?? '';
    $DATA_lastname = $_POST['lastname'] ?? '';
    $DATA_email = $_POST['email'] ?? '';
    $DATA_newPassword = $_POST['new_password'] ?? '';
    $DATA_confirmPassword = $_POST['confirm_password'] ?? '';
    
    // Validate input
    if (empty($DATA_firstname) || empty($DATA_lastname) || empty($DATA_email)) {
        $error = 'Bitte alle Pflichtfelder ausfüllen.';
    } elseif (!filter_var($DATA_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ungültige E-Mail-Adresse.';
    } elseif (!empty($DATA_newPassword) && $DATA_newPassword !== $DATA_confirmPassword) {
        $error = 'Passwörter stimmen nicht überein.';
    } elseif (!empty($DATA_newPassword) && strlen($DATA_newPassword) < 6) {
        $error = 'Passwort muss mindestens 6 Zeichen lang sein.';
    } else {
        $result = updateUserProfile($username, $DATA_firstname, $DATA_lastname, $DATA_email, !empty($DATA_newPassword) ? $DATA_newPassword : null);
        
        if ($result['success']) {
            $success = $result['message'];
            // Refresh user data
            $userData = getUserData($username);
        } else {
            $error = $result['message'];
        }
    }
}

if (!$userData) {
    echo '<div class="alert alert-danger">Benutzerdaten konnten nicht geladen werden.</div>';
    return;
}
?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2>Profil bearbeiten</h2>
        <p class="text-muted">Aktualisieren Sie Ihre persönlichen Daten</p>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success auto-dismiss"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <div class="card">
            <div class="card-body">
                <form method="post" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Benutzername</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" disabled>
                        <div class="form-text">Der Benutzername kann nicht geändert werden.</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="firstname_id" class="form-label">Vorname</label>
                            <input type="text" class="form-control" id="firstname_id" name="firstname" 
                                   value="<?php echo htmlspecialchars($userData['firstName'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            <div class="invalid-feedback">Bitte Vornamen eingeben.</div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="lastname_id" class="form-label">Nachname</label>
                            <input type="text" class="form-control" id="lastname_id" name="lastname" 
                                   value="<?php echo htmlspecialchars($userData['lastName'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            <div class="invalid-feedback">Bitte Nachnamen eingeben.</div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email_id" class="form-label">E-Mail</label>
                        <input type="email" class="form-control" id="email_id" name="email" 
                               value="<?php echo htmlspecialchars($userData['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                        <div class="invalid-feedback">Bitte gültige E-Mail-Adresse eingeben.</div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5>Passwort ändern (optional)</h5>
                    <p class="text-muted">Lassen Sie diese Felder leer, um Ihr Passwort nicht zu ändern.</p>
                    
                    <div class="mb-3">
                        <label for="newPassword_id" class="form-label">Neues Passwort</label>
                        <input type="password" class="form-control" id="newPassword_id" name="new_password" 
                               minlength="6" oninput="updatePasswordStrength('newPassword_id', 'passwordStrength')">
                        <div class="progress mt-2">
                            <div class="progress-bar" id="passwordStrength" role="progressbar"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirmPassword_id" class="form-label">Passwort bestätigen</label>
                        <input type="password" class="form-control" id="confirmPassword_id" name="confirm_password">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="BUTTON_update" class="btn btn-primary">Profil aktualisieren</button>
                        <a href="index.php?page=dashboard" class="btn btn-secondary">Abbrechen</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h5>Kontoinformationen</h5>
                <p class="mb-1"><strong>Benutzername:</strong> <?php echo htmlspecialchars($userData['pk_username'], ENT_QUOTES, 'UTF-8'); ?></p>
                <p class="mb-1"><strong>Rolle:</strong> <span class="badge <?php echo $userData['role'] == 'Admin' ? 'badge-admin' : 'badge-user'; ?>">
                    <?php echo htmlspecialchars($userData['role'], ENT_QUOTES, 'UTF-8'); ?>
                </span></p>
            </div>
        </div>
    </div>
</div>
