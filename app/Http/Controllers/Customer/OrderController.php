<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::ownedBy((int) $request->user()->getKey())
            ->with('details.service')
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('customer.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $order = Order::ownedBy((int) $request->user()->getKey())
            ->whereKey($order->getKey())
            ->with('details.service')
            ->firstOrFail();

        return view('customer.orders.show', compact('order'));
    }
}
