<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\StoreSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function show(): View
    {
        $cart = auth()->user()->cart()->with(['items.product.category'])->first();
        $settings = StoreSettings::current();

        return view('cart.index', compact('cart', 'settings'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate(['product_id' => ['required', 'exists:products,id']]);

        $product = Product::findOrFail($request->product_id);
        $settings = StoreSettings::current();

        if (! $settings->is_open) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Kantin sedang tutup.'], 422);
            }

            return back()->with('error', 'Kantin sedang tutup.');
        }

        if ($product->stock <= 0) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Stok habis.'], 422);
            }

            return back()->with('error', 'Stok habis.');
        }

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);
        $item = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        $cartCount = $cart->items()->sum('quantity');

        if ($request->wantsJson()) {
            return response()->json(['message' => "{$product->name} masuk ke keranjang.", 'cart_count' => $cartCount]);
        }

        return back()->with('success', "{$product->name} masuk ke keranjang.");
    }

    public function update(Request $request, CartItem $cartItem): JsonResponse|RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);

        $request->validate(['quantity' => ['required', 'integer', 'min:0', 'max:99']]);

        if ($request->quantity == 0) {
            $cartItem->delete();
        } else {
            $cartItem->update(['quantity' => $request->quantity]);
        }

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Keranjang diperbarui.']);
        }

        return back();
    }

    public function destroy(CartItem $cartItem): JsonResponse|RedirectResponse
    {
        abort_unless($cartItem->cart->user_id === auth()->id(), 403);
        $cartItem->delete();

        if (request()->wantsJson()) {
            return response()->json(['message' => 'Item dihapus.']);
        }

        return back();
    }
}
