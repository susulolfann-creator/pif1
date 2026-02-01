<?php
// Collections page
require_once 'functions/collection.php';
require_once 'functions/station.php';
require_once 'functions/friend.php';

$username = $_SESSION['loggedin'] ?? '';
$error = '';
$success = '';

// Handle create collection
if (isset($_POST['BUTTON_create'])) {
    $DATA_name = $_POST['collection_name'] ?? '';
    $DATA_desc = $_POST['description'] ?? '';
    $DATA_station = $_POST['station'] ?? '';
    $DATA_start = $_POST['start_date'] ?? '';
    $DATA_end = $_POST['end_date'] ?? '';
    
    if (empty($DATA_name) || empty($DATA_station) || empty($DATA_start) || empty($DATA_end)) {
        $error = 'Bitte alle Felder ausfüllen.';
    } else {
        $result = createCollection($username, $DATA_name, $DATA_desc, $DATA_station, $DATA_start, $DATA_end);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Handle rename
if (isset($_POST['BUTTON_rename'])) {
    $result = renameCollection($_POST['collection_id'], $_POST['new_name'], $_POST['new_description'], $username);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle delete
if (isset($_POST['BUTTON_delete'])) {
    $result = deleteCollection($_POST['collection_id'], $username);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle share
if (isset($_POST['BUTTON_share'])) {
    $result = shareCollection($_POST['collection_id'], $_POST['friend_username'], $username);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle unshare
if (isset($_POST['BUTTON_unshare'])) {
    $result = unshareCollection($_POST['collection_id'], $_POST['friend_username'], $username);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get data
$userCollections = getUserCollections($username);
$sharedCollections = getSharedCollections($username);
$userStations = getUserStations($username);
$friends = getFriends($username);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2>Sammlungen</h2>
        <p class="text-muted">Verwalten und teilen Sie Ihre Messdaten-Sammlungen</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bi bi-plus-circle"></i> Sammlung erstellen
        </button>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger auto-dismiss"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success auto-dismiss"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<!-- My Collections -->
<h4 class="mb-3"><i class="bi bi-folder"></i> Meine Sammlungen</h4>

<?php if (empty($userCollections)): ?>
    <div class="card mb-4">
        <div class="card-body text-center py-4">
            <i class="bi bi-folder" style="font-size: 3rem; color: var(--primary);"></i>
            <h5 class="mt-3">Noch keine Sammlungen</h5>
            <p>Erstellen Sie eine Sammlung aus Ihren Messdaten.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
                <i class="bi bi-plus-circle"></i> Jetzt erstellen
            </button>
        </div>
    </div>
<?php else: ?>
    <div class="row mb-4">
        <?php foreach ($userCollections as $collection): ?>
        <?php 
            $measurementCount = countCollectionMeasurements($collection['pk_collection']);
            $sharedWith = getCollectionSharedWith($collection['pk_collection']);
        ?>
        <div class="col-md-6 mb-3">
            <div class="card collection-card">
                <div class="card-header">
                    <strong><?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <span class="badge bg-info float-end"><?php echo $measurementCount; ?> Messungen</span>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <?php echo !empty($collection['description']) ? htmlspecialchars($collection['description'], ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Keine Beschreibung</em>'; ?>
                    </p>
                    
                    <?php if (!empty($sharedWith)): ?>
                    <p class="mb-2">
                        <small><strong>Geteilt mit:</strong> 
                        <?php foreach ($sharedWith as $username): ?>
                            <span class="badge bg-success"><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></span>
                        <?php endforeach; ?>
                        </small>
                    </p>
                    <?php endif; ?>
                    
                    <div class="action-buttons mt-3">
                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $collection['pk_collection']; ?>">
                            <i class="bi bi-eye"></i> Anzeigen
                        </button>
                        <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $collection['pk_collection']; ?>">
                            <i class="bi bi-pencil"></i> Bearbeiten
                        </button>
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#shareModal<?php echo $collection['pk_collection']; ?>">
                            <i class="bi bi-share"></i> Teilen
                        </button>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="collection_id" value="<?php echo $collection['pk_collection']; ?>">
                            <button type="submit" name="BUTTON_delete" class="btn btn-sm btn-danger confirm-delete" 
                                    data-confirm-message="Sammlung wirklich löschen?">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- View Modal -->
        <div class="modal fade" id="viewModal<?php echo $collection['pk_collection']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?php $measurements = getCollectionMeasurements($collection['pk_collection']); ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Zeit</th>
                                        <th>Temp.</th>
                                        <th>Feucht.</th>
                                        <th>Druck</th>
                                        <th>Licht</th>
                                        <th>Gas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($measurements as $m): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($m['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo number_format($m['temperature'], 1); ?>°C</td>
                                        <td><?php echo number_format($m['humidity'], 1); ?>%</td>
                                        <td><?php echo number_format($m['pressure'], 0); ?></td>
                                        <td><?php echo number_format($m['light'], 0); ?></td>
                                        <td><?php echo number_format($m['gas'], 0); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schließen</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Modal -->
        <div class="modal fade" id="editModal<?php echo $collection['pk_collection']; ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="post">
                        <div class="modal-header">
                            <h5 class="modal-title">Sammlung bearbeiten</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="collection_id" value="<?php echo $collection['pk_collection']; ?>">
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="new_name" value="<?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Beschreibung</label>
                                <textarea class="form-control" name="new_description" rows="3"><?php echo htmlspecialchars($collection['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                            <button type="submit" name="BUTTON_rename" class="btn btn-primary">Speichern</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Share Modal -->
        <div class="modal fade" id="shareModal<?php echo $collection['pk_collection']; ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Sammlung teilen</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?php if (empty($friends)): ?>
                            <div class="alert alert-info">
                                Sie haben noch keine Freunde. <a href="index.php?page=friends">Jetzt Freunde hinzufügen</a>
                            </div>
                        <?php else: ?>
                            <p>Wählen Sie einen Freund aus, um die Sammlung zu teilen:</p>
                            <?php foreach ($friends as $friend): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded">
                                <span><?php echo htmlspecialchars($friend['firstName'] . ' ' . $friend['lastName'], ENT_QUOTES, 'UTF-8'); ?> 
                                      <small class="text-muted">(@<?php echo htmlspecialchars($friend['pk_username'], ENT_QUOTES, 'UTF-8'); ?>)</small>
                                </span>
                                <?php if (in_array($friend['pk_username'], $sharedWith)): ?>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="collection_id" value="<?php echo $collection['pk_collection']; ?>">
                                        <input type="hidden" name="friend_username" value="<?php echo htmlspecialchars($friend['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <button type="submit" name="BUTTON_unshare" class="btn btn-sm btn-danger">
                                            <i class="bi bi-x-circle"></i> Nicht mehr teilen
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <form method="post" style="display: inline;">
                                        <input type="hidden" name="collection_id" value="<?php echo $collection['pk_collection']; ?>">
                                        <input type="hidden" name="friend_username" value="<?php echo htmlspecialchars($friend['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                        <button type="submit" name="BUTTON_share" class="btn btn-sm btn-primary">
                                            <i class="bi bi-share"></i> Teilen
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schließen</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Shared with me -->
<h4 class="mb-3 mt-4"><i class="bi bi-people"></i> Mit mir geteilt</h4>

<?php if (empty($sharedCollections)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Keine Sammlungen wurden mit Ihnen geteilt.
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($sharedCollections as $collection): ?>
        <?php $measurementCount = countCollectionMeasurements($collection['pk_collection']); ?>
        <div class="col-md-6 mb-3">
            <div class="card collection-card collection-shared">
                <div class="card-header">
                    <strong><?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                    <span class="badge bg-info float-end"><?php echo $measurementCount; ?> Messungen</span>
                </div>
                <div class="card-body">
                    <p class="mb-2">
                        <?php echo !empty($collection['description']) ? htmlspecialchars($collection['description'], ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Keine Beschreibung</em>'; ?>
                    </p>
                    <p class="mb-2">
                        <small><strong>Von:</strong> <span class="badge bg-primary"><?php echo htmlspecialchars($collection['fk_user_creates'], ENT_QUOTES, 'UTF-8'); ?></span></small>
                    </p>
                    <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#viewSharedModal<?php echo $collection['pk_collection']; ?>">
                        <i class="bi bi-eye"></i> Anzeigen
                    </button>
                </div>
            </div>
        </div>
        
        <!-- View Shared Modal -->
        <div class="modal fade" id="viewSharedModal<?php echo $collection['pk_collection']; ?>" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <?php $measurements = getCollectionMeasurements($collection['pk_collection']); ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead>
                                    <tr>
                                        <th>Zeit</th>
                                        <th>Temp.</th>
                                        <th>Feucht.</th>
                                        <th>Druck</th>
                                        <th>Licht</th>
                                        <th>Gas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($measurements as $m): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($m['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td><?php echo number_format($m['temperature'], 1); ?>°C</td>
                                        <td><?php echo number_format($m['humidity'], 1); ?>%</td>
                                        <td><?php echo number_format($m['pressure'], 0); ?></td>
                                        <td><?php echo number_format($m['light'], 0); ?></td>
                                        <td><?php echo number_format($m['gas'], 0); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Schließen</button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Create Collection Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Neue Sammlung erstellen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if (empty($userStations)): ?>
                        <div class="alert alert-warning">
                            Sie haben noch keine Stationen. <a href="index.php?page=stations">Jetzt registrieren</a>
                        </div>
                    <?php else: ?>
                    <div class="mb-3">
                        <label for="collName_id" class="form-label">Name</label>
                        <input type="text" class="form-control" id="collName_id" name="collection_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="collDesc_id" class="form-label">Beschreibung</label>
                        <textarea class="form-control" id="collDesc_id" name="description" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="collStation_id" class="form-label">Station</label>
                        <select class="form-select" id="collStation_id" name="station" required>
                            <option value="">Auswählen...</option>
                            <?php foreach ($userStations as $station): ?>
                            <option value="<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($station['name'] ?? $station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="collStart_id" class="form-label">Von</label>
                        <input type="datetime-local" class="form-control" id="collStart_id" name="start_date" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="collEnd_id" class="form-label">Bis</label>
                        <input type="datetime-local" class="form-control" id="collEnd_id" name="end_date" required>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    <?php if (!empty($userStations)): ?>
                    <button type="submit" name="BUTTON_create" class="btn btn-primary">Erstellen</button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>
