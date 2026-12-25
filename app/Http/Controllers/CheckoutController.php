<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private function opsiKurir(): array
    {
        return [
            'jne_reg' => ['kurir' => 'jne', 'layanan' => 'REG (2-3 hari)', 'ongkir' => 15000],
            'jnt_ez'  => ['kurir' => 'jnt', 'layanan' => 'EZ (2-3 hari)', 'ongkir' => 18000],
            'sicepat_reg' => ['kurir' => 'sicepat', 'layanan' => 'REG (2-3 hari)', 'ongkir' => 16000],
        ];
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
        $totalBerat = $items->sum(fn ($item) => ($item->product->berat ?? 0) * $item->quantity);
        $opsiKurir = $this->opsiKurir();

        return view('checkout.index', compact('items', 'subtotal', 'totalBerat', 'opsiKurir'));
    }

    public function store(Request $request): RedirectResponse
    {
        $opsiKurir = $this->opsiKurir();

        $validated = $request->validate([
            'nama_penerima'     => ['required', 'string', 'max:255'],
            'no_hp_penerima'    => ['required', 'string', 'max:20'],
            'alamat_pengiriman' => ['required', 'string', 'max:500'],
            'kode_pos'          => ['required', 'string', 'max:10'],
            'kurir_pilihan'     => ['required', 'in:' . implode(',', array_keys($opsiKurir))],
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

        $dipilih = $opsiKurir[$validated['kurir_pilihan']];
        $subtotal = $items->sum(fn ($item) => $item->product->harga * $item->quantity);
        $ongkir = $dipilih['ongkir'];
        $totalHarga = $subtotal + $ongkir;

        $pesanan = DB::transaction(function () use ($items, $validated, $dipilih, $ongkir, $totalHarga) {
            $kodePesanan = 'ISCO-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

            $pesanan = Pesanan::create([
                'kode_pesanan'      => $kodePesanan,
                'user_id'           => Auth::guard('web')->id(),
                'nama_penerima'     => $validated['nama_penerima'],
                'no_hp_penerima'    => $validated['no_hp_penerima'],
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
                'kode_pos'          => $validated['kode_pos'],
                'kurir'             => $dipilih['kurir'],
                'layanan_kurir'     => $dipilih['layanan'],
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