@extends('layouts.app')

@section('title', 'Masuk Pelanggan - Islamadina Computer')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
        <div class="text-center mb-6">
            <span class="bg-yellow-400 text-gray-900 font-extrabold px-3 py-1 rounded text-sm">ISCO</span>
            <h1 class="text-2xl font-extrabold text-gray-900 mt-3">Masuk ke Akun Anda</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola keranjang dan pantau pengiriman pesanan Anda</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 text-sm p-3 rounded-lg">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
                <input type="password" name="password" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    Ingat saya
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-gray-900 hover:bg-gray-800 text-yellow-400 font-bold py-2.5 rounded-lg transition">
                Masuk
            </button>
        </form>

        <div class="my-5 flex items-center gap-3">
            <div class="h-px bg-gray-200 flex-1"></div>
            <span class="text-xs text-gray-400 uppercase">atau</span>
            <div class="h-px bg-gray-200 flex-1"></div>
        </div>

        <a href="{{ route('auth.google') }}"
           class="w-full border border-gray-300 hover:bg-gray-50 text-gray-800 font-semibold text-sm py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 transition">
            <span>Masuk dengan Akun Google</span>
        </a>

        <p class="text-center text-sm text-gray-600 mt-6">
            Belum memiliki akun?
            <a href="{{ route('register') }}" class="font-bold text-gray-900 underline hover:text-yellow-600">
                Daftar Sekarang
            </a>
        </p>
    </div>
</div>
@endsection