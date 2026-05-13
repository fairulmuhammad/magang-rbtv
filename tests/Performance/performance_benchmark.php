<?php

/**
 * Performance Benchmark Script — Kabar Jogja Portal
 * Jalankan: php tests/Performance/performance_benchmark.php
 *
 * Menggunakan curl_multi untuk simulasi concurrent requests.
 * Tidak memerlukan Laravel bootstrap — standalone PHP script.
 */

// ─────────────────────────────────────────────────────────────
// Konfigurasi Target
// ─────────────────────────────────────────────────────────────
$baseUrl = getenv('APP_URL') ?: 'http://localhost:8090';

$targets = [
    ['name' => 'Homepage',         'url' => $baseUrl . '/'],
    ['name' => 'Search (keyword)', 'url' => $baseUrl . '/search?q=jogja'],
    ['name' => 'Search (empty)',   'url' => $baseUrl . '/search'],
    ['name' => 'API Headlines',    'url' => $baseUrl . '/api/headlines'],
    ['name' => 'API Suggestions',  'url' => $baseUrl . '/api/search-suggestions?q=jog'],
];

$concurrencyLevels = [1, 5, 10];
$thresholdMs       = 2000; // max rata-rata waktu respons yang dapat diterima

// ─────────────────────────────────────────────────────────────
// Fungsi: benchmark_concurrent
// ─────────────────────────────────────────────────────────────
function benchmark_concurrent(string $url, int $concurrency): array
{
    $multiHandle = curl_multi_init();
    $handles     = [];

    for ($i = 0; $i < $concurrency; $i++) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
        ]);
        curl_multi_add_handle($multiHandle, $ch);
        $handles[] = $ch;
    }

    $active = null;
    do {
        $status = curl_multi_exec($multiHandle, $active);
        if ($active) {
            curl_multi_select($multiHandle);
        }
    } while ($active && $status === CURLM_OK);

    $results = [];
    foreach ($handles as $ch) {
        $info      = curl_getinfo($ch);
        $results[] = [
            'http_code'    => (int) $info['http_code'],
            'total_ms'     => round($info['total_time'] * 1000, 2),
            'connect_ms'   => round($info['connect_time'] * 1000, 2),
        ];
        curl_multi_remove_handle($multiHandle, $ch);
        curl_close($ch);
    }
    curl_multi_close($multiHandle);

    return $results;
}

// ─────────────────────────────────────────────────────────────
// Fungsi: format_row
// ─────────────────────────────────────────────────────────────
function format_row(string $name, int $conc, float $avg, float $min, float $max, int $errors, string $status): string
{
    return sprintf(
        "| %-22s | %-10d | %-9.1f | %-9.1f | %-9.1f | %-6d | %s",
        $name, $conc, $avg, $min, $max, $errors, $status
    );
}

// ─────────────────────────────────────────────────────────────
// Eksekusi Benchmark
// ─────────────────────────────────────────────────────────────
echo "\n";
echo "================================================================\n";
echo "  Kabar Jogja — Performance Benchmark\n";
echo "  Target: {$baseUrl}\n";
echo "  Waktu : " . date('Y-m-d H:i:s') . "\n";
echo "================================================================\n\n";

$header = sprintf(
    "| %-22s | %-10s | %-9s | %-9s | %-9s | %-6s | %s",
    'Target', 'Concurrent', 'Avg (ms)', 'Min (ms)', 'Max (ms)', 'Errors', 'Status'
);
echo $header . "\n";
echo str_repeat('-', strlen($header)) . "\n";

$summaryRows   = [];
$totalPass     = 0;
$totalFail     = 0;
$slowestName   = '';
$slowestAvg    = 0;

foreach ($targets as $target) {
    foreach ($concurrencyLevels as $conc) {
        $results = benchmark_concurrent($target['url'], $conc);

        $times  = array_column($results, 'total_ms');
        $codes  = array_column($results, 'http_code');
        $errors = count(array_filter($codes, fn ($c) => $c !== 200));
        $avg    = count($times) > 0 ? round(array_sum($times) / count($times), 2) : 0;
        $min    = count($times) > 0 ? round(min($times), 2) : 0;
        $max    = count($times) > 0 ? round(max($times), 2) : 0;

        $status = ($avg < $thresholdMs && $errors === 0) ? 'PASS ✓' : 'FAIL ✗';

        if ($status === 'PASS ✓') {
            $totalPass++;
        } else {
            $totalFail++;
        }

        if ($avg > $slowestAvg) {
            $slowestAvg  = $avg;
            $slowestName = $target['name'] . " (conc={$conc})";
        }

        echo format_row($target['name'], $conc, $avg, $min, $max, $errors, $status) . "\n";

        $summaryRows[] = compact('avg', 'min', 'max', 'errors', 'status');
    }
}

// ─────────────────────────────────────────────────────────────
// Summary
// ─────────────────────────────────────────────────────────────
$totalTests = $totalPass + $totalFail;

echo "\n";
echo "================================================================\n";
echo "  RINGKASAN HASIL BENCHMARK\n";
echo "================================================================\n";
echo "  Total pengujian dijalankan : {$totalTests}\n";
echo "  Lulus (PASS)               : {$totalPass}\n";
echo "  Gagal (FAIL)               : {$totalFail}\n";
echo "  Endpoint paling lambat     : {$slowestName} ({$slowestAvg} ms)\n";
echo "  Ambang batas               : {$thresholdMs} ms\n\n";

if ($totalFail === 0) {
    echo "  VERDICT: WITHIN ACCEPTABLE PERFORMANCE BUDGET ✓\n";
} else {
    echo "  VERDICT: EXCEEDS PERFORMANCE BUDGET — OPTIMASI DIPERLUKAN ✗\n";
}
echo "================================================================\n\n";
