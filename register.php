<?php
session_start();
require_once 'config/database.php';

if($_POST) {
    $database = new Database();
    $db = $database->getConnection();
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    

    if($password !== $confirm_password) {
        $_SESSION['error'] = "Password dan konfirmasi password tidak cocok!";
        header("Location: register.php");
        exit;
    }
    

    $query = "SELECT id FROM users WHERE email = :email";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    if($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Email sudah terdaftar!";
        header("Location: register.php");
        exit;
    }
    

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'karyawan')";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashed_password);
    
    if($stmt->execute()) {

        $user_id = $db->lastInsertId();
        $query_employee = "INSERT INTO employees (user_id, name, position, department, email, phone, address) 
                          VALUES (:user_id, :name, 'Karyawan Baru', 'TBD', :email, '', '')";
        $stmt_employee = $db->prepare($query_employee);
        $stmt_employee->bindParam(':user_id', $user_id);
        $stmt_employee->bindParam(':name', $name);
        $stmt_employee->bindParam(':email', $email);
        $stmt_employee->execute();
        
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat mendaftar.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Biodata Karyawan</title>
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
                    <h1>Daftar Akun Karyawan</h1>
                </div>
                <p>Buat akun untuk mengakses sistem</p>
            </div>
            
            <div class="card-body">
                <div id="alert-message" class="alert">
                    <?php
                    if(isset($_SESSION['error'])) {
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                    }
                    ?>
                </div>
                
                <div class="tab-content active">
                    <h2 style="margin-bottom: 20px;">Registrasi Akun</h2>
                    <form id="register-form" action="register.php" method="POST">
                        <div class="form-group">
                            <label class="form-label" for="register-name">Nama Lengkap</label>
                            <input type="text" class="form-control" id="register-name" name="name" placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="register-email">Email</label>
                            <input type="email" class="form-control" id="register-email" name="email" placeholder="Masukkan email" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="register-password">Password</label>
                            <input type="password" class="form-control" id="register-password" name="password" placeholder="Buat password (minimal 6 karakter)" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="register-confirm-password">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="register-confirm-password" name="confirm_password" placeholder="Ulangi password" required>
                        </div>
                        <button type="submit" class="btn btn-block">Daftar</button>
                    </form>
                    
                    <div style="text-align: center; margin-top: 20px;">
                        <p>Sudah punya akun? <a href="index.php" style="color: var(--primary);">Login di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>