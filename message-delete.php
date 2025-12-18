<?php
require 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$id      = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $sql = "DELETE FROM messages WHERE id = $id AND user_id = $user_id";
    mysqli_query($conn, $sql);
}

header('Location: messages.php');
exit;
