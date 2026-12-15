<?php
require_once __DIR__ . "/../config/database.php";

$profil = $pdo->query("SELECT * FROM profil ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];
$pegawai = $pdo->query("
    SELECT nama, jabatan, bidang, foto
    FROM pegawai
    WHERE aktif = 1
    ORDER BY urutan ASC, id ASC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<section class="profile-hero">
    <div class="profile-hero-container">
        <span>PROFIL INSTANSI</span>
        <h1>Bagian Perekonomian</h1>
        <p>Sekretariat Daerah Kabupaten Banyuwangi</p>
        <div class="profile-breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Profil</span>
        </div>
    </div>
</section>

<section class="profile-main-section">
    <div class="profile-main-container">
        <div class="profile-main-image">
            <img src="assets/profil-instansi.jfif" alt="Kantor Pemerintah Kabupaten Banyuwangi">
        </div>
        <div class="profile-main-content">
            <span class="home-section-label">TENTANG KAMI</span>
            <h2>Mengenal Bagian Perekonomian</h2>
            <p><?= nl2br(htmlspecialchars($profil['gambaran'] ?? 'Informasi profil belum tersedia.')); ?></p>
        </div>
    </div>
</section>

<section class="profile-duty-section">
    <div class="profile-duty-container">
        <div class="home-section-heading">
            <span class="home-section-label">TUGAS DAN FUNGSI</span>
            <h2>Peran dan Tanggung Jawab</h2>
        </div>
        <div class="profile-duty-grid">
            <article class="profile-duty-card">
                <div class="profile-duty-icon"><i class="fa-solid fa-file-lines"></i></div>
                <h3>Tugas</h3>
                <p><?= nl2br(htmlspecialchars($profil['tugas'] ?? '-')); ?></p>
            </article>
            <article class="profile-duty-card">
                <div class="profile-duty-icon"><i class="fa-solid fa-building-columns"></i></div>
                <h3>Fungsi</h3>
                <p><?= nl2br(htmlspecialchars($profil['fungsi'] ?? '-')); ?></p>
            </article>
        </div>
    </div>
</section>

<?php if ($pegawai): ?>
<section class="profile-duty-section">
    <div class="profile-duty-container">
        <div class="home-section-heading">
            <span class="home-section-label">ORGANISASI</span>
            <h2>Pegawai</h2>
        </div>
        <div class="profile-duty-grid">
            <?php foreach ($pegawai as $p): ?>
                <article class="profile-duty-card pegawai-card">
                    <?php if (!empty($p['foto'])): ?>
                        <img src="uploads/pegawai/<?= rawurlencode(basename($p['foto'])); ?>"
                             alt="<?= htmlspecialchars($p['nama']); ?>">
                    <?php endif; ?>
                    <h3><?= htmlspecialchars($p['nama']); ?></h3>
                    <p><?= htmlspecialchars($p['jabatan']); ?></p>
                    <?php if (!empty($p['bidang'])): ?>
                        <p><?= htmlspecialchars($p['bidang']); ?></p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="profile-closing-section">
    <div class="profile-closing-container">
        <i class="fa-solid fa-landmark"></i>
        <h2>Bagian Perekonomian</h2>
        <p>Sekretariat Daerah Kabupaten Banyuwangi</p>
        <a href="kontak.php">Hubungi Kami <i class="fa-solid fa-arrow-right"></i></a>
    </div>
</section>