<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Database\Seeders\OrderSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class DevelopmentAccountSeederTest extends TestCase
{
    use DatabaseTransactions;

    public function test_configured_development_accounts_are_hashed_and_existing_accounts_are_preserved(): void
    {
        $adminEmail = Str::uuid() . '@example.test';
        $customerEmail = Str::uuid() . '@example.test';
        config([
            'development_accounts.enabled' => true,
            'development_accounts.admin' => [
                'name' => 'Development Admin',
                'email' => $adminEmail,
                'password' => 'configured-admin-password',
            ],
            'development_accounts.customer' => [
                'name' => 'Development Customer',
                'email' => $customerEmail,
                'password' => 'configured-customer-password',
            ],
        ]);

        $this->seed(UserSeeder::class);

        $admin = User::where('email', $adminEmail)->firstOrFail();
        $customer = User::where('email', $customerEmail)->firstOrFail();
        $adminPasswordHash = $admin->password;
        $customerPasswordHash = $customer->password;

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertSame(User::ROLE_CUSTOMER, $customer->role);
        $this->assertTrue(Hash::check('configured-admin-password', $admin->password));
        $this->assertTrue(Hash::check('configured-customer-password', $customer->password));

        config([
            'development_accounts.admin.password' => 'replacement-admin-password',
            'development_accounts.customer.password' => 'replacement-customer-password',
        ]);
        $this->seed(UserSeeder::class);

        $this->assertSame($adminPasswordHash, $admin->fresh()->password);
        $this->assertSame($customerPasswordHash, $customer->fresh()->password);
    }

    public function test_development_accounts_and_sample_orders_are_opt_in(): void
    {
        config([
            'development_accounts.enabled' => false,
            'development_accounts.seed_orders' => false,
        ]);

        $initialUsers = User::count();
        $initialOrders = Order::count();

        $this->seed(UserSeeder::class);
        $this->seed(OrderSeeder::class);

        $this->assertSame($initialUsers, User::count());
        $this->assertSame($initialOrders, Order::count());
    }
}
