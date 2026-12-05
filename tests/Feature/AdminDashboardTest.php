<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_uses_customer_orders_and_confirmed_payments_from_the_database(): void
    {
        $initialCustomers = User::customers()->count();
        $customerOrders = Order::query()
            ->whereHas('user', fn ($query) => $query->where('role', User::ROLE_CUSTOMER));
        $initialOrders = (clone $customerOrders)->count();
        $initialProcessingOrders = (clone $customerOrders)->inProgress()->count();
        $initialCompletedOrders = (clone $customerOrders)
            ->where('order_status', Order::STATUS_DONE)
            ->count();

        $customerPayments = Payment::query()
            ->whereHas('order.user', fn ($query) => $query->where('role', User::ROLE_CUSTOMER));
        $initialRevenue = (float) (clone $customerPayments)
            ->where('payment_status', Payment::STATUS_PAID)
            ->sum('amount');

        $chartStart = today()->subDays(6)->startOfDay();
        $chartEnd = $chartStart->copy()->addDays(6)->endOfDay();
        $initialChartRevenue = (float) (clone $customerPayments)
            ->where('payment_status', Payment::STATUS_PAID)
            ->whereBetween('payment_date', [$chartStart, $chartEnd])
            ->sum('amount');

        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $processingOrder = $this->createOrder($customer, Order::STATUS_WASHING);
        $completedOrder = $this->createOrder($customer, Order::STATUS_DONE);
        $adminOrder = $this->createOrder($admin, Order::STATUS_DONE);

        $paidPayment = $this->createPayment(
            $processingOrder,
            Payment::STATUS_PAID,
            7500,
            now()->subDay()
        );
        $waitingPayment = $this->createPayment(
            $processingOrder,
            Payment::STATUS_WAITING,
            20000,
            now()
        );
        $rejectedPayment = $this->createPayment(
            $completedOrder,
            Payment::STATUS_REJECTED,
            50000,
            now()
        );
        $adminPayment = $this->createPayment(
            $adminOrder,
            Payment::STATUS_PAID,
            90000,
            now()
        );

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalCustomers', $initialCustomers + 1)
            ->assertViewHas('totalOrders', $initialOrders + 2)
            ->assertViewHas('processingOrders', $initialProcessingOrders + 1)
            ->assertViewHas('completedOrders', $initialCompletedOrders + 1)
            ->assertViewHas('totalRevenue', fn ($total) => (float) $total === $initialRevenue + 7500.0)
            ->assertViewHas('revenueChart', function ($chart) use ($initialChartRevenue): bool {
                return abs((float) $chart->sum('amount') - ($initialChartRevenue + 7500.0)) < 0.001;
            })
            ->assertViewHas('recentPayments', function ($payments) use ($paidPayment, $waitingPayment, $rejectedPayment, $adminPayment): bool {
                $ids = $payments->pluck('id');

                return $ids->contains($paidPayment->id)
                    && $ids->contains($waitingPayment->id)
                    && $ids->contains($rejectedPayment->id)
                    && ! $ids->contains($adminPayment->id);
            })
            ->assertSee('Pendapatan harian')
            ->assertSee('Status pesanan')
            ->assertSee('Transaksi terbaru')
            ->assertSee($paidPayment->transaction_number)
            ->assertSee($waitingPayment->transaction_number)
            ->assertDontSee($adminOrder->invoice_number);
    }

    public function test_dashboard_is_restricted_to_admins(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Dashboard Test',
            'email' => Str::uuid() . '@example.test',
            'password' => 'dashboard-test-password',
            'role' => $role,
        ]);
    }

    private function createOrder(User $user, string $status): Order
    {
        return Order::create([
            'invoice_number' => 'INV-DASH-' . strtoupper(Str::random(10)),
            'user_id' => $user->id,
            'order_date' => now()->toDateString(),
            'total_price' => 100000,
            'order_status' => $status,
            'payment_status' => Order::PAY_UNPAID,
        ]);
    }

    private function createPayment(Order $order, string $status, float $amount, mixed $date): Payment
    {
        return Payment::create([
            'order_id' => $order->id,
            'payment_method' => Payment::METHOD_TRANSFER,
            'amount' => $amount,
            'payment_date' => $date,
            'payment_status' => $status,
        ]);
    }
}
