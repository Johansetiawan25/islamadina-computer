<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - ISCO · Islamadinah Computer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F3F6FA] min-h-screen flex flex-col antialiased">
    <header class="bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-[#162B49] text-[#F59E0B] font-extrabold text-[11px] flex items-center justify-center tracking-tighter">
                ISCO
            </div>
            <div class="leading-tight">
                <span class="block font-extrabold text-sm text-[#162B49]">ISCO</span>
                <span class="block text-[9px] font-semibold text-slate-400 tracking-wider uppercase">Islamadinah Computer</span>
            </div>
        </a>
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Portal Admin</span>
    </header>

    <main class="flex-1 grid grid-cols-1 lg:grid-cols-12">
        <section class="lg:col-span-5 bg-[#162B49] text-white p-8 sm:p-12 flex flex-col justify-between">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight">
                    Kelola toko.<br>Tumbuh bersama.
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm mt-4 max-w-sm leading-relaxed">
                    Satu tempat untuk mengelola produk, pesanan, pengiriman, dan perkembangan bisnis ISCO.
                </p>

                <div class="mt-8 rounded-2xl overflow-hidden border border-white/10 bg-[#1E3A5F] aspect-[4/3] flex items-center justify-center">
                    @if(file_exists(public_path('images/auth-showcase.png')))
                        <img src="{{ asset('images/auth-showcase.png') }}" alt="ISCO Showcase" class="w-full h-full object-cover">
                    @else
                        <p class="text-xs text-slate-300 px-6 text-center">Gambar showcase: <code class="text-[#F59E0B]">public/images/auth-showcase.png</code></p>
                    @endif
                </div>
            </div>

            <div class="mt-10">
                <p class="text-[10px] font-bold uppercase tracking-widest text-slate-300">Pilihan tepat untuk setiap kebutuhan</p>
                <div class="w-10 h-0.5 bg-[#F59E0B] mt-2"></div>
            </div>
        </section>

        <section class="lg:col-span-7 bg-white flex items-center justify-center p-8 sm:p-12">
            <div class="w-full max-w-md">
                <h2 class="text-2xl font-extrabold text-[#162B49]">Masuk admin</h2>
                <p class="text-xs text-slate-500 mt-1 mb-6">Akses khusus pengelola Islamadinah Computer.</p>

                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs p-3 rounded-xl">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.masuk.post') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Email admin</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@islamadina.com" required autofocus
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Kata sandi</label>
                        <input type="password" name="password" placeholder="Masukkan kata sandi admin" required
                               class="w-full border border-slate-200 rounded-xl px-4 py-3 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div class="text-right">
                        <a href="#" class="text-xs font-bold text-[#162B49] hover:text-[#F59E0B]">Lupa kata sandi?</a>
                    </div>

                    <button type="submit"
                            class="w-full bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-3.5 rounded-xl transition">
                        Masuk ke dashboard
                    </button>
                </form>

                <div class="mt-6 bg-[#F1F5F9] rounded-xl p-4">
                    <p class="text-xs font-bold text-[#162B49]">Akses terbatas untuk admin toko</p>
                    <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                        Gunakan akun admin yang telah terdaftar. Aktivitas pengelolaan hanya tersedia setelah masuk.
                    </p>
                </div>

                <div class="mt-6">
                    <a href="{{ route('home') }}" class="text-xs font-bold text-[#162B49] hover:text-[#F59E0B]">
                        &larr; Kembali ke toko
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-[#162B49] text-slate-300 px-6 py-4 flex flex-col sm:flex-row items-center justify-between text-[11px]">
        <p>&copy; {{ date('Y') }} ISCO &middot; Islamadinah Computer</p>
        <p>Belanja aman. Performa andalan.</p>
    </footer>
</body>
</html>