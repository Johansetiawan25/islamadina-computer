@extends('layouts.admin')

@section('title', 'Kelola Kategori - Islamadina Computer')
@section('header', 'Manajemen Kategori Produk')

@section('content')
@if($errors->any())
    <div class="mb-6 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm">
        {{ $errors->first() }}
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="bg-white rounded-xl border border-gray-200 p-6 h-fit">
        <h2 class="font-bold text-gray-900 mb-4">Tambah Kategori Baru</h2>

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
                    <tr class="hover:bg-gray-50">
                        <td class="py-3.5 px-5 font-semibold text-gray-900">
                            {{ $kategori->nama_kategori }}
                        </td>
                        <td class="py-3.5 px-5 text-gray-600">
                            {{ $kategori->produks_count }} produk
                        </td>
                        <td class="py-3.5 px-5 text-right">
                            <div class="inline-flex items-center justify-end gap-3">
                                <button type="button"
                                        onclick="bukaModalEdit('{{ route('admin.kategori.update', $kategori) }}', '{{ addslashes($kategori->nama_kategori) }}')"
                                        class="text-gray-900 hover:text-yellow-600 font-semibold text-xs underline">
                                    Edit
                                </button>
                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 font-semibold text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </div>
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

<div id="modal-edit-kategori" class="hidden fixed inset-0 z-50 bg-black/50 p-4">
    <div class="min-h-full flex items-center justify-center">
        <div class="bg-white rounded-2xl border-t-4 border-yellow-400 max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Ubah Nama Kategori</h3>

            <form id="form-edit-kategori" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" id="input-edit-nama" name="nama_kategori" required
                           class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="tutupModalEdit()"
                            class="border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm px-4 py-2 rounded-lg">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-bold text-sm px-5 py-2 rounded-lg">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function bukaModalEdit(actionUrl, namaKategori) {
        const modal = document.getElementById('modal-edit-kategori');
        const form = document.getElementById('form-edit-kategori');
        const input = document.getElementById('input-edit-nama');

        form.action = actionUrl;
        input.value = namaKategori;
        modal.classList.remove('hidden');
        input.focus();
    }

    function tutupModalEdit() {
        document.getElementById('modal-edit-kategori').classList.add('hidden');
    }
</script>
@endsection