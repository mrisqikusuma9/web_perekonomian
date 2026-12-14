
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin</title>
</head>
<body>

  <h2>Login Administrator</h2>

  <form id="formLogin">
    <input type="text" id="username"
           placeholder="Username" required>

    <input type="password" id="password"
           placeholder="Password" required>

    <button type="submit">Masuk</button>
  </form>

  <script>
    document.getElementById("formLogin")
      .addEventListener("submit", function(e) {
        e.preventDefault();

        const username =
          document.getElementById("username").value;

        const password =
          document.getElementById("password").value;

        if (username === "admin" && password === "admin123") {
          window.location.href = "admin/dashboard.php";
        } else {
          alert("Username atau password salah!");
        }
      });
  </script>

</body>
</html>
