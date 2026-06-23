<?php $this->load->view('templates/header_admin', array('title' => 'Jadwal Pasien')); ?>

<style>

.hero-jadwal{
    background:linear-gradient(135deg,#0f766e,#14b8a6);
    border-radius:28px;
    padding:35px;
    color:white;
    margin-bottom:30px;
    position:relative;
    overflow:hidden;
}

.hero-jadwal::before{
    content:'';
    position:absolute;
    width:260px;
    height:260px;
    background:rgba(255,255,255,.08);
    border-radius:50%;
    top:-100px;
    right:-80px;
}

.hero-jadwal h2{
    font-weight:800;
    margin-bottom:10px;
}

.hero-jadwal p{
    margin:0;
    opacity:.9;
}

.jadwal-card{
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

.info-card{
    border:none;
    border-radius:22px;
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

.schedule-badge{
    background:#dcfce7;
    color:#15803d;
    padding:8px 15px;
    border-radius:30px;
    font-size:12px;
    font-weight:700;
}

</style>

<div class="container-fluid">

    <div class="hero-jadwal">

        <h2>
            <i class="bi bi-calendar2-week-fill me-2"></i>
            Jadwal Pasien
        </h2>

        <p>
            Menampilkan seluruh jadwal kunjungan pasien yang telah disetujui.
        </p>

    </div>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">

            <div class="card info-card shadow-sm">

                <div class="card-body">

                    <small class="text-muted">
                        Total Jadwal Aktif
                    </small>

                    <h2 class="fw-bold text-primary mb-0">
                        <?= count($jadwal); ?>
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

    <div class="card jadwal-card shadow-sm">

        <div class="card-header bg-white border-0 p-4">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h4 class="fw-bold mb-1">
                        Daftar Jadwal Kunjungan
                    </h4>

                    <small class="text-muted">
                        Jadwal pasien yang telah diverifikasi admin
                    </small>

                </div>

                <span class="badge bg-success fs-6">
                    <?= count($jadwal); ?> Jadwal
                </span>

            </div>

        </div>

        <div class="card-body p-0">

            <?php if(!empty($jadwal)): ?>

            <div class="table-responsive">

                <table class="table table-modern align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pasien</th>
                            <th>Dokter</th>
                            <th>Spesialis</th>
                            <th>Tanggal Kunjungan</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php $no=1; foreach($jadwal as $row): ?>

                        <tr>

                            <td><?= $no++; ?></td>

                            <td>

                                <div class="d-flex align-items-center gap-3">

                                    <div class="patient-avatar">
                                        <?= strtoupper(substr($row->nama_pasien,0,1)); ?>
                                    </div>

                                    <div>

                                        <div class="fw-semibold">
                                            <?= html_escape($row->nama_pasien); ?>
                                        </div>

                                        <small class="text-muted">
                                            <?= html_escape($row->no_telp); ?>
                                        </small>

                                    </div>

                                </div>

                            </td>

                            <td>
                                <?= html_escape($row->nama_dokter); ?>
                            </td>

                            <td>
                                <?= html_escape($row->spesialis); ?>
                            </td>

                            <td>
                                <?= date('d F Y H:i', strtotime($row->tgl_kunjungan)); ?>
                            </td>

                            <td>
                                <span class="schedule-badge">
                                    Terjadwal
                                </span>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

            <?php else: ?>

            <div class="empty-state">

                <i class="bi bi-calendar-x"></i>

                <h4>
                    Belum Ada Jadwal Pasien
                </h4>

                <p class="text-muted">
                    Jadwal akan muncul setelah pendaftaran pasien disetujui admin.
                </p>

            </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<?php $this->load->view('templates/footer'); ?>