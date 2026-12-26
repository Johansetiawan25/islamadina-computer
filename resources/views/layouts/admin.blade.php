<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Workspace - ISCO · Islamadinah Computer')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3F6FA] text-[#162B49] min-h-screen flex antialiased">
    {{-- Sidebar Kiri Navy --}}
    <aside class="w-60 bg-[#162B49] text-white flex flex-col shrink-0 min-h-screen">
        <div class="px-6 pt-7 pb-6">
            <a href="{{ route('admin.dashboard') }}" class="block leading-tight">
                <span class="block font-extrabold text-xl tracking-tight text-white">ISCO</span>
                <span class="block text-[9px] font-semibold text-slate-400 tracking-widest uppercase mt-0.5">Admin Workspace</span>
            </a>
        </div>

        <nav class="flex-1 px-4 space-y-6 text-xs">
            <div>
                <p class="px-3 mb-2 text-[9px] font-bold uppercase tracking-widest text-slate-400">Menu Utama</p>
                <div class="space-y-1">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#F59E0B] text-[#162B49]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.kategori.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('admin.kategori.*') ? 'bg-[#F59E0B] text-[#162B49]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                        <span>Kategori</span>
                    </a>

                    <a href="{{ route('admin.produk.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('admin.produk.*') ? 'bg-[#F59E0B] text-[#162B49]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>Produk</span>
                    </a>

                    <a href="{{ route('admin.pesanan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('admin.pesanan.*') ? 'bg-[#F59E0B] text-[#162B49]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                        <span>Pesanan</span>
                    </a>

                    <a href="{{ route('admin.pengiriman.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('admin.pengiriman.*') ? 'bg-[#F59E0B] text-[#162B49]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zm10 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1"/>
                        </svg>
                        <span>Pengiriman</span>
                    </a>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition {{ request()->routeIs('admin.laporan.*') ? 'bg-[#F59E0B] text-[#162B49]' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Laporan</span>
                    </a>
                </div>
            </div>

            <div class="pt-4 border-t border-white/10">
                <p class="px-3 mb-2 text-[9px] font-bold uppercase tracking-widest text-slate-400">Toko Online</p>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold text-slate-300 hover:bg-white/10 hover:text-white transition">
                    <span>Lihat toko &nearr;</span>
                </a>
            </div>
        </nav>

        <div class="px-4 py-6 border-t border-white/10">
            <form action="{{ route('admin.keluar') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold text-slate-300 hover:bg-red-600/20 hover:text-red-300 transition cursor-pointer">
                    <span>&larr; Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Area Konten Utama --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Topbar Putih --}}
        <header class="bg-white border-b border-slate-200 px-8 h-[68px] flex items-center justify-between shrink-0">
            <div class="text-xs text-slate-400 font-medium">
                Workspace / <span class="text-[#162B49] font-semibold">@yield('breadcrumb', 'Dashboard')</span>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-[#162B49] text-white flex items-center justify-center text-xs font-bold">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="leading-tight hidden sm:block">
                    <p class="text-xs font-bold text-[#162B49]">{{ auth()->user()->name ?? 'Admin ISCO' }}</p>
                    <p class="text-[10px] text-slate-400">Administrator toko</p>
                </div>
            </div>
        </header>

        <main class="p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 bg-[#DCFCE7] border border-green-300 text-[#166534] px-4 py-3 rounded-xl text-xs font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-[#162B49] text-slate-400 text-[10px] px-8 py-4 mt-auto">
            ISCO Admin &middot; Mengelola akses toko
        </footer>
    </div>
</body>
</html>