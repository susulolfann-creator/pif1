<?php
// Station management functions

// Get all stations owned by user
function getUserStations($username) {
    $query = "SELECT pk_serialNumber as serialnumber, pk_serialNumber, name, description, fk_user_owns FROM station WHERE fk_user_owns = ? ORDER BY name";
    $result = executeQuery($query, [$username], "s");
    
    $stations = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stations[] = $row;
        }
    }
    return $stations;
}

// Get all stations (admin only)
function getAllStations() {
    $query = "SELECT pk_serialNumber, name, description, fk_user_owns FROM station ORDER BY pk_serialNumber";
    $result = executeQuery($query);
    
    $stations = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stations[] = $row;
        }
    }
    return $stations;
}

// Get unassigned stations (stations without owner)
function getUnassignedStations() {
    $query = "SELECT pk_serialNumber, name, description FROM station WHERE fk_user_owns IS NULL ORDER BY pk_serialNumber";
    $result = executeQuery($query);
    
    $stations = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $stations[] = $row;
        }
    }
    return $stations;
}

// Get station by serial number
function getStationBySerial($serialNumber) {
    $query = "SELECT pk_serialNumber, name, description, fk_user_owns FROM station WHERE pk_serialNumber = ?";
    $result = executeQuery($query, [$serialNumber], "s");
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Register station to user (assign ownership)
function registerStation($serialNumber, $username) {
    // Check if station exists
    $station = getStationBySerial($serialNumber);
    
    if (!$station) {
        return ['success' => false, 'message' => 'Station nicht gefunden'];
    }
    
    // Check if station already has owner
    if ($station['fk_user_owns'] != null) {
        return ['success' => false, 'message' => 'Station bereits registriert'];
    }
    
    $dbc = getDatabaseConnection();
    $query = "UPDATE station SET fk_user_owns = ? WHERE pk_serialNumber = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $serialNumber);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Station erfolgreich registriert'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Registrierung fehlgeschlagen'];
    }
}

// Update station name and description
function updateStation($serialNumber, $name, $description, $username = null) {
    // If username provided, check ownership
    if ($username != null) {
        $station = getStationBySerial($serialNumber);
        if (!$station || $station['fk_user_owns'] != $username) {
            return ['success' => false, 'message' => 'Keine Berechtigung'];
        }
    }
    
    $dbc = getDatabaseConnection();
    $query = "UPDATE station SET name = ?, description = ? WHERE pk_serialNumber = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "sss", $name, $description, $serialNumber);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Station aktualisiert'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Aktualisierung fehlgeschlagen'];
    }
}

// Create new station (admin only)
function createStation($serialNumber, $name = null, $description = null, $owner = null) {
    // Check if serial number already exists
    $existing = getStationBySerial($serialNumber);
    if ($existing) {
        return ['success' => false, 'message' => 'Seriennummer bereits vergeben'];
    }
    
    $dbc = getDatabaseConnection();
    $query = "INSERT INTO station (pk_serialNumber, name, description, fk_user_owns) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ssss", $serialNumber, $name, $description, $owner);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Station erstellt'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Erstellung fehlgeschlagen'];
    }
}

// Delete station (admin only)
function deleteStation($serialNumber) {
    $dbc = getDatabaseConnection();
    $query = "DELETE FROM station WHERE pk_serialNumber = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "s", $serialNumber);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Station gelöscht'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Löschen fehlgeschlagen'];
    }
}

// Change station owner (admin only)
function changeStationOwner($serialNumber, $newOwner) {
    // Validate new owner exists
    if ($newOwner != null) {
        $userData = getUserData($newOwner);
        if (!$userData) {
            return ['success' => false, 'message' => 'Benutzer nicht gefunden'];
        }
    }
    
    $dbc = getDatabaseConnection();
    $query = "UPDATE station SET fk_user_owns = ? WHERE pk_serialNumber = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $newOwner, $serialNumber);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Besitzer geändert'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Änderung fehlgeschlagen'];
    }
}

// Count stations by user
function countUserStations($username) {
    $query = "SELECT COUNT(*) as total FROM station WHERE fk_user_owns = ?";
    $result = executeQuery($query, [$username], "s");
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}

// Count total stations
function countAllStations() {
    $query = "SELECT COUNT(*) as total FROM station";
    $result = executeQuery($query);
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}
?>
