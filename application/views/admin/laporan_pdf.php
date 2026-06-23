<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Pendaftaran Pasien</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
    color:#333;
    font-size:12px;
    margin:20px;
}

.header{
    border-bottom:4px solid #0f766e;
    padding-bottom:15px;
    margin-bottom:25px;
}

.logo{
    float:left;
    width:70px;
    height:70px;
    background:#0f766e;
    border-radius:50%;
    color:white;
    text-align:center;
    line-height:70px;
    font-size:30px;
    font-weight:bold;
}

.header-text{
    margin-left:90px;
}

.header-text h1{
    margin:0;
    color:#0f766e;
    font-size:24px;
}

.header-text p{
    margin:3px 0;
}

.report-title{
    text-align:center;
    margin:25px 0;
}

.report-title h2{
    margin:0;
    color:#0f172a;
}

.info{
    margin-bottom:20px;
}

.info table{
    width:100%;
}

.info td{
    padding:4px;
}

.stat-box{
    width:100%;
    border-collapse:collapse;
    margin-bottom:25px;
}

.stat-box td{
    border:1px solid #dbeafe;
    background:#f8fafc;
    padding:12px;
    text-align:center;
}

.stat-number{
    font-size:22px;
    font-weight:bold;
    color:#0f766e;
}

.laporan{
    width:100%;
    border-collapse:collapse;
}

.laporan th{
    background:#0f766e;
    color:white;
    padding:10px;
    border:1px solid #ddd;
}

.laporan td{
    border:1px solid #ddd;
    padding:8px;
}

.laporan tr:nth-child(even){
    background:#f8fafc;
}

.text-center{
    text-align:center;
}

.status-proses{
    color:#b45309;
    font-weight:bold;
}

.status-disetujui{
    color:#15803d;
    font-weight:bold;
}

.status-ditolak{
    color:#dc2626;
    font-weight:bold;
}

.footer{
    margin-top:50px;
}

.ttd{
    width:250px;
    float:right;
    text-align:center;
}

.btn-print{
    background:#0f766e;
    color:white;
    border:none;
    padding:10px 20px;
    border-radius:8px;
    cursor:pointer;
    margin-bottom:20px;
}

@media print{
    .btn-print{
        display:none;
    }

    body{
        margin:0;
    }
}

</style>
</head>

<body>

<button onclick="window.print()" class="btn-print">
🖨 Cetak / Simpan PDF
</button>

<div class="header">

    <div class="logo">
        RS
    </div>

    <div class="header-text">
        <h1>RUMAH SAKIT ONLINE</h1>
        <p>Jl. Kesehatan No. 10 Tangerang</p>
        <p>Telp: (021) 12345678</p>
        <p>Email: info@rsonline.com</p>
    </div>

    <div style="clear:both;"></div>

</div>

<div class="report-title">
    <h2>LAPORAN PENDAFTARAN PASIEN</h2>
    <p>Periode Sampai <?= date('d F Y'); ?></p>
</div>

<div class="info">

    <table>
        <tr>
            <td width="150"><b>Tanggal Cetak</b></td>
            <td>: <?= date('d F Y H:i'); ?></td>
        </tr>

        <tr>
            <td><b>Dicetak Oleh</b></td>
            <td>: <?= html_escape($this->session->userdata('nama_lengkap')); ?></td>
        </tr>
    </table>

</div>

<table class="stat-box">
    <tr>

        <td>
            <div class="stat-number">
                <?= $total_pendaftaran; ?>
            </div>
            Total Pendaftaran
        </td>

        <td>
            <div class="stat-number">
                <?= $total_proses; ?>
            </div>
            Dalam Proses
        </td>

        <td>
            <div class="stat-number">
                <?= $total_disetujui; ?>
            </div>
            Disetujui
        </td>

        <td>
            <div class="stat-number">
                <?= $total_ditolak; ?>
            </div>
            Ditolak
        </td>

    </tr>
</table>

<table class="laporan">

    <thead>
        <tr>
            <th width="40">No</th>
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

            <td class="text-center">
                <?= $no++; ?>
            </td>

            <td>
                <?= html_escape($row->nama_pasien); ?>
            </td>

            <td>
                <?= html_escape($row->nama_dokter); ?>
            </td>

            <td>
                <?= html_escape($row->spesialis); ?>
            </td>

            <td>
                <?= html_escape($row->keluhan); ?>
            </td>

            <td>
                <?= date('d-m-Y H:i', strtotime($row->tgl_kunjungan)); ?>
            </td>

            <td class="text-center">

                <?php if($row->status=='proses'): ?>
                    <span class="status-proses">
                        Proses
                    </span>

                <?php elseif($row->status=='disetujui'): ?>
                    <span class="status-disetujui">
                        Disetujui
                    </span>

                <?php else: ?>
                    <span class="status-ditolak">
                        Ditolak
                    </span>
                <?php endif; ?>

            </td>

        </tr>

        <?php endforeach; ?>

    <?php else: ?>

        <tr>
            <td colspan="7" class="text-center">
                Tidak ada data laporan.
            </td>
        </tr>

    <?php endif; ?>

    </tbody>

</table>

<div class="footer">

    <div class="ttd">

        <p>Tangerang, <?= date('d F Y'); ?></p>

        <p>Administrator</p>

        <br><br><br><br>

        <b>
            <?= html_escape($this->session->userdata('nama_lengkap')); ?>
        </b>

    </div>

    <div style="clear:both;"></div>

</div>

</body>
</html>