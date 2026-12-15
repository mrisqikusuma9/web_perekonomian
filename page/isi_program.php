<?php
require_once __DIR__ . "/../config/database.php";

$kegiatan = $pdo->query("
    SELECT judul, deskripsi, tanggal, gambar
    FROM kegiatan
    WHERE status = 'publish'
    ORDER BY tanggal DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="profile-hero">
    <div class="profile-hero-container">
        <span>PROGRAM & KEGIATAN</span>
        <h1>Program dan Kegiatan</h1>
        <p>Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi</p>
        <div class="profile-breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Program</span>
        </div>
    </div>
</section>

<section class="home-program-section">
    <div class="home-program-container">
        <div class="home-section-heading">
            <span class="home-section-label">KEGIATAN INSTANSI</span>
            <h2>Kegiatan Terbaru</h2>
        </div>

        <?php if ($kegiatan): ?>
            <div class="home-program-grid">
                <?php foreach ($kegiatan as $k): ?>
                    <article class="home-program-card kegiatan-card">
                        <?php if (!empty($k['gambar'])): ?>
                            <img src="uploads/kegiatan/<?= rawurlencode(basename($k['gambar'])); ?>"
                                 alt="<?= htmlspecialchars($k['judul']); ?>">
                        <?php endif; ?>
                        <?php if (!empty($k['tanggal'])): ?>
                            <small><?= date('d-m-Y', strtotime($k['tanggal'])); ?></small>
                        <?php endif; ?>
                        <h3><?= htmlspecialchars($k['judul']); ?></h3>
                        <p><?= nl2br(htmlspecialchars($k['deskripsi'] ?? '')); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>Belum ada kegiatan yang diterbitkan.</p>
        <?php endif; ?>
    </div>
</section>