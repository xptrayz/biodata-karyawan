


function showAlert(message, type) {

    let alert = document.getElementById('alert-message');
    if (!alert) {
        alert = document.createElement('div');
        alert.id = 'alert-message';
        alert.className = 'alert';
        document.querySelector('.card-body').prepend(alert);
    }
    
    alert.textContent = message;
    alert.className = `alert alert-${type}`;
    alert.style.display = 'block';
    
    setTimeout(() => {
        alert.style.display = 'none';
    }, 5000);
}

function showTab(tabName) {

    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    

    const tabElement = document.querySelector(`[data-tab="${tabName}"]`);
    const contentElement = document.getElementById(`${tabName}-content`);
    
    if (tabElement) tabElement.classList.add('active');
    if (contentElement) contentElement.classList.add('active');
}


function initPhotoPreview() {
    const photoInputs = document.querySelectorAll('input[type="file"][accept^="image/"]');
    
    photoInputs.forEach(input => {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                const previewId = this.getAttribute('data-preview');
                const preview = document.getElementById(previewId);
                const fileInfo = this.parentElement.querySelector('.file-info');
                
                reader.onload = function(e) {
                    if (preview) {

                        if (preview.tagName === 'IMG') {
                            preview.src = e.target.result;
                        } 

                        else if (preview.classList.contains('default-avatar')) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = 'Preview Foto';
                            preview.parentElement.innerHTML = '';
                            preview.parentElement.appendChild(img);
                        }

                        else if (preview.classList.contains('employee-avatar')) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.alt = 'Preview Foto';
                            img.style.width = '100%';
                            img.style.height = '100%';
                            img.style.objectFit = 'cover';
                            preview.innerHTML = '';
                            preview.appendChild(img);
                        }
                    }
                    
                    if (fileInfo) {
                        fileInfo.textContent = `File: ${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
                    }
                }
                
                reader.readAsDataURL(file);
            }
        });
    });
}


function initDateInputs() {
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {

        const today = new Date().toISOString().split('T')[0];
        input.setAttribute('max', today);
    });
}


function initAdminSettings() {
    const adminSettingCards = document.querySelectorAll('.stat-card[onclick*="admin-settings"]');
    
    adminSettingCards.forEach(card => {
        card.addEventListener('click', function() {
            const onclickAttr = this.getAttribute('onclick');
            const tabName = onclickAttr.match(/showTab\('([^']+)'\)/)[1];
            if(tabName) {
                showTab(tabName);
            }
        });
    });
}


function initFormValidation() {

    const registerForm = document.getElementById('register-form');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            const password = document.getElementById('register-password').value;
            const confirmPassword = document.getElementById('register-confirm-password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                showAlert('Password dan konfirmasi password tidak cocok!', 'danger');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                showAlert('Password harus minimal 6 karakter!', 'danger');
                return false;
            }
        });
    }
    

    const quickEmailForm = document.querySelector('form[action="proses_admin_settings.php"] input[value="change_email"]');
    if(quickEmailForm) {
        quickEmailForm.closest('form').addEventListener('submit', function(e) {
            const newEmail = this.querySelector('input[name="new_email"]').value;
            const confirmEmail = this.querySelector('input[name="confirm_email"]').value;
            
            if(newEmail !== confirmEmail) {
                e.preventDefault();
                showAlert('Email baru dan konfirmasi email tidak cocok!', 'danger');
                return false;
            }
        });
    }
    

    const quickPasswordForm = document.querySelector('form[action="proses_admin_settings.php"] input[value="change_password"]');
    if(quickPasswordForm) {
        quickPasswordForm.closest('form').addEventListener('submit', function(e) {
            const newPassword = this.querySelector('input[name="new_password"]').value;
            const confirmPassword = this.querySelector('input[name="confirm_password"]').value;
            
            if(newPassword !== confirmPassword) {
                e.preventDefault();
                showAlert('Password baru dan konfirmasi password tidak cocok!', 'danger');
                return false;
            }
            
            if(newPassword.length < 6) {
                e.preventDefault();
                showAlert('Password baru harus minimal 6 karakter!', 'danger');
                return false;
            }
        });
    }
}


document.addEventListener('DOMContentLoaded', function() {

    initPhotoPreview();
    initDateInputs();
    initAdminSettings();
    initFormValidation();
    

    document.querySelectorAll('.tab').forEach(tab => {
        tab.addEventListener('click', () => {
            const tabName = tab.dataset.tab;
            showTab(tabName);
        });
    });
    

    const alert = document.getElementById('alert-message');
    if (alert && alert.textContent.trim() !== '') {
        alert.style.display = 'block';
        if (alert.textContent.includes('berhasil') || alert.textContent.includes('success')) {
            alert.className = 'alert alert-success';
        } else {
            alert.className = 'alert alert-danger';
        }
    }
    

    setTimeout(() => {
        const autoAlerts = document.querySelectorAll('.alert');
        autoAlerts.forEach(alert => {
            alert.style.display = 'none';
        });
    }, 5000);
});