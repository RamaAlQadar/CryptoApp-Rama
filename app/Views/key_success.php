<?= $this->extend('layout') ?>

<?= $this->section('title') ?>
Key Berhasil Dibuat
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-body text-center">
        <h3 class="mb-3">Key Berhasil Dibuat</h3>

        <p class="text-muted">
            Public key & private key telah disimpan di folder <b>writable/keys</b>
        </p>

        <a href="/" class="btn btn-success mt-2">Kembali ke Beranda</a>
    </div>
</div>

<?= $this->endSection() ?>

