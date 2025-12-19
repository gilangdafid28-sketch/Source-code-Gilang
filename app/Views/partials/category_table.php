<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= esc($titleDataTables) ?></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive table-striped">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                <thead class="thead-dark">
                    <tr>
                        <?php foreach ($tableHeads as $table => $items): ?>
                            <th><?php echo $items ?></th>
                        <?php endforeach ?>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i = 1; foreach ($categories as $data): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= esc($data['category_id']) ?></td>
                            <td><?= esc(ucwords($data['category_name'])) ?></td>
                            <td class="text-center">
                                <a href="#" class="btn btn-primary btn-sm"><i class="fas fa-info"></i> Detail</a>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= $data['id_bahan_baku'] ?>"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteModal<?= $data['id_bahan_baku'] ?>"><i class="fas fa-trash"></i> Hapus</button>
                            </td>
                        </tr>
                        <!-- Edit & Delete Modals bisa dimasukkan di sini atau lebih baik pakai JavaScript untuk handle -->
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </div>
</div>