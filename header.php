<?php
// partials/header.php

if (!isset($page_title)) {
    $page_title = 'bisik.in';
}

$logged_in   = isset($_SESSION['user_id']);
$active_page = $active_page ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="<?php echo $body_class ?? 'theme-light'; ?>">
<header class="site-header">
    <nav class="nav">
        <div class="nav-left">
            <a href="<?php echo $logged_in ? 'dashboard.php' : 'index.php'; ?>" class="logo">bisik.in</a>
        </div>

        <div class="nav-center">
            <?php if ($logged_in): ?>
                <a href="dashboard.php"
                   class="nav-link <?php echo $active_page === 'dashboard' ? 'active' : ''; ?>">
                    Dashboard
                </a>
                <a href="messages.php"
                   class="nav-link <?php echo $active_page === 'messages' ? 'active' : ''; ?>">
                    Messages
                </a>
                <a href="profile.php"
                   class="nav-link <?php echo $active_page === 'profile' ? 'active' : ''; ?>">
                    Profile
                </a>
            <?php else: ?>
                <a href="index.php"
                   class="nav-link <?php echo $active_page === 'home' ? 'active' : ''; ?>">
                    Home
                </a>
                <a href="login.php"
                   class="nav-link <?php echo $active_page === 'login' ? 'active' : ''; ?>">
                    Login
                </a>
                <a href="register.php"
                   class="nav-link <?php echo $active_page === 'register' ? 'active' : ''; ?>">
                    Register
                </a>
            <?php endif; ?>
        </div>

        <div class="nav-right">
            <button id="theme-toggle" class="btn-secondary small">Theme</button>

            <?php if ($logged_in): ?>
                <span class="nav-user">
                    <?php echo htmlspecialchars($_SESSION['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                </span>
                <a href="logout.php" class="btn-text">Logout</a>
            <?php else: ?>
                <a href="login.php" class="btn-text">Login</a>
                <a href="register.php" class="btn-primary small">Daftar</a>
            <?php endif; ?>
        </div>
    </nav>
</header>
