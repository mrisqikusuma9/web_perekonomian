<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/card.php";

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
