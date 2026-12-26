@extends('layouts.admin')

@section('title', 'Detail Pesanan - Admin ISCO')
@section('breadcrumb', 'Pesanan / ' . $pesanan->kode_pesanan)

@section('content')
<div class="space-y-6">
    @php
        $badgeMap = [
            'menunggu_pembayaran' => 'bg-amber-50 text-amber-700',
            'diproses'            => 'bg-blue-50 text-blue-700',
            'dikirim'             => 'bg-indigo-50 text-indigo-700',
            'selesai'             => 'bg-emerald-50 text-emerald-700',
            'dibatalkan'          => 'bg-red-50 text-red-700',
        ];
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl font-extrabold text-[#162B49]">{{ $pesanan->kode_pesanan }}</h1>
                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $badgeMap[$pesanan->status_pesanan] ?? 'bg-slate-100 text-slate-600' }}">
                    {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                </span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Dibuat pada {{ $pesanan->created_at->format('d M Y, H:i') }}</p>
        </div>

        <form action="{{ route('admin.pesanan.status', $pesanan) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <select name="status_pesanan" class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold text-[#162B49]">
                @foreach(['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'] as $status)
                    <option value="{{ $status }}" @selected($pesanan->status_pesanan === $status)>
                        {{ ucwords(str_replace('_', ' ', $status)) }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-xs font-bold transition cursor-pointer">
                Simpan Status
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-8 bg-white border border-slate-200 rounded-2xl p-6">
            <h2 class="text-base font-extrabold text-[#162B49] mb-4">Produk Dipesan</h2>
            <div class="divide-y divide-slate-100">
                @foreach($pesanan->detailPesanans as $detail)
                    <div class="py-3 flex justify-between gap-4 text-sm">
                        <div>
                            <p class="font-bold text-[#162B49]">{{ $detail->produk->nama_produk ?? 'Produk terhapus' }}</p>
                            <p class="text-xs text-slate-400">{{ $detail->jumlah }} &times; Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-[#162B49] shrink-0">Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>

            <div class="border-t border-slate-100 mt-4 pt-4 space-y-2 text-sm">
                <div class="flex justify-between text-slate-600">
                    <span>Ongkos Kirim ({{ strtoupper($pesanan->kurir) }} - {{ strtoupper($pesanan->layanan_kurir) }})</span>
                    <span class="font-semibold text-[#162B49]">Rp{{ number_format($pesanan->ongkir, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-base font-extrabold text-[#162B49]">
                    <span>Total Pembayaran</span>
                    <span>Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-3 text-sm">
                <h2 class="text-base font-extrabold text-[#162B49]">Info Pengiriman</h2>
                <p><span class="text-slate-400 text-xs block">Penerima</span><span class="font-bold text-[#162B49]">{{ $pesanan->nama_penerima }}</span></p>
                <p><span class="text-slate-400 text-xs block">No. HP</span><span class="font-semibold text-[#162B49]">{{ $pesanan->no_hp_penerima }}</span></p>
                <p><span class="text-slate-400 text-xs block">Alamat</span><span class="text-slate-700">{{ $pesanan->alamat_pengiriman }} ({{ $pesanan->kode_pos }})</span></p>
                <p><span class="text-slate-400 text-xs block">No. Resi</span><span class="font-bold font-mono text-[#162B49]">{{ $pesanan->no_resi ?? 'Belum diinput' }}</span></p>

                @if($pesanan->biteship_order_id)
                    <p><span class="text-slate-400 text-xs block">Biteship Order ID</span><span class="font-mono text-xs text-slate-700">{{ $pesanan->biteship_order_id }}</span></p>
                @endif

                @if($pesanan->tanggal_kirim)
                    <p><span class="text-slate-400 text-xs block">Tanggal Kirim</span><span class="font-semibold text-[#162B49]">{{ \Carbon\Carbon::parse($pesanan->tanggal_kirim)->format('d M Y, H:i') }}</span></p>
                @endif

                <div class="pt-2 flex flex-col gap-2">
                    @if($pesanan->no_resi)
                        <a href="{{ route('admin.pengiriman.label', $pesanan) }}" target="_blank" rel="noopener noreferrer"
                           class="w-full text-center px-4 py-2 rounded-xl bg-[#162B49] hover:bg-slate-800 text-white text-xs font-bold transition">
                            Cetak Label Pengiriman
                        </a>
                    @endif

                    @if($pesanan->tracking_link)
                        <a href="{{ $pesanan->tracking_link }}" target="_blank" rel="noopener noreferrer"
                           class="w-full text-center px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-xs font-bold transition">
                            Lacak Pengiriman &rarr;
                        </a>
                    @endif

                    <a href="{{ route('admin.pengiriman.index', ['search' => $pesanan->kode_pesanan]) }}"
                       class="w-full text-center px-4 py-2 rounded-xl border border-slate-300 text-[#162B49] hover:bg-slate-50 text-xs font-bold transition">
                        Kelola di Halaman Pengiriman
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection