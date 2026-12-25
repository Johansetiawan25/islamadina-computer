<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(): View
    {
        $pesanans = Pesanan::with(['detailPesanans.produk'])
            ->where('user_id', Auth::guard('web')->id())
            ->latest()
            ->paginate(10);

        return view('pesanan.index', compact('pesanans'));
    }

    public function show(Pesanan $pesanan): View
    {
        if ($pesanan->user_id !== Auth::guard('web')->id()) {
            abort(403);
        }

        if ($pesanan->status_pesanan === 'menunggu_pembayaran') {
            app(PaymentController::class)->checkStatus($pesanan);
            $pesanan->refresh();
        }

        $pesanan->load(['detailPesanans.produk', 'pembayaran']);

        return view('pesanan.show', compact('pesanan'));
    }
}