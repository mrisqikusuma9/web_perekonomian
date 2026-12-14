
<?php
require_once __DIR__ . "/../config/database.php";

$stmt = $pdo->prepare("
    SELECT id, judul, kategori, ringkasan, gambar, tanggal
    FROM berita
    WHERE status = 'publish'
    ORDER BY tanggal DESC, id DESC
    LIMIT 3
");

$stmt->execute();
$beritaTerbaru = $stmt->fetchAll();

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!-- ================= BERITA TERBARU ================= -->

<section class="home-news-section">

    <div class="home-news-container">

        <!-- JUDUL SECTION -->
        <div class="home-news-heading">
            <div>
                <span class="home-news-label">INFORMASI TERKINI</span>

                <h2>Berita Terbaru</h2>

                <p>
                    Informasi dan kegiatan Bagian Perekonomian
                    Sekretariat Daerah Kabupaten Banyuwangi.
                </p>
            </div>

            <a href="berita.php" class="home-news-more">
                Lihat Semua Berita
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <!-- DAFTAR BERITA -->
        <div class="home-news-grid">

            <?php if (!empty($beritaTerbaru)): ?>

                <?php foreach ($beritaTerbaru as $berita): ?>

                    <article class="home-news-card">

                        <!-- GAMBAR -->
                        <div class="home-news-image">
                            <?php if (!empty($berita['gambar'])): ?>

                                <img
                                    src="<?= e($berita['gambar']); ?>"
                                    alt="<?= e($berita['judul']); ?>">

                            <?php endif; ?>
                        </div>

                        <!-- INFORMASI BERITA -->
                        <div class="news-content">

                            <span class="home-news-category">
                                <?= e($berita['kategori']); ?>
                            </span>

                            <h3>
                                <?= e($berita['judul']); ?>
                            </h3>

                            <p>
                                <?= e($berita['ringkasan']); ?>
                            </p>

                            <div class="home-news-date">
                                <i class="fa-regular fa-calendar"></i>

                                <?= date(
                                    'd F Y',
                                    strtotime($berita['tanggal'])
                                ); ?>
                            </div>

                            <a
                                href="page/isi_berita.php?id=<?= (int) $berita['id']; ?>"
                                class="home-news-link">

                                Baca Selengkapnya
                                <i class="fa-solid fa-arrow-right"></i>

                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Belum ada berita yang dipublikasikan.</p>

            <?php endif; ?>

        </div>

    </div>

</section>
