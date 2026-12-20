@extends('layouts.app')

@section('title', 'Keranjang Belanja - ISCO · Islamadinah Computer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-extrabold text-[#162B49] mb-6">Keranjang Belanja</h1>

    @if($items->isEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center">
            <p class="text-slate-600 text-sm mb-5">Keranjang belanjamu masih kosong.</p>
            <a href="{{ route('home') }}"
               class="inline-block px-6 py-3 rounded-xl bg-[#162B49] hover:bg-slate-800 text-white text-sm font-bold transition">
                Lihat Katalog
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Daftar Produk di Keranjang --}}
            <div class="lg:col-span-8 space-y-4">
                @foreach($items as $item)
                    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-center gap-4">
                        <div class="w-24 h-24 rounded-xl overflow-hidden bg-[#F8FAFC] border border-slate-100 shrink-0">
                            @if($item->product->foto_produk)
                                <img src="{{ asset('storage/' . $item->product->foto_produk) }}"
                                     alt="{{ $item->product->nama_produk }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[10px] text-slate-400">
                                    Tanpa foto
                                </div>
                            @endif
                        </div>

                        <div class="flex-1 text-center sm:text-left min-w-0">
                            <h3 class="font-bold text-[#162B49] truncate">
                                {{ $item->product->nama_produk }}
                            </h3>
                            <p class="text-sm font-semibold text-slate-600 mt-0.5">
                                Rp{{ number_format($item->product->harga, 0, ',', '.') }}
                            </p>
                            <p class="text-xs text-slate-400 mt-1">
                                Stok tersedia: {{ $item->product->stok }} unit
                            </p>
                        </div>

                        <div class="flex items-center gap-3 shrink-0">
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number"
                                       name="quantity"
                                       value="{{ $item->quantity }}"
                                       min="1"
                                       max="{{ $item->product->stok }}"
                                       class="w-16 text-center border border-slate-300 rounded-xl py-2 text-sm font-bold text-[#162B49] focus:outline-none focus:border-[#162B49]">
                                <button type="submit"
                                        class="px-3 py-2 text-xs font-bold bg-slate-100 hover:bg-slate-200 rounded-xl text-[#162B49] transition cursor-pointer">
                                    Ubah
                                </button>
                            </form>

                            <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-xs font-bold text-red-600 hover:text-red-700 px-2 py-2 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Ringkasan Belanja --}}
            <div class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-6">
                <h2 class="text-base font-extrabold text-[#162B49] mb-4">Ringkasan Belanja</h2>

                <div class="flex justify-between items-center text-sm text-slate-600 pb-4 mb-4 border-b border-slate-100">
                    <span>Subtotal ({{ $items->sum('quantity') }} barang)</span>
                    <span class="font-extrabold text-[#162B49]">
                        Rp{{ number_format($subtotal, 0, ',', '.') }}
                    </span>
                </div>

                <a href="{{ route('checkout.index') }}"
                   class="block w-full text-center py-3.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-sm font-extrabold transition">
                    Lanjut ke Checkout
                </a>
                <p class="text-[11px] text-slate-400 mt-3">
                    * Halaman Checkout & ongkir Biteship akan dihubungkan di tahap berikutnya.
                </p>
            </div>
        </div>
    @endif
</div>
@endsection