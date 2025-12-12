<?php
session_start();

if (!isset($_SESSION["signIn"])) {
  header("Location: ../../sign/member/sign_in.php");
  exit;
}
require "../../config/config.php";
// Tangkap id buku dari URL (GET)
$idBuku = $_GET["id"];
$query = queryReadData("SELECT * FROM buku WHERE id_buku = '$idBuku'");
//Menampilkan data siswa yg sedang login
$nisnSiswa = $_SESSION["member"]["nisn"];
$dataSiswa = queryReadData("SELECT * FROM member WHERE nisn = $nisnSiswa");
$admin = queryReadData("SELECT * FROM admin");

// Peminjaman 
if (isset($_POST["pinjam"])) {

  if (pinjamBuku($_POST) > 0) {
    echo "<script>
    alert('Buku berhasil dipinjam');
    </script>";
  } else {
    echo "<script>
    alert('Buku gagal dipinjam!');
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
  <title>Form Peminjaman | CakraPerpus</title>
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
          <i class="fa-solid fa-hand-holding-heart me-2"></i>
          Form Peminjaman Buku
        </h1>
        <p class="page-subtitle">Lengkapi data peminjaman buku</p>
      </div>
      
      <div class="row g-4 mt-2">
        <!-- Card Data Buku -->
        <div class="col-lg-6">
          <div class="card-modern h-100">
            <div class="card-header-modern">
              <div class="feature-icon" style="width: 40px; height: 40px;">
                <i class="fa-solid fa-book"></i>
              </div>
              <h5 class="mb-0 ms-3">Data Buku</h5>
            </div>
            <div class="card-body">
              <?php foreach ($query as $item) : ?>
                <div class="text-center mb-4">
                  <img src="../../imgDB/<?= $item["cover"]; ?>" alt="Cover Buku" class="rounded shadow" style="width: 150px; height: auto; object-fit: cover;">
                </div>
                <div class="info-list">
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-hashtag me-2"></i>ID Buku</span>
                    <span class="info-value"><?= $item["id_buku"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-tags me-2"></i>Kategori</span>
                    <span class="badge bg-primary bg-opacity-10 text-primary"><?= $item["kategori"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-book-open me-2"></i>Judul</span>
                    <span class="info-value fw-bold"><?= $item["judul"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-user-pen me-2"></i>Pengarang</span>
                    <span class="info-value"><?= $item["pengarang"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-building me-2"></i>Penerbit</span>
                    <span class="info-value"><?= $item["penerbit"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-calendar me-2"></i>Tahun Terbit</span>
                    <span class="info-value"><?= $item["tahun_terbit"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-file-lines me-2"></i>Halaman</span>
                    <span class="info-value"><?= $item["jumlah_halaman"]; ?> halaman</span>
                  </div>
                </div>
                <div class="mt-3">
                  <label class="form-label fw-medium"><i class="fa-solid fa-align-left me-2"></i>Deskripsi</label>
                  <p class="text-muted small bg-light p-3 rounded"><?= $item["buku_deskripsi"]; ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        
        <!-- Card Data Siswa -->
        <div class="col-lg-6">
          <div class="card-modern h-100">
            <div class="card-header-modern">
              <div class="feature-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);">
                <i class="fa-solid fa-user-graduate"></i>
              </div>
              <h5 class="mb-0 ms-3">Data Siswa</h5>
            </div>
            <div class="card-body">
              <div class="text-center mb-4">
                <div class="feature-icon mx-auto" style="width: 100px; height: 100px; font-size: 2.5rem; background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);">
                  <i class="fa-solid fa-user"></i>
                </div>
              </div>
              <?php foreach ($dataSiswa as $item) : ?>
                <div class="info-list">
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-id-card me-2"></i>NISN</span>
                    <span class="info-value fw-bold"><?= $item["nisn"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-barcode me-2"></i>Kode Member</span>
                    <span class="badge bg-success bg-opacity-10 text-success"><?= $item["kode_member"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-user me-2"></i>Nama</span>
                    <span class="info-value text-capitalize"><?= $item["nama"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-venus-mars me-2"></i>Jenis Kelamin</span>
                    <span class="info-value"><?= $item["jenis_kelamin"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-school me-2"></i>Kelas</span>
                    <span class="info-value"><?= $item["kelas"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-graduation-cap me-2"></i>Jurusan</span>
                    <span class="info-value"><?= $item["jurusan"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-phone me-2"></i>No. Telepon</span>
                    <span class="info-value"><?= $item["no_tlp"]; ?></span>
                  </div>
                  <div class="info-item">
                    <span class="info-label"><i class="fa-solid fa-calendar-check me-2"></i>Tgl Daftar</span>
                    <span class="info-value"><?= $item["tgl_pendaftaran"]; ?></span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Alert Warning -->
      <div class="alert-modern alert-warning-modern mt-4">
        <i class="fa-solid fa-triangle-exclamation alert-icon"></i>
        <div>
          Silahkan periksa kembali data di atas, pastikan sudah benar sebelum meminjam buku. Jika ada kesalahan data harap hubungi admin.
        </div>
      </div>
      
      <!-- Form Pinjam -->
      <div class="card-modern mt-4">
        <div class="card-header-modern">
          <div class="feature-icon" style="width: 40px; height: 40px; background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%);">
            <i class="fa-solid fa-file-signature"></i>
          </div>
          <h5 class="mb-0 ms-3">Form Pinjam Buku</h5>
        </div>
        <div class="card-body">
          <form action="" method="post">
            <?php foreach ($query as $item) : ?>
              <div class="mb-3">
                <label class="form-label fw-medium">ID Buku</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-book"></i></span>
                  <input type="text" name="id_buku" class="form-control" value="<?= $item["id_buku"]; ?>" readonly>
                </div>
              </div>
            <?php endforeach; ?>
            
            <div class="mb-3">
              <label class="form-label fw-medium">NISN</label>
              <div class="input-group-modern">
                <span class="input-icon"><i class="fa-solid fa-id-card"></i></span>
                <input type="number" name="nisn" class="form-control" value="<?php echo htmlentities($_SESSION["member"]["nisn"]); ?>" readonly>
              </div>
            </div>
            
            <select name="id" class="form-select" style="display:none;">
              <option value="1" selected>Pilih id admin</option>
              <?php foreach ($admin as $item) : ?>
                <option value="<?= $item["id"]; ?>"><?= $item["id"]; ?></option>
              <?php endforeach; ?>
            </select>
            
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label fw-medium">Tanggal Pinjam</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-calendar"></i></span>
                  <input type="date" name="tgl_peminjaman" id="tgl_peminjaman" class="form-control" value="<?= date('Y-m-d'); ?>" onchange="setReturnDate()" readonly>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-medium">Tenggat Pengembalian</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-calendar-check"></i></span>
                  <input type="date" name="tgl_pengembalian" id="tgl_pengembalian" class="form-control" readonly>
                </div>
              </div>
            </div>
            
            <div class="d-flex gap-3 mt-4">
              <a class="btn-modern btn-secondary-modern" href="../buku/daftarBuku.php">
                <i class="fa-solid fa-xmark"></i>
                Batal
              </a>
              <button type="submit" class="btn-modern btn-success-modern" name="pinjam">
                <i class="fa-solid fa-hand-holding-heart"></i>
                Pinjam Buku
              </button>
            </div>
          </form>
        </div>
      </div>
      
      <!-- Alert Info -->
      <div class="alert-modern alert-danger-modern mt-4">
        <i class="fa-solid fa-circle-exclamation alert-icon"></i>
        <div>
          <span class="fw-bold">Catatan:</span> Setiap keterlambatan pada pengembalian buku akan dikenakan sanksi berupa denda.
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
    .info-list {
      display: flex;
      flex-direction: column;
      gap: 0.75rem;
    }
    .info-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0.5rem 0;
      border-bottom: 1px solid #e2e8f0;
    }
    .info-item:last-child {
      border-bottom: none;
    }
    .info-label {
      color: #718096;
      font-size: 0.9rem;
    }
    .info-value {
      color: #1a202c;
    }
    .card-header-modern {
      display: flex;
      align-items: center;
      padding: 1rem 1.5rem;
      border-bottom: 1px solid #e2e8f0;
      background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
      border-radius: 15px 15px 0 0;
    }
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
  
  <script>
    function setTodayDate() {
      const today = new Date();
      const formattedDate = today.toISOString().split('T')[0];
      document.getElementById("tgl_peminjaman").value = formattedDate;
      setReturnDate();
    }

    function setReturnDate() {
      const pinjamDate = new Date(document.getElementById("tgl_peminjaman").value);
      if (!isNaN(pinjamDate.getTime())) {
        pinjamDate.setDate(pinjamDate.getDate() + 7);
        document.getElementById("tgl_pengembalian").value = pinjamDate.toISOString().split('T')[0];
      }
    }

    document.addEventListener("DOMContentLoaded", setTodayDate);
    document.querySelector("select[name='id']").value = "1";
    document.querySelector("select[name='id']").style.display = "none";
  </script>

  <script src="../../style/js/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>