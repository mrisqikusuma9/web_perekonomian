
<?php
$halamanAktif = basename($_SERVER['PHP_SELF']);

function menuAktif($file, $halamanAktif) {
    return $file === $halamanAktif ? 'active' : '';
}
?>

<aside class="sidebar">

    <div class="sidebar-brand">
        <img src="../assets/logo.png" alt="Logo">

        <div>
            <h3>Bagian Perekonomian</h3>
            <span>Admin Panel</span>
        </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="sidebar-menu">

        <a href="dashboard.php"
           class="<?= menuAktif('dashboard.php', $halamanAktif); ?>">
            <i class="fa-solid fa-gauge"></i>
            <span>Dashboard</span>
        </a>

        <a href="berita.php"
           class="<?= menuAktif('berita.php', $halamanAktif); ?>">
            <i class="fa-regular fa-newspaper"></i>
            <span>Kelola Berita</span>
        </a>

        <a href="kegiatan.php"
           class="<?= menuAktif('kegiatan.php', $halamanAktif); ?>">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Kelola Kegiatan</span>
        </a>

        <a href="data.php"
           class="<?= menuAktif('data.php', $halamanAktif); ?>">
            <i class="fa-solid fa-chart-column"></i>
            <span>Data & Informasi</span>
        </a>

        <div class="menu-label">PENGELOLAAN</div>

        <a href="profil.php"
           class="<?= menuAktif('profil.php', $halamanAktif); ?>">
            <i class="fa-regular fa-building"></i>
            <span>Profil Instansi</span>
        </a>

        <a href="struktur-organisasi.php"
           class="<?= menuAktif('struktur-organisasi.php', $halamanAktif); ?>">
            <i class="fa-solid fa-sitemap"></i>
            <span>Struktur Organisasi</span>
        </a>

        <a href="pegawai.php"
           class="<?= menuAktif('pegawai.php', $halamanAktif); ?>">
            <i class="fa-solid fa-users"></i>
            <span>Data Pegawai</span>
        </a>

        <div class="menu-label">LAINNYA</div>

        <a href="pengaturan.php"
           class="<?= menuAktif('pengaturan.php', $halamanAktif); ?>">
            <i class="fa-solid fa-gear"></i>
            <span>Pengaturan</span>
        </a>

    </nav>

    <div class="sidebar-bottom">

        <a href="../index.php" target="_blank">
            <i class="fa-solid fa-globe"></i>
            <span>Lihat Website</span>
        </a>

        <a href="../logout.php" class="logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Keluar</span>
        </a>

    </div>

</aside>
