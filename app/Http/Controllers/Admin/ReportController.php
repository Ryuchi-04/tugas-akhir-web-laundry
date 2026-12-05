<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        return $this->renderReport($request, false);
    }

    public function print(Request $request): View|RedirectResponse
    {
        return $this->renderReport($request, true);
    }

    private function renderReport(Request $request, bool $printMode): View|RedirectResponse
    {
        $filters = $request->validate([
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ]);
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            return back()
                ->withErrors(['end_date' => 'Tanggal akhir harus sama dengan atau sesudah tanggal awal.'])
                ->withInput();
        }

        $paymentQuery = Payment::query()
            ->whereHas('order.user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
            ->when($startDate, fn (Builder $query, string $date) => $query->whereDate('payment_date', '>=', $date))
            ->when($endDate, fn (Builder $query, string $date) => $query->whereDate('payment_date', '<=', $date));

        $totalTransactions = (clone $paymentQuery)->count();
        $totalIncome = (clone $paymentQuery)
            ->where('payment_status', Payment::STATUS_PAID)
            ->sum('amount');

        $paidByMethod = (clone $paymentQuery)
            ->where('payment_status', Payment::STATUS_PAID)
            ->select('payment_method')
            ->selectRaw('SUM(amount) as total')
            ->groupBy('payment_method')
            ->pluck('total', 'payment_method');
        $revenueByMethod = collect(Payment::METHODS)
            ->mapWithKeys(fn (string $label, string $method) => [
                $method => (float) $paidByMethod->get($method, 0),
            ]);
        foreach ($paidByMethod as $method => $amount) {
            if (! $revenueByMethod->has($method)) {
                $revenueByMethod->put($method, (float) $amount);
            }
        }

        $orderQuery = Order::query()
            ->whereHas('user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
            ->when($startDate, fn (Builder $query, string $date) => $query->whereDate('order_date', '>=', $date))
            ->when($endDate, fn (Builder $query, string $date) => $query->whereDate('order_date', '<=', $date));
        $groupedOrderCounts = (clone $orderQuery)
            ->select('order_status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('order_status')
            ->pluck('total', 'order_status');
        $orderCounts = collect(Order::ORDER_STATUSES)
            ->mapWithKeys(fn (string $label, string $status) => [$status => 0]);

        foreach ($groupedOrderCounts as $status => $count) {
            $orderCounts->put($status, (int) $count);
        }
        $totalOrders = $orderCounts->sum();

        $paymentsQuery = (clone $paymentQuery)
            ->with(['order.user'])
            ->orderByDesc('payment_date')
            ->orderByDesc('id');
        $payments = $printMode
            ? $paymentsQuery->get()
            : $paymentsQuery->paginate(15)->withQueryString();

        return view('admin.reports.index', compact(
            'printMode',
            'startDate',
            'endDate',
            'totalTransactions',
            'totalIncome',
            'totalOrders',
            'orderCounts',
            'revenueByMethod',
            'payments'
        ));
    }
}
