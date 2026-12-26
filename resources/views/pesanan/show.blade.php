@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - ISCO · Islamadinah Computer')

@section('content')
@php
    $statusLower = strtolower($pesanan->status_pesanan ?? '');
    $badgeClass = match (true) {
        str_contains($statusLower, 'selesai') => 'bg-[#DCFCE7] text-[#166534]',
        str_contains($statusLower, 'batal') || str_contains($statusLower, 'gagal') => 'bg-red-100 text-red-700',
        str_contains($statusLower, 'kirim') || str_contains($statusLower, 'proses') => 'bg-blue-100 text-blue-700',
        default => 'bg-amber-100 text-amber-800',
    };
    $subtotalProduk = $pesanan->detailPesanans->sum('subtotal');

    $infoStatus = match ($statusLower) {
        'diproses'   => ['text' => 'Pembayaran Lunas · Sedang diproses penjual', 'class' => 'bg-[#DCFCE7] text-[#166534]'],
        'dikirim'    => ['text' => 'Pesanan Telah Dikirim · Dalam perjalanan ke alamatmu', 'class' => 'bg-indigo-50 text-indigo-700'],
        'selesai'    => ['text' => 'Pesanan Selesai · Terima kasih telah berbelanja', 'class' => 'bg-[#DCFCE7] text-[#166534]'],
        'dibatalkan' => ['text' => 'Pesanan Dibatalkan', 'class' => 'bg-red-50 text-red-700'],
        default      => ['text' => 'Pembayaran Lunas · Sedang diproses penjual', 'class' => 'bg-[#DCFCE7] text-[#166534]'],
    };
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('pesanan.index') }}" class="hover:text-[#162B49]">Riwayat Pesanan</a>
        <span>/</span>
        <span class="text-[#162B49] font-semibold">{{ $pesanan->kode_pesanan }}</span>
    </nav>

    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-extrabold text-[#162B49]">Detail Pesanan</h1>
            <p class="text-xs text-slate-500 mt-1">
                Kode: <span class="font-bold text-[#162B49]">{{ $pesanan->kode_pesanan }}</span>
                &middot; Dipesan pada {{ $pesanan->created_at?->format('d M Y, H:i') }}
            </p>
        </div>
        <span class="inline-block px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wide {{ $badgeClass }}">
            {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Daftar Produk & Pengiriman --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Daftar Produk --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <h2 class="text-base font-extrabold text-[#162B49] mb-4">Produk Dipesan</h2>

                <div class="divide-y divide-slate-100">
                    @foreach($pesanan->detailPesanans as $detail)
                    <div class="py-4 first:pt-0 last:pb-0 flex items-center gap-4">
                        <div class="w-16 h-16 rounded-xl overflow-hidden bg-[#F8FAFC] border border-slate-100 shrink-0">
                            @if($detail->produk?->foto_produk)
                            <img src="{{ asset('storage/' . $detail->produk->foto_produk) }}"
                                alt="{{ $detail->produk->nama_produk }}"
                                class="w-full h-full object-cover">
                            @else
                            <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">
                                Tanpa foto
                            </div>
                            @endif
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="text-sm font-bold text-[#162B49] truncate">
                                {{ $detail->produk?->nama_produk ?? 'Produk tidak tersedia' }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                {{ $detail->jumlah }} &times; Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}
                            </p>
                        </div>

                        <p class="text-sm font-extrabold text-[#162B49] shrink-0">
                            Rp{{ number_format($detail->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Informasi Pengiriman --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <h2 class="text-base font-extrabold text-[#162B49] mb-4">Informasi Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-y-3 gap-x-4 text-xs">
                    <span class="text-slate-500 font-medium">Penerima</span>
                    <span class="sm:col-span-2 font-bold text-[#162B49]">
                        {{ $pesanan->nama_penerima }} ({{ $pesanan->no_hp_penerima }})
                    </span>

                    <span class="text-slate-500 font-medium">Alamat</span>
                    <span class="sm:col-span-2 font-semibold text-[#162B49] leading-relaxed">
                        {{ $pesanan->alamat_pengiriman }}
                        @if($pesanan->kode_pos)
                        , {{ $pesanan->kode_pos }}
                        @endif
                    </span>

                    <span class="text-slate-500 font-medium">Kurir</span>
                    <span class="sm:col-span-2 font-bold text-[#162B49]">
                        {{ $pesanan->kurir ? strtoupper($pesanan->kurir) : '-' }}
                        @if($pesanan->layanan_kurir)
                        &middot; {{ strtoupper($pesanan->layanan_kurir) }}
                        @endif
                    </span>

                    <span class="text-slate-500 font-medium">No. Resi</span>
                    <span class="sm:col-span-2 font-bold text-[#162B49] font-mono">
                        {{ $pesanan->no_resi ?: 'Belum tersedia' }}
                    </span>

                    @if($pesanan->tanggal_kirim)
                    <span class="text-slate-500 font-medium">Tanggal Kirim</span>
                    <span class="sm:col-span-2 font-semibold text-[#162B49]">
                        {{ \Carbon\Carbon::parse($pesanan->tanggal_kirim)->format('d M Y, H:i') }}
                    </span>
                    @endif
                </div>

                @if($pesanan->tracking_link)
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <a href="{{ $pesanan->tracking_link }}" target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-xs font-extrabold transition">
                        Lacak Pengiriman &rarr;
                    </a>
                </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Pembayaran --}}
        <div class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="text-base font-extrabold text-[#162B49] mb-4">Ringkasan Biaya</h2>

            <div class="space-y-3 text-sm text-slate-600 pb-4 mb-4 border-b border-slate-100">
                <div class="flex justify-between">
                    <span>Subtotal Produk</span>
                    <span class="font-semibold text-[#162B49]">
                        Rp{{ number_format($subtotalProduk, 0, ',', '.') }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span>Ongkos Kirim</span>
                    <span class="font-semibold text-[#162B49]">
                        Rp{{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="flex justify-between items-center text-base mb-6">
                <span class="font-extrabold text-[#162B49]">Total Harga</span>
                <span class="font-extrabold text-[#162B49]">
                    Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                </span>
            </div>

            <div class="space-y-3">
                @if($pesanan->status_pesanan === 'menunggu_pembayaran')
                <button id="pay-button"
                    type="button"
                    class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-[#162B49] text-sm font-extrabold transition cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                    Bayar Sekarang
                </button>
                @elseif(in_array($statusLower, ['dikirim', 'selesai', 'dibatalkan']) || $pesanan->pembayaran?->status_pembayaran === 'settlement')
                <div class="p-3 rounded-xl text-xs font-bold text-center {{ $infoStatus['class'] }}">
                    {{ $infoStatus['text'] }}
                </div>
                @endif

                <a href="{{ route('pesanan.index') }}"
                    class="block w-full text-center py-3 rounded-xl border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] text-xs font-bold transition">
                    &larr; Kembali ke Riwayat Pesanan
                </a>
            </div>
        </div>
    </div>
</div>

@if($pesanan->status_pesanan === 'menunggu_pembayaran')
<script src="{{ config('services.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
    data-client-key="{{ config('services.midtrans.client_key') }}"></script>
<script>
    document.getElementById('pay-button')?.addEventListener('click', async function() {
        const btn = this;
        btn.disabled = true;
        btn.textContent = 'Memproses...';

        try {
            const res = await fetch('{{ route('payment.pay', $pesanan->id) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });

            const data = await res.json();
            if (!res.ok || !data.snap_token) {
                alert(data.message || 'Gagal membuat token pembayaran.');
                return;
            }

            window.snap.pay(data.snap_token, {
                onSuccess: () => window.location.reload(),
                onPending: () => window.location.reload(),
                onError: () => alert('Pembayaran gagal, silakan coba lagi.'),
                onClose: () => {
                    btn.disabled = false;
                    btn.textContent = 'Bayar Sekarang';
                }
            });
        } catch (e) {
            alert('Terjadi kesalahan koneksi.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Bayar Sekarang';
        }
    });
</script>
@endif
@endsection