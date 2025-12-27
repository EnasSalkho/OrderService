<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        return Order::all();
    }

    public function store(Request $request)
    {
        $this->authorize('create', Order::class);

        return Order::create([
            'user_id' => $request->user_id,
            'status'  => 'pending',
        ]);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        return $order;
    }

    public function update(Request $request, Order $order)
    {
        $this->authorize('update', $order);

        $order->update($request->only('status'));
        return $order;
    }

    public function destroy(Order $order)
    {
        $this->authorize('delete', $order);

        $order->delete();
        return response()->noContent();
    }

}
