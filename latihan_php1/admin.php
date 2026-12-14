<?php
session_start();

// Halaman ini hanya boleh diakses jika session login ada
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

// Token untuk memastikan form dikirim dari halaman ini
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}

include "article_proses.php";   // create, update, delete
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin - My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet" />
  </head>
  <body>
    <nav class="navbar bg-danger-subtle">
      <div class="container">
        <span class="navbar-brand fw-bold">My Daily Journal</span>
        <div>
          <span class="me-2"><?= htmlspecialchars($_SESSION['username']) ?></span>
          <a href="index.php" class="btn btn-outline-secondary btn-sm">Lihat Website</a>
          <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
        </div>
      </div>
    </nav>
    <main class="container py-4">
      <?php include "article.php"; ?>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
