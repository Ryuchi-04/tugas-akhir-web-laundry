<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_view_their_profile_and_sidebar_navigation(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN, 'Administrator Profile');

        $this->actingAs($admin)
            ->get(route('admin.profile'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee($admin->email)
            ->assertSee('Informasi Profil')
            ->assertSee('Ubah Password')
            ->assertSee(route('admin.profile'))
            ->assertDontSee('original-admin-password', false)
            ->assertSee('type="password"', false);
    }

    public function test_admin_can_update_name_and_email_without_changing_role(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $newEmail = Str::uuid() . '@example.test';

        $this->actingAs($admin)
            ->patch(route('admin.profile.update'), [
                'name' => 'Nama Admin Diperbarui',
                'email' => strtoupper($newEmail),
                'role' => User::ROLE_CUSTOMER,
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHas('status', 'Profil admin berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'name' => 'Nama Admin Diperbarui',
            'email' => $newEmail,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_profile_rejects_email_used_by_another_account(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->actingAs($admin)
            ->patch(route('admin.profile.update'), [
                'name' => $admin->name,
                'email' => $admin->email,
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasNoErrors();

        $this->from(route('admin.profile'))
            ->patch(route('admin.profile.update'), [
                'name' => 'Attempted Update',
                'email' => $customer->email,
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'email' => $admin->email,
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_can_change_password_with_the_correct_current_password_and_new_password_is_hashed(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->put(route('admin.profile.password.update'), [
                'current_password' => 'original-admin-password',
                'password' => 'new-admin-password-123',
                'password_confirmation' => 'new-admin-password-123',
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHas('status', 'Password admin berhasil diperbarui.');

        $passwordHash = $admin->fresh()->password;
        $this->assertNotSame('new-admin-password-123', $passwordHash);
        $this->assertTrue(Hash::check('new-admin-password-123', $passwordHash));
        $this->assertSame(User::ROLE_ADMIN, $admin->fresh()->role);
    }

    public function test_incorrect_current_password_does_not_change_admin_password(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);

        $this->actingAs($admin)
            ->from(route('admin.profile'))
            ->put(route('admin.profile.password.update'), [
                'current_password' => 'incorrect-password',
                'password' => 'new-admin-password-123',
                'password_confirmation' => 'new-admin-password-123',
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('original-admin-password', $admin->fresh()->password));
    }

    public function test_new_password_minimum_length_and_confirmation_are_validated(): void
    {
        $admin = $this->createUser(User::ROLE_ADMIN);
        $this->actingAs($admin);

        $this->from(route('admin.profile'))
            ->put(route('admin.profile.password.update'), [
                'current_password' => 'original-admin-password',
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasErrors('password');

        $this->put(route('admin.profile.password.update'), [
            'current_password' => 'original-admin-password',
            'password' => 'new-admin-password-123',
            'password_confirmation' => 'different-password',
        ])
            ->assertRedirect(route('admin.profile'))
            ->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('original-admin-password', $admin->fresh()->password));
    }

    public function test_customer_cannot_access_admin_profile_routes(): void
    {
        $customer = $this->createUser(User::ROLE_CUSTOMER);

        $this->actingAs($customer)
            ->get(route('admin.profile'))
            ->assertForbidden();

        $this->patch(route('admin.profile.update'), [
            'name' => 'Attempted Update',
            'email' => $customer->email,
        ])->assertForbidden();

        $this->put(route('admin.profile.password.update'), [
            'current_password' => 'original-admin-password',
            'password' => 'new-admin-password-123',
            'password_confirmation' => 'new-admin-password-123',
        ])->assertForbidden();
    }

    public function test_admin_profile_routes_require_authentication(): void
    {
        $this->get(route('admin.profile'))
            ->assertRedirect(route('login'));

        $this->patch(route('admin.profile.update'), [])
            ->assertRedirect(route('login'));

        $this->put(route('admin.profile.password.update'), [])
            ->assertRedirect(route('login'));
    }

    private function createUser(string $role, string $name = 'Profile Test User'): User
    {
        return User::create([
            'name' => $name,
            'email' => Str::uuid() . '@example.test',
            'password' => 'original-admin-password',
            'role' => $role,
        ]);
    }
}
