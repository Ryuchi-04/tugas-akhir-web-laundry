<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransactionHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $statuses = Order::PAYMENT_STATUSES + [
            Payment::STATUS_REJECTED => Payment::STATUSES[Payment::STATUS_REJECTED],
        ];
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys($statuses))],
        ]);

        $search = trim($filters['search'] ?? '');
        $transactionId = null;
        if ($search !== '' && preg_match('/^(?:TRX-)?(\d+)$/i', $search, $matches)) {
            $transactionId = (int) $matches[1];
        }

        $payments = Payment::query()
            ->whereHas('order', fn (Builder $query) => $query->where('user_id', (int) $request->user()->getKey()))
            ->with(['order.details.service'])
            ->when($search !== '', function (Builder $query) use ($search, $transactionId) {
                $query->where(function (Builder $searchQuery) use ($search, $transactionId) {
                    if ($transactionId !== null) {
                        $searchQuery->whereKey($transactionId);
                    }

                    $searchQuery->orWhereHas('order', function (Builder $orderQuery) use ($search) {
                        $orderQuery
                            ->where('invoice_number', 'like', '%' . $search . '%')
                            ->orWhereHas('details.service', fn (Builder $serviceQuery) => $serviceQuery
                                ->where('service_name', 'like', '%' . $search . '%'));
                    });
                });
            })
            ->when($filters['status'] ?? null, function (Builder $query, string $status) {
                if ($status === Order::PAY_UNPAID) {
                    return $query->whereHas('order', fn (Builder $orderQuery) => $orderQuery
                        ->where('payment_status', Order::PAY_UNPAID));
                }

                return $query->where('payment_status', $status);
            })
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('customer.history.index', compact('payments', 'filters', 'statuses'));
    }

    public function show(Request $request, Payment $payment): View
    {
        $payment = Payment::query()
            ->with(['order.user', 'order.details.service'])
            ->whereKey($payment->getKey())
            ->whereHas('order', fn (Builder $query) => $query->where('user_id', (int) $request->user()->getKey()))
            ->firstOrFail();

        return view('customer.history.show', compact('payment'));
    }
}
