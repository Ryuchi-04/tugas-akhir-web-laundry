<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use DatabaseTransactions;

    public function test_customer_profile_displays_only_the_authenticated_users_information(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer();

        $this->actingAs($customer)
            ->get(route('customer.profile'))
            ->assertOk()
            ->assertSee($customer->name)
            ->assertSee($customer->email)
            ->assertSee($customer->phone)
            ->assertSee($customer->address)
            ->assertDontSee($otherCustomer->email)
            ->assertSee(route('customer.profile.edit'));

        $this->get(route('customer.profile.edit'))
            ->assertOk()
            ->assertSee('Informasi Profil')
            ->assertSee('Ubah Password')
            ->assertSee('Konfirmasi password baru');
    }

    public function test_customer_can_update_their_profile_without_modifying_other_accounts(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer();
        $newEmail = 'nama-baru@example.test';

        $this->actingAs($customer)
            ->patch(route('customer.profile.update'), [
                'name' => 'Nama Diperbarui',
                'email' => $newEmail,
                'phone' => '081234567890',
                'address' => 'Alamat Baru 123',
                'user_id' => $otherCustomer->id,
            ])
            ->assertRedirect(route('customer.profile'))
            ->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Nama Diperbarui',
            'email' => $newEmail,
            'phone' => '081234567890',
            'address' => 'Alamat Baru 123',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $otherCustomer->id,
            'name' => $otherCustomer->name,
            'email' => $otherCustomer->email,
        ]);
    }

    public function test_email_validation_accepts_the_current_email_and_rejects_invalid_or_duplicate_emails(): void
    {
        $customer = $this->createCustomer();
        $otherCustomer = $this->createCustomer();
        $this->actingAs($customer);

        $this->patch(route('customer.profile.update'), [
            'name' => $customer->name,
            'email' => $customer->email,
            'phone' => $customer->phone,
            'address' => $customer->address,
        ])
            ->assertRedirect(route('customer.profile'))
            ->assertSessionHasNoErrors();

        $this->from(route('customer.profile.edit'))
            ->patch(route('customer.profile.update'), [
                'name' => $customer->name,
                'email' => 'bukan-email',
                'phone' => $customer->phone,
                'address' => $customer->address,
            ])
            ->assertRedirect(route('customer.profile.edit'))
            ->assertSessionHasErrors('email');

        $this->from(route('customer.profile.edit'))
            ->patch(route('customer.profile.update'), [
                'name' => $customer->name,
                'email' => $otherCustomer->email,
                'phone' => $customer->phone,
                'address' => $customer->address,
            ])
            ->assertRedirect(route('customer.profile.edit'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'email' => $customer->email,
        ]);
    }

    public function test_profile_validation_rejects_invalid_phone_number(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->from(route('customer.profile.edit'))
            ->patch(route('customer.profile.update'), [
                'name' => 'Nama Tidak Valid',
                'email' => $customer->email,
                'phone' => 'not-a-phone',
                'address' => 'Alamat',
            ])
            ->assertRedirect(route('customer.profile.edit'))
            ->assertSessionHasErrors('phone');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => $customer->name,
            'phone' => $customer->phone,
        ]);
    }

    public function test_customer_must_verify_current_password_and_new_password_is_hashed(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->from(route('customer.profile.edit'))
            ->put(route('customer.profile.password.update'), [
                'current_password' => 'incorrect-password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect(route('customer.profile.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('original-password', $customer->fresh()->password));

        $this->put(route('customer.profile.password.update'), [
            'current_password' => 'original-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])
            ->assertRedirect(route('customer.profile'))
            ->assertSessionHas('status', 'Password berhasil diperbarui.');

        $updatedPassword = $customer->fresh()->password;
        $this->assertNotSame('new-password-123', $updatedPassword);
        $this->assertTrue(Hash::check('new-password-123', $updatedPassword));
    }

    public function test_password_confirmation_and_minimum_length_are_validated(): void
    {
        $customer = $this->createCustomer();

        $this->actingAs($customer)
            ->from(route('customer.profile.edit'))
            ->put(route('customer.profile.password.update'), [
                'current_password' => 'original-password',
                'password' => 'short',
                'password_confirmation' => 'short',
            ])
            ->assertRedirect(route('customer.profile.edit'))
            ->assertSessionHasErrors(['password']);

        $this->put(route('customer.profile.password.update'), [
            'current_password' => 'original-password',
            'password' => 'long-enough-password',
            'password_confirmation' => 'different-password',
        ])
            ->assertRedirect(route('customer.profile.edit'))
            ->assertSessionHasErrors(['password']);

        $this->assertTrue(Hash::check('original-password', $customer->fresh()->password));
    }

    public function test_profile_requires_customer_authentication(): void
    {
        $this->get(route('customer.profile'))
            ->assertRedirect(route('login'));

        $this->patch(route('customer.profile.update'), [])
            ->assertRedirect(route('login'));

        $this->put(route('customer.profile.password.update'), [])
            ->assertRedirect(route('login'));
    }

    private function createCustomer(): User
    {
        return User::create([
            'name' => 'Pelanggan ' . Str::random(8),
            'email' => Str::uuid() . '@example.test',
            'password' => 'original-password',
            'phone' => '081234567890',
            'address' => 'Alamat Lama',
            'role' => User::ROLE_CUSTOMER,
        ]);
    }
}
