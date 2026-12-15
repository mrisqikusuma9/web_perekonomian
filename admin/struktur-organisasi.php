<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_once "../includes/admin-helper.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $q = $pdo->prepare("UPDATE pegawai SET jabatan = ?, bidang = ?, urutan = ? WHERE id = ?");
    foreach ((array) ($_POST['pegawai'] ?? []) as $id => $p) {
        $jabatan = trim($p['jabatan'] ?? '');
        if ($jabatan !== '') {
            $q->execute([$jabatan, trim($p['bidang'] ?? ''), (int) ($p['urutan'] ?? 0), (int) $id]);
        }
    }
    pesanLalu('Struktur organisasi disimpan.', 'struktur-organisasi.php');
}

$pegawai = $pdo->query("SELECT id, nama, jabatan, bidang, urutan FROM pegawai WHERE aktif = 1 ORDER BY urutan, id")
    ->fetchAll(PDO::FETCH_ASSOC);
awalHalaman('Struktur Organisasi');
?>
<section class="panel">
    <p>Angka urutan yang lebih kecil tampil lebih dulu. Tambah pegawai baru lewat <a href="pegawai.php">Data Pegawai</a>.</p>
    <?php if ($pegawai): ?>
        <form method="post">
            <?= csrfInput(); ?>
            <div class="tabel-wrap">
                <table class="tabel">
                    <tr><th>Urutan</th><th>Nama</th><th>Jabatan</th><th>Bidang</th></tr>
                    <?php foreach ($pegawai as $p): $n = 'pegawai[' . (int) $p['id'] . ']'; ?>
                        <tr>
                            <td><input type="number" name="<?= $n; ?>[urutan]" value="<?= (int) $p['urutan']; ?>" style="width:70px"></td>
                            <td><?= e($p['nama']); ?></td>
                            <td><input name="<?= $n; ?>[jabatan]" value="<?= e($p['jabatan']); ?>" required></td>
                            <td><input name="<?= $n; ?>[bidang]" value="<?= e($p['bidang']); ?>"></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
            <button class="tombol">Simpan Struktur</button>
        </form>
    <?php else: ?>
        <p>Belum ada pegawai aktif.</p>
    <?php endif; ?>
</section>
<?php akhirHalaman();