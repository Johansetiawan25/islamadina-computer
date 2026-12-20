@extends('layouts.app')

@section('title', 'Riwayat Pesanan - ISCO · Islamadinah Computer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
        <h1 class="text-2xl font-extrabold text-[#162B49]">Riwayat Pesanan</h1>
        <a href="{{ route('home') }}" class="text-sm font-semibold text-[#162B49] hover:text-[#F59E0B] transition">
            &larr; Kembali ke Katalog
        </a>
    </div>

    @if($pesanans->isEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
            <p class="text-slate-600 text-sm mb-5">Kamu belum memiliki riwayat pesanan.</p>
            <a href="{{ route('home') }}"
               class="inline-block px-6 py-3 rounded-xl bg-[#162B49] hover:bg-slate-800 text-white text-sm font-bold transition">
                Mulai Belanja
            </a>
        </div>
    @else
        <div class="space-y-4">
            @foreach($pesanans as $pesanan)
                @php
                    $produkPertama = $pesanan->detailPesanans->first()?->produk;
                    $totalItem = $pesanan->detailPesanans->sum('jumlah');
                    $statusLower = strtolower($pesanan->status_pesanan ?? '');
                    $badgeClass = match (true) {
                        str_contains($statusLower, 'selesai') => 'bg-[#DCFCE7] text-[#166534]',
                        str_contains($statusLower, 'batal') || str_contains($statusLower, 'gagal') => 'bg-red-100 text-red-700',
                        str_contains($statusLower, 'kirim') || str_contains($statusLower, 'proses') => 'bg-blue-100 text-blue-700',
                        default => 'bg-amber-100 text-amber-800',
                    };
                @endphp

                <div class="bg-white border border-slate-200 rounded-2xl p-5 hover:border-slate-300 transition">
                    {{-- Header Kartu --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 mb-4 border-b border-slate-100">
                        <div class="flex flex-wrap items-center gap-3 text-xs">
                            <span class="font-extrabold text-[#162B49]">{{ $pesanan->kode_pesanan }}</span>
                            <span class="text-slate-400">&middot;</span>
                            <span class="text-slate-500">{{ $pesanan->created_at?->format('d M Y, H:i') }}</span>
                        </div>
                        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wide {{ $badgeClass }}">
                            {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                        </span>
                    </div>

                    {{-- Isi Ringkas Pesanan --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4 min-w-0">
                            <div class="w-16 h-16 rounded-xl overflow-hidden bg-[#F8FAFC] border border-slate-100 shrink-0">
                                @if($produkPertama?->foto_produk)
                                    <img src="{{ asset('storage/' . $produkPertama->foto_produk) }}"
                                         alt="{{ $produkPertama->nama_produk }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">
                                        Produk
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0">
                                <h3 class="font-bold text-sm text-[#162B49] truncate">
                                    {{ $produkPertama?->nama_produk ?? 'Produk tidak tersedia' }}
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $totalItem }} barang
                                    @if($pesanan->detailPesanans->count() > 1)
                                        (+{{ $pesanan->detailPesanans->count() - 1 }} produk lainnya)
                                    @endif
                                </p>
                                @if($pesanan->kurir)
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        Kurir: {{ strtoupper($pesanan->kurir) }}
                                        @if($pesanan->layanan_kurir) ({{ $pesanan->layanan_kurir }}) @endif
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0">
                            <div class="sm:text-right">
                                <p class="text-[11px] text-slate-400">Total Belanja</p>
                                <p class="text-base font-extrabold text-[#162B49]">
                                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('pesanan.show', $pesanan) }}"
                               class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] text-xs font-bold transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $pesanans->links() }}
        </div>
    @endif
</div>
@endsection