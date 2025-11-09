<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Package;

class OrderController extends Controller
{
    public function create($package_id)
    {
        // Ambil data paket dari database
        $package = Package::findOrFail($package_id);

        return view('order.create', compact('package'));
    }

    public function store(Request $request)
{
    $request->validate([
        'package_id' => 'required|exists:packages,id',
        'payment_method' => 'required|in:qris,bank_transfer,ewallet_dana,ewallet_ovo,ewallet_gopay'
    ]);

    // Ambil data paket
    $package = \App\Models\Package::findOrFail($request->package_id);

    // Simpan ke database
    $order = \App\Models\Order::create([
        'user_id' => auth()->id(),
        'package_id' => $request->package_id,
        'payment_method' => $request->payment_method,  // <-- Ini nilai yang akan dikirim
        'status' => 'pending'
    ]);

    // ⚠️ DEFINISIKAN VARIABEL SEBELUM COMPACT!
    $payment_method = $request->payment_method;

    // Kirim ke view
    return view('order.confirmation', compact('package', 'order', 'payment_method'));
}
}