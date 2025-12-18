<?php
require 'config.php';

$errors         = [];
$username       = '';
$saved_username = $_COOKIE['remember_username'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($username === '' || $password === '') {
        $errors[] = 'Masukkan username dan password.';
    } else {
        $u   = mysqli_real_escape_string($conn, $username);
        $sql = "SELECT * FROM users WHERE username = '$u' LIMIT 1";
        $res = mysqli_query($conn, $sql);

        if ($res && mysqli_num_rows($res) === 1) {
            $user = mysqli_fetch_assoc($res);
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id']  = $user['id'];
                $_SESSION['username'] = $user['username'];

                if ($remember) {
                    setcookie('remember_username', $user['username'], time() + 60*60*24*30, '/');
                } else {
                    setcookie('remember_username', '', time() - 3600, '/');
                }

                header('Location: dashboard.php');
                exit;
            } else {
                $errors[] = 'Password salah.';
            }
        } else {
            $errors[] = 'Username tidak ditemukan.';
        }
    }
} else {
    if ($saved_username && !$username) {
        $username = $saved_username;
    }
}

$registered   = isset($_GET['registered']);
$page_title   = 'Login - bisik.in';
$active_page  = 'login';
include 'partials/header.php';
?>
<main class="main-auth">
    <section class="auth-card card">
        <h1>Login</h1>
        <p class="auth-subtitle">Masuk untuk cek siapa saja yang sudah bisik ke kamu.</p>

        <?php if ($registered): ?>
            <div class="alert alert-success">
                Registrasi berhasil. Silakan login.
            </div>
        <?php endif; ?>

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
                <label for="username">Username</label>
                <input type="text" id="username" name="username"
                       value="<?php echo e($username); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group form-inline">
                <label>
                    <input type="checkbox" name="remember"
                        <?php echo $saved_username ? 'checked' : ''; ?>>
                    Remember me (simpan username)
                </label>
            </div>

            <button type="submit" class="btn-primary full">Masuk</button>
            <p class="auth-link">
                Belum punya akun? <a href="register.php">Daftar dulu</a>
            </p>
        </form>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
