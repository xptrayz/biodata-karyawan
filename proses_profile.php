<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();


function uploadPhoto($file) {
    $target_dir = "uploads/";
    

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $imageFileType = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $filename = uniqid() . '_' . time() . '.' . $imageFileType;
    $target_file = $target_dir . $filename;
    
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return ["success" => false, "error" => "File bukan gambar."];
    }
    
    if ($file["size"] > 2097152) {
        return ["success" => false, "error" => "Ukuran file terlalu besar (max 2MB)."];
    }
    
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        return ["success" => false, "error" => "Hanya format JPG, JPEG, PNG & GIF yang diizinkan."];
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return ["success" => true, "filename" => $filename];
    } else {
        return ["success" => false, "error" => "Terjadi kesalahan saat upload file."];
    }
}

if($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $position = $_POST['position'];
    $department = $_POST['department'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $birth_place = $_POST['birth_place'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    

    if($email != $_SESSION['user_email']) {
        $query_check = "SELECT id FROM users WHERE email = :email AND id != :user_id";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->bindParam(':email', $email);
        $stmt_check->bindParam(':user_id', $_SESSION['user_id']);
        $stmt_check->execute();
        
        if($stmt_check->rowCount() > 0) {
            $_SESSION['error'] = "Email sudah digunakan oleh user lain!";
            header("Location: dashboard.php");
            exit;
        }
    }
    

    $photo_filename = null;
    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_result = uploadPhoto($_FILES['photo']);
        if($upload_result['success']) {
            $photo_filename = $upload_result['filename'];
            

            $query_old = "SELECT photo FROM employees WHERE user_id = :user_id";
            $stmt_old = $db->prepare($query_old);
            $stmt_old->bindParam(':user_id', $_SESSION['user_id']);
            $stmt_old->execute();
            $old_employee = $stmt_old->fetch(PDO::FETCH_ASSOC);
            
            if($old_employee && $old_employee['photo']) {
                $old_photo_path = "uploads/" . $old_employee['photo'];
                if(file_exists($old_photo_path)) {
                    unlink($old_photo_path);
                }
            }
        } else {
            $_SESSION['error'] = $upload_result['error'];
            header("Location: dashboard.php");
            exit;
        }
    }
    

    $query_user = "UPDATE users SET name = :name, email = :email WHERE id = :user_id";
    $stmt_user = $db->prepare($query_user);
    $stmt_user->bindParam(':name', $name);
    $stmt_user->bindParam(':email', $email);
    $stmt_user->bindParam(':user_id', $_SESSION['user_id']);
    
    if($stmt_user->execute()) {

        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        

        $query_check = "SELECT id FROM employees WHERE user_id = :user_id";
        $stmt_check = $db->prepare($query_check);
        $stmt_check->bindParam(':user_id', $_SESSION['user_id']);
        $stmt_check->execute();
        
        if($stmt_check->rowCount() > 0) {

            if($photo_filename) {
                $query_employee = "UPDATE employees SET name = :name, position = :position, department = :department, 
                                  email = :email, phone = :phone, address = :address, 
                                  photo = :photo, birth_place = :birth_place, birth_date = :birth_date, gender = :gender
                                  WHERE user_id = :user_id";
            } else {
                $query_employee = "UPDATE employees SET name = :name, position = :position, department = :department, 
                                  email = :email, phone = :phone, address = :address,
                                  birth_place = :birth_place, birth_date = :birth_date, gender = :gender
                                  WHERE user_id = :user_id";
            }
        } else {

            $query_employee = "INSERT INTO employees (user_id, name, position, department, email, phone, address, 
                              photo, birth_place, birth_date, gender) 
                              VALUES (:user_id, :name, :position, :department, :email, :phone, :address, 
                              :photo, :birth_place, :birth_date, :gender)";
        }
        
        $stmt_employee = $db->prepare($query_employee);
        $stmt_employee->bindParam(':user_id', $_SESSION['user_id']);
        $stmt_employee->bindParam(':name', $name);
        $stmt_employee->bindParam(':position', $position);
        $stmt_employee->bindParam(':department', $department);
        $stmt_employee->bindParam(':email', $email);
        $stmt_employee->bindParam(':phone', $phone);
        $stmt_employee->bindParam(':address', $address);
        $stmt_employee->bindParam(':birth_place', $birth_place);
        $stmt_employee->bindParam(':birth_date', $birth_date);
        $stmt_employee->bindParam(':gender', $gender);
        
        if($photo_filename) {
            $stmt_employee->bindParam(':photo', $photo_filename);
        }
        
        if($stmt_employee->execute()) {
            $_SESSION['success'] = "Profil berhasil diperbarui!";
        } else {
            $_SESSION['error'] = "Gagal memperbarui data karyawan!";
        }
    } else {
        $_SESSION['error'] = "Gagal memperbarui profil user!";
    }
}

header("Location: dashboard.php");
exit;
?>