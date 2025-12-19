<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Services\TransactionService;
use App\Services\KMeansService;
use App\Models\HasilKmeansModel;

class KMeansApi extends ResourceController
{
    protected $transactionService;
    protected $kmeansService;
    protected $hasilModel;

    public function __construct()
    {
        $this->transactionService = new TransactionService();
        $this->kmeansService = new KMeansService();
        $this->hasilModel = new HasilKmeansModel();
    }

    /**
     * Endpoint untuk menjalankan K-Means.
     * Menggunakan POST form-data (getPost()), non-JSON.
     * Parameter: k (optional; integer, default 3)
     */
    public function run()
    {
        // Ambil parameter dari post (non-json)
        $k = (int) ($this->request->getPost('jumlah_cluster') ?? 3);
        if ($k < 1) $k = 3;

        // Ambil data agregat per transaksi dari TransactionService
        $agg = $this->transactionService->getAggregatedPerTransaction();

        if (empty($agg)) {
            return redirect()->back()
                ->with('alertType', 'warning')
                ->with('alertTitle', 'PERINGATAN')
                ->with('alertMessage', 'Tidak ada data transaksi untuk dianalisis.');
        }

        // Build dataset: each entry => [total_belanja, total_item]
        $dataset = [];
        foreach ($agg as $row) {
            $dataset[] = [
                floatval($row['total_belanja']),
                floatval($row['total_item'])
            ];
        }

        // Jalankan K-Means
        try {
            $res = $this->kmeansService->cluster($dataset, $k);

            // Simpan ke tabel hasil_kmeans
            // Hapus dulu hasil lama (truncate)
            $this->hasilModel->truncate();

            $clustersMap = $res['clusters']; // index (0..n-1) => cluster index
            foreach ($agg as $idx => $row) {
                $clusterIndex = $clustersMap[$idx] ?? 0;
                $this->hasilModel->insert([
                    'id_transaksi' => $row['id_transaksi'],
                    'total_belanja' => $row['total_belanja'],
                    'frekuensi' => $row['total_item'],
                    'cluster' => $clusterIndex
                ]);
            }

            return redirect()->back()
                ->with('alertType', 'success')
                ->with('alertTitle', 'SUKSES')
                ->with('alertMessage', "K-Means selesai (k={$k}). Hasil disimpan ke tabel hasil_kmeans.");
        } catch (\Throwable $e) {
            // Tangani error dan beri feedback ke UI
            return redirect()->back()
                ->with('alertType', 'danger')
                ->with('alertTitle', 'ERROR')
                ->with('alertMessage', 'Terjadi kesalahan saat proses K-Means: ' . $e->getMessage());
        }
    }

    /**
     * Lihat hasil K-Means (bisa dipanggil via GET)
     */
    public function index()
    {
        $data = $this->hasilModel->findAll();
        return $this->respond($data);
    }
}
