<?php 
session_start();

if(!isset($_SESSION["signIn"]) ) {
  header("Location: ../../sign/member/sign_in.php");
  exit;
}
require "../../config/config.php";

$idPeminjaman = $_GET["id"];
$query = queryReadData("SELECT peminjaman.id_peminjaman, peminjaman.id_buku, buku.judul, peminjaman.nisn, member.nama, peminjaman.id_admin, peminjaman.tgl_peminjaman, peminjaman.tgl_pengembalian
FROM peminjaman
INNER JOIN buku ON peminjaman.id_buku = buku.id_buku
INNER JOIN member ON peminjaman.nisn = member.nisn
WHERE peminjaman.id_peminjaman = $idPeminjaman");

// Jika tombol submit kembalikan diklik
if(isset($_POST["kembalikan"]) ) {
    if(pengembalian($_POST) > 0) {
        echo "<script>
        alert('Terimakasih telah mengembalikan buku!');
        document.location.href = '../dashboardMember.php';
        </script>";
    } else {
        echo "<script>
        alert('Buku gagal dikembalikan');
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
  <title>Form Pengembalian | CakraPerpus</title>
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
          Form Pengembalian Buku
        </h1>
        <p class="page-subtitle">Kembalikan buku yang telah dipinjam</p>
      </div>
      
      <!-- Form Card -->
      <div class="card-modern mt-4">
        <div class="card-body p-4">
          <form action="" method="post">
            <?php foreach ($query as $item) : ?>
            
            <!-- Data Buku Section -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-book me-2 text-primary"></i>
                Data Buku
              </h5>
              <div class="row g-3">
                <div class="col-md-4">
                  <label for="id_peminjaman" class="form-label fw-medium">ID Peminjaman</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-hashtag"></i></span>
                    <input type="number" class="form-control" name="id_peminjaman" id="id_peminjaman" value="<?= $item["id_peminjaman"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label for="id_buku" class="form-label fw-medium">ID Buku</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-barcode"></i></span>
                    <input type="text" class="form-control" name="id_buku" id="id_buku" value="<?= $item["id_buku"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label for="judul" class="form-label fw-medium">Judul Buku</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-book-open"></i></span>
                    <input type="text" class="form-control" name="judul" id="judul" value="<?= $item["judul"]; ?>" readonly>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Data Peminjam Section -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-user-graduate me-2 text-success"></i>
                Data Peminjam
              </h5>
              <div class="row g-3">
                <div class="col-md-4">
                  <label for="nisn" class="form-label fw-medium">NISN Siswa</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-id-card"></i></span>
                    <input type="number" class="form-control" name="nisn" id="nisn" value="<?= $item["nisn"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label for="nama" class="form-label fw-medium">Nama Siswa</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                    <input type="text" class="form-control" name="nama" id="nama" value="<?= $item["nama"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label for="id_admin" class="form-label fw-medium">ID Admin</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-user-shield"></i></span>
                    <input type="number" class="form-control" name="id_admin" id="id_admin" value="<?= $item["id_admin"]; ?>" readonly>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Data Tanggal Section -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-calendar-days me-2 text-warning"></i>
                Data Tanggal
              </h5>
              <div class="row g-3">
                <div class="col-md-4">
                  <label for="tgl_peminjaman" class="form-label fw-medium">Tanggal Pinjam</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-calendar"></i></span>
                    <input type="date" class="form-control" name="tgl_peminjaman" id="tgl_peminjaman" value="<?= $item["tgl_peminjaman"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label for="tgl_pengembalian" class="form-label fw-medium">Tenggat Kembali</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-calendar-check"></i></span>
                    <input type="date" class="form-control" name="tgl_pengembalian" id="tgl_pengembalian" value="<?= $item["tgl_pengembalian"]; ?>" readonly>
                  </div>
                </div>
                <div class="col-md-4">
                  <label for="buku_kembali" class="form-label fw-medium">Hari Pengembalian</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-calendar-day"></i></span>
                    <input type="date" class="form-control" name="buku_kembali" id="buku_kembali" value="<?php echo date('Y-m-d');?>" oninput="hitungDenda()">
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Info Denda Section -->
            <div class="mb-4">
              <h5 class="fw-bold mb-3">
                <i class="fa-solid fa-money-bill-wave me-2 text-danger"></i>
                Informasi Denda
              </h5>
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="keterlambatan" class="form-label fw-medium">Keterlambatan</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-clock"></i></span>
                    <input type="text" class="form-control" name="keterlambatan" id="keterlambatan" readonly>
                  </div>
                </div>
                <div class="col-md-6">
                  <label for="denda" class="form-label fw-medium">Total Denda</label>
                  <div class="input-group-modern">
                    <span class="input-icon"><i class="fa-solid fa-money-bill"></i></span>
                    <input type="number" class="form-control" name="denda" id="denda" readonly>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="d-flex gap-3 mt-4 pt-3 border-top">
              <a class="btn-modern btn-secondary-modern" href="TransaksiPeminjaman.php">
                <i class="fa-solid fa-xmark"></i>
                Batal
              </a>
              <button type="submit" class="btn-modern btn-success-modern" name="kembalikan">
                <i class="fa-solid fa-rotate-left"></i>
                Kembalikan Buku
              </button>
            </div>
            <?php endforeach; ?>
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
  
  <script>
    function hitungDenda() {
      const tglPengembalian = document.getElementById('tgl_pengembalian').value;
      const bukuKembali = document.getElementById('buku_kembali').value;
      const keterlambatanEl = document.getElementById('keterlambatan');
      const dendaEl = document.getElementById('denda');

      if (tglPengembalian && bukuKembali) {
        const tglPengembalianDate = new Date(tglPengembalian);
        const bukuKembaliDate = new Date(bukuKembali);
        const timeDiff = bukuKembaliDate - tglPengembalianDate;
        const hariKeterlambatan = Math.floor(timeDiff / (1000 * 60 * 60 * 24));
        if (hariKeterlambatan > 0) {
          const mingguTerlambat = Math.ceil(hariKeterlambatan / 7);
          const denda = mingguTerlambat * 5000;
          keterlambatanEl.value = hariKeterlambatan + " hari";
          dendaEl.value = denda;
        } else {
          keterlambatanEl.value = "0 hari";
          dendaEl.value = 0;
        }
      }
    }
    
    // Auto calculate on page load
    document.addEventListener('DOMContentLoaded', hitungDenda);
  </script>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>
