<?php 
//Halaman pengelolaan pengembalian Buku Perustakaaan
require "../../config/config.php";
$dataPeminjam = queryReadData("SELECT pengembalian.id_pengembalian, pengembalian.id_buku, buku.judul, buku.kategori, pengembalian.nisn, member.nama, member.kelas, member.jurusan, admin.nama_admin, pengembalian.buku_kembali, pengembalian.keterlambatan, pengembalian.denda
FROM pengembalian
INNER JOIN buku ON pengembalian.id_buku = buku.id_buku
INNER JOIN member ON pengembalian.nisn = member.nisn
INNER JOIN admin ON pengembalian.id_admin = admin.id")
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
  <title>Kelola Pengembalian | CakraPerpus Admin</title>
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
          <i class="fa-solid fa-rotate-left me-2"></i>
          Kelola Pengembalian
        </h1>
        <p class="page-subtitle">Pantau riwayat pengembalian buku siswa</p>
      </div>
      
      <!-- Stats Cards -->
      <div class="row g-3 mt-4">
        <div class="col-md-4">
          <div class="card-modern p-3">
            <div class="d-flex align-items-center gap-3">
              <div class="feature-icon" style="width: 50px; height: 50px;">
                <i class="fa-solid fa-rotate-left"></i>
              </div>
              <div>
                <p class="mb-0 text-muted small">Total Pengembalian</p>
                <h4 class="mb-0 fw-bold"><?= count($dataPeminjam); ?></h4>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-modern p-3">
            <div class="d-flex align-items-center gap-3">
              <div class="feature-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);">
                <i class="fa-solid fa-check"></i>
              </div>
              <div>
                <p class="mb-0 text-muted small">Tepat Waktu</p>
                <h4 class="mb-0 fw-bold"><?= count(array_filter($dataPeminjam, function($i) { return $i['keterlambatan'] == 0; })); ?></h4>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-modern p-3">
            <div class="d-flex align-items-center gap-3">
              <div class="feature-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div>
                <p class="mb-0 text-muted small">Terlambat</p>
                <h4 class="mb-0 fw-bold"><?= count(array_filter($dataPeminjam, function($i) { return $i['keterlambatan'] > 0; })); ?></h4>
              </div>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Data Table -->
      <div class="table-container mt-4">
        <div class="table-responsive">
          <table class="table-modern">
            <thead>
              <tr>
                <th>ID</th>
                <th>Buku</th>
                <th>Kategori</th>
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Admin</th>
                <th>Tgl Kembali</th>
                <th>Keterlambatan</th>
                <th>Denda</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dataPeminjam as $item) : ?>
                <tr>
                  <td><span class="fw-medium">#<?= $item["id_pengembalian"]; ?></span></td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="feature-icon" style="width: 35px; height: 35px; font-size: 0.8rem;">
                        <i class="fa-solid fa-book"></i>
                      </div>
                      <div>
                        <span class="d-block fw-medium"><?= $item["judul"]; ?></span>
                        <small class="text-muted">ID: <?= $item["id_buku"]; ?></small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="badge bg-primary bg-opacity-10 text-primary"><?= $item["kategori"]; ?></span>
                  </td>
                  <td>
                    <div>
                      <span class="d-block text-capitalize"><?= $item["nama"]; ?></span>
                      <small class="text-muted"><?= $item["nisn"]; ?></small>
                    </div>
                  </td>
                  <td><?= $item["kelas"]; ?> <?= $item["jurusan"]; ?></td>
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
                  <td>
                    <a href="deletePengembalian.php?id=<?= $item["id_pengembalian"]; ?>" class="btn-modern btn-danger-modern" onclick="return confirm('Yakin ingin menghapus data ini?');" style="padding: 6px 12px; font-size: 0.8rem;">
                      <i class="fa-solid fa-trash"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      
      <?php if(empty($dataPeminjam)): ?>
        <div class="text-center py-5">
          <div class="feature-icon mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);">
            <i class="fa-solid fa-rotate-left"></i>
          </div>
          <h4 class="text-muted">Belum ada data pengembalian</h4>
          <p class="text-muted">Data pengembalian akan muncul ketika ada siswa yang mengembalikan buku</p>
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