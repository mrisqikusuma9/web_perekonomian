
<?php
require_once __DIR__ . "/../config/database.php";

// Mengambil informasi kontak dari database
$stmt = $pdo->query("
    SELECT alamat, email, telepon
    FROM profil
    ORDER BY id ASC
    LIMIT 1
");

$profil = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

// Fungsi keamanan output
function eKontak($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Data kontak
$kontak = [
    [
        'label' => 'Alamat',
        'ikon' => 'fa-location-dot',
        'nilai' => $profil['alamat'] ?? ''
    ],
    [
        'label' => 'Email',
        'ikon' => 'fa-envelope',
        'nilai' => $profil['email'] ?? ''
    ],
    [
        'label' => 'Telepon',
        'ikon' => 'fa-phone',
        'nilai' => $profil['telepon'] ?? ''
    ]
];
?>

<!-- HERO KONTAK -->
<section class="profile-hero">
    <div class="profile-hero-container">

        <span>KONTAK</span>

        <h1>Hubungi Kami</h1>

        <p>
            Bagian Perekonomian Sekretariat Daerah
            Kabupaten Banyuwangi
        </p>

        <div class="profile-breadcrumb">
            <a href="index.php">Beranda</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Kontak</span>
        </div>

    </div>
</section>


<!-- INFORMASI KONTAK -->
<section class="profile-duty-section">

    <div class="profile-duty-container">

        <div class="home-section-heading">
            <span class="home-section-label">
                INFORMASI KONTAK
            </span>

            <h2>Kantor Kami</h2>

            <p>
                Informasi alamat dan kontak Bagian Perekonomian
                Sekretariat Daerah Kabupaten Banyuwangi.
            </p>
        </div>


        <div class="profile-duty-grid">

            <?php foreach ($kontak as $item): ?>

                <article class="profile-duty-card">

                    <div class="profile-duty-icon">
                        <i class="fa-solid <?= eKontak($item['ikon']); ?>"></i>
                    </div>

                    <h3><?= eKontak($item['label']); ?></h3>

                    <p>
                        <?= eKontak(
                            trim($item['nilai']) !== ''
                                ? $item['nilai']
                                : 'Belum tersedia'
                        ); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </div>

</section>
