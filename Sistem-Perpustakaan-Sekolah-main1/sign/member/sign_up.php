<?php 
require "../../loginSystem/connect.php";
if(isset($_POST["signUp"]) ) {
  
  if(signUp($_POST) > 0) {
    echo "<script>
    alert('Sign Up berhasil!')
   
    </script>";
    header("Location: ../../member/sign_in.php");   
    exit();

  }else {
    echo "<script>
    alert('Sign Up gagal!')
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
  <title>Sign Up | CakraPerpus</title>
</head>
<body class="login-page">
  <div class="container">
    <div class="row justify-content-center align-items-center min-vh-100 py-5">
      <div class="col-lg-8 col-md-10">
        <div class="login-card" style="max-width: 800px;">
          <div class="text-center mb-4">
            <div class="login-avatar">
              <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2 class="mt-3 fw-bold">Daftar Akun Baru</h2>
            <p class="text-muted">Lengkapi data diri untuk membuat akun member</p>
          </div>
          
          <form action="" method="post" class="needs-validation" novalidate>
            <div class="row g-3">
              <!-- NISN -->
              <div class="col-md-6">
                <label class="form-label fw-medium">NISN</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-hashtag"></i></span>
                  <input type="number" class="form-control" name="nisn" placeholder="Masukkan NISN" required>
                </div>
              </div>
              
              <!-- Kode Member -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Kode Member</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-barcode"></i></span>
                  <input type="text" class="form-control" name="kode_member" placeholder="Kode member">
                </div>
              </div>
              
              <!-- Nama Lengkap -->
              <div class="col-12">
                <label class="form-label fw-medium">Nama Lengkap</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-user"></i></span>
                  <input type="text" class="form-control" name="nama" placeholder="Masukkan nama lengkap" required>
                </div>
              </div>
              
              <!-- Password -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Password</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                  <input type="password" class="form-control" name="password" placeholder="Buat password" required>
                </div>
              </div>
              
              <!-- Confirm Password -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Konfirmasi Password</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-lock"></i></span>
                  <input type="password" class="form-control" name="confirmPw" placeholder="Ulangi password" required>
                </div>
              </div>
              
              <!-- Gender -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Jenis Kelamin</label>
                <select class="form-select" name="jenis_kelamin" required>
                  <option value="">Pilih jenis kelamin</option>
                  <option value="Laki laki">Laki-laki</option>
                  <option value="Perempuan">Perempuan</option>
                </select>
              </div>
              
              <!-- Kelas -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Kelas</label>
                <select class="form-select" name="kelas" required>
                  <option value="">Pilih kelas</option>
                  <option value="X">X</option>
                  <option value="XI">XI</option>
                  <option value="XII">XII</option>
                  <option value="XIII">XIII</option>
                </select>
              </div>
              
              <!-- Jurusan -->
              <div class="col-12">
                <label class="form-label fw-medium">Jurusan</label>
                <select class="form-select" name="jurusan" required>
                  <option value="">Pilih jurusan</option>
                  <option value="Desain Gambar Mesin">Desain Gambar Mesin</option>
                  <option value="Teknik Pemesinan">Teknik Pemesinan</option>
                  <option value="Teknik Otomotif">Teknik Otomotif</option>
                  <option value="Desain Pemodelan Informasi Bangunan">Desain Pemodelan Informasi Bangunan</option>
                  <option value="Teknik Konstruksi Perumahan">Teknik Konstruksi Perumahan</option>
                  <option value="Teknik Tenaga Listrik">Teknik Tenaga Listrik</option>
                  <option value="Teknik Instalasi Tenaga Listrik">Teknik Instalasi Tenaga Listrik</option>
                  <option value="Teknik Komputer Jaringan">Teknik Komputer Jaringan</option>
                  <option value="Sistem Informatika Jaringan dan Aplikasi">Sistem Informatika Jaringan dan Aplikasi</option>
                  <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                  <option value="Desain Komunikasi Visual">Desain Komunikasi Visual</option>
                </select>
              </div>
              
              <!-- No Telepon -->
              <div class="col-md-6">
                <label class="form-label fw-medium">No. Telepon</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-phone"></i></span>
                  <input type="number" class="form-control" name="no_tlp" placeholder="08xxxxxxxxxx" required>
                </div>
              </div>
              
              <!-- Tanggal Pendaftaran -->
              <div class="col-md-6">
                <label class="form-label fw-medium">Tanggal Pendaftaran</label>
                <div class="input-group-modern">
                  <span class="input-icon"><i class="fa-solid fa-calendar"></i></span>
                  <input type="date" class="form-control" name="tgl_pendaftaran" value="<?= date('Y-m-d'); ?>" required>
                </div>
              </div>
            </div>
            
            <div class="d-flex gap-3 mt-4">
              <button type="submit" class="btn-modern btn-primary-modern flex-grow-1" name="signUp">
                <i class="fa-solid fa-user-plus"></i>
                Daftar Sekarang
              </button>
              <button type="reset" class="btn-modern btn-warning-modern">
                <i class="fa-solid fa-rotate"></i>
                Reset
              </button>
            </div>
            
            <div class="text-center mt-4 pt-3 border-top">
              <p class="mb-0">Sudah punya akun? <a href="sign_in.php" class="gradient-text fw-bold text-decoration-none">Sign In</a></p>
            </div>
          </form>
        </div>
      </div>
    </div>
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
  
  <script>
    (() => {
      'use strict'
      const forms = document.querySelectorAll('.needs-validation')
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }
          form.classList.add('was-validated')
        }, false)
      })
    })()
  </script>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</body>
</html>