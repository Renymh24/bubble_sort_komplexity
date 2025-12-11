<!DOCTYPE html>
<html>
<head>
    <title>Bubble Sort </title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <!-- halaman utama untuk menampilkan input-->
    <h1>Implementasi Bubble Sort</h1>

    <form method="POST" action="{{ route('bubble_sort.sort') }}">
        @csrf
        <div class="form-group">
        <label for="count">Masukkan jumlah data (1-1000):</label><br>
        <input type="number" id="count" name="count" min="1" max="1000" required><br><br>
        </div>
        <button type="submit" class="btn btn-primary">Urutkan Data</button>
    </form>

    <p class ="mt-3">
        <a href= "{{route('bubble_sort.complexity')}}">Lihat [Analisis kompleksitas]</a>
    </p>

    </div>

    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>