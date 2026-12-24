<?php
require_once 'includes/config.php';
if(isLoggedIn()) {
    logActivity($_SESSION['user_id'], 'Logout', '');
}
session_destroy();
header('Location: ' . SITE_URL . '/login.php');
exit();
?>
