@extends('layouts.app')

@section('content')
<div class="text-center py-5 animate__animated animate__fadeIn">
    <h1 class="display-4 fw-bold text-primary">Selamat Datang di Iconnet!</h1>
    <p class="lead mt-3">Internet cepat, stabil, dan harga terjangkau untuk rumah & kantor Anda.</p>
    <p class="mt-4">Cara membeli mudah: Pilih cluster wilayah → Pilih paket → Login → Bayar → Nikmati internet!</p>
    <a href="{{ route('packages.clusters') }}" class="btn btn-success btn-lg mt-4 animate__animated animate__pulse animate__infinite">Lihat Paket Sekarang</a>
</div>

<div class="row mt-5">
    <div class="col-md-4 text-center">
        <img src="{{ asset('images/wifi1.png') }}" 
             class="img-fluid mb-3 pop-on-hover" 
             alt="WiFi"
             style="width: 100px; height: auto;">
        <h5>Internet Stabil</h5>
    </div>
    <div class="col-md-4 text-center">
        <img src="{{ asset('images/wifi2.png') }}" 
             class="img-fluid mb-3 pop-on-hover" 
             alt="Speed"
             style="width: 100px; height: auto;">
        <h5>Kecepatan Tinggi</h5>
    </div>
    <div class="col-md-4 text-center">
        <img src="{{ asset('images/wifi3.png') }}" 
             class="img-fluid mb-3 pop-on-hover" 
             alt="Support"
             style="width: 100px; height: auto;">
        <h5>24/7 Support</h5>
    </div>
</div>

@endsection