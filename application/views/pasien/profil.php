<?php $this->load->view('templates/header_pasien', array('title' => 'Profil Saya')); ?>

<style>
/* ===== VARIABLES ===== */
:root {
    --primary: #4F46E5;
    --primary-light: #818CF8;
    --bg-dark: #0F172A;
    --bg-card: #1E293B;
    --text-primary: #F1F5F9;
    --text-secondary: #94A3B8;
    --border-color: rgba(255,255,255,0.08);
    --shadow: 0 20px 60px rgba(0,0,0,0.4);
    --radius: 20px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background: var(--bg-dark) !important;
    color: var(--text-primary) !important;
}

/* ===== PAGE HEADER ===== */
.page-header-custom {
    margin-bottom: 30px;
}

.page-header-custom .breadcrumb-custom {
    display: flex;
    align-items: center;
    gap: 10px;
    color: var(--text-secondary);
    font-size: 14px;
    margin-bottom: 8px;
}

.page-header-custom .breadcrumb-custom a {
    color: var(--text-secondary);
    text-decoration: none;
    transition: var(--transition);
}

.page-header-custom .breadcrumb-custom a:hover {
    color: var(--primary-light);
}

.page-header-custom h3 {
    font-weight: 800;
    font-size: 28px;
    color: var(--text-primary);
    letter-spacing: -0.5px;
}

.page-header-custom h3 i {
    color: var(--primary-light);
    margin-right: 12px;
}

/* ===== PROFILE CARD ===== */
.profile-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    padding: 35px 40px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.profile-card:hover {
    border-color: rgba(79, 70, 229, 0.2);
}

/* ===== PROFILE HEADER ===== */
.profile-header {
    display: flex;
    align-items: center;
    gap: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid var(--border-color);
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.profile-avatar-large {
    width: 120px;
    height: 120px;
    border-radius: 30px;
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 800;
    font-size: 48px;
    box-shadow: 0 12px 30px rgba(79, 70, 229, 0.35);
    flex-shrink: 0;
}

.profile-header-info h4 {
    font-size: 24px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 4px;
}

.profile-header-info .role-badge {
    display: inline-block;
    background: rgba(79, 70, 229, 0.12);
    color: var(--primary-light);
    padding: 4px 16px;
    border-radius: 50px;
    font-size: 13px;
    font-weight: 600;
}

/* ===== PROFILE FORM ===== */
.form-label {
    font-weight: 600;
    font-size: 14px;
    color: var(--text-primary);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-control {
    height: 52px;
    border-radius: 14px;
    border: 1px solid var(--border-color);
    background: rgba(15, 23, 42, 0.6);
    color: var(--text-primary);
    font-size: 15px;
    padding: 0 18px;
    transition: var(--transition);
}

.form-control:focus {
    border-color: var(--primary);
    background: rgba(15, 23, 42, 0.8);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    color: var(--text-primary);
}

.form-control:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.form-control::placeholder {
    color: var(--text-secondary);
    opacity: 0.6;
}

textarea.form-control {
    min-height: 100px;
    padding: 14px 18px;
    resize: vertical;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 25px;
}

.form-group {
    margin-bottom: 8px;
}

.form-group-full {
    grid-column: 1 / -1;
}

/* ===== INFO CARD ===== */
.info-card-profile {
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(14, 165, 233, 0.08));
    border: 1px solid rgba(79, 70, 229, 0.1);
    border-radius: 16px;
    padding: 20px 24px;
    margin-top: 20px;
    display: flex;
    align-items: center;
    gap: 14px;
}

.info-card-profile i {
    font-size: 24px;
    color: var(--primary-light);
}

.info-card-profile .info-text {
    color: var(--text-secondary);
    font-size: 14px;
    margin: 0;
}

.info-card-profile .info-text strong {
    color: var(--text-primary);
}

/* ===== BUTTONS ===== */
.btn-primary-modern {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    border: none;
    padding: 12px 32px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 15px;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 4px 20px rgba(79, 70, 229, 0.35);
    cursor: pointer;
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(79, 70, 229, 0.45);
    color: white;
}

.btn-outline-modern {
    background: transparent;
    border: 1px solid var(--border-color);
    padding: 12px 32px;
    border-radius: 50px;
    color: var(--text-secondary);
    font-weight: 600;
    font-size: 15px;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-outline-modern:hover {
    background: rgba(255,255,255,0.05);
    border-color: rgba(255,255,255,0.2);
    color: var(--text-primary);
}

.btn-group-custom {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 8px;
}

/* ===== DIVIDER ===== */
.divider-custom {
    border: none;
    border-top: 1px solid var(--border-color);
    margin: 30px 0;
}

/* ===== SECTION PASSWORD ===== */
.section-password h5 {
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 20px;
}

.section-password h5 i {
    color: var(--primary-light);
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .profile-card {
        padding: 24px 20px;
    }
    
    .profile-header {
        flex-direction: column;
        text-align: center;
        gap: 16px;
    }
    
    .profile-header-info {
        text-align: center;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .page-header-custom h3 {
        font-size: 22px;
    }
    
    .profile-avatar-large {
        width: 90px;
        height: 90px;
        font-size: 36px;
        border-radius: 24px;
    }
    
    .btn-primary-modern,
    .btn-outline-modern {
        width: 100%;
        justify-content: center;
    }
    
    .btn-group-custom {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .profile-card {
        padding: 18px 14px;
    }
    
    .form-control {
        height: 46px;
        font-size: 14px;
    }
    
    .profile-avatar-large {
        width: 75px;
        height: 75px;
        font-size: 30px;
        border-radius: 20px;
    }
}

/* ===== ALERT ===== */
.alert-custom {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 14px;
    padding: 16px 20px;
    color: #F87171;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.alert-custom i {
    font-size: 20px;
    margin-top: 2px;
}

.alert-custom ul {
    margin: 0;
    padding-left: 20px;
}

.alert-custom ul li {
    margin-bottom: 2px;
}

.alert-success-custom {
    background: rgba(34, 197, 94, 0.1);
    border: 1px solid rgba(34, 197, 94, 0.2);
    border-radius: 14px;
    padding: 16px 20px;
    color: #4ADE80;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.alert-success-custom i {
    font-size: 20px;
}
</style>

<!-- ===== PAGE HEADER ===== -->
<div class="page-header-custom">
    <div class="breadcrumb-custom">
        <a href="<?= base_url('pasien/dashboard'); ?>">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
        <i class="bi bi-chevron-right" style="font-size: 12px;"></i>
        <span style="color: var(--text-primary);">Profil Saya</span>
    </div>
    <h3>
        <i class="bi bi-person-circle"></i>
        Profil Saya
    </h3>
</div>

<!-- ===== NOTIFIKASI ===== -->
<?php if($this->session->flashdata('profil_success')): ?>
<div class="alert-success-custom" id="alertSuccess">
    <i class="bi bi-check-circle-fill"></i>
    <div>
        <strong>Berhasil!</strong> <?= $this->session->flashdata('profil_success'); ?>
    </div>
    <button type="button" onclick="document.getElementById('alertSuccess').style.display='none'" style="background:none;border:none;color:#4ADE80;margin-left:auto;font-size:20px;cursor:pointer;">&times;</button>
</div>
<?php endif; ?>

<?php if(validation_errors()): ?>
<div class="alert-custom" id="alertError">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div>
        <strong>Perhatikan!</strong> Ada beberapa data yang perlu diperbaiki:
        <?= validation_errors(); ?>
    </div>
    <button type="button" onclick="document.getElementById('alertError').style.display='none'" style="background:none;border:none;color:#F87171;margin-left:auto;font-size:20px;cursor:pointer;">&times;</button>
</div>
<?php endif; ?>

<?php if($this->session->flashdata('profil_error')): ?>
<div class="alert-custom" id="alertProfilError">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div>
        <strong>Gagal!</strong> <?= $this->session->flashdata('profil_error'); ?>
    </div>
    <button type="button" onclick="document.getElementById('alertProfilError').style.display='none'" style="background:none;border:none;color:#F87171;margin-left:auto;font-size:20px;cursor:pointer;">&times;</button>
</div>
<?php endif; ?>

<?php if($this->session->flashdata('password_error')): ?>
<div class="alert-custom" id="alertPassError">
    <i class="bi bi-exclamation-triangle-fill"></i>
    <div>
        <strong>Gagal!</strong> <?= $this->session->flashdata('password_error'); ?>
    </div>
    <button type="button" onclick="document.getElementById('alertPassError').style.display='none'" style="background:none;border:none;color:#F87171;margin-left:auto;font-size:20px;cursor:pointer;">&times;</button>
</div>
<?php endif; ?>

<!-- ===== PROFILE CARD ===== -->
<div class="profile-card">

    <!-- ===== PROFILE HEADER ===== -->
    <div class="profile-header">
        <div class="profile-avatar-large">
            <?php 
                $nama = isset($user->nama_lengkap) ? $user->nama_lengkap : $this->session->userdata('nama_lengkap');
                echo strtoupper(substr($nama, 0, 1)); 
            ?>
        </div>
        <div class="profile-header-info">
            <h4><?= html_escape(isset($user->nama_lengkap) ? $user->nama_lengkap : $this->session->userdata('nama_lengkap')); ?></h4>
            <span class="role-badge">
                <i class="bi bi-person-badge me-1"></i>
                <?= ucfirst(isset($user->role) ? $user->role : $this->session->userdata('role')); ?>
            </span>
        </div>
    </div>

    <!-- ===== FORM EDIT USERNAME & ALAMAT ===== -->
    <form method="post" action="<?= base_url('pasien/update_profil'); ?>" id="formProfil">

        <div class="form-row">

            <!-- Username / Nama Lengkap -->
            <div class="form-group form-group-full">
                <label class="form-label">
                    <i class="bi bi-person"></i> Username
                    <span style="color:#F87171;">*</span>
                </label>
                <input type="text"
                       name="nama_lengkap"
                       class="form-control"
                       value="<?= html_escape(isset($user->nama_lengkap) ? $user->nama_lengkap : $this->session->userdata('nama_lengkap')); ?>"
                       placeholder="Masukkan username"
                       required>
            </div>

            <!-- Alamat -->
            <div class="form-group form-group-full">
                <label class="form-label">
                    <i class="bi bi-geo-alt"></i> Alamat
                </label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3"
                          placeholder="Masukkan alamat lengkap"><?= html_escape(isset($user->alamat) ? $user->alamat : ''); ?></textarea>
            </div>

        </div>

        <div class="info-card-profile">
            <i class="bi bi-info-circle"></i>
            <p class="info-text">
                <strong>Info:</strong> Ubah username dan alamat Anda di sini.
            </p>
        </div>

        <div class="btn-group-custom" style="margin-top: 24px;">
            <button type="submit" class="btn-primary-modern" id="btnSimpanProfil">
                <i class="bi bi-save"></i>
                Simpan Perubahan
            </button>

            <a href="<?= base_url('pasien/dashboard'); ?>" class="btn-outline-modern">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

    </form>

    <!-- ===== DIVIDER ===== -->
    <hr class="divider-custom">

    <!-- ===== SECTION GANTI PASSWORD ===== -->
    <div class="section-password">
        <h5>
            <i class="bi bi-shield-lock"></i>
            Ganti Password
        </h5>

        <form method="post" action="<?= base_url('pasien/ganti_password'); ?>" id="formPassword">

            <div class="form-row">

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock"></i> Password Lama
                        <span style="color:#F87171;">*</span>
                    </label>
                    <input type="password"
                           name="password_lama"
                           class="form-control"
                           placeholder="Masukkan password lama"
                           required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <i class="bi bi-lock-fill"></i> Password Baru
                        <span style="color:#F87171;">*</span>
                    </label>
                    <input type="password"
                           name="password_baru"
                           class="form-control"
                           placeholder="Minimal 6 karakter"
                           required>
                </div>

                <div class="form-group form-group-full">
                    <label class="form-label">
                        <i class="bi bi-shield-check"></i> Konfirmasi Password Baru
                        <span style="color:#F87171;">*</span>
                    </label>
                    <input type="password"
                           name="konfirmasi_password"
                           class="form-control"
                           placeholder="Konfirmasi password baru"
                           required>
                </div>

            </div>

            <div class="btn-group-custom" style="margin-top: 16px;">
                <button type="submit" class="btn-primary-modern" style="background: linear-gradient(135deg, #EF4444, #DC2626); box-shadow: 0 4px 20px rgba(239, 68, 68, 0.35);" id="btnGantiPassword">
                    <i class="bi bi-key"></i>
                    Ganti Password
                </button>
            </div>

        </form>
    </div>

</div>

<!-- ===== JAVASCRIPT UNTUK VALIDASI ===== -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ===== VALIDASI FORM PROFIL =====
    const formProfil = document.getElementById('formProfil');
    const btnSimpanProfil = document.getElementById('btnSimpanProfil');
    
    if (formProfil) {
        formProfil.addEventListener('submit', function(e) {
            const nama = document.querySelector('input[name="nama_lengkap"]').value.trim();
            
            if (!nama) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap!',
                    text: 'Mohon isi username.',
                    confirmButtonColor: '#F59E0B',
                    confirmButtonText: 'OK',
                    backdrop: 'rgba(15, 23, 42, 0.8)',
                    customClass: {
                        popup: 'swal-dark'
                    }
                });
                return false;
            }
            
            // Tampilkan loading
            btnSimpanProfil.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
            btnSimpanProfil.disabled = true;
        });
    }
    
    // ===== VALIDASI FORM PASSWORD =====
    const formPassword = document.getElementById('formPassword');
    const btnGantiPassword = document.getElementById('btnGantiPassword');
    
    if (formPassword) {
        formPassword.addEventListener('submit', function(e) {
            const passLama = document.querySelector('input[name="password_lama"]').value.trim();
            const passBaru = document.querySelector('input[name="password_baru"]').value.trim();
            const passKonfirm = document.querySelector('input[name="konfirmasi_password"]').value.trim();
            
            if (!passLama || !passBaru || !passKonfirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Data Belum Lengkap!',
                    text: 'Mohon isi semua field password.',
                    confirmButtonColor: '#F59E0B',
                    confirmButtonText: 'OK',
                    backdrop: 'rgba(15, 23, 42, 0.8)',
                    customClass: {
                        popup: 'swal-dark'
                    }
                });
                return false;
            }
            
            if (passBaru.length < 6) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Terlalu Pendek!',
                    text: 'Password baru minimal 6 karakter.',
                    confirmButtonColor: '#EF4444',
                    confirmButtonText: 'OK',
                    backdrop: 'rgba(15, 23, 42, 0.8)',
                    customClass: {
                        popup: 'swal-dark'
                    }
                });
                return false;
            }
            
            if (passBaru !== passKonfirm) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Password Tidak Sama!',
                    text: 'Password baru dan konfirmasi harus sama.',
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
            btnGantiPassword.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
            btnGantiPassword.disabled = true;
        });
    }
    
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
    `;
    document.head.appendChild(style);
});
</script>

<?php $this->load->view('templates/footer'); ?>