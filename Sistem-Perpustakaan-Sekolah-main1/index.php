<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/de8de52639.js" crossorigin="anonymous"></script>
  <link rel="stylesheet" href="style/modern-style.css">
  <title>CakraPerpus - Perpustakaan Digital Modern</title>
  <link rel="icon" href="assets/logoUrl.png" type="image/png">
</head>
<body>
  <!-- Navbar Modern -->
  <nav class="navbar navbar-modern fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand-modern" href="#">
        <img src="assets/Download_Book_reading_logo_and_symbols_template_icons_for_free-removebg-preview.png" alt="logo">
        <span class="brand-text">CakraPerpus</span>
      </a>
      <div class="nav-links d-none d-md-flex">
        <a class="nav-link-modern" href="#homeSection">Beranda</a>
        <a class="nav-link-modern" href="#aboutSection">Tentang</a>
        <a class="nav-link-modern" href="#featureSection">Fitur</a>
        <a class="nav-link-modern" href="#footer">Kontak</a>
        <a class="btn-modern btn-primary-modern" href="sign/link_login.html">
          <i class="fa-solid fa-arrow-right-to-bracket"></i>
          Masuk
        </a>
      </div>
      <!-- Mobile Toggle -->
      <button class="btn d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <i class="fa-solid fa-bars fa-lg"></i>
      </button>
    </div>
  </nav>

  <!-- Mobile Menu Offcanvas -->
  <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title gradient-text fw-bold">CakraPerpus</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
      <div class="d-flex flex-column gap-3">
        <a class="nav-link-modern" href="#homeSection" data-bs-dismiss="offcanvas">Beranda</a>
        <a class="nav-link-modern" href="#aboutSection" data-bs-dismiss="offcanvas">Tentang</a>
        <a class="nav-link-modern" href="#featureSection" data-bs-dismiss="offcanvas">Fitur</a>
        <a class="nav-link-modern" href="#footer" data-bs-dismiss="offcanvas">Kontak</a>
        <hr>
        <a class="btn-modern btn-primary-modern" href="sign/link_login.html">
          <i class="fa-solid fa-arrow-right-to-bracket"></i>
          Masuk
        </a>
      </div>
    </div>
  </div>

  <!-- Hero Section -->
  <section id="homeSection" class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6 hero-content fade-in">
          <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill">
            <i class="fa-solid fa-sparkles me-1"></i> Perpustakaan Digital Modern
          </span>
          <h1 class="hero-title">
            <span class="gradient-text">Cakra</span>Perpus
          </h1>
          <p class="hero-subtitle">
            Temukan dunia pengetahuan di ujung jari Anda. Perpustakaan online CakraPerpus membawa Anda ke dunia buku digital yang tak terbatas.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a class="btn-modern btn-primary-modern" href="sign/link_login.html">
              <i class="fa-solid fa-rocket"></i>
              Mulai Sekarang
            </a>
            <a class="btn-modern btn-outline-modern" href="#aboutSection">
              <i class="fa-solid fa-info-circle"></i>
              Pelajari Lebih
            </a>
          </div>
          <div class="d-flex gap-4 mt-5 pt-3">
            <div class="text-center">
              <h3 class="gradient-text fw-bold mb-0">1000+</h3>
              <small class="text-muted">Buku Tersedia</small>
            </div>
            <div class="text-center">
              <h3 class="gradient-text fw-bold mb-0">500+</h3>
              <small class="text-muted">Member Aktif</small>
            </div>
            <div class="text-center">
              <h3 class="gradient-text fw-bold mb-0">24/7</h3>
              <small class="text-muted">Akses Online</small>
            </div>
          </div>
        </div>
        <div class="col-lg-6 hero-image mt-5 mt-lg-0">
          <img src="assets/logoDashboard-transformed.jpeg" alt="Hero Image" class="img-fluid rounded-4">
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section" id="aboutSection">
    <div class="container">
      <div class="section-header">
        <span class="badge bg-primary bg-opacity-10 text-primary mb-3 px-3 py-2 rounded-pill">
          <i class="fa-solid fa-heart me-1"></i> Tentang Kami
        </span>
        <h2 class="section-title">Kenapa Memilih <span class="gradient-text">CakraPerpus</span>?</h2>
        <p class="section-subtitle">
          Kami percaya bahwa pengetahuan adalah kekuatan, dan setiap individu berhak mendapatkan akses ke sumber daya pendidikan yang berkualitas.
        </p>
      </div>
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="feature-card">
            <div class="feature-icon">
              <i class="fa-solid fa-book-open"></i>
            </div>
            <h4>Koleksi Lengkap</h4>
            <p class="text-muted">Ribuan buku dari berbagai kategori tersedia untuk Anda jelajahi kapan saja.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
              <i class="fa-solid fa-clock"></i>
            </div>
            <h4>Akses 24 Jam</h4>
            <p class="text-muted">Akses perpustakaan kapan saja dan di mana saja tanpa batasan waktu.</p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6">
          <div class="feature-card">
            <div class="feature-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
              <i class="fa-solid fa-user-graduate"></i>
            </div>
            <h4>Mudah Digunakan</h4>
            <p class="text-muted">Antarmuka yang ramah pengguna untuk pengalaman peminjaman yang menyenangkan.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="py-6" id="featureSection" style="background: linear-gradient(180deg, #f8f9fc 0%, #ffffff 100%);">
    <div class="container">
      <div class="section-header">
        <span class="badge bg-success bg-opacity-10 text-success mb-3 px-3 py-2 rounded-pill">
          <i class="fa-solid fa-star me-1"></i> Fitur Unggulan
        </span>
        <h2 class="section-title">Fitur <span class="gradient-text">Terbaik</span> Untuk Anda</h2>
        <p class="section-subtitle">Nikmati berbagai fitur canggih yang kami sediakan untuk kemudahan Anda.</p>
      </div>
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <div class="row g-3">
            <div class="col-12">
              <div class="card-modern p-4">
                <div class="d-flex align-items-start gap-3">
                  <div class="feature-icon" style="width: 50px; height: 50px; font-size: 1rem;">
                    <i class="fa-solid fa-search"></i>
                  </div>
                  <div>
                    <h5>Pencarian Cepat</h5>
                    <p class="text-muted mb-0">Temukan buku yang Anda cari dengan fitur pencarian yang cepat dan akurat.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="card-modern p-4">
                <div class="d-flex align-items-start gap-3">
                  <div class="feature-icon" style="width: 50px; height: 50px; font-size: 1rem; background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);">
                    <i class="fa-solid fa-bell"></i>
                  </div>
                  <div>
                    <h5>Notifikasi Otomatis</h5>
                    <p class="text-muted mb-0">Dapatkan pengingat untuk batas waktu pengembalian buku Anda.</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-12">
              <div class="card-modern p-4">
                <div class="d-flex align-items-start gap-3">
                  <div class="feature-icon" style="width: 50px; height: 50px; font-size: 1rem; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <i class="fa-solid fa-chart-line"></i>
                  </div>
                  <div>
                    <h5>Riwayat Transaksi</h5>
                    <p class="text-muted mb-0">Pantau semua riwayat peminjaman dan pengembalian buku Anda.</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-modern p-5 text-center">
            <div class="feature-icon mx-auto mb-4" style="width: 100px; height: 100px; font-size: 2.5rem;">
              <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h3 class="mb-3">Dikembangkan Oleh</h3>
            <h4 class="gradient-text mb-2">Kelompok RPL</h4>
            <p class="text-muted">Mahasiswa Universitas Trunojoyo Madura</p>
            <div class="d-flex justify-content-center gap-3 mt-4">
              <a href="#" class="social-icon" style="background: var(--primary-gradient);">
                <i class="fa-brands fa-github"></i>
              </a>
              <a href="#" class="social-icon" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <i class="fa-brands fa-telegram"></i>
              </a>
              <a href="#" class="social-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="fa-brands fa-instagram"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="py-6" style="background: var(--primary-gradient);">
    <div class="container text-center text-white">
      <h2 class="fw-bold mb-3">Siap Untuk Memulai?</h2>
      <p class="mb-4 opacity-75">Bergabunglah sekarang dan nikmati kemudahan akses perpustakaan digital.</p>
      <a href="sign/link_login.html" class="btn-modern btn-light px-5 py-3" style="background: white; color: var(--primary-color);">
        <i class="fa-solid fa-rocket me-2"></i>
        Daftar Sekarang
      </a>
    </div>
  </section>

  <!-- Footer Modern -->
  <footer id="footer" class="footer-modern">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-4 col-md-6">
          <div class="footer-brand">
            <img src="assets/Download_Book_reading_logo_and_symbols_template_icons_for_free-removebg-preview.png" alt="Logo">
            <span class="footer-brand-text">CakraPerpus</span>
          </div>
          <p class="text-light opacity-75 mb-4">
            Perpustakaan digital modern untuk mendukung kebutuhan literasi dan pembelajaran Anda.
          </p>
          <div class="footer-social">
            <a href="#" class="social-icon"><i class="fa-brands fa-github"></i></a>
            <a href="#" class="social-icon"><i class="fa-brands fa-telegram"></i></a>
            <a href="#" class="social-icon"><i class="fa-brands fa-instagram"></i></a>
          </div>
        </div>
        <div class="col-lg-2 col-md-6">
          <h5 class="text-white mb-4">Navigasi</h5>
          <div class="d-flex flex-column gap-2">
            <a href="#homeSection" class="footer-link">Beranda</a>
            <a href="#aboutSection" class="footer-link">Tentang</a>
            <a href="#featureSection" class="footer-link">Fitur</a>
            <a href="sign/link_login.html" class="footer-link">Login</a>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5 class="text-white mb-4">Layanan</h5>
          <div class="d-flex flex-column gap-2">
            <a href="#" class="footer-link">Peminjaman Buku</a>
            <a href="#" class="footer-link">Pengembalian Buku</a>
            <a href="#" class="footer-link">Katalog Buku</a>
            <a href="#" class="footer-link">Bantuan</a>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5 class="text-white mb-4">Alamat</h5>
          <p class="text-light opacity-75">
            <i class="fa-solid fa-location-dot me-2"></i>
            JL Raya Telang Kecamatan Kamal, Bangkalan Jawa Timur
          </p>
          <p class="text-light opacity-75">
            <i class="fa-solid fa-envelope me-2"></i>
            info@cakraperpus.com
          </p>
        </div>
      </div>
      <div class="footer-bottom">
        <p class="footer-copyright">
          Made with <span class="text-danger">❤️</span> by <span class="gradient-text fw-bold">Kelompok RPL</span> © 2024
        </p>
        <span class="footer-version">v1.0</span>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  <script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const navbar = document.querySelector('.navbar-modern');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
  </script>
</body>
</html>