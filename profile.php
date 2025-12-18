<?php
require 'config.php';
require_login();

$user_id = $_SESSION['user_id'];

$sql_user = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
$res_user = mysqli_query($conn, $sql_user);
$user     = $res_user ? mysqli_fetch_assoc($res_user) : null;

$success = '';
$errors  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $display_name = trim($_POST['display_name'] ?? '');
    $bio          = trim($_POST['bio'] ?? '');

    $display_db = mysqli_real_escape_string($conn, $display_name);
    $bio_db     = mysqli_real_escape_string($conn, $bio);

    $sql_update = "UPDATE users SET display_name = '$display_db', bio = '$bio_db' WHERE id = $user_id";
    if (mysqli_query($conn, $sql_update)) {
        $success              = 'Profil berhasil diperbarui.';
        $user['display_name'] = $display_name;
        $user['bio']          = $bio;
    } else {
        $errors[] = 'Gagal memperbarui profil: ' . mysqli_error($conn);
    }
}

$page_title  = 'Profile - bisik.in';
$active_page = 'profile';
include 'partials/header.php';
?>
<main class="main-content">
    <section class="card">
        <h1>Profil</h1>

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
                <label>Username</label>
                <input type="text" value="<?php echo e($user['username']); ?>" disabled>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" value="<?php echo e($user['email']); ?>" disabled>
            </div>

            <div class="form-group">
                <label for="display_name">Nama Tampilan</label>
                <input type="text" id="display_name" name="display_name"
                       value="<?php echo e($user['display_name']); ?>">
            </div>

            <div class="form-group">
                <label for="bio">Bio singkat</label>
                <textarea id="bio" name="bio" rows="3"
                          placeholder="Ceritakan sedikit tentang kamu."><?php echo e($user['bio']); ?></textarea>
            </div>

            <button type="submit" class="btn-primary">Simpan</button>
        </form>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
