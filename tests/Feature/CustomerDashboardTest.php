<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerDashboardTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_shows_only_the_authenticated_customers_order_summary(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Dashboard Customer');
        $otherCustomer = $this->createUser(User::ROLE_CUSTOMER, 'Other Dashboard Customer');
        $service = Service::create([
            'service_name' => 'Dashboard Service ' . Str::random(8),
            'description' => 'Service for dashboard test.',
            'price' => 8000,
            'unit' => 'kg',
            'estimated_days' => 2,
            'is_active' => true,
        ]);
        $pendingOrder = $this->createOrder($customer, Order::STATUS_PENDING);
        $washingOrder = $this->createOrder($customer, Order::STATUS_WASHING);
        $otherOrder = $this->createOrder($otherCustomer, Order::STATUS_DONE);

        OrderDetail::create([
            'order_id' => $pendingOrder->id,
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 8000,
            'subtotal' => 16000,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertViewHas('totalOrders', 2)
            ->assertViewHas('orderCounts', function ($counts): bool {
                return $counts[Order::STATUS_PENDING] === 1
                    && $counts[Order::STATUS_WASHING] === 1
                    && $counts[Order::STATUS_DONE] === 0;
            })
            ->assertSee($customer->name)
            ->assertSee($customer->email)
            ->assertSee('Test address')
            ->assertSee($pendingOrder->invoice_number)
            ->assertSee($washingOrder->invoice_number)
            ->assertSee($service->service_name)
            ->assertDontSee($otherCustomer->name)
            ->assertDontSee($otherOrder->invoice_number)
            ->assertDontSee('dibangun pada Tahap');
    }

    public function test_dashboard_requires_customer_role(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);

        $this->get(route('customer.dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }

    public function test_dashboard_shows_an_appropriate_empty_state_when_customer_has_no_orders(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertViewHas('totalOrders', 0)
            ->assertSee('Belum ada pesanan')
            ->assertSee('Jelajahi layanan');
    }

    private function createUser(string $role, ?string $name = null): User
    {
        return User::create([
            'name' => $name ?? 'Dashboard ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => Str::random(20),
            'phone' => '081234567890',
            'address' => 'Test address',
            'role' => $role,
        ]);
    }

    private function createOrder(User $customer, string $status): Order
    {
        return Order::create([
            'invoice_number' => 'INV-DASH-CUSTOMER-' . Str::upper(Str::random(10)),
            'user_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'total_price' => 16000,
            'payment_status' => Order::PAY_UNPAID,
            'order_status' => $status,
        ]);
    }
}
