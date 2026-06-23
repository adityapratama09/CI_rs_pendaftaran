<?php $this->load->view('templates/header_pasien', array('title' => 'Pendaftaran Berobat')); ?>

<style>
/* ===== RESET & VARIABLES ===== */
:root {
    --primary: #4F46E5;
    --primary-light: #818CF8;
    --primary-dark: #3730A3;
    --secondary: #0EA5E9;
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

/* ===== INFO CARD ===== */
.info-card {
    background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 50%, #0EA5E9 100%);
    border-radius: var(--radius);
    padding: 30px 35px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
    box-shadow: var(--shadow);
}

.info-card::before {
    content: '';
    position: absolute;
    right: -80px;
    top: -80px;
    width: 250px;
    height: 250px;
    background: rgba(255,255,255,0.06);
    border-radius: 50%;
}

.info-card::after {
    content: '';
    position: absolute;
    left: -40px;
    bottom: -40px;
    width: 150px;
    height: 150px;
    background: rgba(255,255,255,0.04);
    border-radius: 50%;
}

.info-card .info-icon {
    position: absolute;
    right: 35px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 64px;
    opacity: 0.12;
}

.info-card h4 {
    font-weight: 700;
    margin-bottom: 8px;
    position: relative;
    z-index: 1;
}

.info-card p {
    opacity: 0.9;
    margin-bottom: 0;
    position: relative;
    z-index: 1;
    max-width: 500px;
}

/* ===== FORM CARD ===== */
.form-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    padding: 35px 40px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.form-card:hover {
    border-color: rgba(79, 70, 229, 0.2);
}

/* ===== FORM ELEMENTS ===== */
.form-label {
    font-weight: 600;
    font-size: 14px;
    color: var(--text-primary);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.form-label .required {
    color: #F87171;
    font-weight: 700;
}

.form-control,
.form-select {
    height: 52px;
    border-radius: 14px;
    border: 1px solid var(--border-color);
    background: rgba(15, 23, 42, 0.6);
    color: var(--text-primary);
    font-size: 15px;
    padding: 0 18px;
    transition: var(--transition);
}

.form-control::placeholder {
    color: var(--text-secondary);
    opacity: 0.6;
}

.form-control:focus,
.form-select:focus {
    border-color: var(--primary);
    background: rgba(15, 23, 42, 0.8);
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    color: var(--text-primary);
}

.form-control option,
.form-select option {
    background: var(--bg-card);
    color: var(--text-primary);
}

.form-control[type="date"],
.form-control[type="datetime-local"] {
    color-scheme: dark;
}

textarea.form-control {
    min-height: 130px;
    padding: 14px 18px;
    resize: vertical;
}

/* ===== FORM ROW ===== */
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
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(79, 70, 229, 0.45);
    color: white;
}

.btn-primary-modern:active {
    transform: translateY(0);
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

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .form-card {
        padding: 24px 20px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
        gap: 12px;
    }
    
    .info-card {
        padding: 24px 20px;
    }
    .info-card .info-icon {
        display: none;
    }
    .info-card h4 {
        font-size: 20px;
    }
    
    .page-header-custom h3 {
        font-size: 22px;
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
    .form-card {
        padding: 18px 14px;
    }
    .form-control,
    .form-select {
        height: 46px;
        font-size: 14px;
    }
}
</style>

<!-- ===== PAGE HEADER ===== -->
<div class="page-header-custom">
    <div class="breadcrumb-custom">
        <a href="<?= base_url('pasien/dashboard'); ?>">
            <i class="bi bi-house-door"></i> Dashboard
        </a>
        <i class="bi bi-chevron-right" style="font-size: 12px;"></i>
        <span style="color: var(--text-primary);">Pendaftaran Berobat</span>
    </div>
    <h3>
        <i class="bi bi-plus-circle"></i>
        Pendaftaran Berobat
    </h3>
</div>

<!-- ===== INFO CARD ===== -->
<div class="info-card">
    <span style="display: inline-block; background: rgba(255,255,255,0.15); padding: 4px 14px; border-radius: 50px; font-size: 11px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase; margin-bottom: 12px; position: relative; z-index: 1;">
        <i class="bi bi-info-circle me-1"></i> Informasi
    </span>
    <h4>Form Pendaftaran Berobat</h4>
    <p>
        Lengkapi data dengan benar agar proses verifikasi pendaftaran berjalan lancar.
    </p>
    <div class="info-icon">
        <i class="bi bi-clipboard2-pulse"></i>
    </div>
</div>

<!-- ===== FORM CARD ===== -->
<div class="form-card">

    <?php if(validation_errors()): ?>
    <div class="alert-custom">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Perhatikan!</strong> Ada beberapa data yang perlu diperbaiki:
            <?= validation_errors(); ?>
        </div>
    </div>
    <?php endif; ?>

    <form method="post" action="<?= base_url('pasien/simpan_pendaftaran'); ?>">
        
        <div class="form-row">
            
            <!-- Nama Pasien -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-person"></i> Nama Pasien
                    <span class="required">*</span>
                </label>
                <input type="text"
                       name="nama_pasien"
                       class="form-control"
                       value="<?= html_escape($this->session->userdata('nama_lengkap')); ?>"
                       placeholder="Masukkan nama lengkap"
                       required>
            </div>
            
            <!-- Tanggal Lahir -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-calendar3"></i> Tanggal Lahir
                    <span class="required">*</span>
                </label>
                <input type="date"
                       name="tgl_lahir"
                       class="form-control"
                       required>
            </div>
            
            <!-- Nomor Telepon -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-telephone"></i> Nomor Telepon
                    <span class="required">*</span>
                </label>
                <input type="text"
                       name="no_telp"
                       class="form-control"
                       placeholder="08xx-xxxx-xxxx"
                       required>
            </div>
            
            <!-- Dokter Spesialis -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-stethoscope"></i> Dokter Spesialis
                    <span class="required">*</span>
                </label>
                <select name="id_dokter"
                        class="form-select"
                        required>
                    <option value="">Pilih Dokter</option>
                    <?php foreach($dokter as $row): ?>
                    <option value="<?= $row->id_dokter; ?>">
                        <?= html_escape($row->nama_dokter); ?> - <?= html_escape($row->spesialis); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Alamat -->
            <div class="form-group form-group-full">
                <label class="form-label">
                    <i class="bi bi-geo-alt"></i> Alamat
                    <span class="required">*</span>
                </label>
                <textarea name="alamat"
                          class="form-control"
                          placeholder="Masukkan alamat lengkap"
                          required></textarea>
            </div>
            
            <!-- Keluhan -->
            <div class="form-group form-group-full">
                <label class="form-label">
                    <i class="bi bi-heart-pulse"></i> Keluhan Penyakit
                    <span class="required">*</span>
                </label>
                <textarea name="keluhan"
                          class="form-control"
                          placeholder="Jelaskan keluhan yang Anda rasakan"
                          required></textarea>
            </div>
            
            <!-- Tanggal Kunjungan -->
            <div class="form-group form-group-full">
                <label class="form-label">
                    <i class="bi bi-clock"></i> Tanggal & Jam Kunjungan
                    <span class="required">*</span>
                </label>
                <input type="datetime-local"
                       name="tgl_kunjungan"
                       class="form-control"
                       required>
            </div>
            
        </div>
        
        <!-- Buttons -->
        <div class="btn-group-custom">
            <button type="submit" class="btn-primary-modern">
                <i class="bi bi-send-fill"></i>
                Kirim Pendaftaran
            </button>
            
            <a href="<?= base_url('pasien/dashboard'); ?>"
               class="btn-outline-modern">
                <i class="bi bi-x-circle"></i>
                Batal
            </a>
        </div>
        
    </form>
</div>

<?php $this->load->view('templates/footer'); ?>