<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iconnet - Internet Cepat & Stabil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

<!-- Navbar Responsive -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand fw-bold d-flex align-items-center text-primary" href="{{ route('home') }}">
            <img src="{{ asset('images/iconnet-logo.png') }}" 
                 alt="" 
                 height="30"
                 class="me-2">
            
        </a>

        <!-- Hamburger Button -->
        <button class="navbar-toggler" 
                type="button" 
                data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" 
                aria-controls="navbarNav" 
                aria-expanded="false" 
                aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-primary d-flex align-items-center" href="{{ route('home') }}">
                        <i class="bi bi-house me-2 text-primary"></i> Home
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-primary d-flex align-items-center" href="{{ route('packages.clusters') }}">
                        <i class="bi bi-geo-alt me-2 text-primary"></i> Cluster
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-primary d-flex align-items-center" href="{{ route('about') }}">
                        <i class="bi bi-info-circle me-2 text-primary"></i> About
                    </a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link text-primary d-flex align-items-center" href="{{ route('dashboard') }}">
                            <i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" 
                                    class="btn btn-primary text-white fw-bold px-3 py-1 rounded">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link text-primary d-flex align-items-center" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-2 text-primary"></i> Login
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<main class="container my-5">
    @yield('content')
</main>

<!-- Footer Bawah -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    <div class="container">
        <p class="mb-1">📞 Customer Service: +62 831-1464-0570</p>
        <p>✉️ Email: cs@iconnet.id</p>
    </div>
</footer>

<script src="{{ asset('js/script.js') }}"></script>
</body>
</html>