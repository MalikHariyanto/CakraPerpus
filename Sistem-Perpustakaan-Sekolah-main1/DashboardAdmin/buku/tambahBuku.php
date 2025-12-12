<?php
require "../../config/config.php";
//$informatika = "informatika";
$kategori = queryReadData("SELECT * FROM kategori_buku");
if (isset($_POST["tambah"])) {

  if (tambahBuku($_POST) > 0) {
    echo "<script>
    alert('Data buku berhasil ditambahkan');
    </script>";
  } else {
    echo "<script>
    alert('Data buku gagal ditambahkan!');
    </script>";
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
  <title>Tambah Buku | CakraPerpus Admin</title>
</head>
<body>
  <!-- Navbar Modern -->
  <nav class="navbar navbar-modern fixed-top">
    <div class="container-fluid">
      <a class="navbar-brand-modern" href="#">
        <img src="../../assets/Download_Book_reading_logo_and_symbols_template_icons_for_free-removebg-preview.png" alt="logo">
        <span class="brand-text">CakraPerpus</span>
      </a>
      <div class="d-flex gap-2">
        <a class="btn-modern btn-secondary-modern" href="daftarBuku.php">
          <i class="fa-solid fa-book"></i>
          Browse
        </a>
        <a class="btn-modern btn-primary-modern" href="../dashboardAdmin.php">
          <i class="fa-solid fa-arrow-left"></i>
          Dashboard
        </a>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="dashboard-wrapper">
    <div class="dashboard-content">
      <!-- Page Header -->
      <div class="page-header fade-in">
        <h1 class="page-title">
          <i class="fa-solid fa-plus-circle me-2"></i>
          Tambah Buku Baru
        </h1>
        <p class="page-subtitle">Tambahkan buku baru ke koleksi perpustakaan</p>
      </div>
      
      <!-- Form Card -->
      <div class="card-modern mt-4">
        <div class="card-body p-4">
          <form action="" method="post" enctype="multipart/form-data">
            <div class="row g-3">
              <!-- Cover & ID Buku -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Cover Buku</label>
                <div class="input-group-modern">
                  <input class="form-control" type="file" name="cover" accept="image/*" required style="padding: 12px 15px;">
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">ID Buku</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-barcode"></i></span>
                  <input type="text" class="form-control" name="id_buku" placeholder="Contoh: INF001" required>
                </div>
              </div>
              
              <!-- Kategori -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Kategori</label>
                <select class="form-select" name="kategori" required>
                  <option value="">Pilih kategori</option>
                  <?php foreach ($kategori as $item) : ?>
                    <option value="<?= $item["kategori"]; ?>"><?= $item["kategori"]; ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              
              <!-- Judul -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Judul Buku</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-book"></i></span>
                  <input type="text" class="form-control" name="judul" placeholder="Masukkan judul buku" required>
                </div>
              </div>
              
              <!-- Pengarang -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Pengarang</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-user-pen"></i></span>
                  <input type="text" class="form-control" name="pengarang" placeholder="Nama pengarang" required>
                </div>
              </div>
              
              <!-- Penerbit -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Penerbit</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-building"></i></span>
                  <input type="text" class="form-control" name="penerbit" placeholder="Nama penerbit" required>
                </div>
              </div>
              
              <!-- Tahun Terbit -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Tahun Terbit</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-calendar"></i></span>
                  <input type="date" class="form-control" name="tahun_terbit" required>
                </div>
              </div>
              
              <!-- Jumlah Halaman -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Jumlah Halaman</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-file-lines"></i></span>
                  <input type="number" class="form-control" name="jumlah_halaman" placeholder="0" required>
                </div>
              </div>
              
              <!-- Sinopsis -->
              <div class="col-12">
                <label class="form-label fw-medium">Sinopsis / Deskripsi Buku</label>
                <textarea class="form-control" name="buku_deskripsi" rows="4" placeholder="Tuliskan sinopsis atau deskripsi singkat tentang buku ini..." style="border-radius: 10px; border: 2px solid #e2e8f0;"></textarea>
              </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex gap-3 mt-4 pt-3 border-top">
              <button type="submit" class="btn-modern btn-success-modern" name="tambah">
                <i class="fa-solid fa-plus"></i>
                Tambah Buku
              </button>
              <button type="reset" class="btn-modern btn-warning-modern">
                <i class="fa-solid fa-rotate"></i>
                Reset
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
    .form-select {
      border-radius: 10px;
      border: 2px solid #e2e8f0;
      padding: 12px 15px;
      transition: all 0.3s ease;
    }
    .form-select:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
  </style>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>