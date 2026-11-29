<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'furniture_store');
define('SITE_URL', 'http://localhost/ONLINE%20FURNITURE%20SYSTEM/');
define('ADMIN_URL', SITE_URL . 'admin/');
define('UPLOAD_PATH', dirname(__DIR__) . '/uploads/');
define('UPLOAD_URL', SITE_URL . 'uploads/');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

define('CURRENCY', '₹');
define('SITE_NAME', 'Furniture Store');
define('ADMIN_EMAIL', 'admin@furniturestore.com');

function sanitize($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $conn->real_escape_string($data);
}

function generateSlug($string) {
    $slug = strtolower(trim($string));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    return rtrim($slug, '-');
}

function generateOrderNumber() {
    return 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

function generateGiftCardCode() {
    return 'GC-' . strtoupper(substr(uniqid(), -8)) . '-' . rand(1000, 9999);
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function showAlert($message, $type = 'success') {
    return '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">' .
           $message .
           '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>';
}

function formatPrice($price) {
    return CURRENCY . number_format($price, 2);
}

function getCartCount() {
    if (isLoggedIn()) {
        global $conn;
        $user_id = $_SESSION['user_id'];
        $result = $conn->query("SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id");
        $row = $result->fetch_assoc();
        return $row['count'] ?: 0;
    }
    return isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
}
?>
