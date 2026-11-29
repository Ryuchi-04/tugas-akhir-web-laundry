<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun demo (password semuanya: "password").
     * Password di-hash otomatis oleh cast 'hashed' pada model User.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@laundry.test'], [
            'name' => 'admin laudry',
            'password' => 'password',
            'phone' => '081200000001',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
            'role' => User::ROLE_ADMIN,
        ]);

        $customers = [
            ['Budi Santoso', 'budi@laundry.test', '081211110001', 'Jl. Melati No. 5, Jakarta'],
            ['Siti Aminah', 'siti@laundry.test', '081211110002', 'Jl. Kenanga No. 12, Depok'],
            ['Andi Pratama', 'andi@laundry.test', '081211110003', 'Perum Griya Asri Blok C3, Bekasi'],
            ['Dewi Lestari', 'dewi@laundry.test', '081211110004', 'Jl. Mawar No. 21, Tangerang'],
            ['Rudi Hartono', 'rudi@laundry.test', '081211110005', 'Jl. Anggrek No. 8, Bogor'],
            ['Maya Putri', 'maya@laundry.test', '081211110006', 'Apartemen Sentosa Lt. 7 No. 702, Jakarta'],
        ];

        foreach ($customers as [$name, $email, $phone, $address]) {
            User::updateOrCreate(['email' => $email], [
                'name' => $name,
                'password' => 'password',
                'phone' => $phone,
                'address' => $address,
                'role' => User::ROLE_CUSTOMER,
            ]);
        }
    }
}
