<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/card.php";

$page_title = "Berita Perekonomian";

function eProfil($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// ===============================
// DATA BERITA INSTANSI
// ===============================

$nama_instansi = "Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi";
$daftarBerita = [];
$errorBerita = "";

try {
    $stmt = $pdo->query("
        SELECT id, judul, kategori, gambar, tanggal
        FROM berita
        WHERE status = 'publish'
        ORDER BY tanggal DESC, id DESC
    ");
    $daftarBerita = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errorBerita = "Data berita belum dapat dimuat saat ini.";
}
?>
<link rel="stylesheet" href="css/card.css">

<main class="instansi-profile">

    <!-- HERO BERITA -->
    <section class="instansi-hero">
        <div class="instansi-hero-content">

            <span class="instansi-eyebrow">
                INFORMASI &amp; PUBLIKASI
            </span>

            <h1>Berita Perekonomian</h1>

            <p>
                <?php echo eProfil($nama_instansi); ?>
            </p>

            <a href="#daftar-berita" class="instansi-hero-link">
                Jelajahi Berita
                <i class="fa-solid fa-arrow-down"></i>
            </a>

        </div>

        <div class="instansi-hero-decoration">
            <i class="fa-solid fa-landmark"></i>
        </div>
    </section>

    <!-- DAFTAR BERITA -->
    <section class="kartu-section" id="daftar-berita">
        <div class="kartu-wadah">
            <div class="kartu-kepala">
                <h2>Semua Berita</h2>
            </div>

            <?php if ($errorBerita !== ""): ?>
                <p><?php echo eProfil($errorBerita); ?></p>
            <?php elseif (empty($daftarBerita)): ?>
                <p>Belum ada berita yang dipublikasikan.</p>
            <?php else: ?>
                <div class="kartu-grid">
                    <?php foreach ($daftarBerita as $b): ?>
                        <?php cardBerita($b); ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

</main>