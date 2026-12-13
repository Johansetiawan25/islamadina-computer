<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Islamadina Computer - Toko Komputer & Aksesoris')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 flex flex-col min-h-screen">
    <nav class="bg-gray-900 text-white border-b-4 border-yellow-400 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <span class="bg-yellow-400 text-gray-900 font-extrabold px-2.5 py-1 rounded text-lg tracking-tight">ISCO</span>
                    <span class="font-bold text-lg tracking-wide hidden sm:inline">Islamadina Computer</span>
                </a>

                <form action="{{ route('home') }}" method="GET" class="flex-1 max-w-xl">
                    @if(request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <div class="relative">
                        <input type="text" name="cari" value="{{ request('cari') }}"
                               placeholder="Cari laptop, komponen, atau aksesoris..."
                               class="w-full bg-gray-800 text-white placeholder-gray-400 border border-gray-700 rounded-lg pl-4 pr-20 py-2 text-sm focus:outline-none focus:border-yellow-400">
                        <button type="submit"
                                class="absolute right-1.5 top-1/2 -translate-y-1/2 bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold text-xs px-3 py-1.5 rounded-md transition">
                            Cari
                        </button>
                    </div>
                </form>

                <div class="flex items-center gap-3 shrink-0">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                               class="bg-yellow-400 text-gray-900 font-semibold text-sm px-3.5 py-2 rounded-lg hover:bg-yellow-300 transition">
                                Panel Admin
                            </a>
                        @else
                            <span class="text-sm text-gray-300 hidden md:inline">Halo, <strong class="text-yellow-400">{{ auth()->user()->name }}</strong></span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="border border-gray-600 hover:border-yellow-400 text-sm px-3.5 py-1.5 rounded-lg transition">
                                    Keluar
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-gray-200 hover:text-yellow-400 px-2 py-1.5 transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-semibold text-sm px-4 py-2 rounded-lg transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-green-50 border-l-4 border-green-600 text-green-800 p-4 rounded-r-lg text-sm">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-gray-900 text-gray-400 border-t-4 border-yellow-400 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm">
            <div class="flex items-center gap-2">
                <span class="bg-yellow-400 text-gray-900 font-extrabold px-2 py-0.5 rounded text-xs">ISCO</span>
                <span class="text-white font-semibold">Islamadina Computer</span>
            </div>
            <p>&copy; {{ date('Y') }} Islamadina Computer. Seluruh hak cipta dilindungi.</p>
        </div>
    </footer>
</body>
</html>