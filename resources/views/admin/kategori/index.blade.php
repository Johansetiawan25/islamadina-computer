@extends('layouts.admin')

@section('title', 'Kelola Kategori - Islamadina Computer')
@section('header', 'Manajemen Kategori Produk')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
        <h2 class="font-bold text-gray-900 mb-4">Tambah Kategori Baru</h2>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 text-xs p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.kategori.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="nama_kategori" value="{{ old('nama_kategori') }}"
                       placeholder="Contoh: Laptop Gaming" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm focus:outline-none focus:border-gray-900">
            </div>
            <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-bold py-2.5 rounded-lg text-sm transition">
                Simpan Kategori
            </button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-gray-900 text-white">
                    <th class="py-3.5 px-5 font-semibold">Nama Kategori</th>
                    <th class="py-3.5 px-5 font-semibold">Jumlah Produk</th>
                    <th class="py-3.5 px-5 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($kategoris as $kategori)
                    <tr>
                        <td class="py-3.5 px-5">
                            <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="text" name="nama_kategori" value="{{ $kategori->nama_kategori }}" required
                                       class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm w-full max-w-xs focus:outline-none focus:border-gray-900">
                                <button type="submit"
                                        class="bg-gray-900 hover:bg-gray-800 text-yellow-400 text-xs font-semibold px-3 py-2 rounded-lg transition">
                                    Simpan
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-5 text-gray-600">
                            {{ $kategori->produks_count }} produk
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-semibold text-xs">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-10 px-5 text-center text-gray-500">
                            Belum ada data kategori. Silakan tambahkan kategori melalui formulir di samping.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection