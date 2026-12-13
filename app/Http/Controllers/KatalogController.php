<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KatalogController extends Controller
{
    public function index(Request $request): View
    {
        $kategoris = Kategori::withCount('produks')->orderBy('nama_kategori')->get();

        $query = Produk::with('kategori')->latest();

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('cari')) {
            $keyword = $request->cari;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "%{$keyword}%")
                    ->orWhere('spesifikasi', 'like', "%{$keyword}%");
            });
        }

        $produks = $query->paginate(12)->withQueryString();

        return view('katalog.index', compact('produks', 'kategoris'));
    }

    public function show(string $slug): View
    {
        $produk = Produk::with('kategori')->where('slug', $slug)->firstOrFail();

        $produkTerkait = Produk::with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->latest()
            ->take(4)
            ->get();

        return view('katalog.show', compact('produk', 'produkTerkait'));
    }
}