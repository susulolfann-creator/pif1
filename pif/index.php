<?php
// Portable Indoor Feedback - Main Router
// Start session for user authentication
session_start();

// Include database configuration
require_once 'includes/db_config.php';

// Get page parameter from URL
$page = $_GET['page'] ?? 'welcome';

// Set page title based on current page
$pageTitle = 'Portable Indoor Feedback';

// Check if user is logged in for protected pages
$protectedPages = [
    'dashboard', 'profile', 'stations', 'measurements', 
    'collections', 'friends', 'logout',
    'admin_users', 'admin_stations', 'admin_measurements', 'admin_collections'
];

$adminPages = [
    'admin_users', 'admin_stations', 'admin_measurements', 'admin_collections'
];

// Redirect to login if trying to access protected page without login
if (in_array($page, $protectedPages) && !isset($_SESSION['loggedin'])) {
    header('Location: index.php?page=login');
    exit();
}

// Redirect if trying to access admin page without admin rights
if (in_array($page, $adminPages) && (!isset($_SESSION['role']) || $_SESSION['role'] != 'Admin')) {
    header('Location: index.php?page=dashboard');
    exit();
}

// Include header
include 'includes/header.php';

// Include navigation
include 'includes/nav.php';

// Main content container
echo '<div class="container main-content">';

// Route to appropriate page
if ($page == 'welcome' || $page == '') {
    $pageTitle = 'Willkommen';
    include 'includes/welcome.php';
} elseif ($page == 'login') {
    $pageTitle = 'Login';
    include 'includes/login.php';
} elseif ($page == 'register') {
    $pageTitle = 'Registrieren';
    include 'includes/register.php';
} elseif ($page == 'logout') {
    include 'includes/logout.php';
} elseif ($page == 'dashboard') {
    $pageTitle = 'Dashboard';
    include 'includes/dashboard.php';
} elseif ($page == 'profile') {
    $pageTitle = 'Profil bearbeiten';
    include 'includes/profile.php';
} elseif ($page == 'stations') {
    $pageTitle = 'Meine Stationen';
    include 'includes/stations.php';
} elseif ($page == 'measurements') {
    $pageTitle = 'Messungen';
    include 'includes/measurements.php';
} elseif ($page == 'collections') {
    $pageTitle = 'Sammlungen';
    include 'includes/collections.php';
} elseif ($page == 'friends') {
    $pageTitle = 'Freunde';
    include 'includes/friends.php';
} elseif ($page == 'admin_users') {
    $pageTitle = 'Admin - Benutzer';
    include 'includes/admin_users.php';
} elseif ($page == 'admin_stations') {
    $pageTitle = 'Admin - Stationen';
    include 'includes/admin_stations.php';
} elseif ($page == 'admin_measurements') {
    $pageTitle = 'Admin - Messungen';
    include 'includes/admin_measurements.php';
} elseif ($page == 'admin_collections') {
    $pageTitle = 'Admin - Sammlungen';
    include 'includes/admin_collections.php';
} else {
    $pageTitle = '404 - Seite nicht gefunden';
    echo '<div class="alert alert-danger">';
    echo '<h2>Seite nicht gefunden</h2>';
    echo '<p>Die angeforderte Seite existiert nicht.</p>';
    echo '<a href="index.php" class="btn btn-primary">Zurück zur Startseite</a>';
    echo '</div>';
}

echo '</div>'; // End container

// Include footer
include 'includes/footer.php';
?>
