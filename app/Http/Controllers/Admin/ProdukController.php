<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(Request $request): View
    {
        $query = Produk::with('kategori')->latest();

        if ($request->filled('cari')) {
            $query->where('nama_produk', 'like', '%' . $request->cari . '%');
        }

        $produks = $query->paginate(10)->withQueryString();

        return view('admin.produk.index', compact('produks'));
    }

    public function create(): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama_produk' => ['required', 'string', 'max:200'],
            'harga' => ['required', 'integer', 'min:1000'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat' => ['required', 'integer', 'min:1'],
            'spesifikasi' => ['required', 'string'],
            'foto_produk' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $pathFoto = $request->file('foto_produk')->store('produks', 'public');

        Produk::create([
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'slug' => Str::slug($validated['nama_produk']) . '-' . strtolower(Str::random(5)),
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'berat' => $validated['berat'],
            'spesifikasi' => $validated['spesifikasi'],
            'foto_produk' => $pathFoto,
        ]);

        return redirect()->route('admin.produk.index')->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategoris,id'],
            'nama_produk' => ['required', 'string', 'max:200'],
            'harga' => ['required', 'integer', 'min:1000'],
            'stok' => ['required', 'integer', 'min:0'],
            'berat' => ['required', 'integer', 'min:1'],
            'spesifikasi' => ['required', 'string'],
            'foto_produk' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $dataUpdate = [
            'kategori_id' => $validated['kategori_id'],
            'nama_produk' => $validated['nama_produk'],
            'harga' => $validated['harga'],
            'stok' => $validated['stok'],
            'berat' => $validated['berat'],
            'spesifikasi' => $validated['spesifikasi'],
        ];

        if ($produk->nama_produk !== $validated['nama_produk']) {
            $dataUpdate['slug'] = Str::slug($validated['nama_produk']) . '-' . strtolower(Str::random(5));
        }

        if ($request->hasFile('foto_produk')) {
            if ($produk->foto_produk && Storage::disk('public')->exists($produk->foto_produk)) {
                Storage::disk('public')->delete($produk->foto_produk);
            }
            $dataUpdate['foto_produk'] = $request->file('foto_produk')->store('produks', 'public');
        }

        $produk->update($dataUpdate);

        return redirect()->route('admin.produk.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->detailPesanans()->exists()) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah tercatat pada riwayat pesanan.');
        }

        if ($produk->foto_produk && Storage::disk('public')->exists($produk->foto_produk)) {
            Storage::disk('public')->delete($produk->foto_produk);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}