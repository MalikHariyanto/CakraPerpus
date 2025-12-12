<?php
require "../../config/config.php";
$buku = queryReadData("SELECT * FROM buku");

// mengaktifkan tombol search engine
if (isset($_POST["search"])) {
  //buat variabel dan ambil apa saja yg diketikkan user di dalam input dan kirimkan ke function search.
  $buku = search($_POST["keyword"]);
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
  <title>Kelola Buku | Admin CakraPerpus</title>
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
        <a class="btn-modern btn-success-modern" href="tambahBuku.php">
          <i class="fa-solid fa-plus"></i>
          Tambah Buku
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
          <i class="fa-solid fa-book me-2"></i>
          Kelola Buku
        </h1>
        <p class="page-subtitle">Kelola koleksi buku perpustakaan</p>
      </div>
      
      <!-- Search Bar -->
      <form action="" method="post" class="mb-4 mt-4">
        <div class="d-flex justify-content-end">
          <div class="search-wrapper">
            <input class="search-modern" type="text" name="keyword" placeholder="Cari data buku...">
            <button class="search-btn" type="submit" name="search">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
          </div>
        </div>
      </form>
      
      <!-- Book Cards Grid -->
      <div class="row g-4">
        <?php foreach ($buku as $item) : ?>
          <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="book-card">
              <div class="book-card-img-wrapper">
                <img src="../../imgDB/<?= $item["cover"]; ?>" class="book-card-img" alt="Cover Buku">
              </div>
              <div class="book-card-body">
                <span class="book-card-category"><?= ucfirst($item["kategori"]); ?></span>
                <h5 class="book-card-title"><?= $item["judul"]; ?></h5>
                <p class="text-muted small mb-3">
                  <i class="fa-solid fa-hashtag me-1"></i>
                  ID: <?= $item["id_buku"]; ?>
                </p>
                <div class="d-flex gap-2">
                  <a class="btn-modern btn-success-modern flex-grow-1" href="updateBuku.php?idReview=<?= $item["id_buku"]; ?>">
                    <i class="fa-solid fa-edit"></i>
                    Edit
                  </a>
                  <a class="btn-modern btn-danger-modern flex-grow-1" href="deleteBuku.php?id=<?= $item["id_buku"]; ?>" onclick="return confirm('Yakin ingin menghapus data buku?');">
                    <i class="fa-solid fa-trash"></i>
                    Hapus
                  </a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      
      <?php if(empty($buku)): ?>
        <div class="text-center py-5">
          <div class="feature-icon mx-auto mb-3" style="width: 80px; height: 80px; background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);">
            <i class="fa-solid fa-book-open"></i>
          </div>
          <h4 class="text-muted">Tidak ada buku ditemukan</h4>
          <p class="text-muted">Coba kata kunci lain</p>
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