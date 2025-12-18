<?php
require 'config.php';
require_login();

$user_id    = (int) $_SESSION['user_id'];
$message_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($message_id <= 0) {
    header('Location: messages.php');
    exit;
}

/* Tandai sebagai DIBACA saat detail dibuka */
$sqlRead = "UPDATE messages 
            SET is_read = 1 
            WHERE id = $message_id AND user_id = $user_id";
mysqli_query($conn, $sqlRead);

/* Ambil detail pesan */
$sql = "SELECT * 
        FROM messages 
        WHERE id = $message_id AND user_id = $user_id 
        LIMIT 1";
$res = mysqli_query($conn, $sql);
$message = mysqli_fetch_assoc($res);

if (!$message) {
    header('Location: messages.php');
    exit;
}

$page_title  = 'Detail Pesan - bisik.in';
$active_page = 'messages';
include 'partials/header.php';
?>
<main class="main-content">
    <section class="card">
        <h1>Detail Pesan</h1>

        <div class="message-meta">
            <span><?php echo date('d M Y H:i', strtotime($message['created_at'])); ?></span>
            <?php if ($message['is_favorite']): ?>
                <span class="badge-fav">Favorit</span>
            <?php endif; ?>
        </div>

        <div class="message-content">
            <p><?php echo nl2br(htmlspecialchars($message['content'])); ?></p>
        </div>

        <div class="message-actions">
            <?php if ($message['is_favorite']): ?>
                <a href="messages.php?action=unfav&id=<?php echo $message['id']; ?>" class="btn-small">
                    Hapus Fav
                </a>
            <?php else: ?>
                <a href="messages.php?action=fav&id=<?php echo $message['id']; ?>" class="btn-small">
                    Jadikan Favorit
                </a>
            <?php endif; ?>

            <a href="messages.php?action=delete&id=<?php echo $message['id']; ?>"
               class="btn-small danger"
               onclick="return confirm('Yakin ingin menghapus pesan ini?');">
                Hapus
            </a>

            <a href="messages.php" class="btn-secondary small">
                Kembali ke daftar
            </a>
        </div>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
