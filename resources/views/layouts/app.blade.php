<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'TextPost')</title>

    <!-- Load Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font: Inter (Modern & Bersih) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome (Untuk Ikon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- CSS Kustom -->
    <style>
        body {
            background-color: #f4fcf6; /* Hijau mint sangat muda untuk latar belakang */
            font-family: 'Inter', sans-serif; 
        }

        .navbar-pink {
            background-color: hsl(327, 100%, 83%) !important; /* Hijau estetik (pastel green) untuk navbar */
            box-shadow: 0 4px 6px rgba(255, 188, 234, 0.26);
        }

        .navbar-pink .navbar-brand,
        .navbar-pink .nav-link {
            color: #ffffff !important;
            font-weight: 600;
        }

        .navbar-pink .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 6px;
        }

        /* TOMBOL UTAMA JADI HIJAU MUDA YANG SEGAR */
        .btn-primary {
            background-color: #e46ca8; /* Hijau muda pastel */
            border-color: #ffc0d8;
            color: #ffffff;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: #ffb9d6; /* Hijau agak tua sedikit saat disorot */
            border-color: #ffd6e3;
        }

        .content-box {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(255, 219, 232, 0.05);
            margin-top: 20px;
        }

        .table thead th {
            background-color: #f5e8ef; /* Hijau super muda buat area header tabel */
            color: #333;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand navbar-dark navbar-pink mb-4">
        <div class="container d-flex justify-content-between align-items-center">
            
            <!-- Nama Aplikasi di Kiri -->
            <a class="navbar-brand fs-4" href="{{ route('posts.index') }}">TextPost</a>
            
            <!-- Menu di Kanan sesuai urutan: Posts, Home, About, Contact -->
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('posts.*') ? 'active' : '' }}" href="{{ route('posts.index') }}">Posts</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <!-- Konten Utama -->
    <main class="container content-box">
        @include('partials.alert') 
        
        @yield('content')
    </main>

    <!-- Load Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>