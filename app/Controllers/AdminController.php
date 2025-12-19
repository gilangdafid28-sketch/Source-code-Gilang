<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\TransactionService;
use App\Services\SegmentPatternService;

class AdminController extends BaseController
{
    protected $categoryService;
    protected $productService;
    protected $transactionService;
    protected $segmentPatternService;
    //Untuk tabel
    // private const ACCOUNT_TABLE_HEADS = ['No', 'ID Kategori', 'Nama Kategori', 'Deskripsi'];
    private const CATEGORY_TABLE_HEADS = ['No', 'ID Kategori', 'Nama Kategori', 'Aksi'];
    private const PRODUCT_TABLE_HEADS = ['No', 'ID Produk', 'Nama Produk', 'Nama Kategori', 'Harga (Rp.)', 'Aksi'];
    private const TRANSACTION_TABLE_HEADS = ['No', 'ID Transaksi', 'Tanggal', 'Total (Rp.)'];


    public function __construct()
    {
        $this->categoryService = new CategoryService();
        $this->productService = new ProductService();
        $this->transactionService = new TransactionService();
        $this->segmentPatternService = new SegmentPatternService();
    }

    // Utility: Judul Umum
    private function getCommonTitles(string $entity): array
    {
        return [
            'title' => "Data $entity - Sistem Analisis Pola Belanja",
            'titleView' => "Data $entity",
            'titleCreate' => "Tambah Data $entity",
            'titleEdit' => "Edit Data $entity",
            'titleDelete' => "Hapus Data $entity",
            'titleRestore' => "Pulihkan Data $entity",
            'titleDeleted' => "Data $entity Yang Telah Dihapus",
            'titleDataTables' => "Data - Data $entity",
            'titleDataTablesDeleted' => "Data - Data $entity Yang Telah Dihapus"
        ];
    }

    private function getAnalisisTitles(string $entity): array
    {
        return [
            'title' => "Analisis $entity - Sistem Analisis Pola Belanja",
            'titleView' => "Analisis $entity",
            'titleDataTables' => "Data - Data $entity",
        ];
    }

    private function getLaporanTitles(string $entity): array
    {
        return [
            'title' => "Laporan $entity - Sistem Analisis Pola Belanja",
            'titleView' => "Laporan $entity",
            'titleDataTables' => "Data - Data Laporan $entity",
            'titleDataTablesDeleted' => "Data - Data Laporan $entity Yang Telah Dihapus"
        ];
    }

    // Utility: Form Kategori
    private function getCategoryForm(bool $isEdit = false): array
    {
        return [
            ['label' => 'Nama Kategori', 'type' => 'text', 'name' => 'nama_kategori', 'id' => ($isEdit ? 'edit-nameCategory' : 'create-nameCategory'), 'for' => ($isEdit ? 'edit-nameCategory' : 'create-nameCategory'), 'value' => $isEdit ? 'nama_kategori' : null]
        ];
    }
    
    // Utility: Form Produk
    private function getProductForm(bool $isEdit = false): array
    {
        if ($isEdit) {
            return [
                [
                    'label' => 'Nama Produk',
                    'type' => 'text',
                    'name' => 'nama_produk',
                    'id' => 'edit-namaProduk',
                    'for' => 'edit-namaProduk',
                    'value' => 'nama_produk'
                ],
                [
                    'label' => 'Harga',
                    'type' => 'text',
                    'name' => 'harga',
                    'id' => 'edit-hargaProduk',
                    'for' => 'edit-hargaProduk',
                    'value' => 'harga'
                ],
            ];
        } else {
            return [
                [
                    'label' => 'Nama Kategori',
                    'type' => 'select',
                    'name' => 'id_kategori',
                    'id' => 'create-idKategori',
                    'for' => 'create-idKategori'
                ],
                [
                    'label' => 'Nama Produk',
                    'type' => 'text',
                    'name' => 'nama_produk',
                    'id' => 'create-namaProduk',
                    'for' => 'create-namaProduk'
                ],
                [
                    'label' => 'Harga',
                    'type' => 'text',
                    'name' => 'harga',
                    'id' => 'create-hargaProduk',
                    'for' => 'create-hargaProduk'
                ],
            ];
        }
    }

    private function getTransactionForm(): array
    {
        return [
            [
                'label' => 'Tanggal',
                'type' => 'datetime-local',
                'name' => 'tanggal',
                'id' => 'create-tanggal',
                'for' => 'create-tanggal'
            ],
            [
                'label' => 'Produk dan Jumlah',
                'type' => 'custom',
                'name' => 'produk_jumlah',
                'id' => 'produk-jumlah',
                'for' => 'produk-jumlah'
            ]
        ];
    }

    
    // General loader
    private function loadDataView(string $view, string $entity, array $data): string
    {
        return view($view, array_merge(
            $this->getCommonTitles($entity),
            $data
        ));
    }
    private function loadAnalisisView(string $view, string $entity, array $data): string
    {
        return view($view, array_merge(
            $this->getAnalisisTitles($entity),
            $data
        ));
    }

    private function loadLaporanView(string $view, string $entity, array $data): string
    {
        return view($view, array_merge(
            $this->getLaporanTitles($entity),
            $data
        ));
    }

    // === DASHBOARD ===
    public function index()
    {
        // 1. Total Transaksi
        $totalTransaksi = $this->transactionService->countAllTransactions();

        // 2. Total Produk
        $totalProduk = $this->productService->countAllProducts();

        // 3. Total Segmen (ambil dari segmentPatternService atau Hasil K-Means)
        $totalSegmen = $this->segmentPatternService->countDistinctSegments();

        // 4. Total Pola (association_rules)
        $totalPola = $this->segmentPatternService->countAllPatterns();

        // 5. Data Chart Segmen
        $segmenData = $this->segmentPatternService->getSegmentDistribution();
        $labelSegmen = array_column($segmenData, 'nama_cluster');
        $dataSegmen  = array_column($segmenData, 'jumlah');

        // 6. Data Produk Terlaris
        $produkTerlaris = $this->transactionService->getTopSellingProducts(5);
        $labelProduk = array_column($produkTerlaris, 'nama_produk');
        $dataProduk  = array_column($produkTerlaris, 'total_jual');

        return view('home', [
            'title'          => 'Dashboard',
            'totalTransaksi' => $totalTransaksi,
            'totalProduk'    => $totalProduk,
            'totalSegmen'    => $totalSegmen,
            'totalPola'      => $totalPola,
            'labelSegmen'    => $labelSegmen,
            'dataSegmen'     => $dataSegmen,
            'labelProduk'    => $labelProduk,
            'dataProduk'     => $dataProduk
        ]);
    }
        // === DATA ACCOUNT ===
        // public function dataAccount()
        // {
        //     return $this->loadDataView('admin/dataAccount', 'Akun', [
        //         'modelData' => $this->accountService->getAll(),
        //         'modelDataCreate' => $this->accountService->getAll(),
        //         'modelDataDeleted' => $this->accountService->getAllDeletedProductWithCategory(),
        //         'endpoint' => 'api/product/',
        //         'primaryKey' => 'product_id',
        //         'tableHeads' => self::ACCOUNT_TABLE_HEADS,
        //         'createOptionValue' => 'category_id',
        //         'createOptionLabel' => 'category_name',
        //         'createForm' => $this->getProductForm(false),
        //         'editForm' => $this->getProductForm(true),
        //         'restoreTable' => ['product_id', 'product_name', 'category_id', 'price']
        //     ]);
        // }
    
        // === DATA CATEGORY ===
    public function dataCategory()
    {
        return $this->loadDataView('dataMasterCRUD', 'Kategori', [
            'modelData' => $this->categoryService->getAll(),
            'endpoint' => 'api/category/',
            'primaryKey' => 'id_kategori',
            'tableHeads' => self::CATEGORY_TABLE_HEADS,
            'createForm' => $this->getCategoryForm(false),
            'editForm' => $this->getCategoryForm(true),
            'showActions' => true
        ]);
    }

    // === DATA PRODUCT ===
    public function dataProduct()
    {
        return $this->loadDataView('dataMasterCRUD', 'Produk', [
            'modelData' => $this->productService->getAllProductWithCategory(),
            'modelDataCreate' => $this->categoryService->getAll(),
            'endpoint' => 'api/product/',
            'primaryKey' => 'id_produk',
            'tableHeads' => self::PRODUCT_TABLE_HEADS,
            'createOptionValue' => 'id_kategori',
            'createOptionLabel' => 'nama_kategori',
            'createForm' => $this->getProductForm(false),
            'editForm' => $this->getProductForm(true),
            'showActions' => true
        ]);
    }

    public function dataTransaction()
    {
        return $this->loadDataView('dataMasterCRUD', 'Transaksi', [
            'modelData' => $this->transactionService->getAllWithTotal(),
            'modelDataCreate' => $this->productService->getAll(),
            'endpoint' => 'api/transaction/',
            'primaryKey' => 'id_transaksi',
            'tableHeads' => self::TRANSACTION_TABLE_HEADS,
            'createForm' => $this->getTransactionForm(),
            'showActions' => false,
        ]);
    }

    public function analisisKmeans()
    {
        return $this->loadAnalisisView('analisisKmeans', 'K-Means', [
        ]);
    }

    public function analisisFpGrowth()
    {
        return $this->loadAnalisisView('analisisFpGrowth', 'FP-Growth', [
        ]);
    }
    
    public function laporanPolaBelanja()
    {
        return $this->loadLaporanView('laporanPolaBelanja', 'Pola Belanja', [
            'laporan' => $this->segmentPatternService->getPatternsPerSegment()
        ]);
    }
}