
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Bagian Perekonomian</title>
  <link rel="stylesheet" href="../css/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="admin-layout">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <img src="../assets/images/logo.png" alt="Logo">
      <div>
        <h3>Bagian Perekonomian</h3>
        <span>Admin Panel</span>
      </div>
    </div>

    <div class="menu-label">MENU UTAMA</div>

    <nav class="sidebar-menu">
      <a href="dashboard.html" class="active">
        <i class="fa-solid fa-gauge"></i>
        <span>Dashboard</span>
      </a>

      <a href="berita.html">
        <i class="fa-regular fa-newspaper"></i>
        <span>Kelola Berita</span>
      </a>

      <a href="kegiatan.html">
        <i class="fa-solid fa-calendar-days"></i>
        <span>Kelola Kegiatan</span>
      </a>

      <a href="data.html">
        <i class="fa-solid fa-chart-column"></i>
        <span>Data & Informasi</span>
      </a>

      <div class="menu-label">PENGELOLAAN</div>

      <a href="profil.html">
        <i class="fa-regular fa-building"></i>
        <span>Profil Instansi</span>
      </a>

      <a href="struktur-organisasi.html">
        <i class="fa-solid fa-sitemap"></i>
        <span>Struktur Organisasi</span>
      </a>

      <a href="pegawai.html">
        <i class="fa-solid fa-users"></i>
        <span>Data Pegawai</span>
      </a>

      <div class="menu-label">LAINNYA</div>

      <a href="pengaturan.html">
        <i class="fa-solid fa-gear"></i>
        <span>Pengaturan</span>
      </a>
    </nav>

    <div class="sidebar-bottom">
      <a href="../index.html" target="_blank">
        <i class="fa-solid fa-globe"></i>
        Lihat Website
      </a>

      <a href="../login.html" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        Keluar
      </a>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="main-content">

    <!-- TOPBAR -->
    <header class="topbar">
      <div>
        <h2>Dashboard</h2>
        <p>Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi</p>
      </div>

      <div class="admin-profile">
        <div class="admin-avatar">A</div>
        <div>
          <strong>Administrator</strong>
          <span>Admin</span>
        </div>
      </div>
    </header>

    <!-- CONTENT -->
    <section class="content">

      <div class="welcome">
        <div>
          <h2>Selamat Datang, Administrator</h2>
          <p>Berikut ringkasan pengelolaan informasi website.</p>
        </div>
        <span id="tanggalHariIni"></span>
      </div>

      <!-- STATISTIK -->
      <div class="stat-grid">

        <div class="stat-card">
          <div class="stat-icon green">
            <i class="fa-regular fa-newspaper"></i>
          </div>
          <div>
            <p>Total Berita</p>
            <h3 id="totalBerita">0</h3>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon blue">
            <i class="fa-solid fa-calendar-check"></i>
          </div>
          <div>
            <p>Total Kegiatan</p>
            <h3 id="totalKegiatan">0</h3>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon orange">
            <i class="fa-solid fa-chart-column"></i>
          </div>
          <div>
            <p>Data Informasi</p>
            <h3 id="totalData">0</h3>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon purple">
            <i class="fa-solid fa-users"></i>
          </div>
          <div>
            <p>Total Pegawai</p>
            <h3 id="totalPegawai">0</h3>
          </div>
        </div>

      </div>

      <!-- INFORMASI -->
      <div class="content-grid">

        <section class="panel">
          <div class="panel-header">
            <div>
              <h3>Berita Terbaru</h3>
              <p>Daftar berita yang baru ditambahkan.</p>
            </div>
            <a href="berita.html">Lihat Semua</a>
          </div>

          <div id="beritaTerbaru" class="recent-list">
            <p class="empty">Belum ada berita yang ditambahkan.</p>
          </div>
        </section>

        <section class="panel">
          <div class="panel-header">
            <div>
              <h3>Akses Cepat</h3>
              <p>Menu pengelolaan website.</p>
            </div>
          </div>

          <div class="quick-menu">
            <a href="berita.html">
              <i class="fa-regular fa-square-plus"></i>
              <span>
                <strong>Tambah Berita</strong>
                <small>Publikasikan berita terbaru</small>
              </span>
              <i class="fa-solid fa-chevron-right arrow"></i>
            </a>

            <a href="kegiatan.html">
              <i class="fa-solid fa-calendar-plus"></i>
              <span>
                <strong>Tambah Kegiatan</strong>
                <small>Kelola informasi kegiatan</small>
              </span>
              <i class="fa-solid fa-chevron-right arrow"></i>
            </a>

            <a href="data.html">
              <i class="fa-solid fa-database"></i>
              <span>
                <strong>Kelola Data</strong>
                <small>Perbarui data dan informasi</small>
              </span>
              <i class="fa-solid fa-chevron-right arrow"></i>
            </a>

            <a href="profil.html">
              <i class="fa-regular fa-building"></i>
              <span>
                <strong>Edit Profil Instansi</strong>
                <small>Perbarui informasi instansi</small>
              </span>
              <i class="fa-solid fa-chevron-right arrow"></i>
            </a>
          </div>
        </section>

      </div>

      <footer class="admin-footer">
        © 2026 Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi
      </footer>

    </section>
  </main>

</div>

<script src="../js/data-berita.js"></script>
<script src="../js/dashboard.js"></script>

</body>
</html>
