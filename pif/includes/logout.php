<?php
// Logout page
// Destroy session and redirect to welcome page

session_destroy();
header('Location: index.php?page=welcome');
exit();
?>
