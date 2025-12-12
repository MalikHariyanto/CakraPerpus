<?php 
session_start();

if(!isset($_SESSION["signIn"]) ) {
  header("Location: ../../sign/member/sign_in.php");
  exit;
}
require "../../config/config.php";
$akunMember = $_SESSION["member"]["nisn"];
$dataPengembalian = queryReadData("SELECT pengembalian.id_pengembalian, pengembalian.id_buku, buku.judul, buku.kategori, pengembalian.nisn, member.nama, admin.nama_admin, pengembalian.buku_kembali, pengembalian.keterlambatan, pengembalian.denda
FROM pengembalian
INNER JOIN buku ON pengembalian.id_buku = buku.id_buku
INNER JOIN member ON pengembalian.nisn = member.nisn
INNER JOIN admin ON pengembalian.id_admin = admin.id
WHERE pengembalian.nisn = $akunMember");

if(isset($_POST["search"]) ) {
  $dataPengembalian = search($_POST["keyword"]);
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
  <link rel="stylesheet" href="../../style/modern-style.css">
  <title>Riwayat Pengembalian | CakraPerpus</title>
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
          <i class="fa-solid fa-rotate-left me-2"></i>
          Riwayat Pengembalian
        </h1>
        <p class="page-subtitle">Pantau riwayat pengembalian buku Anda</p>
      </div>
      
      <!-- Info Alert -->
      <div class="alert-modern alert-info-modern mt-4">
        <i class="fa-solid fa-circle-info alert-icon"></i>
        <div>
          <span>Riwayat transaksi pengembalian buku untuk </span>
          <span class="fw-bold text-capitalize"><?php echo htmlentities($_SESSION["member"]["nama"]); ?></span>
        </div>
      </div>
      
      <!-- Data Table -->
      <div class="table-container mt-4">
        <div class="table-responsive">
          <table class="table-modern">
            <thead>
              <tr>
                <th>ID</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>NISN</th>
                <th>Nama</th>
                <th>Admin</th>
                <th>Tgl Kembali</th>
                <th>Keterlambatan</th>
                <th>Denda</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dataPengembalian as $item) : ?>
                <tr>
                  <td><span class="fw-medium">#<?= $item["id_pengembalian"]; ?></span></td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="feature-icon" style="width: 35px; height: 35px; font-size: 0.8rem;">
                        <i class="fa-solid fa-book"></i>
                      </div>
                      <span><?= $item["judul"]; ?></span>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-primary bg-opacity-10 text-primary"><?= $item["kategori"]; ?></span>
                  </td>
                  <td><?= $item["nisn"]; ?></td>
                  <td class="text-capitalize"><?= $item["nama"]; ?></td>
                  <td><?= $item["nama_admin"]; ?></td>
                  <td><?= $item["buku_kembali"]; ?></td>
                  <td>
                    <?php if($item["keterlambatan"] > 0): ?>
                      <span class="status-badge status-rejected">
                        <i class="fa-solid fa-clock me-1"></i><?= $item["keterlambatan"]; ?> hari
                      </span>
                    <?php else: ?>
                      <span class="status-badge status-approved">
                        <i class="fa-solid fa-check me-1"></i>Tepat waktu
                      </span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if($item["denda"] > 0): ?>
                      <span class="text-danger fw-bold">Rp <?= number_format($item["denda"], 0, ',', '.'); ?></span>
                    <?php else: ?>
                      <span class="text-success fw-bold">Rp 0</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      
      <?php if(empty($dataPengembalian)): ?>
        <div class="text-center py-5">
          <div class="feature-icon mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);">
            <i class="fa-solid fa-rotate-left"></i>
          </div>
          <h4 class="text-muted">Belum ada riwayat pengembalian</h4>
          <p class="text-muted">Riwayat akan muncul setelah Anda mengembalikan buku</p>
        </div>
      <?php endif; ?>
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