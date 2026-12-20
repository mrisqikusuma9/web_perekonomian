
<?php
require_once __DIR__ . "/config/database.php";

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$berita = null;

if ($id) {
    $stmt = $pdo->prepare("
        SELECT id, judul, kategori, ringkasan, isi, gambar, tanggal
        FROM berita
        WHERE id = :id AND status = 'publish'
        LIMIT 1
    ");

    $stmt->execute(['id' => $id]);
    $berita = $stmt->fetch();
}

if (!$berita) {
    http_response_code(404);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= $berita ? e($berita['judul']) : 'Berita Tidak Ditemukan' ?>
    </title>

    <link rel="stylesheet" href="css/berita.css">
</head>

<body>

<main class="detail-news-container">

    <!-- TOMBOL KEMBALI -->
    <a href="berita.php" class="detail-back">
        ← Kembali ke Berita
    </a>

    <?php if (!$berita): ?>

        <!-- BERITA TIDAK DITEMUKAN -->
        <div class="detail-not-found">
            <h2>Berita Tidak Ditemukan</h2>
            <p>Maaf, berita yang kamu cari tidak tersedia atau sudah tidak dipublikasikan.</p>
        </div>

    <?php else: ?>

        <!-- DETAIL BERITA -->
        <article class="detail-news-article">

            <!-- KATEGORI -->
            <span class="detail-category">
                <?= e($berita['kategori']) ?>
            </span>

            <!-- JUDUL -->
            <h1 class="detail-title">
                <?= e($berita['judul']) ?>
            </h1>

            <!-- INFORMASI BERITA -->
            <div class="detail-meta">
                <span>
                    <i class="fa-regular fa-calendar"></i>
                    <?= date('d F Y', strtotime($berita['tanggal'])) ?>
                </span>
            </div>

            <!-- GAMBAR UTAMA -->
            <?php if (!empty($berita['gambar'])): ?>
                <img
                    src="<?= e($berita['gambar']) ?>"
                    alt="<?= e($berita['judul']) ?>"
                    class="detail-image"
                >
            <?php endif; ?>

            <!-- ISI BERITA -->
            <div class="detail-content">
                <?= e($berita['isi']) ?>
            </div>

        </article>

    <?php endif; ?>

</main>

<!-- FOOTER -->
<footer class="detail-footer">
    <p>
        &copy; <?= date('Y') ?> Bagian Perekonomian
        Sekretariat Daerah Kabupaten Banyuwangi.
    </p>
</footer>

</body>
</html>
