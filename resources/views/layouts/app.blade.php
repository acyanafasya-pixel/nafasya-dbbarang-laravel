<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PKL Nafasya')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #FFF5F7;
            color: #4A2C3A;
        }
        h1, h2, h3, .navbar-brand {
            font-family: 'Playfair Display', serif;
        }
        .navbar {
            background: linear-gradient(90deg, #FF8FAB, #FFC2D1) !important;
            box-shadow: 0 4px 20px rgba(255, 143, 171, 0.3);
            padding: 15px 0;
        }
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 26px;
            letter-spacing: 1px;
        }
        .nav-link {
            color: white !important;
            margin: 0 8px;
            font-weight: 500;
        }
        .nav-link.active {
            background: white;
            color: #FF5D8F !important;
            border-radius: 20px;
            padding: 6px 18px !important;
            font-weight: 600 !important;
        }
        .card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(255, 143, 171, 0.15);
        }
        .btn-pink {
            background: #FF5D8F;
            color: white;
            border-radius: 25px;
            padding: 10px 25px;
            border: none;
        }
        .btn-pink:hover {
            background: #E0447A;
            color: white;
        }
        footer {
            background: #FFE5EC !important;
            color: #9B5A73;
            margin-top: 130px;
            padding: 25px 0;
            border-top: 2px solid #FFC2D1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">✿ Nafasya</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
               <a class="nav-link {{ request()->routeIs('profil-pkl') ? 'active' : '' }}" href="{{ route('profil-pkl') }}">Profil</a>
                <a class="nav-link {{ request()->routeIs('kegiatan') ? 'active' : '' }}" href="{{ route('kegiatan') }}">Kegiatan</a>
                <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

    <footer class="text-center">
        <p class="mb-0">✿ &copy; 2026 Nafasya - XI PPLG ✿</p>
    </footer>
</body>
</html>