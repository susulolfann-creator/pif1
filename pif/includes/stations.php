<?php
// Stations page - manage user's stations
require_once 'functions/station.php';

$username = $_SESSION['loggedin'] ?? '';
$error = '';
$success = '';

// Handle station registration
if (isset($_POST['BUTTON_register'])) {
    $DATA_serialNumber = $_POST['serial_number'] ?? '';
    
    if (empty($DATA_serialNumber)) {
        $error = 'Bitte Seriennummer eingeben.';
    } else {
        $result = registerStation($DATA_serialNumber, $username);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            $error = $result['message'];
        }
    }
}

// Handle station update
if (isset($_POST['BUTTON_update'])) {
    $DATA_serialNumber = $_POST['serial_number'] ?? '';
    $DATA_name = $_POST['station_name'] ?? '';
    $DATA_description = $_POST['description'] ?? '';
    
    $result = updateStation($DATA_serialNumber, $DATA_name, $DATA_description, $username);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get user's stations
$userStations = getUserStations($username);
?>

<div class="row mb-4">
    <div class="col-md-8">
        <h2>Meine Stationen</h2>
        <p class="text-muted">Verwalten Sie Ihre registrierten Stationen</p>
    </div>
    <div class="col-md-4 text-end">
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="bi bi-plus-circle"></i> Station registrieren
        </button>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger auto-dismiss"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success auto-dismiss"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (empty($userStations)): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="bi bi-hdd-network" style="font-size: 4rem; color: var(--primary);"></i>
            <h4 class="mt-3">Noch keine Stationen</h4>
            <p>Registrieren Sie Ihre erste Station mit der Seriennummer.</p>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#registerModal">
                <i class="bi bi-plus-circle"></i> Jetzt registrieren
            </button>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach ($userStations as $station): ?>
        <div class="col-md-6 mb-3">
            <div class="card station-card">
                <div class="card-header">
                    <strong><?php echo htmlspecialchars($station['name'] ?? $station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>Seriennummer:</strong> <?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?></p>
                    <p class="mb-3">
                        <?php echo !empty($station['description']) ? htmlspecialchars($station['description'], ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Keine Beschreibung</em>'; ?>
                    </p>
                    <div class="action-buttons">
                        <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#editModal<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>">
                            <i class="bi bi-pencil"></i> Bearbeiten
                        </button>
                        <a href="index.php?page=measurements&station=<?php echo urlencode($station['pk_serialNumber']); ?>" class="btn btn-sm btn-primary">
                            <i class="bi bi-graph-up"></i> Messungen
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Edit Modal for each station -->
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
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Register Station Modal -->
<div class="modal fade" id="registerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Station registrieren</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="serialNumber_id" class="form-label">Seriennummer</label>
                        <input type="text" class="form-control" id="serialNumber_id" name="serial_number" 
                               required pattern="[A-Z]{2}-\d{4}" placeholder="z.B. SN-1001" onchange="validateSerialNumber(this)">
                        <div class="form-text">Format: XX-9999 (z.B. SN-1001)</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Abbrechen</button>
                    <button type="submit" name="BUTTON_register" class="btn btn-primary">Registrieren</button>
                </div>
            </form>
        </div>
    </div>
</div>
