<?= $this->extend('components/layout')?>

<?= $this->section('content')?>
<div class="container-fluid">
<?= $this->include('components/page-heading') ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-sm-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary col-md-9"><?= esc($titleDataTables) ?></h6>
            <button type="button" class="btn btn-secondary btn-sm" data-toggle="modal" data-target="#restoreModal">
                <i class="fas fa-trash-arrow-up"></i> Pulihkan Data
            </button>
            <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#addModal">
                <i class="fas fa-plus"></i> Tambah Data
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive table-striped">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="thead-dark">
                        <tr>
                            <?php foreach ($tableHeads as $table => $items): ?>
                                <th class="text-center"><?php echo $items ?></th>
                            <?php endforeach ?>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; foreach ($modelData as $data): ?>
                            <tr>
                                <td class="text-center"><?= $i++ ?></td>
                                <td class="text-center"><?= esc($data['product_id']) ?></td>
                                <td class="text-center"><?= esc(ucwords($data['product_name'])) ?></td>
                                <td class="text-center"><?= esc(ucwords($data['category_name'])) ?></td>
                                <td class="text-center"><?= esc($data['price']) ?></td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-primary" role="button"><i class="fas fa-info"></i> Detail</a>
                                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#editModal<?= $data['product_id'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#deleteModal<?= $data['product_id'] ?>"><i class="fas fa-trash"></i> Hapus</button>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<?= $this->include('components/restore-modal') ?>
<?= $this->include('components/create-modal') ?>
<!-- Edit Modal (Global) -->
<?= $this->include('components/edit-modal') ?>

<!-- Delete Modal (Global) -->
<?= $this->include('components/delete-modal') ?>
</div>
<?= $this->endSection()?>