<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['Cuci Kering', 'Pakaian dicuci bersih dan dikeringkan, tanpa disetrika.', 6000, 'kg', 2, true],
            ['Cuci Setrika', 'Pakaian dicuci, dikeringkan, disetrika, dan dilipat rapi.', 8000, 'kg', 3, true],
            ['Setrika Saja', 'Layanan setrika untuk pakaian yang sudah bersih.', 5000, 'kg', 1, true],
            ['Laundry Express', 'Cuci setrika prioritas, selesai dalam 1 hari.', 12000, 'kg', 1, true],
            ['Laundry Sepatu', 'Pembersihan sepatu menyeluruh, dari sol hingga upper.', 35000, 'item', 3, true],
            ['Laundry Bed Cover', 'Cuci bed cover, selimut, dan sprei ukuran besar.', 40000, 'item', 4, true],
        ];

        foreach ($services as [$name, $description, $price, $unit, $days, $active]) {
            Service::updateOrCreate(['service_name' => $name], [
                'description' => $description,
                'price' => $price,
                'unit' => $unit,
                'estimated_days' => $days,
                'is_active' => $active,
            ]);
        }
    }
}
