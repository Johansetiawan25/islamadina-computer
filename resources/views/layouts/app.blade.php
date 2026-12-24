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
    $akun = auth('web')->user();
    $isPelanggan = $akun && $akun->role === 'pelanggan';
    $jumlahKeranjang = $isPelanggan
    ? \App\Models\Cart::where('user_id', $akun->id)->sum('quantity')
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
                <div class="flex items-center gap-3 sm:gap-5 shrink-0 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="text-[#162B49] hover:text-[#F59E0B] transition hidden md:inline">
                        Katalog
                    </a>

                    <a href="{{ $isPelanggan ? route('cart.index') : route('login') }}"
                        class="flex items-center gap-1.5 text-[#162B49] hover:text-[#F59E0B] transition">
                        <svg width="16" height="16" class="w-4 h-4 text-slate-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 5h12m-8 3a1 1 0 100-2 1 1 0 000 2zm8 0a1 1 0 100-2 1 1 0 000 2z" />
                        </svg>
                        <span class="hidden sm:inline">Keranjang ({{ $jumlahKeranjang }})</span>
                    </a>

                    @if($isPelanggan)
                    @php
                    $namaDepan = \Illuminate\Support\Str::before(trim($akun->name), ' ');
                    $inisial = strtoupper(mb_substr(trim($akun->name), 0, 1));
                    @endphp

                    <div class="relative" id="account-menu-wrapper">
                        <button type="button" id="account-menu-btn"
                            aria-haspopup="true" aria-expanded="false"
                            class="flex items-center gap-1.5 sm:gap-2.5 border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] p-1 sm:pl-2 sm:pr-3.5 sm:py-1.5 rounded-xl transition cursor-pointer">
                            {{-- Avatar / Inisial --}}
                            <div class="relative w-7 h-7 shrink-0">
                                @if($akun->avatar)
                                <img src="{{ $akun->avatar }}" alt="{{ $akun->name }}"
                                    referrerpolicy="no-referrer"
                                    onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden'); this.nextElementSibling.classList.add('flex');"
                                    class="w-7 h-7 rounded-full object-cover border border-slate-200 block">
                                <div class="hidden w-7 h-7 rounded-full bg-[#162B49] text-[#F59E0B] text-xs font-extrabold items-center justify-center leading-none">
                                    {{ $inisial }}
                                </div>
                                @else
                                <div class="w-7 h-7 rounded-full bg-[#162B49] text-[#F59E0B] text-xs font-extrabold flex items-center justify-center leading-none">
                                    {{ $inisial }}
                                </div>
                                @endif

                                {{-- Logo Google kecil jika terhubung akun Google --}}
                                @if($akun->google_id)
                                <span title="Terhubung dengan Google"
                                    class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-white rounded-full border border-slate-200 shadow-sm flex items-center justify-center">
                                    <svg width="9" height="9" class="w-2.5 h-2.5 block" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58v3h3.86c2.26-2.09 3.56-5.17 3.56-8.82z" />
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.86-3c-1.08.72-2.45 1.16-4.07 1.16-3.13 0-5.78-2.11-6.73-4.96H1.29v3.09C3.26 21.3 7.31 24 12 24z" />
                                        <path fill="#FBBC05" d="M5.27 14.29c-.25-.72-.38-1.49-.38-2.29s.14-1.57.38-2.29V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.98-3.09z" />
                                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.98 3.09c.95-2.85 3.6-4.96 6.73-4.96z" />
                                    </svg>
                                </span>
                                @endif
                            </div>

                            <span class="hidden sm:inline max-w-[110px] truncate text-sm font-semibold">{{ $namaDepan }}</span>
                            <svg width="16" height="16" class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        {{-- Dropdown Menu --}}
                        <div id="account-menu-dropdown"
                            class="hidden absolute right-0 top-full mt-2 w-60 max-w-[calc(100vw-2rem)] bg-white border border-slate-200 rounded-xl shadow-lg py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-sm font-bold text-[#162B49] truncate">{{ $akun->name }}</p>
                                <p class="text-xs font-normal text-slate-500 truncate">{{ $akun->email }}</p>
                                @if($akun->google_id)
                                <span class="inline-block mt-1.5 text-[10px] font-semibold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">
                                    Akun Google
                                </span>
                                @endif
                            </div>

                            <a href="{{ route('pesanan.index') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-[#162B49] hover:bg-slate-50 transition">
                                Pesanan saya
                            </a>

                            <a href="{{ route('cart.index') }}"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-[#162B49] hover:bg-slate-50 transition sm:hidden">
                                Keranjang ({{ $jumlahKeranjang }})
                            </a>

                            {{-- Aktifkan setelah route profil dibuat --}}
                            <a href="#"
                                class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-[#162B49] hover:bg-slate-50 transition">
                                Pengaturan akun & password
                            </a>

                            <div class="border-t border-slate-100 mt-1 pt-1">
                                <button type="button" data-open-logout-modal
                                    class="w-full flex items-center gap-2 text-left px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 transition cursor-pointer">
                                    <svg width="16" height="16" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                                    </svg>
                                    <span>Keluar</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}"
                        class="border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] px-4 sm:px-5 py-2 rounded-xl transition">
                        Masuk
                    </a>
                    @endif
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

    @if($isPelanggan)
    {{-- Pop-up Konfirmasi Logout --}}
    <div id="logout-modal"
        class="hidden fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm items-center justify-center p-4"
        role="dialog" aria-modal="true" aria-labelledby="logout-modal-title" aria-hidden="true">
        <div class="w-full max-w-sm bg-white rounded-2xl p-6 shadow-xl border border-slate-100">
            <div class="w-11 h-11 rounded-full bg-red-50 text-red-600 flex items-center justify-center mx-auto mb-3.5">
                <svg width="22" height="22" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                </svg>
            </div>

            <h3 id="logout-modal-title" class="text-center text-base font-extrabold text-[#162B49]">
                Keluar dari akun?
            </h3>
            <p class="text-center mt-1.5 text-xs text-slate-500 leading-relaxed">
                Anda perlu masuk kembali untuk mengakses keranjang, checkout, dan riwayat pesanan.
            </p>

            <div class="grid grid-cols-2 gap-3 mt-5">
                <button type="button" id="logout-cancel-btn"
                    class="w-full py-2.5 px-4 rounded-xl border border-slate-300 bg-white hover:border-[#162B49] text-[#162B49] text-xs font-bold transition cursor-pointer">
                    Batal
                </button>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                        Ya, Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrapper = document.getElementById('account-menu-wrapper');
            const btn = document.getElementById('account-menu-btn');
            const dropdown = document.getElementById('account-menu-dropdown');
            const modal = document.getElementById('logout-modal');
            const cancelBtn = document.getElementById('logout-cancel-btn');

            function closeDropdown() {
                if (!dropdown || !btn) return;
                dropdown.classList.add('hidden');
                btn.setAttribute('aria-expanded', 'false');
            }

            function openDropdown() {
                if (!dropdown || !btn) return;
                dropdown.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
            }

            function openLogoutModal() {
                closeDropdown();
                if (!modal) return;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                modal.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            }

            function closeLogoutModal() {
                if (!modal) return;
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                modal.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('overflow-hidden');
            }

            if (wrapper && btn && dropdown) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (dropdown.classList.contains('hidden')) {
                        openDropdown();
                    } else {
                        closeDropdown();
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!wrapper.contains(e.target)) {
                        closeDropdown();
                    }
                });
            }

            document.querySelectorAll('[data-open-logout-modal]').forEach(function(trigger) {
                trigger.addEventListener('click', function(e) {
                    e.preventDefault();
                    openLogoutModal();
                });
            });

            if (cancelBtn) {
                cancelBtn.addEventListener('click', closeLogoutModal);
            }

            if (modal) {
                modal.addEventListener('click', function(e) {
                    if (e.target === modal) {
                        closeLogoutModal();
                    }
                });
            }

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeDropdown();
                    closeLogoutModal();
                }
            });
        });
    </script>
</body>

</html>