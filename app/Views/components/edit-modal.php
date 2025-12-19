<?php foreach ($modelData as $data): ?>
<div class="modal fade" id="editModal<?= $data[$primaryKey] ?>" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= site_url($endpoint . $data[$primaryKey]) ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel"><?= esc($titleEdit) ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="_method" value="PUT">
                <?php foreach ($editForm as $item): ?>
                    <div class="form-group">
                        <label for="<?= esc($item['for']) ?>"><?php echo $item['label'] ?></label>
                        <input type="<?= esc($item['type']) ?>" name="<?= esc($item['name']) ?>" id="<?= esc($item['id']) ?>" value="<?= esc($data[$item['value']]) ?>" class="form-control" required>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="d-sm-flex modal-footer mb-4">
                <button type="button" class="btn btn-danger" data-dismiss="modal" ><i class="fas fa-trash"></i> Batal</button>
                <button type="submit" name="editButton" class="btn btn-warning"><i class="fas fa-edit"></i>Edit</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach?>