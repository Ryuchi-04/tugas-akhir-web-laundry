<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Payment::STATUSES))],
            'method' => ['nullable', Rule::in(array_keys(Payment::METHODS))],
        ]);
        $search = trim($filters['search'] ?? '');
        $transactionId = null;
        if ($search !== '' && preg_match('/^(?:TRX-)?(\d+)$/i', $search, $matches)) {
            $transactionId = (int) $matches[1];
        }

        $payments = Payment::query()
            ->whereHas('order.user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
            ->with(['order.user'])
            ->when($search !== '', function (Builder $query) use ($search, $transactionId) {
                $query->where(function (Builder $searchQuery) use ($search, $transactionId) {
                    if ($transactionId !== null) {
                        $searchQuery->whereKey($transactionId);
                    }

                    $searchQuery->orWhereHas('order', function (Builder $orderQuery) use ($search) {
                        $orderQuery
                            ->where('invoice_number', 'like', '%' . $search . '%')
                            ->orWhereHas('user', fn (Builder $userQuery) => $userQuery
                                ->where('name', 'like', '%' . $search . '%'));
                    });
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('payment_status', $status))
            ->when($filters['method'] ?? null, fn (Builder $query, string $method) => $query->where('payment_method', $method))
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'filters'));
    }

    public function show(Payment $payment): View
    {
        $payment = Payment::query()
            ->whereKey($payment->getKey())
            ->whereHas('order.user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
            ->with([
                'order.user',
                'order.details.service',
                'order.payments' => fn (HasMany $query) => $query
                    ->orderByDesc('payment_date')
                    ->orderByDesc('id'),
            ])
            ->firstOrFail();

        return view('admin.payments.show', compact('payment'));
    }

    public function updateStatus(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Payment::STATUS_PAID, Payment::STATUS_REJECTED])],
        ], [
            'status.required' => 'Status pembayaran wajib dipilih.',
            'status.in' => 'Status pembayaran tidak valid.',
        ]);

        $paymentId = $payment->getKey();
        $orderId = $payment->order_id;
        $newStatus = $data['status'];
        $result = DB::transaction(function () use ($paymentId, $orderId, $newStatus): string {
            $order = Order::query()
                ->whereKey($orderId)
                ->whereHas('user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
                ->lockForUpdate()
                ->firstOrFail();
            $payment = Payment::query()
                ->whereKey($paymentId)
                ->where('order_id', $order->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->payment_status !== Payment::STATUS_WAITING) {
                return 'already_processed';
            }

            if ($newStatus === Payment::STATUS_PAID) {
                $paidAmount = (float) Payment::query()
                    ->where('order_id', $order->getKey())
                    ->where('payment_status', Payment::STATUS_PAID)
                    ->sum('amount');

                if (round($paidAmount + (float) $payment->amount, 2) > round((float) $order->total_price, 2)) {
                    return 'exceeds_order_total';
                }
            }

            $payment->payment_status = $newStatus;
            $payment->save();

            $paidAmount = (float) Payment::query()
                ->where('order_id', $order->getKey())
                ->where('payment_status', Payment::STATUS_PAID)
                ->sum('amount');
            $hasWaitingPayment = Payment::query()
                ->where('order_id', $order->getKey())
                ->where('payment_status', Payment::STATUS_WAITING)
                ->exists();
            $totalPrice = (float) $order->total_price;

            if ($totalPrice > 0 && round($paidAmount, 2) >= round($totalPrice, 2)) {
                $orderPaymentStatus = Order::PAY_PAID;
            } elseif ($hasWaitingPayment) {
                $orderPaymentStatus = Order::PAY_WAITING;
            } else {
                $orderPaymentStatus = Order::PAY_UNPAID;
            }

            if ($order->payment_status !== $orderPaymentStatus) {
                $order->payment_status = $orderPaymentStatus;
                $order->save();
            }

            return 'updated';
        });

        if ($result !== 'updated') {
            $message = $result === 'exceeds_order_total'
                ? 'Pembayaran tidak dapat dikonfirmasi karena jumlahnya melebihi sisa tagihan.'
                : 'Hanya pembayaran yang menunggu konfirmasi yang dapat diproses.';

            return redirect()
                ->route('admin.payments.show', $paymentId)
                ->with('error', $message);
        }

        $message = $newStatus === Payment::STATUS_PAID
            ? 'Pembayaran berhasil dikonfirmasi.'
            : 'Pembayaran berhasil ditolak.';

        return redirect()
            ->route('admin.payments.show', $paymentId)
            ->with('status', $message);
    }
}
