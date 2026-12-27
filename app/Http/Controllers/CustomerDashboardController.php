<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('pizza')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.customer', compact('orders'));
    }

    public function ordersJson(): JsonResponse
    {
        $orders = Order::with('pizza')
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get()
            ->map(fn ($o) => [
                'id' => $o->id,
                'pizza' => __($o->pizza->name),
                'quantity' => $o->quantity,
                'total' => number_format($o->total(), 2),
                'placed_at' => $o->created_at->format('h:i A'),
                'status' => $o->status,
                'status_label' => __($o->status),
            ]);

        return response()->json($orders);
    }
}
