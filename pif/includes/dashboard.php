<?php
// Dashboard - main page after login with charts
require_once 'functions/station.php';
require_once 'functions/measurement.php';
require_once 'functions/collection.php';
require_once 'functions/friend.php';

$username = $_SESSION['loggedin'] ?? '';
$userStations = getUserStations($username);
$recentMeasurements = [];
$chartData = [];

// Get latest measurements and chart data if user has stations
if (!empty($userStations)) {
    $firstStation = $userStations[0]['pk_serialNumber'];
    $recentMeasurements = getLatestMeasurements($firstStation, 5);
    
    // Get last 24 hours of data for charts
    $endDate = date('Y-m-d H:i:s');
    $startDate = date('Y-m-d H:i:s', strtotime('-24 hours'));
    $chartData = getMeasurements($firstStation, $startDate, $endDate);
}

// Get user statistics
$userCollections = getUserCollections($username);
$friends = getFriends($username);
?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Willkommen, <?php echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8'); ?>!</h2>
        <p class="text-muted">Übersicht Ihrer Portable Indoor Feedback Stationen</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-value"><?php echo count($userStations); ?></div>
            <div class="stat-label"><i class="bi bi-hdd-network"></i> Stationen</div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-value"><?php echo count($userCollections); ?></div>
            <div class="stat-label"><i class="bi bi-folder"></i> Sammlungen</div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-value"><?php echo count($friends); ?></div>
            <div class="stat-label"><i class="bi bi-people"></i> Freunde</div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="stat-value">
                <?php 
                if (!empty($recentMeasurements)) {
                    echo number_format($recentMeasurements[0]['temperature'], 1);
                } else {
                    echo '--';
                }
                ?>
            </div>
            <div class="stat-label"><i class="bi bi-thermometer-half"></i> Temperatur °C</div>
        </div>
    </div>
</div>

<?php if (!empty($chartData)): ?>
<!-- Charts Section -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> Temperatur & Luftfeuchtigkeit (24h)</h5>
            </div>
            <div class="card-body">
                <canvas id="tempHumChart"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-speedometer"></i> Luftdruck & Licht (24h)</h5>
            </div>
            <div class="card-body">
                <canvas id="pressureLightChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-cloud"></i> Gas-Werte (24h)</h5>
            </div>
            <div class="card-body">
                <canvas id="gasChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Prepare chart data
const chartLabels = [
    <?php 
    foreach ($chartData as $measurement) {
        echo "'" . date('H:i', strtotime($measurement['timestamp'])) . "',";
    }
    ?>
];

const temperatureData = [<?php foreach ($chartData as $m) { echo $m['temperature'] . ','; } ?>];
const humidityData = [<?php foreach ($chartData as $m) { echo $m['humidity'] . ','; } ?>];
const pressureData = [<?php foreach ($chartData as $m) { echo $m['pressure'] . ','; } ?>];
const lightData = [<?php foreach ($chartData as $m) { echo $m['light'] . ','; } ?>];
const gasData = [<?php foreach ($chartData as $m) { echo $m['gas'] . ','; } ?>];

// Get theme colors
const rootStyles = getComputedStyle(document.documentElement);
const primaryColor = rootStyles.getPropertyValue('--primary').trim();
const secondaryColor = rootStyles.getPropertyValue('--secondary').trim();
const accentColor = rootStyles.getPropertyValue('--accent').trim();

// Chart 1: Temperature & Humidity
const ctx1 = document.getElementById('tempHumChart').getContext('2d');
const tempHumChart = new Chart(ctx1, {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Temperatur (°C)',
            data: temperatureData,
            borderColor: primaryColor,
            backgroundColor: primaryColor + '20',
            yAxisID: 'y',
            tension: 0.4
        }, {
            label: 'Luftfeuchtigkeit (%)',
            data: humidityData,
            borderColor: secondaryColor,
            backgroundColor: secondaryColor + '20',
            yAxisID: 'y1',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Temperatur (°C)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Luftfeuchtigkeit (%)'
                },
                grid: {
                    drawOnChartArea: false,
                }
            }
        }
    }
});

// Chart 2: Pressure & Light
const ctx2 = document.getElementById('pressureLightChart').getContext('2d');
const pressureLightChart = new Chart(ctx2, {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Luftdruck (hPa)',
            data: pressureData,
            borderColor: primaryColor,
            backgroundColor: primaryColor + '20',
            yAxisID: 'y',
            tension: 0.4
        }, {
            label: 'Licht (lux)',
            data: lightData,
            borderColor: accentColor,
            backgroundColor: accentColor + '20',
            yAxisID: 'y1',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Luftdruck (hPa)'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Licht (lux)'
                },
                grid: {
                    drawOnChartArea: false,
                }
            }
        }
    }
});

// Chart 3: Gas
const ctx3 = document.getElementById('gasChart').getContext('2d');
const gasChart = new Chart(ctx3, {
    type: 'line',
    data: {
        labels: chartLabels,
        datasets: [{
            label: 'Gas (ppm)',
            data: gasData,
            borderColor: secondaryColor,
            backgroundColor: secondaryColor + '20',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            y: {
                beginAtZero: false,
                title: {
                    display: true,
                    text: 'Gas (ppm)'
                }
            }
        }
    }
});
</script>
<?php endif; ?>

<!-- Recent Measurements -->
<?php if (!empty($recentMeasurements)): ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Letzte Messungen - <?php echo htmlspecialchars($userStations[0]['name'] ?? $firstStation, ENT_QUOTES, 'UTF-8'); ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover compact-table">
                        <thead>
                            <tr>
                                <th>Zeitstempel</th>
                                <th>Temperatur (°C)</th>
                                <th>Luftfeuchtigkeit (%)</th>
                                <th>Luftdruck (hPa)</th>
                                <th>Licht (lux)</th>
                                <th>Gas (ppm)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentMeasurements as $measurement): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($measurement['timestamp'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><?php echo number_format($measurement['temperature'], 2); ?></td>
                                <td><?php echo number_format($measurement['humidity'], 2); ?></td>
                                <td><?php echo number_format($measurement['pressure'], 2); ?></td>
                                <td><?php echo number_format($measurement['light'], 2); ?></td>
                                <td><?php echo number_format($measurement['gas'], 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <a href="index.php?page=measurements" class="btn btn-primary mt-3"><i class="bi bi-bar-chart-line"></i> Alle Messungen anzeigen</a>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-hdd-network" style="font-size: 4rem; color: var(--primary);"></i>
                <h4 class="mt-3">Noch keine Stationen registriert</h4>
                <p>Registrieren Sie Ihre erste Station, um Messdaten zu sehen.</p>
                <a href="index.php?page=stations" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Station registrieren</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-hdd-network" style="font-size: 2.5rem; color: var(--primary);"></i>
                <h5 class="mt-3">Stationen verwalten</h5>
                <p>Registrieren und verwalten Sie Ihre Stationen</p>
                <a href="index.php?page=stations" class="btn btn-secondary">Zu den Stationen</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-folder" style="font-size: 2.5rem; color: var(--secondary);"></i>
                <h5 class="mt-3">Sammlungen</h5>
                <p>Erstellen und teilen Sie Sammlungen</p>
                <a href="index.php?page=collections" class="btn btn-secondary">Zu den Sammlungen</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-people" style="font-size: 2.5rem; color: var(--accent);"></i>
                <h5 class="mt-3">Freunde</h5>
                <p>Verwalten Sie Ihre Freundesliste</p>
                <a href="index.php?page=friends" class="btn btn-secondary">Zu den Freunden</a>
            </div>
        </div>
    </div>
</div>
