<?php
$current_page = basename($_SERVER['PHP_SELF'] ?? '');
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
        <button class="menu-toggle" id="menuToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- MENU NAVIGASI -->
        <nav class="nav-menu" id="navMenu">
            <a href="index.php" class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>">
                <i class="fa-solid fa-house"></i>
                Beranda
            </a>

            <a href="profil.php" class="nav-link <?= $current_page === 'profil.php' ? 'active' : '' ?>">
                Profil
            </a>

            <a href="program.php" class="nav-link <?= $current_page === 'program.php' ? 'active' : '' ?>">
                Program & Kegiatan
            </a>

            <a href="berita.php" class="nav-link <?= $current_page === 'berita.php' ? 'active' : '' ?>">
                Berita
            </a>

            <a href="kontak.php" class="nav-link <?= $current_page === 'kontak.php' ? 'active' : '' ?>">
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