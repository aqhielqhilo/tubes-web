<?php
require 'config.php';
$page_title  = 'bisik.in - Confession Anonymous Gen Z';
$active_page = 'home';
include 'partials/header.php';
?>
<main class="main-landing">
    <section class="hero card">
        <h1>Bisik rahasiamu. <span>Tanpa identitas.</span></h1>
        <p class="hero-subtitle">
            bisik.in adalah platform confession anonymous buat Gen Z.
            Teman, gebetan, atau siapa pun bisa kirim pesan ke kamu tanpa perlu login.
        </p>
        <div class="hero-actions">
            <a href="register.php" class="btn-primary">Mulai sekarang</a>
            <a href="login.php" class="btn-outline">Sudah punya akun</a>
        </div>
        <p class="hero-note">
            Simpel, minimalis, dan nyaman dipakai. Kamu fokus ke pesannya, bukan ribet di websitenya.
        </p>
    </section>

    <section class="features">
        <h2>Kenapa bisik.in?</h2>
        <div class="feature-grid">
            <article class="feature-card">
                <h3>Anonim Penuh</h3>
                <p>Pengirim tidak perlu login. Kamu cukup share link unik kamu.</p>
            </article>
            <article class="feature-card">
                <h3>Gen Z Vibes</h3>
                <p>Desain minimalis, warna soft ungu hijau, dan UI yang clean.</p>
            </article>
            <article class="feature-card">
                <h3>Kontrol Penuh</h3>
                <p>Tandai pesan yang sudah dibaca, favoritkan yang penting, hapus yang toxic.</p>
            </article>
             <article class="feature-card">
                <h3>Simple & Nyaman</h3>
                <p>UI dibuat ringan, cepat, dan mudah dipahami. Kamu fokus ke pesannya, bukan ribet sama webnya.</p>
            </article>
        </div>
    </section>
</main>
<?php include 'partials/footer.php'; ?>
