<?php
require_once __DIR__ . "/../config/database.php";

$profil = $pdo->query("SELECT alamat, email, telepon FROM profil ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];

$kontak = [
    ['Alamat',  'fa-location-dot', $profil['alamat'] ?? ''],
    ['Email',   'fa-envelope',     $profil['email'] ?? ''],
    ['Telepon', 'fa-phone',        $profil['telepon'] ?? ''],
];
?>

<section class="profile-hero">
    <div class="profile-hero-container">
        <span>KONTAK</span>
        <h1>Hubungi Kami</h1>
        <p>Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi</p>
        <div class="profile-breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Kontak</span>
        </div>
    </div>
</section>

<section class="profile-duty-section">
    <div class="profile-duty-container">
        <div class="home-section-heading">
            <span class="home-section-label">INFORMASI KONTAK</span>
            <h2>Kantor Kami</h2>
        </div>
        <div class="profile-duty-grid">
            <?php foreach ($kontak as [$label, $ikon, $nilai]): ?>
                <article class="profile-duty-card">
                    <div class="profile-duty-icon"><i class="fa-solid <?= $ikon; ?>"></i></div>
                    <h3><?= $label; ?></h3>
                    <p><?= htmlspecialchars($nilai !== '' && $nilai !== null ? $nilai : 'Belum tersedia'); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>