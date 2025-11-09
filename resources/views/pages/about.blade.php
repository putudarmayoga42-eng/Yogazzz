@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Hero Section -->
    <div class="row align-items-center mb-5">
        <div class="col-lg-6 order-2 order-lg-1">
            <h1 class="display-4 fw-bold text-gradient">🌐 Tentang Iconnet</h1>
            <p class="lead mt-3">Penyedia internet fiber tercepat dan paling stabil sejak 2015. Dikelola oleh PLN, kami menjamin koneksi tanpa gangguan untuk rumah dan bisnis Anda.</p>
            <a href="{{ route('packages.clusters') }}" class="btn btn-primary btn-lg mt-3 animate__animated animate__pulse animate__infinite animate__slow">
                🚀 Lihat Paket Sekarang
            </a>
        </div>
        <div class="col-lg-6 order-1 order-lg-2 text-center">
            <img src="{{ asset('images/about.png') }}" 
                 class="img-fluid rounded shadow-lg" 
                 alt="PLN Iconnet"
                 style="max-width: 100%; height: auto; border: 5px solid #fff; box-shadow: 0 8px 24px rgba(0,0,0,0.1);">
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="row justify-content-center g-4 my-5">
        <div class="col-md-4 text-center">
            <div class="card h-100 shadow-sm border-0 rounded-4 p-4 card-hover-effect">
                <div class="icon-circle bg-primary text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-lightning-fill fs-4"></i>
                </div>
                <h5>⚡ Kecepatan Tinggi</h5>
                <p class="text-muted small">Hingga 100 Mbps — streaming, gaming, WFH tanpa lag!</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="card h-100 shadow-sm border-0 rounded-4 p-4 card-hover-effect">
                <div class="icon-circle bg-success text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-shield-check fs-4"></i>
                </div>
                <h5>🛡️ Stabil & Aman</h5>
                <p class="text-muted small">Jaringan fiber optic PLN — tidak terganggu cuaca atau interferensi.</p>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <div class="card h-100 shadow-sm border-0 rounded-4 p-4 card-hover-effect">
                <div class="icon-circle bg-info text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-headset fs-4"></i>
                </div>
                <h5>📞 Support 24/7</h5>
                <p class="text-muted small">Tim teknisi siap bantu kapan saja — via chat, call, atau kunjungan.</p>
            </div>
        </div>
    </div>

    <!-- Testimonials -->
    <div class="bg-light rounded-4 p-4 mt-5">
        <h3 class="text-center mb-4">💬 Ulasan Pelanggan</h3>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <blockquote class="blockquote">
                            <p>"Internet stabil, CS ramah, pasang cepat! Gak nyesel pindah ke Iconnet."</p>
                            <footer class="blockquote-footer">Budi Santoso, Jakarta Selatan</footer>
                        </blockquote>
                    </div>
                </div>
                <div class="card border-0 shadow-sm mt-3">
                    <div class="card-body">
                        <blockquote class="blockquote">
                            <p>"Saya pakai untuk bisnis online — bandwidth besar & uptime 99.9%. Recommended!"</p>
                            <footer class="blockquote-footer">Rina Wijaya, Bandung Utara</footer>
                        </blockquote>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Footer -->
    <div class="text-center mt-5">
        <h4>💡 Masih ragu?</h4>
        <p class="mb-4">Hubungi CS kami: <strong>+62 831-1464-0570</strong> atau email <strong>cs@iconnet.id</strong></p>
        <a href="{{ route('packages.clusters') }}" class="btn btn-success btn-lg px-5">
            🌐 Pilih Wilayah & Lihat Paket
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
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        border: 2px solid #007bff;
    }

    .icon-circle {
        animation: pulse 2s infinite;
        box-shadow: 0 4px 12px rgba(0,123,255,0.3);
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .card {
            margin-bottom: 1rem;
        }
        .icon-circle {
            width: 60px;
            height: 60px;
        }
    }
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection