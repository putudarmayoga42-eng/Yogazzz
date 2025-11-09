@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg p-4" style="width: 100%; max-width: 500px; border-radius: 20px; background: white;">
        <div class="text-center mb-4">
            <div class="icon-circle bg-primary text-white rounded-circle mx-auto mb-3" style="width: 70px; height: 70px;">
                <i class="bi bi-person-plus fs-2"></i>
            </div>
            <h3 class="fw-bold text-primary">Buat Akun Iconnet</h3>
            <p class="text-muted">Daftar sekarang, nikmati internet terbaik!</p>
        </div>

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" required>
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
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" 
                       id="password_confirmation" name="password_confirmation" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                 Daftar Sekarang
            </button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-0">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
        </div>
    </div>
</div>

<!-- Popup Sukses (Muncul setelah register berhasil) -->
@if (session('status'))
<div id="register-success-popup" class="popup-overlay">
    <div class="popup-content animate__animated animate__zoomIn">
        <div class="icon-circle bg-success text-white rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
            <i class="bi bi-check2-all fs-1"></i>
        </div>
        <h4 class="fw-bold text-success">🎉 Pendaftaran Berhasil!</h4>
        <p class="text-muted mt-2">Akun Anda sudah dibuat. Silakan cek email untuk verifikasi (jika diaktifkan).</p>
        <button class="btn btn-primary mt-3" onclick="closePopup()">Lanjut ke Login</button>
    </div>
</div>

<script>
function closePopup() {
    document.getElementById('register-success-popup').remove();
    window.location.href = "{{ route('login') }}";
}
// Auto-redirect setelah 5 detik
setTimeout(closePopup, 5000);
</script>

<style>
.popup-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.popup-content {
    background: white;
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    max-width: 400px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.icon-circle {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}
</style>
@endif

<!-- Custom Styling -->
<style>
.min-vh-100 {
    min-height: 100vh;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.25rem rgba(0,123,255,0.25);
}

.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Bootstrap Icons */
</style>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<!-- Animate.css -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
@endsection