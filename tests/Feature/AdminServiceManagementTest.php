<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminServiceManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_lists_and_searches_services_from_database(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $service = $this->createService('Searchable Wash');
        $otherService = $this->createService('Other Service');

        $this->actingAs($admin)
            ->get(route('admin.services.index'))
            ->assertOk()
            ->assertSee($service->service_name)
            ->assertSee($otherService->service_name)
            ->assertSee('Aktif');

        $this->get(route('admin.services.index', ['search' => 'Searchable Wash']))
            ->assertOk()
            ->assertSee($service->service_name)
            ->assertDontSee($otherService->service_name);
    }

    public function test_only_admin_can_access_service_management_routes(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->get(route('admin.services.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.services.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_service_and_price_must_be_numeric(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $this->actingAs($admin)
            ->get(route('admin.services.create'))
            ->assertOk()
            ->assertSee('Tambah Layanan');

        $this->from(route('admin.services.create'))
            ->post(route('admin.services.store'), [
                'service_name' => 'Invalid Price Service',
                'description' => 'Invalid price test.',
                'price' => 'not-a-number',
                'unit' => 'kg',
                'estimated_days' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.create'))
            ->assertSessionHasErrors('price');

        $this->post(route('admin.services.store'), [
            'service_name' => 'New Managed Service',
            'description' => 'Created by admin.',
            'price' => '12500.50',
            'unit' => 'item',
            'estimated_days' => 3,
            'is_active' => '1',
        ])
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('status', 'Layanan berhasil ditambahkan.');

        $this->assertDatabaseHas('services', [
            'service_name' => 'New Managed Service',
            'price' => '12500.50',
            'unit' => 'item',
            'estimated_days' => 3,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_edit_service_and_change_its_active_state(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $service = $this->createService('Before Update');

        $this->actingAs($admin)
            ->get(route('admin.services.edit', $service))
            ->assertOk()
            ->assertSee('Before Update')
            ->assertSee('Layanan aktif');

        $this->put(route('admin.services.update', $service), [
            'service_name' => 'Updated Service',
            'description' => 'Updated description.',
            'price' => '15000',
            'unit' => 'kg',
            'estimated_days' => 4,
            'is_active' => '0',
        ])
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('status', 'Layanan berhasil diperbarui.');

        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'service_name' => 'Updated Service',
            'price' => '15000.00',
            'is_active' => false,
        ]);
    }

    public function test_service_used_in_order_cannot_be_deleted_but_unused_service_can(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $usedService = $this->createService('Used Service');
        $unusedService = $this->createService('Unused Service');
        $order = Order::create([
            'invoice_number' => 'INV-TEST-' . Str::upper(Str::random(18)),
            'user_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'estimated_completion' => now()->addDays(2)->toDateString(),
            'total_price' => 10000,
            'payment_status' => Order::PAY_UNPAID,
            'order_status' => Order::STATUS_PENDING,
        ]);
        $orderDetail = OrderDetail::create([
            'order_id' => $order->id,
            'service_id' => $usedService->id,
            'quantity' => 1,
            'unit_price' => $usedService->price,
            'subtotal' => $usedService->price,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.services.destroy', $usedService))
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('services', ['id' => $usedService->id]);
        $this->assertDatabaseHas('order_details', ['id' => $orderDetail->id, 'service_id' => $usedService->id]);

        $this->delete(route('admin.services.destroy', $unusedService))
            ->assertRedirect(route('admin.services.index'))
            ->assertSessionHas('status', 'Layanan berhasil dihapus.');

        $this->assertDatabaseMissing('services', ['id' => $unusedService->id]);
    }

    private function createService(string $name): Service
    {
        return Service::create([
            'service_name' => $name . ' ' . Str::random(6),
            'description' => 'Service test description.',
            'price' => 10000,
            'unit' => 'kg',
            'estimated_days' => 2,
            'is_active' => true,
        ]);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => 'Test ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => 'test-password-123',
            'phone' => '081234567890',
            'address' => 'Test address',
            'role' => $role,
        ]);
    }
}
