@extends('layouts.app')

@section('title', $produk->nama_produk . ' - Islamadina Computer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm text-gray-500 mb-6 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-gray-900">Katalog</a>
        <span>/</span>
        <a href="{{ route('home', ['kategori' => $produk->kategori->slug]) }}" class="hover:text-gray-900">
            {{ $produk->kategori->nama_kategori }}
        </a>
        <span>/</span>
        <span class="text-gray-900 font-medium truncate">{{ $produk->nama_produk }}</span>
    </nav>

    <div class="bg-white rounded-2xl border border-gray-200 p-6 sm:p-8 shadow-sm grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden border border-gray-200">
            @if($produk->foto_produk)
                <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                     alt="{{ $produk->nama_produk }}"
                     class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-gray-400">
                    Foto produk belum tersedia
                </div>
            @endif
        </div>

        <div class="flex flex-col">
            <span class="bg-yellow-400 text-gray-900 text-xs font-extrabold px-3 py-1 rounded-full w-fit mb-3">
                {{ $produk->kategori->nama_kategori }}
            </span>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
                {{ $produk->nama_produk }}
            </h1>

            <p class="text-3xl font-extrabold text-gray-900 mt-4">
                Rp {{ number_format($produk->harga, 0, ',', '.') }}
            </p>

            <div class="grid grid-cols-2 gap-4 bg-gray-50 border border-gray-200 rounded-xl p-4 my-6 text-sm">
                <div>
                    <span class="text-gray-500 block">Ketersediaan Stok</span>
                    <strong class="{{ $produk->stok > 0 ? 'text-green-700' : 'text-red-600' }}">
                        {{ $produk->stok > 0 ? $produk->stok . ' Unit Tersedia' : 'Stok Habis' }}
                    </strong>
                </div>
                <div>
                    <span class="text-gray-500 block">Berat Pengiriman</span>
                    <strong class="text-gray-900">{{ number_format($produk->berat, 0, ',', '.') }} gram</strong>
                </div>
            </div>

            <div class="mb-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-gray-700 mb-2">Spesifikasi Produk</h2>
                <div class="text-sm text-gray-700 leading-relaxed bg-white border border-gray-100 rounded-lg p-4">
                    {!! nl2br(e($produk->spesifikasi)) !!}
                </div>
            </div>

            <div class="mt-auto pt-4 border-t border-gray-200">
                @auth
                    @if(auth()->user()->role === 'pelanggan')
                        @if($produk->stok > 0)
                            <div class="bg-yellow-50 border border-yellow-300 text-yellow-900 text-xs p-3 rounded-lg">
                                Tombol tambah ke keranjang akan aktif setelah modul Keranjang Belanja pada Tahap 3 dipasang.
                            </div>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-600 font-bold py-3 px-6 rounded-xl cursor-not-allowed">
                                Stok Produk Habis
                            </button>
                        @endif
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="block text-center w-full bg-gray-900 hover:bg-gray-800 text-yellow-400 font-bold py-3.5 px-6 rounded-xl transition">
                        Masuk untuk Membeli Produk
                    </a>
                @endauth
            </div>
        </div>
    </div>

    @if($produkTerkait->isNotEmpty())
        <div class="mt-12">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6">Produk Serupa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($produkTerkait as $item)
                    <a href="{{ route('produk.show', $item->slug) }}"
                       class="bg-white rounded-xl border border-gray-200 overflow-hidden hover:border-yellow-400 transition">
                        <div class="aspect-square bg-gray-100">
                            @if($item->foto_produk)
                                <img src="{{ asset('storage/' . $item->foto_produk) }}" alt="{{ $item->nama_produk }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 text-sm line-clamp-2">{{ $item->nama_produk }}</h3>
                            <p class="font-extrabold text-gray-900 mt-2">Rp {{ number_format($item->harga, 0, ',', '.') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection