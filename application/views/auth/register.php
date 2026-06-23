<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Pasien - RS Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #0b1220;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at 30% 50%, rgba(79,70,229,0.08) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 50%, rgba(14,165,233,0.06) 0%, transparent 60%);
            z-index: 0;
        }
        
        .register-wrapper {
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
        }
        
        .register-card {
            background: #1e293b;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 28px;
            padding: 40px 35px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
        }
        
        .register-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
        }
        
        .register-logo .logo-icon {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            box-shadow: 0 10px 25px rgba(79,70,229,0.35);
        }
        
        .register-logo .logo-text {
            color: white;
            font-weight: 800;
            font-size: 22px;
            letter-spacing: -0.5px;
        }
        
        .register-logo .logo-text span {
            color: #818CF8;
        }
        
        .register-title {
            text-align: center;
            margin-bottom: 8px;
        }
        
        .register-title h4 {
            color: #F1F5F9;
            font-weight: 700;
            font-size: 24px;
            margin-bottom: 4px;
        }
        
        .register-title p {
            color: #94A3B8;
            font-size: 14px;
            margin-bottom: 0;
        }
        
        .form-label {
            color: #E2E8F0;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 6px;
        }
        
        .form-label i {
            color: #818CF8;
            margin-right: 6px;
        }
        
        .form-control {
            height: 50px;
            border-radius: 14px;
            border: 1px solid rgba(255,255,255,0.06);
            background: rgba(15, 23, 42, 0.6);
            color: #F1F5F9;
            font-size: 15px;
            padding: 0 18px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #4F46E5;
            background: rgba(15, 23, 42, 0.8);
            box-shadow: 0 0 0 4px rgba(79,70,229,0.1);
            color: #F1F5F9;
        }
        
        .form-control::placeholder {
            color: #64748B;
            font-size: 14px;
        }
        
        .btn-register {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #4F46E5, #7C3AED);
            color: white;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(79,70,229,0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
            cursor: pointer;
        }
        
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79,70,229,0.45);
            color: white;
        }
        
        .btn-register:active {
            transform: translateY(0);
        }
        
        .btn-register:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none !important;
        }
        
        .alert-custom {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.15);
            border-radius: 14px;
            padding: 14px 18px;
            color: #F87171;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 14px;
        }
        
        .alert-custom i {
            font-size: 18px;
            margin-top: 2px;
            flex-shrink: 0;
        }
        
        .alert-custom ul {
            margin: 0;
            padding-left: 20px;
        }
        
        .alert-custom ul li {
            margin-bottom: 2px;
        }
        
        .register-footer {
            text-align: center;
            margin-top: 22px;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        
        .register-footer p {
            color: #94A3B8;
            font-size: 14px;
            margin-bottom: 0;
        }
        
        .register-footer a {
            color: #818CF8;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .register-footer a:hover {
            color: #A78BFA;
            text-decoration: underline;
        }
        
        @media (max-width: 576px) {
            .register-card {
                padding: 28px 20px;
                border-radius: 20px;
            }
            
            .register-logo .logo-text {
                font-size: 18px;
            }
            
            .register-title h4 {
                font-size: 20px;
            }
            
            .form-control {
                height: 44px;
                font-size: 14px;
            }
            
            .btn-register {
                padding: 12px;
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<!-- ===== NOTIFIKASI REGISTRASI SUKSES ===== -->
<?php if($this->session->flashdata('register_success')): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'success',
        title: '🎉 Registrasi Berhasil!',
        text: '<?= $this->session->flashdata('register_success'); ?>',
        confirmButtonColor: '#4F46E5',
        confirmButtonText: 'Login Sekarang',
        showCancelButton: true,
        cancelButtonColor: '#64748B',
        cancelButtonText: 'Tutup',
        timer: 5000,
        timerProgressBar: true,
        backdrop: 'rgba(15, 23, 42, 0.8)',
        showClass: {
            popup: 'animate__animated animate__fadeInDown'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
        },
        customClass: {
            popup: 'swal-dark',
            title: 'swal-title',
            confirmButton: 'swal-confirm-btn',
            cancelButton: 'swal-cancel-btn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '<?= base_url('login'); ?>';
        }
    });
});
</script>
<?php endif; ?>

<!-- ===== NOTIFIKASI REGISTRASI ERROR ===== -->
<?php if($this->session->flashdata('register_error')): ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Swal.fire({
        icon: 'error',
        title: '❌ Registrasi Gagal!',
        text: '<?= $this->session->flashdata('register_error'); ?>',
        confirmButtonColor: '#EF4444',
        confirmButtonText: 'Coba Lagi',
        backdrop: 'rgba(15, 23, 42, 0.8)',
        customClass: {
            popup: 'swal-dark',
            confirmButton: 'swal-error-btn'
        }
    });
});
</script>
<?php endif; ?>

<div class="register-wrapper">

    <div class="register-card">

        <!-- ===== LOGO ===== -->
        <div class="register-logo">
            <div class="logo-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div class="logo-text">
                RS <span>Sehat</span>
            </div>
        </div>

        <!-- ===== TITLE ===== -->
        <div class="register-title">
            <h4>Buat Akun Baru</h4>
            <p>Daftar untuk mulai berobat online</p>
        </div>

        <!-- ===== ALERT ERROR VALIDASI ===== -->
        <?php if (validation_errors()): ?>
            <div class="alert-custom">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Perhatikan!</strong>
                    <?= validation_errors(); ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- ===== FORM ===== -->
        <form method="post" action="<?= base_url('auth/proses_register'); ?>" id="formRegister">

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person"></i> Nama Lengkap
                </label>
                <input type="text" 
                       name="nama_lengkap" 
                       class="form-control" 
                       placeholder="Masukkan nama lengkap"
                       value="<?= set_value('nama_lengkap'); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person-badge"></i> Username
                </label>
                <input type="text" 
                       name="username" 
                       class="form-control" 
                       placeholder="Masukkan username"
                       value="<?= set_value('username'); ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-lock"></i> Password
                </label>
                <input type="password" 
                       name="password" 
                       class="form-control" 
                       placeholder="Minimal 5 karakter"
                       required>
            </div>

            <button type="submit" class="btn-register" id="btnRegister">
                <i class="bi bi-person-plus"></i>
                <span class="btn-text">Daftar Sekarang</span>
                <span class="btn-spinner" style="display:none;">
                    <span class="spinner-border spinner-border-sm" role="status"></span>
                </span>
            </button>

        </form>

        <!-- ===== FOOTER ===== -->
        <div class="register-footer">
            <p>Sudah punya akun? <a href="<?= base_url('login'); ?>">Login di sini</a></p>
        </div>

    </div>

</div>

<!-- ===== SCRIPT ===== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formRegister');
    const btn = document.getElementById('btnRegister');
    const btnText = btn.querySelector('.btn-text');
    const btnSpinner = btn.querySelector('.btn-spinner');

    // ===== SWEETALERT DARK THEME =====
    const style = document.createElement('style');
    style.textContent = `
        .swal-dark {
            background: #1E293B !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            border-radius: 20px !important;
            box-shadow: 0 20px 60px rgba(0,0,0,0.6) !important;
        }
        .swal-dark .swal2-title {
            color: #F1F5F9 !important;
        }
        .swal-dark .swal2-html-container {
            color: #94A3B8 !important;
        }
        .swal-dark .swal2-timer-progress-bar {
            background: linear-gradient(90deg, #4F46E5, #818CF8) !important;
        }
        .swal-confirm-btn {
            background: linear-gradient(135deg, #4F46E5, #7C3AED) !important;
            border: none !important;
            padding: 10px 28px !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 15px rgba(79,70,229,0.3) !important;
            transition: all 0.3s ease !important;
        }
        .swal-confirm-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(79,70,229,0.4) !important;
        }
        .swal-cancel-btn {
            background: rgba(255,255,255,0.05) !important;
            border: 1px solid rgba(255,255,255,0.08) !important;
            color: #94A3B8 !important;
            padding: 10px 28px !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }
        .swal-cancel-btn:hover {
            background: rgba(255,255,255,0.1) !important;
            color: #F1F5F9 !important;
        }
        .swal-error-btn {
            background: linear-gradient(135deg, #EF4444, #DC2626) !important;
            border: none !important;
            padding: 10px 28px !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            box-shadow: 0 4px 15px rgba(239,68,68,0.3) !important;
            transition: all 0.3s ease !important;
        }
        .swal-error-btn:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 8px 25px rgba(239,68,68,0.4) !important;
        }
        .swal2-icon.swal2-success {
            border-color: #4ADE80 !important;
        }
        .swal2-icon.swal2-success .swal2-success-ring {
            border-color: rgba(74,222,128,0.2) !important;
        }
        .swal2-icon.swal2-success .swal2-success-line-tip,
        .swal2-icon.swal2-success .swal2-success-line-long {
            background: #4ADE80 !important;
        }
        .swal2-icon.swal2-error {
            border-color: #F87171 !important;
        }
        .swal2-icon.swal2-error .swal2-x-mark-line-left,
        .swal2-icon.swal2-error .swal2-x-mark-line-right {
            background: #F87171 !important;
        }
    `;
    document.head.appendChild(style);

    // ===== VALIDASI FORM =====
    form.addEventListener('submit', function(e) {
        const nama = document.querySelector('input[name="nama_lengkap"]').value.trim();
        const username = document.querySelector('input[name="username"]').value.trim();
        const password = document.querySelector('input[name="password"]').value.trim();

        if (!nama || !username || !password) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap!',
                text: 'Mohon isi semua field yang tersedia.',
                confirmButtonColor: '#F59E0B',
                confirmButtonText: 'OK',
                backdrop: 'rgba(15, 23, 42, 0.8)',
                customClass: {
                    popup: 'swal-dark'
                }
            });
            return false;
        }

        if (password.length < 5) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Password Terlalu Pendek!',
                text: 'Password minimal 5 karakter.',
                confirmButtonColor: '#EF4444',
                confirmButtonText: 'OK',
                backdrop: 'rgba(15, 23, 42, 0.8)',
                customClass: {
                    popup: 'swal-dark'
                }
            });
            return false;
        }

        // Tampilkan loading
        btnText.style.display = 'none';
        btnSpinner.style.display = 'inline-block';
        btn.disabled = true;
    });
});
</script>

</body>
</html>