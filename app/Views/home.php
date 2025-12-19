<?= $this->extend('components/layout') ?>
<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Row statistik ringkas -->
    <div class="row">
        <!-- Total Transaksi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Transaksi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalTransaksi ?? 0) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-receipt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Produk -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Produk</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalProduk ?? 0) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Segmen K-Means -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Segmen Pelanggan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalSegmen ?? 0) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Jumlah Pola FP-Growth -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pola Belanja</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= number_format($totalPola ?? 0) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-project-diagram fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik & Ringkasan -->
    <div class="row">
        <!-- Grafik Segmen K-Means -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    Distribusi Segmen Pelanggan (K-Means)
                </div>
                <div class="card-body">
                    <canvas id="chartKMeans"></canvas>
                </div>
            </div>
        </div>

        <!-- Grafik Produk Terlaris -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white">
                    Top 5 Produk Terlaris
                </div>
                <div class="card-body">
                    <canvas id="chartTopProduk"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function(){
    // Chart Segmen Pelanggan
    new Chart(document.getElementById('chartKMeans'), {
        type: 'pie',
        data: {
            labels: <?= json_encode($labelSegmen ?? []) ?>,
            datasets: [{
                data: <?= json_encode($dataSegmen ?? []) ?>,
                backgroundColor: ['#4e73df','#1cc88a','#f6c23e','#e74a3b']
            }]
        }
    });

    // Chart Top Produk
    new Chart(document.getElementById('chartTopProduk'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($labelProduk ?? []) ?>,
            datasets: [{
                label: 'Jumlah Terjual',
                data: <?= json_encode($dataProduk ?? []) ?>,
                backgroundColor: '#36b9cc'
            }]
        },
        options: { indexAxis: 'y' }
    });
});
</script>
<?= $this->endSection() ?>
