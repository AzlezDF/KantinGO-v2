<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StoreSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $cart = auth()->user()->cart()->with(['items.product'])->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Keranjang masih kosong.');
        }

        $settings = StoreSettings::current();

        return view('checkout.index', compact('cart', 'settings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'fulfillment_method' => ['required', 'in:pickup,delivery'],
            'location_block' => ['required_if:fulfillment_method,delivery', 'nullable', 'string'],
            'location_room' => ['required_if:fulfillment_method,delivery', 'nullable', 'string'],
            'payment_method' => ['required', 'in:cash,qris'],
            'notes' => ['nullable', 'string', 'max:200'],
        ]);

        $cart = auth()->user()->cart()->with(['items.product'])->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Keranjang masih kosong.');
        }

        $total = $cart->items->sum(fn ($item) => $item->quantity * $item->product->price);

        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => Order::generateOrderNumber(),
            'status' => 'awaiting_confirmation',
            'fulfillment_method' => $data['fulfillment_method'],
            'location_block' => $data['location_block'] ?? null,
            'location_room' => $data['location_room'] ?? null,
            'total' => $total,
            'payment_method' => $data['payment_method'],
            'payment_status' => 'unpaid',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($cart->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ]);

            $item->product->decrement('stock', $item->quantity);
            $item->product->increment('sold_count', $item->quantity);
        }

        $cart->items()->delete();

        return redirect()->route('orders.index')->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
    }
}
