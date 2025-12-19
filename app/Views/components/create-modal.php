<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= site_url($endpoint) ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel"><?= esc($titleCreate) ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <?php foreach ($createForm as $item): ?>
                    <?php if ($item['type'] === 'select'): ?>
                        <div class="form-group">
                            <label for="<?= esc($item['for']) ?>"><?= esc($item['label']) ?></label>
                            <select name="<?= esc($item['name']) ?>" id="<?= esc($item['id']) ?>" class="form-control" required>
                                <option value="" disabled selected>-- Pilih <?= esc($item['label']) ?> --</option>
                                <?php foreach ($modelDataCreate as $data): ?>
                                    <option value="<?= esc($data[$createOptionValue]) ?>">
                                        <?= esc($data[$createOptionLabel]) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    <?php else: ?>
                        <div class="form-group">
                            <label for="<?= esc($item['for']) ?>"><?= esc($item['label']) ?></label>
                            <input
                                type="<?= esc($item['type']) ?>"
                                name="<?= esc($item['name']) ?>"
                                id="<?= esc($item['id']) ?>"
                                class="form-control"
                                required
                            >
                        </div>
                    <?php endif ?>
                <?php endforeach ?>
            </div>
            <div class="d-sm-flex modal-footer mb-4">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fas fa-times"></i> Batal</button>
                <button type="submit" name="addButton" class="btn btn-success"><i class="fas fa-plus"></i> Tambah</button>
            </div>
        </form>
    </div>
</div>
