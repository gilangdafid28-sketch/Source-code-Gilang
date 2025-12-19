<?= $this->extend('components/layout') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
<?= $this->include('components/page-heading') ?>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary"><?= esc($titleDataTables) ?></h6>
        <div>
            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addModal">
                <i class="fas fa-plus"></i> Tambah Data
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive table-striped">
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
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-dark">
                    <tr>
                        <?php foreach ($tableHeads as $head): ?>
                            <th class="text-center"><?= esc($head) ?></th>
                        <?php endforeach ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($modelData as $data): ?>
                        <tr>
                            <td class="text-center"><?= $i++ ?></td>
                            <?php foreach ($data as $val): ?>
                                <td class="text-center"><?= esc($val) ?></td>
                            <?php endforeach ?>
                            <?php if (!empty($showActions) && $showActions): ?>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= $data[$primaryKey] ?>"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal<?= $data[$primaryKey] ?>"><i class="fas fa-trash"></i></button>
                                </td>
                            <?php endif ?>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->include('components/create-modal') ?>
<?= $this->include('components/edit-modal') ?>
<?= $this->include('components/delete-modal') ?>
</div>
<?= $this->endSection() ?>
