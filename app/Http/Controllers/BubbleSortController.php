<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SortData;

class BubbleSortController extends Controller
{
    public function index()
    {
        return view('bubble_sort.index');
    }

    public function sort(Request $request)
    {
        $request->validate([
            'count' => 'required|integer|min:1|max:1000',
        ]);

        $count = (int) $request->input('count');

        // Generate random data based on user input count
        $data = [];
        for ($i = 0; $i < $count; $i++) {
            $data[] = rand(1, 10000);
        }

        $sortData = new SortData();
        $sortData->original_data = $data;

        $comparisons = 0;
        $swaps = 0;

        $start = microtime(true);

        // Bubble sort with tracking comparisons and swaps
        $n = count($data);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                $comparisons++;
                if ($data[$j] > $data[$j + 1]) {
                    $swaps++;
                    $tmp = $data[$j];
                    $data[$j] = $data[$j + 1];
                    $data[$j + 1] = $tmp;
                }
            }
        }

        $end = microtime(true);

        $sortData->sorted_data = $data;
        $sortData->comparisons = $comparisons;
        $sortData->swaps = $swaps;

        // Calculate time complexity based on actual comparisons and swaps
        $bestCaseComparisons = $count - 1;  // n - 1
        $averageCaseComparisons = ($count * ($count - 1)) / 4;  // n(n-1)/4
        $worstCaseComparisons = ($count * ($count - 1)) / 2;  // n(n-1)/2
        $spaceComplexity = 1;  // O(1) - in-place sorting

        $sortData->time_complexity = [
            'best_case' => [
                'notation' => 'O(n)',
                'formula' => 'n - 1',
                'calculation' => $count . ' - 1 = ' . $bestCaseComparisons,
                'comparisons' => $bestCaseComparisons
            ],
            'average_case' => [
                'notation' => 'O(n²)',
                'formula' => 'n(n-1)/4',
                'calculation' => $count . ' × ' . ($count - 1) . ' / 4 = ' . number_format($averageCaseComparisons, 2),
                'comparisons' => $averageCaseComparisons
            ],
            'worst_case' => [
                'notation' => 'O(n²)',
                'formula' => 'n(n-1)/2',
                'calculation' => $count . ' × ' . ($count - 1) . ' / 2 = ' . number_format($worstCaseComparisons, 0),
                'comparisons' => $worstCaseComparisons
            ],
            'space_complexity' => [
                'notation' => 'O(1)',
                'description' => 'In-place sorting (tidak memerlukan ruang tambahan)'
            ]
        ];

        $executionTimeMs = ($end - $start) * 1000;

        return view('bubble_sort.result', [
            'sortData' => $sortData,
            'executionTime' => $executionTimeMs,
            'count' => $count,
        ]);
    }
}
