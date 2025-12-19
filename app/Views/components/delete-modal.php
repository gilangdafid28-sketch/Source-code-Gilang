<?php foreach ($modelData as $data): ?>
<div class="modal fade" id="deleteModal<?= $data[$primaryKey] ?>" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="<?= site_url($endpoint . $data[$primaryKey]) ?>"  class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel"><?= esc($titleDelete) ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Apakah anda yakin ingin menghapus <b id="delete-nameModal"></b>?</p>
                <input type="hidden" name="_method" value="DELETE">
            </div>
            <div class="modal-footer">
                <button type="submit" name="deleteButton" class="btn btn-danger"><i class="fas fa-trash"></i>Hapus Data</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach ?>