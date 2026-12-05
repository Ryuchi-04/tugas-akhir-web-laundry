<?php

namespace Tests\Feature;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminUserMonitoringTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_and_logout_are_recorded_and_history_survives_user_deletion(): void
    {
        $user = $this->createUser(User::ROLE_CUSTOMER, 'Riwayat User');
        $userId = $user->id;

        $this->withServerVariables([
            'REMOTE_ADDR' => '203.0.113.15',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124.0.0.0',
        ])->post(route('login.attempt'), [
            'email' => $user->email,
            'password' => 'monitoring-test-password',
        ])->assertRedirect(route('customer.dashboard'));

        $this->assertDatabaseHas('login_histories', [
            'user_id' => $userId,
            'user_name' => 'Riwayat User',
            'user_email' => $user->email,
            'user_role' => User::ROLE_CUSTOMER,
            'activity' => LoginHistory::ACTIVITY_LOGIN,
            'ip_address' => '203.0.113.15',
        ]);

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertDatabaseHas('login_histories', [
            'user_id' => $userId,
            'activity' => LoginHistory::ACTIVITY_LOGOUT,
        ]);
        $this->assertFalse($user->fresh()->is_online);

        $user->delete();

        $this->assertSame(2, LoginHistory::query()->where('user_id', $userId)->count());
    }

    public function test_monitoring_is_admin_only_and_web_requests_update_last_activity(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, 'Admin Monitor');
        $offlineUser = $this->createUser(User::ROLE_CUSTOMER, 'Offline User');
        $offlineUser->forceFill([
            'is_online' => true,
            'last_seen_at' => now()->subMinutes(6),
            'last_ip_address' => '203.0.113.20',
            'last_user_agent' => 'Mozilla/5.0 (X11; Linux x86_64) Firefox/120.0',
        ])->save();

        $this->get(route('admin.user-monitoring.index'))
            ->assertRedirect(route('login'));

        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Customer Monitor');
        $this->actingAs($customer)
            ->get(route('admin.user-monitoring.index'))
            ->assertForbidden();

        $this->withServerVariables([
            'REMOTE_ADDR' => '203.0.113.25',
            'HTTP_USER_AGENT' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/124.0.0.0',
        ])->actingAs($admin)
            ->get(route('admin.user-monitoring.index'))
            ->assertOk()
            ->assertSee('Total User')
            ->assertSee('User Online')
            ->assertSee('Admin Monitor')
            ->assertSee('Online')
            ->assertSee('Offline')
            ->assertSee('Chrome')
            ->assertSee('Windows')
            ->assertSee('203.0.113.25')
            ->assertSee('Riwayat Login / Logout');

        $this->assertTrue($admin->fresh()->last_seen_at->greaterThanOrEqualTo(now()->subMinute()));
        $this->assertTrue($admin->fresh()->is_online);
        $this->assertSame('203.0.113.25', $admin->fresh()->last_ip_address);
        $this->assertTrue($offlineUser->fresh()->last_seen_at->lessThan(now()->subMinutes(5)));
    }

    public function test_monitoring_filters_history_by_search_role_activity_and_date(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, 'Admin Filter');
        $customer = $this->createUser(User::ROLE_CUSTOMER, 'Customer Filter');
        $selectedHistory = $this->createHistory(
            $customer,
            LoginHistory::ACTIVITY_LOGOUT,
            now()->startOfDay()->addHour()
        );
        $this->createHistory($customer, LoginHistory::ACTIVITY_LOGIN, now()->subDay());
        $this->createHistory($admin, LoginHistory::ACTIVITY_LOGOUT, now());

        $this->actingAs($admin)
            ->get(route('admin.user-monitoring.index', [
                'search' => $customer->email,
                'role' => User::ROLE_CUSTOMER,
                'activity' => LoginHistory::ACTIVITY_LOGOUT,
                'date_from' => now()->toDateString(),
                'date_to' => now()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee($selectedHistory->user_name)
            ->assertSee($selectedHistory->user_email)
            ->assertViewHas('histories', function ($histories) use ($selectedHistory): bool {
                return $histories->total() === 1
                    && $histories->first()->id === $selectedHistory->id;
            });
    }

    private function createUser(string $role, string $name): User
    {
        return User::create([
            'name' => $name,
            'email' => Str::uuid().'@example.test',
            'password' => 'monitoring-test-password',
            'role' => $role,
        ]);
    }

    private function createHistory(User $user, string $activity, mixed $occurredAt): LoginHistory
    {
        return LoginHistory::create([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_email' => $user->email,
            'user_role' => $user->role,
            'activity' => $activity,
            'ip_address' => '203.0.113.10',
            'user_agent' => 'Mozilla/5.0 (X11; Linux x86_64) Firefox/120.0',
            'occurred_at' => $occurredAt,
        ]);
    }
}
