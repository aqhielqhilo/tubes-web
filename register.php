<?php
require 'config.php';

$errors       = [];
$username     = '';
$email        = '';
$display_name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username         = trim($_POST['username'] ?? '');
    $email            = trim($_POST['email'] ?? '');
    $password         = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    $display_name     = trim($_POST['display_name'] ?? '');

    if ($username === '' || $email === '' || $password === '') {
        $errors[] = 'Semua field bertanda * wajib diisi.';
    }

    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        $errors[] = 'Username hanya boleh huruf, angka, dan underscore.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid.';
    }

    if ($password !== $password_confirm) {
        $errors[] = 'Konfirmasi password tidak cocok.';
    }

    if (empty($errors)) {
        $u          = mysqli_real_escape_string($conn, $username);
        $email_db   = mysqli_real_escape_string($conn, $email);
        $display_db = mysqli_real_escape_string($conn, $display_name);

        $sql_check  = "SELECT id FROM users WHERE username = '$u' LIMIT 1";
        $res_check  = mysqli_query($conn, $sql_check);

        if ($res_check && mysqli_num_rows($res_check) > 0) {
            $errors[] = 'Username sudah digunakan, coba yang lain.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql_insert = "INSERT INTO users (username, email, password_hash, display_name)
                           VALUES ('$u', '$email_db', '$password_hash', '$display_db')";
            if (mysqli_query($conn, $sql_insert)) {
                header('Location: login.php?registered=1');
                exit;
            } else {
                $errors[] = 'Gagal menyimpan data. ' . mysqli_error($conn);
            }
        }
    }
}

$page_title  = 'Daftar - bisik.in';
$active_page = 'register';
include 'partials/header.php';
?>
<main class="main-auth">
    <section class="auth-card card">
        <h1>Buat akun baru</h1>
        <p class="auth-subtitle">Biar kamu punya link unik bisik.in sendiri.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" class="form">
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" required
                       value="<?php echo e($username); ?>"
                       placeholder="contoh: heisenberg">
                <small>Dipakai di link kamu: bisik.in/confess.php?u=username</small>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required
                       value="<?php echo e($email); ?>">
            </div>

            <div class="form-group">
                <label for="display_name">Nama tampilan</label>
                <input type="text" id="display_name" name="display_name"
                       value="<?php echo e($display_name); ?>">
            </div>

            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Konfirmasi Password *</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit" class="btn-primary full">Daftar</button>
            <p class="auth-link">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </p>
        </form>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
