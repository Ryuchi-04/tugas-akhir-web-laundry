<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_search_orders_by_invoice_or_customer_and_filter_status(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Order Search Customer');
        $order = $this->createOrder($customer, Order::STATUS_PENDING);
        $otherOrder = $this->createOrder($customer, Order::STATUS_ACCEPTED);

        $this->actingAs($admin)
            ->get(route('admin.orders.index', [
                'search' => $order->invoice_number,
                'status' => Order::STATUS_PENDING,
            ]))
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee($customer->name)
            ->assertDontSee($otherOrder->invoice_number);

        $this->get(route('admin.orders.index', [
            'search' => 'Order Search Customer',
            'status' => Order::STATUS_ACCEPTED,
        ]))
            ->assertOk()
            ->assertSee($otherOrder->invoice_number)
            ->assertDontSee($order->invoice_number);
    }

    public function test_admin_order_detail_shows_services_payment_and_status_history(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Detail Order Customer');
        $service = $this->createService();
        $order = $this->createOrder($customer, Order::STATUS_WASHING);
        OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $service->id,
            'quantity' => 2,
            'unit_price' => 8000,
            'subtotal' => 16000,
        ]);
        Payment::create([
            'order_id' => $order->id,
            'payment_method' => Payment::METHOD_TRANSFER,
            'amount' => 16000,
            'payment_date' => now(),
            'payment_status' => Payment::STATUS_WAITING,
        ]);
        OrderStatusHistory::create([
            'order_id' => $order->id,
            'changed_by' => $admin->id,
            'status' => Order::STATUS_WASHING,
            'description' => 'Pesanan mulai dicuci.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee($order->invoice_number)
            ->assertSee($customer->name)
            ->assertSee($service->service_name)
            ->assertSee('Transfer')
            ->assertSee('Menunggu Konfirmasi')
            ->assertSee('Pesanan mulai dicuci.')
            ->assertSee('data-confirm="Status pesanan akan diperbarui.', false);
    }

    public function test_only_admin_can_access_order_management_routes(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer, Order::STATUS_PENDING);
        $adminOrder = $this->createOrder($this->createUser(User::ROLE_ADMIN), Order::STATUS_PENDING);

        $this->get(route('admin.orders.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.orders.index'))
            ->assertForbidden();

        $this->get(route('admin.orders.show', $order))
            ->assertForbidden();

        $this->actingAs($this->createUser(User::ROLE_ADMIN))
            ->get(route('admin.orders.show', $adminOrder))
            ->assertNotFound();
    }

    public function test_status_changes_are_saved_audited_and_visible_to_customer(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer, Order::STATUS_PENDING);

        $this->actingAs($admin)
            ->patch(route('admin.orders.status.update', $order), [
                'order_status' => Order::STATUS_WASHING,
            ])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHas('status', 'Status pesanan berhasil diperbarui.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => Order::STATUS_WASHING,
        ]);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'changed_by' => $admin->id,
            'status' => Order::STATUS_WASHING,
            'description' => 'Status diubah dari Menunggu Konfirmasi menjadi Sedang Dicuci.',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.orders.index'))
            ->assertOk()
            ->assertSee('Sedang Dicuci');
    }

    public function test_cancellation_requires_confirmation_in_the_form_and_is_saved(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer, Order::STATUS_PENDING);

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Dibatalkan')
            ->assertSee('data-confirm="Status pesanan akan diperbarui.', false);

        $this->patch(route('admin.orders.status.update', $order), [
            'order_status' => Order::STATUS_CANCELLED,
        ])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHas('status', 'Status pesanan berhasil diperbarui.');

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'order_status' => Order::STATUS_CANCELLED,
        ]);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'changed_by' => $admin->id,
            'status' => Order::STATUS_CANCELLED,
        ]);
    }

    public function test_invalid_status_is_rejected_and_same_status_does_not_add_history(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $order = $this->createOrder($customer, Order::STATUS_PENDING);

        $this->actingAs($admin)
            ->from(route('admin.orders.show', $order))
            ->patch(route('admin.orders.status.update', $order), ['order_status' => 'unknown'])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHasErrors('order_status');

        $this->patch(route('admin.orders.status.update', $order), ['order_status' => Order::STATUS_PENDING])
            ->assertRedirect(route('admin.orders.show', $order))
            ->assertSessionHas('info', 'Status pesanan tidak berubah.');

        $this->assertDatabaseHas('orders', ['id' => $order->id, 'order_status' => Order::STATUS_PENDING]);
        $this->assertDatabaseMissing('order_status_histories', [
            'order_id' => $order->id,
            'status' => Order::STATUS_PENDING,
        ]);
    }

    public function test_order_list_is_paginated_and_preserves_filters(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $token = Str::upper(Str::random(8));
        $orders = [];

        for ($index = 0; $index < 16; $index++) {
            $orders[] = $this->createOrder($customer, Order::STATUS_PENDING, 'PAGE-' . $token . '-' . $index);
        }

        $this->actingAs($admin)
            ->get(route('admin.orders.index', ['search' => 'PAGE-' . $token]))
            ->assertOk()
            ->assertSee('page=2');

        $this->get(route('admin.orders.index', [
            'search' => 'PAGE-' . $token,
            'status' => Order::STATUS_PENDING,
            'page' => 2,
        ]))
            ->assertOk()
            ->assertSee($orders[0]->invoice_number);
    }

    private function createOrder(User $customer, string $status, ?string $invoice = null): Order
    {
        return Order::create([
            'invoice_number' => $invoice ?? 'INV-TEST-' . Str::upper(Str::random(18)),
            'user_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'estimated_completion' => now()->addDays(2)->toDateString(),
            'total_price' => 16000,
            'payment_status' => Order::PAY_UNPAID,
            'order_status' => $status,
        ]);
    }

    private function createService(): Service
    {
        return Service::create([
            'service_name' => 'Order Test Service ' . Str::random(6),
            'description' => 'Service used for order detail test.',
            'price' => 8000,
            'unit' => 'kg',
            'estimated_days' => 2,
            'is_active' => true,
        ]);
    }

    private function createUser(string $role, ?string $name = null): User
    {
        return User::create([
            'name' => $name ?? 'Test ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => 'test-password-123',
            'phone' => '081234567890',
            'address' => 'Test address',
            'role' => $role,
        ]);
    }
}
