<?php

namespace App\Services;

use App\Models\HasilKmeansModel;
use App\Models\AssociationRulesModel;

class SegmentPatternService
{
    protected $hasilKmeansModel;
    protected $associationRulesModel;

    public function __construct()
    {
        $this->hasilKmeansModel = new HasilKmeansModel();
        $this->associationRulesModel = new AssociationRulesModel();
    }

    public function getPatternsPerSegment()
    {
        // Ambil semua cluster unik
        $clusters = $this->hasilKmeansModel
            ->select('cluster, nama_cluster')
            ->groupBy('cluster, nama_cluster')
            ->findAll();

        $laporan = [];

        foreach ($clusters as $c) {
            $idTransaksi = $this->hasilKmeansModel
                ->select('id_transaksi')
                ->where('cluster', $c['cluster'])
                ->findAll();

            $idList = array_column($idTransaksi, 'id_transaksi');

            if (!empty($idList)) {
                // Ambil pola belanja untuk transaksi ini
                $rules = $this->associationRulesModel->getRulesByTransactions($idList);

                $laporan[] = [
                    'segment' => $c['nama_cluster'],
                    'rules'   => $rules
                ];
            }
        }

        return $laporan;
    }
    public function countDistinctSegments()
    {
        $db = \Config\Database::connect();
        return $db->table('hasil_kmeans')
            ->select('COUNT(DISTINCT cluster) as total')
            ->get()
            ->getRow()
            ->total ?? 0;
    }

    public function countAllPatterns()
    {
        $db = \Config\Database::connect();
        return $db->table('association_rules')->countAllResults();
    }

    public function getSegmentDistribution()
    {
        $db = \Config\Database::connect();
        return $db->table('hasil_kmeans')
            ->select('nama_cluster, COUNT(*) as jumlah')
            ->groupBy('nama_cluster')
            ->orderBy('jumlah', 'DESC')
            ->get()
            ->getResultArray();
    }
}
