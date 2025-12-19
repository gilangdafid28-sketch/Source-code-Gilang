<?= $this->extend('components/layout') ?>
<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h2 class="h3 mb-0 text-gray-800 col-md-9"><?= esc($titleView) ?></h2>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between"></div>
        <div class="card-body">
            <?php if (session()->getFlashdata('alertMessage')): ?>
                <div class="modal fade" id="alertModal" tabindex="-1" aria-labelledby="alertModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-<?= esc(session('alertType') ?? 'success') ?>">
                            <div class="modal-header bg-<?= esc(session('alertType') ?? 'success') ?> text-white">
                                <h5 class="modal-title" id="alertModalLabel"><?= esc(session('alertTitle')) ?></h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                    <span>&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <?= esc(session('alertMessage')) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            <!-- Form Parameter K-Means -->
            <form method="post" action="<?= base_url('api/analisis-kmeans/run') ?>" class="mb-4">
                <div class="form-group row">
                    <label for="jumlah_cluster" class="col-sm-2 col-form-label">Jumlah Cluster (K)</label>
                    <div class="col-sm-2">
                        <input type="number" min="2" name="jumlah_cluster" id="jumlah_cluster" class="form-control" value="<?= old('jumlah_cluster', 3) ?>" required>
                    </div>
                    <div class="col-sm-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-cogs"></i> Proses Analisis
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
