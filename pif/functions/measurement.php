<?php
// Measurement management functions

// Get measurements for a specific station with optional date filter
function getMeasurements($serialNumber, $startDate = null, $endDate = null, $limit = null) {
    $dbc = getDatabaseConnection();
    
    if ($startDate && $endDate) {
        $query = "SELECT pk_measurement, temperature, humidity, pressure, light, gas, timestamp, fk_station_records 
                  FROM measurement 
                  WHERE fk_station_records = ? AND timestamp BETWEEN ? AND ? 
                  ORDER BY timestamp DESC";
        if ($limit) {
            $query .= " LIMIT ?";
        }
        $stmt = mysqli_prepare($dbc, $query);
        if ($limit) {
            mysqli_stmt_bind_param($stmt, "sssi", $serialNumber, $startDate, $endDate, $limit);
        } else {
            mysqli_stmt_bind_param($stmt, "sss", $serialNumber, $startDate, $endDate);
        }
    } else {
        $query = "SELECT pk_measurement, temperature, humidity, pressure, light, gas, timestamp, fk_station_records 
                  FROM measurement 
                  WHERE fk_station_records = ? 
                  ORDER BY timestamp DESC";
        if ($limit) {
            $query .= " LIMIT ?";
        }
        $stmt = mysqli_prepare($dbc, $query);
        if ($limit) {
            mysqli_stmt_bind_param($stmt, "si", $serialNumber, $limit);
        } else {
            mysqli_stmt_bind_param($stmt, "s", $serialNumber);
        }
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $measurements = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $measurements[] = $row;
        }
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return $measurements;
}

// Get all measurements (admin only)
function getAllMeasurements($startDate = null, $endDate = null, $limit = 100) {
    $dbc = getDatabaseConnection();
    
    if ($startDate && $endDate) {
        $query = "SELECT m.pk_measurement, m.temperature, m.humidity, m.pressure, m.light, m.gas, 
                         m.timestamp, m.fk_station_records, s.name as station_name 
                  FROM measurement m 
                  LEFT JOIN station s ON m.fk_station_records = s.pk_serialNumber 
                  WHERE m.timestamp BETWEEN ? AND ? 
                  ORDER BY m.timestamp DESC LIMIT ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, "ssi", $startDate, $endDate, $limit);
    } else {
        $query = "SELECT m.pk_measurement, m.temperature, m.humidity, m.pressure, m.light, m.gas, 
                         m.timestamp, m.fk_station_records, s.name as station_name 
                  FROM measurement m 
                  LEFT JOIN station s ON m.fk_station_records = s.pk_serialNumber 
                  ORDER BY m.timestamp DESC LIMIT ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, "i", $limit);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $measurements = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $measurements[] = $row;
        }
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return $measurements;
}

// Get latest measurement for a station
function getLatestMeasurement($serialNumber) {
    $measurements = getMeasurements($serialNumber, null, null, 1);
    return !empty($measurements) ? $measurements[0] : null;
}

// Get latest N measurements for a station
function getLatestMeasurements($serialNumber, $limit = 10) {
    return getMeasurements($serialNumber, null, null, $limit);
}

// Get measurements by IDs (for collections)
function getMeasurementsByIds($measurementIds) {
    if (empty($measurementIds)) {
        return [];
    }
    
    $placeholders = implode(',', array_fill(0, count($measurementIds), '?'));
    $types = str_repeat('i', count($measurementIds));
    
    $dbc = getDatabaseConnection();
    $query = "SELECT pk_measurement, temperature, humidity, pressure, light, gas, timestamp, fk_station_records 
              FROM measurement 
              WHERE pk_measurement IN ($placeholders) 
              ORDER BY timestamp DESC";
    
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, $types, ...$measurementIds);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $measurements = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $measurements[] = $row;
        }
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return $measurements;
}

// Delete measurement (admin only)
function deleteMeasurement($measurementId) {
    $dbc = getDatabaseConnection();
    $query = "DELETE FROM measurement WHERE pk_measurement = ?";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "i", $measurementId);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Messung gelöscht'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Löschen fehlgeschlagen'];
    }
}

// Add measurement (for API/data upload)
function addMeasurement($serialNumber, $temperature, $humidity, $pressure, $light, $gas, $timestamp = null) {
    // Check if station exists
    $station = getStationBySerial($serialNumber);
    if (!$station) {
        return ['success' => false, 'message' => 'Station nicht gefunden'];
    }
    
    if ($timestamp == null) {
        $timestamp = date('Y-m-d H:i:s');
    }
    
    $dbc = getDatabaseConnection();
    $query = "INSERT INTO measurement (temperature, humidity, pressure, light, gas, timestamp, fk_station_records) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($dbc, $query);
    mysqli_stmt_bind_param($stmt, "dddddss", $temperature, $humidity, $pressure, $light, $gas, $timestamp, $serialNumber);
    
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => true, 'message' => 'Messung hinzugefügt'];
    } else {
        mysqli_stmt_close($stmt);
        mysqli_close($dbc);
        return ['success' => false, 'message' => 'Hinzufügen fehlgeschlagen'];
    }
}

// Count measurements for a station
function countStationMeasurements($serialNumber) {
    $query = "SELECT COUNT(*) as total FROM measurement WHERE fk_station_records = ?";
    $result = executeQuery($query, [$serialNumber], "s");
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}

// Count all measurements
function countAllMeasurements() {
    $query = "SELECT COUNT(*) as total FROM measurement";
    $result = executeQuery($query);
    
    if ($result) {
        $row = mysqli_fetch_assoc($result);
        return $row['total'];
    }
    return 0;
}

// Get measurement statistics for a station
function getStationStats($serialNumber, $startDate = null, $endDate = null) {
    $dbc = getDatabaseConnection();
    
    if ($startDate && $endDate) {
        $query = "SELECT 
                    AVG(temperature) as avg_temp, MIN(temperature) as min_temp, MAX(temperature) as max_temp,
                    AVG(humidity) as avg_hum, MIN(humidity) as min_hum, MAX(humidity) as max_hum,
                    AVG(pressure) as avg_press, MIN(pressure) as min_press, MAX(pressure) as max_press,
                    AVG(light) as avg_light, MIN(light) as min_light, MAX(light) as max_light,
                    AVG(gas) as avg_gas, MIN(gas) as min_gas, MAX(gas) as max_gas
                  FROM measurement 
                  WHERE fk_station_records = ? AND timestamp BETWEEN ? AND ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, "sss", $serialNumber, $startDate, $endDate);
    } else {
        $query = "SELECT 
                    AVG(temperature) as avg_temp, MIN(temperature) as min_temp, MAX(temperature) as max_temp,
                    AVG(humidity) as avg_hum, MIN(humidity) as min_hum, MAX(humidity) as max_hum,
                    AVG(pressure) as avg_press, MIN(pressure) as min_press, MAX(pressure) as max_press,
                    AVG(light) as avg_light, MIN(light) as min_light, MAX(light) as max_light,
                    AVG(gas) as avg_gas, MIN(gas) as min_gas, MAX(gas) as max_gas
                  FROM measurement 
                  WHERE fk_station_records = ?";
        $stmt = mysqli_prepare($dbc, $query);
        mysqli_stmt_bind_param($stmt, "s", $serialNumber);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $stats = null;
    if ($result) {
        $stats = mysqli_fetch_assoc($result);
    }
    
    mysqli_stmt_close($stmt);
    mysqli_close($dbc);
    
    return $stats;
}
?>
