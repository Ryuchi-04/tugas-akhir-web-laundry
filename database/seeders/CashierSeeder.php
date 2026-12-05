<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class CashierSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Cashier development accounts can only be seeded in local or testing environments.');

            return;
        }

        if (! config('development_accounts.enabled')) {
            $this->command?->info('Development account seeding is disabled.');

            return;
        }

        $account = config('development_accounts.cashier');
        if (! is_array($account)) {
            throw new InvalidArgumentException('Missing development account configuration for cashier.');
        }

        $name = trim((string) ($account['name'] ?? ''));
        $email = trim((string) ($account['email'] ?? ''));
        $password = (string) ($account['password'] ?? '');

        if ($name === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($password) < 12) {
            throw new InvalidArgumentException(
                'Development cashier account requires a name, valid email, and password of at least 12 characters.'
            );
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => User::ROLE_CASHIER,
            ]
        );

        if (! $user->wasRecentlyCreated && ! $user->isCashier()) {
            throw new InvalidArgumentException('The configured cashier email belongs to a different role.');
        }

        if ($user->wasRecentlyCreated) {
            $this->command?->info('Development cashier account created.');
        } else {
            $this->command?->info('Existing cashier account was left unchanged.');
        }
    }
}
