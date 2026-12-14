
<?php
session_start();

require_once "config/database.php";

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['admin_id'])) {
    header("Location: admin/dashboard.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === "" || $password === "") {
        $error = "Username dan password wajib diisi.";
    } else {

        try {
            $sql = "SELECT id, nama, username, password
                    FROM admins
                    WHERE username = :username
                    LIMIT 1";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':username' => $username
            ]);

            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {

                session_regenerate_id(true);

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_nama'] = $admin['nama'];
                $_SESSION['admin_username'] = $admin['username'];

                header("Location: admin/dashboard.php");
                exit;

            } else {
                $error = "Username atau password salah.";
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $error = "Terjadi kesalahan. Silakan coba kembali.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin - Bagian Perekonomian</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
</head>

<body>

    <div class="login-container">

        <div class="login-box">

            <div class="login-header">
                <img src="assets/logo.png" alt="Logo">

                <h2>Login Administrator</h2>

                <p>
                    Bagian Perekonomian Sekretariat Daerah
                    Kabupaten Banyuwangi
                </p>
            </div>

            <?php if ($error !== ""): ?>
                <div class="login-error">
                    <?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">

                <div class="form-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="login-button">
                    Masuk
                </button>

            </form>

            <div class="login-footer">
                © 2026 Bagian Perekonomian
            </div>

        </div>

    </div>

</body>
</html>
