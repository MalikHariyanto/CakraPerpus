<?php
session_start();

if (!isset($_SESSION["signIn"])) {
  header("Location: ../../sign/member/sign_in.php");
  exit;
}
require "../../config/config.php";


// Ambil data pengguna
$akunMember = $_SESSION["member"]["nisn"];


if (isset($_GET["batal"])) {
  $idPeminjaman = $_GET["batal"];
  $queryDelete = "DELETE FROM peminjaman WHERE id_peminjaman = '$idPeminjaman'";

  // Gunakan fungsi delete() atau jalankan query langsung
  $result = mysqli_query($connection, $queryDelete);

  if ($result) {
    echo "<script>
              alert('Peminjaman berhasil dibatalkan.');
              window.location.href = 'TransaksiPeminjaman.php';
            </script>";
  } else {
    echo "<script>
              alert('Gagal membatalkan peminjaman.');
            </script>";
  }
}

// Ambil data peminjaman pengguna
$dataPinjam = queryReadData("SELECT peminjaman.id_peminjaman, peminjaman.id_buku, buku.judul, peminjaman.nisn, member.nama, admin.nama_admin, peminjaman.tgl_peminjaman, peminjaman.tgl_pengembalian, peminjaman.status_validasi
FROM peminjaman
INNER JOIN buku ON peminjaman.id_buku = buku.id_buku
INNER JOIN member ON peminjaman.nisn = member.nisn
INNER JOIN admin ON peminjaman.id_admin = admin.id
WHERE peminjaman.nisn = $akunMember");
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
  <title>Transaksi Peminjaman | CakraPerpus</title>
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
          <i class="fa-solid fa-hand-holding me-2"></i>
          Riwayat Peminjaman
        </h1>
        <p class="page-subtitle">Pantau status peminjaman buku Anda</p>
      </div>
      
      <!-- Info Alert -->
      <div class="alert-modern alert-info-modern mt-4">
        <i class="fa-solid fa-circle-info alert-icon"></i>
        <div>
          <span>Riwayat transaksi peminjaman buku untuk </span>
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
                <th>NISN</th>
                <th>Nama</th>
                <th>Admin</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dataPinjam as $item) : ?>
                <tr>
                  <td><span class="fw-medium">#<?= $item["id_peminjaman"]; ?></span></td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div class="feature-icon" style="width: 35px; height: 35px; font-size: 0.8rem;">
                        <i class="fa-solid fa-book"></i>
                      </div>
                      <span><?= $item["judul"]; ?></span>
                    </div>
                  </td>
                  <td><?= $item["nisn"]; ?></td>
                  <td class="text-capitalize"><?= $item["nama"]; ?></td>
                  <td><?= $item["nama_admin"]; ?></td>
                  <td><?= $item["tgl_peminjaman"]; ?></td>
                  <td><?= $item["tgl_pengembalian"]; ?></td>
                  <td>
                    <?php if ($item["status_validasi"] === 'approved') : ?>
                      <span class="status-badge status-approved">
                        <i class="fa-solid fa-check-circle me-1"></i>Approved
                      </span>
                    <?php elseif ($item["status_validasi"] === 'rejected') : ?>
                      <span class="status-badge status-rejected">
                        <i class="fa-solid fa-times-circle me-1"></i>Rejected
                      </span>
                    <?php else : ?>
                      <span class="status-badge status-pending">
                        <i class="fa-solid fa-clock me-1"></i>Pending
                      </span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($item["status_validasi"] === 'approved') : ?>
                      <a class="btn-modern btn-success-modern" href="pengembalianBuku.php?id=<?= $item["id_peminjaman"]; ?>" style="padding: 8px 16px; font-size: 0.85rem;">
                        <i class="fa-solid fa-rotate-left"></i>
                        Kembalikan
                      </a>
                    <?php elseif ($item["status_validasi"] === 'rejected') : ?>
                      <button class="btn-modern btn-secondary-modern" disabled style="padding: 8px 16px; font-size: 0.85rem; opacity: 0.6;">
                        <i class="fa-solid fa-ban"></i>
                        Ditolak
                      </button>
                    <?php elseif ($item["status_validasi"] === 'pending') : ?>
                      <div class="d-flex gap-2">
                        <button class="btn-modern btn-secondary-modern" disabled style="padding: 8px 16px; font-size: 0.85rem; opacity: 0.6;">
                          <i class="fa-solid fa-hourglass-half"></i>
                          Menunggu
                        </button>
                        <a class="btn-modern btn-warning-modern" href="?batal=<?= $item["id_peminjaman"]; ?>" onclick="return confirm('Apakah Anda yakin ingin membatalkan peminjaman ini?')" style="padding: 8px 16px; font-size: 0.85rem;">
                          <i class="fa-solid fa-times"></i>
                          Batal
                        </a>
                      </div>
                    <?php else : ?>
                      <button class="btn-modern btn-secondary-modern" disabled style="padding: 8px 16px; font-size: 0.85rem; opacity: 0.6;">
                        <i class="fa-solid fa-hourglass-half"></i>
                        Menunggu
                      </button>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
      
      <?php if(empty($dataPinjam)): ?>
        <div class="text-center py-5">
          <div class="feature-icon mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);">
            <i class="fa-solid fa-hand-holding"></i>
          </div>
          <h4 class="text-muted">Belum ada transaksi peminjaman</h4>
          <p class="text-muted">Silakan pinjam buku terlebih dahulu</p>
          <a href="../buku/daftarBuku.php" class="btn-modern btn-primary-modern mt-3">
            <i class="fa-solid fa-book"></i>
            Lihat Daftar Buku
          </a>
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