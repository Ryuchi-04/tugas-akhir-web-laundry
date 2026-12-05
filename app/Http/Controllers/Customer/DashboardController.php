<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $customerOrders = Order::ownedBy((int) $request->user()->getKey());
        $groupedOrderCounts = (clone $customerOrders)
            ->select('order_status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        $orderCounts = collect(Order::ORDER_STATUSES)
            ->mapWithKeys(static fn (string $label, string $status): array => [$status => 0]);

        foreach ($groupedOrderCounts as $status => $count) {
            $orderCounts->put($status, (int) $count);
        }

        $totalOrders = (int) $groupedOrderCounts->sum();
        $recentOrders = (clone $customerOrders)
            ->with('details.service')
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('customer.dashboard', [
            'customer' => $request->user(),
            'orderCounts' => $orderCounts,
            'totalOrders' => $totalOrders,
            'recentOrders' => $recentOrders,
        ]);
    }
}
