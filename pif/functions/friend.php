<?php
// Friend management functions

// Get all friends of a user
function getFriends($username) {
    $query = "SELECT u.pk_username, u.firstName, u.lastName, u.email 
              FROM isfriend f 
              INNER JOIN user u ON f.pkfk_user_friend = u.pk_username 
              WHERE f.pkfk_user_user = ? 
              ORDER BY u.firstName, u.lastName";
    $result = executeQuery($query, [$username], "s");
    
    $friends = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $friends[] = $row;
        }
    }
    return $friends;
}

// Check if two users are friends
function areFriends($user1, $user2) {
    $query = "SELECT * FROM isfriend WHERE pkfk_user_user = ? AND pkfk_user_friend = ?";
    $result = executeQuery($query, [$user1, $user2], "ss");
    
    return mysqli_num_rows($result) > 0;
}

// Add friend (creates bidirectional friendship)
function addFriend($username, $friendUsername) {
    // Check if trying to add yourself
    if ($username == $friendUsername) {
        return ['success' => false, 'message' => 'Sie können sich nicht selbst als Freund hinzufügen'];
    }
    
    // Check if friend exists
    $friendData = getUserData($friendUsername);
    if (!$friendData) {
        return ['success' => false, 'message' => 'Benutzer nicht gefunden'];
    }
    
    // Check if already friends
    if (areFriends($username, $friendUsername)) {
        return ['success' => false, 'message' => 'Bereits befreundet'];
    }
    
    $dbc = getDatabaseConnection();
    
    // Add friendship from user to friend
    $query = "INSERT INTO isfriend (pkfk_user_user, pkfk_user_friend) VALUES (?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $friendUsername);
    
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Hinzufügen fehlgeschlagen'];
    }
    mysqli_stmt_close($stmt);
    
    // Add friendship from friend to user (bidirectional)
    $query = "INSERT INTO isfriend (pkfk_user_user, pkfk_user_friend) VALUES (?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $friendUsername, $username);
    
    if (!mysqli_stmt_execute($stmt)) {
        // Rollback first insert
        $rollbackQuery = "DELETE FROM isfriend WHERE pkfk_user_user = ? AND pkfk_user_friend = ?";
        $rollbackStmt = mysqli_prepare($dbc, $rollbackQuery);
        mysqli_stmt_bind_param($rollbackStmt, "ss", $username, $friendUsername);
        mysqli_stmt_execute($rollbackStmt);
        mysqli_stmt_close($rollbackStmt);
        
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Hinzufügen fehlgeschlagen'];
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return ['success' => true, 'message' => 'Freund hinzugefügt'];
}

// Remove friend (removes bidirectional friendship and unshares collections)
function removeFriend($username, $friendUsername) {
    if (!areFriends($username, $friendUsername)) {
        return ['success' => false, 'message' => 'Keine Freundschaft vorhanden'];
    }
    
    $dbc = getDatabaseConnection();
    
    // Remove all shared collections between these users (direct SQL, no function call)
    $query = "DELETE ha FROM hasaccess ha 
              INNER JOIN collection c ON ha.pkfk_collection = c.pk_collection 
              WHERE c.fk_user_creates = ? AND ha.pkfk_user = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $friendUsername);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    $query = "DELETE ha FROM hasaccess ha 
              INNER JOIN collection c ON ha.pkfk_collection = c.pk_collection 
              WHERE c.fk_user_creates = ? AND ha.pkfk_user = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $friendUsername, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Remove friendship from user to friend
    $query = "DELETE FROM isfriend WHERE pkfk_user_user = ? AND pkfk_user_friend = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $username, $friendUsername);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Remove friendship from friend to user
    $query = "DELETE FROM isfriend WHERE pkfk_user_user = ? AND pkfk_user_friend = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "ss", $friendUsername, $username);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    mysqli_close($dbc);
    
    return ['success' => true, 'message' => 'Freundschaft beendet'];
}

// Search users by username or name (excluding self and current friends)
function searchUsers($searchTerm, $currentUsername) {
    $searchPattern = '%' . $searchTerm . '%';
    
    $query = "SELECT pk_username, firstName, lastName, email 
              FROM user 
              WHERE pk_username != ? 
              AND (pk_username LIKE ? OR firstName LIKE ? OR lastName LIKE ?) 
              AND pk_username NOT IN (
                  SELECT pkfk_user_friend FROM isfriend WHERE pkfk_user_user = ?
              )
              ORDER BY pk_username 
              LIMIT 20";
    
    $dbc = getDatabaseConnection();
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "sssss", $currentUsername, $searchPattern, $searchPattern, $searchPattern, $currentUsername);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $users = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return $users;
}

// Count friends
function countFriends($username) {
    $query = "SELECT COUNT(*) as total FROM isfriend WHERE pkfk_user_user = ?";
    $result = executeQuery($query, [$username], "s");
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}

// Get friend requests (for future friend request system)
function getFriendRequests($username) {
    // This is prepared for a future friend request system
    // Currently returns empty array as the simple system auto-accepts
    return [];
}

// Send friend request (for future implementation)
function sendFriendRequest($fromUsername, $toUsername) {
    // For now, this directly adds as friend (simple system)
    return addFriend($fromUsername, $toUsername);
}

// Accept friend request (for future implementation)
function acceptFriendRequest($username, $requesterUsername) {
    // For now, this is the same as add friend
    return addFriend($username, $requesterUsername);
}

// Reject friend request (for future implementation)
function rejectFriendRequest($username, $requesterUsername) {
    // Future implementation
    return ['success' => false, 'message' => 'Nicht implementiert'];
}
?>
