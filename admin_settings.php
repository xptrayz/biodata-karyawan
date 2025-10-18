<?php
session_start();
require_once 'config/database.php';


if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header("Location: index.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();


$query = "SELECT * FROM users WHERE id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$admin_data = $stmt->fetch(PDO::FETCH_ASSOC);

$success_message = '';
$error_message = '';


if($_POST) {
    $action = $_POST['action'];
    
    if($action == 'change_email') {
        $new_email = $_POST['new_email'];
        $confirm_email = $_POST['confirm_email'];
        $password = $_POST['password'];
        

        if($new_email !== $confirm_email) {
            $error_message = "Email baru dan konfirmasi email tidak cocok!";
        } elseif(!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $error_message = "Format email tidak valid!";
        } elseif(!password_verify($password, $admin_data['password'])) {
            $error_message = "Password salah!";
        } else {

            $query_check = "SELECT id FROM users WHERE email = :email AND id != :user_id";
            $stmt_check = $db->prepare($query_check);
            $stmt_check->bindParam(':email', $new_email);
            $stmt_check->bindParam(':user_id', $_SESSION['user_id']);
            $stmt_check->execute();
            
            if($stmt_check->rowCount() > 0) {
                $error_message = "Email sudah digunakan oleh user lain!";
            } else {

                $query_update_user = "UPDATE users SET email = :email WHERE id = :user_id";
                $stmt_update_user = $db->prepare($query_update_user);
                $stmt_update_user->bindParam(':email', $new_email);
                $stmt_update_user->bindParam(':user_id', $_SESSION['user_id']);
                

                $query_update_employee = "UPDATE employees SET email = :email WHERE user_id = :user_id";
                $stmt_update_employee = $db->prepare($query_update_employee);
                $stmt_update_employee->bindParam(':email', $new_email);
                $stmt_update_employee->bindParam(':user_id', $_SESSION['user_id']);
                
                if($stmt_update_user->execute()) {
                    $stmt_update_employee->execute();
                    $_SESSION['user_email'] = $new_email;
                    $admin_data['email'] = $new_email;
                    $success_message = "Email berhasil diubah!";
                } else {
                    $error_message = "Gagal mengubah email!";
                }
            }
        }
    }
    
    elseif($action == 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        

        if(!password_verify($current_password, $admin_data['password'])) {
            $error_message = "Password saat ini salah!";
        } elseif($new_password !== $confirm_password) {
            $error_message = "Password baru dan konfirmasi password tidak cocok!";
        } elseif(strlen($new_password) < 6) {
            $error_message = "Password baru harus minimal 6 karakter!";
        } else {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query_update = "UPDATE users SET password = :password, is_default_password = FALSE, last_password_change = NOW() WHERE id = :user_id";
            $stmt_update = $db->prepare($query_update);
            $stmt_update->bindParam(':password', $hashed_password);
            $stmt_update->bindParam(':user_id', $_SESSION['user_id']);
            
            if($stmt_update->execute()) {
                $success_message = "Password berhasil diubah!";
                $admin_data['is_default_password'] = 0;
                

                $query = "SELECT * FROM users WHERE id = :user_id";
                $stmt = $db->prepare($query);
                $stmt->bindParam(':user_id', $_SESSION['user_id']);
                $stmt->execute();
                $admin_data = $stmt->fetch(PDO::FETCH_ASSOC);
            } else {
                $error_message = "Gagal mengubah password!";
            }
        }
    }
}


$query = "SELECT * FROM users WHERE id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();
$admin_data = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Admin - Biodata Karyawan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header">
                <div class="logo">
                    <i class="fas fa-cogs"></i>
                    <h1>Pengaturan Admin</h1>
                </div>
                <p>Kelola email dan password administrator</p>
            </div>
            
            <div class="card-body">

                <div class="user-info">
                    <div class="user-details">
                        <div class="user-avatar">
                            <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <h3><?php echo $_SESSION['user_name']; ?></h3>
                            <p><?php echo $_SESSION['user_email']; ?></p>
                            <span class="user-role role-admin">
                                Administrator
                            </span>
                        </div>
                    </div>
                    <div>
                        <a href="dashboard.php" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <a href="logout.php" class="btn logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                </div>
                

                <?php if($success_message): ?>
                <div class="alert alert-success">
                    <?php echo $success_message; ?>
                </div>
                <?php endif; ?>
                
                <?php if($error_message): ?>
                <div class="alert alert-danger">
                    <?php echo $error_message; ?>
                </div>
                <?php endif; ?>
                

                <div class="security-status">
                    <h3><i class="fas fa-shield-alt"></i> Status Keamanan</h3>
                    <div class="status-grid">
                        <div class="status-item <?php echo $admin_data['is_default_password'] ? 'status-warning' : 'status-success'; ?>">
                            <div class="status-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="status-info">
                                <h4>Password</h4>
                                <p><?php echo $admin_data['is_default_password'] ? 'Masih menggunakan password default' : 'Password sudah diganti'; ?></p>
                                <?php if($admin_data['is_default_password']): ?>
                                <span class="status-badge badge-warning">Rentan</span>
                                <?php else: ?>
                                <span class="status-badge badge-success">Aman</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="status-item status-info">
                            <div class="status-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="status-info">
                                <h4>Email</h4>
                                <p><?php echo $admin_data['email']; ?></p>
                                <span class="status-badge badge-info">Aktif</span>
                            </div>
                        </div>
                        
                        <?php if($admin_data['last_password_change']): ?>
                        <div class="status-item status-info">
                            <div class="status-icon">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="status-info">
                                <h4>Password Terakhir Diubah</h4>
                                <p><?php echo date('d F Y H:i', strtotime($admin_data['last_password_change'])); ?></p>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                

                <div class="setting-section">
                    <h3><i class="fas fa-envelope"></i> Ubah Email</h3>
                    <form method="POST" class="setting-form">
                        <input type="hidden" name="action" value="change_email">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="new_email">Email Baru</label>
                                <input type="email" class="form-control" id="new_email" name="new_email" value="<?php echo $admin_data['email']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="confirm_email">Konfirmasi Email Baru</label>
                                <input type="email" class="form-control" id="confirm_email" name="confirm_email" value="<?php echo $admin_data['email']; ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="password">Password Saat Ini</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-sync-alt"></i> Ubah Email
                        </button>
                    </form>
                </div>
                

                <div class="setting-section">
                    <h3><i class="fas fa-key"></i> Ubah Password</h3>
                    <form method="POST" class="setting-form">
                        <input type="hidden" name="action" value="change_password">
                        <div class="form-group">
                            <label class="form-label" for="current_password">Password Saat Ini</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="new_password">Password Baru</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" minlength="6" required>
                                <small class="form-text">Minimal 6 karakter</small>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="confirm_password">Konfirmasi Password Baru</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="6" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-lock"></i> Ubah Password
                        </button>
                    </form>
                </div>
                

                <div class="security-tips">
                    <h3><i class="fas fa-lightbulb"></i> Tips Keamanan</h3>
                    <div class="tips-list">
                        <div class="tip-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Ganti password default sesegera mungkin</span>
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Gunakan password yang kuat dan unik</span>
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Jangan bagikan password kepada siapapun</span>
                        </div>
                        <div class="tip-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Ganti password secara berkala</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
    <script>

        document.addEventListener('DOMContentLoaded', function() {

            const emailForm = document.querySelector('form input[value="change_email"]');
            if(emailForm) {
                emailForm.closest('form').addEventListener('submit', function(e) {
                    const newEmail = document.getElementById('new_email').value;
                    const confirmEmail = document.getElementById('confirm_email').value;
                    
                    if(newEmail !== confirmEmail) {
                        e.preventDefault();
                        alert('Email baru dan konfirmasi email tidak cocok!');
                        return false;
                    }
                });
            }
            

            const passwordForm = document.querySelector('form input[value="change_password"]');
            if(passwordForm) {
                passwordForm.closest('form').addEventListener('submit', function(e) {
                    const newPassword = document.getElementById('new_password').value;
                    const confirmPassword = document.getElementById('confirm_password').value;
                    
                    if(newPassword !== confirmPassword) {
                        e.preventDefault();
                        alert('Password baru dan konfirmasi password tidak cocok!');
                        return false;
                    }
                    
                    if(newPassword.length < 6) {
                        e.preventDefault();
                        alert('Password baru harus minimal 6 karakter!');
                        return false;
                    }
                });
            }
        });
    </script>
</body>
</html>