<?php

namespace App\Services;

class FPGrowthService
{
    public function run(array $transactions, float $minSupportPercent, float $minConfidencePercent)
    {
        $transactionCount = count($transactions);
        $minSupport = ($minSupportPercent / 100) * $transactionCount;
        $minConfidence = $minConfidencePercent / 100;

        $itemSupportCount = [];
        foreach ($transactions as $transaction) {
            $uniqueItems = array_unique($transaction);
            foreach ($uniqueItems as $item) {
                $itemSupportCount[$item] = ($itemSupportCount[$item] ?? 0) + 1;
            }
        }

        // Filter frequent 1-itemset
        $frequentItems = [];
        foreach ($itemSupportCount as $item => $count) {
            if ($count >= $minSupport) {
                $frequentItems[$item] = round(($count / $transactionCount) * 100, 2);
            }
        }

        // Generate candidate 2-itemset (contoh sederhana, bisa dikembangkan untuk n-itemset)
        $associationRules = [];
        $items = array_keys($frequentItems);
        for ($i = 0; $i < count($items); $i++) {
            for ($j = $i + 1; $j < count($items); $j++) {
                $itemA = $items[$i];
                $itemB = $items[$j];

                $countAB = 0;
                $countA = 0;
                foreach ($transactions as $transaction) {
                    if (in_array($itemA, $transaction)) $countA++;
                    if (in_array($itemA, $transaction) && in_array($itemB, $transaction)) $countAB++;
                }

                if ($countAB >= $minSupport) {
                    $support = round(($countAB / $transactionCount) * 100, 2);
                    $confidence = $countA ? round($countAB / $countA, 2) : 0;
                    $lift = $confidence / (($itemSupportCount[$itemB] / $transactionCount));

                    if ($confidence >= $minConfidence) {
                        $associationRules[] = [
                            'antecedent' => [$itemA],
                            'consequent' => [$itemB],
                            'support'    => $support,
                            'confidence' => round($confidence * 100, 2),
                            'lift'       => round($lift, 2)
                        ];
                    }
                }
            }
        }

        return [
            'frequent_items' => $frequentItems,
            'association_rules' => $associationRules
        ];
    }
}
