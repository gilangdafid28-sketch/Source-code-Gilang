<!-- Modal Export -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="<?= site_url('')?>" method="post" id="exportForm">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="exportModalLabel">Export Data</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <div class="mb-3">
                <label for="monthSelect" class="form-label">Pilih Bulan</label>
                <select class="form-select" id="monthSelect" name="month" required>
                    <option value="">-- Pilih Bulan --</option>
                    <?php
                        $months = [
                            '01' => 'Januari',
                            '02' => 'Februari',
                            '03' => 'Maret',
                            '04' => 'April',
                            '05' => 'Mei',
                            '06' => 'Juni',
                            '07' => 'Juli',
                            '08' => 'Agustus',
                            '09' => 'September',
                            '10' => 'Oktober',
                            '11' => 'November',
                            '12' => 'Desember'
                        ];
                        foreach ($months as $num => $name) :
                    ?>
                    <option value="<?= $num ?>"><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
                </div>

                <div class="mb-3">
                <label for="yearSelect" class="form-label">Pilih Tahun</label>
                <select class="form-select" id="yearSelect" name="year" required>
                    <option value="">-- Pilih Tahun --</option>
                    <?php
                    $currentYear = date('Y');
                    for ($i = $currentYear; $i >= $currentYear - 10; $i--) :
                    ?>
                    <option value="<?= $i ?>"><?= $i ?></option>
                    <?php endfor; ?>
                </select>
                </div>
            <input type="hidden" name="export_type" id="exportType">
            </div>
            <div class="modal-footer">
            <button type="submit" class="btn btn-success">
                <i class="fas fa-file-export"></i> Export
            </button>
            </div>
        </div>
        </form>
    </div>
</div>
