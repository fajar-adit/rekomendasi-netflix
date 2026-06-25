<?php
include 'koneksi.php';
$keyword = $_GET['keyword'] ?? '';
$query = mysqli_query($conn,
    "SELECT * FROM film
     WHERE show_id <> 'show_id' AND title <> 'title'
     AND title LIKE '%$keyword%'
     ORDER BY release_year DESC LIMIT 100"
);
$total = mysqli_num_rows($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix Recommendation System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===================== HERO ===================== -->
<section class="hero">

    <!-- Gambar background, pakai nama file langsung -->
    <div class="hero-bg"></div>
    <div class="hero-gradient"></div>

    <!-- Navbar di dalam hero supaya absolute berjalan -->
    <nav class="navbar">
        <a href="index.php" class="logo">
            NETFLIX
        </a>
    </nav>

    <!-- Konten hero: teks center + search center -->
    <div class="hero-body">
        <div class="hero-tag"><span></span> Sistem Rekomendasi Film</div>

        <h1 class="hero-title">
            Film <span class="red">NETFLIX</span><br>untuk Anda
        </h1>
        <p class="hero-subtitle">
            Temukan film dan cari rekomendasi serupa dengan mudah
        </p>

        <form class="search-form" method="GET">
            <div class="search-box">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari judul film..."
                    value="<?= htmlspecialchars($keyword) ?>"
                    autocomplete="off">
                <button type="submit">&#128269; Cari Film</button>
            </div>
        </form>

        <div style="margin-top:16px;">
            <span class="search-info">
                Menampilkan <strong><?= $total ?> film</strong>
                <?php if ($keyword): ?>
                    &nbsp;&mdash;&nbsp; "<strong><?= htmlspecialchars($keyword) ?></strong>"
                <?php endif; ?>
            </span>
        </div>
    </div>

</section>

<!-- Sticky nav muncul saat hero sudah ter-scroll -->
<div id="sticky-nav" class="sticky-nav">
    <a href="index.php" class="logo">
        NETFLIX
    </a>
</div>

<!-- ===================== FILM LIST ===================== -->
<div class="container">
    <div class="section-header">
        <div class="section-bar"></div>
        <h2>Daftar Film Netflix</h2>
    </div>

    <div class="movie-grid">
        <?php while ($row = mysqli_fetch_assoc($query)): ?>
        <div class="movie-card">
            <div class="movie-year"><?= $row['release_year'] ?></div>
            <h3><?= htmlspecialchars($row['title']) ?></h3>
            <div class="movie-genre"><?= htmlspecialchars($row['listed_in']) ?></div>
            <a class="recommend-btn" href="rekomendasi.php?show_id=<?= $row['show_id'] ?>">
                ⭐ Cari Film Serupa
            </a>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <p>© <?= date('Y') ?> Netflix Recommendation System</p>
    <span class="footer-brand">NETFLIX</span>
</footer>

<script>
const stickyNav = document.getElementById('sticky-nav');
const hero      = document.querySelector('.hero');
const io = new IntersectionObserver(([e]) => {
    stickyNav.style.display = e.isIntersecting ? 'none' : 'flex';
}, { threshold: 0.05 });
io.observe(hero);
</script>
</body>
</html>
