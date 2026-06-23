<?php $this->load->view('templates/header_admin', array('title'=>'Hasil Pencarian')); ?>

<div class="card shadow-sm">
    <div class="card-body">

        <h4 class="mb-4">
            Hasil pencarian:
            <b><?= html_escape($keyword); ?></b>
        </h4>

        <?php if(!empty($hasil)): ?>

            <table class="table table-bordered">

                <tr>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Spesialis</th>
                </tr>

                <?php foreach($hasil as $row): ?>

                <tr>
                    <td><?= $row->nama_pasien; ?></td>
                    <td><?= $row->id_dokter; ?></td>
                    <td>-</td>
                </tr>

                <?php endforeach; ?>

            </table>

        <?php else: ?>

            <div class="alert alert-warning">
                Data tidak ditemukan.
            </div>

        <?php endif; ?>

    </div>
</div>

<?php $this->load->view('templates/footer'); ?>