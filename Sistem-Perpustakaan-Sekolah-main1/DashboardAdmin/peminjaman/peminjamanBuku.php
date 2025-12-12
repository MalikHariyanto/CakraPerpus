<?php
// Halaman pengelolaan peminjaman buku perpustakaan
require "../../config/config.php";  // Pastikan file config.php sudah ada dan benar

// Ambil data peminjaman dengan query
$sql = "SELECT peminjaman.id_peminjaman, peminjaman.id_buku, buku.judul, peminjaman.nisn, member.nama, member.kelas, member.jurusan, peminjaman.id_admin, peminjaman.tgl_peminjaman, peminjaman.tgl_pengembalian, peminjaman.status_validasi
FROM peminjaman
INNER JOIN member ON peminjaman.nisn = member.nisn
INNER JOIN buku ON peminjaman.id_buku = buku.id_buku";

$result = mysqli_query($connection, $sql);
$dataPeminjam = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Proses validasi jika tombol diklik
if (isset($_POST['validate'])) {
  if (isset($_POST['id_peminjaman'])) {
    $idPeminjaman = $_POST['id_peminjaman'];
    $status = $_POST['validate']; // Ambil nilai dari tombol yang ditekan

    // Update status validasi di database
    $updateSql = "UPDATE peminjaman SET status_validasi = '$status' WHERE id_peminjaman = $idPeminjaman";
    $updateResult = mysqli_query($connection, $updateSql);

    if ($updateResult) {
      header("Location: peminjamanBuku.php"); // Refresh halaman setelah update
      exit;
    } else {
      echo "Gagal memperbarui status validasi.";
    }
  } else {
    echo "Data tidak lengkap.";
    exit;
  }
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
  <title>Kelola Peminjaman | CakraPerpus Admin</title>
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
          <i class="fa-solid fa-hand-holding me-2"></i>
          Kelola Peminjaman
        </h1>
        <p class="page-subtitle">Validasi dan kelola peminjaman buku siswa</p>
      </div>
      
      <!-- Stats Cards -->
      <div class="row g-3 mt-4">
        <div class="col-md-4">
          <div class="card-modern p-3">
            <div class="d-flex align-items-center gap-3">
              <div class="feature-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);">
                <i class="fa-solid fa-clock"></i>
              </div>
              <div>
                <p class="mb-0 text-muted small">Pending</p>
                <h4 class="mb-0 fw-bold"><?= count(array_filter($dataPeminjam, function($i) { return $i['status_validasi'] == 'pending'; })); ?></h4>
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
                <p class="mb-0 text-muted small">Approved</p>
                <h4 class="mb-0 fw-bold"><?= count(array_filter($dataPeminjam, function($i) { return $i['status_validasi'] == 'approved'; })); ?></h4>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card-modern p-3">
            <div class="d-flex align-items-center gap-3">
              <div class="feature-icon" style="width: 50px; height: 50px; background: linear-gradient(135deg, #fc8181 0%, #e53e3e 100%);">
                <i class="fa-solid fa-times"></i>
              </div>
              <div>
                <p class="mb-0 text-muted small">Rejected</p>
                <h4 class="mb-0 fw-bold"><?= count(array_filter($dataPeminjam, function($i) { return $i['status_validasi'] == 'rejected'; })); ?></h4>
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
                <th>Siswa</th>
                <th>Kelas</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($dataPeminjam as $item) : ?>
                <tr>
                  <td><span class="fw-medium">#<?= $item["id_peminjaman"]; ?></span></td>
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
                    <div>
                      <span class="d-block text-capitalize"><?= $item["nama"]; ?></span>
                      <small class="text-muted"><?= $item["nisn"]; ?></small>
                    </div>
                  </td>
                  <td><?= $item["kelas"]; ?> <?= $item["jurusan"]; ?></td>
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
                    <?php if ($item["status_validasi"] == 'pending') : ?>
                      <form method="post" class="d-flex gap-2">
                        <input type="hidden" name="id_peminjaman" value="<?= $item['id_peminjaman']; ?>">
                        <button type="submit" name="validate" value="approved" class="btn-modern btn-success-modern" style="padding: 6px 12px; font-size: 0.8rem;">
                          <i class="fa-solid fa-check"></i>
                        </button>
                        <button type="submit" name="validate" value="rejected" class="btn-modern btn-danger-modern" style="padding: 6px 12px; font-size: 0.8rem;">
                          <i class="fa-solid fa-times"></i>
                        </button>
                      </form>
                    <?php else : ?>
                      <button class="btn-modern btn-secondary-modern" disabled style="padding: 6px 12px; font-size: 0.8rem; opacity: 0.6;">
                        <i class="fa-solid fa-check-double"></i>
                        Selesai
                      </button>
                    <?php endif; ?>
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
            <i class="fa-solid fa-hand-holding"></i>
          </div>
          <h4 class="text-muted">Belum ada data peminjaman</h4>
          <p class="text-muted">Data peminjaman akan muncul ketika ada siswa yang meminjam buku</p>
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