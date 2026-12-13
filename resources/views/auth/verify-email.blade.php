@extends('layouts.app')

@section('title', 'Verifikasi Email - Islamadina Computer')

@section('content')
<div class="max-w-lg mx-auto px-4 py-14">
    <div class="bg-white rounded-2xl border border-gray-200 p-8 text-center shadow-sm">
        <div class="w-14 h-14 rounded-full bg-yellow-400 text-gray-900 font-extrabold text-xl flex items-center justify-center mx-auto mb-4">
            @
        </div>
        <h1 class="text-2xl font-extrabold text-gray-900">Verifikasi Alamat Email Anda</h1>
        <p class="text-sm text-gray-600 mt-2 leading-relaxed">
            Tautan verifikasi telah dikirimkan ke alamat email <strong>{{ auth()->user()->email }}</strong>. Silakan periksa kotak masuk atau folder spam sebelum melakukan transaksi.
        </p>

        <form action="{{ route('verification.send') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit"
                    class="bg-gray-900 hover:bg-gray-800 text-yellow-400 font-bold text-sm px-6 py-2.5 rounded-lg transition">
                Kirim Ulang Tautan Verifikasi
            </button>
        </form>
    </div>
</div>
@endsection