<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use App\Services\BiteshipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private function formatItemsForBiteship($cartItems): array
    {
        return $cartItems->map(function ($item) {
            return [
                'name'     => Str::limit($item->product->nama_produk, 45, ''),
                'value'    => (int) $item->product->harga,
                'quantity' => (int) $item->quantity,
                'weight'   => max(1, (int) ($item->product->berat ?? 1000)),
                'category' => 'electronic',
            ];
        })->values()->all();
    }

    public function index(): View|RedirectResponse
    {
        $items = Cart::with('product')
            ->where('user_id', Auth::guard('web')->id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanjamu masih kosong.');
        }

        $subtotal = $items->sum(fn ($item) => $item->product->harga * $item->quantity);
        $totalBerat = $items->sum(fn ($item) => ($item->product->berat ?? 1000) * $item->quantity);

        return view('checkout.index', compact('items', 'subtotal', 'totalBerat'));
    }

    public function cariArea(Request $request, BiteshipService $biteship): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:3', 'max:100'],
        ]);

        $areas = $biteship->searchAreas($validated['q']);

        $hasil = collect($areas)->map(fn ($area) => [
            'id'          => $area['id'],
            'name'        => $area['name'],
            'postal_code' => (string) ($area['postal_code'] ?? ''),
        ])->values();

        return response()->json(['data' => $hasil]);
    }

    public function cekOngkir(Request $request, BiteshipService $biteship): JsonResponse
    {
        $validated = $request->validate([
            'destination_area_id' => ['required', 'string', 'max:100'],
        ]);

        $items = Cart::with('product')
            ->where('user_id', Auth::guard('web')->id())
            ->get();

        if ($items->isEmpty()) {
            return response()->json(['message' => 'Keranjang belanjamu masih kosong.'], 422);
        }

        $rates = $biteship->getRatesByAreaId(
            $validated['destination_area_id'],
            $this->formatItemsForBiteship($items)
        );

        if (empty($rates)) {
            return response()->json([
                'message' => 'Tarif pengiriman tidak ditemukan untuk area tersebut.',
            ], 404);
        }

        $opsi = collect($rates)->map(fn ($rate) => [
            'kode'         => $rate['courier_code'] . '|' . $rate['courier_service_code'],
            'kurir'        => $rate['courier_code'],
            'nama_kurir'   => $rate['courier_name'],
            'layanan'      => $rate['courier_service_name'],
            'kode_layanan' => $rate['courier_service_code'],
            'estimasi'     => $rate['duration'] ?? '-',
            'ongkir'       => (int) $rate['price'],
        ])->values();

        return response()->json(['data' => $opsi]);
    }

    public function store(Request $request, BiteshipService $biteship): RedirectResponse
    {
        $validated = $request->validate([
            'nama_penerima'       => ['required', 'string', 'max:255'],
            'no_hp_penerima'      => ['required', 'string', 'max:20'],
            'alamat_pengiriman'   => ['required', 'string', 'max:500'],
            'kode_pos'            => ['required', 'digits:5'],
            'destination_area_id' => ['required', 'string', 'max:100'],
            'kurir_pilihan'       => ['required', 'string'],
        ]);

        $items = Cart::with('product')
            ->where('user_id', Auth::guard('web')->id())
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanjamu masih kosong.');
        }

        // Cek stok semua item sebelum transaksi
        foreach ($items as $item) {
            if (!$item->product || $item->product->stok < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', 'Stok ' . ($item->product->nama_produk ?? 'produk') . ' tidak mencukupi.');
            }
        }

        // Verifikasi ulang tarif ongkir langsung ke Biteship menggunakan area_id
        [$courierCode, $serviceCode] = array_pad(explode('|', $validated['kurir_pilihan'], 2), 2, null);

        $rates = $biteship->getRatesByAreaId(
            $validated['destination_area_id'],
            $this->formatItemsForBiteship($items)
        );

        $tarifTerverifikasi = collect($rates)->first(
            fn ($rate) => $rate['courier_code'] === $courierCode
                && $rate['courier_service_code'] === $serviceCode
        );

        if (!$tarifTerverifikasi) {
            return back()->withInput()
                ->with('error', 'Layanan kurir yang dipilih tidak valid atau gagal diverifikasi. Silakan pilih ulang kecamatan dan cek ongkir.');
        }

        $subtotal   = $items->sum(fn ($item) => $item->product->harga * $item->quantity);
        $ongkir     = (int) $tarifTerverifikasi['price'];
        $totalHarga = $subtotal + $ongkir;

        $pesanan = DB::transaction(function () use ($items, $validated, $tarifTerverifikasi, $ongkir, $totalHarga) {
            $kodePesanan = 'ISCO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $pesanan = Pesanan::create([
                'kode_pesanan'      => $kodePesanan,
                'user_id'           => Auth::guard('web')->id(),
                'nama_penerima'     => $validated['nama_penerima'],
                'no_hp_penerima'    => $validated['no_hp_penerima'],
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
                'kode_pos'          => $validated['kode_pos'],
                'kurir'             => strtolower(trim($tarifTerverifikasi['courier_code'])),
                'layanan_kurir'     => strtolower(trim($tarifTerverifikasi['courier_service_code'])),
                'ongkir'            => $ongkir,
                'total_harga'       => $totalHarga,
                'status_pesanan'    => 'menunggu_pembayaran',
            ]);

            foreach ($items as $item) {
                DetailPesanan::create([
                    'pesanan_id'   => $pesanan->id,
                    'produk_id'    => $item->product->id,
                    'jumlah'       => $item->quantity,
                    'harga_satuan' => $item->product->harga,
                    'subtotal'     => $item->product->harga * $item->quantity,
                ]);

                $item->product->decrement('stok', $item->quantity);
            }

            Cart::where('user_id', Auth::guard('web')->id())->delete();

            return $pesanan;
        });

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Pesanan berhasil dibuat! Kode pesanan: ' . $pesanan->kode_pesanan);
    }
}