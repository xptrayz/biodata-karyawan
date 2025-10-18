<?php
session_start();
if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Biodata Karyawan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="logo">
                    <i class="fas fa-users"></i>
                    <h1>Biodata Karyawan</h1>
                </div>
                <p>Sistem Manajemen Data Karyawan</p>
            </div>
            
            <div class="card-body">
                <div id="alert-message" class="alert">
                    <?php
                    if(isset($_SESSION['error'])) {
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                    }
                    if(isset($_SESSION['success'])) {
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                    }
                    ?>
                </div>
                
                <div class="tab-content active" id="login-content">
                    <h2 style="margin-bottom: 20px;">Login Menggunakan</h2>
                    <form id="login-form" action="login.php" method="POST">
                        <div class="form-group">
                            <label class="form-label" for="login-email">Email</label>
                            <input type="email" class="form-control" id="login-email" name="email" placeholder="Masukkan email" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="login-password">Password</label>
                            <input type="password" class="form-control" id="login-password" name="password" placeholder="Masukkan password" required>
                        </div>
                        <button type="submit" class="btn btn-block">Login</button>
                    </form>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <p>Belum punya akun? <a href="register.php" style="color: var(--primary);">Daftar sebagai Karyawan</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>