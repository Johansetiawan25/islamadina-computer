@extends('layouts.app')

@section('title', 'Katalog Produk - ISCO · Islamadinah Computer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    {{-- Hero Banner --}}
    <section class="bg-[#162B49] rounded-2xl border-2 border-[#3B82F6]/40 overflow-hidden mb-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-6 p-8 sm:p-10">
            <div class="lg:col-span-7">
                <span class="inline-block bg-[#F59E0B] text-[#162B49] text-[10px] font-extrabold uppercase tracking-wider px-4 py-1.5 rounded-full mb-5">
                    Pilihan Teknologi Andalan
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white leading-tight tracking-tight">
                    Upgrade perangkat.<br>Maksimalkan harimu.
                </h1>
                <p class="text-slate-300 mt-4 text-sm sm:text-base max-w-lg">
                    Laptop, komputer, dan aksesoris pilihan dalam satu tempat.
                </p>
            </div>
            <div class="lg:col-span-5 flex justify-center lg:justify-end">
                <div class="w-full max-w-sm h-48 sm:h-56 bg-[#1E3A5F] border border-white/10 rounded-xl flex items-center justify-center overflow-hidden">
                    @if(file_exists(public_path('images/hero-banner.png')))
                        <img src="{{ asset('images/hero-banner.png') }}" alt="Banner ISCO" class="w-full h-full object-cover">
                    @else
                        <div class="text-center px-6">
                            <p class="text-[#F59E0B] font-extrabold text-sm tracking-wide">ISLAMADINAH COMPUTER</p>
                            <p class="text-slate-300 text-xs mt-1">Letakkan gambar banner di <code class="text-white">public/images/hero-banner.png</code></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Judul Section & Pill Kategori --}}
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-[#162B49] mb-4">Temukan perangkat yang tepat</h2>

        <div class="flex items-center gap-2.5 overflow-x-auto pb-2">
            <a href="{{ route('home', array_filter(['cari' => request('cari'), 'urutkan' => request('urutkan')])) }}"
               class="px-5 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition border {{ !request('kategori') && !request('kategoris') ? 'bg-[#F59E0B] text-[#162B49] border-[#F59E0B]' : 'bg-white text-[#162B49] border-slate-200 hover:border-[#162B49]' }}">
                Semua produk
            </a>
            @foreach($kategoris as $kat)
                <a href="{{ route('home', array_filter(['kategori' => $kat->slug, 'cari' => request('cari'), 'urutkan' => request('urutkan')])) }}"
                   class="px-5 py-2.5 rounded-xl text-xs font-bold whitespace-nowrap transition border {{ request('kategori') === $kat->slug ? 'bg-[#F59E0B] text-[#162B49] border-[#F59E0B]' : 'bg-white text-[#162B49] border-slate-200 hover:border-[#162B49]' }}">
                    {{ $kat->nama_kategori }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Layout Sidebar Filter + Grid Produk --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Sidebar Filter --}}
        <aside class="lg:col-span-3 xl:col-span-2 bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-extrabold text-[#162B49] mb-4">Filter produk</h3>

            <form action="{{ route('home') }}" method="GET" class="space-y-5">
                @if(request('cari'))
                    <input type="hidden" name="cari" value="{{ request('cari') }}">
                @endif
                @if(request('urutkan'))
                    <input type="hidden" name="urutkan" value="{{ request('urutkan') }}">
                @endif

                <div>
                    <p class="text-xs font-bold text-[#162B49] mb-3">Kategori</p>
                    <div class="space-y-2.5">
                        @forelse($kategoris as $kat)
                            <label class="flex items-center gap-2.5 text-xs text-slate-600 cursor-pointer">
                                <input type="checkbox" name="kategoris[]" value="{{ $kat->slug }}"
                                       {{ in_array($kat->slug, (array) request('kategoris', [])) || request('kategori') === $kat->slug ? 'checked' : '' }}
                                       class="w-4 h-4 rounded border-slate-300 text-[#F59E0B] focus:ring-[#F59E0B]">
                                <span>{{ $kat->nama_kategori }}</span>
                            </label>
                        @empty
                            <p class="text-xs text-slate-400">Belum ada kategori.</p>
                        @endforelse
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-4">
                    <p class="text-xs font-bold text-[#162B49] mb-2.5">Rentang harga</p>
                    <div class="space-y-2">
                        <input type="number" name="min_harga" value="{{ request('min_harga') }}" placeholder="Min (Rp)" min="0"
                               class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-[#162B49]">
                        <input type="number" name="max_harga" value="{{ request('max_harga') }}" placeholder="Maks (Rp)" min="0"
                               class="w-full border border-slate-200 rounded-lg px-3 py-1.5 text-xs focus:outline-none focus:border-[#162B49]">
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-2.5 rounded-xl transition">
                    Terapkan filter
                </button>

                @if(request()->anyFilled(['kategori', 'kategoris', 'min_harga', 'max_harga', 'cari']))
                    <a href="{{ route('home') }}" class="block text-center text-[11px] font-semibold text-slate-500 hover:text-[#162B49]">
                        Reset filter
                    </a>
                @endif
            </form>
        </aside>

        {{-- Kolom Produk --}}
        <div class="lg:col-span-9 xl:col-span-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
                <p class="text-xs text-slate-500">
                    Menampilkan {{ $produks->count() }} dari {{ $produks->total() }} produk
                </p>

                <form action="{{ route('home') }}" method="GET" id="form-urutkan">
                    @foreach(request()->except('urutkan', 'page') as $key => $val)
                        @if(is_array($val))
                            @foreach($val as $item)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endif
                    @endforeach
                    <select name="urutkan" onchange="document.getElementById('form-urutkan').submit()"
                            class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-xs font-semibold text-[#162B49] focus:outline-none focus:border-[#162B49]">
                        <option value="terbaru" {{ request('urutkan', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="termurah" {{ request('urutkan') === 'termurah' ? 'selected' : '' }}>Harga terendah</option>
                        <option value="termahal" {{ request('urutkan') === 'termahal' ? 'selected' : '' }}>Harga tertinggi</option>
                    </select>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @forelse($produks as $produk)
                    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col hover:border-[#F59E0B] hover:shadow-sm transition">
                        <a href="{{ route('produk.show', $produk->slug) }}"
                           class="block aspect-square bg-[#F8FAFC] rounded-xl overflow-hidden mb-4 relative">
                            @if($produk->foto_produk)
                                <img src="{{ asset('storage/' . $produk->foto_produk) }}"
                                     alt="{{ $produk->nama_produk }}"
                                     class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-xs">
                                    Tanpa Foto
                                </div>
                            @endif

                            @if($produk->stok < 1)
                                <span class="absolute top-2 right-2 bg-red-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                    Stok Habis
                                </span>
                            @endif
                        </a>

                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">
                            {{ $produk->kategori->nama_kategori }}
                        </span>

                        <a href="{{ route('produk.show', $produk->slug) }}"
                           class="font-extrabold text-sm text-[#162B49] hover:text-[#F59E0B] line-clamp-1">
                            {{ $produk->nama_produk }}
                        </a>

                        <p class="text-[11px] text-slate-500 line-clamp-1 mt-1">
                            {{ \Illuminate\Support\Str::limit(strip_tags($produk->spesifikasi), 42) }}
                        </p>

                        <div class="mt-auto pt-4">
                            <p class="text-base font-extrabold text-[#162B49] mb-3">
                                Rp{{ number_format($produk->harga, 0, ',', '.') }}
                            </p>
                            <a href="{{ route('produk.show', $produk->slug) }}"
                               class="block text-center w-full border border-slate-200 hover:border-[#162B49] hover:bg-[#162B49] hover:text-white text-[#162B49] font-bold text-xs py-2.5 rounded-xl transition">
                                Lihat produk &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                        <div class="w-12 h-12 rounded-full bg-[#FEF3C7] text-[#92400E] font-extrabold text-lg flex items-center justify-center mx-auto mb-3">
                            !
                        </div>
                        <h3 class="text-base font-extrabold text-[#162B49]">Belum ada produk tersedia</h3>
                        <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                            Data katalog produk masih kosong atau tidak ditemukan perangkat yang sesuai dengan filter pilihan Anda.
                        </p>
                    </div>
                @endforelse
            </div>

            @if($produks->hasPages())
                <div class="mt-8">
                    {{ $produks->links() }}
                </div>
            @endif

            <div class="mt-8 pt-4 text-[11px] text-slate-500 flex flex-wrap items-center gap-x-3 gap-y-1">
                <span>Garansi resmi</span>
                <span>&bull;</span>
                <span>Pembayaran aman via Midtrans</span>
                <span>&bull;</span>
                <span>Pengiriman ke seluruh Indonesia</span>
            </div>
        </div>
    </div>
</div>
@endsection