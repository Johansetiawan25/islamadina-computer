@extends('layouts.admin')

@section('title', 'Tambah Produk - ISCO · Islamadinah Computer')
@section('breadcrumb', 'Produk / Tambah produk')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#162B49]">Tambah produk</h1>
        <p class="text-xs text-slate-500 mt-1">Lengkapi informasi produk sebelum ditampilkan di katalog.</p>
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

<form id="form-tambah-produk" action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Kolom Kiri: Informasi Produk --}}
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-sm font-extrabold text-[#162B49] mb-2">Informasi produk</h2>

            <div>
                <label class="block text-xs font-bold text-[#162B49] mb-1.5">Nama produk</label>
                <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" placeholder="Contoh: ASUS Vivobook 14" required
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Kategori</label>
                    <select name="kategori_id" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs bg-white focus:outline-none focus:border-[#162B49]">
                        <option value="">-- Pilih kategori --</option>
                        @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->nama_kategori }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Berat (gram)</label>
                    <input type="number" name="berat" value="{{ old('berat', 1000) }}" min="1" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga') }}" min="1000" placeholder="Contoh: 8499000" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-[#162B49] mb-1.5">Stok (unit)</label>
                    <input type="number" name="stok" value="{{ old('stok', 1) }}" min="0" required
                        class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-[#162B49] mb-1.5">Spesifikasi teknis</label>
                <textarea name="spesifikasi" rows="5" required placeholder="Tuliskan detail prosesor, RAM, penyimpanan, layar, dan kelengkapan..."
                    class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs focus:outline-none focus:border-[#162B49]">{{ old('spesifikasi') }}</textarea>
            </div>

            <p class="text-[10px] text-slate-400">
                Harga minimal Rp1.000. Stok tidak boleh negatif. Berat dalam gram digunakan untuk cek ongkir Biteship.
            </p>
        </div>

        {{-- Kolom Kanan: Foto Produk & Tips --}}
        <div class="lg:col-span-4 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-6">
                <h2 class="text-sm font-extrabold text-[#162B49] mb-4">Foto produk</h2>

                <div class="aspect-square bg-[#F8FAFC] border border-dashed border-slate-300 rounded-xl overflow-hidden flex items-center justify-center mb-4">
                    <img id="preview-foto" src="" alt="Preview Foto" class="hidden w-full h-full object-cover">
                    <span id="placeholder-foto" class="text-xs text-slate-400 text-center px-4">Pratinjau foto akan tampil di sini</span>
                </div>

                <label class="block w-full text-center border border-slate-200 hover:border-[#162B49] bg-white text-[#162B49] font-bold text-xs py-2.5 rounded-xl cursor-pointer transition">
                    Pilih foto
                    <input type="file" id="foto_produk" name="foto_produk" accept=".jpg,.jpeg,.png" class="hidden" onchange="previewGambar(event)">
                </label>

                <p id="error-foto" class="hidden text-[11px] text-red-600 mt-2"></p>
                <p class="text-[10px] text-slate-400 mt-2">JPG, JPEG, atau PNG &middot; Maksimal 2 MB</p>
            </div>

            <div class="bg-[#162B49] text-white rounded-2xl p-6">
                <h3 class="text-xs font-extrabold">Katalog yang informatif</h3>
                <p class="text-[11px] text-slate-300 mt-1.5 leading-relaxed">
                    Gunakan foto produk yang jelas dan spesifikasi lengkap agar pelanggan lebih mudah memilih.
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
            class="bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs px-8 py-3 rounded-xl transition cursor-pointer">
            Simpan produk
        </button>
    </div>
</form>

<script>
    function previewGambar(event) {
        const input = event.target;
        const preview = document.getElementById('preview-foto');
        const placeholder = document.getElementById('placeholder-foto');
        const errorFoto = document.getElementById('error-foto');

        errorFoto.classList.add('hidden');
        errorFoto.textContent = '';

        if (!input.files || !input.files[0]) {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            return;
        }

        const file = input.files[0];
        const validFormat = ['image/jpeg', 'image/png'].includes(file.type) || /\.(jpe?g|png)$/i.test(file.name);

        if (!validFormat) {
            input.value = '';
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            errorFoto.textContent = 'Format foto wajib JPG, JPEG, atau PNG.';
            errorFoto.classList.remove('hidden');
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            input.value = '';
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
            errorFoto.textContent = 'Ukuran foto maksimal 2 MB.';
            errorFoto.classList.remove('hidden');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    document.getElementById('form-tambah-produk').addEventListener('submit', function(e) {
        const fotoInput = document.getElementById('foto_produk');
        const errorFoto = document.getElementById('error-foto');

        if (!fotoInput.files || fotoInput.files.length === 0) {
            e.preventDefault();
            errorFoto.textContent = 'Silakan pilih foto produk terlebih dahulu.';
            errorFoto.classList.remove('hidden');
            errorFoto.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });
</script>
@endsection