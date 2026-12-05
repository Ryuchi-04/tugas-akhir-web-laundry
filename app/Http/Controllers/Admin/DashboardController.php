<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $customerOrders = Order::query()
            ->whereHas('user', static fn(Builder $query) => $query->where('role', User::ROLE_CUSTOMER));
        $customerPayments = Payment::query()
            ->whereHas('order.user', static fn(Builder $query) => $query->where('role', User::ROLE_CUSTOMER));

        $totalCustomers = User::customers()->count();
        $totalOrders = (clone $customerOrders)->count();
        $processingOrders = (clone $customerOrders)->inProgress()->count();
        $completedOrders = (clone $customerOrders)
            ->where('order_status', Order::STATUS_DONE)
            ->count();
        $groupedOrderCounts = (clone $customerOrders)
            ->select('order_status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('order_status')
            ->pluck('total', 'order_status');
        $orderCounts = collect(Order::ORDER_STATUSES)
            ->mapWithKeys(static fn(string $label, string $status): array => [$status => 0]);

        foreach ($groupedOrderCounts as $status => $count) {
            $orderCounts->put($status, (int) $count);
        }

        $totalRevenue = (clone $customerPayments)
            ->where('payment_status', Payment::STATUS_PAID)
            ->sum('amount');

        $chartStart = today()->subDays(6)->startOfDay();
        $chartEnd = $chartStart->copy()->addDays(6)->endOfDay();
        $dailyPaidRevenue = (clone $customerPayments)
            ->where('payment_status', Payment::STATUS_PAID)
            ->whereBetween('payment_date', [$chartStart, $chartEnd])
            ->selectRaw('DATE(payment_date) as payment_day, SUM(amount) as total')
            ->groupBy('payment_day')
            ->pluck('total', 'payment_day');

        $revenueChart = collect(range(0, 6))->map(static function (int $offset) use ($chartStart, $dailyPaidRevenue): array {
            $date = $chartStart->copy()->addDays($offset);

            return [
                'date' => $date,
                'amount' => (float) $dailyPaidRevenue->get($date->toDateString(), 0),
            ];
        });
        $chartMax = max(1.0, (float) $revenueChart->max('amount'));
        $hasRevenueData = $revenueChart->contains(static fn(array $point): bool => $point['amount'] > 0);

        $recentPayments = (clone $customerPayments)
            ->with(['order.user'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('admin.dashboard', compact(
            'totalCustomers',
            'totalOrders',
            'processingOrders',
            'completedOrders',
            'orderCounts',
            'totalRevenue',
            'revenueChart',
            'chartMax',
            'hasRevenueData',
            'recentPayments'
        ));
    }
}
