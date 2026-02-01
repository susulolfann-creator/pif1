<?php
// User management functions

// Get user data by username
function getUserData($username) {
    $query = "SELECT pk_username, firstName, lastName, email, role FROM user WHERE pk_username = ?";
    $result = executeQuery($query, [$username], "s");
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Get all users (admin only)
function getAllUsers() {
    $query = "SELECT pk_username, firstName, lastName, email, role FROM user ORDER BY pk_username";
    $result = executeQuery($query);
    
    $users = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    return $users;
}

// Update user profile
function updateUserProfile($username, $firstName, $lastName, $email, $newPassword = null) {
    $dbc = getDatabaseConnection();
    
    // Check if email is already used by another user
    $query = "SELECT pk_username FROM user WHERE email = ? AND pk_username != ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $email, $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'E-Mail bereits von anderem Benutzer verwendet'];
    }
    mysqli_stmt_close($stmt);
    
    // Update user data
    if (!empty($newPassword)) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $query = "UPDATE user SET firstName = ?, lastName = ?, email = ?, password = ? WHERE pk_username = ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $firstName, $lastName, $email, $hashedPassword, $username);
    } else {
        $query = "UPDATE user SET firstName = ?, lastName = ?, email = ? WHERE pk_username = ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $firstName, $lastName, $email, $username);
    }
    
    if (mysqli_stmt_execute($stmt)) {
        // Update session name if current user
        if (getCurrentUsername() == $username) {
            $_SESSION['name'] = $firstName . ' ' . $lastName;
        }
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Profil aktualisiert'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Aktualisierung fehlgeschlagen'];
    }
}

// Create new user (admin only)
function createUser($username, $firstName, $lastName, $password, $email, $role = 'User') {
    // Check if username exists
    $query = "SELECT pk_username FROM user WHERE pk_username = ?";
    $result = executeQuery($query, [$username], "s");
    
    if (mysqli_num_rows($result) > 0) {
        return ['success' => false, 'message' => 'Benutzername bereits vergeben'];
    }
    
    // Check if email exists
    $query = "SELECT email FROM user WHERE email = ?";
    $result = executeQuery($query, [$email], "s");
    
    if (mysqli_num_rows($result) > 0) {
        return ['success' => false, 'message' => 'E-Mail bereits registriert'];
    }
    
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $dbc = getDatabaseConnection();
    $query = "INSERT INTO user (pk_username, firstName, lastName, password, email, role) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ssssss", $username, $firstName, $lastName, $hashedPassword, $email, $role);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Benutzer erstellt'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Erstellung fehlgeschlagen'];
    }
}

// Delete user (admin only)
function deleteUser($username) {
    // Prevent deleting yourself
    if (getCurrentUsername() == $username) {
        return ['success' => false, 'message' => 'Sie können sich nicht selbst löschen'];
    }
    
    $dbc = getDatabaseConnection();
    $query = "DELETE FROM user WHERE pk_username = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "s", $username);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Benutzer gelöscht'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Löschen fehlgeschlagen'];
    }
}

// Change user role (admin only)
function changeUserRole($username, $newRole) {
    // Prevent changing your own role
    if (getCurrentUsername() == $username) {
        return ['success' => false, 'message' => 'Sie können Ihre eigene Rolle nicht ändern'];
    }
    
    if (!in_array($newRole, ['User', 'Admin'])) {
        return ['success' => false, 'message' => 'Ungültige Rolle'];
    }
    
    $dbc = getDatabaseConnection();
    $query = "UPDATE user SET role = ? WHERE pk_username = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $newRole, $username);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Rolle geändert'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Änderung fehlgeschlagen'];
    }
}

// Count total users
function countUsers() {
    $query = "SELECT COUNT(*) as total FROM user";
    $result = executeQuery($query);
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}
?>
