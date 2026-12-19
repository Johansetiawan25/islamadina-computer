@extends('layouts.admin')

@section('title', 'Kelola Produk - ISCO · Islamadinah Computer')
@section('breadcrumb', 'Produk')

@section('content')
@php
    $totalProduk = \App\Models\Produk::count();
    $totalStok = \App\Models\Produk::sum('stok');
    $stokMenipis = \App\Models\Produk::where('stok', '<', 5)->count();
    $semuaKategori = \App\Models\Kategori::orderBy('nama_kategori')->get();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#162B49]">Kelola produk</h1>
        <p class="text-xs text-slate-500 mt-1">Atur katalog, harga, dan ketersediaan stok produk toko.</p>
    </div>

    <a href="{{ route('admin.produk.create') }}"
       class="bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs px-5 py-3 rounded-xl text-center transition">
        + Tambah produk
    </a>
</div>

{{-- 3 Kartu Ringkasan Stok --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Total produk</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">{{ $totalProduk }}</p>
        <p class="text-[10px] text-slate-400 mt-2">Produk aktif di katalog</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Total stok</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">{{ number_format($totalStok, 0, ',', '.') }}</p>
        <p class="text-[10px] text-slate-400 mt-2">Unit tersedia</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <p class="text-[11px] font-semibold text-slate-500">Stok menipis</p>
        <p class="text-2xl font-extrabold text-[#162B49] mt-2">{{ $stokMenipis }}</p>
        <p class="text-[10px] text-slate-400 mt-2">
            {{ $stokMenipis === 0 ? 'Semua produk memiliki stok ≥ 5' : 'Produk dengan stok kurang dari 5 unit' }}
        </p>
    </div>
</div>

{{-- Kartu Pencarian & Tabel Produk --}}
<div class="bg-white rounded-2xl border border-slate-200 p-6">
    <form action="{{ route('admin.produk.index') }}" method="GET" class="mb-5">
        <label class="block text-xs font-bold text-[#162B49] mb-2">Cari produk</label>
        <div class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk..."
                   class="flex-1 border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
            <select name="kategori"
                    class="border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-semibold text-[#162B49] bg-white focus:outline-none focus:border-[#162B49]">
                <option value="">Semua kategori</option>
                @foreach($semuaKategori as $kat)
                    <option value="{{ $kat->slug }}" {{ request('kategori') === $kat->slug ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <button type="submit"
                    class="bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs px-6 py-2.5 rounded-xl transition">
                Cari
            </button>
        </div>
    </form>

    <div class="overflow-x-auto rounded-xl border border-slate-100">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="bg-[#F1F5F9] text-slate-500">
                    <th class="py-3 px-4 font-semibold">Produk</th>
                    <th class="py-3 px-4 font-semibold">Kategori</th>
                    <th class="py-3 px-4 font-semibold">Harga</th>
                    <th class="py-3 px-4 font-semibold">Stok</th>
                    <th class="py-3 px-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($produks as $produk)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-9 rounded-lg bg-[#F1F5F9] overflow-hidden shrink-0 border border-slate-200">
                                    @if($produk->foto_produk)
                                        <img src="{{ asset('storage/' . $produk->foto_produk) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-[#162B49]">{{ $produk->nama_produk }}</p>
                                    <p class="text-[10px] text-slate-400">{{ number_format($produk->berat, 0, ',', '.') }} gr</p>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-slate-600">{{ $produk->kategori->nama_kategori }}</td>
                        <td class="py-3.5 px-4 font-bold text-[#162B49]">Rp{{ number_format($produk->harga, 0, ',', '.') }}</td>
                        <td class="py-3.5 px-4 font-semibold text-[#162B49]">{{ $produk->stok }}</td>
                        <td class="py-3.5 px-4 text-right space-x-4 whitespace-nowrap">
                            <a href="{{ route('admin.produk.edit', $produk) }}" class="font-bold text-[#162B49] hover:text-[#F59E0B]">
                                Ubah
                            </a>
                            <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-bold text-red-600 hover:text-red-800">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 px-4 text-center text-slate-400">
                            Belum ada data produk di katalog. Klik tombol <strong>+ Tambah produk</strong> untuk mulai menambahkan produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[11px] text-slate-400">
        <p>Menampilkan {{ $produks->count() }} dari {{ $produks->total() }} produk</p>
        @if($produks->hasPages())
            <div>{{ $produks->links() }}</div>
        @endif
    </div>
</div>
@endsection