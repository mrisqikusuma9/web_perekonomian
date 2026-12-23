<?php
require_once __DIR__ . "/../config/database.php";

function eProgram($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$kegiatan = [];
$errorKegiatan = "";

try {
    $stmt = $pdo->query("
        SELECT judul, deskripsi, tanggal, gambar
        FROM kegiatan
        WHERE status = 'publish'
        ORDER BY tanggal DESC, id DESC
    ");
    $kegiatan = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errorKegiatan = "Data kegiatan belum dapat dimuat saat ini.";
}
?>

<main class="instansi-profile">

    <!-- HERO PROGRAM & KEGIATAN -->
    <section class="instansi-hero">
        <div class="instansi-hero-content">

            <span class="instansi-eyebrow">
                PROGRAM &amp; KEGIATAN
            </span>

            <h1>Program dan Kegiatan</h1>

            <p>
                Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi
            </p>

            <a href="#daftar-kegiatan" class="instansi-hero-link">
                Jelajahi Program
                <i class="fa-solid fa-arrow-down"></i>
            </a>

        </div>

        <div class="instansi-hero-decoration">
            <i class="fa-solid fa-landmark"></i>
        </div>
    </section>

    <!-- DAFTAR KEGIATAN -->
    <section class="home-program-section" id="daftar-kegiatan">
        <div class="home-program-container">
            <div class="home-section-heading">
                <span class="home-section-label">KEGIATAN INSTANSI</span>
                <h2>Kegiatan Terbaru</h2>
            </div>

            <?php if ($errorKegiatan !== ""): ?>
                <p><?= eProgram($errorKegiatan); ?></p>
            <?php elseif (!empty($kegiatan)): ?>
                <div class="home-program-grid">
                    <?php foreach ($kegiatan as $k): ?>
                        <?php
                        $timestamp = !empty($k['tanggal']) ? strtotime($k['tanggal']) : false;
                        $namaGambar = !empty($k['gambar']) ? basename((string) $k['gambar']) : '';
                        ?>
                        <article class="home-program-card kegiatan-card">
                            <?php if ($namaGambar !== ''): ?>
                                <img src="uploads/kegiatan/<?= rawurlencode($namaGambar); ?>"
                                     alt="<?= eProgram($k['judul'] ?? 'Kegiatan'); ?>">
                            <?php endif; ?>

                            <?php if ($timestamp !== false): ?>
                                <small><?= eProgram(date('d-m-Y', $timestamp)); ?></small>
                            <?php endif; ?>

                            <h3><?= eProgram($k['judul'] ?? ''); ?></h3>
                            <p><?= nl2br(eProgram($k['deskripsi'] ?? '')); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>Belum ada kegiatan yang diterbitkan.</p>
            <?php endif; ?>
        </div>
    </section>

</main>