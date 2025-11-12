<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'ke_autohire');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SITE_URL', 'http://localhost/ke-autohire');
define('MAX_ADMINS', 2);

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin';
}

function isSuperAdmin() {
    return isset($_SESSION['is_super_admin']) && $_SESSION['is_super_admin'] === true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: dashboard.php");
        exit();
    }
}

function requireSuperAdmin() {
    requireAdmin();
    if (!isSuperAdmin()) {
        header("Location: admin_dashboard.php");
        exit();
    }
}

function formatCurrency($amount) {
    return 'ZMW ' . number_format($amount, 2);
}

function getAdminCount() {
    global $pdo;
    return $pdo->query("SELECT COUNT(*) FROM users WHERE user_type = 'admin' AND approved = TRUE")->fetchColumn();
}
?>