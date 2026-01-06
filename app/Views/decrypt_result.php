<?= $this->extend('layout') ?>

<?= $this->section('title') ?>
Hasil Dekripsi
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Hasil Dekripsi</h3>

        <p class="text-muted">Cipher berhasil didekripsi menggunakan private key</p>

        <textarea class="form-control mb-3" rows="5" readonly><?= $text ?></textarea>

        <a href="/" class="btn btn-dark">Kembali</a>
    </div>
</div>

<?= $this->endSection() ?>


