<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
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

if($_POST['action'] == 'tambah') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $department = $_POST['department'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $birth_place = $_POST['birth_place'];
    $birth_date = $_POST['birth_date'];
    $gender = $_POST['gender'];
    
    $photo_filename = null;
    

    if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $upload_result = uploadPhoto($_FILES['photo']);
        if($upload_result['success']) {
            $photo_filename = $upload_result['filename'];
        } else {
            $_SESSION['error'] = $upload_result['error'];
            header("Location: dashboard.php");
            exit;
        }
    }
    

    $query_check = "SELECT id FROM employees WHERE email = :email";
    $stmt_check = $db->prepare($query_check);
    $stmt_check->bindParam(':email', $email);
    $stmt_check->execute();
    
    if($stmt_check->rowCount() > 0) {
        $_SESSION['error'] = "Email sudah digunakan oleh karyawan lain!";
        header("Location: dashboard.php");
        exit;
    }
    
    $query = "INSERT INTO employees (name, position, department, email, phone, address, photo, birth_place, birth_date, gender) 
              VALUES (:name, :position, :department, :email, :phone, :address, :photo, :birth_place, :birth_date, :gender)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':position', $position);
    $stmt->bindParam(':department', $department);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':photo', $photo_filename);
    $stmt->bindParam(':birth_place', $birth_place);
    $stmt->bindParam(':birth_date', $birth_date);
    $stmt->bindParam(':gender', $gender);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Data karyawan berhasil ditambahkan!";
    } else {
        $_SESSION['error'] = "Gagal menambahkan data karyawan!";
    }
}


if(isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    

    $query_select = "SELECT photo FROM employees WHERE id = :id";
    $stmt_select = $db->prepare($query_select);
    $stmt_select->bindParam(':id', $id);
    $stmt_select->execute();
    $employee = $stmt_select->fetch(PDO::FETCH_ASSOC);
    

    if($employee && $employee['photo']) {
        $photo_path = "uploads/" . $employee['photo'];
        if(file_exists($photo_path)) {
            unlink($photo_path);
        }
    }
    
    $query = "DELETE FROM employees WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    
    if($stmt->execute()) {
        $_SESSION['success'] = "Data karyawan berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus data karyawan!";
    }
}

header("Location: dashboard.php");
exit;
?>