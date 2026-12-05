<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminCustomerManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_lists_only_customers_and_can_search_name_or_email(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Laundry Search');
        $otherCustomer = $this->createUser(User::ROLE_CUSTOMER, 'Other Customer');
        $otherAdmin = $this->createUser(User::ROLE_ADMIN, 'Other Admin');

        $this->actingAs($admin)
            ->get(route('admin.customers.index'))
            ->assertOk()
            ->assertSee($customer->name)
            ->assertSee($otherCustomer->name)
            ->assertDontSee($otherAdmin->email);

        $this->get(route('admin.customers.index', ['search' => 'Laundry Search']))
            ->assertOk()
            ->assertSee($customer->email)
            ->assertDontSee($otherCustomer->email);

        $this->get(route('admin.customers.index', ['search' => $otherCustomer->email]))
            ->assertOk()
            ->assertSee($otherCustomer->name)
            ->assertDontSee($customer->email);
    }

    public function test_only_admin_can_access_customer_management_routes(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->get(route('admin.customers.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($customer)
            ->get(route('admin.customers.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_customer_with_customer_role_and_hashed_password(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $email = Str::uuid() . '@example.test';

        $this->actingAs($admin)
            ->get(route('admin.customers.create'))
            ->assertOk()
            ->assertSee('Tambah Pelanggan')
            ->assertSee('Konfirmasi password');

        $response = $this->post(route('admin.customers.store'), [
            'name' => 'Pelanggan Baru',
            'email' => strtoupper($email),
            'phone' => '081234567890',
            'address' => 'Alamat Pelanggan Baru',
            'password' => 'customer-password',
            'password_confirmation' => 'customer-password',
            'role' => User::ROLE_ADMIN,
        ]);

        $customer = User::where('email', $email)->firstOrFail();
        $response->assertRedirect(route('admin.customers.show', $customer))
            ->assertSessionHas('status', 'Data pelanggan berhasil ditambahkan.');

        $this->assertSame(User::ROLE_CUSTOMER, $customer->role);
        $this->assertTrue(Hash::check('customer-password', $customer->password));
    }

    public function test_admin_can_edit_customer_and_email_must_remain_unique(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Before Edit');
        $otherCustomer = $this->createUser(User::ROLE_CUSTOMER, 'Other Email Owner');

        $this->actingAs($admin)
            ->get(route('admin.customers.show', $customer))
            ->assertOk()
            ->assertSee($customer->email)
            ->assertSee('Riwayat Pesanan')
            ->assertSee('action="' . route('admin.customers.destroy', $customer) . '"', false);
        $this->get(route('admin.customers.edit', $customer))
            ->assertOk()
            ->assertSee('Password baru (opsional)');

        $this->from(route('admin.customers.edit', $customer))
            ->put(route('admin.customers.update', $customer), [
                'name' => 'Attempt Duplicate Email',
                'email' => $otherCustomer->email,
                'phone' => '081234567890',
                'address' => 'Alamat Baru',
            ])
            ->assertRedirect(route('admin.customers.edit', $customer))
            ->assertSessionHasErrors('email');

        $this->put(route('admin.customers.update', $customer), [
            'name' => 'Customer Updated',
            'email' => $customer->email,
            'phone' => '081298765432',
            'address' => 'Alamat Updated',
            'role' => User::ROLE_ADMIN,
        ])
            ->assertRedirect(route('admin.customers.show', $customer))
            ->assertSessionHas('status', 'Data pelanggan berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Customer Updated',
            'email' => $customer->email,
            'phone' => '081298765432',
            'address' => 'Alamat Updated',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $this->assertTrue(Hash::check('test-password-123', $customer->fresh()->password));
    }

    public function test_edit_password_is_optional_and_hashed_when_provided(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->actingAs($admin)->put(route('admin.customers.update', $customer), [
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'address' => $customer->address,
            'password' => 'changed-password',
            'password_confirmation' => 'changed-password',
        ])->assertRedirect(route('admin.customers.show', $customer));

        $this->assertTrue(Hash::check('changed-password', $customer->fresh()->password));
    }

    public function test_customer_with_orders_cannot_be_deleted_but_customer_without_orders_can(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $protectedCustomer = $this->createUser(User::ROLE_CUSTOMER, 'Has Order');
        $customerWithoutOrders = $this->createUser(User::ROLE_CUSTOMER, 'No Order');

        $order = Order::create([
            'invoice_number' => 'INV-TEST-' . Str::upper(Str::random(18)),
            'user_id' => $protectedCustomer->id,
            'order_date' => now()->toDateString(),
            'estimated_completion' => now()->addDays(2)->toDateString(),
            'total_price' => 10000,
            'payment_status' => Order::PAY_UNPAID,
            'order_status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.customers.destroy', $protectedCustomer))
            ->assertRedirect(route('admin.customers.show', $protectedCustomer))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $protectedCustomer->id]);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'user_id' => $protectedCustomer->id]);
        $this->get(route('admin.customers.show', $protectedCustomer))
            ->assertOk()
            ->assertDontSee('action="' . route('admin.customers.destroy', $protectedCustomer) . '"', false);

        $this->delete(route('admin.customers.destroy', $customerWithoutOrders))
            ->assertRedirect(route('admin.customers.index'))
            ->assertSessionHas('status', 'Data pelanggan berhasil dihapus.');

        $this->assertDatabaseMissing('users', ['id' => $customerWithoutOrders->id]);
    }

    public function test_customer_list_is_paginated_and_keeps_search_filter(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $token = Str::random(10);
        $customers = [];

        for ($index = 0; $index < 16; $index++) {
            $customers[] = $this->createUser(User::ROLE_CUSTOMER, 'Pagination ' . $token . ' ' . $index);
        }

        $this->actingAs($admin)
            ->get(route('admin.customers.index', ['search' => $token]))
            ->assertOk()
            ->assertSee('page=2');

        $this->get(route('admin.customers.index', ['search' => $token, 'page' => 2]))
            ->assertOk()
            ->assertSee($customers[0]->email);
    }

    private function createUser(string $role, ?string $name = null): User
    {
        return User::create([
            'name' => $name ?? 'Account ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => 'test-password-123',
            'phone' => '081234567890',
            'address' => 'Alamat Pengujian',
            'role' => $role,
        ]);
    }
}
