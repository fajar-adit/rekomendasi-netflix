<?php
include 'koneksi.php';
$show_id = $_GET['show_id'] ?? '';
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM film WHERE show_id='$show_id'"));
if (!$data) die("Film tidak ditemukan.");

$genre    = explode(',', $data['listed_in']);
$genreUtama = trim($genre[0]);

$result = mysqli_query($conn,
    "SELECT * FROM film
     WHERE listed_in LIKE '%$genreUtama%' AND show_id != '$show_id'
     LIMIT 20"
);

$recs = [];
while ($row = mysqli_fetch_assoc($result)) {
    $a = array_map('trim', explode(',', $data['listed_in']));
    $b = array_map('trim', explode(',', $row['listed_in']));
    $row['similarity'] = (count(array_intersect($a,$b)) / count($a)) * 100;
    $recs[] = $row;
}
usort($recs, fn($a,$b) => $b['similarity'] <=> $a['similarity']);

$genreTags = array_map('trim', explode(',', $data['listed_in']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekomendasi — <?= htmlspecialchars($data['title']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Sticky header -->
<div class="sticky-nav" style="display:flex;">
    <a href="index.php" class="logo">
        NETFLIX
    </a>
</div>

<!-- Film detail -->
<div class="container detail-section">
    <div class="detail-card">
        <h2><?= htmlspecialchars($data['title']) ?></h2>
        <div class="film-meta">
            <div>
                <div class="meta-label">Tahun Rilis</div>
                <div class="meta-value"><?= $data['release_year'] ?></div>
            </div>
        </div>
        <div class="genre-tags">
            <?php foreach ($genreTags as $g): ?>
            <span class="genre-tag"><?= htmlspecialchars($g) ?></span>
            <?php endforeach; ?>
        </div>
        <?php if (!empty($data['description'])): ?>
        <p class="film-desc"><?= htmlspecialchars($data['description']) ?></p>
        <?php endif; ?>
    </div>

    <div class="section-header" style="padding-top:0">
        <div class="section-bar"></div>
        <h2>Film yang Direkomendasikan</h2>
    </div>

    <div class="rec-grid">
        <?php $i=1; foreach ($recs as $row):
            $sim = $row['similarity'];
            if ($sim >= 80)      { $cls='badge-perfect'; $lbl='Sangat Mirip'; }
            elseif ($sim >= 50)  { $cls='badge-good';    $lbl='Mirip'; }
            else                 { $cls='badge-low';     $lbl='Kurang Mirip'; }
        ?>
        <div class="rec-card">
            <div class="rank-row">
                <div class="rank-num">#<?= $i++ ?></div>
                <h3><?= htmlspecialchars($row['title']) ?></h3>
            </div>
            <div class="rec-year"><?= $row['release_year'] ?></div>
            <div class="movie-genre"><?= htmlspecialchars($row['listed_in']) ?></div>
            <div class="sim-bar-wrap">
                <div class="sim-bar" style="width:<?= min(100,$sim) ?>%"></div>
            </div>
            <div class="sim-badge <?= $cls ?>">
                <span class="badge-label"><?= $lbl ?></span>
                <span class="badge-score"><?= number_format($sim,0) ?>%</span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <a href="index.php" class="btn-back">Kembali ke Beranda</a>
</div>

<footer class="footer">
    <p>© <?= date('Y') ?> Netflix Recommendation System</p>
    <span class="footer-brand">NETFLIX</span>
</footer>
</body>
</html>
