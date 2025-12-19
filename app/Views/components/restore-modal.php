<div class="modal fade" id="restoreModal" tabindex="-1" aria-labelledby="restoreModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="restoreModalLabel"><?= esc($titleDeleted) ?></h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <?php if (!empty($modelDataDeleted)): ?>
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary"><?= esc($titleDataTablesDeleted) ?></h6>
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
                                    <?php $i = 1; foreach ($modelDataDeleted as $data): ?>
                                        <tr>
                                            <td class="text-center"><?= $i++ ?></td>
                                            <?php foreach ($restoreTable as $items): ?>
                                                <td class="text-center"><?= esc($data[$items]) ?></td>
                                            <?php endforeach ?>
                                            <td class="text-center">
                                                <form method="post" action="<?= site_url($endpoint . 'restore/' . $data[$primaryKey]) ?>">
                                                    <input type="hidden" name="_method" value="PUT">
                                                    <button type="submit" name="restoreButton" class="btn btn-warning"> Restore</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="modal-body">
                    <p class="text-center">Tidak ada data yang dihapus</p>
                </div>
                <?php endif; ?>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal" ><i class="fas fa-trash"></i> Batal</button>
                </div>
            </div>
        </div>
    </div>