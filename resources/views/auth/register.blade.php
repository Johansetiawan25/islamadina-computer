@extends('layouts.app')

@section('title', 'Daftar Pelanggan - Islamadina Computer')

@section('content')
<div class="max-w-md mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-8">
        <div class="text-center mb-6">
            <span class="bg-yellow-400 text-gray-900 font-extrabold px-3 py-1 rounded text-sm">ISCO</span>
            <h1 class="text-2xl font-extrabold text-gray-900 mt-3">Buat Akun Pelanggan</h1>
            <p class="text-sm text-gray-500 mt-1">Daftar untuk berbelanja dengan aman di Islamadina Computer</p>
        </div>

        @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-300 text-red-700 text-sm p-3 rounded-lg">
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
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nomor WhatsApp / HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="0812xxxxxxxx" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi (Minimal 8 karakter)</label>
                <input type="password" name="password" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-gray-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-gray-900">
            </div>

            <button type="submit"
                    class="w-full bg-yellow-400 hover:bg-yellow-300 text-gray-900 font-bold py-2.5 rounded-lg transition">
                Daftar Akun
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-gray-900 underline hover:text-yellow-600">
                Masuk di sini
            </a>
        </p>
    </div>
</div>
@endsection