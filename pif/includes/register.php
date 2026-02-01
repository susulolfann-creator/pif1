<?php
// Register page
// Include user functions
require_once 'functions/user.php';

$error = '';
$success = '';

// Check if register form was submitted
if (isset($_POST['BUTTON_register'])) {
    $DATA_username = $_POST['username'] ?? '';
    $DATA_firstname = $_POST['firstname'] ?? '';
    $DATA_lastname = $_POST['lastname'] ?? '';
    $DATA_email = $_POST['email'] ?? '';
    $DATA_password = $_POST['password'] ?? '';
    $DATA_passwordConfirm = $_POST['password_confirm'] ?? '';
    
    // Validate input
    if (empty($DATA_username) || empty($DATA_firstname) || empty($DATA_lastname) || empty($DATA_email) || empty($DATA_password)) {
        $error = 'Bitte alle Felder ausfüllen.';
    } elseif ($DATA_password !== $DATA_passwordConfirm) {
        $error = 'Passwörter stimmen nicht überein.';
    } elseif (strlen($DATA_password) < 6) {
        $error = 'Passwort muss mindestens 6 Zeichen lang sein.';
    } elseif (!filter_var($DATA_email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Ungültige E-Mail-Adresse.';
    } else {
        $registerResult = registerUser($DATA_username, $DATA_firstname, $DATA_lastname, $DATA_email, $DATA_password);
        
        if ($registerResult === true) {
            $success = 'Registrierung erfolgreich! Sie können sich jetzt anmelden.';
        } else {
            $error = $registerResult;
        }
    }
}
?>

<div class="auth-container">
    <div class="card auth-card">
        <h2 class="auth-title">Registrieren</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
                <br><a href="index.php?page=login">Zum Login</a>
            </div>
        <?php else: ?>
        
        <form method="post" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="username_id" class="form-label">Benutzername</label>
                <input type="text" class="form-control" id="username_id" name="username" required 
                       pattern="[a-zA-Z0-9_]{3,50}" onchange="validateUsername(this)">
                <div class="invalid-feedback">Benutzername muss 3-50 Zeichen lang sein (nur Buchstaben, Zahlen, Unterstrich).</div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="firstname_id" class="form-label">Vorname</label>
                    <input type="text" class="form-control" id="firstname_id" name="firstname" required>
                    <div class="invalid-feedback">Bitte Vornamen eingeben.</div>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="lastname_id" class="form-label">Nachname</label>
                    <input type="text" class="form-control" id="lastname_id" name="lastname" required>
                    <div class="invalid-feedback">Bitte Nachnamen eingeben.</div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="email_id" class="form-label">E-Mail</label>
                <input type="email" class="form-control" id="email_id" name="email" required onchange="validateEmail(this)">
                <div class="invalid-feedback">Bitte gültige E-Mail-Adresse eingeben.</div>
            </div>
            
            <div class="mb-3">
                <label for="password_id" class="form-label">Passwort</label>
                <input type="password" class="form-control" id="password_id" name="password" required 
                       minlength="6" oninput="updatePasswordStrength('password_id', 'passwordStrength')">
                <div class="progress mt-2">
                    <div class="progress-bar" id="passwordStrength" role="progressbar"></div>
                </div>
                <div class="invalid-feedback">Passwort muss mindestens 6 Zeichen lang sein.</div>
            </div>
            
            <div class="mb-3">
                <label for="passwordConfirm_id" class="form-label">Passwort bestätigen</label>
                <input type="password" class="form-control" id="passwordConfirm_id" name="password_confirm" required>
                <div class="invalid-feedback">Bitte Passwort bestätigen.</div>
            </div>
            
            <button type="submit" name="BUTTON_register" class="btn btn-primary w-100">Registrieren</button>
        </form>
        
        <?php endif; ?>
        
        <div class="text-center mt-3">
            <p>Schon ein Konto? <a href="index.php?page=login">Zum Login</a></p>
        </div>
    </div>
</div>
