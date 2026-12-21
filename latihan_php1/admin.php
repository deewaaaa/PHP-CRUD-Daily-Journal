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
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    <script>
      $(document).ready(function () {
        var timer;
        var $kolomCari = $("input[name='cari']");

        // Ambil data sesuai kata kunci tanpa reload halaman
        function cariArtikel() {
          $.ajax({
            type: "GET",
            url: "article_search.php",
            data: { keyword: $kolomCari.val() },
            success: function (hasil) {
              $("table tbody").html(hasil);
            },
            error: function () {
              $("table tbody").html('<tr><td colspan="5" class="text-center text-danger">Gagal memuat data, coba login ulang</td></tr>');
            }
          });
        }

        // Hasil muncul otomatis saat mengetik (jeda 300 ms)
        $kolomCari.on("keyup search", function () {
          clearTimeout(timer);
          timer = setTimeout(cariArtikel, 300);
        });

        // Tombol Cari tidak lagi me-reload halaman
        $kolomCari.closest("form").on("submit", function (e) {
          e.preventDefault();
          cariArtikel();
        });
      });
    </script>
  </body>
</html>
