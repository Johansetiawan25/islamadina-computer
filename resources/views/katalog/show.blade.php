@extends('layouts.app')

@section('title', $produk->nama_produk . ' - ISCO · Islamadinah Computer')

@section('content')
@php
    $isPelanggan = auth('web')->check() && auth('web')->user()->role === 'pelanggan';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    {{-- Breadcrumb --}}
    <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-[#162B49]">Katalog</a>
        <span>/</span>
        <a href="{{ route('home', ['kategori' => $produk->kategori->slug]) }}" class="hover:text-[#162B49]">
            {{ $produk->kategori->nama_kategori }}
        </a>
        <span>/</span>
        <span class="text-[#162B49] font-semibold truncate">{{ $produk->nama_produk }}</span>
    </nav>

    {{-- Konten Utama Produk --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-8">
        {{-- Kartu Foto Produk --}}
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-5">
            <div class="aspect-square bg-[#F8FAFC] rounded-xl overflow-hidden mb-4">
                @if($produk->foto_produk)
                    <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                         alt="{{ $produk->nama_produk }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">
                        Foto produk belum tersedia
                    </div>
                @endif
            </div>

            @if($produk->foto_produk)
                <div class="flex items-center gap-3">
                    <div class="w-16 h-16 rounded-lg border-2 border-[#F59E0B] overflow-hidden bg-[#F8FAFC]">
                        <img src="{{ asset('storage/' . $produk->foto_produk) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @endif
        </div>

        {{-- Informasi & Aksi --}}
        <div class="lg:col-span-7">
            @if($produk->stok > 0)
                <span class="inline-block bg-[#DCFCE7] text-[#166534] text-[11px] font-bold px-3 py-1 rounded-full mb-4">
                    Stok tersedia &middot; {{ $produk->stok }} unit
                </span>
            @else
                <span class="inline-block bg-red-100 text-red-700 text-[11px] font-bold px-3 py-1 rounded-full mb-4">
                    Stok habis
                </span>
            @endif

            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#162B49] tracking-tight">
                {{ $produk->nama_produk }}
            </h1>
            <p class="text-xs text-slate-500 mt-1.5">
                Kategori: {{ $produk->kategori->nama_kategori }} &middot; Berat: {{ number_format($produk->berat / 1000, 1, ',', '.') }} kg ({{ number_format($produk->berat, 0, ',', '.') }} gram)
            </p>

            <p class="text-3xl font-extrabold text-[#162B49] mt-5">
                Rp{{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <div class="border-t border-slate-200 my-6 pt-5">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <span class="text-slate-500 font-medium">Kategori</span>
                    <span class="sm:col-span-2 font-bold text-[#162B49]">{{ $produk->kategori->nama_kategori }}</span>

                    <span class="text-slate-500 font-medium">Berat Pengiriman</span>
                    <span class="sm:col-span-2 font-bold text-[#162B49]">{{ number_format($produk->berat, 0, ',', '.') }} gram</span>

                    <span class="text-slate-500 font-medium">Ketersediaan</span>
                    <span class="sm:col-span-2 font-bold text-[#162B49]">{{ $produk->stok }} unit</span>
                </div>
            </div>

            {{-- Form Jumlah & Tombol Aksi --}}
            @if($produk->stok > 0)
                @if($isPelanggan)
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $produk->id }}">

                        <div class="mb-6">
                            <label for="input-jumlah" class="block text-xs font-extrabold text-[#162B49] mb-2.5">Jumlah</label>
                            <div class="flex items-center gap-4">
                                <div class="inline-flex items-center border border-slate-200 bg-white rounded-xl overflow-hidden">
                                    <button type="button" onclick="ubahJumlah(-1)"
                                            class="w-10 h-10 flex items-center justify-center text-[#162B49] font-bold hover:bg-slate-50 transition cursor-pointer">-</button>
                                    <input type="number" id="input-jumlah" name="quantity" value="1" min="1" max="{{ max(1, $produk->stok) }}" readonly
                                           class="w-12 h-10 text-center text-sm font-bold text-[#162B49] bg-transparent focus:outline-none">
                                    <button type="button" onclick="ubahJumlah(1)"
                                            class="w-10 h-10 flex items-center justify-center text-[#162B49] font-bold hover:bg-slate-50 transition cursor-pointer">+</button>
                                </div>
                                <span class="text-xs text-slate-500">Maksimal {{ $produk->stok }} unit</span>
                            </div>
                            @error('quantity')
                                <p class="text-xs text-red-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <button type="submit" name="action" value="add"
                                    class="flex items-center justify-center gap-2 border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] font-bold text-xs py-3.5 px-6 rounded-xl transition cursor-pointer">
                                + Tambah ke keranjang
                            </button>
                            <button type="submit" name="action" value="buy_now"
                                    class="flex items-center justify-center bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-3.5 px-6 rounded-xl transition cursor-pointer">
                                Beli sekarang
                            </button>
                        </div>
                    </form>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <a href="{{ route('login') }}"
                           class="flex items-center justify-center gap-2 border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] font-bold text-xs py-3.5 px-6 rounded-xl transition">
                            + Tambah ke keranjang
                        </a>
                        <a href="{{ route('login') }}"
                           class="flex items-center justify-center bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-3.5 px-6 rounded-xl transition">
                            Beli sekarang
                        </a>
                    </div>
                    <p class="text-[11px] text-slate-500 mt-3">
                        Silakan masuk sebagai pelanggan untuk menambahkan produk ke keranjang atau melakukan pembelian.
                    </p>
                @endif
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <button disabled class="col-span-full bg-slate-200 text-slate-500 font-bold text-xs py-3.5 rounded-xl cursor-not-allowed">
                        Stok Produk Habis
                    </button>
                </div>
            @endif
        </div>
    </div>

    {{-- Spesifikasi Lengkap --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <h2 class="text-base font-extrabold text-[#162B49] mb-4">Spesifikasi lengkap</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-3 text-xs leading-relaxed text-slate-600 mb-5 pb-5 border-b border-slate-100">
            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Kategori</span>
                <span class="font-semibold text-[#162B49]">{{ $produk->kategori->nama_kategori }}</span>
            </div>
            <div class="flex justify-between gap-4">
                <span class="text-slate-400">Berat</span>
                <span class="font-semibold text-[#162B49]">{{ number_format($produk->berat / 1000, 1, ',', '.') }} kg</span>
            </div>
        </div>
        <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
            {{ $produk->spesifikasi }}
        </div>
    </div>
</div>

<script>
    function ubahJumlah(delta) {
        const input = document.getElementById('input-jumlah');
        if (!input) return;
        const max = parseInt(input.max, 10) || 1;
        let val = (parseInt(input.value, 10) || 1) + delta;
        if (val < 1) val = 1;
        if (val > max) val = max;
        input.value = val;
    }
</script>
@endsection