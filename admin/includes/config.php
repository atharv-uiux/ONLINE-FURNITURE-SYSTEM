<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once dirname(__DIR__, 2) . '/includes/config.php';

if (!isAdmin()) {
    redirect('login.php');
}

function adminRedirect($url) {
    redirect($url);
}
?>
