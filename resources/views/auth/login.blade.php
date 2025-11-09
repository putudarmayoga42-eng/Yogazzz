@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg p-4" style="border-radius: 16px;">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-primary">🔐 Login ke Iconnet</h3>
                <p>Masukkan email dan password Anda</p>
            </div>

            <!-- Form Login -->
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                           id="email" name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Login</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
            </div>
        </div>
    </div>
</div>

<!-- Popup Error (Toast) -->
@if ($errors->any())
<div id="login-error-toast" class="toast-container position-fixed bottom-0 end-0 p-3">
    <div class="toast show animate__animated animate__bounceInUp" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header bg-danger text-white">
            <strong class="me-auto">❌ Login Gagal!</strong>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <strong>Email atau password salah!</strong><br>
            Pastikan Anda memasukkan kredensial yang benar.
        </div>
    </div>
</div>

<script>
    // Auto-hide toast setelah 5 detik
    setTimeout(() => {
        const toast = document.getElementById('login-error-toast');
        if (toast) toast.remove();
    }, 5000);
</script>
@endif

<style>
    .toast {
        box-shadow: 0 8px 24px rgba(220, 53, 69, 0.3);
        border-radius: 12px;
        max-width: 350px;
    }
    .toast-header {
        border-radius: 12px 12px 0 0 !important;
    }
</style>

<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection