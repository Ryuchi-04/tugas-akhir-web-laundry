<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPasswordResetCommandTest extends TestCase
{
    use DatabaseTransactions;

    public function test_command_resets_only_an_existing_admin_and_new_password_can_login(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $admin->forceFill(['remember_token' => Str::random(60)])->save();
        $oldRememberToken = $admin->remember_token;
        $password = 'new-secure-admin-password';

        $this->artisan('laundry:admin-reset-password', ['email' => $admin->email])
            ->expectsConfirmation('Lanjutkan reset password akun Admin?', 'yes')
            ->expectsQuestion('Password baru (minimal 12 karakter)', $password)
            ->expectsQuestion('Konfirmasi password baru', $password)
            ->assertExitCode(0);

        $this->assertTrue(Hash::check($password, $admin->fresh()->password));
        $this->assertNotSame($oldRememberToken, $admin->fresh()->remember_token);

        $this->post(route('login.attempt'), [
            'email' => $admin->email,
            'password' => $password,
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_command_does_not_create_or_change_an_account_when_email_is_not_an_admin(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);
        $initialAdminCount = User::query()->where('role', User::ROLE_ADMIN)->count();

        $this->artisan('laundry:admin-reset-password', ['email' => $customer->email])
            ->expectsOutput('Akun Admin tidak ditemukan. Tidak ada perubahan.')
            ->assertExitCode(1);

        $this->assertSame($initialAdminCount, User::query()->where('role', User::ROLE_ADMIN)->count());
        $this->assertSame(User::ROLE_CUSTOMER, $customer->fresh()->role);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role).' Password Reset Test',
            'email' => Str::uuid().'@example.test',
            'password' => 'old-password-for-test',
            'role' => $role,
        ]);
    }
}
