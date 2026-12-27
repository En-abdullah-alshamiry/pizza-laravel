<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard');
    }

    public function ordersJson(): JsonResponse
    {
        $allOrders = Order::with(['pizza', 'user'])
            ->orderByDesc('created_at')
            ->get();

        $today = now()->startOfDay();
        $todayOrders = $allOrders->where('created_at', '>=', $today);

        $stats = [
            'pending' => $allOrders->where('status', 'pending')->count(),
            'approved_today' => $todayOrders->where('status', 'approved')->count(),
            'total_today' => $todayOrders->count(),
            'revenue_today' => number_format(
                $todayOrders->where('status', 'approved')->sum(fn ($o) => $o->total()),
                0
            ),
        ];

        $orders = $allOrders->map(fn ($o) => [
            'id' => $o->id,
            'customer' => $o->user->name,
            'pizza' => __($o->pizza->name),
            'quantity' => $o->quantity,
            'total' => number_format($o->total(), 2),
            'placed_at' => $o->created_at->format('h:i A'),
            'status' => $o->status,
            'status_label' => __($o->status),
        ])->values();

        return response()->json([
            'stats' => $stats,
            'orders' => $orders,
        ]);
    }

    public function approve(Request $request, Order $order): RedirectResponse|JsonResponse
    {
        if ($order->status === 'pending') {
            $order->update(['status' => 'approved']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => __('Order #:id approved.', ['id' => $order->id]),
                'order' => $order,
            ]);
        }

        return back()->with('success', __('Order #:id approved.', ['id' => $order->id]));
    }
}
