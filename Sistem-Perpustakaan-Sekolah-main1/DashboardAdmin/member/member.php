<?php
session_start();

if (!isset($_SESSION["signIn"])) {
  header("Location: ../../sign/admin/sign_in.php");
  exit;
}
require "../../config/config.php";

$member = queryReadData("SELECT * FROM member");

if (isset($_POST["search"])) {
  $member = searchMember($_POST["keyword"]);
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
  <title>Data Member | Admin CakraPerpus</title>
</head>
<body>
  <!-- Navbar Modern -->
  <nav class="navbar navbar-modern fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand-modern" href="#">
        <img src="../../assets/Download_Book_reading_logo_and_symbols_template_icons_for_free-removebg-preview.png" alt="logo">
        <span class="brand-text">CakraPerpus</span>
      </a>
      <a class="btn-modern btn-primary-modern" href="../dashboardAdmin.php">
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
          <i class="fa-solid fa-users me-2"></i>
          Data Member
        </h1>
        <p class="page-subtitle">Kelola data anggota perpustakaan</p>
      </div>
      
      <!-- Search Bar -->
      <form action="" method="post" class="mb-4 mt-4">
        <div class="d-flex justify-content-end">
          <div class="search-wrapper">
            <input class="search-modern" type="text" name="keyword" placeholder="Cari data member...">
            <button class="search-btn" type="submit" name="search">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
          </div>
        </div>
      </form>
      
      <!-- Data Table -->
      <div class="table-container">
        <div class="table-responsive">
          <table class="table-modern">
            <thead>
              <tr>
                <th>NISN</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>No Telepon</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($member as $item) : ?>
                <tr>
                  <td><span class="fw-medium"><?= $item["nisn"]; ?></span></td>
                  <td><?= $item["kode_member"]; ?></td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="feature-icon" style="width: 35px; height: 35px; font-size: 0.8rem;">
                        <i class="fa-solid fa-user"></i>
                      </div>
                      <span class="text-capitalize"><?= $item["nama"]; ?></span>
                    </div>
                  </td>
                  <td><?= $item["jenis_kelamin"]; ?></td>
                  <td><span class="badge bg-primary bg-opacity-10 text-primary"><?= $item["kelas"]; ?></span></td>
                  <td><?= $item["jurusan"]; ?></td>
                  <td><?= $item["no_tlp"]; ?></td>
                  <td><?= $item["tgl_pendaftaran"]; ?></td>
                  <td>
                    <a href="deleteMember.php?id=<?= $item["nisn"]; ?>" class="btn-modern btn-danger-modern btn-icon" onclick="return confirm('Yakin ingin menghapus data member?');">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      
      <?php if(empty($member)): ?>
        <div class="text-center py-5">
          <div class="feature-icon mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);">
            <i class="fa-solid fa-users"></i>
          </div>
          <h4 class="text-muted">Tidak ada member ditemukan</h4>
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