<?= $this->extend('layout') ?>

<?= $this->section('title') ?>
History — CryptoApp Rama
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="text-center mb-4">
    <h2 class="fw-bold">Riwayat Enkripsi & Dekripsi</h2>
    <p class="text-muted">Daftar history aktivitas RSA</p>
</div>

<div class="mb-3 d-flex justify-content-between">
    <a href="<?= base_url('/') ?>" class="btn btn-secondary">Kembali</a>
    <button class="btn btn-danger" onclick="deleteHistoryAll()">Hapus Semua</button>
</div>

<div class="table-responsive">
    <table class="table table-striped table-bordered align-middle">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Input</th>
                <th>Output</th>
                <th>Jenis</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($history)): ?>
                <?php $i = 1; ?>
                <?php foreach ($history as $row): ?>
                    <tr>
                        <td class="text-center"><?= $i++ ?></td>

                        <td>
                            <textarea class="form-control mono" rows="2" readonly><?= esc($row['input_text']) ?></textarea>
                        </td>

                        <td>
                            <textarea class="form-control mono" rows="2" readonly><?= esc($row['output_text']) ?></textarea>
                        </td>

                        <td class="text-center">
                            <?= strtoupper($row['type']) ?>
                        </td>

                        <td class="text-center">
                            <?= date('d-m-Y H:i:s', strtotime($row['created_at'])) ?>
                        </td>

                        <td class="text-center">
                            <button class="btn btn-sm btn-danger" onclick="deleteHistory(<?= $row['id'] ?>)">
                                Hapus
                            </button>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada history</td>
                </tr>
            <?php endif ?>
        </tbody>
    </table>
</div>


<script>
function postTo(url) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = url;

    const csrf = document.createElement('input');
    csrf.type = 'hidden';
    csrf.name = '<?= csrf_token() ?>';
    csrf.value = '<?= csrf_hash() ?>';
    form.appendChild(csrf);

    document.body.appendChild(form);
    form.submit();
}

function deleteHistory(id) {
    if (confirm('Yakin ingin menghapus history ini?')) {
        postTo('<?= base_url("history/delete") ?>/' + id);
    }
}

function deleteHistoryAll() {
    if (confirm('Yakin ingin menghapus semua history?')) {
        postTo('<?= base_url("history/delete-all") ?>');
    }
}
</script>

<?= $this->endSection() ?>




















