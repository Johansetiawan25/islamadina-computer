<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - Islamadina Computer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full bg-white rounded-2xl border-t-8 border-yellow-400 p-8 shadow-xl">
        <div class="text-center mb-6">
            <span class="bg-gray-900 text-yellow-400 font-extrabold px-3 py-1 rounded text-sm">ISCO ADMIN</span>
            <h1 class="text-2xl font-extrabold text-gray-900 mt-3">Portal Administrator</h1>
            <p class="text-xs text-gray-500 mt-1">Akses terbatas khusus pengelola toko Islamadina Computer</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 text-sm p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.masuk.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email Administrator</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <button type="submit"
                    class="w-full bg-gray-900 hover:bg-gray-800 text-yellow-400 font-bold py-2.5 rounded-lg transition">
                Masuk ke Panel Admin
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="text-xs text-gray-500 hover:text-gray-900">
                &larr; Kembali ke Halaman Toko
            </a>
        </div>
    </div>
</body>
</html>