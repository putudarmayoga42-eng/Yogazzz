@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white text-center py-4">
                    <h3 class="mb-0 fw-bold">✅ Pesanan Berhasil!</h3>
                    <p class="mb-0">Silakan selesaikan pembayaran Anda</p>
                </div>

                <div class="card-body p-4">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-2"></i> 
                        <strong>Penting!</strong> Lakukan pembayaran dalam 1x24 jam, atau pesanan akan dibatalkan.
                    </div>

                    <h5>Detail Pesanan</h5>
                    <ul class="list-group mb-4">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Paket</span>
                            <strong>{{ $package->name }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Harga</span>
                            <strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Metode Pembayaran</span>
                            <strong>
                                @if($payment_method == 'qris')
                                    QRIS
                                @elseif($payment_method == 'bank_transfer')
                                    Transfer Bank
                                @elseif(str_starts_with($payment_method, 'ewallet_'))
                                    {{ ucfirst(str_replace('ewallet_', '', $payment_method)) }}
                                @endif
                            </strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Status</span>
                            <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                        </li>
                    </ul>

                    <!-- Instruksi Pembayaran -->
                    <h5 class="mt-4">📝 Instruksi Pembayaran</h5>
                    @if($payment_method == 'qris')
                        <div class="text-center">
                            <img src="{{ asset('images/qris-iconnet.png') }}" 
                                 class="img-fluid mb-3" 
                                 alt="QRIS" 
                                 style="width: 200px; height: 200px; object-fit: contain;">
                            <p>Scan QR di atas dengan aplikasi pembayaran Anda.</p>
                        </div>
                    @elseif($payment_method == 'bank_transfer')
                        <div class="alert alert-light border">
                            <p><strong>Transfer ke rekening:</strong></p>
                            <ul>
                                <li><strong>BNI:</strong> 0123456789 a.n PT Iconnet Indonesia</li>
                                <li><strong>BRI:</strong> 9876543210 a.n PT Iconnet Indonesia</li>
                            </ul>
                            <p class="mb-0">Konfirmasi via WhatsApp setelah bayar!</p>
                        </div>
                    @else
                        <div class="alert alert-light border">
                            <p><strong>Kirim ke nomor:</strong> <strong>0831-1464-0570</strong></p>
                            <p class="mb-0">Pastikan nominal sesuai!</p>
                        </div>
                    @endif

                    <div class="text-center mt-4">
                        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
                        <a href="https://wa.me/6283114640570?text=Saya%20sudah%20bayar%20pesanan%20{{ $package->name }}" 
                           target="_blank" 
                           class="btn btn-success">
                            <i class="bi bi-whatsapp me-1"></i> Konfirmasi via WA
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection