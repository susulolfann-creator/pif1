<?php
// Welcome page - shown when not logged in
?>

<div class="welcome-hero">
    <h1 class="welcome-title">Willkommen bei Portable Indoor Feedback</h1>
    <p class="welcome-subtitle">Überwachen Sie das Raumklima in Ihrem Zuhause</p>
    
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-thermometer-half" style="font-size: 3rem; color: var(--primary);"></i>
                    <h5 class="card-title mt-3">Messungen</h5>
                    <p class="card-text">Überwachen Sie Temperatur, Luftfeuchtigkeit, Luftdruck, Licht und Luftqualität in Echtzeit.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-hdd-network" style="font-size: 3rem; color: var(--secondary);"></i>
                    <h5 class="card-title mt-3">Stationen</h5>
                    <p class="card-text">Verwalten Sie mehrere Stationen in verschiedenen Räumen Ihres Hauses.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="bi bi-people" style="font-size: 3rem; color: var(--accent);"></i>
                    <h5 class="card-title mt-3">Teilen</h5>
                    <p class="card-text">Teilen Sie Ihre Messdaten mit Freunden und Familie.</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-5">
        <a href="index.php?page=login" class="btn btn-primary btn-lg me-3">Login</a>
        <a href="index.php?page=register" class="btn btn-secondary btn-lg">Registrieren</a>
    </div>
</div>
