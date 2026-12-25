<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->siapkanDataLaporan($request);

        return view('admin.laporan.index', $data);
    }

    public function cetak(Request $request): View
    {
        $data = $this->siapkanDataLaporan($request);

        return view('admin.laporan.cetak', $data);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $data = $this->siapkanDataLaporan($request);
        $namaFile = "laporan-penjualan-isco-{$data['mulai']}-sd-{$data['selesai']}.csv";

        return response()->streamDownload(function () use ($data) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            // Header CSV (parameter escape '' mencegah warning deprecated di PHP 8.5)
            fputcsv($handle, [
                'No',
                'Kode Pesanan',
                'Tanggal',
                'Pelanggan',
                'Penerima',
                'Rincian Produk',
                'Status',
                'Kurir',
                'Subtotal Produk (Rp)',
                'Ongkir (Rp)',
                'Total Belanja (Rp)',
            ], ',', '"', '');

            foreach ($data['laporans'] as $index => $pesanan) {
                $rincianProduk = $pesanan->detailPesanans
                    ->map(fn($detail) => ($detail->produk?->nama_produk ?? 'Produk tidak tersedia') . ' (' . $detail->jumlah . 'x)')
                    ->implode('; ');

                $subtotalProduk = (int) $pesanan->detailPesanans->sum('subtotal');
                $ongkir = (int) ($pesanan->ongkir ?? 0);
                $kurir = $pesanan->kurir ? strtoupper($pesanan->kurir) : '-';

                fputcsv($handle, [
                    $index + 1,
                    $pesanan->kode_pesanan,
                    $pesanan->created_at?->format('Y-m-d H:i:s') ?? '-',
                    $pesanan->user?->name ?? $pesanan->nama_penerima,
                    $pesanan->nama_penerima,
                    $rincianProduk,
                    strtoupper(str_replace('_', ' ', $pesanan->status_pesanan ?? '-')),
                    $kurir,
                    $subtotalProduk,
                    $ongkir,
                    (int) $pesanan->total_harga,
                ], ',', '"', '');
            }

            fputcsv($handle, [
                '',
                '',
                '',
                '',
                '',
                '',
                '',
                'TOTAL',
                $data['totalSubtotalProduk'],
                $data['totalOngkir'],
                $data['totalPendapatan'],
            ], ',', '"', '');

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function siapkanDataLaporan(Request $request): array
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'status' => ['nullable', 'in:dibayar,selesai,dikirim,diproses,menunggu_pembayaran,semua'],
        ], [
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
        ]);

        $mulai = $validated['tanggal_mulai'] ?? now()->startOfMonth()->toDateString();
        $selesai = $validated['tanggal_selesai'] ?? now()->toDateString();
        $status = $validated['status'] ?? 'dibayar';

        $query = Pesanan::with(['user', 'detailPesanans.produk'])
            ->whereBetween('created_at', [
                Carbon::parse($mulai)->startOfDay(),
                Carbon::parse($selesai)->endOfDay(),
            ]);

        if ($status === 'dibayar') {
            $query->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai']);
        } elseif ($status !== 'semua') {
            $query->where('status_pesanan', $status);
        }

        $laporans = $query->latest()->get();

        $totalTransaksi = $laporans->count();
        $totalUnit = (int) $laporans->sum(
            fn(Pesanan $p) => $p->detailPesanans->sum('jumlah')
        );
        $totalSubtotalProduk = (int) $laporans->sum(
            fn(Pesanan $p) => $p->detailPesanans->sum('subtotal')
        );
        $totalOngkir = (int) $laporans->sum(
            fn(Pesanan $p) => (int) ($p->ongkir ?? 0)
        );
        $totalPendapatan = (int) $laporans->sum('total_harga');

        return compact(
            'laporans',
            'mulai',
            'selesai',
            'status',
            'totalTransaksi',
            'totalUnit',
            'totalSubtotalProduk',
            'totalOngkir',
            'totalPendapatan'
        );
    }
}
