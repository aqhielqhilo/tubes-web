<?php
require 'config.php';
require_login();

$user_id  = (int)$_SESSION['user_id'];
$username = $_SESSION['username'];

/**
 * Fungsi untuk membuat preview singkat isi pesan
 */
function make_preview(string $text, int $max = 120): string
{
    $text = trim($text);

    if (function_exists('mb_strlen')) {
        if (mb_strlen($text, 'UTF-8') <= $max) {
            return $text;
        }
        return mb_substr($text, 0, $max, 'UTF-8') . '…';
    }

    if (strlen($text) <= $max) {
        return $text;
    }
    return substr($text, 0, $max) . '…';
}

/* =====================================================
   1. HANDLE ACTION (fav / unfav / delete)
   ===================================================== */
if (isset($_GET['action'], $_GET['id'])) {
    $message_id = (int) $_GET['id'];
    $action     = $_GET['action'];

    if ($message_id > 0) {
        if ($action === 'fav') {
            $sql = "UPDATE messages 
                    SET is_favorite = 1 
                    WHERE id = $message_id AND user_id = $user_id";
            mysqli_query($conn, $sql);
        } elseif ($action === 'unfav') {
            $sql = "UPDATE messages 
                    SET is_favorite = 0 
                    WHERE id = $message_id AND user_id = $user_id";
            mysqli_query($conn, $sql);
        } elseif ($action === 'delete') {
            $sql = "DELETE FROM messages 
                    WHERE id = $message_id AND user_id = $user_id";
            mysqli_query($conn, $sql);
        }
    }

    header('Location: messages.php');
    exit;
}

/* =====================================================
   2. AMBIL DATA PESAN
   ===================================================== */
$sql = "SELECT * 
        FROM messages 
        WHERE user_id = $user_id 
        ORDER BY created_at DESC";
$res = mysqli_query($conn, $sql);

$page_title  = 'Messages - bisik.in';
$active_page = 'messages';
include 'partials/header.php';
?>
<main class="main-content">
    <section class="card">
        <h1>Daftar Pesan</h1>
        <p>Berikut pesan yang masuk ke link kamu.</p>

        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <th style="text-align:center;">NO</th>
                        <th style="text-align:center;">TANGGAL</th>
                        <th style="text-align:left;">PREVIEW PESAN</th>
                        <th style="text-align:center;">STATUS</th>
                        <th style="text-align:center;">FAVORIT</th>
                        <th style="text-align:center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($res && mysqli_num_rows($res) > 0): ?>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($res)):
                        $created_at   = date('d M Y H:i', strtotime($row['created_at']));
                        $preview_raw  = make_preview($row['content'], 120);
                        $preview_html = nl2br(htmlspecialchars($preview_raw));
                        $detail_url   = 'message-detail.php?id=' . (int)$row['id'];
                    ?>
                        <tr class="message-row <?php echo $row['is_read'] ? 'row-read' : 'row-unread'; ?>"
                            data-href="<?php echo $detail_url; ?>">
                            <!-- NO -->
                            <td style="text-align:center;"><?php echo $no++; ?></td>

                            <!-- TANGGAL -->
                            <td style="text-align:center;"><?php echo htmlspecialchars($created_at); ?></td>

                            <!-- PREVIEW PESAN -->
                            <td style="text-align:left;">
                                <?php echo $preview_html; ?>
                            </td>

                            <!-- STATUS (diubah otomatis di message-detail.php) -->
                            <td style="text-align:center;">
                                <?php echo $row['is_read'] ? 'Dibaca' : 'Belum'; ?>
                            </td>

                            <!-- FAVORIT -->
                            <td style="text-align:center;">
                                <?php echo $row['is_favorite'] ? '★' : '☆'; ?>
                            </td>

                            <!-- AKSI: Favorit / Hapus Fav / Hapus -->
                            <td style="text-align:center;">
                                <div class="table-actions">
                                    <?php if ($row['is_favorite']): ?>
                                        <a href="messages.php?action=unfav&id=<?php echo $row['id']; ?>" class="btn-small">
                                            Hapus Fav
                                        </a>
                                    <?php else: ?>
                                        <a href="messages.php?action=fav&id=<?php echo $row['id']; ?>" class="btn-small">
                                            Favorit
                                        </a>
                                    <?php endif; ?>

                                    <a href="messages.php?action=delete&id=<?php echo $row['id']; ?>"
                                       class="btn-small danger"
                                       onclick="return confirm('Yakin ingin menghapus pesan ini?');">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada pesan yang masuk. Bagikan link unik kamu dulu ya.
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<script>
// Row pesan bisa diklik untuk membuka detail
document.addEventListener('DOMContentLoaded', function () {
    var rows = document.querySelectorAll('.message-row');

    rows.forEach(function (row) {
        row.addEventListener('click', function (e) {
            // Kalau klik di dalam area tombol aksi, jangan redirect
            if (e.target.closest('.table-actions')) {
                return;
            }
            var href = this.getAttribute('data-href');
            if (href) {
                window.location.href = href;
            }
        });
    });
});
</script>

<?php include 'partials/footer.php'; ?>
