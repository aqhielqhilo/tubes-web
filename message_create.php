<?php
// message_create.php
include "config.php";

// File ini contoh Create manual, misalnya dipanggil dari form internal.
// Untuk aplikasi utama, Create sudah dilakukan lewat confess.php.

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require_login();
    $user_id = $_SESSION["user_id"];
    $sender_name = trim($_POST["sender_name"] ?? "Anon");
    $body = trim($_POST["body"] ?? "");

    if ($body === "") {
        header("Location: messages.php?error=1");
        exit;
    }

    $sender_safe = mysqli_real_escape_string($conn, $sender_name);
    $body_safe = mysqli_real_escape_string($conn, $body);

    $sql = "INSERT INTO messages (user_id, sender_name, body)
            VALUES ($user_id, '$sender_safe', '$body_safe')";
    mysqli_query($conn, $sql);

    header("Location: messages.php");
    exit;
} else {
    header("Location: messages.php");
    exit;
}
    