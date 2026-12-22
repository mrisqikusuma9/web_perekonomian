
<?php
$page_title = "Profil Instansi";

function eProfil($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// ===============================
// DATA PROFIL INSTANSI
// ===============================

$nama_instansi = "Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi";

$ringkasan = "Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi merupakan salah satu unit kerja strategis di lingkungan Pemerintah Kabupaten Banyuwangi yang berada di bawah koordinasi Asisten Perekonomian dan Pembangunan. Instansi ini berperan sebagai unsur staf pimpinan daerah yang membantu Sekretaris Daerah dan Bupati Banyuwangi dalam merumuskan kebijakan, mengoordinasikan perangkat daerah terkait, serta memantau dan mengevaluasi pelaksanaan program di bidang perekonomian daerah, ketahanan pangan, pengendalian inflasi, pembinaan BUMD/BLUD, serta pengembangan potensi ekonomi kerakyatan dan UMKM.";

// VISI DAN MISI

$visi = "Terwujudnya Banyuwangi yang Semakin Maju, Sejahtera, dan Berkah untuk Semua.";

$misi = [
    "Memperkuat sektor pertanian, UMKM, pariwisata, dan ekonomi unggulan rakyat lainnya.",
    "Memantapkan transformasi reformasi birokrasi dan pelayanan publik berbasis digital."
];

// TUGAS POKOK

$tugas_pokok = "Bagian Perekonomian mempunyai tugas mengumpulkan, mengelola, mengoordinasikan, dan melaksanakan penyusunan pedoman serta petunjuk teknis pelaksanaan pemberdayaan dan pelayanan sarana perekonomian, produksi, dan distribusi.";

// FUNGSI

$fungsi = [
    "Pengumpulan dan pengolahan bahan penyusunan pedoman dan/atau petunjuk teknis pelaksanaan pelayanan, pembinaan, peningkatan sarana perekonomian, pengembangan perusahaan daerah, perbankan, dan penyertaan modal.",

    "Pengumpulan dan pengolahan bahan penyusunan pedoman dan/atau petunjuk teknis dalam rangka pelayanan, pembinaan, peningkatan optimalisasi, dan efektivitas kegiatan produksi dan distribusi.",

    "Pengumpulan, pengolahan, dan analisis data penyusunan pedoman dan/atau petunjuk teknis dalam rangka pelayanan, pembinaan, peningkatan optimalisasi, dan efektivitas kegiatan pertambangan dan energi serta kelautan.",

    "Pelaksanaan tugas lain yang diberikan oleh atasan sesuai dengan tugas dan fungsinya."
];

// BIDANG PEKERJAAN

$bidang = [
    [
        "judul" => "Pelayanan dan Pembinaan Sarana Perekonomian",
        "deskripsi" => "Mengumpulkan dan mengolah bahan penyusunan pedoman serta petunjuk teknis dalam rangka pelayanan, pembinaan, dan peningkatan sarana perekonomian."
    ],
    [
        "judul" => "Pengembangan Perusahaan Daerah dan Perbankan",
        "deskripsi" => "Merumuskan kebijakan, menyusun petunjuk teknis, serta memantau perkembangan perusahaan daerah, perbankan, dan penyertaan modal."
    ],
    [
        "judul" => "Optimalisasi Produksi dan Distribusi",
        "deskripsi" => "Mengolah bahan pedoman dan memantau kegiatan produksi serta distribusi di sektor pertanian, industri, dan perdagangan."
    ],
    [
        "judul" => "Pertambangan, Energi, dan Kelautan",
        "deskripsi" => "Mengumpulkan, mengolah, dan menganalisis data terkait pertambangan, pemanfaatan energi, serta pemberdayaan kelautan."
    ],
    [
        "judul" => "Koordinasi dan Pembinaan Administrasi",
        "deskripsi" => "Melaksanakan koordinasi dengan instansi terkait dalam perumusan kebijakan dan pembinaan administrasi bidang pengembangan maupun pengendalian ekonomi."
    ]
];

// STRUKTUR ORGANISASI

$kepala = [
    "nama" => "Heni Sugiharti, SP., M.Si.",
    "jabatan" => "Plt. Kepala Bagian Perekonomian"
];

$kasubbag = [
    "nama" => "Yoyok Sudarmanto, SE., M.M.",
    "jabatan" => "Kepala Sub Bagian (Kasubbag)"
];

$pegawai = [
    ["nama" => "Hali, S.H.", "jabatan" => "Penata Muda (III/a)"],
    ["nama" => "Santi Wulandari, S.H.", "jabatan" => "Penata Muda (III/a)"],
    ["nama" => "Anggi Rizky Fauzi, S.E.", "jabatan" => "Penata Muda (III/a)"],
    ["nama" => "Syamsul Hidayat", "jabatan" => "Pengatur Tk. I (II/d)"],
    ["nama" => "Muhammad Burhanudin, S.E.", "jabatan" => "PPPK (IX)"],
    ["nama" => "Dino Fajar Rizkian, S.Kom.", "jabatan" => "PPPK (IX)"],
    ["nama" => "Ahmad Khoirul Murtadho, S.Kom.", "jabatan" => "PPPK (IX)"]
];

?>

<main class="instansi-profile">

    <!-- HERO PROFIL -->
    <section class="instansi-hero">
        <div class="instansi-hero-content">

            <span class="instansi-eyebrow">
                MENGENAL INSTANSI KAMI
            </span>

            <h1>Profil Bagian Perekonomian</h1>

            <p>
                <?php echo eProfil($nama_instansi); ?>
            </p>

            <a href="#tentang-instansi" class="instansi-hero-link">
                Jelajahi Profil
                <i class="fa-solid fa-arrow-down"></i>
            </a>

        </div>

        <div class="instansi-hero-decoration">
            <i class="fa-solid fa-landmark"></i>
        </div>
    </section>


    <!-- GAMBARAN UMUM -->
    <section class="instansi-section" id="tentang-instansi">

        <div class="instansi-section-heading">
            <span class="instansi-label">TENTANG KAMI</span>

            <h2>Mengenal Bagian Perekonomian</h2>

            <p>
                Mendukung koordinasi dan pelaksanaan kebijakan
                perekonomian daerah Kabupaten Banyuwangi.
            </p>
        </div>

        <div class="instansi-intro-card">

            <div class="instansi-icon">
                <i class="fa-solid fa-building-columns"></i>
            </div>

            <h3>Gambaran Umum Instansi</h3>

            <p>
                <?php echo eProfil($ringkasan); ?>
            </p>

        </div>

    </section>


    <!-- VISI DAN MISI -->
    <section class="instansi-vision-section">

        <div class="instansi-section">

            <div class="instansi-section-heading center">
                <span class="instansi-label">ARAH DAN TUJUAN</span>

                <h2>Visi dan Misi</h2>

                <p>
                    Landasan arah pembangunan Kabupaten Banyuwangi.
                </p>
            </div>

            <div class="instansi-vision-grid">

                <!-- VISI -->
                <article class="instansi-vision-card">

                    <div class="instansi-icon">
                        <i class="fa-solid fa-eye"></i>
                    </div>

                    <span>VISI</span>

                    <h3>Tujuan Bersama</h3>

                    <p>
                        <?php echo eProfil($visi); ?>
                    </p>

                </article>

                <!-- MISI -->
                <article class="instansi-mission-card">

                    <div class="instansi-icon">
                        <i class="fa-solid fa-bullseye"></i>
                    </div>

                    <span>MISI</span>

                    <h3>Langkah Pembangunan</h3>

                    <ol>
                        <?php foreach ($misi as $item): ?>
                            <li>
                                <?php echo eProfil($item); ?>
                            </li>
                        <?php endforeach; ?>
                    </ol>

                </article>

            </div>

        </div>

    </section>


    <!-- TUGAS POKOK DAN FUNGSI -->
    <section class="instansi-section">

        <div class="instansi-section-heading">

            <span class="instansi-label">
                TANGGUNG JAWAB INSTANSI
            </span>

            <h2>Tugas Pokok dan Fungsi</h2>

            <p>
                Tanggung jawab Bagian Perekonomian dalam mendukung
                penyelenggaraan pemerintahan daerah.
            </p>

        </div>

        <!-- TUGAS POKOK -->
        <article class="instansi-main-duty">

            <div class="instansi-icon">
                <i class="fa-solid fa-clipboard-list"></i>
            </div>

            <div>

                <span>TUGAS POKOK</span>

                <h3>Pelaksanaan Tugas Perekonomian</h3>

                <p>
                    <?php echo eProfil($tugas_pokok); ?>
                </p>

            </div>

        </article>

        <!-- FUNGSI -->
        <div class="instansi-function-grid">

            <?php foreach ($fungsi as $index => $item): ?>

                <article class="instansi-function-card">

                    <span class="instansi-number">
                        <?php echo str_pad($index + 1, 2, "0", STR_PAD_LEFT); ?>
                    </span>

                    <div class="instansi-icon">
                        <i class="fa-solid fa-check"></i>
                    </div>

                    <p>
                        <?php echo eProfil($item); ?>
                    </p>

                </article>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- BIDANG PEKERJAAN -->
    <section class="instansi-business-section">

        <div class="instansi-section">

            <div class="instansi-section-heading center">

                <span class="instansi-label">
                    RUANG LINGKUP PEKERJAAN
                </span>

                <h2>Bidang yang Ditangani</h2>

                <p>
                    Beberapa bidang utama yang menjadi ruang lingkup
                    tugas Bagian Perekonomian.
                </p>

            </div>

            <div class="instansi-business-grid">

                <?php foreach ($bidang as $index => $item): ?>

                    <article class="instansi-business-card">

                        <span class="instansi-number">
                            <?php echo str_pad($index + 1, 2, "0", STR_PAD_LEFT); ?>
                        </span>

                        <h3>
                            <?php echo eProfil($item["judul"]); ?>
                        </h3>

                        <p>
                            <?php echo eProfil($item["deskripsi"]); ?>
                        </p>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>


    <!-- STRUKTUR ORGANISASI -->
    <section class="instansi-section" id="struktur-organisasi">

        <div class="instansi-section-heading center">

            <span class="instansi-label">
                SUMBER DAYA MANUSIA
            </span>

            <h2>Struktur Organisasi</h2>

            <p>
                Susunan pimpinan dan pegawai Bagian Perekonomian
                berdasarkan materi profil instansi.
            </p>

        </div>

        <div class="instansi-organization">

            <!-- KEPALA BAGIAN -->
            <article class="instansi-person-card instansi-leader">

                <div class="instansi-person-icon">
                    <i class="fa-solid fa-user-tie"></i>
                </div>

                <span>PIMPINAN</span>

                <h3>
                    <?php echo eProfil($kepala["nama"]); ?>
                </h3>

                <p>
                    <?php echo eProfil($kepala["jabatan"]); ?>
                </p>

            </article>

            <div class="instansi-org-line"></div>

            <!-- KEPALA SUB BAGIAN -->
            <article class="instansi-person-card instansi-subleader">

                <div class="instansi-person-icon">
                    <i class="fa-solid fa-user"></i>
                </div>

                <span>PEJABAT SUBBAGIAN</span>

                <h3>
                    <?php echo eProfil($kasubbag["nama"]); ?>
                </h3>

                <p>
                    <?php echo eProfil($kasubbag["jabatan"]); ?>
                </p>

            </article>

            <div class="instansi-org-line"></div>

            <!-- DAFTAR STAF -->
            <div class="instansi-staff-heading">

                <h3>Staf / Pelaksana</h3>

                <p>
                    Pegawai yang mendukung pelaksanaan tugas instansi.
                </p>

            </div>

            <div class="instansi-staff-grid">

                <?php foreach ($pegawai as $orang): ?>

                    <article class="instansi-staff-card">

                        <div class="instansi-staff-avatar">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>

                            <h4>
                                <?php echo eProfil($orang["nama"]); ?>
                            </h4>

                            <p>
                                <?php echo eProfil($orang["jabatan"]); ?>
                            </p>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

</main>
