<?php
require_once "../config/database.php";
require_once "../includes/auth.php";
require_once "../includes/admin-helper.php";

$galat = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cekCsrf();
    $userLama = trim($_POST['username_lama'] ?? '');
    $passLama = $_POST['password_lama'] ?? '';
    $nama     = trim($_POST['nama'] ?? '');
    $userBaru = trim($_POST['username'] ?? '');
    $passBaru = $_POST['password_baru'] ?? '';

    $q = $pdo->prepare("SELECT id, password FROM admins WHERE username = ?");
    $q->execute([$userLama]);
    $admin = $q->fetch(PDO::FETCH_ASSOC);

    if (!$admin || !password_verify($passLama, $admin['password'])) {
        $galat = 'Username atau password saat ini salah.';
    } elseif ($nama === '' || $userBaru === '') {
        $galat = 'Nama dan username wajib diisi.';
    } elseif ($passBaru !== '' && strlen($passBaru) < 8) {
        $galat = 'Password baru minimal 8 karakter.';
    } elseif ($passBaru !== ($_POST['password_ulang'] ?? '')) {
        $galat = 'Ulangi password baru tidak sama.';
    } else {
        $hash = $passBaru === '' ? $admin['password'] : password_hash($passBaru, PASSWORD_DEFAULT);
        try {
            $pdo->prepare("UPDATE admins SET nama = ?, username = ?, password = ? WHERE id = ?")
                ->execute([$nama, $userBaru, $hash, $admin['id']]);
            $_SESSION['admin_nama'] = $nama;
            pesanLalu('Akun berhasil diperbarui.', 'pengaturan.php');
        } catch (PDOException $ex) {
            error_log($ex->getMessage());
            $galat = 'Gagal menyimpan. Username mungkin sudah dipakai.';
        }
    }
}

awalHalaman('Pengaturan Akun');
?>
<?php if ($galat): ?><div class="pesan"><?= e($galat); ?></div><?php endif; ?>
<section class="panel">
    <form method="post" class="form-admin">
        <?= csrfInput(); ?>
        <label>Username saat ini</label><input name="username_lama" required>
        <label>Password saat ini</label><input type="password" name="password_lama" required>
        <label>Nama admin</label><input name="nama" value="<?= e($_SESSION['admin_nama'] ?? ''); ?>" required>
        <label>Username baru (isi username lama jika tetap)</label><input name="username" required>
        <label>Password baru (kosongkan jika tidak diganti)</label><input type="password" name="password_baru">
        <label>Ulangi password baru</label><input type="password" name="password_ulang">
        <button class="tombol">Simpan</button>
    </form>
</section>
<?php akhirHalaman();