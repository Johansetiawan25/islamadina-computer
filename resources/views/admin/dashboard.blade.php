@extends('layouts.admin')

@section('title', 'Dashboard Admin - Islamadina Computer')
@section('header', 'Ringkasan Toko')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <p class="text-xs font-semibold uppercase text-gray-500">Total Kategori</p>
        <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ \App\Models\Kategori::count() }}</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <p class="text-xs font-semibold uppercase text-gray-500">Total Produk</p>
        <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ \App\Models\Produk::count() }}</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <p class="text-xs font-semibold uppercase text-gray-500">Total Pelanggan</p>
        <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ \App\Models\User::where('role', 'pelanggan')->count() }}</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <p class="text-xs font-semibold uppercase text-gray-500">Total Pesanan</p>
        <p class="text-3xl font-extrabold text-gray-900 mt-2">{{ \App\Models\Pesanan::count() }}</p>
    </div>
</div>

<div class="bg-gray-900 text-white rounded-2xl p-6 border-l-8 border-yellow-400">
    <h2 class="text-lg font-bold text-yellow-400">Manajemen Katalog Aktif</h2>
    <p class="text-sm text-gray-300 mt-1">
        Silakan kelola data kategori dan produk melalui menu di samping kiri. Modul pengelolaan pesanan, pengiriman Biteship, pembayaran Midtrans, dan laporan penjualan akan ditambahkan pada Tahap 3.
    </p>
</div>
@endsection