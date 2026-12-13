<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Islamadina Computer')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex">
    <aside class="w-64 bg-gray-900 text-white flex flex-col shrink-0 border-r-4 border-yellow-400">
        <div class="p-6 border-b border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <span class="bg-yellow-400 text-gray-900 font-extrabold px-2.5 py-1 rounded text-base">ISCO</span>
                <div>
                    <p class="font-bold text-sm leading-tight">Islamadina</p>
                    <p class="text-xs text-yellow-400">Admin Panel</p>
                </div>
            </a>
        </div>

        <nav class="flex-1 p-4 space-y-1.5 text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.kategori.index') }}"
               class="block px-4 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.kategori.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Kategori Produk
            </a>
            <a href="{{ route('admin.produk.index') }}"
               class="block px-4 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.produk.*') ? 'bg-yellow-400 text-gray-900 font-bold' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                Katalog Produk
            </a>
            <div class="pt-4 mt-4 border-t border-gray-800">
                <a href="{{ route('home') }}" target="_blank"
                   class="block px-4 py-2.5 rounded-lg text-gray-400 hover:bg-gray-800 hover:text-yellow-400 transition">
                    Lihat Toko Publik &rarr;
                </a>
            </div>
        </nav>

        <div class="p-4 border-t border-gray-800">
            <p class="text-xs text-gray-400 mb-2 truncate">{{ auth()->user()->email }}</p>
            <form action="{{ route('admin.keluar') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full bg-gray-800 hover:bg-red-600 text-white text-sm font-semibold py-2 px-4 rounded-lg transition">
                    Keluar Admin
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
            <h1 class="text-xl font-bold text-gray-900">@yield('header', 'Dashboard')</h1>
            <span class="text-xs font-semibold bg-yellow-400 text-gray-900 px-3 py-1 rounded-full">
                Administrator
            </span>
        </header>

        <main class="p-8 flex-1">
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-600 text-green-800 p-4 rounded-r-lg text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-600 text-red-800 p-4 rounded-r-lg text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>