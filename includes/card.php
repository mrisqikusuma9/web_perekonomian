<?php
// Card untuk berita dan kegiatan

// Contoh hasil: Selasa, 15 Des 2026
function tanggalIndo($tanggal) {
    if (!$tanggal) {
        return '';
    }
    $hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $w = strtotime($tanggal);
    return $hari[date('w', $w)] . ', ' . date('j', $w) . ' ' . $bulan[date('n', $w) - 1] . ' ' . date('Y', $w);
}

function gambarCard($folder, $gambar, $judul) {
    echo '<div class="kartu-gambar">';
    if (!empty($gambar)) {
        echo '<img src="uploads/' . $folder . '/' . rawurlencode(basename($gambar))
            . '" alt="' . htmlspecialchars($judul) . '">';
    }
    echo '</div>';
}

// Berita: gambar, kategori, judul, tanggal. Seluruh card bisa diklik
function cardBerita($b) {
    ?>
    <a class="kartu" href="page/isi_berita.php?id=<?= (int) $b['id']; ?>">
        <?php gambarCard('berita', $b['gambar'], $b['judul']); ?>
        <div class="kartu-isi">
            <span class="kartu-label"><?= htmlspecialchars($b['kategori'] ?? 'Informasi'); ?></span>
            <h3 class="kartu-judul"><?= htmlspecialchars($b['judul']); ?></h3>
            <span class="kartu-tanggal"><?= tanggalIndo($b['tanggal']); ?></span>
        </div>
    </a>
    <?php
}

// Kegiatan: keterangan panjang disembunyikan sampai diklik
function cardKegiatan($k) {
    $deskripsi = trim($k['deskripsi'] ?? '');
    ?>
    <article class="kartu">
        <?php gambarCard('kegiatan', $k['gambar'], $k['judul']); ?>
        <div class="kartu-isi">
            <span class="kartu-label">Kegiatan</span>
            <h3 class="kartu-judul"><?= htmlspecialchars($k['judul']); ?></h3>
            <span class="kartu-tanggal"><?= tanggalIndo($k['tanggal']); ?></span>
            <?php if ($deskripsi !== ''): ?>
                <details class="kartu-detail">
                    <summary>Lihat keterangan</summary>
                    <p><?= nl2br(htmlspecialchars($deskripsi)); ?></p>
                </details>
            <?php endif; ?>
        </div>
    </article>
    <?php
}