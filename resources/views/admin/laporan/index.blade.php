@extends('layouts.admin')

@section('title', 'Laporan Penjualan - ISCO · Islamadinah Computer')
@section('breadcrumb', 'Laporan')

@section('content')
<div class="space-y-6">
    {{-- Header Halaman & Tombol Output --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#162B49]">Laporan penjualan</h1>
            <p class="text-xs text-slate-500 mt-1">
                Rekapitulasi transaksi dan ekspor laporan penjualan toko.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.laporan.cetak', ['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'status' => $status]) }}"
               target="_blank"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] text-xs font-bold transition">
                Cetak / PDF
            </a>
            <a href="{{ route('admin.laporan.export', ['tanggal_mulai' => $mulai, 'tanggal_selesai' => $selesai, 'status' => $status]) }}"
               class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-xs font-extrabold transition">
                Unduh CSV
            </a>
        </div>
    </div>

    {{-- Pesan Validasi Filter --}}
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-4 rounded-xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 3 Kartu Ringkasan Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <p class="text-xs font-medium text-slate-500">Total pendapatan</p>
            <p class="text-2xl font-extrabold text-[#162B49] mt-2">
                Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
            </p>
            <p class="text-[11px] text-slate-400 mt-2">
                Termasuk ongkos kirim Rp{{ number_format($totalOngkir, 0, ',', '.') }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <p class="text-xs font-medium text-slate-500">Total transaksi</p>
            <p class="text-2xl font-extrabold text-[#162B49] mt-2">
                {{ $totalTransaksi }}
            </p>
            <p class="text-[11px] text-slate-400 mt-2">
                Pesanan tercatat pada periode terpilih
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-6">
            <p class="text-xs font-medium text-slate-500">Unit terjual</p>
            <p class="text-2xl font-extrabold text-[#162B49] mt-2">
                {{ $totalUnit }}
            </p>
            <p class="text-[11px] text-slate-400 mt-2">
                Total barang dari transaksi terfilter
            </p>
        </div>
    </div>

    {{-- Filter Periode & Status --}}
    <div class="bg-white border border-slate-200 rounded-2xl p-6">
        <p class="text-xs font-extrabold text-[#162B49] mb-4">Filter laporan</p>

        <form action="{{ route('admin.laporan.index') }}" method="GET"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-3">
                <label for="tanggal_mulai" class="block text-[11px] font-semibold text-slate-500 mb-1.5">
                    Dari tanggal
                </label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $mulai }}"
                       class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-[#162B49] focus:outline-none focus:border-[#162B49]">
            </div>

            <div class="lg:col-span-3">
                <label for="tanggal_selesai" class="block text-[11px] font-semibold text-slate-500 mb-1.5">
                    Sampai tanggal
                </label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $selesai }}"
                       class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs text-[#162B49] focus:outline-none focus:border-[#162B49]">
            </div>

            <div class="lg:col-span-3">
                <label for="status" class="block text-[11px] font-semibold text-slate-500 mb-1.5">
                    Status pesanan
                </label>
                <select id="status" name="status"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#162B49] focus:outline-none focus:border-[#162B49]">
                    <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dikirim" {{ $status === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="menunggu_pembayaran" {{ $status === 'menunggu_pembayaran' ? 'selected' : '' }}>Menunggu pembayaran</option>
                    <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua status</option>
                </select>
            </div>

            <div class="lg:col-span-3 flex items-center gap-2">
                <button type="submit"
                        class="flex-1 bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-2.5 px-4 rounded-xl transition cursor-pointer">
                    Tampilkan
                </button>
                <a href="{{ route('admin.laporan.index') }}"
                   class="px-3.5 py-2.5 rounded-xl border border-slate-200 hover:border-[#162B49] text-xs font-semibold text-slate-600 hover:text-[#162B49] transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Rekapitulasi Penjualan --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F8FAFC] border-b border-slate-200 text-[11px] font-bold text-slate-500">
                        <th class="px-5 py-3.5">Kode &amp; Tanggal</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Ringkasan Produk</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Subtotal</th>
                        <th class="px-5 py-3.5 text-right">Ongkir</th>
                        <th class="px-5 py-3.5 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($laporans as $pesanan)
                        @php
                            $produkPertama = $pesanan->detailPesanans->first()?->produk;
                            $jumlahItem = $pesanan->detailPesanans->sum('jumlah');
                            $subtotalProduk = (int) $pesanan->detailPesanans->sum('subtotal');
                            $statusLower = strtolower($pesanan->status_pesanan ?? '');
                            $badgeClass = match (true) {
                                str_contains($statusLower, 'selesai') => 'bg-[#DCFCE7] text-[#166534]',
                                str_contains($statusLower, 'batal') || str_contains($statusLower, 'gagal') => 'bg-red-100 text-red-700',
                                str_contains($statusLower, 'kirim') || str_contains($statusLower, 'proses') => 'bg-blue-100 text-blue-700',
                                default => 'bg-amber-100 text-amber-800',
                            };
                        @endphp
                        <tr class="hover:bg-[#F8FAFC]/70 transition">
                            <td class="px-5 py-4 whitespace-nowrap">
                                <p class="font-bold text-[#162B49]">{{ $pesanan->kode_pesanan }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $pesanan->created_at?->format('d M Y, H:i') }}
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#162B49]">
                                    {{ $pesanan->user?->name ?? $pesanan->nama_penerima }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $pesanan->kurir ? strtoupper($pesanan->kurir) : '-' }}
                                </p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#162B49] truncate max-w-[220px]">
                                    {{ $produkPertama?->nama_produk ?? 'Produk tidak tersedia' }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $jumlahItem }} unit
                                    @if($pesanan->detailPesanans->count() > 1)
                                        (+{{ $pesanan->detailPesanans->count() - 1 }} produk lainnya)
                                    @endif
                                </p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap">
                                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide {{ $badgeClass }}">
                                    {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap text-slate-600">
                                Rp{{ number_format($subtotalProduk, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap text-slate-600">
                                Rp{{ number_format($pesanan->ongkir ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap font-extrabold text-[#162B49]">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="text-sm font-bold text-[#162B49]">Belum ada data penjualan</p>
                                <p class="text-xs text-slate-400 mt-1">
                                    Tidak ditemukan pesanan pada periode {{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($selesai)->format('d/m/Y') }} dengan status terpilih.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($laporans->isNotEmpty())
                    <tfoot>
                        <tr class="bg-[#F8FAFC] border-t border-slate-200 text-xs font-extrabold text-[#162B49]">
                            <td colspan="4" class="px-5 py-4 text-right">Grand Total</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                Rp{{ number_format($totalSubtotalProduk, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                Rp{{ number_format($totalOngkir, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        <div class="px-5 py-3.5 border-t border-slate-100 text-[11px] text-slate-500 flex flex-wrap items-center justify-between gap-2">
            <span>Menampilkan {{ $totalTransaksi }} transaksi</span>
            <span>Periode: {{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }} &ndash; {{ \Carbon\Carbon::parse($selesai)->format('d/m/Y') }}</span>
        </div>
    </div>
</div>
@endsection