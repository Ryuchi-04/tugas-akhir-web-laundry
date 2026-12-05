<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ResetAdminPassword extends Command
{
    protected $signature = 'laundry:admin-reset-password {email : Email akun Admin yang sudah ada}';

    protected $description = 'Reset password akun Admin yang sudah ada tanpa membuat akun baru';

    public function handle(): int
    {
        $admin = User::query()
            ->where('email', $this->argument('email'))
            ->where('role', User::ROLE_ADMIN)
            ->first();

        if (! $admin) {
            $this->error('Akun Admin tidak ditemukan. Tidak ada perubahan.');

            return self::FAILURE;
        }

        if (! $this->confirm('Lanjutkan reset password akun Admin?', false)) {
            $this->info('Reset password dibatalkan. Tidak ada perubahan.');

            return self::SUCCESS;
        }

        $password = $this->secret('Password baru (minimal 12 karakter)');
        $confirmation = $this->secret('Konfirmasi password baru');
        $validator = Validator::make([
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('password'));

            return self::FAILURE;
        }

        $admin->forceFill([
            'password' => Hash::make($password),
            'remember_token' => Str::random(60),
        ])->save();

        $this->info('Password akun Admin berhasil diperbarui.');

        return self::SUCCESS;
    }
}
