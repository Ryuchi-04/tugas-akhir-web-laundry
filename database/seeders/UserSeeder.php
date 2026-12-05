<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Development accounts are only seeded in local or testing environments.');

            return;
        }

        if (! config('development_accounts.enabled')) {
            $this->command?->info('Development account seeding is disabled.');

            return;
        }

        $this->createAccount('admin', User::ROLE_ADMIN);
        $this->createAccount('customer', User::ROLE_CUSTOMER);
    }

    private function createAccount(string $accountType, string $role): void
    {
        $account = config("development_accounts.{$accountType}");

        if (! is_array($account)) {
            throw new InvalidArgumentException("Missing development account configuration for {$accountType}.");
        }

        $name = trim((string) ($account['name'] ?? ''));
        $email = trim((string) ($account['email'] ?? ''));
        $password = (string) ($account['password'] ?? '');

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($password) < 12) {
            throw new InvalidArgumentException(
                "Development account {$accountType} requires a name, valid email, and password of at least 12 characters."
            );
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => $role,
            ]
        );

        if ($user->wasRecentlyCreated) {
            $this->command?->info("Development {$accountType} account created.");
        } else {
            $this->command?->info("Existing {$accountType} account was left unchanged.");
        }
    }
}
