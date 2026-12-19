@extends('layouts.admin')

@section('title', 'Ubah Produk - ISCO · Islamadinah Computer')
@section('breadcrumb', 'Produk / Ubah produk')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#162B49]">Ubah produk</h1>
        <p class="text-xs text-slate-500 mt-1">Perbarui detail produk yang sudah terdaftar di katalog.</p>
    </div>

    <a href="{{ route('admin.produk.index') }}"
       class="border border-slate-200 bg-white hover:border-[#162B49] text-[#162B49] font-bold text-xs px-5 py-2.5 rounded-xl w-fit transition">
        &larr; Kembali
    </a>
</div>

@if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 text-xs p-4 rounded-xl">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-extrabold text-[#162B49] mb-2">Informasi produk</h2>

            <div>
                <label class="block text-xs font-bold text-[#162B49] mb-1.5">Nama produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" required
                       class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Kategori</label>
                    <select name="kategori_id" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs bg-white focus:outline-none focus:border-[#162B49]">
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Berat (gram)</label>
                    <input type="number" name="berat" value="{{ old('berat', $produk->berat) }}" min="1" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $produk->harga) }}" min="1000" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Stok (unit)</label>
                    <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required
                           class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162B49] mb-1.5">Spesifikasi teknis</label>
                <textarea name="spesifikasi" rows="5" required
                          class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">{{ old('spesifikasi', $produk->spesifikasi) }}</textarea>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="text-sm font-extrabold text-[#162B49] mb-4">Foto produk</h2>

                <div class="aspect-square bg-[#F8FAFC] border border-dashed border-slate-300 rounded-xl overflow-hidden flex items-center justify-center mb-4">
                    @if($produk->foto_produk)
                        <img id="preview-foto" src="{{ asset('storage/' . $produk->foto_produk) }}" alt="{{ $produk->nama_produk }}" class="w-full h-full object-cover">
                    @else
                        <img id="preview-foto" src="" alt="Preview Foto" class="hidden w-full h-full object-cover">
                        <span id="placeholder-foto" class="text-xs text-slate-400">Belum ada foto</span>
                    @endif
                </div>

                <label class="block w-full text-center border border-slate-200 hover:border-[#162B49] bg-white text-[#162B49] font-bold text-xs py-2.5 rounded-xl cursor-pointer transition">
                    Ganti foto (opsional)
                    <input type="file" name="foto_produk" accept=".jpg,.jpeg,.png" class="hidden" onchange="previewGambar(event)">
                </label>

                <p class="text-[10px] text-slate-400 mt-2">Kosongkan jika tidak ingin mengganti foto. JPG/PNG maks 2 MB.</p>
            </div>

            <div class="bg-[#162B49] text-white rounded-2xl p-6">
                <h3 class="text-xs font-extrabold">Katalog yang informatif</h3>
                <p class="text-[11px] text-slate-300 mt-1.5 leading-relaxed">
                    Pastikan perubahan harga dan stok sudah sesuai dengan kondisi fisik di toko.
                </p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between gap-4 mt-6">
        <a href="{{ route('admin.produk.index') }}"
           class="border border-slate-200 bg-white hover:border-[#162B49] text-[#162B49] font-bold text-xs px-8 py-3 rounded-xl transition">
            Batal
        </a>

        <button type="submit"
                class="bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs px-8 py-3 rounded-xl transition">
            Simpan perubahan
        </button>
    </div>
</form>

<script>
    function previewGambar(event) {
        const input = event.target;
        const preview = document.getElementById('preview-foto');
        const placeholder = document.getElementById('placeholder-foto');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection