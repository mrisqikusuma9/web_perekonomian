<?php
$current_page = basename($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? '');

// Opsional: bisa set $active_nav di halaman tertentu sebelum include navbar.php
// Contoh: $active_nav = 'berita';
$active_menu = $active_nav ?? '';

$is_beranda  = ($active_menu === 'beranda')  || ($current_page === 'index.php');
$is_profil   = ($active_menu === 'profil')   || ($current_page === 'profil.php');
$is_program  = ($active_menu === 'program')  || ($current_page === 'program.php');
$is_berita   = ($active_menu === 'berita')   || in_array($current_page, ['berita.php', 'dokumentasi.php'], true);
$is_kontak   = ($active_menu === 'kontak')   || ($current_page === 'kontak.php');
?>
<!-- ================= NAVBAR ================= -->
<header class="navbar">
    <div class="nav-container">

        <!-- LOGO DAN IDENTITAS -->
        <a href="index.php" class="brand">
            <img src="assets/logo.png" alt="Logo Banyuwangi">

            <div class="brand-text">
                <span class="brand-government">
                    PEMERINTAH KABUPATEN BANYUWANGI
                </span>
                <span class="brand-subtitle">
                    Sekretariat Daerah
                </span>
                <strong>Bagian Perekonomian</strong>
            </div>
        </a>

        <!-- TOMBOL MOBILE -->
        <button type="button" class="menu-toggle" id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- MENU NAVIGASI -->
        <nav class="nav-menu" id="navMenu">
            <a href="index.php" class="nav-link <?= $is_beranda ? 'active' : '' ?>">
                <i class="fa-solid fa-house"></i>
                Beranda
            </a>

            <a href="profil.php" class="nav-link <?= $is_profil ? 'active' : '' ?>">
                Profil
            </a>

            <a href="program.php" class="nav-link <?= $is_program ? 'active' : '' ?>">
                Program & Kegiatan
            </a>

            <a href="berita.php" class="nav-link <?= $is_berita ? 'active' : '' ?>">
                Berita
            </a>

            <a href="kontak.php" class="nav-link <?= $is_kontak ? 'active' : '' ?>">
                Kontak
            </a>
        </nav>

        <!-- LOGIN ADMIN -->
        <a href="login.php" class="login-button">
            <i class="fa-solid fa-user-shield"></i>
            Login Admin
        </a>

    </div>
</header>