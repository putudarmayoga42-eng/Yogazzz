@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5 animate__animated animate__fadeIn">
        <h1 class="display-4 fw-bold text-gradient"> Paket Internet di {{ $cluster }}</h1>
        <p class="lead text-muted">Pilih paket sesuai kebutuhan rumah atau kantor Anda</p>
    </div>

    <!-- Packages Grid -->
    <div class="row justify-content-center g-4">
       @foreach($packages as $pkg)
    <div class="col-lg-4 col-md-6">
        <div class="card h-100 package-card shadow-sm border-0 rounded-4 overflow-hidden position-relative">
            <div class="card-body p-4 d-flex flex-column">
                <h4 class="text-center fw-bold mb-3">{{ $pkg->name }}</h4>
                <p class="text-center text-muted small mb-3">{{ $pkg->description }}</p>
                <div class="text-center mb-3">
                    <span class="fs-2 fw-bold text-primary">Rp {{ number_format($pkg->price, 0, ',', '.') }}</span>
                    <span class="text-muted d-block">/ bulan</span>
                </div>
                @auth
                    <a href="{{ route('order.create', ['package_id' => $pkg->id]) }}" 
                       class="btn btn-primary w-100 py-2 fw-bold btn-buy">
                        💰 Beli Sekarang
                    </a>
                @else
                    <button class="btn btn-primary w-100 py-2 fw-bold btn-buy" onclick="showLoginAlert()">
                        💰 Beli Sekarang
                    </button>
                @endauth
            </div>
        </div>
    </div>
@endforeach

    <!-- Info Tambahan -->
    <div class="text-center mt-5 p-4 bg-light rounded-3">
        <h5>💡 Butuh bantuan memilih?</h5>
        <p class="mb-0">Hubungi CS kami: <strong>+62 831-1464-0570</strong> atau email <strong>cs@iconnet.id</strong></p>
    </div>
</div>

<!-- Custom CSS -->
<style>
    .text-gradient {
        background: linear-gradient(90deg, #007bff, #6f42c1);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: bold;
    }

    .package-card {
        transition: all 0.4s ease;
        transform: translateY(0);
        border: 2px solid transparent;
    }

    .package-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        border-color: #007bff;
    }

    .icon-speed {
        animation: pulse 2s infinite;
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .btn-buy {
        transition: all 0.3s ease;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .btn-buy:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.2);
        background-color: #0056b3 !important;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .package-card {
            margin-bottom: 1.5rem;
        }
        .icon-speed {
            width: 60px;
            height: 60px;
            font-size: 1.2rem;
        }
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<!-- JS Alert Login -->
<script>
function showLoginAlert() {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-warning alert-dismissible fade show fixed-top m-3 animate__animated animate__bounceInDown';
    alertDiv.style.zIndex = '9999';
    alertDiv.innerHTML = `
        🔐 Anda harus login dulu!<br>
        <a href="/login" class="alert-link fw-bold">Klik di sini untuk login</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    setTimeout(() => {
        if (alertDiv.parentNode) alertDiv.remove();
    }, 5000);
}
</script>
@endsection