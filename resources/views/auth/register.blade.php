<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - ISCO · Islamadinah Computer</title>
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
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Akun Pelanggan</span>
    </header>

    <main class="flex-1 grid grid-cols-1 lg:grid-cols-12">
        <section class="lg:col-span-5 bg-[#162B49] text-white p-8 sm:p-12 flex flex-col justify-between">
            <div>
                <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight">
                    Teknologi tepat.<br>Aktivitas makin hebat.
                </h1>
                <p class="text-slate-300 text-xs sm:text-sm mt-4 max-w-sm leading-relaxed">
                    Temukan komputer dan aksesoris pilihan untuk belajar, bekerja, dan bermain tanpa batas.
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
                <h2 class="text-2xl font-extrabold text-[#162B49]">Buat akun ISCO</h2>
                <p class="text-xs text-slate-500 mt-1 mb-6">Daftar dan mulai perjalanan teknologi pilihanmu.</p>

                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs p-3 rounded-xl">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Nama lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" required
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Kata sandi</label>
                        <input type="password" name="password" placeholder="Minimal 8 karakter" required
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                        <p class="text-[10px] text-slate-400 mt-1">Minimal 8 karakter, kombinasi huruf besar, huruf kecil, dan angka.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Konfirmasi kata sandi</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi kata sandi" required
                               class="w-full border border-slate-200 rounded-xl px-4 py-2.5 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <label class="flex items-center gap-2 text-[11px] text-slate-500 cursor-pointer pt-1">
                        <input type="checkbox" required class="w-4 h-4 rounded border-slate-300 text-[#F59E0B] focus:ring-[#F59E0B]">
                        <span>Saya menyetujui syarat layanan dan kebijakan privasi ISCO.</span>
                    </label>

                    <button type="submit"
                            class="w-full bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-3.5 rounded-xl transition">
                        Daftar &amp; verifikasi email
                    </button>
                </form>

                <p class="text-xs text-[#162B49] mt-6">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-extrabold hover:text-[#F59E0B]">Masuk</a>
                </p>
            </div>
        </section>
    </main>

    <footer class="bg-[#162B49] text-slate-300 px-6 py-4 flex flex-col sm:flex-row items-center justify-between text-[11px]">
        <p>&copy; {{ date('Y') }} ISCO &middot; Islamadinah Computer</p>
        <p>Belanja aman. Performa andalan.</p>
    </footer>
</body>
</html>