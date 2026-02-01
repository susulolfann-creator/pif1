<?php
// Collection management functions

// Get all collections created by user
function getUserCollections($username) {
    $query = "SELECT pk_collection, name, description, fk_user_creates 
              FROM collection 
              WHERE fk_user_creates = ? 
              ORDER BY name";
    $result = executeQuery($query, [$username], "s");
    
    $collections = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $collections[] = $row;
        }
    }
    return $collections;
}

// Get collections shared with user
function getSharedCollections($username) {
    $query = "SELECT c.pk_collection, c.name, c.description, c.fk_user_creates 
              FROM collection c 
              INNER JOIN hasaccess h ON c.pk_collection = h.pkfk_collection 
              WHERE h.pkfk_user = ? 
              ORDER BY c.name";
    $result = executeQuery($query, [$username], "s");
    
    $collections = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $collections[] = $row;
        }
    }
    return $collections;
}

// Get all collections (admin only)
function getAllCollections() {
    $query = "SELECT pk_collection, name, description, fk_user_creates 
              FROM collection 
              ORDER BY pk_collection DESC";
    $result = executeQuery($query);
    
    $collections = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $collections[] = $row;
        }
    }
    return $collections;
}

// Get collection by ID
function getCollectionById($collectionId) {
    $query = "SELECT pk_collection, name, description, fk_user_creates 
              FROM collection 
              WHERE pk_collection = ?";
    $result = executeQuery($query, [$collectionId], "i");
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    return null;
}

// Create new collection
function createCollection($username, $name, $description, $serialNumber, $startDate, $endDate) {
    // Get measurements for the time period
    $measurements = getMeasurements($serialNumber, $startDate, $endDate);
    
    if (empty($measurements)) {
        return ['success' => false, 'message' => 'Keine Messungen im angegebenen Zeitraum gefunden'];
    }
    
    $dbc = getDatabaseConnection();
    
    // Create collection
    $query = "INSERT INTO collection (name, description, fk_user_creates) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "sss", $name, $description, $username);
    
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Erstellung fehlgeschlagen'];
    }
    
    $collectionId = mysqli_insert_id($dbc);
    mysqli_stmt_close($stmt);
    
    // Add measurements to collection
    $query = "INSERT INTO contains (pkfk_collection, pkfk_measurement) VALUES (?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    
    foreach ($measurements as $measurement) {
        mysqli_stmt_bind_param($stmt, "ii", $collectionId, $measurement['pk_measurement']);
        mysqli_stmt_execute($stmt);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return ['success' => true, 'message' => 'Sammlung erstellt mit ' . count($measurements) . ' Messungen'];
}

// Rename collection
function renameCollection($collectionId, $newName, $newDescription, $username = null) {
    // Check ownership if username provided
    if ($username != null) {
        $collection = getCollectionById($collectionId);
        if (!$collection || $collection['fk_user_creates'] != $username) {
            return ['success' => false, 'message' => 'Keine Berechtigung'];
        }
    }
    
    $dbc = getDatabaseConnection();
    $query = "UPDATE collection SET name = ?, description = ? WHERE pk_collection = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ssi", $newName, $newDescription, $collectionId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Sammlung aktualisiert'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Aktualisierung fehlgeschlagen'];
    }
}

// Delete collection
function deleteCollection($collectionId, $username = null) {
    // Check ownership if username provided
    if ($username != null) {
        $collection = getCollectionById($collectionId);
        if (!$collection || $collection['fk_user_creates'] != $username) {
            return ['success' => false, 'message' => 'Keine Berechtigung'];
        }
    }
    
    $dbc = getDatabaseConnection();
    $query = "DELETE FROM collection WHERE pk_collection = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "i", $collectionId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Sammlung gelöscht'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Löschen fehlgeschlagen'];
    }
}

// Share collection with user
function shareCollection($collectionId, $targetUsername, $ownerUsername) {
    // Check if collection belongs to owner
    $collection = getCollectionById($collectionId);
    if (!$collection || $collection['fk_user_creates'] != $ownerUsername) {
        return ['success' => false, 'message' => 'Keine Berechtigung'];
    }
    
    // Check if target user exists
    $targetUser = getUserData($targetUsername);
    if (!$targetUser) {
        return ['success' => false, 'message' => 'Benutzer nicht gefunden'];
    }
    
    // Check if users are friends
    if (!areFriends($ownerUsername, $targetUsername)) {
        return ['success' => false, 'message' => 'Nur mit Freunden teilen möglich'];
    }
    
    // Check if already shared
    if (isCollectionShared($collectionId, $targetUsername)) {
        return ['success' => false, 'message' => 'Bereits geteilt'];
    }
    
    $dbc = getDatabaseConnection();
    $query = "INSERT INTO hasaccess (pkfk_user, pkfk_collection) VALUES (?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "si", $targetUsername, $collectionId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Sammlung geteilt'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Teilen fehlgeschlagen'];
    }
}

// Unshare collection
function unshareCollection($collectionId, $targetUsername, $ownerUsername) {
    // Check if collection belongs to owner
    $collection = getCollectionById($collectionId);
    if (!$collection || $collection['fk_user_creates'] != $ownerUsername) {
        return ['success' => false, 'message' => 'Keine Berechtigung'];
    }
    
    $dbc = getDatabaseConnection();
    $query = "DELETE FROM hasaccess WHERE pkfk_collection = ? AND pkfk_user = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "is", $collectionId, $targetUsername);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Teilen rückgängig gemacht'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Aktion fehlgeschlagen'];
    }
}

// Check if collection is shared with user
function isCollectionShared($collectionId, $username) {
    $query = "SELECT * FROM hasaccess WHERE pkfk_collection = ? AND pkfk_user = ?";
    $result = executeQuery($query, [$collectionId, $username], "is");
    
    return mysqli_num_rows($result) > 0;
}

// Get users who have access to collection
function getCollectionSharedWith($collectionId) {
    $query = "SELECT pkfk_user FROM hasaccess WHERE pkfk_collection = ?";
    $result = executeQuery($query, [$collectionId], "i");
    
    $users = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row['pkfk_user'];
        }
    }
    return $users;
}

// Get measurements in collection
function getCollectionMeasurements($collectionId) {
    $query = "SELECT pkfk_measurement FROM contains WHERE pkfk_collection = ?";
    $result = executeQuery($query, [$collectionId], "i");
    
    $measurementIds = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $measurementIds[] = $row['pkfk_measurement'];
        }
    }
    
    if (empty($measurementIds)) {
        return [];
    }
    
    return getMeasurementsByIds($measurementIds);
}

// Count measurements in collection
function countCollectionMeasurements($collectionId) {
    $query = "SELECT COUNT(*) as total FROM contains WHERE pkfk_collection = ?";
    $result = executeQuery($query, [$collectionId], "i");
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}


?>
