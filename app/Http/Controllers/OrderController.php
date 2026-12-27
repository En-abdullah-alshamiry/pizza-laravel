<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request): RedirectResponse
    {
        Order::create([
            'user_id' => auth()->id(),
            'pizza_id' => $request->pizza_id,
            'quantity' => $request->quantity,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('dashboard.customer')
            ->with('success', __('Order placed! It is being prepared.'));
    }
}
