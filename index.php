<?php  
include 'includes/header.php';      
include 'includes/navbar.php'; 
include 'includes/hero-section.php';

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/includes/card.php";

$page_title = "Profil Instansi";

function eProfil($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// ===============================
// DATA PROFIL INSTANSI
// ===============================

$nama_instansi = "Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi";

$daftarBerita = $pdo->query("
    SELECT id, judul, kategori, gambar, tanggal
    FROM berita
    WHERE status = 'publish'
    ORDER BY tanggal DESC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>
<link rel="stylesheet" href="css/card.css">

<section class="kartu-section">
    <div class="kartu-wadah">
        <div class="kartu-kepala"><h2>Semua Berita</h2></div>

        <div class="kartu-grid">
            <?php foreach ($daftarBerita as $b) cardBerita($b); ?>
        </div>

        <?php if (!$daftarBerita): ?><p>Belum ada berita yang dipublikasikan.</p><?php endif; ?>
    </div>
</section>
<?php
include 'page/beranda.php';
include 'includes/footer.php';
  
?>






