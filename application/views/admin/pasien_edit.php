<?php $this->load->view('templates/header_admin', array('title' => 'Edit Pasien')); ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3>Edit Data Pasien</h3>
                <p class="text-muted">Kosongkan password jika tidak ingin mengganti password.</p>
            </div>

            <a href="<?= base_url('admin/pasien'); ?>" class="btn btn-secondary">
                Kembali
            </a>
        </div>

        <?php if (validation_errors()): ?>
            <div class="alert alert-danger">
                <?= validation_errors(); ?>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('admin/pasien/update/'.$pasien->id_user); ?>">

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required
                       value="<?= html_escape($pasien->nama_lengkap); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required
                       value="<?= html_escape($pasien->username); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input type="password" name="password" class="form-control">
                <small class="text-muted">Kosongkan jika password tidak diganti.</small>
            </div>

            <button type="submit" class="btn btn-primary">
                Update
            </button>

            <a href="<?= base_url('admin/pasien'); ?>" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

<?php $this->load->view('templates/footer'); ?>