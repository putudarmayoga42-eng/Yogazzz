@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center">
        <h1 class="display-4 fw-bold text-success">🎉 Selamat Datang, {{ Auth::user()->name }}!</h1>
        <p class="lead">Anda sudah berhasil login. Silakan pilih paket di menu atas.</p>
        <a href="{{ route('packages.clusters') }}" class="btn btn-primary mt-3">Pilih Paket Sekarang</a>
    </div>
</div>
@endsection