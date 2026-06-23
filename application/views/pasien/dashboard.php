<?php $this->load->view('templates/header_pasien', array('title' => 'Dashboard Pasien')); ?>

<?php if($this->session->flashdata('login_success')): ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
    Swal.fire({
        icon: 'success',
        title: 'Login Berhasil',
        text: '<?= $this->session->flashdata('login_success'); ?>',
        confirmButtonColor: '#0ea5e9',
        timer: 2500,
        showConfirmButton: false
    });
});
</script>
<?php endif; ?>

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
    --border-color: rgba(255,255,255,0.06);
    --shadow: 0 20px 60px rgba(0,0,0,0.4);
    --radius: 20px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

body {
    background: var(--bg-dark) !important;
    color: var(--text-primary) !important;
}

/* ===== HERO SECTION ===== */
.hero-dashboard {
    background: linear-gradient(135deg, #4F46E5 0%, #7C3AED 50%, #0EA5E9 100%);
    border-radius: var(--radius);
    padding: 40px 45px;
    color: white;
    position: relative;
    overflow: hidden;
    margin-bottom: 30px;
    box-shadow: var(--shadow);
}

.hero-dashboard::before {
    content: '';
    position: absolute;
    right: -100px;
    top: -100px;
    width: 300px;
    height: 300px;
    background: rgba(255,255,255,0.08);
    border-radius: 50%;
}

.hero-dashboard::after {
    content: '';
    position: absolute;
    left: -50px;
    bottom: -50px;
    width: 200px;
    height: 200px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.hero-dashboard .hero-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(10px);
    padding: 6px 18px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 15px;
    border: 1px solid rgba(255,255,255,0.1);
}

.hero-dashboard h2 {
    font-size: 32px;
    font-weight: 800;
    margin-bottom: 10px;
    letter-spacing: -0.5px;
}

.hero-dashboard h2 span {
    background: rgba(255,255,255,0.2);
    padding: 2px 12px;
    border-radius: 8px;
}

.hero-dashboard p {
    font-size: 16px;
    opacity: 0.9;
    max-width: 600px;
    margin-bottom: 0;
}

.hero-dashboard .hero-icon {
    position: absolute;
    right: 40px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 80px;
    opacity: 0.15;
}

/* ===== STAT CARDS ===== */
.stat-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    padding: 24px 28px;
    transition: var(--transition);
    cursor: default;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    border-radius: var(--radius) var(--radius) 0 0;
}

.stat-card:hover {
    transform: translateY(-4px);
    border-color: rgba(79, 70, 229, 0.3);
    box-shadow: 0 12px 40px rgba(0,0,0,0.3);
}

.stat-card .stat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}

.stat-card .stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
}

.stat-card .stat-number {
    font-size: 32px;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: var(--text-primary);
}

.stat-card .stat-label {
    color: var(--text-secondary);
    font-size: 14px;
    font-weight: 500;
    margin-top: 2px;
}

.stat-card .stat-trend {
    font-size: 12px;
    font-weight: 600;
    padding: 4px 10px;
    border-radius: 50px;
}

/* Stat Card Variants */
.stat-card.total::before { background: linear-gradient(90deg, #4F46E5, #818CF8); }
.stat-card.total .stat-icon {
    background: rgba(79, 70, 229, 0.15);
    color: #818CF8;
}

.stat-card.approved::before { background: linear-gradient(90deg, #22C55E, #4ADE80); }
.stat-card.approved .stat-icon {
    background: rgba(34, 197, 94, 0.15);
    color: #4ADE80;
}

.stat-card.pending::before { background: linear-gradient(90deg, #F59E0B, #FBBF24); }
.stat-card.pending .stat-icon {
    background: rgba(245, 158, 11, 0.15);
    color: #FBBF24;
}

/* ===== TABLE CARD ===== */
.table-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    padding: 28px 30px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.table-card:hover {
    border-color: rgba(79, 70, 229, 0.2);
}

.table-card .table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 24px;
}

.table-card .table-header h5 {
    font-size: 20px;
    font-weight: 700;
    color: var(--text-primary);
    margin-bottom: 2px;
}

.table-card .table-header small {
    color: var(--text-secondary);
    font-size: 14px;
}

.btn-primary-modern {
    background: linear-gradient(135deg, #4F46E5, #7C3AED);
    border: none;
    padding: 10px 24px;
    border-radius: 50px;
    color: white;
    font-weight: 600;
    font-size: 14px;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
}

.btn-primary-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
    color: white;
}

/* ===== TABLE STYLING ===== */
.table {
    margin-bottom: 0;
}

.table-modern {
    color: var(--text-primary) !important;
}

.table-modern thead th {
    background: rgba(15, 23, 42, 0.6) !important;
    color: var(--text-secondary) !important;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 14px 16px;
    border: none !important;
    border-bottom: 2px solid var(--border-color) !important;
}

.table-modern tbody td {
    padding: 16px 16px;
    border-bottom: 1px solid var(--border-color) !important;
    color: var(--text-primary) !important;
    vertical-align: middle;
    background: transparent !important;
}

.table-modern tbody tr {
    transition: var(--transition);
    background: transparent !important;
}

.table-modern tbody tr:hover {
    background: rgba(79, 70, 229, 0.05) !important;
}

.table-modern tbody tr:last-child td {
    border-bottom: none !important;
}

.table-modern .doctor-name {
    font-weight: 600;
    color: var(--text-primary);
}

.table-modern .specialist-badge {
    display: inline-block;
    background: rgba(79, 70, 229, 0.12);
    color: #818CF8;
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 500;
}

/* ===== STATUS BADGES ===== */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;
}

.status-badge .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.status-badge.approved {
    background: rgba(34, 197, 94, 0.15);
    color: #4ADE80;
}
.status-badge.approved .dot { background: #4ADE80; }

.status-badge.pending {
    background: rgba(245, 158, 11, 0.15);
    color: #FBBF24;
}
.status-badge.pending .dot { background: #FBBF24; }

.status-badge.rejected {
    background: rgba(239, 68, 68, 0.15);
    color: #F87171;
}
.status-badge.rejected .dot { background: #F87171; }

/* ===== EMPTY STATE ===== */
.empty-state {
    padding: 60px 20px;
    text-align: center;
}

.empty-state i {
    font-size: 56px;
    color: var(--text-secondary);
    opacity: 0.3;
    margin-bottom: 16px;
}

.empty-state h6 {
    color: var(--text-primary);
    font-weight: 600;
}

.empty-state p {
    color: var(--text-secondary);
    font-size: 14px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
    .hero-dashboard {
        padding: 28px 24px;
    }
    .hero-dashboard h2 {
        font-size: 24px;
    }
    .hero-dashboard .hero-icon {
        display: none;
    }
    
    .stat-grid {
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .stat-card {
        padding: 18px 20px;
    }
    .stat-card .stat-number {
        font-size: 24px;
    }
    
    .table-card {
        padding: 18px 16px;
    }
    .table-card .table-header {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }
    .btn-primary-modern {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .stat-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php
$total = count($pendaftaran);
$disetujui = 0;
$proses = 0;

foreach($pendaftaran as $p){
    if($p->status == 'disetujui') $disetujui++;
    if($p->status == 'proses') $proses++;
}
?>

<!-- ===== HERO ===== -->
<div class="hero-dashboard">
    <span class="hero-badge">
        <i class="bi bi-hospital me-1"></i> Portal Pasien RS Online
    </span>
    
    <h2>
        Selamat Datang, <span><?= html_escape($this->session->userdata('nama_lengkap')); ?></span>
    </h2>
    
    <p>
        Kelola pendaftaran berobat Anda dengan mudah, cepat dan aman melalui sistem RS Online.
    </p>
    
    <div class="hero-icon">
        <i class="bi bi-heart-pulse"></i>
    </div>
</div>

<!-- ===== STATISTICS ===== -->
<div class="stat-grid">
    <div class="stat-card total">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="bi bi-file-medical"></i>
            </div>
            <span class="stat-trend" style="background: rgba(79,70,229,0.12); color: #818CF8;">
                <i class="bi bi-arrow-up"></i> Total
            </span>
        </div>
        <div class="stat-number"><?= $total ?></div>
        <div class="stat-label">Total Pendaftaran</div>
    </div>
    
    <div class="stat-card approved">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <span class="stat-trend" style="background: rgba(34,197,94,0.12); color: #4ADE80;">
                <i class="bi bi-check"></i> Diterima
            </span>
        </div>
        <div class="stat-number"><?= $disetujui ?></div>
        <div class="stat-label">Pendaftaran Disetujui</div>
    </div>
    
    <div class="stat-card pending">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="bi bi-clock-history"></i>
            </div>
            <span class="stat-trend" style="background: rgba(245,158,11,0.12); color: #FBBF24;">
                <i class="bi bi-hourglass-split"></i> Proses
            </span>
        </div>
        <div class="stat-number"><?= $proses ?></div>
        <div class="stat-label">Menunggu Proses</div>
    </div>
</div>

<!-- ===== TABLE ===== -->
<div class="table-card">
    <div class="table-header">
        <div>
            <h5>
                <i class="bi bi-list-ul me-2" style="color: #818CF8;"></i>
                Riwayat Pendaftaran
            </h5>
            <small>Daftar seluruh pendaftaran berobat Anda</small>
        </div>
        
        <a href="<?= base_url('pasien/daftar'); ?>" class="btn-primary-modern">
            <i class="bi bi-plus-circle"></i> Daftar Berobat
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-modern">
            <thead>
                <tr>
                    <th style="width: 60px;">No</th>
                    <th>Dokter</th>
                    <th>Spesialis</th>
                    <th>Keluhan</th>
                    <th>Jadwal</th>
                    <th style="text-align: center;">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($pendaftaran)): ?>
                    <?php $no=1; foreach($pendaftaran as $row): ?>
                    <tr>
                        <td>
                            <span style="display: inline-block; width: 32px; height: 32px; background: rgba(79,70,229,0.1); border-radius: 50%; text-align: center; line-height: 32px; font-weight: 600; font-size: 13px; color: #818CF8;">
                                <?= $no++ ?>
                            </span>
                        </td>
                        <td>
                            <div class="doctor-name"><?= html_escape($row->nama_dokter); ?></div>
                        </td>
                        <td>
                            <span class="specialist-badge">
                                <i class="bi bi-stethoscope me-1"></i>
                                <?= html_escape($row->spesialis); ?>
                            </span>
                        </td>
                        <td><?= html_escape($row->keluhan); ?></td>
                        <td>
                            <i class="bi bi-calendar3 me-1" style="color: var(--text-secondary);"></i>
                            <?= date('d M Y', strtotime($row->tgl_kunjungan)); ?>
                            <br>
                            <small style="color: var(--text-secondary); font-size: 11px;">
                                <i class="bi bi-clock me-1"></i>
                                <?= date('H:i', strtotime($row->tgl_kunjungan)); ?>
                            </small>
                        </td>
                        <td style="text-align: center;">
                            <?php if($row->status == 'disetujui'): ?>
                                <span class="status-badge approved">
                                    <span class="dot"></span> Disetujui
                                </span>
                            <?php elseif($row->status == 'proses'): ?>
                                <span class="status-badge pending">
                                    <span class="dot"></span> Diproses
                                </span>
                            <?php else: ?>
                                <span class="status-badge rejected">
                                    <span class="dot"></span> Ditolak
                                </span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="bi bi-inbox"></i>
                                <h6>Belum Ada Pendaftaran</h6>
                                <p>Silakan daftar berobat sekarang melalui tombol di atas.</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>