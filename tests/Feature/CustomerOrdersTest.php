<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerOrdersTest extends TestCase
{
    use DatabaseTransactions;

    public function test_customer_sees_only_their_orders_and_service_details(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $otherCustomer = $this->createUser(User::ROLE_CUSTOMER);
        $service = Service::create([
            'service_name' => 'Layanan Uji ' . Str::random(8),
            'description' => 'Layanan untuk pengujian.',
            'price' => 8000,
            'unit' => 'kg',
            'estimated_days' => 2,
            'is_active' => true,
        ]);
        $order = $this->createOrder($customer);
        $otherOrder = $this->createOrder($otherCustomer);

        OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 8000,
            'subtotal' => 16000,
        ]);

        $response = $this->actingAs($customer)->get(route('customer.orders.index'));

        $response->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee($service->service_name)
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee(route('customer.orders.show', $order))
            ->assertDontSee($otherOrder->invoice_number);
    }

    public function test_customer_can_view_their_order_detail_and_service_quantity(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $service = Service::create([
            'service_name' => 'Detail Uji ' . Str::random(8),
            'description' => 'Layanan detail untuk pengujian.',
            'price' => 8000,
            'unit' => 'kg',
            'estimated_days' => 2,
            'is_active' => true,
        ]);
        $order = $this->createOrder($customer);

        OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 8000,
            'subtotal' => 16000,
        ]);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $order))
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee($service->service_name)
            ->assertSee('2')
            ->assertSee('kg')
            ->assertSee('Rp 8.000')
            ->assertSee('Rp 16.000')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Kembali ke Pesanan Saya');
    }

    public function test_customer_cannot_view_another_customers_order_detail(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $otherCustomer = $this->createUser(User::ROLE_CUSTOMER);
        $otherOrder = $this->createOrder($otherCustomer);

        $this->actingAs($customer)
            ->get(route('customer.orders.show', $otherOrder))
            ->assertNotFound();
    }

    public function test_admin_cannot_access_customer_orders(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer);

        $this->actingAs($admin)
            ->get(route('customer.orders.index'))
            ->assertForbidden();

        $this->get(route('customer.orders.show', $order))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'Pengguna ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => Str::random(20),
            'role' => $role,
        ]);
    }

    private function createOrder(User $user): Order
    {
        return Order::create([
            'invoice_number' => 'TEST-' . Str::upper(Str::random(20)),
            'user_id' => $user->id,
            'order_date' => now()->toDateString(),
            'estimated_completion' => now()->addDays(2)->toDateString(),
            'total_price' => 16000,
            'payment_status' => Order::PAY_UNPAID,
            'order_status' => Order::STATUS_PENDING,
        ]);
    }
}
