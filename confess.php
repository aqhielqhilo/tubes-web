<?php
require 'config.php';

$username = trim($_GET['u'] ?? '');
if ($username === '') {
    die('Username tidak ditemukan.');
}

$u        = mysqli_real_escape_string($conn, $username);
$sql_user = "SELECT * FROM users WHERE username = '$u' LIMIT 1";
$res_user = mysqli_query($conn, $sql_user);
if (!$res_user || mysqli_num_rows($res_user) === 0) {
    die('Pengguna tidak ditemukan.');
}
$user = mysqli_fetch_assoc($res_user);

$success      = '';
$errors       = [];
$message_text = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message_text = trim($_POST['message'] ?? '');
    if ($message_text === '') {
        $errors[] = 'Pesan tidak boleh kosong.';
    } elseif (mb_strlen($message_text) > 1000) {
        $errors[] = 'Pesan maksimal 300 karakter.';
    }

    if (empty($errors)) {
        $msg_db  = mysqli_real_escape_string($conn, $message_text);
        $user_id = (int) $user['id'];
        $sql_ins = "INSERT INTO messages (user_id, content) VALUES ($user_id, '$msg_db')";
        if (mysqli_query($conn, $sql_ins)) {
            $success      = 'Pesanmu sudah terkirim secara anonim.';
            $message_text = '';
        } else {
            $errors[] = 'Gagal mengirim pesan: ' . mysqli_error($conn);
        }
    }
}

$page_title  = 'Kirim bisikan ke ' . ($user['display_name'] ?: $user['username']) . ' - bisik.in';
$active_page = '';
include 'partials/header.php';
?>
<main class="main-confess">
    <section class="card card-confess">
        <h1>Kirim bisikan ke <?php echo e($user['display_name'] ?: $user['username']); ?></h1>
        <p class="confess-subtitle">Identitasmu tidak disimpan. Tulis dengan jujur dan tetap hormat.</p>

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo e($success); ?></div>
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
                <label for="message">Pesanmu</label>
                <textarea id="message" name="message" rows="5"
                          maxlength="1000"
                          data-char-counter="message-count"
                          placeholder="Tulis confess, pesan, atau uneg uneg kamu di sini. Maks 300 karakter."><?php echo e($message_text); ?></textarea>
                <div class="char-counter">
                    <span id="message-count">0</span>/1000
                </div>
            </div>

            <button type="submit" class="btn-primary full">Kirim secara anonim</button>
        </form>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
