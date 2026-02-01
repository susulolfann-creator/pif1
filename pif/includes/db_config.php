<?php
// Database configuration - DO NOT EDIT (use credentials/dbCredentials.php)
require_once __DIR__ . '/../credentials/dbCredentials.php';

// Database connection function
function getDatabaseConnection() {
    $dbc = mysqli_connect(DB_HOST, DB_USER, DB_PW, DB_NAME);
    
    if (!$dbc) {
        die("<p class='errorMsg'>Datenbankverbindung fehlgeschlagen: " . mysqli_connect_error() . "</p>");
    }
    
    mysqli_set_charset($dbc, 'utf8mb4');
    
    return $dbc;
}

// Execute prepared statement query
function executeQuery($query, $params = [], $types = "") {
    $dbc = getDatabaseConnection();
    $stmt = mysqli_prepare($dbc, $query);
    
    if (!$stmt) {
        mysqli_close($dbc);
        return false;
    }
    
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return $result;
}
?>
