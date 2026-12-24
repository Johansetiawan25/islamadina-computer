<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - ISCO · Islamadinah Computer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F3F6FA] min-h-screen flex flex-col antialiased">
    {{-- Topbar Auth --}}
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
        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500"></span>
    </header>

    {{-- Split Layout --}}
    <main class="flex-1 grid grid-cols-1 lg:grid-cols-12">
        {{-- Panel Kiri Navy --}}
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

        {{-- Panel Kanan Form Putih --}}
        <section class="lg:col-span-7 bg-white flex items-center justify-center p-8 sm:p-12">
            <div class="w-full max-w-md">
                <h2 class="text-2xl font-extrabold text-[#162B49]">Selamat datang kembali</h2>
                <p class="text-xs text-slate-500 mt-1 mb-6">Masuk untuk melanjutkan belanja di ISCO.</p>

                @if($errors->any())
                <div class="mb-4 bg-red-50 border border-red-200 text-red-700 text-xs p-3 rounded-xl">
                    {{ $errors->first() }}
                </div>
                @endif

                <a href="{{ route('auth.google') }}"
                    class="w-full border border-slate-200 hover:border-[#162B49] bg-white text-[#162B49] font-bold text-xs py-3 px-4 rounded-xl flex items-center justify-center gap-2 transition">
                    <svg width="16" height="16" class="w-4 h-4 shrink-0" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z" />
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z" />
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z" />
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z" />
                    </svg>
                    <span>Lanjutkan dengan Google</span>
                </a>

                <div class="my-5 flex items-center gap-3">
                    <div class="h-px bg-slate-200 flex-1"></div>
                    <span class="text-[10px] text-slate-400">atau gunakan email</span>
                    <div class="h-px bg-slate-200 flex-1"></div>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#162B49] mb-1.5">Kata sandi</label>
                        <input type="password" name="password" placeholder="Masukkan kata sandi" required
                            class="w-full border border-slate-200 rounded-xl px-4 py-3 text-xs text-[#162B49] placeholder-slate-400 focus:outline-none focus:border-[#162B49]">
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="inline-flex items-center gap-2 text-slate-500 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-[#F59E0B] focus:ring-[#F59E0B]">
                            Ingat saya
                        </label>
                        <a href="#" class="font-bold text-[#162B49] hover:text-[#F59E0B]">Lupa kata sandi?</a>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#F59E0B] hover:bg-[#D97706] text-[#162B49] font-extrabold text-xs py-3.5 rounded-xl transition mt-2">
                        Masuk
                    </button>
                </form>

                <p class="text-xs text-[#162B49] mt-6">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-extrabold hover:text-[#F59E0B]">Daftar sekarang</a>
                </p>

                <p class="text-[10px] text-slate-400 mt-8">
                    Dengan masuk, kamu menyetujui syarat dan kebijakan privasi ISCO.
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