<?php
// Navigation bar - displays different options based on login status and user role
?>

<nav class="navbar navbar-expand-lg navbar-custom mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-thermometer-half"></i> PIF
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <?php if (isset($_SESSION['loggedin'])): ?>
                <!-- Logged in navigation -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=dashboard">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=stations">
                            <i class="bi bi-hdd-network"></i> Stationen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=measurements">
                            <i class="bi bi-graph-up"></i> Messungen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=collections">
                            <i class="bi bi-folder"></i> Sammlungen
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=friends">
                            <i class="bi bi-people"></i> Freunde
                        </a>
                    </li>
                    
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'Admin'): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-gear"></i> Admin
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="index.php?page=admin_users">Benutzer</a></li>
                                <li><a class="dropdown-item" href="index.php?page=admin_stations">Stationen</a></li>
                                <li><a class="dropdown-item" href="index.php?page=admin_measurements">Messungen</a></li>
                                <li><a class="dropdown-item" href="index.php?page=admin_collections">Sammlungen</a></li>
                            </ul>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <button id="themeToggle" class="btn btn-link nav-link">
                            <i class="bi bi-moon-fill"></i>
                        </button>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?php echo htmlspecialchars($_SESSION['name'], ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?page=profile">Profil bearbeiten</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="index.php?page=logout">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            <?php else: ?>
                <!-- Not logged in navigation -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <button id="themeToggle" class="btn btn-link nav-link">
                            <i class="bi bi-moon-fill"></i>
                        </button>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?page=register">Registrieren</a>
                    </li>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</nav>
