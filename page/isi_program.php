<?php
require_once __DIR__ . "/../config/database.php";

function eProgram($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function deteksiKategoriKegiatan(array $row): string {
    $kolomDb = trim((string) ($row['kategori'] ?? ''));
    if ($kolomDb !== '') {
        return $kolomDb;
    }

    $teks = strtolower((string) ($row['judul'] ?? '') . ' ' . (string) ($row['deskripsi'] ?? ''));

    if (str_contains($teks, 'umkm') || str_contains($teks, 'ekonomi') || str_contains($teks, 'kerakyatan')) {
        return 'Ekonomi & UMKM';
    }
    if (str_contains($teks, 'pangan') || str_contains($teks, 'inflasi') || str_contains($teks, 'pasar')) {
        return 'Ketahanan Pangan & Inflasi';
    }
    if (str_contains($teks, 'bumd') || str_contains($teks, 'blud') || str_contains($teks, 'bank') || str_contains($teks, 'modal')) {
        return 'BUMD & Perbankan';
    }
    if (str_contains($teks, 'energi') || str_contains($teks, 'tambang') || str_contains($teks, 'laut') || str_contains($teks, 'kelautan')) {
        return 'Energi, Tambang & Kelautan';
    }

    return 'Koordinasi Kebijakan';
}

function ringkasTeksKegiatan(string $teks, int $batas = 125): string {
    $bersih = trim(preg_replace('/\s+/', ' ', strip_tags($teks)));
    if ($bersih === '') {
        return 'Informasi kegiatan resmi Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi.';
    }
    if (mb_strlen($bersih, 'UTF-8') <= $batas) {
        return $bersih;
    }
    return rtrim(mb_substr($bersih, 0, $batas, 'UTF-8')) . '...';
}

$q = trim((string) ($_GET['q'] ?? ''));
$kategoriDipilih = trim((string) ($_GET['kategori'] ?? ''));

$kegiatan = [];
$kategoriList = [
    'Ekonomi & UMKM',
    'Ketahanan Pangan & Inflasi',
    'BUMD & Perbankan',
    'Energi, Tambang & Kelautan',
    'Koordinasi Kebijakan'
];
$errorKegiatan = '';

try {
    // Cek apakah kolom `kategori` ada di tabel `kegiatan`
    $cekKolom = $pdo->query("SHOW COLUMNS FROM kegiatan LIKE 'kategori'");
    $adaKolomKategori = $cekKolom && $cekKolom->rowCount() > 0;

    $selectKolom = $adaKolomKategori
        ? "id, judul, kategori, deskripsi, tanggal, gambar"
        : "id, judul, deskripsi, tanggal, gambar";

    $sql = "SELECT {$selectKolom} FROM kegiatan WHERE status = 'publish'";
    $params = [];

    if ($q !== '') {
        $sql .= " AND (judul LIKE :q_judul OR deskripsi LIKE :q_deskripsi)";
        $params[':q_judul'] = '%' . $q . '%';
        $params[':q_deskripsi'] = '%' . $q . '%';
    }

    if ($adaKolomKategori && $kategoriDipilih !== '' && $kategoriDipilih !== 'Semua') {
        $sql .= " AND kategori = :kategori";
        $params[':kategori'] = $kategoriDipilih;
    }

    $sql .= " ORDER BY tanggal DESC, id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as $r) {
        $kat = deteksiKategoriKegiatan($r);

        // Jika database tidak punya kolom kategori dan user memfilter kategori tertentu
        if (!$adaKolomKategori && $kategoriDipilih !== '' && $kategoriDipilih !== 'Semua' && $kat !== $kategoriDipilih) {
            continue;
        }

        $r['kategori_tampil'] = $kat;
        $kegiatan[] = $r;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errorKegiatan = 'Data program dan kegiatan belum dapat dimuat saat ini.';
}
?>
<link rel="stylesheet" href="css/program.css">

<main class="instansi-profile program-page">

    <!-- HERO PROGRAM & KEGIATAN -->
    <section class="instansi-hero program-hero">
        <div class="instansi-hero-content">
            <span class="instansi-eyebrow">PROGRAM &amp; KEGIATAN</span>
            <h1>Program dan Kegiatan</h1>
            <p>
                Koordinasi kebijakan ekonomi daerah, pengendalian inflasi, pembinaan BUMD/BLUD,
                serta penguatan ekonomi kerakyatan Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi.
            </p>
            <a href="#daftar-kegiatan" class="instansi-hero-link">
                Jelajahi Program
                <i class="fa-solid fa-arrow-down"></i>
            </a>
        </div>

        <div class="instansi-hero-decoration">
            <i class="fa-solid fa-briefcase"></i>
        </div>
    </section>

    <!-- DAFTAR KEGIATAN -->
    <section class="program-section" id="daftar-kegiatan">
        <div class="program-container">

            <div class="program-heading-row">
                <div>
                    <span class="program-label">KEGIATAN INSTANSI</span>
                    <h2>Program &amp; Kegiatan Terbaru</h2>
                    <p>Telusuri agenda koordinasi, fasilitasi, dan kegiatan resmi instansi.</p>
                </div>

                <!-- PENCARIAN & FILTER -->
                <form method="GET" action="" class="program-filter-form">
                    <div class="program-search-box">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input
                            type="search"
                            name="q"
                            value="<?= eProgram($q); ?>"
                            placeholder="Cari judul atau topik kegiatan..."
                            aria-label="Cari kegiatan">
                    </div>

                    <select name="kategori" class="program-select" aria-label="Filter kategori kegiatan">
                        <option value="Semua" <?= ($kategoriDipilih === '' || $kategoriDipilih === 'Semua') ? 'selected' : ''; ?>>
                            Semua Kategori
                        </option>
                        <?php foreach ($kategoriList as $katOption): ?>
                            <option value="<?= eProgram($katOption); ?>" <?= $kategoriDipilih === $katOption ? 'selected' : ''; ?>>
                                <?= eProgram($katOption); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit" class="program-btn-filter">
                        Terapkan
                    </button>

                    <?php if ($q !== '' || ($kategoriDipilih !== '' && $kategoriDipilih !== 'Semua')): ?>
                        <a href="program.php#daftar-kegiatan" class="program-btn-reset">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if ($errorKegiatan !== ''): ?>
                <div class="program-empty-box">
                    <p><?= eProgram($errorKegiatan); ?></p>
                </div>
            <?php elseif (empty($kegiatan)): ?>
                <div class="program-empty-box">
                    <p>Tidak ada program atau kegiatan yang sesuai dengan pencarian/filter saat ini.</p>
                </div>
            <?php else: ?>
                <div class="program-grid">
                    <?php foreach ($kegiatan as $k): ?>
                        <?php
                        $idKegiatan = (int) ($k['id'] ?? 0);
                        $judul = trim((string) ($k['judul'] ?? ''));
                        $judulTampil = $judul !== '' ? $judul : 'Kegiatan Bagian Perekonomian';
                        $deskripsi = (string) ($k['deskripsi'] ?? '');
                        $ringkasan = ringkasTeksKegiatan($deskripsi, 120);
                        $kategoriTampil = (string) ($k['kategori_tampil'] ?? 'Koordinasi Kebijakan');
                        $timestamp = !empty($k['tanggal']) ? strtotime((string) $k['tanggal']) : false;
                        $namaGambar = !empty($k['gambar']) ? basename((string) $k['gambar']) : '';
                        ?>

                        <article class="program-card">
                            <a href="detail-kegiatan.php?id=<?= $idKegiatan; ?>" class="program-card-media">
                                <?php if ($namaGambar !== ''): ?>
                                    <img
                                        src="uploads/kegiatan/<?= rawurlencode($namaGambar); ?>"
                                        alt="<?= eProgram($judulTampil); ?>"
                                        loading="lazy">
                                <?php else: ?>
                                    <div class="program-card-placeholder">
                                        <i class="fa-solid fa-calendar-check"></i>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <div class="program-card-body">
                                <div class="program-card-meta">
                                    <span class="program-badge"><?= eProgram($kategoriTampil); ?></span>
                                    <?php if ($timestamp !== false): ?>
                                        <time datetime="<?= eProgram(date('Y-m-d', $timestamp)); ?>">
                                            <?= eProgram(date('d M Y', $timestamp)); ?>
                                        </time>
                                    <?php endif; ?>
                                </div>

                                <h3 class="program-card-title">
                                    <a href="detail-kegiatan.php?id=<?= $idKegiatan; ?>">
                                        <?= eProgram($judulTampil); ?>
                                    </a>
                                </h3>

                                <p class="program-card-desc">
                                    <?= eProgram($ringkasan); ?>
                                </p>

                                <div class="program-card-footer">
                                    <a href="detail-kegiatan.php?id=<?= $idKegiatan; ?>" class="program-detail-link">
                                        Lihat Detail
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>

                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </section>

</main>