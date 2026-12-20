
<?php
require_once __DIR__ . "/config/database.php";

// Fungsi keamanan output
function eDokumentasi($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Mengambil seluruh dokumentasi
$stmt = $pdo->query("
    SELECT id, judul, gambar, keterangan, tanggal
    FROM dokumentasi
    ORDER BY tanggal DESC, id DESC
");

$daftarDokumentasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Format tanggal Indonesia
function tanggalDokumentasi($tanggal) {
    if (empty($tanggal)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April',
        'Mei', 'Juni', 'Juli', 'Agustus', 'September',
        'Oktober', 'November', 'Desember'
    ];

    $waktu = strtotime($tanggal);

    return date('d', $waktu) . ' ' .
           $bulan[(int) date('n', $waktu)] . ' ' .
           date('Y', $waktu);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dokumentasi | Bagian Perekonomian Banyuwangi</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dokumentasi.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<?php include __DIR__ . "/includes/navbar.php"; ?>

<!-- HERO DOKUMENTASI -->
<section class="documentation-hero">
    <div class="documentation-hero-container">

        <span>DOKUMENTASI KEGIATAN</span>

        <h1>Galeri Dokumentasi</h1>

        <p>
            Kumpulan dokumentasi kegiatan dan aktivitas
            Bagian Perekonomian Sekretariat Daerah
            Kabupaten Banyuwangi.
        </p>

        <div class="documentation-breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Dokumentasi</span>
        </div>

    </div>
</section>


<!-- GALERI DOKUMENTASI -->
<section class="documentation-section">

    <div class="documentation-container">

        <div class="documentation-heading">
            <span>GALERI KEGIATAN</span>
            <h2>Dokumentasi Kami</h2>
            <p>
                Lihat berbagai kegiatan yang telah dilaksanakan
                oleh Bagian Perekonomian.
            </p>
        </div>

        <?php if (!empty($daftarDokumentasi)): ?>

            <div class="documentation-grid">

                <?php foreach ($daftarDokumentasi as $d): ?>

                    <article class="documentation-card">

                        <?php if (!empty($d['gambar'])): ?>

                            <a
                                href="<?= eDokumentasi($d['gambar']); ?>"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="documentation-image-link"
                            >
                                <img
                                    src="<?= eDokumentasi($d['gambar']); ?>"
                                    alt="<?= eDokumentasi($d['judul']); ?>"
                                    class="documentation-image"
                                    loading="lazy"
                                >
                            </a>

                        <?php else: ?>

                            <div class="documentation-image-empty">
                                <i class="fa-regular fa-image"></i>
                                <span>Gambar tidak tersedia</span>
                            </div>

                        <?php endif; ?>

                        <div class="documentation-card-content">

                            <div class="documentation-date">
                                <i class="fa-regular fa-calendar"></i>

                                <?= eDokumentasi(
                                    tanggalDokumentasi($d['tanggal'])
                                ); ?>
                            </div>

                            <h3>
                                <?= eDokumentasi($d['judul']); ?>
                            </h3>

                            <?php if (!empty($d['keterangan'])): ?>
                                <p>
                                    <?= eDokumentasi($d['keterangan']); ?>
                                </p>
                            <?php endif; ?>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <div class="documentation-empty">
                <i class="fa-regular fa-images"></i>
                <h3>Belum Ada Dokumentasi</h3>
                <p>
                    Dokumentasi kegiatan belum tersedia.
                    Silakan kunjungi kembali halaman ini nanti.
                </p>
            </div>

        <?php endif; ?>

    </div>

</section>

<?php include __DIR__ . "/includes/footer.php"; ?>

</body>
</html>
