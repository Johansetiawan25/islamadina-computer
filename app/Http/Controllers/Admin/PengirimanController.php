<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\BiteshipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengirimanController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pesanan::with(['user', 'detailPesanans.produk'])
            ->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_pesanan', 'like', "%{$search}%")
                  ->orWhere('nama_penerima', 'like', "%{$search}%")
                  ->orWhere('no_resi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->status, ['diproses', 'dikirim', 'selesai'])) {
            $query->where('status_pesanan', $request->status);
        }

        $pengirimans = $query->paginate(10)->withQueryString();

        $ringkasan = [
            'perlu_dikirim'  => Pesanan::where('status_pesanan', 'diproses')->count(),
            'sedang_dikirim' => Pesanan::where('status_pesanan', 'dikirim')->count(),
            'selesai'        => Pesanan::where('status_pesanan', 'selesai')->count(),
        ];

        return view('admin.pengiriman.index', compact('pengirimans', 'ringkasan'));
    }

    public function prosesBiteship(Pesanan $pesanan, BiteshipService $biteship): RedirectResponse
    {
        if ($pesanan->biteship_order_id) {
            return back()->with('error', "Order Biteship untuk {$pesanan->kode_pesanan} sudah pernah dibuat.");
        }

        $pesanan->load('detailPesanans.produk');

        $items = $pesanan->detailPesanans->map(function ($detail) {
            return [
                'name'        => $detail->produk->nama_produk ?? 'Produk Komputer',
                'description' => 'Pesanan ISCO',
                'value'       => (int) $detail->harga_satuan,
                'quantity'    => (int) $detail->jumlah,
                'weight'      => max(100, (int) ($detail->produk->berat ?? 500)),
            ];
        })->values()->all();

        $payload = [
            'origin_contact_name'       => config('services.biteship.origin_contact_name'),
            'origin_contact_phone'      => config('services.biteship.origin_contact_phone'),
            'origin_address'            => config('services.biteship.origin_address'),
            'origin_postal_code'        => (int) config('services.biteship.origin_postal_code'),
            'destination_contact_name'  => $pesanan->nama_penerima,
            'destination_contact_phone' => $pesanan->no_hp_penerima,
            'destination_address'       => $pesanan->alamat_pengiriman,
            'destination_postal_code'   => (int) $pesanan->kode_pos,
            'courier_company'           => strtolower(trim($pesanan->kurir)),
            'courier_type'              => strtolower(trim($pesanan->layanan_kurir)),
            'delivery_type'             => 'now',
            'order_note'                => "Kode Pesanan: {$pesanan->kode_pesanan}",
            'items'                     => $items,
        ];

        if (config('services.biteship.origin_area_id')) {
            $payload['origin_area_id'] = config('services.biteship.origin_area_id');
        }

        try {
            $result = $biteship->createOrder($payload);

            $orderId  = $result['id'] ?? null;
            $waybill  = $result['courier']['waybill_id'] ?? null;
            $trackUrl = $result['courier']['link'] ?? null;

            $pesanan->update([
                'biteship_order_id' => $orderId,
                'no_resi'           => $waybill ?: $pesanan->no_resi,
                'tracking_link'     => $trackUrl,
                'status_pesanan'    => 'dikirim',
                'tanggal_kirim'     => $pesanan->tanggal_kirim ?? now(),
            ]);

            $pesan = $waybill
                ? "Resi otomatis Biteship berhasil dibuat: {$waybill}"
                : "Order Biteship dibuat (ID: {$orderId}). Klik Sinkronkan Resi jika nomor resi belum terbit.";

            return back()->with('success', $pesan);
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function sinkronResi(Pesanan $pesanan, BiteshipService $biteship): RedirectResponse
    {
        if (!$pesanan->biteship_order_id) {
            return back()->with('error', 'Pesanan ini belum memiliki Order ID Biteship.');
        }

        try {
            $result   = $biteship->getOrder($pesanan->biteship_order_id);
            $waybill  = $result['courier']['waybill_id'] ?? $pesanan->no_resi;
            $trackUrl = $result['courier']['link'] ?? $pesanan->tracking_link;
            $status   = $result['status'] ?? null;

            $dataUpdate = [
                'no_resi'       => $waybill,
                'tracking_link' => $trackUrl,
            ];

            if ($status === 'delivered') {
                $dataUpdate['status_pesanan'] = 'selesai';
            }

            $pesanan->update($dataUpdate);

            return back()->with('success', "Data resi {$pesanan->kode_pesanan} berhasil disinkronkan dari Biteship.");
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateResi(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $validated = $request->validate([
            'no_resi' => ['required', 'string', 'max:100'],
        ]);

        $pesanan->update([
            'no_resi'        => trim($validated['no_resi']),
            'status_pesanan' => 'dikirim',
            'tanggal_kirim'  => $pesanan->tanggal_kirim ?? now(),
        ]);

        return back()->with('success', "Nomor resi untuk {$pesanan->kode_pesanan} tersimpan dan status diubah ke Dikirim.");
    }

    public function cetakLabel(Pesanan $pesanan): View
    {
        $pesanan->load('detailPesanans.produk');

        return view('admin.pengiriman.label', compact('pesanan'));
    }

    public function tandaiSelesai(Pesanan $pesanan): RedirectResponse
    {
        $pesanan->update([
            'status_pesanan' => 'selesai',
        ]);

        return back()->with('success', "Pesanan {$pesanan->kode_pesanan} ditandai Selesai.");
    }
}