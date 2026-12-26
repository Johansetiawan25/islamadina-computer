<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PesananController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pesanan::with(['user', 'detailPesanans.produk'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhere('nama_penerima', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pesanan', $request->status);
        }

        $pesanans = $query->paginate(10)->withQueryString();

        $ringkasan = [
            'semua'               => Pesanan::count(),
            'menunggu_pembayaran' => Pesanan::where('status_pesanan', 'menunggu_pembayaran')->count(),
            'diproses'            => Pesanan::where('status_pesanan', 'diproses')->count(),
            'dikirim'             => Pesanan::where('status_pesanan', 'dikirim')->count(),
            'selesai'             => Pesanan::where('status_pesanan', 'selesai')->count(),
        ];

        return view('admin.pesanan.index', compact('pesanans', 'ringkasan'));
    }

    public function show(Pesanan $pesanan): View
    {
        $pesanan->load(['user', 'detailPesanans.produk']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'status_pesanan' => ['required', 'in:menunggu_pembayaran,diproses,dikirim,selesai,dibatalkan'],
        ]);

        $pesanan->update([
            'status_pesanan' => $validated['status_pesanan'],
        ]);

        return back()->with('success', "Status pesanan {$pesanan->kode_pesanan} berhasil diperbarui.");
    }
}