<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_does_not_expose_demo_account_credentials(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('Akun demo')
            ->assertDontSee('admin@laundry.test')
            ->assertDontSee('budi@laundry.test')
            ->assertDontSee('Password:');
    }

    public function test_admin_login_redirects_to_the_admin_dashboard(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => 'test-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
        $this->assertTrue(Hash::check('test-password', $admin->password));
    }

    public function test_customer_login_redirects_to_the_customer_dashboard(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->post(route('login.attempt'), [
            'email' => $customer->email,
            'password' => 'test-password',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertAuthenticatedAs($customer);
        $this->assertTrue(Hash::check('test-password', $customer->password));
    }

    public function test_home_and_dashboard_routes_redirect_to_the_authenticated_users_role_dashboard(): void
    {
        foreach ([
            User::ROLE_ADMIN => 'admin.dashboard',
            User::ROLE_CUSTOMER => 'customer.dashboard',
        ] as $role => $dashboardRoute) {
            $user = $this->createUser($role);

            $this->actingAs($user)
                ->get(route('home'))
                ->assertRedirect(route($dashboardRoute));

            $this->actingAs($user)
                ->get('/dashboard')
                ->assertRedirect(route($dashboardRoute));
        }
    }

    public function test_home_and_dashboard_routes_require_authentication(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_admin_and_customer_cannot_access_each_others_dashboards(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->actingAs($admin)
            ->get(route('customer.dashboard'))
            ->assertForbidden();

        $this->actingAs($customer)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_logout_is_post_only_and_ends_the_authenticated_session(): void
    {
        $user = $this->createUser(User::ROLE_CUSTOMER);

        $this->actingAs($user)
            ->get(route('logout'))
            ->assertStatus(405);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role) . ' Login Test',
            'email' => Str::uuid() . '@example.test',
            'password' => 'test-password',
            'role' => $role,
        ]);
    }
}
