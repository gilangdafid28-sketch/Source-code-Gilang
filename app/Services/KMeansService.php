<?php

namespace App\Services;

class KMeansService
{
    /**
     * Cluster dataset numeric.
     * $dataset = array of numeric arrays, e.g. [[total_belanja, total_item], ...]
     * Returns ['clusters' => index->clusterIndex, 'centroids' => array of centroids]
     */
    public function cluster(array $dataset, int $k = 3, int $maxIter = 100)
    {
        if (empty($dataset)) {
            return ['clusters' => [], 'centroids' => []];
        }

        // Normalize dataset (min-max)
        $normalized = $this->normalize($dataset);

        // If k greater than points, reduce k
        $nPoints = count($normalized);
        if ($k > $nPoints) $k = max(1, $nPoints);

        // Init centroids (random unique indices)
        $randKeys = array_rand($normalized, $k);
        if (!is_array($randKeys)) $randKeys = [$randKeys];
        $centroids = [];
        foreach ($randKeys as $rk) $centroids[] = $normalized[$rk];

        $clusters = [];
        for ($iter = 0; $iter < $maxIter; $iter++) {
            // assign
            $clusters = array_fill(0, $k, []);
            foreach ($normalized as $idx => $point) {
                $dists = [];
                foreach ($centroids as $c) $dists[] = $this->euclidean($point, $c);
                $minIdx = (int) array_search(min($dists), $dists);
                $clusters[$minIdx][] = $idx;
            }

            // recompute centroids
            $newCentroids = [];
            foreach ($clusters as $members) {
                $newCentroids[] = $this->meanOfCluster($normalized, $members);
            }

            // check convergence (exact comparison OK for floats here as heuristic)
            if ($this->centroidsEqual($centroids, $newCentroids)) {
                $centroids = $newCentroids;
                break;
            }

            $centroids = $newCentroids;
        }

        // Map each point index to cluster index
        $map = [];
        foreach ($clusters as $cIdx => $members) {
            foreach ($members as $m) $map[$m] = $cIdx;
        }

        return ['clusters' => $map, 'centroids' => $centroids];
    }

    protected function normalize(array $data)
    {
        // data: array of numeric arrays with same length
        $dims = count($data[0]);
        $mins = array_fill(0, $dims, PHP_FLOAT_MAX);
        $maxs = array_fill(0, $dims, -PHP_FLOAT_MAX);

        foreach ($data as $row) {
            for ($i = 0; $i < $dims; $i++) {
                $v = floatval($row[$i]);
                if ($v < $mins[$i]) $mins[$i] = $v;
                if ($v > $maxs[$i]) $maxs[$i] = $v;
            }
        }

        $norm = [];
        foreach ($data as $row) {
            $r = [];
            for ($i = 0; $i < $dims; $i++) {
                $den = ($maxs[$i] - $mins[$i]);
                $r[$i] = $den == 0 ? 0.0 : (($row[$i] - $mins[$i]) / $den);
            }
            $norm[] = $r;
        }
        return $norm;
    }

    protected function euclidean(array $a, array $b)
    {
        $sum = 0.0;
        for ($i = 0; $i < count($a); $i++) {
            $sum += pow($a[$i] - $b[$i], 2);
        }
        return sqrt($sum);
    }

    protected function meanOfCluster(array $data, array $indices)
    {
        if (empty($indices)) {
            // pick random point as fallback
            return $data[array_rand($data)];
        }
        $dim = count($data[0]);
        $mean = array_fill(0, $dim, 0.0);
        foreach ($indices as $idx) {
            for ($i = 0; $i < $dim; $i++) $mean[$i] += $data[$idx][$i];
        }
        for ($i = 0; $i < $dim; $i++) $mean[$i] /= count($indices);
        return $mean;
    }

    protected function centroidsEqual(array $a, array $b, float $eps = 1e-9)
    {
        if (count($a) !== count($b)) return false;
        foreach ($a as $i => $c) {
            foreach ($c as $j => $v) {
                if (!isset($b[$i][$j])) return false;
                if (abs($v - $b[$i][$j]) > $eps) return false;
            }
        }
        return true;
    }
}
