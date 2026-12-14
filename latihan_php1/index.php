<?php include "koneksi.php"; ?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Journal</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link rel="icon" href="img/logo.png" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
    <style>
      :root { --ink:#172033; --muted:#64748b; --brand:#635bff; --brand-dark:#4338ca; --soft:#f5f6ff; --mint:#e9fbf5; }
      html { scroll-behavior:smooth; scroll-padding-top:78px; }
      body { color:var(--ink); background:#fff; font-family:system-ui,-apple-system,"Segoe UI",sans-serif; }
      section { scroll-margin-top:76px; }
      .navbar { background:rgba(255,255,255,.94)!important; backdrop-filter:blur(12px); box-shadow:0 3px 20px rgba(20,30,70,.07); }
      .navbar-brand { color:var(--brand-dark)!important; font-weight:800; letter-spacing:-.5px; }
      .nav-link { font-weight:600; border-radius:999px; padding-inline:14px!important; transition:.2s; }
      .nav-link:hover,.nav-link:focus { color:var(--brand-dark)!important; background:#efefff; }
      #hero { background:radial-gradient(circle at 85% 15%,#e4e5ff 0,transparent 34%),linear-gradient(135deg,#f5f6ff,#e9fbf5)!important; padding-block:clamp(3rem,8vw,6.5rem)!important; }
      #hero h1 { color:#20264b; max-width:720px; line-height:1.08; letter-spacing:-1.8px; }
      #hero .lead { color:#59627b; font-size:1.15rem; max-width:600px; line-height:1.7; }
      #hero img { width:min(100%,350px); max-height:280px; object-fit:cover; border-radius:28px; box-shadow:0 20px 45px rgba(59,65,130,.18); margin:0 0 1.5rem 2rem; }
      section:not(#hero) { padding-block:clamp(3rem,7vw,5.5rem)!important; }
      section h1 { color:#20264b; letter-spacing:-1px; }
      #article .section-intro,#schedule .section-intro,#profile .section-intro { color:var(--muted); max-width:680px; margin:-.8rem auto 2rem; }
      .card { border:1px solid #e9eaf4; border-radius:20px; overflow:hidden; }
      #article .card { box-shadow:0 8px 28px rgba(30,41,90,.06); transition:transform .22s,box-shadow .22s; }
      #article .card:hover { transform:translateY(-6px); box-shadow:0 16px 35px rgba(30,41,90,.12); }
      #article .card-img-top { height:190px; object-fit:cover; }
      #article .card-title { color:#252b50; font-weight:750; }
      #article .card-footer { background:#fff; border-top:1px solid #f0f1f7; }
      #gallery { background:linear-gradient(135deg,#f5f6ff,#edfdf7)!important; }
      #carouselExample { max-width:900px; margin:auto; border-radius:24px; overflow:hidden; box-shadow:0 15px 40px rgba(30,41,90,.12); }
      #carouselExample img { height:clamp(230px,42vw,470px); object-fit:cover; }
      #schedule { background:#fff; }
      #schedule .card { border-width:1px!important; border-radius:18px; }
      #schedule .card-header { padding:14px 10px; border:0; color:white; letter-spacing:.3px; }
      #schedule .card-header.bg-warning,#schedule .card-header.bg-info { color:#172033!important; }
      #schedule .card-body { padding:1.2rem .9rem; }
      .card-hover { transition:transform .2s ease,box-shadow .2s ease; }
      .card-hover:hover { transform:translateY(-4px); box-shadow:0 .7rem 1.6rem rgba(30,41,90,.13)!important; }
      #profile { background:linear-gradient(135deg,#f0f1ff,#e8fbf5)!important; }
      .profile-photo { width:220px; height:220px; object-fit:cover; }
      #profile .card { border:0; box-shadow:0 14px 40px rgba(30,41,90,.10)!important; }
      #profile .card-title { color:#252b50; font-size:1.25rem; }
      #profile table th { color:#454d70; white-space:nowrap; }
      footer { background:#fff; color:#6b7280; padding-block:2.5rem!important; }
      footer a { text-decoration:none; transition:transform .2s; display:inline-block; }
      footer a:hover { transform:translateY(-3px); }
      footer .bi { color:var(--brand-dark)!important; }

      /* ===== Tugas JavaScript: tanggal & jam ===== */
      #tanggal-jam { display:inline-block; margin-top:1rem; padding:.45rem 1rem; border-radius:999px; background:rgba(255,255,255,.75); color:var(--brand-dark); font-weight:700; font-variant-numeric:tabular-nums; box-shadow:0 4px 14px rgba(59,65,130,.12); }

      /* ===== Tugas JavaScript: scroll to top ===== */
      #btnScrollTop { position:fixed; right:24px; bottom:24px; width:48px; height:48px; border:0; border-radius:50%; background:var(--brand); color:#fff; font-size:1.4rem; line-height:1; display:none; align-items:center; justify-content:center; box-shadow:0 8px 22px rgba(67,56,202,.4); cursor:pointer; z-index:1050; transition:transform .2s,background .2s; }
      #btnScrollTop:hover { background:var(--brand-dark); transform:translateY(-3px); }

      /* ===== Tugas JavaScript: theme switcher ===== */
      .theme-btn { display:inline-flex; align-items:center; gap:6px; font-weight:600; border-radius:999px; }
      body.dark-mode { background:#0f1424; color:#e5e7f0; }
      body.dark-mode .navbar { background:rgba(15,20,36,.94)!important; box-shadow:0 3px 20px rgba(0,0,0,.45); }
      body.dark-mode .navbar-brand { color:#a9a4ff!important; }
      body.dark-mode .nav-link { color:#d7daee!important; }
      body.dark-mode .nav-link:hover,body.dark-mode .nav-link:focus { color:#fff!important; background:#262c4d; }
      body.dark-mode .navbar-toggler { border-color:#3a4170; }
      body.dark-mode .navbar-toggler-icon { filter:invert(1); }
      body.dark-mode #hero { background:radial-gradient(circle at 85% 15%,#222759 0,transparent 34%),linear-gradient(135deg,#12172b,#0d1f26)!important; }
      body.dark-mode #hero h1,body.dark-mode section h1 { color:#f1f2ff; }
      body.dark-mode #hero .lead { color:#aab0c8; }
      body.dark-mode #tanggal-jam { background:rgba(255,255,255,.1); color:#c9c6ff; box-shadow:none; }
      body.dark-mode #gallery,body.dark-mode #profile { background:linear-gradient(135deg,#12172b,#0d1f26)!important; }
      body.dark-mode #schedule { background:#0f1424; }
      body.dark-mode .card { background:#171d36; border-color:#2a3157; color:#e5e7f0; }
      body.dark-mode #article .card-title,body.dark-mode #profile .card-title { color:#f1f2ff; }
      body.dark-mode .card-footer { background:#171d36!important; border-top-color:#2a3157!important; }
      body.dark-mode .text-body-secondary { color:#9aa3c0!important; }
      body.dark-mode #profile table th { color:#c9cde6; }
      body.dark-mode .table { --bs-table-color:#e5e7f0; --bs-table-bg:transparent; color:#e5e7f0; }
      body.dark-mode footer { background:#0b0f1e; color:#9aa3c0; }
      body.dark-mode footer .bi { color:#a9a4ff!important; }
      body.dark-mode #btnScrollTop { background:#a9a4ff; color:#0f1424; }
      @media (max-width:991.98px) { .theme-switcher { padding:.5rem 14px; } }
      @media (max-width:767.98px) {
        #hero .d-sm-flex { text-align:center; }
        #hero img { margin:0 auto 2rem; }
        #hero h1 { font-size:clamp(2.35rem,10vw,3.5rem); }
        #schedule .card { max-width:430px; margin-inline:auto; }
        #profile .profile-photo { width:190px; height:190px; margin-bottom:.25rem; }
        #profile .table { width:100%!important; font-size:.88rem; }
        #profile .table th { text-align:left!important; }
      }
    </style>
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top">
      <div class="container">
        <a class="navbar-brand" href="#">Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#profile">Profile</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php">Login</a>
            </li>
            <li class="nav-item d-flex align-items-center gap-2 theme-switcher ms-lg-2">
              <button id="btnDark" type="button" class="btn btn-dark btn-sm theme-btn">
                <i class="bi bi-moon-stars-fill"></i> Dark
              </button>
              <button id="btnLight" type="button" class="btn btn-danger btn-sm theme-btn">
                <i class="bi bi-brightness-high-fill"></i> Light
              </button>
            </li>
          </ul>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center text-sm-start p-5 bg-danger-subtle">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/banner.jpg" class="img-fluid" width="300" alt="Banner Daily Journal" />
          <div>
            <h1 class="fw-bold display-4">
              Daily Routine Kuliah, One Day at a Time
            </h1>
            <h4 class="lead display-6">
              Cerita tentang rutinitas mahasiswa Teknik Informatika dari memulai pagi, mengikuti kelas, mengerjakan tugas, sampai menutup hari dengan evaluasi.
            </h4>
            <div id="tanggal-jam"></div>
          </div>
        </div>
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
        <?php
        $hasil = $conn->query("SELECT * FROM article ORDER BY tanggal DESC, id DESC");
        while ($row = $hasil->fetch_assoc()):
        ?>
        <div class="col">
          <div class="card h-100">
            <?php if ($row['gambar'] != "" && is_file("img/" . $row['gambar'])): ?>
              <img src="img/<?= htmlspecialchars($row['gambar']) ?>" class="card-img-top" alt="<?= htmlspecialchars($row['judul']) ?>" />
            <?php endif; ?>
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($row['judul']) ?></h5>
              <p class="card-text"><?= nl2br(htmlspecialchars($row['isi'])) ?></p>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary"><?= htmlspecialchars($row['tanggal']) ?> oleh <?= htmlspecialchars($row['username']) ?></small>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="img/foto1.jpg" class="d-block w-100" alt="Memulai Pagi" />
          </div>
          <div class="carousel-item">
            <img src="img/foto2.jpg" class="d-block w-100" alt="Belajar di Kelas" />
          </div>
          <div class="carousel-item">
            <img src="img/foto3.jpg" class="d-block w-100" alt="Mengerjakan Tugas" />
          </div>
          <div class="carousel-item">
            <img src="img/foto4.jpg" class="d-block w-100" alt="Waktu Bersama Teman" />
          </div>
          <div class="carousel-item">
            <img src="img/foto5.jpg" class="d-block w-100" alt="Evaluasi Malam" />
          </div>
          </div>
          <button
            class="carousel-control-prev"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="prev"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            class="carousel-control-next"
            type="button"
            data-bs-target="#carouselExample"
            data-bs-slide="next"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

   
    <!-- schedule begin -->
    <section id="schedule" class="text-center p-5">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Jadwal Kuliah</h1>
        <!-- 1 kolom di bawah medium, 4 kolom mulai medium; baris terakhir rata tengah -->
        <div class="row row-cols-1 row-cols-md-4 g-3 justify-content-center">
        <div class="col">
          <div class="card h-100 border-primary shadow-sm card-hover">
            <div class="card-header bg-primary  fw-bold">Senin</div>
            <div class="card-body">
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>07:00 - 09:30</p>
              <p class="mb-0">Logika Informatika</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.3.8</small>
              <hr class="my-2" />
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>09:30 - 12:00</p>
              <p class="mb-0">Probabilitas dan Statistik</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.4.1</small>
              <hr class="my-2" />
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>16:20 - 18:00</p>
              <p class="mb-0">Basis Data</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.4.9</small>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-success shadow-sm card-hover">
            <div class="card-header bg-success  fw-bold">Selasa</div>
            <div class="card-body">
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>14:10 - 15:50</p>
              <p class="mb-0">Pemrograman Berbasis Web</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.7.1</small>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-danger shadow-sm card-hover">
            <div class="card-header bg-danger  fw-bold">Rabu</div>
            <div class="card-body">
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>09:30 - 12:00</p>
              <p class="mb-0">Rekayasa Perangkat Lunak</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.5.10</small>
              <hr class="my-2" />
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>12:30 - 15:00</p>
              <p class="mb-0">Kriptografi</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Kulino</small>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-warning shadow-sm card-hover">
            <div class="card-header bg-warning text-dark fw-bold">Kamis</div>
            <div class="card-body">
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>08:40 - 10:20</p>
              <p class="mb-0">Basis Data</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.7.1</small>
              <hr class="my-2" />
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>12:30 - 15:00</p>
              <p class="mb-0">Sistem Operasi</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Ruang H.3.1</small>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-info shadow-sm card-hover">
            <div class="card-header bg-info text-dark fw-bold">Jumat</div>
            <div class="card-body">
              <p class="mb-0 fw-semibold"><i class="bi bi-clock me-1"></i>09:30 - 12:00</p>
              <p class="mb-0">Penambangan Data</p>
              <small class="text-body-secondary"><i class="bi bi-geo-alt me-1"></i>Kulino</small>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-secondary shadow-sm card-hover">
            <div class="card-header bg-secondary  fw-bold">Sabtu</div>
            <div class="card-body">
              <p class="mb-0 text-body-secondary py-4"><i class="bi bi-emoji-smile me-1"></i>Libur Boss</p>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card h-100 border-dark shadow-sm card-hover">
            <div class="card-header bg-dark  fw-bold">Minggu</div>
            <div class="card-body">
              <p class="mb-0 text-body-secondary py-4"><i class="bi bi-emoji-smile me-1"></i>Liburr Boss</p>
            </div>
          </div>
        </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- profile begin -->
    <section id="profile" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Profil</h1>
        <!-- di bawah medium: foto di atas, card di bawah foto; medium up: foto di kiri, card di kanan -->
        <div class="row align-items-center justify-content-center g-4">
          <div class="col-12 col-md-4 text-center">
            <img
              src="img/profil.jpg"
              class="rounded-circle img-fluid border border-4 border-white shadow profile-photo"
              alt="Foto Dewangga Putra Kalenaya"
            />
          </div>
          <div class="col-12 col-md-6 col-lg-5">
            <div class="card shadow-sm card-hover">
              <div class="card-body">
                <h5 class="card-title fw-bold mb-0">Dewangga Putra Kalenaya</h5>
                <p class="card-subtitle text-body-secondary mb-3"><small>Mahasiswa Teknik Informatika</small></p>
                <div class="table-responsive">
                  <table class="table table-borderless table-sm mx-auto w-auto text-start w-20">
                    <tbody>
                      <tr><th scope="row" class="text-md-end"><i class="bi bi-person-badge me-1"></i>NIM</th><td>: A11.2025.16607</td></tr>
                      <tr><th scope="row" class="text-md-end"><i class="bi bi-mortarboard me-1"></i>Program Studi</th><td>: Teknik Informatika</td></tr>
                      <tr><th scope="row" class="text-md-end"><i class="bi bi-envelope me-1"></i>Email</th><td>:111202516607@mhs.dinus.ac.id</td></tr>
                      <tr><th scope="row" class="text-md-end"><i class="bi bi-telephone me-1"></i>Telepon</th><td>: 082136829885</td></tr>
                      <tr><th scope="row" class="text-md-end"><i class="bi bi-geo-alt me-1"></i>Alamat</th><td>: Perum Bukit Sukorejo</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- profile end -->

    <!-- footer begin -->
    <footer class="text-center p-5">
      <div>
        <!-- Link Instagram -->
        <a href="https://www.instagram.com/kldewap?exln=ZWVlYWlrN2Z2MnB2" target="_blank" rel="noopener noreferrer">
          <i class="bi bi-instagram h2 p-2 text-dark"></i>
        </a>
        
        <!-- Link TikTok -->
        <a href="https://tiktok.com/@deakjsksja" target="_blank" rel="noopener noreferrer">
          <i class="bi bi-tiktok h2 p-2 text-dark"></i>
        </a>
        
        <!-- Link WhatsApp -->
        <a href="https://wa.me/6282136829885" target="_blank" rel="noopener noreferrer">
          <i class="bi bi-whatsapp h2 p-2 text-dark"></i>
        </a>
      </div>
      <div>Dewangga Putra Kalenaya &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- scroll to top begin -->
    <button id="btnScrollTop" type="button" aria-label="Kembali ke atas" title="Kembali ke atas">
      <i class="bi bi-arrow-up"></i>
    </button>
    <!-- scroll to top end -->

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>
    <script>
      // ===== 1. Tanggal dan jam (diperbarui tiap detik) =====
      function tampilkanTanggalJam() {
        const sekarang = new Date();
        const pad = (n) => String(n).padStart(2, "0");
        const tanggal =
          pad(sekarang.getDate()) + "/" + pad(sekarang.getMonth() + 1) + "/" + sekarang.getFullYear();
        const jam =
          pad(sekarang.getHours()) + ":" + pad(sekarang.getMinutes()) + ":" + pad(sekarang.getSeconds());
        document.getElementById("tanggal-jam").textContent = tanggal + " " + jam;
      }
      tampilkanTanggalJam();
      setInterval(tampilkanTanggalJam, 1000);

      // ===== 2. Scroll to top =====
      const btnScrollTop = document.getElementById("btnScrollTop");
      window.addEventListener("scroll", function () {
        btnScrollTop.style.display = window.scrollY > 300 ? "flex" : "none";
      });
      btnScrollTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      // ===== 3. Theme switcher (Dark / Light) =====
      const btnDark = document.getElementById("btnDark");
      const btnLight = document.getElementById("btnLight");

      function setTheme(tema) {
        const gelap = tema === "dark";
        document.body.classList.toggle("dark-mode", gelap);
        document.documentElement.setAttribute("data-bs-theme", gelap ? "dark" : "light");
        btnDark.classList.toggle("active", gelap);
        btnLight.classList.toggle("active", !gelap);
        try { localStorage.setItem("theme", tema); } catch (e) {}
      }

      btnDark.addEventListener("click", function () { setTheme("dark"); });
      btnLight.addEventListener("click", function () { setTheme("light"); });

      // default theme = light (atau pakai pilihan terakhir)
      let temaTersimpan = "light";
      try { temaTersimpan = localStorage.getItem("theme") || "light"; } catch (e) {}
      setTheme(temaTersimpan);
    </script>
  </body>
</html>
