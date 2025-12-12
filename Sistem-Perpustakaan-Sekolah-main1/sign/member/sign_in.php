<?php 
session_start();

//Jika member sudah login, tidak boleh kembali ke halaman login ,kecuali logout
if(isset($_SESSION["signIn"]) ) {
  header("Location: ../../DashboardMember/dashboardMember.php");
  exit;
}

require "../../loginSystem/connect.php";

if(isset($_POST["signIn"]) ) {
  
  $nama = strtolower($_POST["nama"]);
  $nisn = $_POST["nisn"];
  $password = $_POST["password"];
  
  
  $result = mysqli_query($connect, "SELECT * FROM member WHERE nama = '$nama' AND nisn = $nisn");
  
  if(mysqli_num_rows($result) === 1) {
    //cek pw 
    $pw = mysqli_fetch_assoc($result);
    if(password_verify($password, $pw["password"]) ) {
      // SET SESSION 
      $_SESSION["signIn"] = true;
      $_SESSION["member"]["nama"] = $nama;
      $_SESSION["member"]["nisn"] = $nisn;
      header("Location: ../../DashboardMember/dashboardMember.php");
      exit;
    }
  }
  $error = true;
  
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
  <title>Sign In - Member | CakraPerpus</title>
</head>
<body class="login-page">
  <div class="login-card">
    <div class="login-avatar">
      <img src="../../assets/memberLogo.png" alt="Member">
    </div>
    
    <h2 class="login-title">Selamat Datang!</h2>
    <p class="login-subtitle">Masuk sebagai <span class="gradient-text fw-bold">Siswa</span></p>
    
    <?php if(isset($error)) : ?>
      <div class="alert-modern alert-danger-modern">
        <i class="fa-solid fa-circle-exclamation alert-icon"></i>
        <span>Nama / NISN / Password tidak sesuai!</span>
      </div>
    <?php endif; ?>
    
    <form action="" method="post" class="needs-validation" novalidate>
      <div class="form-group-modern">
        <label class="form-label-modern">Nama Lengkap</label>
        <div class="input-group-modern">
          <i class="fa-solid fa-user input-icon"></i>
          <input type="text" class="form-control-modern" name="nama" placeholder="Masukkan nama lengkap" required>
        </div>
      </div>
      
      <div class="form-group-modern">
        <label class="form-label-modern">NISN</label>
        <div class="input-group-modern">
          <i class="fa-solid fa-hashtag input-icon"></i>
          <input type="number" class="form-control-modern" name="nisn" placeholder="Masukkan NISN" required>
        </div>
      </div>
      
      <div class="form-group-modern">
        <label class="form-label-modern">Password</label>
        <div class="input-group-modern">
          <i class="fa-solid fa-lock input-icon"></i>
          <input type="password" class="form-control-modern" name="password" placeholder="Masukkan password" required>
        </div>
      </div>
      
      <div class="d-grid gap-2 mt-4">
        <button class="btn-modern btn-primary-modern" type="submit" name="signIn">
          <i class="fa-solid fa-right-to-bracket"></i>
          Sign In
        </button>
        <a class="btn-modern btn-outline-modern" href="../link_login.html">
          <i class="fa-solid fa-arrow-left"></i>
          Kembali
        </a>
      </div>
      
      <div class="text-center mt-4">
        <p class="text-muted mb-0">
          Belum punya akun? 
          <a href="sign_up.php" class="gradient-text fw-bold text-decoration-none">Daftar Sekarang</a>
        </p>
      </div>
    </form>
  </div>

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