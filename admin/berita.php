
<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../includes/auth.php";

/*
|--------------------------------------------------------------------------
| CATATAN
|--------------------------------------------------------------------------
| includes/auth.php harus sudah menjalankan session_start()
| dan memeriksa apakah administrator sudah login.
*/

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$pesan = "";
$jenisPesan = "";
$modeEdit = false;
$dataEdit = [
    "id" => "",
    "judul" => "",
    "kategori" => "Informasi",
    "ringkasan" => "",
    "isi" => "",
    "gambar" => "",
    "tanggal" => date("Y-m-d"),
    "status" => "draft"
];

/*
|--------------------------------------------------------------------------
| TOKEN KEAMANAN FORM
|--------------------------------------------------------------------------
*/

if (empty($_SESSION["csrf_berita"])) {
    $_SESSION["csrf_berita"] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION["csrf_berita"];

/*
|--------------------------------------------------------------------------
| FUNGSI UPLOAD GAMBAR
|--------------------------------------------------------------------------
*/

function uploadGambarBerita($file) {
    if (!isset($file) || $file["error"] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file["error"] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Gagal mengunggah gambar.");
    }

    if ($file["size"] > 5 * 1024 * 1024) {
        throw new RuntimeException("Ukuran gambar maksimal 5 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file["tmp_name"]);

    $daftarTipe = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp"
    ];

    if (!isset($daftarTipe[$mime])) {
        throw new RuntimeException(
            "Format gambar harus JPG, PNG, atau WEBP."
        );
    }

    $folder = __DIR__ . "/../uploads/berita/";

    if (!is_dir($folder)) {
        if (!mkdir($folder, 0755, true)) {
            throw new RuntimeException("Folder upload tidak dapat dibuat.");
        }
    }

    $namaFile = bin2hex(random_bytes(16)) . "." . $daftarTipe[$mime];

    if (!move_uploaded_file($file["tmp_name"], $folder . $namaFile)) {
        throw new RuntimeException("Gambar gagal disimpan.");
    }

    return "uploads/berita/" . $namaFile;
}

/*
|--------------------------------------------------------------------------
| FUNGSI HAPUS GAMBAR LAMA
|--------------------------------------------------------------------------
*/

function hapusGambarBerita($path) {
    if (empty($path)) {
        return;
    }

    $folder = realpath(__DIR__ . "/../uploads/berita");

    if ($folder === false) {
        return;
    }

    $file = realpath(__DIR__ . "/../" . $path);

    if (
        $file !== false &&
        strpos($file, $folder . DIRECTORY_SEPARATOR) === 0 &&
        is_file($file)
    ) {
        unlink($file);
    }
}

/*
|--------------------------------------------------------------------------
| PROSES FORM TAMBAH, EDIT, DAN HAPUS
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    try {
        $tokenForm = $_POST["csrf_token"] ?? "";

        if (!hash_equals($csrfToken, $tokenForm)) {
            throw new RuntimeException("Permintaan tidak valid. Silakan muat ulang halaman.");
        }

        $aksi = $_POST["aksi"] ?? "";

        /*
        |--------------------------------------------------------------------------
        | TAMBAH BERITA
        |--------------------------------------------------------------------------
        */

        if ($aksi === "tambah" || $aksi === "edit") {

            $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

            $judul = trim($_POST["judul"] ?? "");
            $kategori = trim($_POST["kategori"] ?? "Informasi");
            $ringkasan = trim($_POST["ringkasan"] ?? "");
            $isi = trim($_POST["isi"] ?? "");
            $tanggal = $_POST["tanggal"] ?? "";
            $status = $_POST["status"] ?? "draft";

            if ($judul === "" || $isi === "" || $tanggal === "") {
                throw new RuntimeException("Judul, isi berita, dan tanggal wajib diisi.");
            }

            if (mb_strlen($judul) > 220) {
                throw new RuntimeException("Judul maksimal 220 karakter.");
            }

            if ($kategori === "") {
                $kategori = "Informasi";
            }

            if (mb_strlen($kategori) > 100) {
                throw new RuntimeException("Kategori maksimal 100 karakter.");
            }

            $tanggalObj = DateTime::createFromFormat("Y-m-d", $tanggal);

            if (!$tanggalObj || $tanggalObj->format("Y-m-d") !== $tanggal) {
                throw new RuntimeException("Tanggal berita tidak valid.");
            }

            if (!in_array($status, ["draft", "publish"], true)) {
                throw new RuntimeException("Status berita tidak valid.");
            }

            $gambarBaru = uploadGambarBerita($_FILES["gambar"] ?? null);

            if ($aksi === "tambah") {

                $stmt = $pdo->prepare("
                    INSERT INTO berita
                    (judul, kategori, ringkasan, isi, gambar, tanggal, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");

                $stmt->execute([
                    $judul,
                    $kategori,
                    $ringkasan,
                    $isi,
                    $gambarBaru,
                    $tanggal,
                    $status
                ]);

                $_SESSION["flash_berita"] = [
                    "jenis" => "success",
                    "pesan" => "Berita berhasil ditambahkan."
                ];

            } else {

                if (!$id || $id < 1) {
                    throw new RuntimeException("ID berita tidak valid.");
                }

                $cek = $pdo->prepare("SELECT gambar FROM berita WHERE id = ?");
                $cek->execute([$id]);
                $beritaLama = $cek->fetch();

                if (!$beritaLama) {
                    throw new RuntimeException("Berita yang ingin diedit tidak ditemukan.");
                }

                $gambar = $gambarBaru ?? $beritaLama["gambar"];

                $stmt = $pdo->prepare("
                    UPDATE berita
                    SET judul = ?,
                        kategori = ?,
                        ringkasan = ?,
                        isi = ?,
                        gambar = ?,
                        tanggal = ?,
                        status = ?
                    WHERE id = ?
                ");

                $stmt->execute([
                    $judul,
                    $kategori,
                    $ringkasan,
                    $isi,
                    $gambar,
                    $tanggal,
                    $status,
                    $id
                ]);

                if ($gambarBaru !== null) {
                    hapusGambarBerita($beritaLama["gambar"]);
                }

                $_SESSION["flash_berita"] = [
                    "jenis" => "success",
                    "pesan" => "Berita berhasil diperbarui."
                ];
            }

            header("Location: berita.php");
            exit;
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS BERITA
        |--------------------------------------------------------------------------
        */

        elseif ($aksi === "hapus") {

            $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

            if (!$id || $id < 1) {
                throw new RuntimeException("ID berita tidak valid.");
            }

            $cek = $pdo->prepare("SELECT gambar FROM berita WHERE id = ?");
            $cek->execute([$id]);
            $beritaLama = $cek->fetch();

            if (!$beritaLama) {
                throw new RuntimeException("Berita tidak ditemukan.");
            }

            $stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
            $stmt->execute([$id]);

            hapusGambarBerita($beritaLama["gambar"]);

            $_SESSION["flash_berita"] = [
                "jenis" => "success",
                "pesan" => "Berita berhasil dihapus."
            ];

            header("Location: berita.php");
            exit;
        }

    } catch (Throwable $e) {
        error_log($e->getMessage());

        $pesan = $e instanceof RuntimeException
            ? $e->getMessage()
            : "Terjadi kesalahan saat memproses berita.";

        $jenisPesan = "error";
    }
}

/*
|--------------------------------------------------------------------------
| PESAN SETELAH REDIRECT
|--------------------------------------------------------------------------
*/

if (!empty($_SESSION["flash_berita"])) {
    $pesan = $_SESSION["flash_berita"]["pesan"];
    $jenisPesan = $_SESSION["flash_berita"]["jenis"];
    unset($_SESSION["flash_berita"]);
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA UNTUK FORM EDIT
|--------------------------------------------------------------------------
*/

if (isset($_GET["edit"])) {

    $idEdit = filter_input(INPUT_GET, "edit", FILTER_VALIDATE_INT);

    if ($idEdit && $idEdit > 0) {

        $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
        $stmt->execute([$idEdit]);

        $hasilEdit = $stmt->fetch();

        if ($hasilEdit) {
            $dataEdit = $hasilEdit;
            $modeEdit = true;
        } else {
            $pesan = "Berita tidak ditemukan.";
            $jenisPesan = "error";
        }
    }
}

/*
|--------------------------------------------------------------------------
| STATISTIK BERITA
|--------------------------------------------------------------------------
*/

$statistik = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(status = 'publish') AS publish,
        SUM(status = 'draft') AS draft
    FROM berita
")->fetch();

/*
|--------------------------------------------------------------------------
| DAFTAR BERITA
|--------------------------------------------------------------------------
*/

$daftarBerita = $pdo->query("
    SELECT id, judul, kategori, gambar, tanggal, status
    FROM berita
    ORDER BY created_at DESC, id DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Berita - Admin</title>

    <link rel="stylesheet" href="../css/admin.css">

    <style>
        .berita-admin {
            padding: 28px;
        }

        .berita-admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .berita-admin-header h1 {
            color: #06434A;
            font-size: 25px;
            margin-bottom: 6px;
        }

        .berita-admin-header p {
            color: #71817D;
        }

        .berita-statistik {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .berita-stat-card,
        .berita-panel {
            background: #fff;
            border: 1px solid #E3ECE9;
            border-radius: 10px;
            padding: 20px;
        }

        .berita-stat-card span {
            color: #71817D;
            display: block;
            margin-bottom: 9px;
        }

        .berita-stat-card strong {
            color: #06434A;
            font-size: 27px;
        }

        .berita-panel {
            margin-bottom: 22px;
        }

        .berita-panel h2 {
            color: #06434A;
            font-size: 19px;
            margin-bottom: 20px;
        }

        .berita-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 17px;
        }

        .berita-form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .berita-form-group.full {
            grid-column: 1 / -1;
        }

        .berita-form-group label {
            font-weight: 600;
            color: #344B46;
        }

        .berita-form-group input,
        .berita-form-group select,
        .berita-form-group textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #DCE7E3;
            border-radius: 7px;
            font: inherit;
            outline: none;
        }

        .berita-form-group input:focus,
        .berita-form-group select:focus,
        .berita-form-group textarea:focus {
            border-color: #087568;
        }

        .berita-form-group textarea {
            min-height: 115px;
            resize: vertical;
        }

        .berita-form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .berita-btn {
            display: inline-block;
            border: none;
            border-radius: 7px;
            padding: 10px 16px;
            cursor: pointer;
            text-decoration: none;
            font: inherit;
            text-align: center;
        }

        .berita-btn-primary {
            background: #087568;
            color: white;
        }

        .berita-btn-secondary {
            background: #EDF3F1;
            color: #344B46;
        }

        .berita-btn-danger {
            background: #FCE9E7;
            color: #B42318;
        }

        .berita-alert {
            padding: 13px 16px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .berita-alert.success {
            background: #E7F7EF;
            color: #176B43;
        }

        .berita-alert.error {
            background: #FCE9E7;
            color: #B42318;
        }

        .berita-table-wrap {
            overflow-x: auto;
        }

        .berita-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 720px;
        }

        .berita-table th,
        .berita-table td {
            text-align: left;
            padding: 13px 12px;
            border-bottom: 1px solid #E9EFED;
            vertical-align: middle;
        }

        .berita-table th {
            background: #F5F9F7;
            color: #52645F;
            font-size: 13px;
        }

        .berita-table td {
            color: #344B46;
        }

        .berita-thumb {
            width: 65px;
            height: 48px;
            object-fit: cover;
            border-radius: 6px;
        }

        .berita-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .berita-status.publish {
            background: #E7F7EF;
            color: #176B43;
        }

        .berita-status.draft {
            background: #FFF4DB;
            color: #946200;
        }

        .berita-aksi {
            display: flex;
            gap: 7px;
            align-items: center;
        }

        .berita-aksi form {
            margin: 0;
        }

        .berita-empty {
            text-align: center;
            padding: 30px;
            color: #71817D;
        }

        @media (max-width: 768px) {
            .berita-admin {
                padding: 17px;
            }

            .berita-statistik {
                grid-template-columns: 1fr;
            }

            .berita-form-grid {
                grid-template-columns: 1fr;
            }

            .berita-form-group.full {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>

<?php
$sidebarFile = __DIR__ . "/../includes/sidebar.php";

if (file_exists($sidebarFile)) {
    require $sidebarFile;
}
?>

<main class="main-content berita-admin">

    <div class="berita-admin-header">
        <div>
            <h1>Kelola Berita</h1>
            <p>Tambah dan kelola informasi berita instansi.</p>
        </div>
    </div>

    <?php if ($pesan !== ""): ?>
        <div class="berita-alert <?= e($jenisPesan); ?>">
            <?= e($pesan); ?>
        </div>
    <?php endif; ?>

    <!-- STATISTIK -->

    <div class="berita-statistik">

        <div class="berita-stat-card">
            <span>Total Berita</span>
            <strong><?= (int) ($statistik["total"] ?? 0); ?></strong>
        </div>

        <div class="berita-stat-card">
            <span>Berita Dipublikasikan</span>
            <strong><?= (int) ($statistik["publish"] ?? 0); ?></strong>
        </div>

        <div class="berita-stat-card">
            <span>Berita Draft</span>
            <strong><?= (int) ($statistik["draft"] ?? 0); ?></strong>
        </div>

    </div>

    <!-- FORM BERITA -->

    <section class="berita-panel">

        <h2>
            <?= $modeEdit ? "Edit Berita" : "Tambah Berita Baru"; ?>
        </h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                   value="<?= e($csrfToken); ?>">

            <input type="hidden" name="aksi"
                   value="<?= $modeEdit ? "edit" : "tambah"; ?>">

            <?php if ($modeEdit): ?>
                <input type="hidden" name="id"
                       value="<?= (int) $dataEdit["id"]; ?>">
            <?php endif; ?>

            <div class="berita-form-grid">

                <div class="berita-form-group full">
                    <label for="judul">Judul Berita *</label>
                    <input
                        type="text"
                        id="judul"
                        name="judul"
                        maxlength="220"
                        value="<?= e($dataEdit["judul"]); ?>"
                        placeholder="Masukkan judul berita"
                        required>
                </div>

                <div class="berita-form-group">
                    <label for="kategori">Kategori</label>
                    <input
                        type="text"
                        id="kategori"
                        name="kategori"
                        maxlength="100"
                        value="<?= e($dataEdit["kategori"]); ?>"
                        placeholder="Contoh: Informasi">
                </div>

                <div class="berita-form-group">
                    <label for="tanggal">Tanggal Berita *</label>
                    <input
                        type="date"
                        id="tanggal"
                        name="tanggal"
                        value="<?= e($dataEdit["tanggal"]); ?>"
                        required>
                </div>

                <div class="berita-form-group full">
                    <label for="ringkasan">Ringkasan Berita</label>
                    <textarea
                        id="ringkasan"
                        name="ringkasan"
                        placeholder="Tuliskan ringkasan singkat berita"><?= e($dataEdit["ringkasan"]); ?></textarea>
                </div>

                <div class="berita-form-group full">
                    <label for="isi">Isi Berita *</label>
                    <textarea
                        id="isi"
                        name="isi"
                        style="min-height: 220px;"
                        placeholder="Tuliskan isi berita secara lengkap"
                        required><?= e($dataEdit["isi"]); ?></textarea>
                </div>

                <div class="berita-form-group">
                    <label for="gambar">Gambar Berita</label>
                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,.webp">

                    <small>Format JPG, PNG, WEBP. Maksimal 5 MB.</small>

                    <?php if (!empty($dataEdit["gambar"])): ?>
                        <div style="margin-top: 10px;">
                            <p>Gambar saat ini:</p>
                            <img
                                src="../<?= e($dataEdit["gambar"]); ?>"
                                alt="Gambar berita"
                                style="width:120px; margin-top:8px; border-radius:7px;">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="berita-form-group">
                    <label for="status">Status Publikasi</label>
                    <select id="status" name="status">
                        <option value="draft"
                            <?= $dataEdit["status"] === "draft" ? "selected" : ""; ?>>
                            Draft
                        </option>

                        <option value="publish"
                            <?= $dataEdit["status"] === "publish" ? "selected" : ""; ?>>
                            Publish
                        </option>
                    </select>
                </div>

            </div>

            <div class="berita-form-actions">

                <button type="submit" class="berita-btn berita-btn-primary">
                    <?= $modeEdit ? "Simpan Perubahan" : "Simpan Berita"; ?>
                </button>

                <?php if ($modeEdit): ?>
                    <a href="berita.php"
                       class="berita-btn berita-btn-secondary">
                        Batal Edit
                    </a>
                <?php endif; ?>

            </div>

        </form>

    </section>

    <!-- DAFTAR BERITA -->

    <section class="berita-panel">

        <h2>Daftar Berita</h2>

        <div class="berita-table-wrap">

            <table class="berita-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Gambar</th>
                        <th>Judul Berita</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($daftarBerita) > 0): ?>

                        <?php foreach ($daftarBerita as $nomor => $item): ?>

                            <tr>

                                <td><?= $nomor + 1; ?></td>

                                <td>
                                    <?php if (!empty($item["gambar"])): ?>
                                        <img
                                            class="berita-thumb"
                                            src="../<?= e($item["gambar"]); ?>"
                                            alt="Gambar berita">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <td><?= e($item["judul"]); ?></td>

                                <td><?= e($item["kategori"]); ?></td>

                                <td>
                                    <?= date("d-m-Y", strtotime($item["tanggal"])); ?>
                                </td>

                                <td>
                                    <span class="berita-status <?= e($item["status"]); ?>">
                                        <?= $item["status"] === "publish" ? "Publish" : "Draft"; ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="berita-aksi">

                                        <a
                                            href="berita.php?edit=<?= (int) $item["id"]; ?>"
                                            class="berita-btn berita-btn-secondary">
                                            Edit
                                        </a>

                                        <form method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus berita ini?');">

                                            <input type="hidden"
                                                   name="csrf_token"
                                                   value="<?= e($csrfToken); ?>">

                                            <input type="hidden"
                                                   name="aksi"
                                                   value="hapus">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int) $item["id"]; ?>">

                                            <button type="submit"
                                                    class="berita-btn berita-btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="berita-empty">
                                Belum ada berita. Silakan tambahkan berita baru.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>
</html>
