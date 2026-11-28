<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status', 'active');

        $query = Order::with(['user', 'items'])
            ->latest();

        if ($status === 'active') {
            $query->whereNotIn('status', ['completed', 'rejected']);
        } elseif ($status === 'completed') {
            $query->where('status', 'completed');
        } elseif ($status === 'rejected') {
            $query->where('status', 'rejected');
        }

        $orders = $query->get();
        $pendingCount = Order::whereNotIn('status', ['completed', 'rejected'])->count();

        return view('staff.orders.index', compact('orders', 'status', 'pendingCount'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:accepted,preparing,ready_for_delivery,delivering,ready_for_pickup,completed,rejected'],
        ]);

        $order->update(['status' => $data['status']]);

        return back()->with('success', "Status pesanan {$order->order_number} diperbarui.");
    }

    public function updatePayment(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'payment_status' => ['required', 'in:unpaid,awaiting_verification,paid'],
        ]);

        $order->update(['payment_status' => $data['payment_status']]);

        return back()->with('success', "Status pembayaran {$order->order_number} diperbarui.");
    }
}
