<?php
session_start();

if(isset($_SESSION["signIn"]) ) {
  header("Location: ../../DashboardAdmin/dashboardAdmin.php");
  exit;
}

require "../../loginSystem/connect.php";

if(isset($_POST["signIn"]) ) {
  
  $nama = strtolower($_POST["nama_admin"]);
  $password = $_POST["password"];
  
  $result = mysqli_query($connect, "SELECT * FROM admin WHERE nama_admin = '$nama' AND password = '$password' ");
  
  if(mysqli_num_rows($result) === 1) {
    //SET SESSION 
    $_SESSION["signIn"] = true;
    $_SESSION["admin"]["nama_admin"] = $nama;
    header("Location: ../../DashboardAdmin/dashboardAdmin.php");
      exit;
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
  <title>Sign In - Admin | CakraPerpus</title>
</head>
<body class="login-page" style="background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);">
  <div class="login-card">
    <div class="login-avatar" style="background: linear-gradient(135deg, #4a5568 0%, #2d3748 100%);">
      <img src="../../assets/adminLogo.png" alt="Admin">
    </div>
    
    <h2 class="login-title">Admin Panel</h2>
    <p class="login-subtitle">Masuk sebagai <span class="fw-bold" style="color: #4a5568;">Administrator</span></p>
    
    <?php if(isset($error)) : ?>
      <div class="alert-modern alert-danger-modern">
        <i class="fa-solid fa-circle-exclamation alert-icon"></i>
        <span>Nama atau Password Salah!</span>
      </div>
    <?php endif; ?>
    
    <form action="" method="post" class="needs-validation" novalidate>
      <div class="form-group-modern">
        <label class="form-label-modern">Nama Admin</label>
        <div class="input-group-modern">
          <i class="fa-solid fa-user-shield input-icon"></i>
          <input type="text" class="form-control-modern" name="nama_admin" placeholder="Masukkan nama admin" required>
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
        <button class="btn-modern btn-secondary-modern" type="submit" name="signIn">
          <i class="fa-solid fa-right-to-bracket"></i>
          Sign In
        </button>
        <a class="btn-modern btn-outline-modern" href="../link_login.html">
          <i class="fa-solid fa-arrow-left"></i>
          Kembali
        </a>
      </div>
    </form>
    
    <div class="mt-4 pt-3 border-top text-center">
      <small class="text-muted">
        <i class="fa-solid fa-shield-halved me-1"></i>
        Akses Administrator Terproteksi
      </small>
    </div>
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