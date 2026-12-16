<?php
$page_title = "Profil - Bagian Perekonomian";

$nama_instansi = "Bagian Perekonomian - Sekretariat Daerah Kabupaten Banyuwangi";
$ringkasan_profil = "Bagian Perekonomian berperan dalam memfasilitasi koordinasi, perumusan kebijakan, serta pemantauan perkembangan perekonomian daerah.";

$visi = "Mewujudkan koordinasi kebijakan ekonomi daerah yang adaptif, terukur, dan berkelanjutan guna mendukung kesejahteraan masyarakat.";

$misi = [
    "Menyelaraskan perumusan kebijakan ekonomi daerah sesuai arah pembangunan Kabupaten Banyuwangi.",
    "Memperkuat koordinasi lintas perangkat daerah dan pemangku kepentingan ekonomi.",
    "Menyediakan data dan analisis perkembangan ekonomi daerah yang akurat dan tepat waktu.",
    "Mendorong iklim usaha dan ketahanan ekonomi daerah yang berdaya saing."
];

$tupoksi = [
    "Koordinasi Perumusan Kebijakan Perekonomian Daerah",
    "Pengendalian dan Pemantauan Stabilitas Ekonomi serta Ketersediaan Komoditas",
    "Fasilitasi Pemberdayaan Pelaku Usaha dan Pengembangan Ekonomi Lokal",
    "Pengelolaan Data, Evaluasi, dan Pelaporan Kegiatan Bagian Perekonomian"
];

$struktur_fungsi = [
    "Kepala Bagian Perekonomian",
    "Kelompok Jabatan Fungsional / Analis Kebijakan",
    "Tim Administrasi, Keuangan, dan Pelaporan Program"
];

?>

<main class="profil-wrapper">
    <div class="profil-container">
        <div class="profil-header">
            <h1>Profil Instansi</h1>
            <p><?php echo htmlspecialchars($nama_instansi); ?></p>
        </div>

        <div class="profil-card">
            <h2>Gambaran Umum</h2>
            <p><?php echo htmlspecialchars($ringkasan_profil); ?></p>
        </div>

        <div class="profil-card">
            <h2>Visi</h2>
            <p><?php echo htmlspecialchars($visi); ?></p>
        </div>

        <div class="profil-card">
            <h2>Misi</h2>
            <ul>
                <?php foreach ($misi as $item_misi): ?>
                    <li><?php echo htmlspecialchars($item_misi); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="profil-card">
            <h2>Tugas Pokok &amp; Fungsi</h2>
            <ul>
                <?php foreach ($tupoksi as $tugas): ?>
                    <li><?php echo htmlspecialchars($tugas); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="profil-card">
            <h2>Susunan Peran &amp; Fungsi Kerja</h2>
            <ul>
                <?php foreach ($struktur_fungsi as $posisi): ?>
                    <li><?php echo htmlspecialchars($posisi); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</main>

<?php
if (file_exists('../footer.php')) {
    include '../footer.php';
}
?>