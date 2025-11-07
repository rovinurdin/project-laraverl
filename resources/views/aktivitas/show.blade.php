<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aktivitas</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            padding: 0 20px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .container {
            background-color: #fff;
            margin-top: 50px;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 800px;
        }

        h1 {
            text-align: center;
            font-size: 30px;
            font-weight: bold;
            color: #333;
            margin-bottom: 25px;
        }

        .detail-item {
            font-size: 18px;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .btn-back {
            background-color: #4385ca;
            color: white;
            border: none;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 6px;
            transition: background-color 0.2s;
        }

        .btn-back:hover {
            background-color: #336ca2;
        }

        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <div class="container">
        <h1>Detail Aktivitas</h1>

        <div class="detail-item"><strong>Nama Aktivitas:</strong> {{ $aktivitas->nama_aktivitas }}</div>
        <div class="detail-item"><strong>Deskripsi:</strong> {{ $aktivitas->deskripsi }}</div>
        <div class="detail-item"><strong>Tanggal:</strong> {{ date('d-m-Y', strtotime($aktivitas->tanggal)) }}</div>
        <div class="detail-item"><strong>Status:</strong>
            @if($aktivitas->status)
                <span class="badge bg-success">Selesai</span>
            @else
                <span class="badge bg-warning text-dark">Belum Selesai</span>
            @endif
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('aktivitas.index') }}" class="btn btn-back">← Kembali</a>
        </div>
    </div>

    @include('layouts.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
