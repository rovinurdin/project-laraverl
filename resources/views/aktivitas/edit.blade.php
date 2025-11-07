<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aktivitas - Portofolio Saya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f7fb;
            color: #333;
            padding: 0;
            margin: 0;
        }

        .content-wrapper {
            max-width: 960px;
            margin: 80px auto;
            background: #fff;
            padding: 40px 50px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            font-size: 34px;
            font-weight: 700;
            color: #333;
            margin-bottom: 35px;
        }

        label {
            font-weight: bold;
            color: #333;
        }

        .form-control {
            border-radius: 6px;
            padding: 10px;
            border: 1px solid #ccc;
            transition: border-color 0.3s ease;
        }

        .form-control:focus {
            border-color: #4385ca;
            box-shadow: 0 0 4px rgba(67,133,202,0.4);
        }

        .btn-primary {
            background-color: #4385ca;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #366ea8;
        }

        .btn-secondary {
            background-color: #6c757d;
            border: none;
            padding: 10px 25px;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: #5a6268;
        }

        footer {
            background-color: #fff;
            padding: 15px 0;
            text-align: center;
            color: #666;
            font-size: 14px;
            box-shadow: 0 -2px 8px rgba(0,0,0,0.05);
            margin-top: 60px;
        }
    </style>
</head>
<body>

    @include('layouts.header')

    <div class="content-wrapper">
        <h1>Edit Aktivitas</h1>

        <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_aktivitas">Nama Aktivitas</label>
                <input type="text" name="nama_aktivitas" id="nama_aktivitas"
                       class="form-control" value="{{ $aktivitas->nama_aktivitas }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="4" required>{{ $aktivitas->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control"
                       value="{{ $aktivitas->tanggal }}" required>
            </div>

            <div class="mb-3">
                <label for="status">Status</label>
                <select name="status" id="status" class="form-control">
                    <option value="0" {{ $aktivitas->status == 0 ? 'selected' : '' }}>Belum Selesai</option>
                    <option value="1" {{ $aktivitas->status == 1 ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary ms-2">Batal</a>
            </div>
        </form>
    </div>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
