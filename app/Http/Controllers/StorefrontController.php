<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\StoreSettings;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        $settings = StoreSettings::current();
        $categories = Category::withCount(['products' => fn ($q) => $q->where('is_available', true)])->get();
        $products = Product::with('category')
            ->where('is_available', true)
            ->when($request->category, fn ($q, $cat) => $q->where('category_id', $cat))
            ->when($request->search, fn ($q, $s) => $q->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                    ->orWhereHas('category', fn ($q) => $q->where('name', 'like', "%$s%"));
            }))
            ->orderByDesc('sold_count')
            ->get();

        $cartCount = 0;
        $activeOrder = null;

        if (auth()->check()) {
            $cart = auth()->user()->cart()->with('items')->first();
            $cartCount = $cart ? $cart->items->sum('quantity') : 0;

            $activeOrder = Order::where('user_id', auth()->id())
                ->whereNotIn('status', ['completed', 'rejected'])
                ->with('items')
                ->latest()
                ->first();
        }

        return view('storefront.index', compact(
            'settings', 'categories', 'products', 'cartCount', 'activeOrder'
        ));
    }

    public function orders(): View
    {
        $orders = Order::where('user_id', auth()->id())
            ->with('items')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }
}
