@extends('layouts.admin')

@section('title', 'Pesanan - Admin ISCO')
@section('breadcrumb', 'Pesanan')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#162B49]">Kelola pesanan</h1>
        <p class="text-sm text-slate-500 mt-1">Pantau pesanan masuk, status pembayaran, dan kelola pesanan pelanggan.</p>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Total pesanan</p>
            <p class="text-2xl font-extrabold text-[#162B49] mt-1">{{ $ringkasan['semua'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Menunggu pembayaran</p>
            <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ $ringkasan['menunggu_pembayaran'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Perlu diproses</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $ringkasan['diproses'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Selesai</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $ringkasan['selesai'] }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pesanan.index') }}"
          class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row gap-3 sm:items-end">
        <div class="flex-1">
            <label for="search" class="block text-xs font-bold text-[#162B49] mb-1.5">Cari pesanan</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}"
                   placeholder="Kode pesanan atau nama pelanggan..."
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#162B49]">
        </div>
        <div class="sm:w-56">
            <label for="status" class="block text-xs font-bold text-[#162B49] mb-1.5">Status</label>
            <select id="status" name="status"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#162B49]">
                <option value="semua">Semua status</option>
                <option value="menunggu_pembayaran" @selected(request('status') === 'menunggu_pembayaran')>Menunggu Pembayaran</option>
                <option value="diproses" @selected(request('status') === 'diproses')>Diproses</option>
                <option value="dikirim" @selected(request('status') === 'dikirim')>Dikirim</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
                <option value="dibatalkan" @selected(request('status') === 'dibatalkan')>Dibatalkan</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-sm font-bold transition cursor-pointer">
                Tampilkan
            </button>
            <a href="{{ route('admin.pesanan.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                Reset
            </a>
        </div>
    </form>

    {{-- Tabel Pesanan --}}
    <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Kode & Tanggal</th>
                        <th class="px-5 py-3.5">Pelanggan & Kurir</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Total</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @php
                        $badgeMap = [
                            'menunggu_pembayaran' => 'bg-amber-50 text-amber-700',
                            'diproses'            => 'bg-blue-50 text-blue-700',
                            'dikirim'             => 'bg-indigo-50 text-indigo-700',
                            'selesai'             => 'bg-emerald-50 text-emerald-700',
                            'dibatalkan'          => 'bg-red-50 text-red-700',
                        ];
                    @endphp
                    @forelse($pesanans as $pesanan)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#162B49]">{{ $pesanan->kode_pesanan }}</p>
                                <p class="text-xs text-slate-400">{{ $pesanan->created_at->format('d M Y, H:i') }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#162B49]">{{ $pesanan->nama_penerima }}</p>
                                <p class="text-xs text-slate-400 uppercase">{{ $pesanan->kurir }} · {{ $pesanan->layanan_kurir }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold uppercase {{ $badgeMap[$pesanan->status_pesanan] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ str_replace('_', ' ', $pesanan->status_pesanan) }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right font-extrabold text-[#162B49]">
                                Rp{{ number_format($pesanan->total_harga, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('admin.pesanan.show', $pesanan) }}"
                                   class="inline-flex px-3.5 py-1.5 rounded-lg border border-slate-300 text-xs font-bold text-[#162B49] hover:bg-[#162B49] hover:text-white transition">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-400">
                                Belum ada data pesanan yang cocok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pesanans->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $pesanans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection