<?php
session_start();
require_once 'config/database.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();


$query = "SELECT COUNT(*) as total FROM employees";
$stmt = $db->prepare($query);
$stmt->execute();
$total_karyawan = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$query = "SELECT COUNT(DISTINCT department) as total FROM employees";
$stmt = $db->prepare($query);
$stmt->execute();
$total_departemen = $stmt->fetch(PDO::FETCH_ASSOC)['total'];


$query_employees = "SELECT * FROM employees ORDER BY created_at DESC LIMIT 5";
$stmt_employees = $db->prepare($query_employees);
$stmt_employees->execute();
$recent_employees = $stmt_employees->fetchAll(PDO::FETCH_ASSOC);


$is_default_password = false;
if($_SESSION['user_role'] == 'admin') {
    $query_admin = "SELECT is_default_password FROM users WHERE id = :user_id";
    $stmt_admin = $db->prepare($query_admin);
    $stmt_admin->bindParam(':user_id', $_SESSION['user_id']);
    $stmt_admin->execute();
    $admin_status = $stmt_admin->fetch(PDO::FETCH_ASSOC);
    $is_default_password = $admin_status && $admin_status['is_default_password'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Biodata Karyawan</title>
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
                    <h1>Dashboard</h1>
                </div>
                <p>Selamat datang, <?php echo $_SESSION['user_name']; ?>!</p>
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
                            <span class="user-role role-<?php echo $_SESSION['user_role']; ?>">
                                <?php echo ucfirst($_SESSION['user_role']); ?>
                            </span>
                        </div>
                    </div>
                    <a href="logout.php" class="btn logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
                

                <div class="tabs">
                    <div class="tab active" data-tab="dashboard">Dashboard</div>
                    <div class="tab" data-tab="karyawan">Data Karyawan</div>
                    <div class="tab" data-tab="profile">Profil Saya</div>
                    <?php if($_SESSION['user_role'] == 'admin'): ?>
                    <div class="tab" data-tab="tambah-karyawan">Tambah Karyawan</div>
                    <div class="tab" data-tab="admin-settings">Pengaturan Admin</div>
                    <?php endif; ?>
                </div>
                
                <div id="alert-message" class="alert">
                    <?php
                    if(isset($_SESSION['success'])) {
                        echo $_SESSION['success'];
                        unset($_SESSION['success']);
                    }
                    if(isset($_SESSION['error'])) {
                        echo $_SESSION['error'];
                        unset($_SESSION['error']);
                    }
                    ?>
                </div>
                
 
                <div class="tab-content active" id="dashboard-content">
                    <h2 style="margin-bottom: 20px;">Overview Sistem</h2>
                    

                    <?php if($is_default_password): ?>
                    <div class="warning-banner">
                        <i class="fas fa-exclamation-triangle"></i>
                        <div class="warning-content">
                            <h4>Peringatan Keamanan!</h4>
                            <p>Anda masih menggunakan password default. Segera ganti password untuk keamanan sistem.</p>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="stats-container">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-users"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_karyawan; ?></h3>
                                <p>Total Karyawan</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $total_departemen; ?></h3>
                                <p>Total Departemen</p>
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="stat-info">
                                <h3><?php echo $_SESSION['user_role'] == 'admin' ? 'Admin' : 'Karyawan'; ?></h3>
                                <p>Role Anda</p>
                            </div>
                        </div>
                    </div>
                    

                    <div style="margin-top: 30px;">
                        <h3 style="margin-bottom: 15px;">Karyawan Terbaru</h3>
                        <div class="employee-list">
                            <?php if(count($recent_employees) > 0): ?>
                                <?php foreach($recent_employees as $employee): 
                                    $gender_label = $employee['gender'] == 'L' ? 'Laki-laki' : 'Perempuan';
                                ?>
                                <div class="employee-card">
                                    <div class="employee-avatar">
                                        <?php if($employee['photo']): ?>
                                            <img src="uploads/<?php echo $employee['photo']; ?>" alt="<?php echo $employee['name']; ?>">
                                        <?php else: ?>
                                            <?php echo strtoupper(substr($employee['name'], 0, 1)); ?>
                                        <?php endif; ?>
                                    </div>
                                    <div class="employee-info">
                                        <h4><?php echo $employee['name']; ?></h4>
                                        <p><?php echo $employee['position']; ?> • <?php echo $employee['department']; ?></p>
                                        <p><?php echo $employee['email']; ?></p>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p style="text-align: center; color: var(--gray);">Belum ada data karyawan.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="quick-actions" style="margin-top: 30px;">
                        <h3 style="margin-bottom: 15px;">Aksi Cepat</h3>
                        <div class="action-buttons">
                            <button class="btn" onclick="showTab('karyawan')">
                                <i class="fas fa-list"></i> Lihat Data Karyawan
                            </button>
                            <button class="btn btn-outline" onclick="showTab('profile')">
                                <i class="fas fa-user"></i> Edit Profil
                            </button>
                            <?php if($_SESSION['user_role'] == 'admin'): ?>
                            <button class="btn btn-success" onclick="showTab('tambah-karyawan')">
                                <i class="fas fa-plus"></i> Tambah Karyawan
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                

                <div class="tab-content" id="karyawan-content">
                    <h2 style="margin-bottom: 20px;">Data Karyawan</h2>
                    
                    <div class="employee-list">
                        <?php
                        $query_all = "SELECT * FROM employees ORDER BY name";
                        $stmt_all = $db->prepare($query_all);
                        $stmt_all->execute();
                        $all_employees = $stmt_all->fetchAll(PDO::FETCH_ASSOC);
                        
                        if(count($all_employees) > 0): 
                            foreach($all_employees as $employee): 
                                $gender_label = $employee['gender'] == 'L' ? 'Laki-laki' : 'Perempuan';
                                $birth_date_formatted = $employee['birth_date'] ? date('d/m/Y', strtotime($employee['birth_date'])) : '-';
                        ?>
                        <div class="employee-card">
                            <div class="employee-avatar">
                                <?php if($employee['photo']): ?>
                                    <img src="uploads/<?php echo $employee['photo']; ?>" alt="<?php echo $employee['name']; ?>">
                                <?php else: ?>
                                    <?php echo strtoupper(substr($employee['name'], 0, 1)); ?>
                                <?php endif; ?>
                            </div>
                            <div class="employee-info">
                                <h4><?php echo $employee['name']; ?></h4>
                                <p><?php echo $employee['position']; ?> • <?php echo $employee['department']; ?></p>
                                <p><?php echo $employee['email']; ?> • <?php echo $employee['phone']; ?></p>
                                <p><small>TTL: <?php echo $employee['birth_place'] ?? '-'; ?>, <?php echo $birth_date_formatted; ?> • <?php echo $gender_label; ?></small></p>
                            </div>
                            <?php if($_SESSION['user_role'] == 'admin'): ?>
                            <div class="action-buttons">
                                <a href="proses_karyawan.php?action=delete&id=<?php echo $employee['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Yakin ingin menghapus karyawan <?php echo $employee['name']; ?>?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <p style="text-align: center; color: var(--gray);">Belum ada data karyawan.</p>
                        <?php endif; ?>
                    </div>
                </div>
                

                <div class="tab-content" id="profile-content">
                    <?php

                    $query_profile = "SELECT u.*, e.position, e.department, e.phone, e.address, e.photo, e.birth_place, e.birth_date, e.gender 
                                    FROM users u 
                                    LEFT JOIN employees e ON u.id = e.user_id 
                                    WHERE u.id = :user_id";
                    $stmt_profile = $db->prepare($query_profile);
                    $stmt_profile->bindParam(':user_id', $_SESSION['user_id']);
                    $stmt_profile->execute();
                    $profile = $stmt_profile->fetch(PDO::FETCH_ASSOC);
                    
                    $gender_label = '';
                    if(isset($profile['gender'])) {
                        $gender_label = $profile['gender'] == 'L' ? 'Laki-laki' : 'Perempuan';
                    }
                    ?>
                    
                    <div class="profile-section">
                        <div class="profile-header">
                            <div class="employee-photo">
                                <?php if(isset($profile['photo']) && !empty($profile['photo'])): ?>
                                    <img src="uploads/<?php echo $profile['photo']; ?>" alt="Foto Profil">
                                <?php else: ?>
                                    <div class="photo-preview">
                                        <div class="default-avatar">
                                            <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="profile-info">
                                <h3><?php echo $_SESSION['user_name']; ?></h3>
                                <p><?php echo $_SESSION['user_email']; ?></p>
                                <p><?php echo $profile['position'] ?? 'Karyawan'; ?></p>
                                <span class="user-role role-<?php echo $_SESSION['user_role']; ?>">
                                    <?php echo ucfirst($_SESSION['user_role']); ?>
                                </span>
                            </div>
                        </div>
                        

                        <?php if(isset($profile['birth_place']) || isset($profile['birth_date']) || isset($profile['gender'])): ?>
                        <div class="employee-basic-info">
                            <h4>Informasi Pribadi</h4>
                            <div class="info-grid">
                                <?php if(isset($profile['birth_place'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Tempat Lahir:</span>
                                    <span class="info-value"><?php echo $profile['birth_place']; ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if(isset($profile['birth_date'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Tanggal Lahir:</span>
                                    <span class="info-value"><?php echo date('d F Y', strtotime($profile['birth_date'])); ?></span>
                                </div>
                                <?php endif; ?>
                                
                                <?php if(isset($profile['gender'])): ?>
                                <div class="info-item">
                                    <span class="info-label">Jenis Kelamin:</span>
                                    <span class="info-value"><?php echo $gender_label; ?></span>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <h3 style="margin-bottom: 20px;">Edit Profil</h3>
                    <form id="profile-form" action="proses_profile.php" method="POST" enctype="multipart/form-data">

                        <div class="photo-upload">
                            <div class="photo-preview">
                                <?php if(isset($profile['photo']) && !empty($profile['photo'])): ?>
                                    <img src="uploads/<?php echo $profile['photo']; ?>" alt="Foto Profil" id="profile-photo-preview">
                                <?php else: ?>
                                    <div class="default-avatar" id="profile-photo-preview">
                                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="upload-controls">
                                <label class="upload-btn">
                                    <i class="fas fa-upload"></i> Ganti Foto
                                    <input type="file" name="photo" accept="image/*" data-preview="profile-photo-preview">
                                </label>
                                <div class="file-info">Format: JPG, PNG, GIF (Max 2MB)</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="profile-name">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="profile-name" name="name" value="<?php echo $_SESSION['user_name']; ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="profile-email">Email *</label>
                                <input type="email" class="form-control" id="profile-email" name="email" value="<?php echo $_SESSION['user_email']; ?>" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="profile-position">Jabatan</label>
                                <input type="text" class="form-control" id="profile-position" name="position" value="<?php echo $profile['position'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="profile-department">Departemen</label>
                                <input type="text" class="form-control" id="profile-department" name="department" value="<?php echo $profile['department'] ?? ''; ?>">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="profile-phone">Telepon</label>
                                <input type="tel" class="form-control" id="profile-phone" name="phone" value="<?php echo $profile['phone'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin</label>
                                <div class="gender-options">
                                    <label class="gender-option">
                                        <input type="radio" name="gender" value="L" <?php echo (isset($profile['gender']) && $profile['gender'] == 'L') ? 'checked' : ''; ?>> Laki-laki
                                    </label>
                                    <label class="gender-option">
                                        <input type="radio" name="gender" value="P" <?php echo (isset($profile['gender']) && $profile['gender'] == 'P') ? 'checked' : ''; ?>> Perempuan
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="profile-birth-place">Tempat Lahir</label>
                                <input type="text" class="form-control" id="profile-birth-place" name="birth_place" value="<?php echo $profile['birth_place'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="profile-birth-date">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="profile-birth-date" name="birth_date" value="<?php echo $profile['birth_date'] ?? ''; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="profile-address">Alamat</label>
                            <textarea class="form-control" id="profile-address" name="address" rows="3"><?php echo $profile['address'] ?? ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    </form>
                </div>
                

                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <div class="tab-content" id="tambah-karyawan-content">
                    <h2 style="margin-bottom: 20px;">Tambah Data Karyawan</h2>
                    <form id="tambah-karyawan-form" action="proses_karyawan.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="tambah">
                        

                        <div class="photo-upload">
                            <div class="photo-preview">
                                <div class="default-avatar">
                                    <i class="fas fa-user"></i>
                                </div>
                            </div>
                            <div class="upload-controls">
                                <label class="upload-btn">
                                    <i class="fas fa-upload"></i> Pilih Foto
                                    <input type="file" name="photo" accept="image/*" data-preview="photo-preview">
                                </label>
                                <div class="file-info">Format: JPG, PNG, GIF (Max 2MB)</div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="employee-name">Nama Lengkap *</label>
                                <input type="text" class="form-control" id="employee-name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="employee-position">Jabatan *</label>
                                <input type="text" class="form-control" id="employee-position" name="position" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="employee-department">Departemen *</label>
                                <select class="form-control" id="employee-department" name="department" required>
                                    <option value="">Pilih Departemen</option>
                                    <option value="IT">IT</option>
                                    <option value="HR">HR</option>
                                    <option value="Finance">Finance</option>
                                    <option value="Marketing">Marketing</option>
                                    <option value="Operations">Operations</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="employee-email">Email *</label>
                                <input type="email" class="form-control" id="employee-email" name="email" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="employee-phone">Telepon *</label>
                                <input type="tel" class="form-control" id="employee-phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin *</label>
                                <div class="gender-options">
                                    <label class="gender-option">
                                        <input type="radio" name="gender" value="L" required> Laki-laki
                                    </label>
                                    <label class="gender-option">
                                        <input type="radio" name="gender" value="P"> Perempuan
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label" for="employee-birth-place">Tempat Lahir *</label>
                                <input type="text" class="form-control" id="employee-birth-place" name="birth_place" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label" for="employee-birth-date">Tanggal Lahir *</label>
                                <input type="date" class="form-control" id="employee-birth-date" name="birth_date" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="employee-address">Alamat *</label>
                            <textarea class="form-control" id="employee-address" name="address" rows="3" required></textarea>
                        </div>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit" class="btn" style="flex: 1;">Simpan</button>
                            <button type="button" class="btn btn-outline" onclick="showTab('karyawan')" style="flex: 1;">Batal</button>
                        </div>
                    </form>
                </div>
                <?php endif; ?>
                

                <?php if($_SESSION['user_role'] == 'admin'): ?>
                <div class="tab-content" id="admin-settings-content">
                    <h2 style="margin-bottom: 20px;">Pengaturan Administrator</h2>
                    
                    <div class="stats-container">
                        <div class="stat-card" onclick="showTab('admin-settings-email')" style="cursor: pointer;">
                            <div class="stat-icon" style="background: rgba(255, 193, 7, 0.1); color: var(--warning);">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Ubah Email</h3>
                                <p>Ganti alamat email administrator</p>
                            </div>
                        </div>
                        
                        <div class="stat-card" onclick="showTab('admin-settings-password')" style="cursor: pointer;">
                            <div class="stat-icon" style="background: rgba(75, 181, 67, 0.1); color: var(--success);">
                                <i class="fas fa-key"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Ubah Password</h3>
                                <p>Ganti password untuk keamanan</p>
                            </div>
                        </div>
                        
                        <div class="stat-card" onclick="window.open('admin_settings.php', '_blank')" style="cursor: pointer;">
                            <div class="stat-icon" style="background: rgba(67, 97, 238, 0.1); color: var(--primary);">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div class="stat-info">
                                <h3>Pengaturan Lengkap</h3>
                                <p>Buka halaman pengaturan admin</p>
                            </div>
                        </div>
                    </div>
                    

                    <div class="tab-content active" id="admin-settings-email">
                        <div class="setting-section">
                            <h3><i class="fas fa-envelope"></i> Ubah Email Cepat</h3>
                            <form action="proses_admin_settings.php" method="POST" class="setting-form">
                                <input type="hidden" name="action" value="change_email">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label" for="quick_new_email">Email Baru</label>
                                        <input type="email" class="form-control" id="quick_new_email" name="new_email" value="<?php echo $_SESSION['user_email']; ?>" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="quick_confirm_email">Konfirmasi Email</label>
                                        <input type="email" class="form-control" id="quick_confirm_email" name="confirm_email" value="<?php echo $_SESSION['user_email']; ?>" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="quick_password">Password Saat Ini</label>
                                    <input type="password" class="form-control" id="quick_password" name="password" required>
                                </div>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-sync-alt"></i> Ubah Email
                                </button>
                            </form>
                        </div>
                    </div>
                    

                    <div class="tab-content" id="admin-settings-password">
                        <div class="setting-section">
                            <h3><i class="fas fa-key"></i> Ubah Password Cepat</h3>
                            <form action="proses_admin_settings.php" method="POST" class="setting-form">
                                <input type="hidden" name="action" value="change_password">
                                <div class="form-group">
                                    <label class="form-label" for="quick_current_password">Password Saat Ini</label>
                                    <input type="password" class="form-control" id="quick_current_password" name="current_password" required>
                                </div>
                                <div class="form-row">
                                    <div class="form-group">
                                        <label class="form-label" for="quick_new_password">Password Baru</label>
                                        <input type="password" class="form-control" id="quick_new_password" name="new_password" minlength="6" required>
                                        <small class="form-text">Minimal 6 karakter</small>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label" for="quick_confirm_password">Konfirmasi Password</label>
                                        <input type="password" class="form-control" id="quick_confirm_password" name="confirm_password" minlength="6" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-lock"></i> Ubah Password
                                </button>
                            </form>
                        </div>
                    </div>
                    

                    <div class="security-tips">
                        <h3><i class="fas fa-lightbulb"></i> Tips Keamanan Administrator</h3>
                        <div class="tips-list">
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Ganti password default sesegera mungkin setelah instalasi</span>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Gunakan kombinasi huruf, angka, dan simbol untuk password</span>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Jangan gunakan password yang sama dengan akun lain</span>
                            </div>
                            <div class="tip-item">
                                <i class="fas fa-check-circle"></i>
                                <span>Ganti password secara berkala (setiap 3-6 bulan)</span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="assets/js/script.js"></script>
</body>
</html>