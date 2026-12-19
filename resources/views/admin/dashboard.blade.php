@extends('layouts.admin')

@section('title', 'Dashboard Admin - ISCO · Islamadinah Computer')
@section('breadcrumb', 'Dashboard')

@section('content')
@php
    $bulanIni = now()->translatedFormat('F Y');

    $totalPenjualan = \App\Models\Pesanan::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->sum('total_harga');

    $pesananDibayar = \App\Models\Pesanan::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->count();
    $pesananSelesai = \App\Models\Pesanan::where('status_pesanan', 'selesai')->count();
    $menungguBayar = \App\Models\Pesanan::where('status_pesanan', 'menunggu_pembayaran')->count();

    $produkTerjual = \App\Models\DetailPesanan::whereHas('pesanan', function ($q) {
        $q->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year);
    })->sum('jumlah');

    // Data grafik 7 hari terakhir
    $grafikHarian = collect();
    for ($i = 6; $i >= 0; $i--) {
        $tgl = now()->subDays($i);
        $total = \App\Models\Pesanan::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])
            ->whereDate('created_at', $tgl->toDateString())
            ->sum('total_harga');
        $grafikHarian->push([
            'label' => $tgl->translatedFormat('d M'),
            'total' => (int) $total,
            'is_today' => $i === 0,
        ]);
    }
    $maxGrafik = max(1, (int) $grafikHarian->max('total'));

    // Top 3 produk terlaris
    $produkTerlaris = \App\Models\DetailPesanan::selectRaw('produk_id, SUM(jumlah) as total_terjual')
        ->whereHas('pesanan', fn ($q) => $q->whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai']))
        ->with('produk')
        ->groupBy('produk_id')
        ->orderByDesc('total_terjual')
        ->take(3)
        ->get();

    // Pesanan terbaru
    $pesananTerbaru = \App\Models\Pesanan::with('user')->latest()->take(5)->get();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#162B49]">Ringkasan toko</h1>
        <p class="text-xs text-slate-500 mt-1">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}. Berikut perkembangan tokomu hari ini.</p>
    </div>
    <div class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs font-bold text-[#162B49] w-fit">
        {{ $bulanIni }}
    </div>
</div>

{{-- 4 Kartu KPI --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Total penjualan</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        <p class="text-[10px] text-slate-400 mt-2">Transaksi dibayar &middot; {{ $bulanIni }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Pesanan dibayar</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">{{ $pesananDibayar }}</p>
        <p class="text-[10px] text-slate-400 mt-2">{{ $pesananSelesai }} pesanan telah selesai</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Menunggu bayar</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">{{ $menungguBayar }}</p>
        <p class="text-[10px] text-slate-400 mt-2">Perlu dipantau</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Produk terjual</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">{{ $produkTerjual }}</p>
        <p class="text-[10px] text-slate-400 mt-2">Unit terjual &middot; {{ $bulanIni }}</p>
    </div>
</div>

{{-- Grafik 7 Hari & Produk Terlaris --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-sm font-extrabold text-[#162B49]">Penjualan 7 hari terakhir</h2>
        <p class="text-[10px] text-slate-400 mt-0.5 mb-6">
            {{ now()->subDays(6)->translatedFormat('d M') }} &ndash; {{ now()->translatedFormat('d M Y') }} &middot; dalam rupiah
        </p>

        <div class="h-44 flex items-end justify-between gap-3 px-2 border-b border-slate-100 pb-2">
            @foreach($grafikHarian as $bar)
                @php
                    $tinggi = $bar['total'] > 0 ? max(10, round(($bar['total'] / $maxGrafik) * 100)) : 4;
                @endphp
                <div class="flex-1 flex flex-col items-center justify-end h-full group" title="Rp{{ number_format($bar['total'], 0, ',', '.') }}">
                    <div class="w-full max-w-[38px] rounded-t-lg transition {{ $bar['is_today'] ? 'bg-[#F59E0B]' : ($bar['total'] > 0 ? 'bg-[#162B49]' : 'bg-slate-200') }}"
                         style="height: {{ $tinggi }}%"></div>
                </div>
            @endforeach
        </div>
        <div class="flex items-center justify-between gap-3 px-2 mt-2 text-[10px] text-slate-400">
            @foreach($grafikHarian as $bar)
                <span class="flex-1 text-center">{{ $bar['label'] }}</span>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-sm font-extrabold text-[#162B49] mb-5">Produk terlaris</h2>

        <div class="space-y-4">
            @forelse($produkTerlaris as $idx => $item)
                <div class="flex items-start gap-3">
                    <span class="text-sm font-extrabold text-slate-300 w-6">0{{ $idx + 1 }}</span>
                    <div>
                        <p class="text-xs font-bold text-[#162B49]">{{ $item->produk->nama_produk ?? 'Produk dihapus' }}</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $item->total_terjual }} unit terjual</p>
                    </div>
                </div>
            @empty
                <div class="py-8 text-center">
                    <p class="text-xs text-slate-400">Belum ada data penjualan produk.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Pesanan Terbaru --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-extrabold text-[#162B49]">Pesanan terbaru</h2>
        @if(\Illuminate\Support\Facades\Route::has('admin.pesanan.index'))
            <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-bold text-[#162B49] hover:text-[#F59E0B]">
                Lihat semua &rarr;
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="text-slate-400 border-b border-slate-100">
                    <th class="py-3 pr-4 font-semibold">No. pesanan</th>
                    <th class="py-3 px-4 font-semibold">Pelanggan</th>
                    <th class="py-3 px-4 font-semibold">Total</th>
                    <th class="py-3 pl-4 font-semibold text-right">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pesananTerbaru as $pesanan)
                    @php
                        $badgeClass = match($pesanan->status_pesanan) {
                            'menunggu_pembayaran' => 'bg-[#FEF3C7] text-[#92400E]',
                            'diproses', 'selesai' => 'bg-[#DCFCE7] text-[#166534]',
                            'dikirim' => 'bg-blue-100 text-blue-800',
                            default => 'bg-red-100 text-red-700',
                        };
                        $badgeLabel = match($pesanan->status_pesanan) {
                            'menunggu_pembayaran' => 'Menunggu bayar',
                            'diproses' => 'Dibayar',
                            'dikirim' => 'Dikirim',
                            'selesai' => 'Selesai',
                            default => 'Dibatalkan',
                        };
                    @endphp
                    <tr>
                        <td class="py-3.5 pr-4 font-extrabold text-[#162B49]">{{ $pesanan->kode_pesanan }}</td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $pesanan->nama_penerima ?? $pesanan->user->name ?? '-' }}</td>
                        <td class="py-3.5 px-4 font-bold text-[#162B49]">Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td class="py-3.5 pl-4 text-right">
                            <span class="inline-block px-4 py-1 rounded-lg text-[10px] font-bold {{ $badgeClass }}">
                                {{ $badgeLabel }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-10 text-center text-slate-400">
                            Belum ada pesanan masuk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection