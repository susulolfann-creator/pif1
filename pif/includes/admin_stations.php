<?php
// Admin Stations page - manage all stations
require_once 'functions/station.php';
require_once 'functions/user.php';

$error = '';
$success = '';

// Handle create station
if (isset($_POST['BUTTON_create'])) {
    $DATA_serialNumber = $_POST['serial_number'] ?? '';
    $DATA_name = $_POST['station_name'] ?? '';
    $DATA_description = $_POST['description'] ?? '';
    $DATA_owner = $_POST['owner'] ?? null;
    
    if (empty($DATA_serialNumber)) {
        $error = 'Bitte Seriennummer eingeben.';
    } else {
        if (empty($DATA_owner)) {
            $DATA_owner = null;
        }
        $result = createStation($DATA_serialNumber, $DATA_name, $DATA_description, $DATA_owner);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Handle update station
if (isset($_POST['BUTTON_update'])) {
    $DATA_serialNumber = $_POST['serial_number'] ?? '';
    $DATA_name = $_POST['station_name'] ?? '';
    $DATA_description = $_POST['description'] ?? '';
    
    $result = updateStation($DATA_serialNumber, $DATA_name, $DATA_description);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle change owner
if (isset($_POST['BUTTON_owner'])) {
    $DATA_serialNumber = $_POST['serial_number'] ?? '';
    $DATA_newOwner = $_POST['new_owner'] ?? null;
    
    if (empty($DATA_newOwner)) {
        $DATA_newOwner = null;
    }
    
    $result = changeStationOwner($DATA_serialNumber, $DATA_newOwner);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle delete station
if (isset($_POST['BUTTON_delete'])) {
    $DATA_serialNumber = $_POST['serial_number'] ?? '';
    
    $result = deleteStation($DATA_serialNumber);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get all stations and users
$allStations = getAllStations();
$allUsers = getAllUsers();
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2><i class="bi bi-hdd-network-fill"></i> Stationenverwaltung</h2>
        <p class="text-muted">Verwalten Sie alle Stationen</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i class="bi bi-plus-circle"></i> Station erstellen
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
        <i class="bi bi-table"></i> Alle Stationen (<?php echo count($allStations); ?>)
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Seriennummer</th>
                        <th>Name</th>
                        <th>Beschreibung</th>
                        <th>Besitzer</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allStations as $station): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td><?php echo !empty($station['name']) ? htmlspecialchars($station['name'], ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Kein Name</em>'; ?></td>
                        <td><?php echo !empty($station['description']) ? htmlspecialchars($station['description'], ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Keine Beschreibung</em>'; ?></td>
                        <td>
                            <?php if (!empty($station['fk_user_owns'])): ?>
                                <span class="badge bg-success"><?php echo htmlspecialchars($station['fk_user_owns'], ENT_QUOTES, 'UTF-8'); ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Nicht zugewiesen</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#ownerModal<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <i class="bi bi-person"></i>
                                </button>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="serial_number" value="<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <button type="submit" name="BUTTON_delete" class="btn btn-sm btn-danger confirm-delete" 
                                            data-confirm-message="Station <?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?> wirklich löschen?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Station bearbeiten</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="serial_number" value="<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Seriennummer</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" disabled>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="name_<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="name_<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                   name="station_name" value="<?php echo htmlspecialchars($station['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="desc_<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Beschreibung</label>
                                            <textarea class="form-control" id="desc_<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                      name="description" rows="3"><?php echo htmlspecialchars($station['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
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
                    
                    <!-- Owner Modal -->
                    <div class="modal fade" id="ownerModal<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Besitzer ändern</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <input type="hidden" name="serial_number" value="<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                                        
                                        <p>Aktueller Besitzer: 
                                            <?php if (!empty($station['fk_user_owns'])): ?>
                                                <strong><?php echo htmlspecialchars($station['fk_user_owns'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                            <?php else: ?>
                                                <em>Nicht zugewiesen</em>
                                            <?php endif; ?>
                                        </p>
                                        
                                        <div class="mb-3">
                                            <label for="owner_<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" class="form-label">Neuer Besitzer</label>
                                            <select class="form-select" id="owner_<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" name="new_owner">
                                                <option value="">Nicht zugewiesen</option>
                                                <?php foreach ($allUsers as $user): ?>
                                                <option value="<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>"
                                                        <?php echo $station['fk_user_owns'] == $user['pk_username'] ? 'selected' : ''; ?>>
                                                    <?php echo htmlspecialchars($user['pk_username'] . ' (' . $user['firstName'] . ' ' . $user['lastName'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                                        <button type="submit" name="BUTTON_owner" class="btn btn-primary">Ändern</button>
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

<!-- Create Station Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Neue Station erstellen</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="newSerial_id" class="form-label">Seriennummer</label>
                        <input type="text" class="form-control" id="newSerial_id" name="serial_number" required 
                               pattern="[A-Z]{2}-\d{4}" placeholder="z.B. SN-1001" onchange="validateSerialNumber(this)">
                        <div class="form-text">Format: XX-9999 (z.B. SN-1001)</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="newName_id" class="form-label">Name (optional)</label>
                        <input type="text" class="form-control" id="newName_id" name="station_name">
                    </div>
                    
                    <div class="mb-3">
                        <label for="newDesc_id" class="form-label">Beschreibung (optional)</label>
                        <textarea class="form-control" id="newDesc_id" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="newOwner_id" class="form-label">Besitzer (optional)</label>
                        <select class="form-select" id="newOwner_id" name="owner">
                            <option value="">Nicht zugewiesen</option>
                            <?php foreach ($allUsers as $user): ?>
                            <option value="<?php echo htmlspecialchars($user['pk_username'], ENT_QUOTES, 'UTF-8'); ?>">
                                <?php echo htmlspecialchars($user['pk_username'] . ' (' . $user['firstName'] . ' ' . $user['lastName'] . ')', ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                            <?php endforeach; ?>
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
