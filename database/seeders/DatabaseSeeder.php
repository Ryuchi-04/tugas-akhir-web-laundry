<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            $this->command?->warn('Database seeding is disabled outside local or testing environments.');

            return;
        }

        $this->call([
            UserSeeder::class,
            ServiceSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
