@extends('layouts.admin')

@section('title', 'Pengiriman - Admin ISCO')

@section('content')
<div class="space-y-6">
    <div>
        <p class="text-xs text-slate-400 mb-1">Workspace / <span class="text-[#162B49] font-semibold">Pengiriman</span></p>
        <h1 class="text-2xl font-extrabold text-[#162B49]">Kelola pengiriman</h1>
        <p class="text-sm text-slate-500 mt-1">Buat resi otomatis lewat Biteship atau kelola nomor resi manual untuk pesanan siap kirim.</p>
    </div>

    {{-- Kartu Ringkasan --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Perlu dikirim (Diproses)</p>
            <p class="text-2xl font-extrabold text-blue-600 mt-1">{{ $ringkasan['perlu_dikirim'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Sedang dikirim</p>
            <p class="text-2xl font-extrabold text-indigo-600 mt-1">{{ $ringkasan['sedang_dikirim'] }}</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-2xl p-5">
            <p class="text-xs text-slate-500">Pengiriman selesai</p>
            <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $ringkasan['selesai'] }}</p>
        </div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.pengiriman.index') }}"
          class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row gap-3 sm:items-end">
        <div class="flex-1">
            <label for="search" class="block text-xs font-bold text-[#162B49] mb-1.5">Cari pengiriman</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}"
                   placeholder="Kode pesanan, nama penerima, atau nomor resi..."
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#162B49]">
        </div>
        <div class="sm:w-52">
            <label for="status" class="block text-xs font-bold text-[#162B49] mb-1.5">Status</label>
            <select id="status" name="status"
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#162B49]">
                <option value="">Semua</option>
                <option value="diproses" @selected(request('status') === 'diproses')>Perlu Dikirim</option>
                <option value="dikirim" @selected(request('status') === 'dikirim')>Sedang Dikirim</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-sm font-bold transition cursor-pointer">
                Tampilkan
            </button>
            <a href="{{ route('admin.pengiriman.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                Reset
            </a>
        </div>
    </form>

    {{-- Daftar Pengiriman --}}
    <div class="space-y-4">
        @forelse($pengirimans as $pesanan)
            <div class="bg-white border border-slate-200 rounded-2xl p-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2.5">
                            <p class="font-extrabold text-[#162B49]">{{ $pesanan->kode_pesanan }}</p>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase
                                {{ $pesanan->status_pesanan === 'diproses' ? 'bg-blue-50 text-blue-700' : ($pesanan->status_pesanan === 'dikirim' ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700') }}">
                                {{ $pesanan->status_pesanan }}
                            </span>
                        </div>
                        <p class="text-sm font-semibold text-[#162B49]">{{ $pesanan->nama_penerima }} <span class="text-slate-400 font-normal">· {{ $pesanan->no_hp_penerima }}</span></p>
                        <p class="text-xs text-slate-500">{{ $pesanan->alamat_pengiriman }} ({{ $pesanan->kode_pos }})</p>
                        <p class="text-xs text-slate-600 pt-1">
                            Kurir: <strong class="uppercase">{{ $pesanan->kurir }}</strong> - <span class="uppercase">{{ $pesanan->layanan_kurir }}</span> · Ongkir: <strong>Rp{{ number_format($pesanan->ongkir, 0, ',', '.') }}</strong>
                        </p>
                        @if($pesanan->biteship_order_id)
                            <p class="text-[11px] text-slate-400">
                                Biteship Order ID: <span class="font-mono text-slate-600">{{ $pesanan->biteship_order_id }}</span>
                            </p>
                        @endif
                    </div>

                    <div class="flex flex-col items-stretch sm:items-end gap-2 shrink-0">
                        <div class="flex flex-wrap items-center gap-2">
                            @if(!$pesanan->biteship_order_id && $pesanan->status_pesanan === 'diproses')
                                <form action="{{ route('admin.pengiriman.biteship', $pesanan) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-4 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] text-xs font-bold transition cursor-pointer">
                                        Buat Resi Otomatis (Biteship)
                                    </button>
                                </form>
                            @endif

                            @if($pesanan->biteship_order_id)
                                <form action="{{ route('admin.pengiriman.sync', $pesanan) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl border border-slate-300 text-[#162B49] hover:bg-slate-50 text-xs font-bold transition cursor-pointer">
                                        Sinkronkan Resi
                                    </button>
                                </form>
                            @endif

                            @if($pesanan->status_pesanan === 'dikirim')
                                <form action="{{ route('admin.pengiriman.selesai', $pesanan) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
                                        Tandai Selesai
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if($pesanan->no_resi)
                            <a href="{{ route('admin.pengiriman.label', $pesanan) }}" target="_blank"
                               class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#162B49] text-xs font-bold transition">
                                Cetak Label
                            </a>
                        @endif

                        {{-- Cadangan input resi manual --}}
                        <details class="text-right">
                            <summary class="text-[11px] text-slate-400 hover:text-[#162B49] cursor-pointer">
                                Input / ubah resi manual
                            </summary>
                            <form action="{{ route('admin.pengiriman.resi', $pesanan) }}" method="POST" class="flex gap-2 mt-2 justify-end">
                                @csrf
                                @method('PATCH')
                                <input type="text" name="no_resi" value="{{ $pesanan->no_resi }}"
                                       placeholder="Nomor resi manual..." required
                                       class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs text-[#162B49] w-44 focus:outline-none focus:border-[#162B49]">
                                <button type="submit"
                                        class="px-3.5 py-1.5 rounded-xl bg-[#162B49] hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                                    Simpan
                                </button>
                            </form>
                        </details>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white border border-slate-200 rounded-2xl p-10 text-center text-sm text-slate-400">
                Belum ada pesanan yang siap dikirim atau sedang dikirim.
            </div>
        @endforelse

        @if($pengirimans->hasPages())
            <div class="pt-2">
                {{ $pengirimans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection