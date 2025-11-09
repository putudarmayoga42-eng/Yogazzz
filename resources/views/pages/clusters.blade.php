@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="display-4 fw-bold text-gradient animate__animated animate__fadeInDown">🌐 Pilih Wilayah Anda</h1>
        <p class="lead text-muted animate__animated animate__fadeInUp">Temukan paket internet terbaik sesuai lokasi Anda</p>
    </div>

    <!-- Grid Cluster -->
    <div class="row justify-content-center g-4">
        @php
            $clusters = [
                'Bali',
                'Nusa Tenggara Barat',
                'Nusa Tenggara Timur',
                'Jawa',
                'Kalimantan',
            ];
        @endphp

        @foreach($clusters as $cluster)
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('packages.show', ['cluster' => $cluster]) }}" 
               class="text-decoration-none d-block cluster-link"
               data-cluster="{{ $cluster }}">
                <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden position-relative card-hover-effect">
                    <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="icon-circle bg-primary text-white rounded-circle mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="bi bi-wifi fs-4"></i>
                        </div>
                        <h5 class="card-title fw-bold">{{ $cluster }}</h5>
                        <p class="text-muted small mt-2">Klik untuk lihat paket</p>
                    </div>
                    <!-- Animasi garis bawah -->
                    <div class="position-absolute bottom-0 start-0 end-0 h-1 bg-gradient-to-r from-primary to-success opacity-0 transition-all duration-300"></div>
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <!-- Google Maps Button -->
    <div class="text-center mt-5">
        <h5 class="mb-3">📍 Butuh bantuan lokasi?</h5>
        <a href="https://www.google.com/maps?q=Iconnet+Indonesia" 
           target="_blank" 
           class="btn btn-outline-dark btn-lg px-4 animate__animated animate__pulse animate__infinite animate__slow">
            🗺️ Lihat Lokasi di Google Maps
        </a>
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

    .card-hover-effect {
        transition: all 0.3s ease;
        transform: translateY(0);
    }

    .card-hover-effect:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        border: 2px solid #007bff;
    }

    .card-hover-effect:hover .bg-gradient-to-r {
        opacity: 1;
    }

    .icon-circle {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .bg-gradient-to-r {
        background: linear-gradient(to right, #007bff, #6f42c1);
    }

    .transition-all {
        transition: all 0.3s ease;
    }

    .duration-300 {
        transition-duration: 300ms;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .card {
            margin-bottom: 1rem;
        }
        .icon-circle {
            width: 50px;
            height: 50px;
        }
    }
</style>

<!-- Bootstrap Icons (untuk ikon WiFi) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection