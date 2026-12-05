<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Order::ORDER_STATUSES))],
        ]);
        $search = trim($filters['search'] ?? '');

        $orders = Order::query()
            ->whereHas('user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
            ->with('user')
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->where(function (Builder $query) use ($search) {
                    $query->where('invoice_number', 'like', '%' . $search . '%')
                        ->orWhereHas('user', fn (Builder $userQuery) => $userQuery
                            ->where('name', 'like', '%' . $search . '%'));
                });
            })
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('order_status', $status))
            ->orderByDesc('order_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'filters'));
    }

    public function show(Order $order): View
    {
        $order = Order::query()
            ->whereKey($order->getKey())
            ->whereHas('user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
            ->firstOrFail();
        $order->load([
            'user',
            'details.service',
            'payments' => fn (HasMany $query) => $query->orderByDesc('payment_date')->orderByDesc('id'),
            'statusHistories.changer',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'order_status' => ['required', Rule::in(array_keys(Order::ORDER_STATUSES))],
        ], [
            'order_status.required' => 'Status pesanan wajib dipilih.',
            'order_status.in' => 'Status pesanan tidak valid.',
        ]);

        $orderId = $order->getKey();
        $adminId = (int) $request->user()->getKey();
        $newStatus = $data['order_status'];

        $changed = DB::transaction(function () use ($orderId, $adminId, $newStatus): bool {
            $order = Order::query()
                ->whereKey($orderId)
                ->whereHas('user', fn (Builder $query) => $query->where('role', User::ROLE_CUSTOMER))
                ->lockForUpdate()
                ->firstOrFail();
            $previousStatus = $order->order_status;

            if ($previousStatus === $newStatus) {
                return false;
            }

            $order->order_status = $newStatus;
            $order->save();

            OrderStatusHistory::create([
                'order_id' => $order->getKey(),
                'changed_by' => $adminId,
                'status' => $newStatus,
                'description' => 'Status diubah dari '
                    . (Order::ORDER_STATUSES[$previousStatus] ?? $previousStatus)
                    . ' menjadi '
                    . Order::ORDER_STATUSES[$newStatus]
                    . '.',
            ]);

            return true;
        });

        return redirect()
            ->route('admin.orders.show', $orderId)
            ->with(
                $changed ? 'status' : 'info',
                $changed ? 'Status pesanan berhasil diperbarui.' : 'Status pesanan tidak berubah.'
            );
    }
}
