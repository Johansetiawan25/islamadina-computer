@extends('layouts.admin')

@section('title', 'Tambah Produk - Islamadina Computer')
@section('header', 'Tambah Produk Baru')

@section('content')
<div class="max-w-3xl bg-white rounded-xl border border-gray-200 p-8">
    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-300 text-red-700 text-sm p-4 rounded-lg">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori Produk</label>
            <select name="kategori_id" required
                    class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm bg-white focus:outline-none focus:border-gray-900">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Produk</label>
            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required
                   class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Harga (Rp)</label>
                <input type="number" name="harga" value="{{ old('harga') }}" min="1000" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Stok (Unit)</label>
                <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Berat (Gram)</label>
                <input type="number" name="berat" value="{{ old('berat', 1000) }}" min="1" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Spesifikasi Lengkap</label>
            <textarea name="spesifikasi" rows="5" required
                      class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">{{ old('spesifikasi') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Foto Produk (JPG/PNG, Maksimal 2 MB)</label>
            <input type="file" name="foto_produk" accept=".jpg,.jpeg,.png" required
                   class="w-full border border-gray-300 rounded-lg px-3.5 py-2 text-sm">
        </div>

        <div class="pt-4 flex items-center gap-3">
            <button type="submit"
                    class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-bold text-sm px-6 py-2.5 rounded-lg transition">
                Simpan Produk
            </button>
            <a href="{{ route('admin.produk.index') }}"
               class="border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-5 py-2.5 rounded-lg">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection