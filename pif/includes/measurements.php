<?php
// Measurements page
require_once 'functions/station.php';
require_once 'functions/measurement.php';

$username = $_SESSION['loggedin'] ?? '';
$userStations = getUserStations($username);
$measurements = [];
$selectedStation = $_POST['station'] ?? $_GET['station'] ?? '';
$startDate = $_POST['start_date'] ?? '';
$endDate = $_POST['end_date'] ?? '';

// Load measurements if station selected
if (!empty($selectedStation)) {
    if (!empty($startDate) && !empty($endDate)) {
        $measurements = getMeasurements($selectedStation, $startDate, $endDate);
    } else {
        $measurements = getLatestMeasurements($selectedStation, 50);
    }
}
?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Messungen</h2>
        <p class="text-muted">Anzeige der Messdaten Ihrer Stationen</p>
    </div>
</div>

<?php if (empty($userStations)): ?>
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> Sie haben noch keine Stationen registriert.
        <a href="index.php?page=stations">Jetzt registrieren</a>
    </div>
<?php else: ?>

<div class="card mb-4">
    <div class="card-header"><i class="bi bi-filter"></i> Filter</div>
    <div class="card-body">
        <form method="post" action="index.php?page=measurements">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="station_id" class="form-label">Station</label>
                    <select class="form-select" id="station_id" name="station" required onchange="this.form.submit()">
                        <option value="">Station auswählen...</option>
                        <?php foreach ($userStations as $station): ?>
                        <option value="<?php echo htmlspecialchars($station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>" 
                                <?php echo $selectedStation == $station['pk_serialNumber'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($station['name'] ?? $station['pk_serialNumber'], ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php if (!empty($selectedStation)): ?>
                <div class="col-md-3 mb-3">
                    <label for="startDate_id" class="form-label">Von</label>
                    <input type="datetime-local" class="form-control" id="startDate_id" name="start_date" value="<?php echo htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <div class="col-md-3 mb-3">
                    <label for="endDate_id" class="form-label">Bis</label>
                    <input type="datetime-local" class="form-control" id="endDate_id" name="end_date" value="<?php echo htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                
                <div class="col-md-2 mb-3">
                    <label class="form-label">&nbsp;</label>
                    <button type="submit" name="BUTTON_load" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Laden
                    </button>
                </div>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($measurements)): ?>
<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Messdaten (<?php echo count($measurements); ?> Einträge)
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover compact-table">
                <thead>
                    <tr>
                        <th>Zeitstempel</th>
                        <th>Temp. (°C)</th>
                        <th>Feucht. (%)</th>
                        <th>Druck (hPa)</th>
                        <th>Licht (lux)</th>
                        <th>Gas (ppm)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($measurements as $m): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($m['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo number_format($m['temperature'], 2); ?></td>
                        <td><?php echo number_format($m['humidity'], 2); ?></td>
                        <td><?php echo number_format($m['pressure'], 2); ?></td>
                        <td><?php echo number_format($m['light'], 2); ?></td>
                        <td><?php echo number_format($m['gas'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php elseif (!empty($selectedStation)): ?>
<div class="alert alert-info">Keine Messungen gefunden.</div>
<?php endif; ?>

<?php endif; ?>
