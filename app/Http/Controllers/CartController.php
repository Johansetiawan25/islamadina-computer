<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $items = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $subtotal = $items->sum(function ($item) {
            return $item->product->harga * $item->quantity;
        });

        return view('keranjang.index', compact('items', 'subtotal'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:produks,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'action' => ['nullable', 'in:add,buy_now'],
        ]);

        $product = Produk::findOrFail($validated['product_id']);
        $stok = $product->stok;

        if ($stok < 1) {
            return back()->withErrors(['quantity' => 'Maaf, stok produk ini sedang habis.']);
        }

        $cart = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        $newQty = ($cart ? $cart->quantity : 0) + $validated['quantity'];

        if ($newQty > $stok) {
            return back()->withErrors([
                'quantity' => "Jumlah melebihi stok tersedia (maksimal {$stok} unit).",
            ]);
        }

        if ($cart) {
            $cart->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
            ]);
        }

        if (($validated['action'] ?? 'add') === 'buy_now') {
            return redirect()->route('cart.index');
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $stok = $cart->product->stok;

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', "max:{$stok}"],
        ]);

        $cart->update(['quantity' => $validated['quantity']]);

        return back()->with('success', 'Jumlah produk diperbarui.');
    }

    public function destroy(Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}