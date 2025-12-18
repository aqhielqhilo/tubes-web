<?php
require 'config.php';
require_login();

$user_id  = $_SESSION['user_id'];
$username = $_SESSION['username'];

$sql_user = "SELECT * FROM users WHERE id = $user_id LIMIT 1";
$res_user = mysqli_query($conn, $sql_user);
$user     = $res_user ? mysqli_fetch_assoc($res_user) : null;

$sql_total  = "SELECT COUNT(*) AS c FROM messages WHERE user_id = $user_id";
$sql_unread = "SELECT COUNT(*) AS c FROM messages WHERE user_id = $user_id AND is_read = 0";
$sql_fav    = "SELECT COUNT(*) AS c FROM messages WHERE user_id = $user_id AND is_favorite = 1";

$total  = mysqli_fetch_assoc(mysqli_query($conn, $sql_total))['c'] ?? 0;
$unread = mysqli_fetch_assoc(mysqli_query($conn, $sql_unread))['c'] ?? 0;
$fav    = mysqli_fetch_assoc(mysqli_query($conn, $sql_fav))['c'] ?? 0;

$confess_link = sprintf(
    '%sconfess.php?u=%s',
    (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://') .
    $_SERVER['HTTP_HOST'] .
    rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/',
    $username
);

$page_title  = 'Dashboard - bisik.in';
$active_page = 'dashboard';
include 'partials/header.php';
?>
<main class="main-dashboard">
    <section class="card">
        <h1>Selamat datang, <?php echo e($user['display_name'] ?: $username); ?>!</h1>
        <p>Ini adalah ruang kontrol pesan bisikan kamu.</p>
    </section>

    <section class="card">
        <h2>Link unik kamu</h2>
        <p>Bagikan link ini ke teman atau gebetan biar mereka bisa kirim confess secara anonim.</p>
        <div class="link-box">
            <input type="text" id="confess-link" class="input-readonly"
                   value="<?php echo e($confess_link); ?>" readonly>
            <button id="copy-link" class="btn-secondary small" data-target="confess-link">Copy</button>
        </div>
        <small id="copy-status" class="copy-status"></small>
    </section>

    <section class="card-grid">
        <article class="stat-card">
            <h3>Total Pesan</h3>
            <p class="stat-number"><?php echo $total; ?></p>
        </article>
        <article class="stat-card">
            <h3>Belum Dibaca</h3>
            <p class="stat-number"><?php echo $unread; ?></p>
        </article>
        <article class="stat-card">
            <h3>Favorit</h3>
            <p class="stat-number"><?php echo $fav; ?></p>
        </article>
    </section>

    <section class="card">
        <h2>Tips</h2>
        <ul class="tips-list">
            <li>Buka menu <strong>Messages</strong> untuk cek semua pesan.</li>
            <li>Tandai pesan yang sudah dibaca atau favorit untuk rapih.</li>
            <li>Hapus pesan yang mengganggu kenyamanan kamu.</li>
        </ul>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
