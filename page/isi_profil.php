
<?php
require_once __DIR__ . "/../config/database.php";

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Instansi | Bagian Perekonomian Kabupaten Banyuwangi</title>

    <meta name="description"
          content="Profil Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi.">

    <link rel="stylesheet" href="/../css/style.css">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>



    <!-- ================= HERO PROFIL ================= -->

    <section class="profile-hero">

        <div class="profile-hero-container">

            <span>PROFIL INSTANSI</span>

            <h1>Bagian Perekonomian</h1>

            <p>
                Sekretariat Daerah Kabupaten Banyuwangi
            </p>

            <div class="profile-breadcrumb">

                <a href="index.php">Beranda</a>

                <i class="fa-solid fa-chevron-right"></i>

                <span>Profil</span>

            </div>

        </div>

    </section>


    <!-- ================= PROFIL INSTANSI ================= -->

    <section class="profile-main-section">

        <div class="profile-main-container">

            <div class="profile-main-image">

                <img
                    src="assets/profil-instansi.jfif"
                    alt="Kantor Pemerintah Kabupaten Banyuwangi">

            </div>

            <div class="profile-main-content">

                <span class="home-section-label">
                    TENTANG KAMI
                </span>

                <h2>
                    Mengenal Bagian Perekonomian
                </h2>

                <p>
                    Bagian Perekonomian merupakan bagian dari
                    Sekretariat Daerah Kabupaten Banyuwangi yang
                    mendukung pelaksanaan koordinasi dan penyusunan
                    kebijakan di bidang perekonomian daerah.
                </p>

                <p>
                    Dalam pelaksanaan tugasnya, Bagian Perekonomian
                    mendukung koordinasi antarperangkat daerah
                    serta pihak terkait dalam rangka mendorong
                    perkembangan dan pembangunan perekonomian
                    Kabupaten Banyuwangi.
                </p>

                <p>
                    Melalui pelaksanaan tugas dan fungsinya,
                    Bagian Perekonomian diharapkan dapat mendukung
                    terciptanya koordinasi yang baik dalam
                    penyelenggaraan urusan perekonomian daerah.
                </p>

            </div>

        </div>

    </section>


    <!-- ================= TUGAS DAN FUNGSI ================= -->

    <section class="profile-duty-section">

        <div class="profile-duty-container">

            <div class="home-section-heading">

                <span class="home-section-label">
                    TUGAS DAN FUNGSI
                </span>

                <h2>Peran dan Tanggung Jawab</h2>

                <p>
                    Mendukung penyelenggaraan koordinasi
                    dan pelaksanaan kebijakan di bidang
                    perekonomian daerah.
                </p>

            </div>

            <div class="profile-duty-grid">

                <article class="profile-duty-card">

                    <div class="profile-duty-icon">
                        <i class="fa-solid fa-file-lines"></i>
                    </div>

                    <h3>Koordinasi Kebijakan</h3>

                    <p>
                        Mendukung koordinasi penyusunan
                        dan pelaksanaan kebijakan
                        di bidang perekonomian daerah.
                    </p>

                </article>


                <article class="profile-duty-card">

                    <div class="profile-duty-icon">
                        <i class="fa-solid fa-building-columns"></i>
                    </div>

                    <h3>Koordinasi Perangkat Daerah</h3>

                    <p>
                        Mendukung hubungan koordinasi
                        antarperangkat daerah dan pihak
                        terkait dalam bidang perekonomian.
                    </p>

                </article>


                <article class="profile-duty-card">

                    <div class="profile-duty-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>

                    <h3>Informasi Perekonomian</h3>

                    <p>
                        Mendukung penyediaan informasi
                        sebagai bahan koordinasi dan
                        pertimbangan kebijakan ekonomi daerah.
                    </p>

                </article>


                <article class="profile-duty-card">

                    <div class="profile-duty-icon">
                        <i class="fa-solid fa-people-group"></i>
                    </div>

                    <h3>Kerja Sama dan Koordinasi</h3>

                    <p>
                        Mendukung komunikasi dan koordinasi
                        dengan berbagai pihak dalam
                        pelaksanaan urusan perekonomian.
                    </p>

                </article>

            </div>

        </div>

    </section>


    <!-- ================= PERAN INSTANSI ================= -->

    <section class="profile-role-section">

        <div class="profile-role-container">

            <div class="profile-role-content">

                <span class="home-section-label">
                    PERAN INSTANSI
                </span>

                <h2>
                    Mendukung Perekonomian
                    Kabupaten Banyuwangi
                </h2>

                <p>
                    Bagian Perekonomian menjadi salah satu unsur
                    pendukung dalam koordinasi penyelenggaraan
                    pemerintahan daerah, khususnya yang berkaitan
                    dengan bidang perekonomian.
                </p>

                <p>
                    Dengan koordinasi yang baik, diharapkan
                    pelaksanaan kebijakan dan program
                    perekonomian daerah dapat berjalan secara
                    terarah dan mendukung pembangunan
                    Kabupaten Banyuwangi.
                </p>

            </div>

            <div class="profile-role-image">

                <img
                    src="assets/dokumentasi-1.jpg"
                    alt="Dokumentasi kegiatan Bagian Perekonomian">

            </div>

        </div>

    </section>


    <!-- ================= PENUTUP ================= -->

    <section class="profile-closing-section">

        <div class="profile-closing-container">

            <i class="fa-solid fa-landmark"></i>

            <h2>Bagian Perekonomian</h2>

            <p>
                Sekretariat Daerah Kabupaten Banyuwangi
            </p>

            <a href="kontak.php">

                Hubungi Kami

                <i class="fa-solid fa-arrow-right"></i>

            </a>

        </div>

    </section>



</body>
</html>
