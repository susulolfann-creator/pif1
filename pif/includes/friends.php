<?php
// Friends page
require_once 'functions/friend.php';
require_once 'functions/user.php';

$username = $_SESSION['loggedin'] ?? '';
$error = '';
$success = '';

// Handle add friend
if (isset($_POST['BUTTON_add'])) {
    $DATA_friendUsername = $_POST['friend_username'] ?? '';
    $result = addFriend($username, $DATA_friendUsername);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle remove friend
if (isset($_POST['BUTTON_remove'])) {
    $DATA_friendUsername = $_POST['friend_username'] ?? '';
    $result = removeFriend($username, $DATA_friendUsername);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

$friends = getFriends($username);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2>Freunde</h2>
        <p class="text-muted">Verwalten Sie Ihre Freundesliste</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-person-plus"></i> Freund hinzufügen
        </button>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger auto-dismiss"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success auto-dismiss"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (empty($friends)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-people" style="font-size: 4rem; color: var(--primary);"></i>
            <h4 class="mt-3">Noch keine Freunde</h4>
            <p>Fügen Sie Freunde hinzu, um Sammlungen zu teilen.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-person-plus"></i> Freund hinzufügen
            </button>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="card-header"><i class="bi bi-people"></i> Meine Freunde (<?php echo count($friends); ?>)</div>
        <div class="card-body p-0">
            <?php foreach ($friends as $friend): ?>
            <div class="friend-item">
                <div>
                    <div class="friend-name"><?php echo htmlspecialchars($friend['firstName'] . ' ' . $friend['lastName'], ENT_QUOTES, 'UTF-8'); ?></div>
                    <div class="friend-username">@<?php echo htmlspecialchars($friend['pk_username'], ENT_QUOTES, 'UTF-8'); ?></div>
                </div>
                <form method="post" style="display: inline;">
                    <input type="hidden" name="friend_username" value="<?php echo htmlspecialchars($friend['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                    <button type="submit" name="BUTTON_remove" class="btn btn-sm btn-danger confirm-delete" 
                            data-confirm-message="Freundschaft mit <?php echo htmlspecialchars($friend['firstName'], ENT_QUOTES, 'UTF-8'); ?> beenden?">
                        <i class="bi bi-person-dash"></i> Entfernen
                    </button>
                </form>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Add Friend Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Freund hinzufügen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="friendUsername_id" class="form-label">Benutzername</label>
                        <input type="text" class="form-control" id="friendUsername_id" name="friend_username" required>
                        <div class="form-text">Geben Sie den Benutzernamen Ihres Freundes ein.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    <button type="submit" name="BUTTON_add" class="btn btn-primary">Hinzufügen</button>
                </div>
            </form>
        </div>
    </div>
</div>
