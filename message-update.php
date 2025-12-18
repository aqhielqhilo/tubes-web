<?php
require 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$action  = $_GET['action'] ?? '';

if ($id <= 0 || $action === '') {
    header('Location: messages.php');
    exit;
}

$field = '';
$value = 0;

if ($action === 'read') {
    $field = 'is_read';
    $value = 1;
} elseif ($action === 'fav') {
    $field = 'is_favorite';
    $value = 1;
} elseif ($action === 'unfav') {
    $field = 'is_favorite';
    $value = 0;
}

if ($field !== '') {
    $sql = "UPDATE messages SET $field = $value WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
}

header('Location: messages.php');
exit;
