<?php
$uri = service('uri');

if (session('role') === 'admin')
{
    $menu = [
        'HOME' => [
            ['icon' => 'fa-home', 'label' => 'Dashboard', 'link' => '/'],
        ],
        'Data Master' => [
            ['icon' => 'fa-boxes', 'label' => 'Data Kategori', 'link' => 'data-kategori-produk'],
            ['icon' => 'fa-box', 'label' => 'Data Produk', 'link' => 'data-produk'],
            ['icon' => 'fa-receipt', 'label' => 'Data Transaksi', 'link' => 'data-transaksi'],
        ],
        'Analisis' => [
            ['icon' => 'fa-chart-line', 'label' => 'Analisis K-Means', 'link' => 'analisis-kmeans'],
            ['icon' => 'fa-project-diagram', 'label' => 'Analisis FP-Growth', 'link' => 'analisis-fpgrowth'],
        ],
        'Laporan' => [
            ['icon' => 'fa-shopping-cart', 'label' => 'Laporan Pola Belanja', 'link' => 'laporan-pola-belanja'],
        ],
        'Pengaturan' => [
            ['icon' => 'fa-power-off', 'label' => 'Logout', 'link' => 'logout'],
        ]
    ];
} elseif (session('role' === 'analyst')) {
    $menu = [
        'Analisis Data' => [
            ['icon' => 'fa-cube', 'label' => 'K-Means', 'link' => '/analisis/kmeans'],
            ['icon' => 'fa-cube', 'label' => 'FP-Growth', 'link' => '/analisis/fpgrowth'],
        ],
        'Hasil Analisis Data' => [
            ['icon' => 'fa-file-invoice', 'label' => 'K-Means', 'link' => '/hasil/kmeans'],
            ['icon' => 'fa-file-invoice', 'label' => 'FP-Growth', 'link' => '/hasil/fpgrowth'],
        ],
        'Logout' => [
            ['icon' => 'fa-power-off', 'label' => 'Logout', 'link' => '/logout'],
        ]
    ];
} else {
    $menu = [
        'Hasil Analisis Data' => [
            ['icon' => 'fa-file-invoice', 'label' => 'K-Means', 'link' => '/hasil/kmeans'],
            ['icon' => 'fa-file-invoice', 'label' => 'FP-Growth', 'link' => '/hasil/fpgrowth'],
        ],
        'Logout' => [
            ['icon' => 'fa-power-off', 'label' => 'Logout', 'link' => '/logout'],
        ]
    ];
}
?>


<?php foreach ($menu as $heading => $items): ?>
    <hr class="sidebar-divider" />
    <div class="sidebar-heading text-white"><?= esc($heading) ?></div>
    <?php foreach ($items as $item): 
        $isActive = ($uri->getPath() === ltrim($item['link'], '/')) ? 'active' : '';    
    ?>
        <li class="nav-item <?= $isActive ?>">
            <a class="nav-link <?= $isActive ?>" href="<?= base_url($item['link']) ?>">
                <i class="fas <?= esc($item['icon']) ?>"></i>
                <span><?= esc($item['label']) ?></span>
            </a>
        </li>
    <?php endforeach ?>
<?php endforeach ?>
<style>
.nav-item.active .nav-link {
    background-color: #1ABC9C;
    color: white;
    font-weight: bold;
    border-radius: 5px;
}
</style>