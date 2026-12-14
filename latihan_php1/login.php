<?php
// Session harus dimulai paling awal, sebelum output HTML apa pun
session_start();
include "koneksi.php";

// Jika sudah login, langsung ke admin
if (isset($_SESSION['username'])) {
    header("Location: admin.php");
    exit;
}

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST['user'] ?? "");
    $password = md5($_POST['pass'] ?? "");

    // Prepared statement: mencegah SQL Injection
    $stmt = $conn->prepare("SELECT username FROM user WHERE username=? AND password=?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $hasil = $stmt->get_result();
    $row   = $hasil->fetch_array(MYSQLI_ASSOC);
    $stmt->close();

    if (!empty($row)) {
        // Data cocok -> simpan ke session
        $_SESSION['username'] = $row['username'];
        header("Location: admin.php");
        exit;
    } else {
        $pesan = "Username dan Password Salah";
    }
}
$conn->close();
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login - My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <style>
      body { min-height:100vh; background:#f8d7da; font-family:system-ui,-apple-system,"Segoe UI",sans-serif; }
      .login-card { max-width:420px; width:100%; border:0; border-radius:28px; box-shadow:0 14px 40px rgba(30,41,90,.18); }
      .login-card .bi-person-circle { font-size:3.2rem; color:#212529; line-height:1; }
      .login-card .form-control { border-radius:999px; padding:.65rem 1rem; }
      .login-card .btn { border-radius:999px; }
    </style>
  </head>
  <body class="d-flex flex-column justify-content-center align-items-center p-3">
    <div class="card login-card p-4">
      <div class="text-center">
        <i class="bi bi-person-circle"></i>
        <p class="mt-1 mb-2">My Daily Journal</p>
        <hr />
      </div>
      <form method="post" action="login.php" autocomplete="off">
        <div class="mb-3">
          <input type="text" name="user" class="form-control" placeholder="Username" required autofocus
                 value="<?= htmlspecialchars($_POST['user'] ?? '') ?>" />
        </div>
        <div class="mb-3">
          <input type="password" name="pass" class="form-control" placeholder="Password" required />
        </div>
        <button type="submit" class="btn btn-danger w-100">Login</button>
      </form>
      <?php if ($pesan != ""): ?>
        <div class="alert alert-danger text-center py-2 mt-3 mb-0" role="alert"><?= $pesan ?></div>
      <?php endif; ?>
      <div class="text-center mt-3">
        <a href="index.php" class="small text-decoration-none text-secondary">
          <i class="bi bi-arrow-left"></i> Kembali ke Home
        </a>
      </div>
    </div>
    <div class="mt-3 small text-dark">user : Dewangga<br />pass : males</div>
  </body>
</html>
