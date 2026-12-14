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
            <a href="index.php" class="nav-link active">
                <i class=" fa-house"></i>
                Beranda
            </a>

            <a href="profil.php" class="nav-link">
                Profil
            </a>

            <a href="program.php" class="nav-link">
                Program & Kegiatan
            </a>

            <a href="data.php" class="nav-link">
                Data & Informasi
            </a>

            <a href="berita.php" class="nav-link">
                Berita
            </a>
        </nav>

        <!-- LOGIN ADMIN -->
        <a href="login.php" class="login-button">
            <i class="fa-solid fa-user-shield"></i>
            Login Admin
        </a>

    </div>
</header>

<!-- ================= BERITA TERBARU ================= -->

<section class="home-news-section">

    <div class="home-news-container">

        <!-- JUDUL SECTION -->
        <div class="home-news-heading">
            <div>
                <span class="home-news-label">INFORMASI TERKINI</span>
                <h2>Berita Terbaru</h2>
                <p>
                    Informasi dan kegiatan Bagian Perekonomian
                    Sekretariat Daerah Kabupaten Banyuwangi.
                </p>
            </div>

            <a href="berita.html" class="home-news-more">
                Lihat Semua Berita
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <!-- DAFTAR BERITA -->
        <div id="daftarBeritaPublik" class="home-news-grid">
            <p>Memuat berita...</p>
        </div>

    </div>

</section>





