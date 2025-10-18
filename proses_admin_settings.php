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

if($_POST) {
    $action = $_POST['action'];
    
    if($action == 'change_email') {
        $new_email = $_POST['new_email'];
        $confirm_email = $_POST['confirm_email'];
        $password = $_POST['password'];
        

        if($new_email !== $confirm_email) {
            $_SESSION['error'] = "Email baru dan konfirmasi email tidak cocok!";
        } elseif(!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Format email tidak valid!";
        } elseif(!password_verify($password, $admin_data['password'])) {
            $_SESSION['error'] = "Password salah!";
        } else {

            $query_check = "SELECT id FROM users WHERE email = :email AND id != :user_id";
            $stmt_check = $db->prepare($query_check);
            $stmt_check->bindParam(':email', $new_email);
            $stmt_check->bindParam(':user_id', $_SESSION['user_id']);
            $stmt_check->execute();
            
            if($stmt_check->rowCount() > 0) {
                $_SESSION['error'] = "Email sudah digunakan oleh user lain!";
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
                    $_SESSION['success'] = "Email berhasil diubah!";
                } else {
                    $_SESSION['error'] = "Gagal mengubah email!";
                }
            }
        }
    }
    
    elseif($action == 'change_password') {
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];
        

        if(!password_verify($current_password, $admin_data['password'])) {
            $_SESSION['error'] = "Password saat ini salah!";
        } elseif($new_password !== $confirm_password) {
            $_SESSION['error'] = "Password baru dan konfirmasi password tidak cocok!";
        } elseif(strlen($new_password) < 6) {
            $_SESSION['error'] = "Password baru harus minimal 6 karakter!";
        } else {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $query_update = "UPDATE users SET password = :password, is_default_password = FALSE, last_password_change = NOW() WHERE id = :user_id";
            $stmt_update = $db->prepare($query_update);
            $stmt_update->bindParam(':password', $hashed_password);
            $stmt_update->bindParam(':user_id', $_SESSION['user_id']);
            
            if($stmt_update->execute()) {
                $_SESSION['success'] = "Password berhasil diubah!";
            } else {
                $_SESSION['error'] = "Gagal mengubah password!";
            }
        }
    }
}

header("Location: dashboard.php");
exit;
?>