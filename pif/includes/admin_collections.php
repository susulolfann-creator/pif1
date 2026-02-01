<?php
// Admin Collections page - manage all collections
require_once 'functions/collection.php';
require_once 'functions/user.php';

$error = '';
$success = '';

// Handle rename collection
if (isset($_POST['BUTTON_rename'])) {
    $DATA_collectionId = $_POST['collection_id'] ?? '';
    $DATA_newName = $_POST['new_name'] ?? '';
    $DATA_newDescription = $_POST['new_description'] ?? '';
    
    $result = renameCollection($DATA_collectionId, $DATA_newName, $DATA_newDescription);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Handle delete collection
if (isset($_POST['BUTTON_delete'])) {
    $DATA_collectionId = $_POST['collection_id'] ?? '';
    
    $result = deleteCollection($DATA_collectionId);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get all collections
$allCollections = getAllCollections();
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-folder-fill"></i> Sammlungsverwaltung</h2>
        <p class="text-muted">Verwalten Sie alle Sammlungen</p>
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
        <i class="bi bi-table"></i> Alle Sammlungen (<?php echo count($allCollections); ?>)
    </div>
    <div class="card-body">
        <?php if (empty($allCollections)): ?>
            <div class="alert alert-info">Noch keine Sammlungen vorhanden.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Beschreibung</th>
                        <th>Ersteller</th>
                        <th>Messungen</th>
                        <th>Geteilt mit</th>
                        <th>Aktionen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($allCollections as $collection): ?>
                    <?php 
                        $measurementCount = countCollectionMeasurements($collection['pk_collection']);
                        $sharedWith = getCollectionSharedWith($collection['pk_collection']);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($collection['pk_collection'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><strong><?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td><?php echo !empty($collection['description']) ? htmlspecialchars($collection['description'], ENT_QUOTES, 'UTF-8') : '<em class="text-muted">Keine Beschreibung</em>'; ?></td>
                        <td><span class="badge bg-primary"><?php echo htmlspecialchars($collection['fk_user_creates'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                        <td><span class="badge bg-info"><?php echo $measurementCount; ?></span></td>
                        <td>
                            <?php if (empty($sharedWith)): ?>
                                <em class="text-muted">Nicht geteilt</em>
                            <?php else: ?>
                                <?php foreach ($sharedWith as $username): ?>
                                    <span class="badge bg-success"><?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?></span>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $collection['pk_collection']; ?>">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $collection['pk_collection']; ?>">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="post" style="display: inline;">
                                    <input type="hidden" name="collection_id" value="<?php echo $collection['pk_collection']; ?>">
                                    <button type="submit" name="BUTTON_delete" class="btn btn-sm btn-danger confirm-delete" 
                                            data-confirm-message="Sammlung '<?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?>' wirklich löschen?">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- View Modal -->
                    <div class="modal fade" id="viewModal<?php echo $collection['pk_collection']; ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Messungen in Sammlung: <?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <?php 
                                        $collectionMeasurements = getCollectionMeasurements($collection['pk_collection']);
                                    ?>
                                    <?php if (empty($collectionMeasurements)): ?>
                                        <div class="alert alert-info">Keine Messungen in dieser Sammlung.</div>
                                    <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Zeitstempel</th>
                                                    <th>Temp.</th>
                                                    <th>Feucht.</th>
                                                    <th>Druck</th>
                                                    <th>Licht</th>
                                                    <th>Gas</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($collectionMeasurements as $m): ?>
                                                <tr>
                                                    <td><?php echo htmlspecialchars($m['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td><?php echo number_format($m['temperature'], 1); ?>°C</td>
                                                    <td><?php echo number_format($m['humidity'], 1); ?>%</td>
                                                    <td><?php echo number_format($m['pressure'], 0); ?> hPa</td>
                                                    <td><?php echo number_format($m['light'], 0); ?> lux</td>
                                                    <td><?php echo number_format($m['gas'], 0); ?> ppm</td>
                                                </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <?php endif; ?>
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
                                            <label class="form-label">Ersteller</label>
                                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($collection['fk_user_creates'], ENT_QUOTES, 'UTF-8'); ?>" disabled>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="name_<?php echo $collection['pk_collection']; ?>" class="form-label">Name</label>
                                            <input type="text" class="form-control" id="name_<?php echo $collection['pk_collection']; ?>" 
                                                   name="new_name" value="<?php echo htmlspecialchars($collection['name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="desc_<?php echo $collection['pk_collection']; ?>" class="form-label">Beschreibung</label>
                                            <textarea class="form-control" id="desc_<?php echo $collection['pk_collection']; ?>" 
                                                      name="new_description" rows="3"><?php echo htmlspecialchars($collection['description'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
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
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="alert alert-info mt-4">
    <i class="bi bi-info-circle"></i> <strong>Hinweis:</strong> Admins können alle Sammlungen bearbeiten und löschen, 
    aber nur von ihnen selbst erstellte Sammlungen teilen.
</div>
