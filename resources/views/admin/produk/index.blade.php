@extends('layouts.admin')

@section('title', 'Kelola Produk - Islamadina Computer')
@section('header', 'Manajemen Katalog Produk')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <form action="{{ route('admin.produk.index') }}" method="GET" class="flex gap-2 w-full sm:max-w-md">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama produk..."
               class="flex-1 bg-white border border-gray-300 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-gray-900">
        <button type="submit" class="bg-gray-900 text-yellow-400 font-semibold text-sm px-4 py-2 rounded-lg">
            Cari
        </button>
    </form>

    <a href="{{ route('admin.produk.create') }}"
       class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-bold text-sm px-5 py-2.5 rounded-lg text-center transition">
        + Tambah Produk
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-x-auto">
    <table class="w-full text-left border-collapse text-sm">
        <thead>
            <tr class="bg-gray-900 text-white">
                <th class="py-3.5 px-4 font-semibold">Produk</th>
                <th class="py-3.5 px-4 font-semibold">Kategori</th>
                <th class="py-3.5 px-4 font-semibold">Harga</th>
                <th class="py-3.5 px-4 font-semibold">Stok</th>
                <th class="py-3.5 px-4 font-semibold">Berat</th>
                <th class="py-3.5 px-4 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($produks as $produk)
                <tr class="hover:bg-gray-50">
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-lg bg-gray-100 overflow-hidden shrink-0 border border-gray-200">
                                @if($produk->foto_produk)
                                    <img src="{{ asset('storage/' . $produk->foto_produk) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <span class="font-bold text-gray-900">{{ $produk->nama_produk }}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-gray-600">{{ $produk->kategori->nama_kategori }}</td>
                    <td class="py-3.5 px-4 font-semibold text-gray-900">Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $produk->stok > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $produk->stok }} unit
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-gray-600">{{ number_format($produk->berat, 0, ',', '.') }} gr</td>
                    <td class="py-3.5 px-4 text-right space-x-3 whitespace-nowrap">
                        <a href="{{ route('admin.produk.edit', $produk) }}" class="text-gray-900 font-semibold underline hover:text-yellow-600">
                            Ubah
                        </a>
                        <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-semibold hover:text-red-800">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="py-12 px-4 text-center text-gray-500">
                        Belum ada data produk di katalog. Klik tombol <strong>+ Tambah Produk</strong> untuk mulai mengisi katalog.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($produks->hasPages())
    <div class="mt-6">
        {{ $produks->links() }}
    </div>
@endif
@endsection