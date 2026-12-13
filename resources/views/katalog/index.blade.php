@extends('layouts.app')

@section('title', 'Katalog Produk - Islamadina Computer')

@section('content')
<section class="bg-gray-900 text-white border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <span class="inline-block bg-yellow-400 text-gray-900 text-xs font-extrabold uppercase tracking-wider px-3 py-1 rounded-full mb-3">
            Resmi & Terpercaya
        </span>
        <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
            Solusi Perangkat Komputer &amp; Aksesoris <span class="text-yellow-400">Islamadina Computer</span>
        </h1>
        <p class="text-gray-300 mt-3 max-w-2xl text-sm sm:text-base">
            Temukan laptop, komponen PC, dan perlengkapan kerja berkualitas dengan harga transparan serta pengiriman terukur ke seluruh Indonesia.
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-6">
        <a href="{{ route('home', array_filter(['cari' => request('cari')])) }}"
           class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition {{ !request('kategori') ? 'bg-gray-900 text-yellow-400' : 'bg-white text-gray-700 border border-gray-300 hover:border-gray-900' }}">
            Semua Kategori
        </a>
        @foreach($kategoris as $kat)
            <a href="{{ route('home', array_filter(['kategori' => $kat->slug, 'cari' => request('cari')])) }}"
               class="px-4 py-2 rounded-full text-sm font-semibold whitespace-nowrap transition {{ request('kategori') === $kat->slug ? 'bg-gray-900 text-yellow-400' : 'bg-white text-gray-700 border border-gray-300 hover:border-gray-900' }}">
                {{ $kat->nama_kategori }} ({{ $kat->produks_count }})
            </a>
        @endforeach
    </div>

    @if(request('cari'))
        <div class="mb-6 flex items-center justify-between bg-yellow-50 border border-yellow-300 px-4 py-3 rounded-lg text-sm">
            <span>Menampilkan hasil pencarian untuk: <strong>"{{ request('cari') }}"</strong></span>
            <a href="{{ route('home', array_filter(['kategori' => request('kategori')])) }}" class="text-gray-900 font-semibold underline">
                Reset Pencarian
            </a>
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($produks as $produk)
            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md hover:border-yellow-400 transition flex flex-col">
                <a href="{{ route('produk.show', $produk->slug) }}" class="block aspect-square bg-gray-100 overflow-hidden relative">
                    @if($produk->foto_produk)
                        <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                             alt="{{ $produk->nama_produk }}"
                             class="w-full h-full object-cover hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">
                            Tanpa Foto
                        </div>
                    @endif

                    @if($produk->stok < 1)
                        <span class="absolute top-2.5 right-2.5 bg-red-600 text-white text-xs font-bold px-2.5 py-1 rounded">
                            Stok Habis
                        </span>
                    @endif
                </a>

                <div class="p-4 flex-1 flex flex-col">
                    <span class="text-xs font-semibold text-yellow-700 bg-yellow-100 px-2.5 py-0.5 rounded w-fit mb-2">
                        {{ $produk->kategori->nama_kategori }}
                    </span>
                    <a href="{{ route('produk.show', $produk->slug) }}"
                       class="font-bold text-gray-900 hover:text-yellow-600 line-clamp-2 mb-2">
                        {{ $produk->nama_produk }}
                    </a>
                    <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Harga</p>
                            <p class="text-base font-extrabold text-gray-900">
                                Rp {{ number_format($produk->harga, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="text-xs text-gray-500">Stok: {{ $produk->stok }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white border-2 border-dashed border-gray-300 rounded-2xl p-12 text-center">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-yellow-100 text-yellow-700 font-bold text-xl mb-4">
                    !
                </div>
                <h2 class="text-lg font-bold text-gray-900">Belum Ada Produk Tersedia</h2>
                <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">
                    Katalog produk belum memiliki data atau tidak ditemukan produk yang sesuai dengan filter pencarian Anda.
                </p>
            </div>
        @endforelse
    </div>

    @if($produks->hasPages())
        <div class="mt-8">
            {{ $produks->links() }}
        </div>
    @endif
</div>
@endsection