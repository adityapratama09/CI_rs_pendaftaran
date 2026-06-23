<?php $this->load->view('templates/header_admin', array('title' => 'Data Pasien')); ?>

<style>

.hero-pasien{
    background:linear-gradient(135deg,#0f766e,#14b8a6);
    border-radius:28px;
    padding:35px;
    color:white;
    margin-bottom:30px;
    position:relative;
    overflow:hidden;
}

.hero-pasien::before{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-100px;
    right:-80px;
}

.hero-pasien h2{
    font-weight:800;
    margin-bottom:10px;
}

.hero-pasien p{
    margin:0;
    opacity:.9;
}

.info-card{
    border:none;
    border-radius:22px;
}

.patient-card{
    border:none;
    border-radius:25px;
    overflow:hidden;
}

.table-modern{
    margin-bottom:0;
}

.table-modern thead{
    background:#f8fafc;
}

.table-modern thead th{
    border:none;
    padding:18px;
    font-weight:700;
    color:#334155;
}

.table-modern tbody td{
    padding:18px;
    border-color:#f1f5f9;
    vertical-align:middle;
}

.table-modern tbody tr:hover{
    background:#f8fafc;
}

.patient-avatar{
    width:45px;
    height:45px;
    border-radius:50%;
    background:#dcfce7;
    color:#16a34a;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:700;
}

.role-badge{
    background:#dbeafe;
    color:#2563eb;
    padding:8px 15px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.btn-add{
    border-radius:12px;
    padding:10px 18px;
    font-weight:600;
}

.btn-edit{
    border:none;
    background:#fef3c7;
    color:#d97706;
    border-radius:10px;
    padding:8px 12px;
    font-weight:600;
}

.btn-delete{
    border:none;
    background:#fee2e2;
    color:#dc2626;
    border-radius:10px;
    padding:8px 12px;
    font-weight:600;
}

.btn-edit:hover{
    background:#fde68a;
}

.btn-delete:hover{
    background:#fecaca;
}

.empty-state{
    text-align:center;
    padding:70px 20px;
}

.empty-state i{
    font-size:70px;
    color:#cbd5e1;
}

.empty-state h4{
    margin-top:15px;
    color:#64748b;
}

.alert-modern{
    border:none;
    border-radius:16px;
}

</style>

<div class="container-fluid">

    <!-- HERO -->
    <div class="hero-pasien">

        <div class="d-flex justify-content-between align-items-center">

            <div>
                <h2>
                    <i class="bi bi-people-fill me-2"></i>
                    Data Pasien
                </h2>

                <p>
                    Kelola seluruh akun pasien yang terdaftar pada sistem rumah sakit.
                </p>
            </div>

            <a href="<?= base_url('admin/pasien/tambah'); ?>"
               class="btn btn-light btn-add">
                <i class="bi bi-plus-circle me-2"></i>
                Tambah Pasien
            </a>

        </div>

    </div>

    <!-- ALERT -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-modern shadow-sm mb-4">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?= $this->session->flashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-modern shadow-sm mb-4">
            <i class="bi bi-x-circle-fill me-2"></i>
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <!-- INFO CARD -->
    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card info-card shadow-sm">
                <div class="card-body">
                    <small class="text-muted">
                        Total Pasien
                    </small>

                    <h2 class="fw-bold text-primary mb-0">
                        <?= count($pasien); ?>
                    </h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card info-card shadow-sm">
                <div class="card-body">
                    <small class="text-muted">
                        Tanggal Hari Ini
                    </small>

                    <h5 class="fw-bold mb-0">
                        <?= date('d F Y'); ?>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card info-card shadow-sm">
                <div class="card-body">
                    <small class="text-muted">
                        Status Sistem
                    </small>

                    <h5 class="fw-bold text-success mb-0">
                        Online
                    </h5>
                </div>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card patient-card shadow-sm">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>
                    <h4 class="fw-bold mb-1">
                        Daftar Pasien
                    </h4>

                    <small class="text-muted">
                        Seluruh akun pasien yang terdaftar
                    </small>
                </div>

                <span class="badge bg-primary fs-6">
                    <?= count($pasien); ?> Pasien
                </span>

            </div>

        </div>

        <div class="card-body p-0">

            <?php if(!empty($pasien)): ?>

            <div class="table-responsive">

                <table class="table table-modern align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no=1; foreach($pasien as $row): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="patient-avatar">
                                        <?= strtoupper(substr($row->nama_lengkap,0,1)); ?>
                                    </div>

                                    <div>

                                        <div class="fw-semibold">
                                            <?= html_escape($row->nama_lengkap); ?>
                                        </div>

                                        <small class="text-muted">
                                            ID User #<?= $row->id_user; ?>
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>
                                <?= html_escape($row->username); ?>
                            </td>

                            <td>
                                <span class="role-badge">
                                    Pasien
                                </span>
                            </td>

                            <td class="text-center">

                                <a href="<?= base_url('admin/pasien/edit/'.$row->id_user); ?>"
                                   class="btn btn-edit btn-sm">
                                    <i class="bi bi-pencil-square"></i>
                                    Edit
                                </a>

                                <a href="<?= base_url('admin/pasien/hapus/'.$row->id_user); ?>"
                                   class="btn btn-delete btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus pasien ini?')">
                                    <i class="bi bi-trash"></i>
                                    Hapus
                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <?php else: ?>

            <div class="empty-state">

                <i class="bi bi-people"></i>

                <h4>
                    Belum Ada Data Pasien
                </h4>

                <p class="text-muted">
                    Silakan tambahkan pasien baru untuk mulai mengelola data.
                </p>

            </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>