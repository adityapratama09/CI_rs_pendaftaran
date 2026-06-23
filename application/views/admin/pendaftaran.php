<?php $this->load->view('templates/header_admin', array('title' => 'Data Pendaftaran Pasien')); ?>
<?php if($this->session->flashdata('success')): ?>

<div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4">
    <i class="bi bi-check-circle-fill me-2"></i>
    <?= $this->session->flashdata('success'); ?>

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>
</div>

<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>

<div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-4 mb-4">
    <i class="bi bi-x-circle-fill me-2"></i>
    <?= $this->session->flashdata('error'); ?>

    <button type="button"
            class="btn-close"
            data-bs-dismiss="alert">
    </button>
</div>

<?php endif; ?>

<style>

.page-header{
    background:linear-gradient(135deg,#2563eb,#3b82f6);
    border-radius:24px;
    padding:30px;
    color:white;
    margin-bottom:25px;
    position:relative;
    overflow:hidden;
}

.page-header::before{
    content:'';
    position:absolute;
    width:220px;
    height:220px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    top:-80px;
    right:-70px;
}

.page-header h2{
    font-weight:800;
    margin-bottom:8px;
}

.page-header p{
    margin-bottom:0;
    opacity:.9;
}

.custom-card{
    border:none;
    border-radius:24px;
    overflow:hidden;
    background:#fff;
}

.custom-card .card-body{
    padding:25px;
}

.table{
    margin-bottom:0;
}

.table thead th{
    border:none;
    background:#f8fafc;
    color:#475569;
    font-weight:700;
    font-size:14px;
    padding:18px 15px;
    white-space:nowrap;
}

.table tbody td{
    vertical-align:middle;
    border-color:#f1f5f9;
    padding:16px 15px;
}

.table tbody tr{
    transition:.25s;
}

.table tbody tr:hover{
    background:#f8fafc;
}

.patient-name{
    font-weight:700;
    color:#0f172a;
}

.patient-phone{
    font-size:13px;
    color:#64748b;
}

.badge-status{
    padding:10px 18px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.badge-proses{
    background:#fff7ed;
    color:#ea580c;
}

.badge-setuju{
    background:#ecfdf5;
    color:#16a34a;
}

.badge-tolak{
    background:#fef2f2;
    color:#dc2626;
}

.btn-modern{
    border-radius:12px;
    padding:8px 16px;
    font-weight:600;
}

.btn-setuju{
    background:#16a34a;
    border:none;
}

.btn-setuju:hover{
    background:#15803d;
}

.btn-tolak{
    background:#dc2626;
    border:none;
}

.btn-tolak:hover{
    background:#b91c1c;
}

.top-action{
    border-radius:14px;
    padding:12px 20px;
    font-weight:600;
}

.empty-state{
    padding:50px;
    text-align:center;
    color:#94a3b8;
}

.stats-box{
    background:white;
    border-radius:20px;
    padding:20px;
    text-align:center;
    box-shadow:0 4px 15px rgba(0,0,0,.05);
    height:100%;
}

.stats-box h3{
    font-weight:800;
    margin:8px 0 0;
}

.stats-icon{
    width:55px;
    height:55px;
    margin:auto;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
}

.bg-total{
    background:#dbeafe;
    color:#2563eb;
}

.bg-proses{
    background:#fff7ed;
    color:#ea580c;
}

.bg-setuju{
    background:#dcfce7;
    color:#16a34a;
}

.bg-tolak{
    background:#fee2e2;
    color:#dc2626;
}

</style>

<!-- HEADER -->
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap">

        <div>
            <h2>
                <i class="bi bi-journal-medical me-2"></i>
                Data Pendaftaran Pasien
            </h2>

            <p>
                Kelola seluruh data pendaftaran pasien dan lakukan persetujuan pendaftaran.
            </p>
        </div>

        <div class="mt-3 mt-lg-0">
            <a href="<?= base_url('admin/jadwal'); ?>" class="btn btn-light top-action">
                <i class="bi bi-calendar-week me-2"></i>
                Lihat Jadwal
            </a>
        </div>

    </div>
</div>

<!-- FLASH MESSAGE -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success border-0 shadow-sm rounded-4">
    <i class="bi bi-check-circle-fill me-2"></i>
    <?= $this->session->flashdata('success'); ?>
</div>
<?php endif; ?>

<!-- STATISTIK -->
<div class="row mb-4">

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-box">
            <div class="stats-icon bg-total">
                <i class="bi bi-people-fill"></i>
            </div>
            <small class="text-muted">Total Data</small>
            <h3><?= count($pendaftaran); ?></h3>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-box">
            <div class="stats-icon bg-proses">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <small class="text-muted">Menunggu</small>
            <h3>
                <?= count(array_filter($pendaftaran,function($p){ return $p->status=='proses'; })); ?>
            </h3>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-box">
            <div class="stats-icon bg-setuju">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <small class="text-muted">Disetujui</small>
            <h3>
                <?= count(array_filter($pendaftaran,function($p){ return $p->status=='disetujui'; })); ?>
            </h3>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 mb-3">
        <div class="stats-box">
            <div class="stats-icon bg-tolak">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <small class="text-muted">Ditolak</small>
            <h3>
                <?= count(array_filter($pendaftaran,function($p){ return $p->status=='ditolak'; })); ?>
            </h3>
        </div>
    </div>

</div>

<!-- TABLE -->
<div class="card custom-card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Kunjungan</th>
                        <th>Status</th>
                        <th width="180">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                <?php if (!empty($pendaftaran)): ?>

                    <?php $no=1; foreach($pendaftaran as $row): ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <div class="patient-name">
                                <?= html_escape($row->nama_pasien); ?>
                            </div>

                            <div class="patient-phone">
                                <?= html_escape($row->no_telp); ?>
                            </div>
                        </td>

                        <td>
                            <strong><?= html_escape($row->nama_dokter); ?></strong>
                            <br>
                            <small class="text-muted">
                                <?= html_escape($row->spesialis); ?>
                            </small>
                        </td>

                        <td><?= html_escape($row->keluhan); ?></td>

                        <td>
                            <?= date('d M Y', strtotime($row->tgl_kunjungan)); ?>
                            <br>
                            <small class="text-muted">
                                <?= date('H:i', strtotime($row->tgl_kunjungan)); ?>
                            </small>
                        </td>

                        <td>

                            <?php if($row->status=='proses'): ?>
                                <span class="badge-status badge-proses">
                                    Menunggu
                                </span>

                            <?php elseif($row->status=='disetujui'): ?>
                                <span class="badge-status badge-setuju">
                                    Disetujui
                                </span>

                            <?php else: ?>
                                <span class="badge-status badge-tolak">
                                    Ditolak
                                </span>
                            <?php endif; ?>

                        </td>

                        <td>

                            <?php if($row->status=='proses'): ?>

                                <a href="<?= base_url('admin/pendaftaran/setujui/'.$row->id_daftar); ?>"
                                   class="btn btn-success btn-sm btn-modern btn-setuju mb-1"
                                   onclick="return confirm('Setujui pendaftaran ini?')">

                                    <i class="bi bi-check-lg"></i>
                                </a>

                                <a href="<?= base_url('admin/pendaftaran/tolak/'.$row->id_daftar); ?>"
                                   class="btn btn-danger btn-sm btn-modern btn-tolak mb-1"
                                   onclick="return confirm('Tolak pendaftaran ini?')">

                                    <i class="bi bi-x-lg"></i>
                                </a>

                            <?php else: ?>

                                <span class="text-muted fw-semibold">
                                    Selesai
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="bi bi-inbox fs-1"></i>
                                <h5 class="mt-3">
                                    Belum Ada Pendaftaran
                                </h5>
                            </div>
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
<?php if($this->session->flashdata('success')): ?>

<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= $this->session->flashdata('success'); ?>',
    confirmButtonColor: '#16a34a',
    timer: 2500,
    showConfirmButton: false
});
</script>

<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>

<script>
Swal.fire({
    icon: 'error',
    title: 'Ditolak',
    text: '<?= $this->session->flashdata('error'); ?>',
    confirmButtonColor: '#dc2626',
    timer: 2500,
    showConfirmButton: false
});
</script>

<?php endif; ?>