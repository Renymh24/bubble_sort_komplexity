<!DOCTYPE html>
<html>
<head>
    <title>Hasil Bubble Sort</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h1>Hasil Sorting</h1>

        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title">Ringkasan Eksekusi</h5>
                <p><strong>Jumlah Data (n):</strong> {{ $count }}</p>
                <p><strong>Waktu Eksekusi:</strong> {{ number_format($executionTime, 4) }} ms</p>
                <p><strong>Perbandingan Aktual (comparisons):</strong> {{ $sortData->comparisons }}</p>
                <p><strong>Swap Aktual (perpindahan elemen):</strong> {{ $sortData->swaps }}</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Analisis Kompleksitas Waktu</h5>
            </div>
            <div class="card-body">
                <!-- Best Case -->
                <div class="mb-3 border-bottom pb-3">
                    <h6><strong>Kasus Terbaik: {{ $sortData->time_complexity['best_case']['notation'] }}</strong></h6>
                    <p><strong>Formula:</strong> {{ $sortData->time_complexity['best_case']['formula'] }}</p>
                    <p><strong>Perhitungan:</strong> {{ $sortData->time_complexity['best_case']['calculation'] }} perbandingan</p>
                    <p><em>Kondisi: Data sudah terurut (ascending)</em></p>
                </div>

                <!-- Average Case -->
                <div class="mb-3 border-bottom pb-3">
                    <h6><strong>Kasus Rata-rata: {{ $sortData->time_complexity['average_case']['notation'] }}</strong></h6>
                    <p><strong>Formula:</strong> {{ $sortData->time_complexity['average_case']['formula'] }}</p>
                    <p><strong>Perhitungan:</strong> {{ $sortData->time_complexity['average_case']['calculation'] }} perbandingan</p>
                    <p><em>Kondisi: Data dalam urutan acak/sembarang</em></p>
                </div>

                <!-- Worst Case -->
                <div class="mb-3 border-bottom pb-3">
                    <h6><strong>Kasus Terburuk: {{ $sortData->time_complexity['worst_case']['notation'] }}</strong></h6>
                    <p><strong>Formula:</strong> {{ $sortData->time_complexity['worst_case']['formula'] }}</p>
                    <p><strong>Perhitungan:</strong> {{ $sortData->time_complexity['worst_case']['calculation'] }} perbandingan</p>
                    <p><em>Kondisi: Data terurut menurun (descending)</em></p>
                </div>

                <!-- Space Complexity -->
                <div>
                    <h6><strong>Kompleksitas Ruang: {{ $sortData->time_complexity['space_complexity']['notation'] }}</strong></h6>
                    <p><strong>Deskripsi:</strong> {{ $sortData->time_complexity['space_complexity']['description'] }}</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <h5>Data Sebelum Diurutkan</h5>
                <div class="border p-2" style="max-height:300px; overflow:auto;">
                    {{ implode(', ', $sortData->original_data) }}
                </div>
            </div>
            <div class="col-md-6">
                <h5>Data Setelah Diurutkan</h5>
                <div class="border p-2" style="max-height:300px; overflow:auto;">
                    {{ implode(', ', $sortData->sorted_data) }}
                </div>
            </div>
        </div>

        <div class="mt-4">
            <a href="{{ route('bubble_sort.index') }}" class="btn btn-primary">Kembali</a>
            <a href="{{ route('bubble_sort.complexity') }}" class="btn btn-info">Lihat Analisis Kompleksitas</a>
        </div>
    </div>
</body>
</html>
