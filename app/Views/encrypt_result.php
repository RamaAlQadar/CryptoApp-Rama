<?= $this->extend('layout') ?>

<?= $this->section('title') ?>
Hasil Enkripsi — CryptoApp Rama
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<h2 class="mb-3">Hasil Enkripsi</h2>

<label class="fw-bold">Ciphertext:</label>
<textarea id="cipherText" class="form-control mono" rows="4" readonly><?= esc($cipher) ?></textarea>

<button class="btn btn-primary mt-3" onclick="copyCipher()">Salin Cipher</button>
<a href="<?= base_url('/') ?>" class="btn btn-secondary mt-3">Kembali</a>

<script>
function copyCipher() {
    let text = document.getElementById("cipherText").value;
    navigator.clipboard.writeText(text).then(() => {
        alert("Cipher berhasil disalin!");
    });
}
</script>

<?= $this->endSection() ?>


