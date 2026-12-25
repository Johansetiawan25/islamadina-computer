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

                    {{-- Pencarian Kecamatan / Kota (Area ID Biteship) --}}
                    <div class="sm:col-span-2 relative">
                        <label for="cari_area" class="block text-xs font-bold text-[#162B49] mb-1.5">
                            Kecamatan / Kota Tujuan
                        </label>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input type="text" id="cari_area" autocomplete="off"
                                   placeholder="Ketik minimal 3 huruf, misal: Taman Madiun"
                                   class="flex-1 rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-[#162B49] focus:outline-none focus:border-[#162B49]">
                            <button type="button" id="btn-cek-ongkir" onclick="cekOngkir()"
                                    class="px-5 py-2.5 rounded-xl bg-[#162B49] hover:bg-slate-800 text-white text-xs font-bold transition shrink-0 cursor-pointer disabled:opacity-60">
                                Cek Ongkir
                            </button>
                        </div>

                        <input type="hidden" id="destination_area_id" name="destination_area_id" value="{{ old('destination_area_id') }}">
                        <input type="hidden" id="kode_pos" name="kode_pos" value="{{ old('kode_pos') }}">

                        <div id="hasil-area"
                             class="hidden absolute left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg max-h-60 overflow-y-auto z-20 divide-y divide-slate-100">
                        </div>

                        <p id="area-terpilih" class="text-[11px] text-slate-500 mt-1.5">
                            Pilih kecamatan dari daftar saran agar tarif pengiriman akurat.
                        </p>

                        @error('destination_area_id')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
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

                <div id="wadah-kurir" class="space-y-3">
                    <p class="text-xs text-slate-500">Pilih kecamatan tujuan dari daftar saran lalu klik <b>Cek Ongkir</b>.</p>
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
                    <span id="teks-ongkir" class="font-semibold text-[#162B49]">Rp0</span>
                </div>
            </div>

            <div class="flex justify-between items-center text-base mb-6">
                <span class="font-extrabold text-[#162B49]">Total Bayar</span>
                <span id="teks-total" class="font-extrabold text-[#162B49]">
                    Rp{{ number_format($subtotal, 0, ',', '.') }}
                </span>
            </div>

            <button type="submit" id="btn-buat-pesanan" disabled
                    class="w-full py-3.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-sm font-extrabold transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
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
    const urlCariArea  = "{{ route('checkout.cari-area') }}";
    const urlCekOngkir = "{{ route('checkout.cek-ongkir') }}";
    const csrfToken    = "{{ csrf_token() }}";

    let timerCariArea = null;

    function formatRupiah(angka) {
        return 'Rp' + Number(angka).toLocaleString('id-ID');
    }

    function resetRingkasan() {
        document.getElementById('teks-ongkir').textContent = 'Rp0';
        document.getElementById('teks-total').textContent  = formatRupiah(subtotalAwal);
        document.getElementById('btn-buat-pesanan').disabled = true;
    }

    function hitungTotal(radio) {
        const ongkir = parseInt(radio.dataset.ongkir, 10) || 0;
        document.getElementById('teks-ongkir').textContent = formatRupiah(ongkir);
        document.getElementById('teks-total').textContent  = formatRupiah(subtotalAwal + ongkir);
        document.getElementById('btn-buat-pesanan').disabled = false;
    }

    const inputArea = document.getElementById('cari_area');
    const hasilArea = document.getElementById('hasil-area');

    inputArea.addEventListener('input', function () {
        const q = this.value.trim();

        // Reset pilihan jika pengguna mengubah teks
        document.getElementById('destination_area_id').value = '';
        document.getElementById('kode_pos').value = '';
        document.getElementById('area-terpilih').textContent =
            'Pilih kecamatan dari daftar saran agar tarif pengiriman akurat.';
        resetRingkasan();
        document.getElementById('wadah-kurir').innerHTML =
            '<p class="text-xs text-slate-500">Pilih kecamatan tujuan lalu klik <b>Cek Ongkir</b>.</p>';

        clearTimeout(timerCariArea);

        if (q.length < 3) {
            hasilArea.classList.add('hidden');
            hasilArea.innerHTML = '';
            return;
        }

        timerCariArea = setTimeout(() => cariArea(q), 400);
    });

    async function cariArea(q) {
        try {
            const res = await fetch(`${urlCariArea}?q=${encodeURIComponent(q)}`, {
                headers: { 'Accept': 'application/json' },
            });
            const json = await res.json();

            if (!res.ok || !json.data?.length) {
                hasilArea.innerHTML = '<div class="px-4 py-3 text-xs text-slate-500">Wilayah tidak ditemukan.</div>';
                hasilArea.classList.remove('hidden');
                return;
            }

            hasilArea.innerHTML = json.data.map(area => `
                <button type="button"
                        data-id="${area.id}"
                        data-name="${area.name.replace(/"/g, '&quot;')}"
                        data-postal="${area.postal_code}"
                        onclick="pilihArea(this)"
                        class="w-full text-left px-4 py-2.5 text-xs hover:bg-[#F3F6FA] transition cursor-pointer">
                    <span class="font-bold text-[#162B49] block">${area.name}</span>
                    ${area.postal_code ? `<span class="text-[11px] text-slate-400">Kode pos: ${area.postal_code}</span>` : ''}
                </button>
            `).join('');

            hasilArea.classList.remove('hidden');
        } catch (err) {
            hasilArea.classList.add('hidden');
        }
    }

    function pilihArea(btn) {
        const areaId     = btn.dataset.id;
        const areaName   = btn.dataset.name;
        const postalCode = btn.dataset.postal;

        document.getElementById('destination_area_id').value = areaId;
        document.getElementById('kode_pos').value            = postalCode;
        inputArea.value                                      = areaName;

        document.getElementById('area-terpilih').textContent =
            `Area terpilih: ${areaName}` + (postalCode ? ` (${postalCode})` : '');

        hasilArea.classList.add('hidden');
        cekOngkir();
    }

    document.addEventListener('click', function (e) {
        if (!e.target.closest('#cari_area') && !e.target.closest('#hasil-area')) {
            hasilArea.classList.add('hidden');
        }
    });

    async function cekOngkir() {
        const areaId = document.getElementById('destination_area_id').value.trim();
        const wadah  = document.getElementById('wadah-kurir');
        const btn    = document.getElementById('btn-cek-ongkir');

        if (!areaId) {
            resetRingkasan();
            wadah.innerHTML = '<p class="text-xs text-red-600">Pilih kecamatan dari daftar saran terlebih dahulu.</p>';
            return;
        }

        btn.disabled = true;
        btn.textContent = 'Memuat...';
        resetRingkasan();
        wadah.innerHTML = '<p class="text-xs text-slate-500">Mengambil tarif dari Biteship...</p>';

        try {
            const res = await fetch(urlCekOngkir, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({ destination_area_id: areaId }),
            });

            const json = await res.json();

            if (!res.ok || !json.data?.length) {
                wadah.innerHTML = `<p class="text-xs text-red-600">${json.message ?? 'Tarif tidak ditemukan.'}</p>`;
                return;
            }

            wadah.innerHTML = json.data.map((opsi, i) => `
                <label class="flex items-center justify-between gap-4 border border-slate-200 rounded-xl p-4 cursor-pointer hover:border-[#162B49] transition">
                    <div class="flex items-center gap-3">
                        <input type="radio" name="kurir_pilihan" value="${opsi.kode}"
                               data-ongkir="${opsi.ongkir}" ${i === 0 ? 'checked' : ''}
                               onchange="hitungTotal(this)" class="accent-[#162B49]">
                        <div>
                            <p class="text-sm font-bold text-[#162B49]">${opsi.nama_kurir} - ${opsi.layanan}</p>
                            <p class="text-[11px] text-slate-400">Estimasi: ${opsi.estimasi}</p>
                        </div>
                    </div>
                    <span class="text-sm font-extrabold text-[#162B49]">${formatRupiah(opsi.ongkir)}</span>
                </label>
            `).join('');

            const pertama = wadah.querySelector('input[type="radio"]');
            if (pertama) hitungTotal(pertama);
        } catch (err) {
            wadah.innerHTML = '<p class="text-xs text-red-600">Gagal menghubungi server. Coba lagi.</p>';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Cek Ongkir';
        }
    }
</script>
@endsection