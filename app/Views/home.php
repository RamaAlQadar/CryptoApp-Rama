<?= $this->extend('layout') ?>

<?= $this->section('title') ?>
Home — CryptoApp Rama
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="text-center mb-5">
    <h2 class="fw-bold">RSA ENKRIPSI & DEKRIPSI</h2>
    <p class="text-muted">Aplikasi demo untuk enkripsi & dekripsi RSA</p>

    <a href="<?= base_url('/generate-key') ?>" class="btn btn-dark mt-2">
        Generate Public & Private Key
    </a>
</div>

<div class="row">

    <!-- Encrypt -->
    <div class="col-md-6" id="encrypt-section">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="mb-3 d-flex justify-content-between align-items-center">
                    Encrypt
                    <button class="btn btn-sm btn-outline-primary" id="copy-encrypt">
                        Salin
                    </button>
                </h4>

                <form method="post" action="/encrypt">
                    <div class="mb-3">
                        <textarea id="encrypt-text" class="form-control" name="text" rows="5" placeholder="Masukkan teks..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Encrypt</button>
                </form>

            </div>
        </div>
    </div>

    <!-- Decrypt -->
    <div class="col-md-6" id="decrypt-section">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="mb-3 d-flex justify-content-between align-items-center">
                    Decrypt
                    <button class="btn btn-sm btn-outline-success" id="paste-decrypt">
                        Tempel
                    </button>
                </h4>

                <form method="post" action="/decrypt">
                    <div class="mb-3">
                        <textarea id="decrypt-text" class="form-control" name="cipher" rows="5" placeholder="Masukkan cipher..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Decrypt</button>
                </form>

            </div>
        </div>
    </div>

</div>

<!-- JS Copy & Paste -->
<script>
    // SALIN TEKS ENKRIPT
    document.getElementById('copy-encrypt').addEventListener('click', function () {
        let text = document.getElementById('encrypt-text').value;
        navigator.clipboard.writeText(text);
        alert("Teks berhasil disalin!");
    });

    // TEMPEL TEKS DEKRIPT
    document.getElementById('paste-decrypt').addEventListener('click', async function () {
        let text = await navigator.clipboard.readText();
        document.getElementById('decrypt-text').value = text;
    });
</script>

<?= $this->endSection() ?>



