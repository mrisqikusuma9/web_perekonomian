
<?php
require_once "../config/database.php";
require_once "../includes/auth.php";

// Menghitung jumlah data dalam tabel
function hitungData($pdo, $tabel, $kondisi = "") {
    $tabelDiizinkan = [
        "berita",
        "kegiatan",
        "data_informasi",
        "pegawai"
    ];

    if (!in_array($tabel, $tabelDiizinkan, true)) {
        return 0;
    }

    try {
        $sql = "SELECT COUNT(*) FROM `$tabel`";

        if ($kondisi !== "") {
            $sql .= " WHERE $kondisi";
        }

        return (int) $pdo->query($sql)->fetchColumn();

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return 0;
    }
}

// Statistik dashboard
$totalBerita = hitungData($pdo, "berita");
$totalKegiatan = hitungData($pdo, "kegiatan");
$totalData = hitungData($pdo, "data_informasi");
$totalPegawai = hitungData($pdo, "pegawai", "status = 'aktif'");

// Mengambil lima berita terbaru
try {
    $queryBerita = $pdo->query("
        SELECT id, judul, kategori, tanggal, status
        FROM berita
        ORDER BY created_at DESC, id DESC
        LIMIT 5
    ");

    $beritaTerbaru = $queryBerita->fetchAll();

} catch (PDOException $e) {
    error_log($e->getMessage());
    $beritaTerbaru = [];
}

// Nama admin
$namaAdmin = $_SESSION['admin_nama'] ?? 'Administrator';

// Format tanggal Indonesia
$namaBulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$waktu = new DateTime();
$tanggalHariIni = $waktu->format('j') . ' ' .
    $namaBulan[(int) $waktu->format('n')] . ' ' .
    $waktu->format('Y');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin - Bagian Perekonomian</title>

    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/responsive.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

<div class="admin-layout">

    <?php require_once "../includes/sidebar.php"; ?>

    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h2>Dashboard</h2>
                <p>
                    Bagian Perekonomian Sekretariat Daerah
                    Kabupaten Banyuwangi
                </p>
            </div>

            <div class="admin-profile">

                <div class="admin-avatar">
                    <?= strtoupper(substr($namaAdmin, 0, 1)); ?>
                </div>

                <div>
                    <strong>
                        <?= htmlspecialchars($namaAdmin); ?>
                    </strong>
                    <span>Administrator</span>
                </div>

            </div>

        </header>

        <section class="content">

            <!-- WELCOME -->
            <div class="welcome">

                <div>
                    <h2>
                        Selamat Datang,
                        <?= htmlspecialchars($namaAdmin); ?>
                    </h2>

                    <p>
                        Berikut ringkasan pengelolaan informasi website.
                    </p>
                </div>

                <span>
                    <i class="fa-regular fa-calendar"></i>
                    <?= $tanggalHariIni; ?>
                </span>

            </div>

            <!-- STATISTIK -->
            <div class="stat-grid">

                <div class="stat-card">

                    <div class="stat-icon green">
                        <i class="fa-regular fa-newspaper"></i>
                    </div>

                    <div>
                        <p>Total Berita</p>
                        <h3><?= $totalBerita; ?></h3>
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon blue">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>

                    <div>
                        <p>Total Kegiatan</p>
                        <h3><?= $totalKegiatan; ?></h3>
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon orange">
                        <i class="fa-solid fa-chart-column"></i>
                    </div>

                    <div>
                        <p>Data Informasi</p>
                        <h3><?= $totalData; ?></h3>
                    </div>

                </div>

                <div class="stat-card">

                    <div class="stat-icon purple">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <p>Total Pegawai Aktif</p>
                        <h3><?= $totalPegawai; ?></h3>
                    </div>

                </div>

            </div>

            <!-- BAGIAN INFORMASI -->
            <div class="content-grid">

                <!-- BERITA TERBARU -->
                <section class="panel">

                    <div class="panel-header">

                        <div>
                            <h3>Berita Terbaru</h3>
                            <p>Daftar berita yang baru ditambahkan.</p>
                        </div>

                        <a href="berita.php">Lihat Semua</a>

                    </div>

                    <div class="recent-list">

                        <?php if (count($beritaTerbaru) > 0): ?>

                            <?php foreach ($beritaTerbaru as $berita): ?>

                                <div class="recent-item">

                                    <div class="recent-icon">
                                        <i class="fa-regular fa-newspaper"></i>
                                    </div>

                                    <div class="recent-info">

                                        <strong>
                                            <?= htmlspecialchars($berita['judul']); ?>
                                        </strong>

                                        <span>
                                            <?= htmlspecialchars($berita['kategori']); ?>
                                            ·
                                            <?= date(
                                                'd-m-Y',
                                                strtotime($berita['tanggal'])
                                            ); ?>
                                        </span>

                                    </div>

                                    <span class="status
                                        <?= $berita['status'] === 'published'
                                            ? 'status-published'
                                            : 'status-draft'; ?>">

                                        <?= $berita['status'] === 'published'
                                            ? 'Terbit'
                                            : 'Draft'; ?>

                                    </span>

                                </div>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <div class="empty">
                                <i class="fa-regular fa-folder-open"></i>
                                <p>Belum ada berita yang ditambahkan.</p>
                            </div>

                        <?php endif; ?>

                    </div>

                </section>

                <!-- AKSES CEPAT -->
                <section class="panel">

                    <div class="panel-header">

                        <div>
                            <h3>Akses Cepat</h3>
                            <p>Menu pengelolaan website.</p>
                        </div>

                    </div>

                    <div class="quick-menu">

                        <a href="berita.php">
                            <i class="fa-regular fa-square-plus"></i>

                            <span>
                                <strong>Tambah Berita</strong>
                                <small>Publikasikan berita terbaru</small>
                            </span>

                            <i class="fa-solid fa-chevron-right arrow"></i>
                        </a>

                        <a href="kegiatan.php">
                            <i class="fa-solid fa-calendar-plus"></i>

                            <span>
                                <strong>Tambah Kegiatan</strong>
                                <small>Kelola informasi kegiatan</small>
                            </span>

                            <i class="fa-solid fa-chevron-right arrow"></i>
                        </a>

                        <a href="data.php">
                            <i class="fa-solid fa-database"></i>

                            <span>
                                <strong>Kelola Data</strong>
                                <small>Perbarui data dan informasi</small>
                            </span>

                            <i class="fa-solid fa-chevron-right arrow"></i>
                        </a>

                        <a href="profil.php">
                            <i class="fa-regular fa-building"></i>

                            <span>
                                <strong>Edit Profil Instansi</strong>
                                <small>Perbarui informasi instansi</small>
                            </span>

                            <i class="fa-solid fa-chevron-right arrow"></i>
                        </a>

                    </div>

                </section>

            </div>

            <footer class="admin-footer">
                © 2026 Bagian Perekonomian Sekretariat Daerah
                Kabupaten Banyuwangi
            </footer>

        </section>

    </main>

</div>

</body>
</html>
