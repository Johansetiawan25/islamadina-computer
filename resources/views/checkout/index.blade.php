@extends('layouts.app')

@section('title', 'Checkout - ISCO · Islamadinah Computer')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-xs text-slate-500 mb-6 flex items-center gap-2">
        <a href="{{ route('cart.index') }}" class="hover:text-[#162B49]">Keranjang</a>
        <span>/</span>
        <span class="text-[#162B49] font-semibold">Checkout</span>
    </nav>

    <h1 class="text-2xl font-extrabold text-[#162B49] mb-6">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @csrf

        {{-- Kolom Kiri: Alamat & Kurir --}}
        <div class="lg:col-span-8 space-y-6">
            {{-- Alamat Penerima --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <h2 class="text-base font-extrabold text-[#162B49] mb-4">Alamat Pengiriman</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nama_penerima" class="block text-xs font-bold text-[#162B49] mb-1.5">Nama Penerima</label>
                        <input type="text" id="nama_penerima" name="nama_penerima"
                               value="{{ old('nama_penerima', auth()->user()->name) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-[#162B49] focus:outline-none focus:border-[#162B49]">
                        @error('nama_penerima')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_hp_penerima" class="block text-xs font-bold text-[#162B49] mb-1.5">No. HP Penerima</label>
                        <input type="text" id="no_hp_penerima" name="no_hp_penerima"
                               value="{{ old('no_hp_penerima') }}" placeholder="08xxxxxxxxxx" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-[#162B49] focus:outline-none focus:border-[#162B49]">
                        @error('no_hp_penerima')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="alamat_pengiriman" class="block text-xs font-bold text-[#162B49] mb-1.5">Alamat Lengkap</label>
                        <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" required
                                  placeholder="Nama jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten"
                                  class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-[#162B49] focus:outline-none focus:border-[#162B49]">{{ old('alamat_pengiriman') }}</textarea>
                        @error('alamat_pengiriman')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-1">
                        <label for="kode_pos" class="block text-xs font-bold text-[#162B49] mb-1.5">Kode Pos</label>
                        <input type="text" id="kode_pos" name="kode_pos"
                               value="{{ old('kode_pos') }}" placeholder="55281" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-[#162B49] focus:outline-none focus:border-[#162B49]">
                        @error('kode_pos')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Pilih Kurir --}}
            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-extrabold text-[#162B49]">Pilih Kurir Pengiriman</h2>
                    <span class="text-xs text-slate-400">Berat total: {{ number_format($totalBerat / 1000, 1, ',', '.') }} kg</span>
                </div>

                <div class="space-y-3">
                    @foreach($opsiKurir as $key => $opsi)
                        <label class="flex items-center justify-between gap-4 border border-slate-200 rounded-xl p-4 cursor-pointer hover:border-[#162B49] transition">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="kurir_pilihan" value="{{ $key }}"
                                       data-ongkir="{{ $opsi['ongkir'] }}"
                                       {{ old('kurir_pilihan', 'jne_reg') === $key ? 'checked' : '' }}
                                       onchange="hitungTotal(this)"
                                       class="accent-[#162B49]">
                                <div>
                                    <p class="text-sm font-bold text-[#162B49]">{{ strtoupper($opsi['kurir']) }} - {{ $opsi['layanan'] }}</p>
                                    <p class="text-[11px] text-slate-400">Tarif tetap (sementara)</p>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-[#162B49]">
                                Rp{{ number_format($opsi['ongkir'], 0, ',', '.') }}
                            </span>
                        </label>
                    @endforeach
                </div>
                @error('kurir_pilihan')
                    <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Pesanan --}}
        <div class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="text-base font-extrabold text-[#162B49] mb-4">Ringkasan Pesanan</h2>

            <div class="space-y-3 pb-4 mb-4 border-b border-slate-100 max-h-60 overflow-y-auto">
                @foreach($items as $item)
                    <div class="flex justify-between gap-3 text-xs">
                        <div class="min-w-0">
                            <p class="font-bold text-[#162B49] truncate">{{ $item->product->nama_produk }}</p>
                            <p class="text-slate-400">{{ $item->quantity }} &times; Rp{{ number_format($item->product->harga, 0, ',', '.') }}</p>
                        </div>
                        <span class="font-semibold text-[#162B49] shrink-0">
                            Rp{{ number_format($item->product->harga * $item->quantity, 0, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>

            <div class="space-y-2.5 text-sm text-slate-600 pb-4 mb-4 border-b border-slate-100">
                <div class="flex justify-between">
                    <span>Subtotal Produk</span>
                    <span class="font-semibold text-[#162B49]">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Ongkos Kirim</span>
                    <span id="teks-ongkir" class="font-semibold text-[#162B49]">
                        Rp{{ number_format($opsiKurir[old('kurir_pilihan', 'jne_reg')]['ongkir'], 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="flex justify-between items-center text-base mb-6">
                <span class="font-extrabold text-[#162B49]">Total Bayar</span>
                <span id="teks-total" class="font-extrabold text-[#162B49]">
                    Rp{{ number_format($subtotal + $opsiKurir[old('kurir_pilihan', 'jne_reg')]['ongkir'], 0, ',', '.') }}
                </span>
            </div>

            <button type="submit"
                    class="w-full py-3.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-sm font-extrabold transition cursor-pointer">
                Buat Pesanan
            </button>
            <p class="text-[11px] text-slate-400 mt-3">
                * Status pesanan otomatis menjadi Menunggu Pembayaran dan langsung muncul di menu Pesanan.
            </p>
        </div>
    </form>
</div>

<script>
    const subtotalAwal = {{ (int) $subtotal }};

    function formatRupiah(angka) {
        return 'Rp' + angka.toLocaleString('id-ID');
    }

    function hitungTotal(radio) {
        const ongkir = parseInt(radio.dataset.ongkir, 10) || 0;
        document.getElementById('teks-ongkir').textContent = formatRupiah(ongkir);
        document.getElementById('teks-total').textContent = formatRupiah(subtotalAwal + ongkir);
    }
</script>
@endsection