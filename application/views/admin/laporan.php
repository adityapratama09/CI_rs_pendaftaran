<?php $this->load->view('templates/header_admin', array('title' => 'Laporan dan Statistik')); ?>

<style>

.hero-laporan{
    background:linear-gradient(135deg,#0f766e,#14b8a6);
    border-radius:28px;
    padding:35px;
    color:white;
    margin-bottom:30px;
    position:relative;
    overflow:hidden;
}

.hero-laporan::before{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-100px;
    right:-80px;
}

.hero-laporan h2{
    font-weight:800;
    margin-bottom:10px;
}

.hero-laporan p{
    margin:0;
    opacity:.9;
}

.stat-card{
    border:none;
    border-radius:22px;
    overflow:hidden;
    transition:.3s;
    height:100%;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.stat-card .card-body{
    padding:25px;
}

.stat-icon{
    width:55px;
    height:55px;
    border-radius:16px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:24px;
    margin-bottom:15px;
}

.bg-blue{
    background:#dbeafe;
    color:#2563eb;
}

.bg-orange{
    background:#ffedd5;
    color:#ea580c;
}

.bg-green{
    background:#dcfce7;
    color:#16a34a;
}

.bg-red{
    background:#fee2e2;
    color:#dc2626;
}

.report-card{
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
    vertical-align:middle;
    border-color:#f1f5f9;
}

.table-modern tbody tr:hover{
    background:#f8fafc;
}

.status-proses{
    background:#fef3c7;
    color:#b45309;
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.status-setuju{
    background:#dcfce7;
    color:#15803d;
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.status-tolak{
    background:#fee2e2;
    color:#b91c1c;
    padding:7px 14px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

.btn-pdf{
    background:linear-gradient(135deg,#dc2626,#ef4444);
    border:none;
    color:white;
    border-radius:14px;
    padding:12px 20px;
    font-weight:600;
}

.btn-pdf:hover{
    color:white;
    transform:translateY(-2px);
}

</style>

<div class="container-fluid">

    <!-- HERO -->
    <div class="hero-laporan">

        <div class="d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <h2>
                    <i class="bi bi-bar-chart-fill me-2"></i>
                    Laporan & Statistik
                </h2>

                <p>
                    Ringkasan data pendaftaran pasien Rumah Sakit.
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                <a href="<?= base_url('admin/laporan/pdf'); ?>" target="_blank" class="btn btn-pdf">
                    <i class="bi bi-file-earmark-pdf-fill me-2"></i>
                    Cetak PDF
                </a>
            </div>

        </div>

    </div>

    <!-- TABEL -->
    <div class="card report-card shadow-sm">

        <div class="card-header bg-white border-0 p-4">

            <h4 class="fw-bold mb-1">
                Data Laporan Pendaftaran
            </h4>

            <small class="text-muted">
                Seluruh riwayat pendaftaran pasien
            </small>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-modern align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pasien</th>
                            <th>Dokter</th>
                            <th>Spesialis</th>
                            <th>Keluhan</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if(!empty($laporan)): ?>

                        <?php $no=1; foreach($laporan as $row): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td><?= html_escape($row->nama_pasien); ?></td>

                            <td><?= html_escape($row->nama_dokter); ?></td>

                            <td><?= html_escape($row->spesialis); ?></td>

                            <td><?= html_escape($row->keluhan); ?></td>

                            <td>
                                <?= date('d-m-Y H:i', strtotime($row->tgl_kunjungan)); ?>
                            </td>

                            <td>

                                <?php if($row->status=='proses'): ?>
                                    <span class="status-proses">Proses</span>

                                <?php elseif($row->status=='disetujui'): ?>
                                    <span class="status-setuju">Disetujui</span>

                                <?php else: ?>
                                    <span class="status-tolak">Ditolak</span>
                                <?php endif; ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                Belum ada data laporan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>