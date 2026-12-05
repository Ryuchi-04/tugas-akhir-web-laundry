<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\CashierSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CashierAuthenticationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_cashier_development_seeder_creates_hashed_account_without_overwriting_it(): void
    {
        $email = Str::uuid().'@example.test';
        config([
            'development_accounts.enabled' => true,
            'development_accounts.cashier' => [
                'name' => 'Development Cashier',
                'email' => $email,
                'password' => 'configured-cashier-password',
            ],
        ]);

        $this->seed(CashierSeeder::class);

        $cashier = User::where('email', $email)->firstOrFail();
        $passwordHash = $cashier->password;
        $this->assertSame(User::ROLE_CASHIER, $cashier->role);
        $this->assertNotSame('configured-cashier-password', $cashier->password);
        $this->assertTrue(Hash::check('configured-cashier-password', $cashier->password));

        config(['development_accounts.cashier.password' => 'replacement-cashier-password']);
        $this->seed(CashierSeeder::class);

        $this->assertSame($passwordHash, $cashier->fresh()->password);
    }

    public function test_cashier_uses_the_shared_login_and_is_redirected_to_its_dashboard(): void
    {
        $cashier = $this->createUser(User::ROLE_CASHIER);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('login.attempt'), false);

        $this->post(route('login.attempt'), [
            'email' => $cashier->email,
            'password' => 'cashier-test-password',
        ])->assertRedirect(route('cashier.dashboard'));

        $this->assertAuthenticatedAs($cashier);

        $this->get(route('cashier.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Kasir')
            ->assertSee($cashier->name)
            ->assertDontSee('Pesanan Saya')
            ->assertDontSee('Profil');
    }

    public function test_cashier_cannot_access_admin_or_customer_routes(): void
    {
        $cashier = $this->createUser(User::ROLE_CASHIER);

        $this->actingAs($cashier)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs($cashier)
            ->get(route('customer.dashboard'))
            ->assertForbidden();
    }

    public function test_only_cashier_can_access_the_cashier_dashboard(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->get(route('cashier.dashboard'))
            ->assertRedirect(route('login'));

        $this->actingAs($admin)
            ->get(route('cashier.dashboard'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('cashier.dashboard'))
            ->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' Authentication Test',
            'email' => Str::uuid().'@example.test',
            'password' => 'cashier-test-password',
            'role' => $role,
        ]);
    }
}
