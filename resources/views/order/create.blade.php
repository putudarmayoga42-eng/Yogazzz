@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0 fw-bold">💳 Konfirmasi Pembelian</h3>
                    <p class="mb-0">Paket: <strong>{{ $package->name }}</strong> | Harga: <strong>Rp {{ number_format($package->price, 0, ',', '.') }}</strong></p>
                </div>

                <div class="card-body p-4">
                    <!-- Metode Pembayaran Tabs -->
                    <ul class="nav nav-pills mb-4 justify-content-center" id="paymentTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="qris-tab" data-bs-toggle="tab" data-bs-target="#qris" type="button">📱 QRIS</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="bank-tab" data-bs-toggle="tab" data-bs-target="#bank" type="button">🏦 Transfer Bank</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="ewallet-tab" data-bs-toggle="tab" data-bs-target="#ewallet" type="button">💳 E-Wallet</button>
                        </li>
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="paymentTabContent">
                        <!-- QRIS -->
                        <div class="tab-pane fade show active" id="qris" role="tabpanel">
                            <div class="text-center">
                                <div class="bg-light p-3 rounded mb-3 d-inline-block">
                                    <img src="{{ asset('images/qris-iconnet.png') }}" 
                                         id="qrisImage" 
                                         class="img-fluid" 
                                         alt="QRIS Iconnet"
                                         style="width: 200px; height: 200px; object-fit: contain;">
                                </div>
                                <p class="text-muted">Scan QR di atas dengan aplikasi pembayaran Anda</p>
                                <p class="fw-bold text-success">Total: Rp {{ number_format($package->price, 0, ',', '.') }}</p>
                            </div>
                        </div>

                        <!-- Transfer Bank -->
                        <div class="tab-pane fade" id="bank" role="tabpanel">
    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card bank-card h-100">
                <div class="card-body text-center">
                    <!-- 🚫 GAMBAR DIHAPUS -->
                    <p class="fw-bold mb-1">BNI</p>
                    <p class="mb-1">No. Rekening</p>
                    <p class="fw-bold">0123456789</p>
                    <p class="text-muted small">a.n PT Iconnet Indonesia</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card bank-card h-100">
                <div class="card-body text-center">
                    <!-- 🚫 GAMBAR DIHAPUS -->
                    <p class="fw-bold mb-1">BRI</p>
                    <p class="mb-1">No. Rekening</p>
                    <p class="fw-bold">9876543210</p>
                    <p class="text-muted small">a.n PT Iconnet Indonesia</p>
                </div>
            </div>
        </div>
    </div>
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i> Lakukan transfer sesuai nominal. Konfirmasi via WhatsApp setelah bayar.
    </div>
</div>

                        <!-- E-Wallet -->
                        <div class="tab-pane fade" id="ewallet" role="tabpanel">
                            <div class="d-flex justify-content-center gap-4 flex-wrap">
                                <div class="text-center ewallet-option" data-method="dana">
                                    <div class="icon-circle bg-success text-white rounded-circle mx-auto mb-2">
                                        <i class="bi bi-wallet2 fs-3"></i>
                                    </div>
                                    <p class="fw-bold">DANA</p>
                                    <p class="text-muted small">0831-1464-0570</p>
                                </div>
                                <div class="text-center ewallet-option" data-method="ovo">
                                    <div class="icon-circle bg-warning text-white rounded-circle mx-auto mb-2">
                                        <i class="bi bi-wallet2 fs-3"></i>
                                    </div>
                                    <p class="fw-bold">OVO</p>
                                    <p class="text-muted small">0831-1464-0570</p>
                                </div>
                                <div class="text-center ewallet-option" data-method="gopay">
                                    <div class="icon-circle bg-danger text-white rounded-circle mx-auto mb-2">
                                        <i class="bi bi-wallet2 fs-3"></i>
                                    </div>
                                    <p class="fw-bold">GoPay</p>
                                    <p class="text-muted small">0831-1464-0570</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Hidden -->
                    <form method="POST" action="{{ route('order.store') }}" id="paymentForm">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $package->id }}">
                        <input type="hidden" name="payment_method" id="selectedPaymentMethod" value="qris">

                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg px-5 py-2 fw-bold">
                                ✅ Bayar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bank-card {
    transition: all 0.3s ease;
    border: 2px solid #e9ecef;
}
.bank-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    border-color: #007bff;
}

.ewallet-option {
    cursor: pointer;
    padding: 15px;
    transition: all 0.2s ease;
}
.ewallet-option:hover {
    transform: scale(1.05);
}
.ewallet-option.active {
    background: #f0f8ff;
    border-radius: 12px;
}

.icon-circle {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .nav-pills .nav-link {
        font-size: 0.85rem;
        padding: 8px 12px;
    }
    .ewallet-option {
        flex: 0 0 48%;
    }
}
</style>

<script>
// Handle E-Wallet Selection
document.querySelectorAll('.ewallet-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.ewallet-option').forEach(el => el.classList.remove('active'));
        this.classList.add('active');
        const method = this.getAttribute('data-method');
        document.getElementById('selectedPaymentMethod').value = 'ewallet_' + method;
    });
});

// Handle Tab Changes
document.querySelectorAll('[data-bs-toggle="tab"]').forEach(tab => {
    tab.addEventListener('shown.bs.tab', function (e) {
        const target = e.target.getAttribute('data-bs-target');
        if (target === '#qris') {
            document.getElementById('selectedPaymentMethod').value = 'qris';
        } else if (target === '#bank') {
            document.getElementById('selectedPaymentMethod').value = 'bank_transfer';
        } else if (target === '#ewallet') {
            // Keep last selected e-wallet or default to dana
            if (!document.getElementById('selectedPaymentMethod').value.includes('ewallet')) {
                document.getElementById('selectedPaymentMethod').value = 'ewallet_dana';
            }
        }
    });
});

// Auto-select first e-wallet on load
document.addEventListener('DOMContentLoaded', function() {
    const firstEwallet = document.querySelector('.ewallet-option');
    if (firstEwallet) {
        firstEwallet.classList.add('active');
    }
});
</script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endsection