<?php
// config.php
// Koneksi DB + session + tema

session_start();

$host = 'localhost';
$db   = 'bisikin_db';
$user = 'root';      // sesuaikan
$pass = '';          // sesuaikan

$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}

// Theme dari cookie
$theme = $_COOKIE['theme'] ?? 'light';
$body_class = $theme === 'dark' ? 'theme-dark' : 'theme-light';

// Helper login
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Helper escape
function e($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
