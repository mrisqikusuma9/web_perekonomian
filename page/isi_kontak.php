<?php
require_once __DIR__ . "/../config/database.php";

function eKontak($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$profil = [];
$errorKontak = "";

try {
    $stmt = $pdo->query("
        SELECT alamat, email, telepon
        FROM profil
        ORDER BY id ASC
        LIMIT 1
    ");
    $profil = $stmt ? ($stmt->fetch(PDO::FETCH_ASSOC) ?: []) : [];
} catch (Throwable $e) {
    error_log($e->getMessage());
    $errorKontak = "Informasi kontak dari database belum dapat dimuat, menampilkan data acuan resmi.";
}

// Nilai dari database jika ada, dengan fallback resmi Sekretariat Daerah Kab. Banyuwangi
$alamatResmi  = trim((string) ($profil['alamat'] ?? '')) !== ''
    ? trim((string) $profil['alamat'])
    : "Jl. Jenderal Ahmad Yani No. 100, Kabupaten Banyuwangi, Jawa Timur 68425";

$emailResmi   = trim((string) ($profil['email'] ?? '')) !== ''
    ? trim((string) $profil['email'])
    : "setda@banyuwangikab.go.id";

$teleponResmi = trim((string) ($profil['telepon'] ?? '')) !== ''
    ? trim((string) $profil['telepon'])
    : "(0333) 425001 / 0333 425002";

$teleponLink = preg_replace('/[^0-9+]/', '', explode('/', $teleponResmi)[0] ?? '');

$kontakCards = [
    [
        'tipe'      => 'alamat',
        'label'     => 'Alamat',
        'ikon'      => 'fa-location-dot',
        'keterangan'=> 'Kantor Sekretariat Daerah Kabupaten Banyuwangi',
        'nilai'     => $alamatResmi
    ],
    [
        'tipe'      => 'email',
        'label'     => 'Email',
        'ikon'      => 'fa-envelope',
        'keterangan'=> 'Korespondensi dan layanan informasi resmi',
        'nilai'     => $emailResmi
    ],
    [
        'tipe'      => 'telepon',
        'label'     => 'Telepon',
        'ikon'      => 'fa-phone',
        'keterangan'=> 'Saluran telepon kantor pada jam kerja',
        'nilai'     => $teleponResmi
    ]
];

$jamOperasional = [
    [
        'hari'       => 'Senin – Kamis',
        'waktu'      => '07.30 – 16.00 WIB',
        'catatan'    => 'Pelayanan administrasi, koordinasi program, dan konsultasi instansi/masyarakat.'
    ],
    [
        'hari'       => 'Jumat',
        'waktu'      => '07.00 – 14.30 WIB',
        'catatan'    => 'Pelayanan administrasi dan penerimaan surat/dokumen resmi.'
    ],
    [
        'hari'       => 'Sabtu, Minggu & Libur Nasional',
        'waktu'      => 'Tutup',
        'catatan'    => 'Layanan tatap muka dibuka kembali pada hari kerja berikutnya.'
    ]
];

$layananKontak = [
    "Koordinasi kebijakan perekonomian daerah, ketahanan pangan, dan pengendalian inflasi.",
    "Pembinaan dan fasilitasi BUMD/BLUD, perbankan, serta pengembangan ekonomi kerakyatan/UMKM.",
    "Penyampaian informasi publik, permohonan data/dokumen terkait tugas Bagian Perekonomian, dan jadwal pertemuan resmi."
];
?>
<link rel="stylesheet" href="css/kontak.css">

<main class="instansi-profile kontak-page">

    <!-- BANNER ATAS -->
    <section class="instansi-hero kontak-hero">
        <div class="instansi-hero-content">

            <span class="instansi-eyebrow">
                LAYANAN &amp; INFORMASI RESMI
            </span>

            <h1>Hubungi Kami</h1>

            <p>
                Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi.
                Temukan alamat kantor, saluran komunikasi resmi, jam pelayanan, serta peta lokasi.
            </p>

            <div class="kontak-hero-actions">
                <a href="#informasi-kontak" class="instansi-hero-link">
                    Lihat Informasi Kontak
                    <i class="fa-solid fa-arrow-down"></i>
                </a>
                <a href="#peta-lokasi" class="kontak-secondary-link">
                    <i class="fa-solid fa-map-location-dot"></i>
                    Buka Peta Lokasi
                </a>
            </div>

        </div>

        <div class="instansi-hero-decoration">
            <i class="fa-solid fa-building-columns"></i>
        </div>
    </section>

    <!-- KARTU INFORMASI KONTAK -->
    <section class="profile-duty-section kontak-section" id="informasi-kontak">
        <div class="profile-duty-container">

            <div class="home-section-heading">
                <span class="home-section-label">INFORMASI KONTAK</span>
                <h2>Kantor Kami</h2>
                <p>
                    Saluran resmi Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi.
                </p>
            </div>

            <?php if ($errorKontak !== ""): ?>
                <div class="kontak-notice">
                    <i class="fa-solid fa-circle-info"></i>
                    <span><?= eKontak($errorKontak); ?></span>
                </div>
            <?php endif; ?>

            <div class="kontak-card-grid">
                <?php foreach ($kontakCards as $item): ?>
                    <article class="kontak-card">
                        <div class="kontak-card-icon">
                            <i class="fa-solid <?= eKontak($item['ikon']); ?>"></i>
                        </div>

                        <h3><?= eKontak($item['label']); ?></h3>
                        <p class="kontak-card-desc"><?= eKontak($item['keterangan']); ?></p>

                        <div class="kontak-card-value">
                            <?php if ($item['tipe'] === 'email' && filter_var($item['nilai'], FILTER_VALIDATE_EMAIL)): ?>
                                <a href="mailto:<?= eKontak($item['nilai']); ?>">
                                    <?= eKontak($item['nilai']); ?>
                                </a>
                            <?php elseif ($item['tipe'] === 'telepon' && $teleponLink !== ''): ?>
                                <a href="tel:<?= eKontak($teleponLink); ?>">
                                    <?= eKontak($item['nilai']); ?>
                                </a>
                            <?php else: ?>
                                <span><?= nl2br(eKontak($item['nilai'])); ?></span>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- JAM OPERASIONAL & PELAYANAN -->
    <section class="kontak-section kontak-section--alt" id="jam-pelayanan">
        <div class="profile-duty-container">

            <div class="home-section-heading">
                <span class="home-section-label">WAKTU &amp; LAYANAN</span>
                <h2>Jam Operasional &amp; Pelayanan</h2>
                <p>
                    Jadwal layanan kantor dan ruang lingkup pelayanan informasi Bagian Perekonomian.
                </p>
            </div>

            <div class="kontak-info-split">
                <div class="kontak-panel">
                    <h3>
                        <i class="fa-regular fa-clock"></i>
                        Jam Operasional Kantor
                    </h3>

                    <ul class="kontak-schedule-list">
                        <?php foreach ($jamOperasional as $jadwal): ?>
                            <li>
                                <div class="kontak-schedule-top">
                                    <strong><?= eKontak($jadwal['hari']); ?></strong>
                                    <span class="kontak-badge"><?= eKontak($jadwal['waktu']); ?></span>
                                </div>
                                <p><?= eKontak($jadwal['catatan']); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="kontak-panel">
                    <h3>
                        <i class="fa-solid fa-headset"></i>
                        Jenis Pelayanan &amp; Koordinasi
                    </h3>

                    <ul class="kontak-service-list">
                        <?php foreach ($layananKontak as $layanan): ?>
                            <li>
                                <i class="fa-solid fa-circle-check"></i>
                                <span><?= eKontak($layanan); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

        </div>
    </section>

    <!-- GOOGLE MAPS LOKASI KANTOR -->
    <section class="kontak-section" id="peta-lokasi">
        <div class="profile-duty-container">

            <div class="home-section-heading">
                <span class="home-section-label">PETA LOKASI</span>
                <h2>Lokasi Kantor</h2>
                <p><?= eKontak($alamatResmi); ?></p>
            </div>

            <div class="kontak-map-wrapper">
                <iframe
                    title="Peta Lokasi Kantor Pemerintah Kabupaten Banyuwangi"
                    src="https://maps.google.com/maps?q=<?= rawurlencode($alamatResmi); ?>&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>

            <div class="kontak-map-footer">
                <a
                    href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($alamatResmi); ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="kontak-map-btn">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    Buka di Google Maps
                </a>
            </div>

        </div>
    </section>

</main>