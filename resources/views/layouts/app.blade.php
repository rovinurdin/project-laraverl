<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'My Portfolio' }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header, footer {
            background-color: #4385ca;
            color: white;
        }

        header a, footer a {
            color: #eaf1ff;
            text-decoration: none;
        }

        header a:hover, footer a:hover {
            color: #ffffff;
            text-decoration: underline;
        }

        .main-content {
            flex: 1;
            padding: 40px 20px;
        }

        .content-box {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            max-width: 1100px;
            margin: auto;
        }

        .btn-login {
            background-color: white;
            color: #4385ca;
            font-weight: 600;
            border: 2px solid white;
            border-radius: 8px;
            padding: 6px 15px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #ffffff;
            color: #2d6ca3;
            border-color: #ffffff;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<header class="py-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <h3 class="m-0 fw-bold">MyPortfolio</h3>

        <div class="d-flex align-items-center">
            <nav class="me-3">
                <a href="{{ route('beranda') }}" class="me-3 fw-semibold">Beranda</a>
                <a href="{{ route('datadiri') }}" class="me-3 fw-semibold">Data Diri</a>
                <a href="{{ route('aktivitas.index') }}" class="me-3 fw-semibold">Aktivitas</a>
                <a href="{{ route('kontak') }}" class="fw-semibold">Kontak</a>
            </nav>

            <!-- Tombol Login Admin -->
            <a href="{{ route('admin.login') }}" class="btn btn-login">Login Admin</a>
        </div>
    </div>
</header>

<main class="main-content">
    <div class="content-box">
        @yield('content')
    </div>
</main>

<footer class="py-3 mt-4 text-center">
    <p class="mb-0">&copy; {{ date('Y') }} Muhamad Rofi Nurdin</p>
    <p class="mb-0"><a href="https://wa.me/6285701515313" target="_blank">Hubungi via WhatsApp</a></p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
