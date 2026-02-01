<?php
// Login page
// Include auth functions
require_once 'functions/auth.php';

$error = '';

// Check if login form was submitted
if (isset($_POST['BUTTON_login'])) {
    $DATA_username = $_POST['username'] ?? '';
    $DATA_password = $_POST['password'] ?? '';
    
    if (empty($DATA_username) || empty($DATA_password)) {
        $error = 'Bitte Benutzername und Passwort eingeben.';
    } else {
        $loginResult = loginUser($DATA_username, $DATA_password);
        
        if ($loginResult === true) {
            header('Location: index.php?page=dashboard');
            exit();
        } else {
            $error = $loginResult;
        }
    }
}
?>

<div class="auth-container">
    <div class="card auth-card">
        <h2 class="auth-title">Login</h2>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        
        <form method="post" class="needs-validation" novalidate>
            <div class="mb-3">
                <label for="username_id" class="form-label">Benutzername</label>
                <input type="text" class="form-control" id="username_id" name="username" required>
                <div class="invalid-feedback">Bitte Benutzername eingeben.</div>
            </div>
            
            <div class="mb-3">
                <label for="password_id" class="form-label">Passwort</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password_id" name="password" required>
                    <button class="btn btn-outline-secondary" type="button" onclick="togglePasswordVisibility('password_id', 'toggleIcon')">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
                <div class="invalid-feedback">Bitte Passwort eingeben.</div>
            </div>
            
            <button type="submit" name="BUTTON_login" class="btn btn-primary w-100">Login</button>
        </form>
        
        <div class="text-center mt-3">
            <p>Noch kein Konto? <a href="index.php?page=register">Jetzt registrieren</a></p>
        </div>
    </div>
</div>
