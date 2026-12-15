<?php
// Fungsi bersama untuk halaman admin. Dipanggil setelah database.php dan auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function e($teks) {
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function csrfInput() {
    return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">';
}

function cekCsrf() {
    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Sesi formulir tidak valid atau file terlalu besar. Kembali lalu muat ulang halaman.');
    }
}

function pesanLalu($teks, $halaman) {
    $_SESSION['pesan'] = $teks;
    header("Location: $halaman");
    exit;
}

// Upload gambar. Mengembalikan nama file baru, atau null jika tidak ada file
function uploadGambar($nama, $folder) {
    $file = $_FILES[$nama] ?? null;
    if (!$file || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
        throw new RuntimeException('Upload gagal. Ukuran gambar maksimal 2 MB.');
    }
    $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!isset($jenis[$mime])) {
        throw new RuntimeException('Gambar harus berformat JPG, PNG, atau WEBP.');
    }
    $tujuan = __DIR__ . "/../uploads/$folder/";
    if (!is_dir($tujuan)) {
        mkdir($tujuan, 0755, true);
    }
    $namaBaru = bin2hex(random_bytes(12)) . '.' . $jenis[$mime];
    if (!move_uploaded_file($file['tmp_name'], $tujuan . $namaBaru)) {
        throw new RuntimeException('Gambar tidak bisa disimpan.');
    }
    return $namaBaru;
}

function hapusGambar($namaFile, $folder) {
    $path = __DIR__ . "/../uploads/$folder/" . basename((string) $namaFile);
    if ($namaFile && is_file($path)) {
        unlink($path);
    }
}

function awalHalaman($judul) {
    $pesan = $_SESSION['pesan'] ?? '';
    unset($_SESSION['pesan']);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judul); ?> - Admin Bagian Perekonomian</title>
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .content .panel { margin-bottom: 24px; }
        .form-admin label { display: block; margin: 14px 0 6px; font-weight: 600; }
        .form-admin input:not([type=hidden]), .form-admin select, .form-admin textarea {
            width: 100%; box-sizing: border-box; padding: 10px 12px;
            border: 1px solid #cfdcda; border-radius: 6px; font: inherit; }
        .tombol { display: inline-block; margin-top: 16px; padding: 10px 18px; border: 0;
            border-radius: 6px; background: #087568; color: #fff; font: inherit;
            cursor: pointer; text-decoration: none; }
        .tombol.hapus { background: #b83c3c; }
        .aksi { display: flex; gap: 8px; align-items: center; }
        .aksi .tombol { margin: 0; padding: 7px 12px; }
        .tabel-wrap { overflow-x: auto; }
        .tabel { width: 100%; border-collapse: collapse; margin-top: 12px; }
        .tabel th, .tabel td { padding: 10px; border-bottom: 1px solid #e3ecea; text-align: left; }
        .tabel img { width: 72px; height: 54px; object-fit: cover; }
        .tabel input { padding: 7px; border: 1px solid #cfdcda; border-radius: 6px; }
        .pesan { padding: 12px 16px; margin-bottom: 20px; background: #e2f6ee; color: #06434a; border-radius: 6px; }
    </style>
</head>
<body>
<div class="admin-layout">
    <?php require __DIR__ . "/sidebar.php"; ?>
    <main class="main-content">
        <header class="topbar"><div><h2><?= e($judul); ?></h2></div></header>
        <section class="content">
            <?php if ($pesan): ?><div class="pesan"><?= e($pesan); ?></div><?php endif; ?>
    <?php
}

function akhirHalaman() {
    echo '</section></main></div></body></html>';
}

/*
 * Tambah, edit, hapus untuk satu tabel.
 * $kolom = [nama_kolom => [label, tipe, wajib, pilihan]]
 * Nama tabel dan kolom hanya berasal dari kode, bukan dari pengguna.
 */
function kelola($pdo, $judul, $tabel, $kolom, $folder, $urut) {
    $halaman = basename($_SERVER['PHP_SELF']);
    $galat = '';
    $id = (int) ($_GET['edit'] ?? 0);
    $data = [];
    $kolomGambar = array_search('file', array_combine(array_keys($kolom), array_column($kolom, 1)), true);

    if ($id) {
        $q = $pdo->prepare("SELECT * FROM `$tabel` WHERE id = ?");
        $q->execute([$id]);
        $data = $q->fetch(PDO::FETCH_ASSOC) ?: [];
        if (!$data) {
            $id = 0;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        cekCsrf();

        if (isset($_POST['hapus'])) {
            $q = $pdo->prepare("SELECT * FROM `$tabel` WHERE id = ?");
            $q->execute([(int) $_POST['hapus']]);
            $lama = $q->fetch(PDO::FETCH_ASSOC);
            if ($lama) {
                $pdo->prepare("DELETE FROM `$tabel` WHERE id = ?")->execute([$lama['id']]);
                hapusGambar($lama[$kolomGambar] ?? null, $folder);
            }
            pesanLalu('Data berhasil dihapus.', $halaman);
        }

        $nilai = [];
        $baru = null;
        try {
            foreach ($kolom as $nama => $k) {
                [$label, $tipe, $wajib] = $k;
                if ($tipe === 'file') {
                    continue;
                }
                $isi = trim((string) ($_POST[$nama] ?? ''));
                if ($wajib && $isi === '') {
                    throw new RuntimeException("$label wajib diisi.");
                }
                if ($tipe === 'select' && !array_key_exists($isi, $k[3])) {
                    throw new RuntimeException("$label tidak valid.");
                }
                if ($tipe === 'number') {
                    $isi = (int) $isi;
                }
                if ($tipe === 'date' && $isi === '') {
                    $isi = null;
                }
                $nilai[$nama] = $isi;
                $data[$nama] = $isi;
            }

            if ($kolomGambar) {
                $baru = uploadGambar($kolomGambar, $folder);
                if ($baru) {
                    $nilai[$kolomGambar] = $baru;
                } elseif (!$id && $kolom[$kolomGambar][2]) {
                    throw new RuntimeException('Gambar wajib dipilih.');
                }
            }

            $nama = array_keys($nilai);
            if ($id) {
                $set = implode(', ', array_map(fn($n) => "`$n` = ?", $nama));
                $q = $pdo->prepare("UPDATE `$tabel` SET $set WHERE id = ?");
                $q->execute([...array_values($nilai), $id]);
                if ($baru) {
                    hapusGambar($data[$kolomGambar] ?? null, $folder);
                }
            } else {
                $daftar = implode(', ', array_map(fn($n) => "`$n`", $nama));
                $tanya = implode(', ', array_fill(0, count($nama), '?'));
                $q = $pdo->prepare("INSERT INTO `$tabel` ($daftar) VALUES ($tanya)");
                $q->execute(array_values($nilai));
            }
            pesanLalu('Data berhasil disimpan.', $halaman);
        } catch (RuntimeException $ex) {
            // PDOException juga termasuk RuntimeException
            if ($baru) {
                hapusGambar($baru, $folder);
            }
            if ($ex instanceof PDOException) {
                error_log($ex->getMessage());
                $galat = 'Data gagal disimpan. Periksa kembali isian Anda.';
            } else {
                $galat = $ex->getMessage();
            }
        }
    }

    $semua = $pdo->query("SELECT * FROM `$tabel` ORDER BY $urut")->fetchAll(PDO::FETCH_ASSOC);
    awalHalaman($judul);
    ?>
    <?php if ($galat): ?><div class="pesan"><?= e($galat); ?></div><?php endif; ?>

    <section class="panel">
        <div class="panel-header"><h3><?= $id ? 'Edit' : 'Tambah'; ?> Data</h3></div>
        <form method="post" enctype="multipart/form-data" class="form-admin">
            <?= csrfInput(); ?>
            <?php foreach ($kolom as $nama => $k): [$label, $tipe, $wajib] = $k; $isi = $data[$nama] ?? ''; ?>
                <label for="<?= $nama; ?>"><?= e($label); ?></label>
                <?php if ($tipe === 'textarea'): ?>
                    <textarea id="<?= $nama; ?>" name="<?= $nama; ?>" rows="5"><?= e($isi); ?></textarea>
                <?php elseif ($tipe === 'select'): ?>
                    <select id="<?= $nama; ?>" name="<?= $nama; ?>">
                        <?php foreach ($k[3] as $v => $teks): ?>
                            <option value="<?= e($v); ?>" <?= (string) $isi === (string) $v ? 'selected' : ''; ?>><?= e($teks); ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($tipe === 'file'): ?>
                    <input type="file" id="<?= $nama; ?>" name="<?= $nama; ?>" accept="image/jpeg,image/png,image/webp"
                        <?= $wajib && !$id ? 'required' : ''; ?>>
                    <small>JPG, PNG, atau WEBP, maksimal 2 MB.<?= $id ? ' Kosongkan jika tidak diganti.' : ''; ?></small>
                <?php else: ?>
                    <input type="<?= $tipe; ?>" id="<?= $nama; ?>" name="<?= $nama; ?>" value="<?= e($isi); ?>" <?= $wajib ? 'required' : ''; ?>>
                <?php endif; ?>
            <?php endforeach; ?>
            <button class="tombol">Simpan</button>
            <?php if ($id): ?><a class="tombol" href="<?= e($halaman); ?>">Batal</a><?php endif; ?>
        </form>
    </section>

    <section class="panel">
        <div class="panel-header"><h3>Daftar Data</h3></div>
        <div class="tabel-wrap">
            <table class="tabel">
                <tr>
                    <?php foreach ($kolom as $k): if ($k[1] !== 'textarea'): ?><th><?= e($k[0]); ?></th><?php endif; endforeach; ?>
                    <th>Aksi</th>
                </tr>
                <?php foreach ($semua as $baris): ?>
                    <tr>
                        <?php foreach ($kolom as $nama => $k): if ($k[1] === 'textarea') continue; ?>
                            <td>
                                <?php if ($k[1] === 'file'): ?>
                                    <?php if ($baris[$nama]): ?><img src="../uploads/<?= $folder; ?>/<?= rawurlencode(basename($baris[$nama])); ?>" alt=""><?php endif; ?>
                                <?php elseif ($k[1] === 'select'): ?>
                                    <?= e($k[3][$baris[$nama]] ?? $baris[$nama]); ?>
                                <?php else: ?>
                                    <?= e($baris[$nama]); ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <td>
                            <div class="aksi">
                                <a class="tombol" href="?edit=<?= (int) $baris['id']; ?>">Edit</a>
                                <form method="post" onsubmit="return confirm('Hapus data ini?')">
                                    <?= csrfInput(); ?>
                                    <button class="tombol hapus" name="hapus" value="<?= (int) $baris['id']; ?>">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
        <?php if (!$semua): ?><p>Belum ada data.</p><?php endif; ?>
    </section>
    <?php
    akhirHalaman();
}