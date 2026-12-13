<?php

namespace Database\Seeders;

use App\Models\Provider;
use Illuminate\Database\Seeder;

class KanazawaProviderSeeder extends Seeder
{
    public function run(): void
    {
        Provider::firstOrCreate(
            ['business_name' => 'Kanazawa'],
            [
                'whatsapp_number' => '',
                'specialty' => 'Lubricantes y Fluidos (ROWE)',
                'country' => 'Perú',
                'is_active' => true,
            ]
        );
    }
}
