<?php
// Authentication functions for user login and registration

// Login user with username and password
function loginUser($username, $password) {
    $query = "SELECT pk_username, firstName, lastName, password, role FROM user WHERE pk_username = ?";
    $result = executeQuery($query, [$username], "s");
    
    if (!$result) {
        return 'Datenbankfehler';
    }
    
    if (mysqli_num_rows($result) == 0) {
        return 'Benutzername oder Passwort falsch';
    }
    
    $userData = mysqli_fetch_assoc($result);
    
    // Verify password
    if (password_verify($password, $userData['password'])) {
        // Set session variables
        $_SESSION['loggedin'] = $userData['pk_username'];
        $_SESSION['name'] = $userData['firstName'] . ' ' . $userData['lastName'];
        $_SESSION['role'] = $userData['role'];
        
        return true;
    } else {
        return 'Benutzername oder Passwort falsch';
    }
}

// Register new user
function registerUser($username, $firstName, $lastName, $email, $password) {
    // Check if username already exists
    $query = "SELECT pk_username FROM user WHERE pk_username = ?";
    $result = executeQuery($query, [$username], "s");
    
    if (mysqli_num_rows($result) > 0) {
        return 'Benutzername bereits vergeben';
    }
    
    // Check if email already exists
    $query = "SELECT email FROM user WHERE email = ?";
    $result = executeQuery($query, [$email], "s");
    
    if (mysqli_num_rows($result) > 0) {
        return 'E-Mail bereits registriert';
    }
    
    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new user
    $dbc = getDatabaseConnection();
    $query = "INSERT INTO user (pk_username, firstName, lastName, password, email, role) VALUES (?, ?, ?, ?, ?, 'User')";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $username, $firstName, $lastName, $hashedPassword, $email);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return true;
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return 'Registrierung fehlgeschlagen';
    }
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['loggedin']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'Admin';
}

// Get current logged in username
function getCurrentUsername() {
    return $_SESSION['loggedin'] ?? null;
}

// Logout user
function logoutUser() {
    session_unset();
    session_destroy();
}

// Validate password strength
function validatePassword($password) {
    if (strlen($password) < 6) {
        return ['valid' => false, 'message' => 'Passwort muss mindestens 6 Zeichen lang sein'];
    }
    return ['valid' => true, 'message' => ''];
}

// Validate email format
function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'message' => 'Ungültige E-Mail-Adresse'];
    }
    return ['valid' => true, 'message' => ''];
}

// Validate username
function validateUsername($username) {
    if (strlen($username) < 3) {
        return ['valid' => false, 'message' => 'Benutzername muss mindestens 3 Zeichen lang sein'];
    }
    if (strlen($username) > 50) {
        return ['valid' => false, 'message' => 'Benutzername darf maximal 50 Zeichen lang sein'];
    }
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        return ['valid' => false, 'message' => 'Benutzername darf nur Buchstaben, Zahlen und Unterstriche enthalten'];
    }
    return ['valid' => true, 'message' => ''];
}
?>
