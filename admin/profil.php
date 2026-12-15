<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_once "../includes/admin-helper.php";

$kolom = [
    'nama_instansi' => ['Nama instansi', 'text'],
    'gambaran'      => ['Gambaran umum', 'textarea'],
    'tugas'         => ['Tugas', 'textarea'],
    'fungsi'        => ['Fungsi', 'textarea'],
    'alamat'        => ['Alamat', 'textarea'],
    'email'         => ['Email', 'email'],
    'telepon'       => ['Telepon', 'text'],
];

// Tabel profil hanya dipakai satu baris
$profil = $pdo->query("SELECT * FROM profil ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC) ?: [];
$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();

    $nilai = [];
    foreach ($kolom as $nama => $k) {
        $nilai[$nama] = trim($_POST[$nama] ?? '');
    }

    if ($nilai['nama_instansi'] === '') {
        $galat = 'Nama instansi wajib diisi.';
    } elseif ($nilai['email'] !== '' && !filter_var($nilai['email'], FILTER_VALIDATE_EMAIL)) {
        $galat = 'Format email tidak valid.';
    } else {
        try {
            $namaKolom = array_keys($nilai);
            if ($profil) {
                $set = implode(', ', array_map(fn($n) => "$n = ?", $namaKolom));
                $q = $pdo->prepare("UPDATE profil SET $set WHERE id = ?");
                $q->execute([...array_values($nilai), $profil['id']]);
            } else {
                $daftar = implode(', ', $namaKolom);
                $tanya = implode(', ', array_fill(0, count($namaKolom), '?'));
                $q = $pdo->prepare("INSERT INTO profil ($daftar) VALUES ($tanya)");
                $q->execute(array_values($nilai));
            }
            pesanLalu('Profil berhasil disimpan.', 'profil.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $galat = 'Profil gagal disimpan. Periksa kembali isian Anda.';
        }
    }

    // Isian tidak hilang jika gagal
    $profil = array_merge($profil, $nilai);
}

awalHalaman('Profil Instansi');
?>
<?php if ($galat): ?><div class="pesan"><?= e($galat); ?></div><?php endif; ?>

<section class="panel">
    <form method="post" class="form-admin">
        <?= csrfInput(); ?>
        <?php foreach ($kolom as $nama => [$label, $tipe]): ?>
            <label for="<?= $nama; ?>"><?= e($label); ?></label>
            <?php if ($tipe === 'textarea'): ?>
                <textarea id="<?= $nama; ?>" name="<?= $nama; ?>" rows="5"><?= e($profil[$nama] ?? ''); ?></textarea>
            <?php else: ?>
                <input type="<?= $tipe; ?>" id="<?= $nama; ?>" name="<?= $nama; ?>" value="<?= e($profil[$nama] ?? ''); ?>">
            <?php endif; ?>
        <?php endforeach; ?>
        <button class="tombol">Simpan Profil</button>
    </form>
</section>
<?php akhirHalaman();