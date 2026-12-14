
<?php
require_once "config/database.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($nama === "" || $username === "" || $password === "") {
        $pesan = "Semua kolom wajib diisi.";

    } elseif (strlen($password) < 10) {
        $pesan = "Password minimal 10 karakter.";

    } else {
        try {
            // Periksa apakah username sudah digunakan
            $cek = $pdo->prepare(
                "SELECT id FROM admins WHERE username = ?"
            );
            $cek->execute([$username]);

            if ($cek->fetch()) {
                $pesan = "Username sudah digunakan.";

            } else {
                // Hash password
                $hashPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                // Simpan akun ke database
                $sql = "INSERT INTO admins
                        (nama, username, password)
                        VALUES (?, ?, ?)";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    $nama,
                    $username,
                    $hashPassword
                ]);

                $pesan = "Akun administrator berhasil dibuat.";
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat membuat akun.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buat Administrator</title>
</head>
<body>

    <h2>Buat Akun Administrator</h2>

    <?php if ($pesan !== ""): ?>
        <p><?= htmlspecialchars($pesan); ?></p>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Administrator</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password"
               minlength="10" required>
        <br><br>

        <button type="submit">Buat Akun</button>

    </form>

</body>
</html>
