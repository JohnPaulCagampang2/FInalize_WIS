<?php

// database/seeders/VaccineTypeSeeder.php

namespace Database\Seeders;

use App\Models\VaccineType;
use Illuminate\Database\Seeder;

class VaccineTypeSeeder extends Seeder
{
    public function run()
    {
        $vaccineTypes = [
            [
                'name' => 'Anti-Rabies',
                'description' => 'Rabies vaccine prevents rabies infection, which is fatal in dogs and can be transmitted to humans.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Distemper',
                'description' => 'Protects against canine distemper virus, a highly contagious and often fatal disease.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Parvovirus',
                'description' => 'Prevents parvovirus, a highly contagious viral illness that affects the gastrointestinal tract.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
            [
                'name' => '5-in-1 (DHPPL)',
                'description' => 'Combination vaccine protecting against Distemper, Hepatitis, Parvovirus, Parainfluenza, and Leptospirosis.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Hepatitis',
                'description' => 'Protects against canine adenovirus type 1, which causes infectious canine hepatitis.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Leptospirosis',
                'description' => 'Prevents leptospirosis, a bacterial disease that affects kidneys and liver.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
            [
                'name' => 'Bordetella',
                'description' => 'Kennel cough vaccine, protects against respiratory infections.',
                'recommended_interval_months' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($vaccineTypes as $type) {
            VaccineType::create($type);
        }

        $this->command->info('Vaccine types seeded successfully!');
    }
}