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

            <!-- Form Parameter FP-Growth -->
            <form method="post" action="<?= base_url('api/analisis-fpgrowth/run') ?>" class="mb-4">
                <div class="form-group row">
                    <label for="min_support" class="col-sm-2 col-form-label">Min Support (%)</label>
                    <div class="col-sm-2">
                        <input type="number" min="1" max="100" name="min_support" id="min_support" class="form-control" value="<?= old('min_support', 20) ?>" required>
                    </div>

                    <label for="min_confidence" class="col-sm-2 col-form-label">Min Confidence (%)</label>
                    <div class="col-sm-2">
                        <input type="number" min="1" max="100" name="min_confidence" id="min_confidence" class="form-control" value="<?= old('min_confidence', 60) ?>" required>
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
