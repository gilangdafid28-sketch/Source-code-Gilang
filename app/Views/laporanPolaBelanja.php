<?= $this->extend('components/layout') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
<?= $this->include('components/page-heading') ?>

<?php if (!empty($laporan)): ?>
    <?php foreach ($laporan as $segmen): ?>
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0"><?= esc($segmen['segment']) ?></h6>
            </div>
            <div class="card-body">
                <?php if (!empty($segmen['rules'])): ?>
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Antecedent</th>
                                <th>Consequent</th>
                                <th>Support</th>
                                <th>Confidence</th>
                                <th>Lift</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($segmen['rules'] as $rule): ?>
                                <tr>
                                    <td><?= esc($rule['itemset_antecedent']) ?></td>
                                    <td><?= esc($rule['itemset_consequent']) ?></td>
                                    <td><?= number_format($rule['support']*100, 2) ?>%</td>
                                    <td><?= number_format($rule['confidence']*100, 2) ?>%</td>
                                    <td><?= number_format($rule['lift'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p><em>Tidak ada pola untuk segmen ini</em></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Belum ada data pola belanja yang dapat ditampilkan.  
        Silakan jalankan analisis <strong>K-Means</strong> dan <strong>FP-Growth</strong> terlebih dahulu.
    </div>
<?php endif; ?>

</div>
<?= $this->endSection() ?>
