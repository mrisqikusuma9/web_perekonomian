
<?php
require_once __DIR__ ."/../config/database.php";
require_once __DIR__ ."/../includes/auth.php";

// Mengambil data profil
$stmt = $pdo->query("SELECT * FROM profil ORDER BY id ASC LIMIT 1");
$profil = $stmt->fetch();

// Jika data profil belum tersedia
if (!$profil) {
    $stmt = $pdo->prepare("
        INSERT INTO profil (nama_instansi)
        VALUES (?)
    ");
    $stmt->execute([
        "Bagian Perekonomian Sekretariat Daerah Kabupaten Banyuwangi"
    ]);

    $stmt = $pdo->query("SELECT * FROM profil ORDER BY id ASC LIMIT 1");
    $profil = $stmt->fetch();
}

$pesan = "";

// Proses simpan perubahan
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_instansi = trim($_POST["nama_instansi"] ?? "");
    $gambaran = trim($_POST["gambaran"] ?? "");
    $tugas = trim($_POST["tugas"] ?? "");
    $fungsi = trim($_POST["fungsi"] ?? "");
    $alamat = trim($_POST["alamat"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telepon = trim($_POST["telepon"] ?? "");

    if ($nama_instansi === "") {
        $pesan = "Nama instansi wajib diisi.";
    } else {
        $stmt = $pdo->prepare("
            UPDATE profil SET
                nama_instansi = ?,
                gambaran = ?,
                tugas = ?,
                fungsi = ?,
                alamat = ?,
                email = ?,
                telepon = ?
            WHERE id = ?
        ");

        $stmt->execute([
            $nama_instansi,
            $gambaran,
            $tugas,
            $fungsi,
            $alamat,
            $email,
            $telepon,
            $profil["id"]
        ]);

        $pesan = "Profil instansi berhasil diperbarui.";

        // Ambil kembali data terbaru
        $stmt = $pdo->prepare("SELECT * FROM profil WHERE id = ?");
        $stmt->execute([$profil["id"]]);
        $profil = $stmt->fetch();
    }
}

// Fungsi keamanan output
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Instansi | Admin</title>

    <link rel="stylesheet" href="../css/admin.css">
</head>

<body>

<div class="admin-container">

    <?php include "../includes/sidebar.php"; ?>

    <main class="admin-main">

        <div class="admin-header">
            <div>
                <h1>Profil Instansi</h1>
                <p>Kelola informasi profil Bagian Perekonomian.</p>
            </div>
        </div>

        <?php if ($pesan !== ""): ?>
            <div class="alert-success">
                <?= e($pesan); ?>
            </div>
        <?php endif; ?>

        <div class="admin-content">

            <div class="admin-card">

                <div class="admin-card-header">
                    <h2>Informasi Instansi</h2>
                    <p>Perbarui informasi yang ditampilkan pada halaman profil website.</p>
                </div>

                <form method="POST" action="">

                    <div class="form-group">
                        <label>Nama Instansi</label>
                        <input
                            type="text"
                            name="nama_instansi"
                            value="<?= e($profil["nama_instansi"]); ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Gambaran Umum</label>
                        <textarea
                            name="gambaran"
                            rows="6"
                            placeholder="Masukkan gambaran umum instansi..."
                        ><?= e($profil["gambaran"]); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Tugas</label>
                        <textarea
                            name="tugas"
                            rows="5"
                            placeholder="Masukkan tugas instansi..."
                        ><?= e($profil["tugas"]); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Fungsi</label>
                        <textarea
                            name="fungsi"
                            rows="5"
                            placeholder="Masukkan fungsi instansi..."
                        ><?= e($profil["fungsi"]); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        <textarea
                            name="alamat"
                            rows="3"
                            placeholder="Masukkan alamat instansi..."
                        ><?= e($profil["alamat"]); ?></textarea>
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label>Email</label>
                            <input
                                type="email"
                                name="email"
                                value="<?= e($profil["email"]); ?>"
                                placeholder="Email instansi"
                            >
                        </div>

                        <div class="form-group">
                            <label>Nomor Telepon</label>
                            <input
                                type="text"
                                name="telepon"
                                value="<?= e($profil["telepon"]); ?>"
                                placeholder="Nomor telepon instansi"
                            >
                        </div>

                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

</body>
</html>
