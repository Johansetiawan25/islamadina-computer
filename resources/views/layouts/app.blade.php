<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ISCO · Islamadinah Computer')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F3F6FA] text-[#162B49] flex flex-col min-h-screen antialiased">
    @php
        $jumlahKeranjang = auth()->check() && auth()->user()->role === 'pelanggan'
            ? \App\Models\Cart::where('user_id', auth()->id())->sum('quantity')
            : 0;
    @endphp

    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[72px] gap-4">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0">
                    <div
                        class="w-10 h-10 rounded-lg bg-[#162B49] text-[#F59E0B] font-extrabold text-xs flex items-center justify-center tracking-tighter border border-[#162B49]">
                        ISCO
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <span class="block font-extrabold text-base text-[#162B49] tracking-tight">ISCO</span>
                        <span class="block text-[9px] font-semibold text-slate-400 tracking-wider uppercase">Islamadinah
                            Computer</span>
                    </div>
                </a>

                {{-- Search Bar --}}
                <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-lg">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z" />
                        </svg>
                        <input type="text" name="cari" value="{{ request('cari') }}"
                            placeholder="Cari laptop, komputer, dan aksesoris..."
                            class="w-full bg-[#F1F5F9] text-sm text-[#162B49] placeholder-slate-400 rounded-xl pl-10 pr-4 py-2.5 border border-transparent focus:bg-white focus:border-[#162B49]/30 focus:outline-none transition">
                    </div>
                </form>

                {{-- Navigasi Kanan --}}
                <div class="flex items-center gap-5 shrink-0 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="text-[#162B49] hover:text-[#F59E0B] transition hidden md:inline">
                        Katalog
                    </a>

                    <a href="{{ auth()->check() && auth()->user()->role === 'pelanggan' ? route('cart.index') : route('login') }}"
                        class="flex items-center gap-1.5 text-[#162B49] hover:text-[#F59E0B] transition">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5h12m-8 3a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>
                        <span class="hidden sm:inline">Keranjang ({{ $jumlahKeranjang }})</span>
                    </a>

                    @auth
                        @if(auth()->user()->role === 'pelanggan')
                            <a href="{{ route('pesanan.index') }}"
                                class="text-[#162B49] hover:text-[#F59E0B] transition hidden md:inline">
                                Pesanan
                            </a>
                        @endif
                    @endauth

                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                                class="border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] px-5 py-2 rounded-xl transition">
                                Panel Admin
                            </a>
                        @else
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] px-5 py-2 rounded-xl transition">
                                    Akun saya
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                            class="border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] px-5 py-2 rounded-xl transition">
                            Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-[#DCFCE7] border border-green-300 text-[#166534] px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[#162B49] text-slate-300 mt-16">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
            <p>&copy; {{ date('Y') }} ISCO &middot; Islamadinah Computer</p>
            <p>Belanja aman. Performa andalan.</p>
        </div>
    </footer>
</body>

</html>