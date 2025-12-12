<?php
session_start();

if(!isset($_SESSION["signIn"]) ) {
  header("Location: ../sign/member/sign_in.php");
  exit;
}
?>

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
  <link rel="stylesheet" href="../style/modern-style.css">
  <title>Dashboard Member | CakraPerpus</title>
</head>
<body>
  <!-- Navbar Modern -->
  <nav class="navbar navbar-modern fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand-modern" href="#">
        <img src="../assets/Download_Book_reading_logo_and_symbols_template_icons_for_free-removebg-preview.png" alt="logo">
        <span class="brand-text">CakraPerpus</span>
      </a>
      
      <div class="dropdown dropdown-modern">
        <button class="dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="../assets/memberLogo.png" alt="Member" width="40" class="rounded-circle">
          <span class="d-none d-md-inline text-capitalize fw-medium"><?php echo $_SESSION['member']['nama']; ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li class="dropdown-user-info">
            <img src="../assets/memberLogo.png" class="dropdown-user-avatar" alt="Member">
            <h6 class="mb-1 text-capitalize"><?php echo $_SESSION['member']['nama']; ?></h6>
            <span class="badge bg-primary bg-opacity-10 text-primary">Siswa</span>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item text-danger fw-medium" href="signOut.php">
              <i class="fa-solid fa-right-from-bracket me-2"></i>
              Sign Out
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="dashboard-wrapper">
    <div class="dashboard-content">
      <?php
      $day = date('l');
      $dayOfMonth = date('d');
      $month = date('F');
      $year = date('Y');
      ?>
      
      <!-- Dashboard Header -->
      <div class="dashboard-header fade-in">
        <h1 class="dashboard-title">
          <span class="gradient-text">Dashboard</span>
        </h1>
        <p class="dashboard-date">
          <i class="fa-regular fa-calendar me-2"></i>
          <?php echo $day. ", ". $dayOfMonth." ". $month. " ". $year; ?>
        </p>
      </div>
      
      <!-- Welcome Banner -->
      <div class="welcome-banner slide-up">
        <div>
          <p class="welcome-text mb-1">Selamat datang kembali,</p>
          <h3 class="welcome-name text-capitalize mb-0"><?php echo $_SESSION['member']['nama']; ?> 👋</h3>
        </div>
        <div class="d-none d-md-block">
          <img src="../assets/memberLogo.png" alt="Member" width="60" class="rounded-circle" style="border: 3px solid rgba(255,255,255,0.3);">
        </div>
      </div>
      
      <!-- Services Section -->
      <div class="mt-4">
        <div class="d-flex align-items-center justify-content-between mb-4">
          <div>
            <h4 class="fw-bold mb-1">Layanan Perpustakaan</h4>
            <p class="text-muted mb-0">Pilih layanan yang Anda butuhkan</p>
          </div>
        </div>
        
        <div class="dashboard-grid">
          <!-- Daftar Buku -->
          <a href="buku/daftarBuku.php" class="dashboard-card card-modern" style="text-decoration: none;">
            <div class="card-body-modern p-4 text-center">
              <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px;">
                <i class="fa-solid fa-book"></i>
              </div>
              <h5 class="fw-bold mb-2">Daftar Buku</h5>
              <p class="text-muted mb-0 small">Jelajahi koleksi buku perpustakaan</p>
            </div>
          </a>
          
          <!-- Transaksi Peminjaman -->
          <a href="formPeminjaman/TransaksiPeminjaman.php" class="dashboard-card card-modern" style="text-decoration: none;">
            <div class="card-body-modern p-4 text-center">
              <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                <i class="fa-solid fa-hand-holding"></i>
              </div>
              <h5 class="fw-bold mb-2">Peminjaman</h5>
              <p class="text-muted mb-0 small">Lihat riwayat peminjaman buku</p>
            </div>
          </a>
          
          <!-- Transaksi Pengembalian -->
          <a href="formPeminjaman/TransaksiPengembalian.php" class="dashboard-card card-modern" style="text-decoration: none;">
            <div class="card-body-modern p-4 text-center">
              <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                <i class="fa-solid fa-rotate-left"></i>
              </div>
              <h5 class="fw-bold mb-2">Pengembalian</h5>
              <p class="text-muted mb-0 small">Lihat riwayat pengembalian buku</p>
            </div>
          </a>
          
          <!-- Transaksi Denda -->
          <a href="formPeminjaman/TransaksiDenda.php" class="dashboard-card card-modern" style="text-decoration: none;">
            <div class="card-body-modern p-4 text-center">
              <div class="feature-icon mx-auto mb-3" style="width: 70px; height: 70px; background: linear-gradient(135deg, #f7971e 0%, #ffd200 100%);">
                <i class="fa-solid fa-coins"></i>
              </div>
              <h5 class="fw-bold mb-2">Denda</h5>
              <p class="text-muted mb-0 small">Cek denda keterlambatan</p>
            </div>
          </a>
        </div>
      </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer-simple">
      <p class="mb-0 text-muted">
        Created by <span class="gradient-text fw-bold">Kelompok RPL</span> © 2024
      </p>
      <span class="badge bg-primary bg-opacity-10 text-primary">v1.0</span>
    </footer>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>