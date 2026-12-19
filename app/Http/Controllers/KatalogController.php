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

        $query = Produk::with('kategori');

        // Filter dari pill kategori (slug tunggal)
        if ($request->filled('kategori')) {
            $query->whereHas('kategori', fn ($q) => $q->where('slug',$request->kategori));
        }

        // Filter dari checkbox sidebar (array slug)
        if ($request->filled('kategoris') && is_array($request->kategoris)) {
            $query->whereHas('kategori', fn ($q) => $q->whereIn('slug',$request->kategoris));
        }

        // Pencarian nama / spesifikasi
        if ($request->filled('cari')) {
            $keyword =$request->cari;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "\%{$keyword}%")
                    ->orWhere('spesifikasi', 'like', "%{$keyword}%");
            });
        }

        // Filter rentang harga
        if ($request->filled('min_harga')) {
            $query->where('harga', '>=', (int)$request->min_harga);
        }
        if ($request->filled('max_harga')) {
            $query->where('harga', '<=', (int)$request->max_harga);
        }

        // Urutan produk
        match ($request->get('urutkan', 'terbaru')) {
            'termurah' => $query->orderBy('harga', 'asc'),
            'termahal' => $query->orderBy('harga', 'desc'),
            default => $query->latest(),
        };

        $produks =$query->paginate(12)->withQueryString();

        return view('katalog.index', compact('produks', 'kategoris'));
    }

    public function show(string $slug): View
    {
        $produk = Produk::with('kategori')->where('slug',$slug)->firstOrFail();

        $produkTerkait = Produk::with('kategori')
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->latest()
            ->take(4)
            ->get();

        return view('katalog.show', compact('produk', 'produkTerkait'));
    }
}