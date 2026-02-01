<?php
// Admin Measurements page - view and delete all measurements
require_once 'functions/measurement.php';
require_once 'functions/station.php';

$error = '';
$success = '';

// Handle delete measurement
if (isset($_POST['BUTTON_delete'])) {
    $DATA_measurementId = $_POST['measurement_id'] ?? '';
    
    $result = deleteMeasurement($DATA_measurementId);
    if ($result['success']) {
        $success = $result['message'];
    } else {
        $error = $result['message'];
    }
}

// Get filter parameters
$startDate = $_POST['start_date'] ?? '';
$endDate = $_POST['end_date'] ?? '';
$limit = 100;

// Load measurements
if (isset($_POST['BUTTON_load']) && !empty($startDate) && !empty($endDate)) {
    $measurements = getAllMeasurements($startDate, $endDate, $limit);
} else {
    $measurements = getAllMeasurements(null, null, $limit);
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h2><i class="bi bi-graph-up-arrow"></i> Messungsverwaltung</h2>
        <p class="text-muted">Verwalten Sie alle Messungen aller Stationen</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger auto-dismiss"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="alert alert-success auto-dismiss"><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-filter"></i> Filter</div>
    <div class="card-body">
        <form method="post">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label for="startDate_id" class="form-label">Von</label>
                    <input type="datetime-local" class="form-control" id="startDate_id" name="start_date" value="<?php echo $startDate; ?>">
                </div>
                
                <div class="col-md-5 mb-3">
                    <label for="endDate_id" class="form-label">Bis</label>
                    <input type="datetime-local" class="form-control" id="endDate_id" name="end_date" value="<?php echo $endDate; ?>">
                </div>
                
                <div class="col-md-2 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" name="BUTTON_load" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Laden
                    </button>
                </div>
            </div>
            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle"></i> Es werden maximal <?php echo $limit; ?> Messungen angezeigt.
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Messungen (<?php echo count($measurements); ?> von max. <?php echo $limit; ?>)
    </div>
    <div class="card-body">
        <?php if (empty($measurements)): ?>
            <div class="alert alert-info">Keine Messungen gefunden.</div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped table-hover compact-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Zeitstempel</th>
                        <th>Station</th>
                        <th>Temp. (°C)</th>
                        <th>Feucht. (%)</th>
                        <th>Druck (hPa)</th>
                        <th>Licht (lux)</th>
                        <th>Gas (ppm)</th>
                        <th>Aktion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($measurements as $m): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($m['pk_measurement'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($m['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($m['fk_station_records'], ENT_QUOTES, 'UTF-8'); ?></strong>
                            <?php if (!empty($m['station_name'])): ?>
                                <br><small class="text-muted"><?php echo htmlspecialchars($m['station_name'], ENT_QUOTES, 'UTF-8'); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo number_format($m['temperature'], 2); ?></td>
                        <td><?php echo number_format($m['humidity'], 2); ?></td>
                        <td><?php echo number_format($m['pressure'], 2); ?></td>
                        <td><?php echo number_format($m['light'], 2); ?></td>
                        <td><?php echo number_format($m['gas'], 2); ?></td>
                        <td>
                            <form method="post" style="display: inline;">
                                <input type="hidden" name="measurement_id" value="<?php echo htmlspecialchars($m['pk_measurement'], ENT_QUOTES, 'UTF-8'); ?>">
                                <button type="submit" name="BUTTON_delete" class="btn btn-sm btn-danger confirm-delete" 
                                        data-confirm-message="Messung wirklich löschen?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
