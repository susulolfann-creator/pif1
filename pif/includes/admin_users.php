<?php
// Admin Users page - manage all users
require_once 'functions/user.php';

$error = '';
$success = '';

// Handle create user
if (isset($_POST['BUTTON_create'])) {
    $DATA_username = $_POST['username'] ?? '';
    $DATA_firstname = $_POST['firstname'] ?? '';
    $DATA_lastname = $_POST['lastname'] ?? '';
    $DATA_email = $_POST['email'] ?? '';
    $DATA_password = $_POST['password'] ?? '';
    $DATA_role = $_POST['role'] ?? 'User';
    
    if (empty($DATA_username) || empty($DATA_firstname) || empty($DATA_lastname) || empty($DATA_email) || empty($DATA_password)) {
        $error = 'Bitte alle Felder ausfüllen.';
    } elseif (strlen($DATA_password) < 6) {
        $error = 'Passwort muss mindestens 6 Zeichen lang sein.';
    } else {
        $result = createUser($DATA_username, $DATA_firstname, $DATA_lastname, $DATA_password, $DATA_email, $DATA_role);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Handle update user
if (isset($_POST['BUTTON_update'])) {
    $DATA_username = $_POST['username'] ?? '';
    $DATA_firstname = $_POST['firstname'] ?? '';
    $DATA_lastname = $_POST['lastname'] ?? '';
    $DATA_email = $_POST['email'] ?? '';
    $DATA_newPassword = $_POST['new_password'] ?? '';
    
    $result = updateUserProfile($DATA_username, $DATA_firstname, $DATA_lastname, $DATA_email, !empty($DATA_newPassword) ? $DATA_newPassword : null);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle change role
if (isset($_POST['BUTTON_role'])) {
    $DATA_username = $_POST['username'] ?? '';
    $DATA_newRole = $_POST['new_role'] ?? '';
    
    $result = changeUserRole($DATA_username, $DATA_newRole);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle delete user
if (isset($_POST['BUTTON_delete'])) {
    $DATA_username = $_POST['username'] ?? '';
    
    $result = deleteUser($DATA_username);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get all users
$allUsers = getAllUsers();
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="bi bi-people-fill"></i> Benutzerverwaltung</h2>
        <p class="text-muted">Verwalten Sie alle Benutzerkonten</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bi bi-person-plus"></i> Benutzer erstellen
        </button>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger auto-dismiss"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success auto-dismiss"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Alle Benutzer (<?php echo count($allUsers); ?>)
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Benutzername</th>
                        <th>Name</th>
                        <th>E-Mail</th>
                        <th>Rolle</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allUsers as $user): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['firstName'] . ' ' . $user['lastName'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="badge <?php echo $user['role'] == 'Admin' ? 'badge-admin' : 'badge-user'; ?>">
                                <?php echo htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#roleModal<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="bi bi-shield"></i>
                                </button>
                                <?php if ($user['pk_username'] != $_SESSION['loggedin']): ?>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit" name="BUTTON_delete" class="btn btn-sm btn-danger confirm-delete" 
                                            data-confirm-message="Benutzer <?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?> wirklich löschen?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Benutzer bearbeiten</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Benutzername</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" disabled>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="fname_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Vorname</label>
                                            <input type="text" class="form-control" id="fname_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                   name="firstname" value="<?php echo htmlspecialchars($user['firstName'], ENT_QUOTES, 'UTF-8'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="lname_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Nachname</label>
                                            <input type="text" class="form-control" id="lname_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                   name="lastname" value="<?php echo htmlspecialchars($user['lastName'], ENT_QUOTES, 'UTF-8'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="email_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">E-Mail</label>
                                            <input type="email" class="form-control" id="email_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                   name="email" value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="newpw_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Neues Passwort (optional)</label>
                                            <input type="password" class="form-control" id="newpw_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                   name="new_password" minlength="6">
                                            <div class="form-text">Leer lassen um Passwort nicht zu ändern</div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                                        <button type="submit" name="BUTTON_update" class="btn btn-primary">Speichern</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Role Modal -->
                    <div class="modal fade" id="roleModal<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Rolle ändern</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                        
                                        <p>Aktuelle Rolle von <strong><?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?></strong>: 
                                           <span class="badge <?php echo $user['role'] == 'Admin' ? 'badge-admin' : 'badge-user'; ?>">
                                               <?php echo htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8'); ?>
                                           </span>
                                        </p>
                                        
                                        <div class="mb-3">
                                            <label for="role_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Neue Rolle</label>
                                            <select class="form-select" id="role_<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>" name="new_role" required>
                                                <option value="User" <?php echo $user['role'] == 'User' ? 'selected' : ''; ?>>User</option>
                                                <option value="Admin" <?php echo $user['role'] == 'Admin' ? 'selected' : ''; ?>>Admin</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                                        <button type="submit" name="BUTTON_role" class="btn btn-primary">Ändern</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create User Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Neuen Benutzer erstellen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="newUsername_id" class="form-label">Benutzername</label>
                        <input type="text" class="form-control" id="newUsername_id" name="username" required 
                               pattern="[a-zA-Z0-9_]{3,50}" onchange="validateUsername(this)">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="newFirstname_id" class="form-label">Vorname</label>
                            <input type="text" class="form-control" id="newFirstname_id" name="firstname" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="newLastname_id" class="form-label">Nachname</label>
                            <input type="text" class="form-control" id="newLastname_id" name="lastname" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="newEmail_id" class="form-label">E-Mail</label>
                        <input type="email" class="form-control" id="newEmail_id" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="newPassword_id" class="form-label">Passwort</label>
                        <input type="password" class="form-control" id="newPassword_id" name="password" required minlength="6">
                    </div>
                    
                    <div class="mb-3">
                        <label for="newRole_id" class="form-label">Rolle</label>
                        <select class="form-select" id="newRole_id" name="role" required>
                            <option value="User">User</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    <button type="submit" name="BUTTON_create" class="btn btn-primary">Erstellen</button>
                </div>
            </form>
        </div>
    </div>
</div>
