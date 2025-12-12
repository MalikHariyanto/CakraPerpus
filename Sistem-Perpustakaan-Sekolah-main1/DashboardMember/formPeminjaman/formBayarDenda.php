<?php 
session_start();

if(!isset($_SESSION["signIn"]) ) {
  header("Location: ../../sign/member/sign_in.php");
  exit;
}
require "../../config/config.php";

if(isset($_POST["bayar"]) ) {
  
  if(bayarDenda($_POST) > 0) {
    echo "<script>
    alert('Denda berhasil dibayar');
    document.location.href = 'TransaksiDenda.php';
    </script>";
  }else {
    echo "<script>
    alert('Denda gagal dibayar');
    </script>";
  }
  
}

$dendaSiswa = $_GET["id"];
$query = queryReadData("SELECT pengembalian.id_pengembalian, buku.judul, member.nama, pengembalian.buku_kembali, pengembalian.keterlambatan, pengembalian.denda
FROM pengembalian
INNER JOIN buku ON pengembalian.id_buku = buku.id_buku
INNER JOIN member ON pengembalian.nisn = member.nisn
WHERE pengembalian.id_pengembalian = $dendaSiswa");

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
  <link rel="stylesheet" href="../../style/modern-style.css">
  <title>Bayar Denda | CakraPerpus</title>
</head>
<body>
  <!-- Navbar Modern -->
  <nav class="navbar navbar-modern fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand-modern" href="#">
        <img src="../../assets/Download_Book_reading_logo_and_symbols_template_icons_for_free-removebg-preview.png" alt="logo">
        <span class="brand-text">CakraPerpus</span>
      </a>
      <a class="btn-modern btn-primary-modern" href="../dashboardMember.php">
        <i class="fa-solid fa-arrow-left"></i>
        Dashboard
      </a>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="dashboard-wrapper">
    <div class="dashboard-content">
      <!-- Page Header -->
      <div class="page-header fade-in">
        <h1 class="page-title">
          <i class="fa-solid fa-credit-card me-2"></i>
          Form Bayar Denda
        </h1>
        <p class="page-subtitle">Selesaikan pembayaran denda keterlambatan</p>
      </div>
      
      <!-- Form Card -->
      <div class="card-modern mt-4">
        <div class="card-body p-4">
          <form action="" method="post">
            <?php foreach ($query as $item) : ?>
            <input type="hidden" name="id_pengembalian" id="id_pengembalian" value="<?= $item["id_pengembalian"]; ?>">
            
            <!-- Info Peminjam -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-user me-2 text-primary"></i>
                Informasi Peminjam
              </h5>
              <div class="input-group-modern">
                <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                <input type="text" class="form-control" placeholder="Nama siswa" name="nama" id="nama" value="<?= $item["nama"]; ?>" readonly>
              </div>
            </div>
            
            <!-- Info Buku & Denda -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-book me-2 text-success"></i>
                Detail Peminjaman
              </h5>
              <div class="row g-3">
                <div class="col-md-4">
                  <label class="form-label fw-medium">Buku yang dipinjam</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-book-open"></i></span>
                    <input type="text" class="form-control" placeholder="Judul Buku" name="judul" id="judul" value="<?= $item["judul"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-medium">Tanggal dikembalikan</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-calendar"></i></span>
                    <input type="date" class="form-control" name="buku_kembali" id="buku_kembali" value="<?= $item["buku_kembali"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label class="form-label fw-medium">Besar Denda</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-money-bill"></i></span>
                    <input type="number" class="form-control text-danger fw-bold" name="denda" id="denda" value="<?= $item["denda"]; ?>" readonly>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
            
            <!-- Form Pembayaran -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-credit-card me-2 text-warning"></i>
                Pembayaran
              </h5>
              <div class="input-group-modern">
                <span class="input-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
                <input type="number" class="form-control" name="bayarDenda" id="bayarDenda" placeholder="Masukkan jumlah pembayaran" required>
              </div>
              <small class="text-muted mt-2 d-block">
                <i class="fa-solid fa-info-circle me-1"></i>
                Masukkan jumlah uang sesuai dengan besar denda yang tertera
              </small>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex gap-3 mt-4 pt-3 border-top">
              <button type="reset" class="btn-modern btn-warning-modern">
                <i class="fa-solid fa-rotate"></i>
                Reset
              </button>
              <button type="submit" class="btn-modern btn-success-modern" name="bayar">
                <i class="fa-solid fa-check"></i>
                Bayar Denda
              </button>
            </div>
          </form>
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
  
  <style>
    .input-group-modern {
      position: relative;
    }
    .input-group-modern .input-icon {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: #718096;
      z-index: 5;
    }
    .input-group-modern .form-control {
      padding-left: 45px;
      border-radius: 10px;
      border: 2px solid #e2e8f0;
      transition: all 0.3s ease;
    }
    .input-group-modern .form-control:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
  </style>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>