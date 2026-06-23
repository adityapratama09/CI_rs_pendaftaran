<?php $this->load->view('templates/header_admin', array('title' => 'Dashboard')); ?>

<style>

.hero-dashboard{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
    border-radius:30px;
    padding:40px;
    color:white;
    position:relative;
    overflow:hidden;
    margin-bottom:30px;
}

.hero-dashboard::before{
    content:'';
    position:absolute;
    width:350px;
    height:350px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    top:-150px;
    right:-100px;
}

.hero-dashboard h2{
    font-size:38px;
    font-weight:800;
    margin-bottom:10px;
}

.hero-dashboard p{
    opacity:.9;
    margin:0;
}

.stat-card{
    border:none;
    border-radius:24px;
    overflow:hidden;
    transition:.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-icon{
    width:60px;
    height:60px;
    border-radius:18px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:26px;
    color:white;
}

.bg-blue{
    background:linear-gradient(135deg,#0ea5e9,#2563eb);
}

.bg-green{
    background:linear-gradient(135deg,#10b981,#059669);
}

.bg-orange{
    background:linear-gradient(135deg,#f59e0b,#ea580c);
}

.bg-red{
    background:linear-gradient(135deg,#ef4444,#dc2626);
}

.quick-menu a{
    text-decoration:none;
}

.quick-card{
    border:none;
    border-radius:24px;
    text-align:center;
    padding:30px 20px;
    transition:.3s;
}

.quick-card:hover{
    transform:translateY(-5px);
}

.quick-card i{
    font-size:40px;
    color:#2563eb;
}

.quick-card h6{
    margin-top:15px;
    font-weight:700;
}

.info-card{
    border:none;
    border-radius:24px;
}

</style>

<div class="container-fluid">

    <div class="hero-dashboard">

        <h2>
            Selamat Datang, <?= html_escape($this->session->userdata('nama_lengkap')); ?>
        </h2>

        <p>
            Kelola sistem pendaftaran pasien rumah sakit dengan cepat, aman, dan efisien.
        </p>

    </div>

    <div class="row mb-4">

        <div class="col-md-3 mb-3">

            <div class="card stat-card shadow-sm">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Total Pendaftaran</small>
                        <h2 class="fw-bold mb-0">
                            <?= $total_pendaftaran ?? 0; ?>
                        </h2>
                    </div>

                    <div class="stat-icon bg-blue">
                        <i class="bi bi-clipboard2-pulse-fill"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card stat-card shadow-sm">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Dalam Proses</small>
                        <h2 class="fw-bold mb-0">
                            <?= $total_proses ?? 0; ?>
                        </h2>
                    </div>

                    <div class="stat-icon bg-orange">
                        <i class="bi bi-hourglass-split"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card stat-card shadow-sm">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Disetujui</small>
                        <h2 class="fw-bold mb-0">
                            <?= $total_disetujui ?? 0; ?>
                        </h2>
                    </div>

                    <div class="stat-icon bg-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card stat-card shadow-sm">

                <div class="card-body d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-muted">Ditolak</small>
                        <h2 class="fw-bold mb-0">
                            <?= $total_ditolak ?? 0; ?>
                        </h2>
                    </div>

                    <div class="stat-icon bg-red">
                        <i class="bi bi-x-circle-fill"></i>
                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="row mb-4 quick-menu">

        <div class="col-md-4 mb-3">
            <a href="<?= base_url('admin/pendaftaran'); ?>">
                <div class="card quick-card shadow-sm">
                    <i class="bi bi-clipboard2-pulse-fill"></i>
                    <h6>Kelola Pendaftaran</h6>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?= base_url('admin/jadwal'); ?>">
                <div class="card quick-card shadow-sm">
                    <i class="bi bi-calendar2-week-fill"></i>
                    <h6>Jadwal Pasien</h6>
                </div>
            </a>
        </div>

        <div class="col-md-4 mb-3">
            <a href="<?= base_url('admin/laporan'); ?>">
                <div class="card quick-card shadow-sm">
                    <i class="bi bi-bar-chart-fill"></i>
                    <h6>Laporan Statistik</h6>
                </div>
            </a>
        </div>

    </div>

    <div class="row">

        <div class="col-md-8 mb-3">

            <div class="card info-card shadow-sm">

                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        Informasi Sistem
                    </h5>

                    <p class="text-muted mb-0">
                        Sistem Informasi Pendaftaran Rumah Sakit digunakan untuk mengelola data pasien, pendaftaran, jadwal kunjungan, dan laporan secara terintegrasi.
                    </p>

                </div>

            </div>

        </div>

        <div class="col-md-4 mb-3">

            <div class="card info-card shadow-sm">

                <div class="card-body">

                    <h5 class="fw-bold mb-3">
                        Status Sistem
                    </h5>

                    <span class="badge bg-success fs-6">
                        Online
                    </span>

                </div>

            </div>

        </div>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>