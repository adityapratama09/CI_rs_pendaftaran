<?php $this->load->view('templates/header_admin', array('title' => 'Tambah Pasien')); ?>

<div class="card shadow-sm border-0">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h3>Tambah Data Pasien</h3>
                <p class="text-muted">Admin dapat membuat akun pasien baru.</p>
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

        <form method="post" action="<?= base_url('admin/pasien/simpan'); ?>">

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="<?= base_url('admin/pasien'); ?>" class="btn btn-secondary">
                Batal
            </a>

        </form>

    </div>
</div>

<?php $this->load->view('templates/footer'); ?>